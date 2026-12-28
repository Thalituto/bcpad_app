<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\View\View;

class VideoController extends Controller
{
    /**
     * Affiche la page Vidéos BCPAD alimentée par l'admin.
     */
    public function index(): View
    {
        return view('pages.videos', [
            'page' => 'videos',
            'videos' => Video::visible(),
        ]);
    }
}
