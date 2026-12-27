@extends('layouts.app', ['page' => 'personelbcpadb'])

@section('title', 'Personnel du BCPAD')

@section('description', "Personnel du BCPAD : animateurs de pools, logisticiens, magasinier et personnel d'appui.")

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
</main>
@endsection
