<?php

namespace App\Observers;

use App\Models\Activity;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostObserver
{
    public function created(Post $post): void
    {
        $this->log('post.created', "Article créé : {$post->title}", $post);
    }

    public function updated(Post $post): void
    {
        $this->log('post.updated', "Article modifié : {$post->title}", $post);
    }

    public function deleted(Post $post): void
    {
        $this->log('post.deleted', "Article supprimé : {$post->title}", $post);
    }

    private function log(string $action, string $description, Post $post): void
    {
        if (Auth::check()) {
            Activity::log($action, $description, $post);
        }
    }
}
