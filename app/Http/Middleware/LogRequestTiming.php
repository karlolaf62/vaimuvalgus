<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

// Ajutine ajamõõtmine: iga päringu kohta üks rida faili storage/logs/timing.log.
// Sisselülitamine: .env failis REQUEST_TIMING=true, seejärel php artisan config:clear.
//
// Rea väljad (millisekundites):
//   queue     – serveri päringu vastuvõtmisest (REQUEST_TIME_FLOAT) kuni PHP skripti alguseni;
//               suur väärtus = ootamine PHP protsessi järel. Väike, kuigi brauser ootab kaua =
//               viivitus on enne PHP-d (veebiserver, turvafilter)
//   boot      – Laraveli käivitus kuni selle vahevarani
//   pre_view  – vahevarad, sessioon, autentimine, valideerimine, kontroller (kuni esimese vaateni)
//   render    – vaadete renderdamine kuni vastus on valmis (ilma vaadeteta päringul 0)
//   finish    – vastuse saatmine ja terminate (sh sessiooni salvestamine, Debugbar)
//   db        – päringute arv / kogusumma, slowest – aeglaseim päring
class LogRequestTiming
{
    // Staatilised, sest terminate() kutsutakse välja uue objektiga
    private static float $start = 0;

    private static ?float $firstView = null;

    private static float $handled = 0;

    private static int $views = 0;

    private static int $queries = 0;

    private static float $queryMs = 0;

    private static float $slowestMs = 0;

    private static string $slowestSql = '';

    public function handle(Request $request, Closure $next): Response
    {
        if (! config('app.request_timing')) {
            return $next($request);
        }

        self::$start = microtime(true);

        DB::listen(function (QueryExecuted $query) {
            self::$queries++;
            self::$queryMs += $query->time;

            if ($query->time > self::$slowestMs) {
                self::$slowestMs = $query->time;
                self::$slowestSql = $query->sql;
            }
        });

        // Iga vaate (ka @include) loomisel
        Event::listen('creating: *', function () {
            self::$firstView ??= microtime(true);
            self::$views++;
        });

        $response = $next($request);
        self::$handled = microtime(true);

        return $response;
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! config('app.request_timing') || ! self::$start) {
            return;
        }

        $end = microtime(true);
        $ms = fn (float $from, float $to) => (int) round(($to - $from) * 1000);
        $appStart = defined('LARAVEL_START') ? LARAVEL_START : self::$start;
        $viewStart = self::$firstView ?? self::$handled;

        $line = sprintf(
            '%s %s %d | queue=%d total=%d boot=%d pre_view=%d render=%d finish=%d | db=%dq/%dms slowest=%dms [%s] | views=%d mem=%dMB',
            $request->method(),
            '/'.ltrim($request->path(), '/'),
            $response->getStatusCode(),
            $ms((float) $request->server('REQUEST_TIME_FLOAT', $appStart), $appStart),
            $ms($appStart, $end),
            $ms($appStart, self::$start),
            $ms(self::$start, $viewStart),
            $ms($viewStart, self::$handled),
            $ms(self::$handled, $end),
            self::$queries,
            (int) round(self::$queryMs),
            (int) round(self::$slowestMs),
            Str::limit(self::$slowestSql, 120),
            self::$views,
            (int) round(memory_get_peak_usage(true) / 1048576),
        );

        Log::build([
            'driver' => 'single',
            'path' => storage_path('logs/timing.log'),
        ])->info($line);
    }
}
