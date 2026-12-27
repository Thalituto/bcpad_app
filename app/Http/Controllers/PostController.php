<?php

namespace App\Http\Controllers;

use App\Models\Post;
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
     * Affiche un article publié et trois articles associés.
     */
    public function show(int $post): View
    {
        $post = Post::query()
            ->published()
            ->with('writer')
            ->findOrFail($post);

        $related = Post::query()
            ->published()
            ->with('writer')
            ->whereKeyNot($post->getKey())
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('pages.post', ['page' => 'post', 'post' => $post, 'related' => $related]);
    }
}
