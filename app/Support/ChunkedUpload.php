<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

// Suure faili üleslaadimine tükkidena (ilma lisapaketita).
//
// 1. Brauser saadab faili järjest tükkidena; iga tükk lisatakse faili lõppu:
//      storage/app/private/chunks/{kasutaja}/{upload_id}.part
// 2. Viimase tüki järel kontrollitakse suurust ja PDF-i päist; fail nimetatakse ümber .pdf-iks
//    ja kõrvale kirjutatakse .json (algne failinimi, suurus).
// 3. Viite salvestamisel võetakse valmis fail upload_id järgi ja liigutatakse public kettale.
//
// Pooleli jäänud failid kustutatakse automaatselt (config('uploads.stale_hours')).
class ChunkedUpload
{
    private const DIRECTORY = 'chunks';

    // Suurim lubatud faili suurus baitides
    public static function maxSize(): int
    {
        return config('uploads.max_mb') * 1024 * 1024;
    }

    // Tüki suurus baitides: seadistatud väärtus, kuid alati serveri PHP piirangutest väiksem
    public static function chunkSize(): int
    {
        $configured = config('uploads.chunk_mb') * 1024 * 1024;
        $phpLimit = min(static::iniBytes('upload_max_filesize'), static::iniBytes('post_max_size'));

        // Varu vormi teiste väljade jaoks
        return max(256 * 1024, min($configured, $phpLimit - 256 * 1024));
    }

    /**
     * Lisab tüki faili lõppu. $offset on tüki algus failis; korduvalt saadetud tükk
     * (nt ühenduse katkemise järel) võetakse vastu, kuid teist korda ei lisata.
     *
     * @return int faili suurus pärast lisamist
     */
    public static function append(int $userId, string $uploadId, int $offset, UploadedFile $chunk): int
    {
        $path = static::path($userId, $uploadId, 'part');
        File::ensureDirectoryExists(dirname($path));
        clearstatcache(true, $path);

        $current = is_file($path) ? filesize($path) : 0;
        $chunkSize = $chunk->getSize();

        // Sama tükk uuesti (eelmine vastus jäi brauserini jõudmata)
        if ($offset + $chunkSize === $current) {
            return $current;
        }

        // Tükid peavad tulema järjest
        if ($offset !== $current) {
            throw new HttpException(409, 'Tükk ei sobi faili jätkuks.');
        }

        if ($current + $chunkSize > static::maxSize()) {
            throw new HttpException(413, 'Fail on liiga suur.');
        }

        $in = fopen($chunk->getRealPath(), 'rb');
        $out = fopen($path, 'ab');
        stream_copy_to_stream($in, $out);
        fclose($in);
        fclose($out);

        clearstatcache(true, $path);

        return filesize($path);
    }

    /**
     * Lõpetab üleslaadimise: kontrollib suurust ja et tegemist on PDF-iga.
     */
    public static function finish(int $userId, string $uploadId, int $expectedSize, string $originalName): void
    {
        $part = static::path($userId, $uploadId, 'part');
        clearstatcache(true, $part);

        if (! is_file($part) || filesize($part) !== $expectedSize) {
            @unlink($part);

            throw ValidationException::withMessages(['file' => 'Fail jõudis serverisse poolikuna. Proovi uuesti.']);
        }

        // PDF-fail algab alati märkidega "%PDF-"
        $handle = fopen($part, 'rb');
        $header = fread($handle, 5);
        fclose($handle);

        if ($header !== '%PDF-') {
            @unlink($part);

            throw ValidationException::withMessages(['file' => 'Fail ei ole PDF.']);
        }

        rename($part, static::path($userId, $uploadId, 'pdf'));
        file_put_contents(static::path($userId, $uploadId, 'json'), json_encode([
            'name' => mb_substr($originalName, 0, 255),
            'size' => $expectedSize,
        ]));
    }

    /**
     * Valmis fail viite jaoks: liigutatakse public kettale kausta links/.
     *
     * @return array{path: string, name: string, size: int} path = tee public kettal
     */
    public static function claim(int $userId, string $uploadId): array
    {
        $pdf = static::path($userId, $uploadId, 'pdf');
        $meta = static::path($userId, $uploadId, 'json');

        if (! is_file($pdf) || ! is_file($meta)) {
            throw ValidationException::withMessages(['file' => 'Üleslaaditud faili ei leitud. Laadi fail uuesti.'])
                ->errorBag('link');
        }

        $info = json_decode(file_get_contents($meta), true);
        $target = 'links/'.Str::random(40).'.pdf';

        $absolute = Storage::disk('public')->path($target);
        File::ensureDirectoryExists(dirname($absolute));
        File::move($pdf, $absolute);
        @unlink($meta);

        return ['path' => $target, 'name' => $info['name'], 'size' => $info['size']];
    }

    // Kustutab pooleli jäänud ja kasutamata failid (kõigi kasutajate omad)
    public static function cleanup(): void
    {
        $limit = now()->subHours(config('uploads.stale_hours'))->getTimestamp();

        foreach (Storage::disk('local')->allFiles(self::DIRECTORY) as $file) {
            if (Storage::disk('local')->lastModified($file) < $limit) {
                Storage::disk('local')->delete($file);
            }
        }
    }

    private static function path(int $userId, string $uploadId, string $extension): string
    {
        return Storage::disk('local')->path(self::DIRECTORY."/{$userId}/{$uploadId}.{$extension}");
    }

    // php.ini suurus baitides ('8M', '2G', '512K'; 0 = piiramatu)
    private static function iniBytes(string $key): int
    {
        $value = trim((string) ini_get($key));

        if ($value === '' || $value === '0' || $value === '-1') {
            return PHP_INT_MAX;
        }

        $number = (int) $value;

        return match (strtoupper(substr($value, -1))) {
            'G' => $number * 1024 ** 3,
            'M' => $number * 1024 ** 2,
            'K' => $number * 1024,
            default => $number,
        };
    }
}
