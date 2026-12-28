@extends('layouts.app', ['page' => 'partenaires'])

@section('title', 'Partenaires - BCPAD')

@section('description', "Les principaux partenaires du BCPAD-ONGD : Église Unie de la Suède, Gouvernement congolais, UNICEF, CTB, USAID-CECID, UNOPS.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Partenaires</span>
            </nav>
            <h1>Partenaires</h1>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="m-narrow">
                <span class="m-rule"></span>
                <h2>Les principaux partenaires du BCPAD-ONGD sont :</h2>
            </div>

            <div class="m-cards m-cards--3" style="margin-top: 26px;">
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-handshake"></i></span>
                    <h3>L’Eglise Unie de la Suède</h3>
                </article>
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-university"></i></span>
                    <h3>Le Gouvernement Congolais :</h3>
                    <ul class="m-objectives" style="margin-top: 10px;">
                        <li><span>BCECO</span></li>
                        <li><span>FS RD CONGO</span></li>
                        <li><span>Ministère du plan</span></li>
                        <li><span>DVDA</span></li>
                        <li><span>PARSAR Gouvernorat du Kongo Central</span></li>
                    </ul>
                </article>
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-child"></i></span>
                    <h3>L’UNICEF</h3>
                </article>
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-handshake"></i></span>
                    <h3>La Coopération Technique Belge (CTB)</h3>
                </article>
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-globe"></i></span>
                    <h3>L’USAID-CECID</h3>
                </article>
                <article class="m-card">
                    <span class="m-card__icon"><i class="fa fa-globe"></i></span>
                    <h3>L’UNOPS</h3>
                </article>
            </div>
        </div>
    </section>

    <section class="m-section m-page m-section--flush-top">
        <div class="container">
            <div class="m-partners-grid">
                @foreach ($partners as $partner)
                    @if (filled($partner->url))
                        <a class="m-partner" href="{{ $partner->url }}" target="_blank" rel="noopener" aria-label="{{ $partner->name }}">
                            <img src="{{ $partner->logoUrl() }}" alt="{{ $partner->name }}" loading="lazy">
                        </a>
                    @else
                        <div class="m-partner">
                            <img src="{{ $partner->logoUrl() }}" alt="{{ $partner->name }}" loading="lazy">
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
