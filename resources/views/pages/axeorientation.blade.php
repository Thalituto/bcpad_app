@extends('layouts.app', ['page' => 'axeorientation'])

@section('title', 'Axes stratégiques - BCPAD')

@section('description', "Les quatre axes stratégiques du BCPAD et leurs objectifs : droits humains et gouvernance, environnement, santé et nutrition, éducation de qualité.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Qui sommes-nous ?</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Axes stratégiques</span>
            </nav>
            <h1>Axes stratégiques du BCPAD</h1>
            <p>Quatre axes stratégiques et leurs objectifs pour guider l’action du BCPAD sur le terrain.</p>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="m-strategy-grid">
                <article class="m-strategy-card">
                    <span class="m-strategy-card__os">OS 1</span>
                    <h3>Promotion des droits humains et renforcement de la bonne gouvernance</h3>
                    <ul class="m-objectives">
                        <li><span><strong>1.1.</strong> Organiser des tribunes d’expression populaire (TEP)</span></li>
                        <li><span><strong>1.2.</strong> Promouvoir le genre</span></li>
                        <li><span><strong>1.3.</strong> Promouvoir les droits humains et la bonne gouvernance</span></li>
                        <li><span><strong>1.4.</strong> Contribuer à la culture de la paix</span></li>
                    </ul>
                </article>

                <article class="m-strategy-card">
                    <span class="m-strategy-card__os">OS 2</span>
                    <h3>Protection de l’environnement et recherche de la sécurité alimentaire</h3>
                    <ul class="m-objectives">
                        <li><span><strong>2.1.</strong> Promouvoir le reboisement</span></li>
                        <li><span><strong>2.2.</strong> Promouvoir la culture d’épargne et de crédit</span></li>
                        <li><span><strong>2.3.</strong> Initier et accompagner l’entrepreneuriat</span></li>
                        <li><span><strong>2.4.</strong> Appuyer l’agriculture et l’élevage</span></li>
                        <li><span><strong>2.5.</strong> Appuyer la conservation et la transformation des produits</span></li>
                        <li><span><strong>2.6.</strong> Réhabiliter des routes de dessertes agricoles</span></li>
                    </ul>
                </article>

                <article class="m-strategy-card">
                    <span class="m-strategy-card__os">OS 3</span>
                    <h3>Amélioration de la situation sanitaire et nutritionnelle</h3>
                    <ul class="m-objectives">
                        <li><span><strong>3.1.</strong> Construire, réhabiliter et équiper les structures de santé</span></li>
                        <li><span><strong>3.2.</strong> Appuyer l’accès à l’eau potable et l’assainissement pour tous</span></li>
                        <li><span><strong>3.3.</strong> Lutter contre la malnutrition</span></li>
                        <li><span><strong>3.4.</strong> Contribuer aux soins de santé publique (VIH/SIDA/IST, santé sexuelle et reproductive, vaccination…)</span></li>
                    </ul>
                </article>

                <article class="m-strategy-card">
                    <span class="m-strategy-card__os">OS 4</span>
                    <h3>Promotion de l’accès à une éducation de qualité</h3>
                    <ul class="m-objectives">
                        <li><span><strong>4.1.</strong> Construire, réhabiliter et équiper les écoles</span></li>
                        <li><span><strong>4.2.</strong> Appuyer la formation continue des cadres</span></li>
                        <li><span><strong>4.3.</strong> Favoriser l’alphabétisation</span></li>
                        <li><span><strong>4.4.</strong> Faciliter l’accès à l’éducation des enfants défavorisés</span></li>
                    </ul>
                </article>
            </div>
        </div>
    </section>
</main>
@endsection
