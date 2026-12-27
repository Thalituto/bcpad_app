@extends('layouts.app', ['page' => 'Operateur'])

@section('title', 'Opérateur - BCPAD')

@section('description', "Le BCPAD est Opérateur dans l'ingénierie des projets de développement : genre, démocratie et droits humains, environnement, santé, éducation et archives.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Services</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Opérateur</span>
            </nav>
            <h1>BCPAD-Opérateur</h1>
            <p>Ingénierie des projets de développement : élaboration, suivi et évaluation.</p>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="m-narrow">
                <span class="m-rule"></span>
                <h2>Un opérateur au service du développement</h2>
                <p class="m-lead">
                    Le BCPAD est Opérateur dans l’ingénierie des projets de développement (élaboration, suivi et évaluation) dans les domaines suivants :
                </p>
            </div>

            <div class="m-cards">
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-balance-scale"></i></span>
                    <h3>Genre, démocratie et droits humains</h3>
                </article>
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-leaf"></i></span>
                    <h3>Environnement, micro finances et entrepreneuriat</h3>
                </article>
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-heartbeat"></i></span>
                    <h3>Santé</h3>
                </article>
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-graduation-cap"></i></span>
                    <h3>Éducation et archives</h3>
                </article>
            </div>

            <div class="m-cta">
                <div>
                    <h2>Un projet à étudier, suivre ou évaluer ?</h2>
                    <p>Échangeons sur vos besoins en ingénierie de projets de développement.</p>
                </div>
                <a href="{{ route('pages.contact') }}" class="m-btn m-btn--primary">Nous contacter</a>
            </div>
        </div>
    </section>
</main>
@endsection
