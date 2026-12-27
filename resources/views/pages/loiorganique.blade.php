@extends('layouts.app', ['page' => 'loiorganique'])

@section('title', "Vulgarisation loi organique - BCPAD")

@section('description', "Campagne de vulgarisation de la loi organique par le BCPAD : article et photos.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Vulgarisation loi organique</span>
            </nav>
            <h1>Vulgarisation loi organique</h1>
            <p>Campagne de sensibilisation et de vulgarisation de la loi organique auprès des communautés.</p>
        </div>
    </section>

    <section class="m-section m-gallery-page">
        <div class="container">
            <div class="m-doc-callout">
                <div>
                    <h2>Article sur la campagne de vulgarisation</h2>
                    <p>Télécharger l'article consacré à la campagne de vulgarisation de la loi organique.</p>
                </div>
                <a class="m-btn m-btn--primary" href="/assets/pdf/Article%20sur%20la%20campagne%20de%20vulgarisation%20de%20la%20loi%20organique.pdf" target="_blank" rel="noopener">
                    <i class="fa fa-file-pdf"></i> Lire l'article (PDF)
                </a>
            </div>
    @php
    $gallery = [
        [
            'id' => 'vulgarisation',
            'label' => 'Vulgarisation de la loi organique',
            'images' => [
                ['src' => '/assetsgallery/images/vulgarisation/1.jpg', 'caption' => 'Campagne de vulgarisation de la loi organique — photo 1'],
                ['src' => '/assetsgallery/images/vulgarisation/2.jpg', 'caption' => 'Campagne de vulgarisation de la loi organique — photo 2'],
                ['src' => '/assetsgallery/images/vulgarisation/3.jpg', 'caption' => 'Campagne de vulgarisation de la loi organique — photo 3'],
                ['src' => '/assetsgallery/images/vulgarisation/4.jpg', 'caption' => 'Campagne de vulgarisation de la loi organique — photo 4'],
            ],
        ],
    ];
    @endphp
            @include('partials.gallery', ['gallery' => $gallery, 'galleryId' => 'galerie-loi-organique', 'perPage' => 12])
        </div>
    </section>
</main>
@endsection
