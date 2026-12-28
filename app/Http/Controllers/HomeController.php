<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use App\Models\Post;
use App\Models\Slide;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil (slides, deux derniers articles publiés).
     */
    public function index(Request $request, LegacyRedirectController $legacy): View|RedirectResponse
    {
        if ($request->filled('page')) {
            return $legacy->handle($request);
        }

        $posts = Post::query()
            ->published()
            ->with('writer')
            ->latest('published_at')
            ->limit(2)
            ->get();

        $slides = Slide::query()->active()->get();

        if ($slides->isEmpty()) {
            $slides = collect(Slide::DEFAULTS)->map(static fn (array $attributes): Slide => new Slide([...$attributes, 'is_active' => true]));
        }

        return view('pages.home', [
            'page' => 'home',
            'posts' => $posts,
            'slides' => $this->slidesForView($slides),
            'videos' => Video::visible(),
            'galleryHighlights' => GalleryImage::highlights(),
        ]);
    }

    /**
     * Garantit une collection de slides prête pour la vue (valeurs par défaut comprises).
     *
     * @param  Collection<int, Slide>  $slides
     * @return Collection<int, Slide>
     */
    private function slidesForView(Collection $slides): Collection
    {
        return $slides->values();
    }
}
