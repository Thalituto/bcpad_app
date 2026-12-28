<?php

namespace App\Observers;

use App\Models\Activity;
use App\Models\GalleryImage;
use Illuminate\Support\Facades\Auth;

class GalleryImageObserver
{
    public function created(GalleryImage $image): void
    {
        $this->log('gallery.created', 'Photo de galerie ajoutée : '.$image->title, $image);
    }

    public function updated(GalleryImage $image): void
    {
        $this->log('gallery.updated', 'Photo de galerie modifiée : '.$image->title, $image);
    }

    public function deleted(GalleryImage $image): void
    {
        $this->log('gallery.deleted', 'Photo de galerie supprimée : '.$image->title, $image);
    }

    private function log(string $action, string $description, GalleryImage $image): void
    {
        if (Auth::check()) {
            Activity::log($action, $description, $image);
        }
    }
}
