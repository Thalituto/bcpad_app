<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Affiche la galerie « Quelques réalisations du BCPAD en images » alimentée par l'admin.
     */
    public function index(): View
    {
        return view('pages.gallerybcpad', [
            'page' => 'gallerybcpad',
            'gallery' => GalleryImage::groupedForGallery(),
        ]);
    }
}
