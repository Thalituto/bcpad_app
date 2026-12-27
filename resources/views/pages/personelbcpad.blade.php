@extends('layouts.app', ['page' => 'personelbcpad'])

@section('title', 'Personnel du BCPAD')

@section('description', "Le personnel clé du BCPAD-ONGD : coordinateur, chargés de programmes et d'études, responsable administratif et financier, logisticienne, communication.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span>Qui sommes-nous ?</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Personnel</span>
            </nav>
            <h1>Personnel du BCPAD</h1>
        </div>
    </section>


    <section class="m-section m-page">
        <div class="container">
            <div class="m-team-intro">
                <div>
                    <span class="m-rule"></span>
                    <h2>Personnel clé du BCPAD</h2>
                    <p>Le BCPAD-ONGD dispose d’un personnel compétent et expérimenté</p>
                </div>
                <a href="{{ route('pages.contact') }}" class="m-btn m-btn--primary">Nous contacter</a>
            </div>

            <div class="m-team-grid">
                @foreach ($members as $member)
                    <article class="m-team-card">
                        @if (filled($member->name))
                            <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }} — {{ $member->role }}" loading="lazy">
                            <div class="m-team-card__body">
                                <strong>{{ $member->name }}</strong>
                                <span>{{ $member->role }}</span>
                            </div>
                        @else
                            <img src="{{ $member->photoUrl() }}" alt="{{ $member->role }}" loading="lazy">
                            <div class="m-team-card__body">
                                <strong>{{ $member->role }}</strong>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="m-section m-page m-page--muted">
        <div class="container">
            <header class="m-head">
                <div class="m-head__text">
                    <span class="m-head__rule"></span>
                    <h2>Liste du personnel clé</h2>
                </div>
            </header>

            <div class="m-table-wrap">
                <table class="m-table">
                    <thead>
                        <tr>
                            <th scope="col">Désignation</th>
                            <th scope="col">Expérience professionnelle</th>
                            <th scope="col">Diplôme</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($profiles as $profile)
                            <tr>
                                <td data-label="Désignation"><strong>{{ $profile->designation }}</strong></td>
                                <td data-label="Expérience professionnelle">{{ $profile->experience ?: '—' }}</td>
                                <td data-label="Diplôme">{{ $profile->diploma ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">Aucune information enregistrée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>
@endsection
