<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class LegacyRedirectController extends Controller
{
    /**
     * Correspondance entre les anciennes pages (?page=xxx) et les nouvelles URLs.
     *
     * @var array<string, string>
     */
    private const PAGES = [
        'home' => '/',
        'blog' => '/actualites',
        'contact' => '/contact',
        'Operateur' => '/operateur',
        'maitreoeuvre' => '/maitre-oeuvre',
        'maitreouvrage' => '/maitre-ouvrage-delegue',
        'presentation' => '/presentation',
        'historique' => '/historique',
        'mission' => '/mission',
        'valeurs' => '/valeurs',
        'axeorientation' => '/axes-strategiques',
        'organesdeliberants' => '/organes-deliberants',
        'personelbcpad' => '/personnel',
        'personelbcpadb' => '/personnel-b',
        'partenaires' => '/partenaires',
        'tep' => '/tep',
        'loiorganique' => '/loi-organique',
        'realisation' => '/realisations',
        'services' => '/services',
        'activites' => '/activites',
        'gallerybcpad' => '/galerie',
        'videos' => '/videos',
    ];

    /**
     * Redirige les anciennes URLs (index.php?page=xxx) vers les nouvelles en 301.
     */
    public function handle(Request $request): RedirectResponse
    {
        // Évite que /index.php soit ajouté en préfixe des URLs générées.
        URL::forceRootUrl(rtrim((string) config('app.url'), '/'));

        $page = (string) $request->query('page', 'home');

        if ($page === 'post') {
            $id = (int) $request->query('id');

            abort_if($id <= 0, 404);

            return redirect()->to('/actualites/'.$id, 301);
        }

        abort_unless(isset(self::PAGES[$page]), 404);

        $url = self::PAGES[$page];

        if ($page === 'blog') {
            $currentPage = max(1, (int) $request->query('p', 1));

            if ($currentPage > 1) {
                $url .= '?page='.$currentPage;
            }
        }

        return redirect()->to($url, 301);
    }
}
