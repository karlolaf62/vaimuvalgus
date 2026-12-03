<?php

namespace Tests\Unit;

use App\Enums\LinkType;
use App\Models\Link;
use App\Support\LinkIcon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LinkIconTest extends TestCase
{
    public static function urls(): array
    {
        return [
            'youtube' => ['https://www.youtube.com/watch?v=abc', 'youtube'],
            'youtube lühiaadress' => ['https://youtu.be/abc', 'youtube'],
            'youtube mobiil' => ['https://m.youtube.com/watch?v=abc', 'youtube'],
            'musescore' => ['https://musescore.com/user/1/scores/2', 'music-note-beamed'],
            'spotify' => ['https://open.spotify.com/track/1', 'spotify'],
            'piibel' => ['https://www.piibel.net/#q=Jh%203', 'book'],
            'wikipedia' => ['https://et.wikipedia.org/wiki/Martin_Luther', 'wikipedia'],
            'pdf mistahes domeenil' => ['https://example.com/failid/Laul.PDF', 'file-earmark-pdf'],
            'pdf youtube domeenil' => ['https://youtube.com/fail.pdf', 'file-earmark-pdf'],
            'word' => ['https://example.com/a.docx?x=1', 'file-earmark-word'],
            'musescore fail' => ['https://example.com/noodid.mscz', 'music-note-beamed'],
            'tundmatu' => ['https://example.com/leht', LinkIcon::URL],
            'sarnane domeen' => ['https://notyoutube.com/watch', LinkIcon::URL],
        ];
    }

    #[DataProvider('urls')]
    public function test_url_icon(string $url, string $expected): void
    {
        $link = new Link(['type' => LinkType::Url, 'url' => $url]);

        $this->assertSame($expected, LinkIcon::detect($link));
    }

    public function test_file_icon_uses_original_filename(): void
    {
        $pdf = new Link(['type' => LinkType::File, 'file_path' => 'links/abc123', 'original_filename' => 'Juhend.pdf']);
        $unknown = new Link(['type' => LinkType::File, 'file_path' => 'links/abc123', 'original_filename' => 'fail']);

        $this->assertSame('file-earmark-pdf', LinkIcon::detect($pdf));
        $this->assertSame(LinkIcon::FILE, LinkIcon::detect($unknown));
    }
}
