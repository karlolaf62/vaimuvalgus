<?php

use App\Http\Middleware\AddRobotsHeader;
use App\Http\Middleware\LogRequestTiming;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Sisselogitud kasutaja suunatakse sisselogimislehelt halduse töölauale
        $middleware->redirectUsersTo('/admin');

        // Ajutine ajamõõtmine (REQUEST_TIMING=true); kõige välimine, et mõõta kogu päringut
        $middleware->prepend(LogRequestTiming::class);

        // Indekseerimise keelud (X-Robots-Tag): mitteavalik keskkond, haldus, otsingutulemused.
        // Grupi algusesse, et päis lisataks ka 'auth' suunamisele (prioriteediga 'auth' tõstetakse muidu ettepoole).
        $middleware->web(prepend: [AddRobotsHeader::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
