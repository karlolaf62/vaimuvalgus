<?php

namespace App\Support;

use App\Enums\LinkType;
use App\Models\Link;

// Viite ikooni (Bootstrap Icons) tuvastamine faililaiendi ja veebiaadressi domeeni järgi
class LinkIcon
{
    // Vaikeikoonid
    public const URL = 'link-45deg';

    public const FILE = 'file-earmark';

    // Faililaiend => ikoon (kehtib nii üles laaditud failidele kui ka URL-idele, mis viitavad failile)
    private const EXTENSIONS = [
        'pdf' => 'file-earmark-pdf',
        'doc' => 'file-earmark-word',
        'docx' => 'file-earmark-word',
        'odt' => 'file-earmark-word',
        'rtf' => 'file-earmark-word',
        'xls' => 'file-earmark-excel',
        'xlsx' => 'file-earmark-excel',
        'ods' => 'file-earmark-excel',
        'ppt' => 'file-earmark-ppt',
        'pptx' => 'file-earmark-ppt',
        'odp' => 'file-earmark-ppt',
        'txt' => 'file-earmark-text',
        // Noodid
        'mscz' => 'music-note-beamed',
        'mscx' => 'music-note-beamed',
        'mxl' => 'music-note-beamed',
        'musicxml' => 'music-note-beamed',
        'mid' => 'music-note-beamed',
        'midi' => 'music-note-beamed',
        // Heli ja video
        'mp3' => 'file-earmark-music',
        'wav' => 'file-earmark-music',
        'ogg' => 'file-earmark-music',
        'flac' => 'file-earmark-music',
        'm4a' => 'file-earmark-music',
        'mp4' => 'file-earmark-play',
        'webm' => 'file-earmark-play',
        'mov' => 'file-earmark-play',
        // Pildid ja arhiivid
        'jpg' => 'file-earmark-image',
        'jpeg' => 'file-earmark-image',
        'png' => 'file-earmark-image',
        'webp' => 'file-earmark-image',
        'gif' => 'file-earmark-image',
        'zip' => 'file-earmark-zip',
        'rar' => 'file-earmark-zip',
        '7z' => 'file-earmark-zip',
    ];

    // Domeen => ikoon (kehtib ka alamdomeenidele, nt m.youtube.com)
    private const HOSTS = [
        'youtube.com' => 'youtube',
        'youtu.be' => 'youtube',
        'vimeo.com' => 'vimeo',
        'spotify.com' => 'spotify',
        'music.apple.com' => 'apple',
        'podcasts.apple.com' => 'apple',
        'soundcloud.com' => 'soundwave',
        // Noodid
        'musescore.com' => 'music-note-beamed',
        'musescore.org' => 'music-note-beamed',
        'noteflight.com' => 'music-note-beamed',
        'flat.io' => 'music-note-beamed',
        // Piibel
        'piibel.net' => 'book',
        'bible.com' => 'book',
        'biblegateway.com' => 'book',
        // Muu
        'wikipedia.org' => 'wikipedia',
        'facebook.com' => 'facebook',
        'fb.watch' => 'facebook',
        'instagram.com' => 'instagram',
        'drive.google.com' => 'google',
        'docs.google.com' => 'google',
    ];

    // Ikooni nimi viite jaoks (ilma 'bi-' eesliiteta)
    public static function detect(Link $link): string
    {
        if ($link->type === LinkType::File) {
            return self::forExtension($link->original_filename ?: $link->file_path) ?? self::FILE;
        }

        $url = (string) $link->url;

        // Failile viitav aadress (nt .../laul.pdf) saab faili ikooni sõltumata domeenist
        return self::forExtension(parse_url($url, PHP_URL_PATH) ?: '')
            ?? self::forHost(parse_url($url, PHP_URL_HOST) ?: '')
            ?? self::URL;
    }

    private static function forExtension(?string $path): ?string
    {
        $extension = mb_strtolower(pathinfo((string) $path, PATHINFO_EXTENSION));

        return self::EXTENSIONS[$extension] ?? null;
    }

    private static function forHost(string $host): ?string
    {
        $host = mb_strtolower($host);

        foreach (self::HOSTS as $domain => $icon) {
            if ($host === $domain || str_ends_with($host, '.'.$domain)) {
                return $icon;
            }
        }

        return null;
    }
}
