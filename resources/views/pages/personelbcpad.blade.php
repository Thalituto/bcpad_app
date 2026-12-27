@extends('layouts.app', ['page' => 'personelbcpad'])

@section('title', 'Personnel du BCPAD')

@section('description', "Le personnel du BCPAD : coordinateur, chargés de programmes et d'études, responsable administratif et financier, animateurs de pools et personnel d'appui.")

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
                    <h2>Personnel du BCPAD</h2>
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

            @if ($members->hasPages())
                <nav class="m-pagination m-pagination--team" aria-label="Pagination du personnel">
                    @if (! $members->onFirstPage())
                        <a class="m-pagination__btn m-pagination__btn--text" href="{{ $members->previousPageUrl() }}" rel="prev">
                            <i class="ti-arrow-left"></i> Précédent
                        </a>
                    @endif

                    @for ($i = 1; $i <= $members->lastPage(); $i++)
                        <a class="m-pagination__btn{{ $i === $members->currentPage() ? ' is-active' : '' }}" href="{{ $members->url($i) }}" @if ($i === $members->currentPage()) aria-current="page" @endif>{{ $i }}</a>
                    @endfor

                    @if ($members->hasMorePages())
                        <a class="m-pagination__btn m-pagination__btn--text" href="{{ $members->nextPageUrl() }}" rel="next">
                            Suivant <i class="ti-arrow-right"></i>
                        </a>
                    @endif
                </nav>
            @endif
        </div>
    </section>
</main>
@endsection
