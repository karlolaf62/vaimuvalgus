<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SongController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Otsingumootoritele (staatiline public/robots.txt ei tohi olemas olla, muidu serveerib veebiserver selle)
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

// Avalik pool
Route::get('/', HomeController::class)->name('home');

Route::get('/dokumendid', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/dokumendid/{categorySlug}', [DocumentController::class, 'index'])->name('documents.category');
Route::get('/dokument/{document:slug}', [DocumentController::class, 'show'])->name('documents.show');

// Peatüki (jutluse) täistekst: /jutlus/{id}-{pealkiri}
Route::get('/jutlus/{chapterKey}', [ChapterController::class, 'show'])
    ->where('chapterKey', '[0-9]{1,18}(-[a-z0-9-]*)?')
    ->name('chapters.show');

Route::get('/laulud', [SongController::class, 'index'])->name('songs.index');
Route::get('/laulud/{categorySlug}', [SongController::class, 'index'])->name('songs.category');
Route::get('/laul/{song:slug}', [SongController::class, 'show'])->name('songs.show');

Route::get('/autorid', [AuthorController::class, 'index'])->name('authors.index');
Route::get('/autor/{author:slug}', [AuthorController::class, 'show'])->name('authors.show');

// Infolehed (lingid jaluses)
Route::view('/autorioigus', 'info.copyright')->name('copyright');
Route::view('/privaatsus', 'info.privacy')->name('privacy');

// Sisselogimine; registreerimine, parooli lähtestamine ja e-posti kinnitamine on välja lülitatud
Auth::routes([
    'register' => false,
    'reset' => false,
    'confirm' => false,
    'verify' => false,
]);

// Administreerimisliides
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('categories', Admin\CategoryController::class)->except('show');

    Route::resource('documents', Admin\DocumentController::class)->except('show');
    Route::post('documents/{document}/move/{direction}', [Admin\DocumentController::class, 'move'])
        ->whereIn('direction', ['up', 'down'])
        ->name('documents.move');

    // Dokumendi peatükid (jutlused)
    Route::post('documents/{document}/chapters', [Admin\ChapterController::class, 'store'])->name('chapters.store');
    Route::post('documents/{document}/chapters/bulk', [Admin\ChapterController::class, 'bulk'])->name('chapters.bulk');
    Route::put('chapters/{chapter}', [Admin\ChapterController::class, 'update'])->name('chapters.update');
    // Eraldi muutmisleht: kõik andmed ja täistekst redaktoriga
    Route::get('chapters/{chapter}/edit', [Admin\ChapterTextController::class, 'edit'])->name('chapters.edit');
    Route::put('chapters/{chapter}/text', [Admin\ChapterTextController::class, 'update'])->name('chapters.update-text');
    Route::delete('chapters/{chapter}', [Admin\ChapterController::class, 'destroy'])->name('chapters.destroy');
    Route::post('chapters/{chapter}/move/{direction}', [Admin\ChapterController::class, 'move'])
        ->whereIn('direction', ['up', 'down'])
        ->name('chapters.move');

    Route::resource('songs', Admin\SongController::class)->except('show');

    Route::resource('authors', Admin\AuthorController::class)->except('show');

    // Salmiriba salmid
    Route::resource('verses', Admin\VerseController::class)->except('show');

    // Autorite sidumine dokumendi või muusikapalaga (morph map'i nimi), eemaldamine, järjestus
    Route::post('{authorableType}/{authorableId}/authors', [Admin\AuthorableController::class, 'store'])
        ->whereIn('authorableType', ['document', 'song'])
        ->whereNumber('authorableId')
        ->name('authorables.store');
    Route::delete('authorables/{authorable}', [Admin\AuthorableController::class, 'destroy'])->name('authorables.destroy');
    Route::post('authorables/{authorable}/move/{direction}', [Admin\AuthorableController::class, 'move'])
        ->whereIn('direction', ['up', 'down'])
        ->name('authorables.move');

    // Viited: lisamine dokumendile, muusikapalale või autorile (morph map'i nimi), muutmine, kustutamine, järjestus
    Route::post('{linkableType}/{linkableId}/links', [Admin\LinkController::class, 'store'])
        ->whereIn('linkableType', ['author', 'document', 'song'])
        ->whereNumber('linkableId')
        ->name('links.store');
    Route::put('links/{link}', [Admin\LinkController::class, 'update'])->name('links.update');
    Route::delete('links/{link}', [Admin\LinkController::class, 'destroy'])->name('links.destroy');
    Route::post('links/{link}/move/{direction}', [Admin\LinkController::class, 'move'])
        ->whereIn('direction', ['up', 'down'])
        ->name('links.move');

    // Suurte PDF-failide üleslaadimine tükkidena
    Route::post('uploads/chunk', [Admin\UploadController::class, 'chunk'])->name('uploads.chunk');
});
