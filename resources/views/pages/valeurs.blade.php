@extends('layouts.app', ['page' => 'valeurs'])

@section('title', 'Nos valeurs - BCPAD')

@section('description', "Les valeurs du BCPAD : l'éthique chrétienne, le travail et la prière, le respect de la dignité humaine.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Qui sommes-nous ?</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Valeurs</span>
            </nav>
            <h1>Les valeurs du BCPAD</h1>
            <p>Trois valeurs fondamentales orientent la conduite et l’action du BCPAD.</p>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="m-split">
                <figure class="m-figure m-figure--offset">
                    <img src="/assets/img/mission/histo.jpg" alt="Les valeurs du BCPAD" loading="lazy">
                </figure>
                <div>
                    <span class="m-rule"></span>
                    <h2>Ce qui nous guide</h2>
                    <p class="m-lead">
                        L’éthique chrétienne, le travail et la prière ainsi que le respect de la dignité humaine fondent la manière dont le BCPAD conduit ses projets et accompagne les communautés.
                    </p>
                </div>
            </div>

            <div class="m-cards m-cards--3" style="margin-top: 48px;">
                <article class="m-card">
                    <span class="m-card__num">01</span>
                    <h3>L’Éthique chrétienne</h3>
                    <p>La Parole de Dieu est le fondement de notre norme de conduite et de philosophie morale.</p>
                </article>
                <article class="m-card">
                    <span class="m-card__num">02</span>
                    <h3>Le travail et la prière (Sala – Sambila)</h3>
                    <p>Les deux réalités sont indissociables. Le travail est reconnu non comme une corvée, une punition ou une malédiction, mais comme une vocation noble de dur labeur.</p>
                </article>
                <article class="m-card">
                    <span class="m-card__num">03</span>
                    <h3>Le respect de la dignité humaine</h3>
                    <p>Ce qui implique la justice, la transparence et la redevabilité à tous égards.</p>
                </article>
            </div>
        </div>
    </section>
</main>
@endsection
