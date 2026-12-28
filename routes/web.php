<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegacyRedirectController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\VideoController;
use App\Http\Middleware\TrackVisit;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pages éditoriales (vues Blade)
|--------------------------------------------------------------------------
| Clé = nom de la vue dans resources/views/pages, valeur = segment d'URL.
*/

$staticPages = [
    'presentation' => 'presentation',
    'historique' => 'historique',
    'mission' => 'mission',
    'valeurs' => 'valeurs',
    'axeorientation' => 'axes-strategiques',
    'organesdeliberants' => 'organes-deliberants',
    'partenaires' => 'partenaires',
    'Operateur' => 'operateur',
    'maitreoeuvre' => 'maitre-oeuvre',
    'maitreouvrage' => 'maitre-ouvrage-delegue',
    'tep' => 'tep',
    'loiorganique' => 'loi-organique',
    'realisation' => 'realisations',
    'services' => 'services',
    'activites' => 'activites',
    'contact' => 'contact',
];

/*
|--------------------------------------------------------------------------
| Routes publiques (limitées à 180 requêtes/minute par IP)
|--------------------------------------------------------------------------
*/

Route::middleware(['throttle:public-site', TrackVisit::class])->group(function () use ($staticPages): void {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/index.php', [LegacyRedirectController::class, 'handle'])->name('legacy.redirect');

    Route::get('/actualites', [PostController::class, 'index'])->name('actualites.index');
    Route::get('/actualites/{id}', [PostController::class, 'legacyRedirect'])->whereNumber('id')->name('actualites.legacy');
    Route::get('/actualites/{post}', [PostController::class, 'show'])
        ->where('post', '[a-z0-9]+(?:-[a-z0-9]+)*')
        ->name('actualites.show');

    Route::get('/personnel', [TeamController::class, 'index'])->name('pages.personelbcpad');
    Route::get('/galerie', [GalleryController::class, 'index'])->name('pages.gallerybcpad');
    Route::get('/videos', [VideoController::class, 'index'])->name('pages.videos');
    Route::redirect('/personnel-b', '/personnel', 301)->name('pages.personelbcpadb');

    foreach ($staticPages as $key => $uri) {
        Route::view('/'.$uri, 'pages.'.$key, ['page' => $key])->name('pages.'.$key);
    }

    // Formulaire de contact : 5 envois par minute et par IP.
    Route::post('/contact', [ContactController::class, 'store'])
        ->middleware('throttle:contact')
        ->name('contact.send');
});
