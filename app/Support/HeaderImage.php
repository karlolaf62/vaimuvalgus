<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;

// Dokumendi päise pildi töötlemine ja salvestamine
class HeaderImage
{
    public const WIDTH = 1600;

    public const HEIGHT = 900;

    public const DIRECTORY = 'headers';

    /**
     * Kärbib pildi keskelt 16:9 kuvasuhtele, vähendab max 1600×900 px-ni
     * (väiksemat pilti ei suurendata) ja salvestab WebP-na public kettale.
     *
     * @return string failitee public kettal, nt 'headers/abc....webp'
     */
    public static function store(UploadedFile $file): string
    {
        $encoded = Image::decodePath($file->getRealPath())
            ->coverDown(self::WIDTH, self::HEIGHT)
            ->encode(new WebpEncoder(quality: 80, strip: true));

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
