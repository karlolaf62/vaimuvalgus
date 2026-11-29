<?php

namespace Tests\Feature\Admin;

use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ChunkedUploadTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    // Saadab sisu tükkidena nagu brauser (chunked-upload.js)
    private function uploadInChunks(string $content, int $chunkSize, string $name = 'kasikiri.pdf'): string
    {
        $uploadId = (string) Str::uuid();
        $size = strlen($content);

        for ($offset = 0; $offset < $size; $offset += $chunkSize) {
            $this->sendChunk($uploadId, $content, $offset, $chunkSize, $name)->assertOk();
        }

        return $uploadId;
    }

    private function sendChunk(string $uploadId, string $content, int $offset, int $chunkSize, string $name = 'kasikiri.pdf')
    {
        $piece = substr($content, $offset, $chunkSize);

        return $this->postJson('/admin/uploads/chunk', [
            'upload_id' => $uploadId,
            'offset' => $offset,
            'size' => strlen($content),
            'name' => $name,
            'last' => $offset + $chunkSize >= strlen($content) ? '1' : '0',
            'chunk' => UploadedFile::fake()->createWithContent('chunk', $piece),
        ]);
    }

    private function pdfContent(int $bytes): string
    {
        return '%PDF-1.7'.str_repeat('x', $bytes - 8);
    }

    public function test_file_is_assembled_from_chunks_and_attached_as_link(): void
    {
        $content = $this->pdfContent(25_000);
        $uploadId = $this->uploadInChunks($content, 10_000);
        $document = Document::factory()->create();

        $this->post("/admin/document/{$document->id}/links", [
            'type' => 'file',
            'label' => 'Käsikiri',
            'upload_id' => $uploadId,
        ])->assertSessionHasNoErrors();

        $link = $document->links()->sole();
        $this->assertSame('kasikiri.pdf', $link->original_filename);
        Storage::disk('public')->assertExists($link->file_path);
        $this->assertSame($content, Storage::disk('public')->get($link->file_path));

        // Ajutised failid on ära koristatud
        $this->assertSame([], Storage::disk('local')->allFiles('chunks'));
    }

    public function test_repeated_chunk_is_accepted_once(): void
    {
        $content = $this->pdfContent(20_000);
        $uploadId = (string) Str::uuid();

        $this->sendChunk($uploadId, $content, 0, 10_000)->assertOk()->assertJson(['received' => 10_000]);
        // Sama tükk uuesti (nt vastus jäi brauserini jõudmata)
        $this->sendChunk($uploadId, $content, 0, 10_000)->assertOk()->assertJson(['received' => 10_000]);
        $this->sendChunk($uploadId, $content, 10_000, 10_000)->assertOk()->assertJson(['complete' => true]);
    }

    public function test_chunk_out_of_order_is_rejected(): void
    {
        $content = $this->pdfContent(30_000);
        $uploadId = (string) Str::uuid();

        $this->sendChunk($uploadId, $content, 10_000, 10_000)->assertStatus(409);
    }

    public function test_non_pdf_content_is_rejected(): void
    {
        $content = str_repeat('a', 15_000);
        $uploadId = (string) Str::uuid();

        $this->sendChunk($uploadId, $content, 0, 10_000)->assertOk();
        $this->sendChunk($uploadId, $content, 10_000, 10_000)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['file' => 'Fail ei ole PDF.']);
    }

    public function test_wrong_extension_and_too_large_size_are_rejected(): void
    {
        config(['uploads.max_mb' => 1]);

        $this->sendChunk((string) Str::uuid(), $this->pdfContent(1000), 0, 1000, 'pilt.jpg')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');

        $this->postJson('/admin/uploads/chunk', [
            'upload_id' => (string) Str::uuid(),
            'offset' => 0,
            'size' => 2 * 1024 * 1024,
            'name' => 'suur.pdf',
            'last' => '0',
            'chunk' => UploadedFile::fake()->createWithContent('chunk', '%PDF-'),
        ])->assertUnprocessable()->assertJsonValidationErrors('size');
    }

    public function test_other_users_upload_cannot_be_claimed(): void
    {
        $uploadId = $this->uploadInChunks($this->pdfContent(5000), 5000);
        $document = Document::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post("/admin/document/{$document->id}/links", ['type' => 'file', 'label' => 'Võõras', 'upload_id' => $uploadId])
            ->assertSessionHasErrorsIn('link', 'file');

        $this->assertSame(0, $document->links()->count());
    }

    public function test_guest_cannot_upload(): void
    {
        auth()->logout();

        $this->postJson('/admin/uploads/chunk', [])->assertUnauthorized();
    }

    public function test_link_form_offers_chunked_upload_and_shows_file_size(): void
    {
        $content = $this->pdfContent(3 * 1024 * 1024);
        $uploadId = $this->uploadInChunks($content, 1024 * 1024);
        $document = Document::factory()->create(['slug' => 'dokument']);
        $this->post("/admin/document/{$document->id}/links", ['type' => 'file', 'label' => 'Suur fail', 'upload_id' => $uploadId]);

        $this->get("/admin/documents/{$document->id}/edit")
            ->assertOk()
            ->assertSee('data-chunked-upload', false)
            ->assertSee('(3,0 MB)');

        $this->get('/dokument/dokument')
            ->assertOk()
            ->assertSee('PDF · 3,0 MB');
    }
}
