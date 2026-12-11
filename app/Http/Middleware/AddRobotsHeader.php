<?php

namespace App\Http\Middleware;

use App\Support\Robots;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Lisab vastusele X-Robots-Tag päise, kui lehte ei tohi indekseerida (reeglid: App\Support\Robots)
class AddRobotsHeader
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($directive = Robots::directive($request)) {
            $response->headers->set('X-Robots-Tag', $directive);
        }

        return $response;
    }
}
