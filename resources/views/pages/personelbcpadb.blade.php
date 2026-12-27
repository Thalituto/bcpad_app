@extends('layouts.app', ['page' => 'personelbcpadb'])

@section('title', 'Personnel du BCPAD — pools et services')

@section('description', "Animateurs de pools, logisticiens, magasinier et personnel d'appui du BCPAD.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Qui sommes-nous ?</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Personnel — pools et services</span>
            </nav>
            <h1>Personnel du BCPAD</h1>
            <p>Animateurs de pools, logisticiens, magasinier et personnel d’appui du BCPAD.</p>
        </div>
    </section>

    @php
        $team = [
            ['image' => '/assets/img/team/J.jpg', 'name' => 'William MAZAYAKANA NOTA', 'role' => 'Consultant Auditeur interne'],
            ['image' => '/assets/img/team/L.jpg', 'name' => 'Ferdinand NZAU MPEZO', 'role' => 'Magasinier du BCPAD'],
            ['image' => '/assets/img/team/I.jpg', 'name' => 'Abrahama MATONDO', 'role' => 'Logisticien BCPAD ONGD'],
            ['image' => '/assets/img/team/K.jpg', 'name' => '', 'role' => 'Directeur de l’école populaire de Kasi-PRODAK'],
            ['image' => '/assets/img/team/M.jpg', 'name' => 'Franck LUKALAKIESE DISWASANI', 'role' => 'Animateur de Pool de Matadi'],
            ['image' => '/assets/img/team/N.jpg', 'name' => 'Scott LUWAWU NZEZA', 'role' => 'Animatrice, Sous-Pool de Kimpese'],
            ['image' => '/assets/img/team/O.jpg', 'name' => 'Vital NSIMBA NSUMBU LUTANGU', 'role' => 'Animateur de Pool de Luozi'],
            ['image' => '/assets/img/team/P.jpg', 'name' => 'Judith MANEKA NZUZI', 'role' => 'Animatrice du Sous-Pool de Sundi-Lutete'],
        ];
    @endphp

    <section class="m-section m-page">
        <div class="container">
            <div class="m-team-intro">
                <div>
                    <span class="m-rule"></span>
                    <h2>Pools et services</h2>
                    <p>Les animateurs de pools et le personnel d’appui accompagnent le BCPAD sur le terrain et dans ses services.</p>
                </div>
                <a href="{{ route('pages.contact') }}" class="m-btn m-btn--primary">Nous contacter</a>
            </div>

            <div class="m-team-grid">
                @foreach ($team as $member)
                    <article class="m-team-card">
                        @if (filled($member['name']))
                            <img src="{{ $member['image'] }}" alt="{{ $member['name'] }} — {{ $member['role'] }}" loading="lazy">
                            <div class="m-team-card__body">
                                <strong>{{ $member['name'] }}</strong>
                                <span>{{ $member['role'] }}</span>
                            </div>
                        @else
                            <img src="{{ $member['image'] }}" alt="{{ $member['role'] }}" loading="lazy">
                            <div class="m-team-card__body">
                                <strong>{{ $member['role'] }}</strong>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>

            <div class="m-cta">
                <div>
                    <h2>Contacter l’équipe du BCPAD</h2>
                    <p>Une question, un partenariat ou une demande d’information ?</p>
                </div>
                <a href="{{ route('pages.contact') }}" class="m-btn m-btn--ghost">Nous écrire</a>
            </div>
        </div>
    </section>
</main>
@endsection
