@extends('layouts.app', ['page' => 'maitreoeuvre'])

@section('title', "Maître d'œuvre - BCPAD")

@section('description', "Le BCPAD est Maître d'œuvre en eau et assainissement et en infrastructures de base : forages, citernes, latrines, pistes rurales, ponts et bâtiments.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Services</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Maître d'œuvre</span>
            </nav>
            <h1>BCPAD-Maître d’œuvre</h1>
            <p>Eau et assainissement, infrastructures de base : des réalisations concrètes au service des communautés.</p>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="m-narrow">
                <span class="m-rule"></span>
                <h2>Le BCPAD, maître d’œuvre</h2>
                <p class="m-lead">Le BCPAD est Maître d’œuvre dans les filières suivantes :</p>
            </div>

            <div class="m-cards">
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-tint"></i></span>
                    <h3>Eau et assainissement</h3>
                    <p>Aménagement des sources, construction des citernes ferrociment, forage avec pompes manuelles, construction des latrines, douches et incinérateurs.</p>
                </article>
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-road"></i></span>
                    <h3>Infrastructures de base</h3>
                    <p>Pistes rurales, dalots, ponts et bâtiments.</p>
                </article>
            </div>
        </div>
    </section>

    @php
        $projets = [
            ['src' => '/assets/img/projetimg/forage.jpg', 'caption' => 'Forage Nsundi Kapita Longo, Luozi'],
            ['src' => '/assets/img/projetimg/incinerateur.jpg', 'caption' => 'Incinérateur, Kuilu-Ngongo'],
            ['src' => '/assets/img/projetimg/citerne.jpg', 'caption' => 'Citerne ferro-ciment 12 000 litres, Kinshasa'],
            ['src' => '/assets/img/projetimg/Douches%20et%20latrines.jpg', 'caption' => 'Douches et latrines, Kwilu Ngongo'],
            ['src' => '/assets/img/projetimg/route.jpg', 'caption' => 'Réhabilitation de pistes rurales'],
            ['src' => '/assets/img/projetimg/EPA%20Nkeban.jpg', 'caption' => 'C.S. Athénée'],
            ['src' => '/assets/img/projetimg/Pont%20NDUNDJI.jpg', 'caption' => 'Pont Ndundji, axe Muanda'],
            ['src' => '/assets/img/projetimg/EP2%20Madimba.jpg', 'caption' => 'EP 2 Madimba'],
            ['src' => '/assets/img/projetimg/routr.jpg', 'caption' => 'Ouverture de piste rurale, Luozi'],
        ];

        $gallery = [
            [
                'id' => 'realisations',
                'label' => 'Réalisations',
                'images' => $projets,
            ],
        ];
    @endphp

    <section class="m-section m-gallery-page m-section--flush-top">
        <div class="container">
            <header class="m-head">
                <div class="m-head__text">
                    <span class="m-head__rule"></span>
                    <h2>Quelques réalisations du BCPAD</h2>
                    <p>Forages, citernes, latrines, pistes rurales, ponts et bâtiments réalisés par le BCPAD.</p>
                </div>
            </header>

            @include('partials.gallery', ['gallery' => $gallery, 'galleryId' => 'galerie-maitre-oeuvre', 'perPage' => 9])
        </div>
    </section>
</main>
@endsection
