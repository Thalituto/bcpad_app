@extends('layouts.app', ['page' => 'mission'])

@section('title', 'Mission et vision - BCPAD')

@section('description', "La vision et la mission du BCPAD : le développement de tout homme et de tout l'homme par l'amélioration des conditions de vie des communautés de base.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Qui sommes-nous ?</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Mission et vision</span>
            </nav>
            <h1>Mission et vision</h1>
            <p>Le développement de tout homme et de tout l’homme, au service des communautés de base.</p>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="m-split">
                <figure class="m-figure m-figure--offset">
                    <img src="/assets/img/mission/vision.png" alt="La vision du BCPAD" loading="lazy">
                </figure>
                <div>
                    <span class="m-rule"></span>
                    <h2>La vision du BCPAD</h2>
                    <p class="m-lead">
                        Le BCPAD aspire une société émergente, libérée et capable de se prendre en charge, jouissant de son bien-être et de la dignité humaine.
                    </p>
                </div>
            </div>

            <div class="m-split">
                <div>
                    <span class="m-rule"></span>
                    <h2>La mission du BCPAD</h2>
                    <p class="m-lead">
                        Le BCPAD a pour mission le développement de tout homme et de tout l’homme par l’amélioration des conditions de vie des communautés de base dans le rayon d’action de la CEC.
                    </p>
                    <p>
                        En ce qui concerne la branche du BCPAD-ONGD, son rayon d’action s’étend aussi dans les autres provinces et en dehors de la République Démocratique du Congo.
                    </p>
                </div>
                <figure class="m-figure m-figure--offset">
                    <img src="/assets/img/mission/mission.jpg" alt="La mission du BCPAD" loading="lazy">
                </figure>
            </div>

            <div class="m-cta">
                <div>
                    <h2>Découvrir les valeurs qui guident le BCPAD</h2>
                    <p>Éthique chrétienne, travail et prière, respect de la dignité humaine.</p>
                </div>
                <a href="{{ route('pages.valeurs') }}" class="m-btn m-btn--ghost">Nos valeurs</a>
            </div>
        </div>
    </section>
</main>
@endsection
