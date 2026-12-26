<?php

namespace App\Support;

use Illuminate\Http\Request;

// Otsingumootorite reeglid: X-Robots-Tag päis (App\Http\Middleware\AddRobotsHeader) ja robots.txt sisu
class Robots
{
    // Indekseerimise keeld päringu vastusele või null, kui leht on indekseeritav
    public static function directive(Request $request): ?string
    {
        // Arendus- ja testserver ei tohi otsingusse sattuda
        if (! app()->isProduction()) {
            return 'noindex, nofollow';
        }

        // Haldus ja sisselogimine; sisselogitud kasutaja näeb ka mustandite eelvaadet
        // (otsingurobot ei logi kunagi sisse, seega avalike lehtede indekseerimist see ei mõjuta)
        if ($request->is('admin', 'admin/*', 'login', 'logout') || $request->user()) {
            return 'noindex, nofollow';
        }

        // Otsingutulemused: lehte ei indekseerita, kuid tulemuste linke võib järgida
        if ($request->filled('q')) {
            return 'noindex, follow';
        }

        // Peatükkide täistekstid: kuni korrektuur on tegemata, ei indekseerita (config/seo.php)
        if ($request->routeIs('chapters.show') && ! config('seo.index_chapters')) {
            return 'noindex, follow';
        }

        return null;
    }

    // robots.txt sisu: avalikus serveris kõik lubatud koos sitemapi aadressiga, mujal kõik keelatud
    public static function txt(): string
    {
        if (! app()->isProduction()) {
            return "User-agent: *\nDisallow: /\n";
        }

        return "User-agent: *\nDisallow:\n\nSitemap: ".route('sitemap')."\n";
    }
}
