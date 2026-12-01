<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;

// Autori portree töötlemine ja salvestamine
class AuthorPhoto
{
    public const WIDTH = 600;

    public const HEIGHT = 800;

    public const DIRECTORY = 'authors';

    /**
     * Kärbib pildi keskelt 3:4 portreeks, vähendab max 600×800 px-ni
     * (väiksemat pilti ei suurendata) ja salvestab WebP-na public kettale.
     *
     * @return string failitee public kettal, nt 'authors/abc....webp'
     */
    public static function store(UploadedFile $file): string
    {
        $encoded = Image::decodePath($file->getRealPath())
            ->coverDown(self::WIDTH, self::HEIGHT)
            ->encode(new WebpEncoder(quality: 82, strip: true));

        $path = self::DIRECTORY.'/'.Str::random(40).'.webp';
        Storage::disk('public')->put($path, $encoded->toString());

        return $path;
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
