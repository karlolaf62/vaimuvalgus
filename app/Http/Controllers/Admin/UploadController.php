<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ChunkedUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Suurte PDF-failide üleslaadimine tükkidena (kasutab resources/js/chunked-upload.js)
class UploadController extends Controller
{
    public function chunk(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'upload_id' => ['required', 'uuid'],
            'offset' => ['required', 'integer', 'min:0'],
            'size' => ['required', 'integer', 'min:1', 'max:'.ChunkedUpload::maxSize()],
            'name' => ['required', 'string', 'max:255', 'regex:/\.pdf$/i'],
            'last' => ['required', 'boolean'],
            // Tükk ei tohi olla seadistatud tükist suurem (KB, +1 ümardamise varu)
            'chunk' => ['required', 'file', 'max:'.((int) ceil(ChunkedUpload::chunkSize() / 1024) + 1)],
        ], [
            'size.max' => 'Fail on liiga suur (max '.config('uploads.max_mb').' MB).',
            'name.regex' => 'Lubatud on ainult PDF-failid.',
        ]);

        $userId = $request->user()->id;

        // Uue üleslaadimise alguses koristatakse vanad pooleli jäänud failid
        if ((int) $validated['offset'] === 0) {
            ChunkedUpload::cleanup();
        }

        $received = ChunkedUpload::append($userId, $validated['upload_id'], (int) $validated['offset'], $request->file('chunk'));

        $complete = $request->boolean('last');

        if ($complete) {
            ChunkedUpload::finish($userId, $validated['upload_id'], (int) $validated['size'], $validated['name']);
        }

        return response()->json(['received' => $received, 'complete' => $complete]);
    }
}
