<?php

namespace App\Http\Controllers;

use App\Support\Robots;
use App\Support\Sitemap;
use Illuminate\Http\Response;

// Otsingumootoritele mõeldud failid: robots.txt ja sitemap.xml
class SeoController extends Controller
{
    public function robots(): Response
    {
        return response(Robots::txt())->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        return response()
            ->view('sitemap', ['entries' => Sitemap::entries()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
