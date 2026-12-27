<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegacyRedirectController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/index.php', [LegacyRedirectController::class, 'handle'])->name('legacy.redirect');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.send');

Route::get('/actualites', [PostController::class, 'index'])->name('actualites.index');
Route::get('/actualites/{post}', [PostController::class, 'show'])->whereNumber('post')->name('actualites.show');

/*
|--------------------------------------------------------------------------
| Pages éditoriales (vues Blade figées)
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
    'personelbcpad' => 'personnel',
    'personelbcpadb' => 'personnel-b',
    'partenaires' => 'partenaires',
    'Operateur' => 'operateur',
    'maitreoeuvre' => 'maitre-oeuvre',
    'maitreouvrage' => 'maitre-ouvrage-delegue',
    'tep' => 'tep',
    'loiorganique' => 'loi-organique',
    'realisation' => 'realisations',
    'services' => 'services',
    'activites' => 'activites',
    'gallerybcpad' => 'galerie',
    'videos' => 'videos',
    'contact' => 'contact',
];

foreach ($staticPages as $key => $uri) {
    Route::view('/'.$uri, 'pages.'.$key, ['page' => $key])->name('pages.'.$key);
}
