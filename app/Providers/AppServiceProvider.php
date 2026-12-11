<?php

namespace App\Providers;

use App\Models\Author;
use App\Models\Document;
use App\Models\Song;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Polümorfsetes seostes salvestatakse lühinimi, mitte klassi nimi
        Relation::enforceMorphMap([
            'author' => Author::class,
            'document' => Document::class,
            'song' => Song::class,
        ]);

        // Arenduses annab vea, kui seos laaditakse märkamatult (N+1 päringud)
        Model::preventLazyLoading(! $this->app->isProduction());

        // Lehekülgedeks jaotus Bootstrap 5 stiilis
        Paginator::useBootstrapFive();

        // Avalikus serveris luuakse kõik lingid (sitemap, kanooniline URL) APP_URL-i alusel,
        // mitte päringu Host-päise järgi
        if ($this->app->isProduction()) {
            URL::forceRootUrl(config('app.url'));
        }
    }
}
