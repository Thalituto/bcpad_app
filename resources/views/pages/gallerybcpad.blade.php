@extends('layouts.app', ['page' => 'gallerybcpad'])

@section('title', "Galerie - BCPAD")

@section('description', "Galerie photos des réalisations du BCPAD : ponts et routes, écoles, centres de santé, bâtiments, eau et assainissement, équipements.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Galerie</span>
            </nav>
            <h1>Quelques réalisations du BCPAD en images</h1>
        </div>
    </section>

    <section class="m-section m-gallery-page">
        <div class="container">
            @include('partials.gallery', ['gallery' => $gallery, 'galleryId' => 'galerie-realisations', 'perPage' => 12])
        </div>
    </section>
</main>
@endsection
