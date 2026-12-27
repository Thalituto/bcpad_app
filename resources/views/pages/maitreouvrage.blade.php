@extends('layouts.app', ['page' => 'maitreouvrage'])

@section('title', "Maître d'ouvrage délégué - BCPAD")

@section('description', "Le BCPAD est Maître d'ouvrage délégué, comme Agence Locale d'Exécution (ALE), en eau et assainissement, infrastructures de base et équipements.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Services</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Maître d'ouvrage délégué</span>
            </nav>
            <h1>BCPAD-Maître d’ouvrage délégué</h1>
            <p>Agence Locale d’Exécution (ALE) pour les projets d’eau, d’assainissement, d’infrastructures et d’équipements.</p>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="m-narrow">
                <span class="m-rule"></span>
                <h2>Une Agence Locale d’Exécution</h2>
                <p class="m-lead">
                    Le BCPAD est Maître d’ouvrage délégué, comme Agence Locale d’Exécution (ALE) dans les filières suivantes :
                </p>
            </div>

            <div class="m-cards m-cards--3">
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
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-medkit"></i></span>
                    <h3>Équipements</h3>
                    <p>Équipements en matériels informatiques et médicaux.</p>
                </article>
            </div>

            <div class="m-cta">
                <div>
                    <h2>Confier la maîtrise d’ouvrage déléguée au BCPAD</h2>
                    <p>Parlons de votre projet d’infrastructure ou d’équipement.</p>
                </div>
                <a href="{{ route('pages.contact') }}" class="m-btn m-btn--primary">Nous contacter</a>
            </div>
        </div>
    </section>
</main>
@endsection
