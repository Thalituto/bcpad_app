@extends('layouts.app', ['page' => 'presentation'])

@section('title', 'Présentation - BCPAD')

@section('description', "Présentation du BCPAD : bureau technique de la Communauté Évangélique du Congo (BCPAD-CEC) et ONG de développement (BCPAD-ONGD 23ème CEC).")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Qui sommes-nous ?</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Présentation</span>
            </nav>
            <h1>Présentation du BCPAD</h1>
            <p>Un bureau technique de la CEC et une ONG de développement au service des communautés.</p>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="m-split m-split--media-wide">
                <figure class="m-figure m-figure--offset">
                    <img src="/assets/img/presentation/Bureau%20BCPAD.jpg" alt="Siège du BCPAD">
                </figure>
                <div>
                    <span class="m-rule"></span>
                    <h2>Le Bureau de Coordination et d’Appui aux Actions de Développement</h2>
                    <p class="m-lead">
                        Le Bureau de Coordination et d’Appui aux Actions de Développement (BCPAD) est une œuvre de la Communauté Évangélique du Congo (23<sup>e</sup> CEC).
                    </p>
                    <p>
                        Il intervient pour l’amélioration des conditions de vie des communautés à travers l’ingénierie de projets, la maîtrise d’œuvre et la maîtrise d’ouvrage déléguée.
                    </p>
                </div>
            </div>

            <div class="m-cards">
                <article class="m-card">
                    <span class="m-card__tag">Bureau technique</span>
                    <h3>BCPAD-CEC</h3>
                    <p>Un Bureau Technique au rang des départements dans la Communauté Évangélique du Congo (CEC).</p>
                </article>
                <article class="m-card">
                    <span class="m-card__tag">ONG de développement</span>
                    <h3>BCPAD-ONGD</h3>
                    <p>Une Organisation Non Gouvernementale de Développement de la Communauté Évangélique du Congo (ONGD BCPAD-23<sup>e</sup> CEC).</p>
                </article>
            </div>

            <div class="m-panel">
                <h2>La structure organisationnelle du BCPAD</h2>
                <p>La structure organisationnelle du BCPAD se présente de la manière suivante :</p>
                <div class="m-panel__media">
                    <img src="/assets/img/presentation/orni.png" alt="Organigramme du BCPAD" loading="lazy">
                </div>
            </div>

            <div class="m-panel">
                <h2>Rayon d’action du BCPAD</h2>
                <p>Le rayon d’action du BCPAD sur la carte :</p>
                <div class="m-panel__media">
                    <img src="/assets/img/presentation/rayonda.png" alt="Carte du rayon d'action du BCPAD" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <section class="m-counters" aria-label="Le BCPAD en chiffres">
        <div class="container">
            <div class="m-counters__grid">
                <div class="m-counter">
                    <i class="fa fa-briefcase"></i>
                    <h3 class="timer count-title count-number" data-to="28" data-speed="1500">28</h3>
                    <p class="count-text">Années d’expérience</p>
                </div>
                <div class="m-counter">
                    <i class="fa fa-file-alt"></i>
                    <h3 class="timer count-title count-number" data-to="5" data-speed="1500">5</h3>
                    <p class="count-text">Rapports publiés</p>
                </div>
                <a href="/assets/pdf/RéalisationsBCPAD.pdf#toolbar=0" class="m-counter m-counter--link" target="_blank" rel="noopener">
                    <i class="fa fa-building"></i>
                    <h3 class="timer count-title count-number" data-to="110" data-speed="1500">110</h3>
                    <p class="count-text">Projets réalisés</p>
                </a>
                <a href="{{ route('pages.partenaires') }}" class="m-counter m-counter--link">
                    <i class="fa fa-handshake"></i>
                    <h3 class="timer count-title count-number" data-to="11" data-speed="1500">11</h3>
                    <p class="count-text">Partenaires</p>
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
