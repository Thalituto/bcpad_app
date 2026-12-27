@extends('layouts.app', ['page' => 'organesdeliberants'])

@section('title', 'Organes délibérants - BCPAD')

@section('description', "Les organes délibérants du BCPAD-CEC et du BCPAD-ONGD : comités, assemblée générale et conseil d'administration.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Qui sommes-nous ?</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Organes délibérants</span>
            </nav>
            <h1>Organes délibérants du BCPAD</h1>
            <p>Deux branches, deux organisations délibérantes.</p>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="m-narrow">
                <span class="m-rule"></span>
                <h2>Deux branches, des organes distincts</h2>
                <p class="m-lead">
                    Les deux branches du BCPAD, à savoir le <strong>BCPAD-CEC</strong> et le <strong>BCPAD-ONGD</strong>, ont des organes délibérants différents :
                </p>
            </div>

            <div class="m-cards">
                <article class="m-card">
                    <span class="m-card__tag">Bureau technique</span>
                    <h3>BCPAD-CEC</h3>
                    <p>Les organes délibérants du BCPAD-CEC sont :</p>
                    <ul class="m-objectives" style="margin-top: 14px;">
                        <li><span>Le Comité de pilotage</span></li>
                        <li><span>Le Comité de gestion</span></li>
                    </ul>
                </article>
                <article class="m-card">
                    <span class="m-card__tag">ONG de développement</span>
                    <h3>BCPAD-ONGD</h3>
                    <p>Les organes délibérants du BCPAD-ONGD sont :</p>
                    <ul class="m-objectives" style="margin-top: 14px;">
                        <li><span>L’Assemblée générale</span></li>
                        <li><span>Le Conseil d’administration</span></li>
                        <li><span>Le Comité de gestion</span></li>
                    </ul>
                </article>
            </div>

            <div class="m-doc-callout" style="margin-top: 40px; margin-bottom: 0;">
                <div>
                    <h2>Organes délibérants : attributions et membres</h2>
                    <p>Télécharger le document pour plus d’informations sur les attributions et les membres.</p>
                </div>
                <a class="m-btn m-btn--primary" href="/assets/pdf/ORGANES%20DELIBERANTS%20DU%20BCPAD,%20attributions%20et%20membres.pdf#toolbar=0" target="_blank" rel="noopener">
                    <i class="fa fa-file-pdf"></i> Lire le document (PDF)
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
