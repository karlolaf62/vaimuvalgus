<?php

namespace App\Support;

// Staatiliste failide (public/build, public/vendor) URL-id koos versiooniga
class Asset
{
    /**
     * Tagastab faili URL-i, mille lõpus on ?v=<muutmisaeg>, et brauser laadiks
     * uue versiooni kohe pärast ümberehitamist (failinimed on kindlad, ilma räsita).
     *
     * @param  string  $path  tee public kausta suhtes, nt 'build/style/app.css'
     */
    public static function url(string $path): string
    {
        $url = asset($path);
        $file = public_path($path);

        return is_file($file) ? $url.'?v='.filemtime($file) : $url;
    }
}
