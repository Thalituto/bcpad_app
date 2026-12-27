<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil (deux derniers articles publiés).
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

        return view('pages.home', ['page' => 'home', 'posts' => $posts]);
    }
}
