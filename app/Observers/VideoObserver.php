<?php

namespace App\Observers;

use App\Models\Activity;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;

class VideoObserver
{
    public function created(Video $video): void
    {
        $this->log('video.created', "Vidéo ajoutée : {$video->title}", $video);
    }

    public function updated(Video $video): void
    {
        $this->log('video.updated', "Vidéo modifiée : {$video->title}", $video);
    }

    public function deleted(Video $video): void
    {
        $this->log('video.deleted', "Vidéo supprimée : {$video->title}", $video);
    }

    private function log(string $action, string $description, Video $video): void
    {
        if (Auth::check()) {
            Activity::log($action, $description, $video);
        }
    }
}
