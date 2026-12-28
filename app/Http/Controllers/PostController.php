<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Liste paginée des articles publiés (12 par page).
     */
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->published()
            ->with('writer')
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('pages.blog', ['page' => 'blog', 'posts' => $posts]);
    }

    /**
     * Affiche un article publié par son slug et trois articles associés.
     */
    public function show(string $post): View
    {
        $post = Post::query()
            ->published()
            ->with('writer')
            ->where('slug', $post)
            ->firstOrFail();

        $related = Post::query()
            ->published()
            ->with('writer')
            ->whereKeyNot($post->getKey())
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('pages.post', ['page' => 'post', 'post' => $post, 'related' => $related]);
    }

    /**
     * Redirige les anciennes URLs numériques (/actualites/39) vers l'URL canonique par slug.
     */
    public function legacyRedirect(int $id): RedirectResponse
    {
        $post = Post::query()
            ->published()
            ->whereKey($id)
            ->firstOrFail();

        return redirect()->route('actualites.show', $post, 301);
    }
}
