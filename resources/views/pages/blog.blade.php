@extends('layouts.app', ['page' => 'blog'])

@section('title', 'Actualités - BCPAD')

@section('description', "Toute l'actualité du BCPAD : activités, réalisations et temps forts sur le terrain.")

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Actualités</span>
            </nav>
            <h1>Actualités</h1>
            <p>Activités, réalisations et temps forts du BCPAD sur le terrain.</p>
        </div>
    </section>

    <section class="m-section m-news-page">
        <div class="container">
            @if ($posts->isEmpty())
                <div class="m-empty-state">
                    <h2>Aucune actualité pour le moment</h2>
                    <p>Les prochains articles publiés apparaîtront ici.</p>
                    <a href="{{ route('home') }}" class="m-btn m-btn--primary">Retour à l'accueil</a>
                </div>
            @else
                @php
                    $featured = $posts->first();
                    $currentPage = $posts->currentPage();
                    $totalPages = $posts->lastPage();
                @endphp

                {{-- Article à la une --}}
                <article class="m-featured">
                    <a class="m-featured__media" href="{{ route('actualites.show', $featured) }}" tabindex="-1" aria-hidden="true">
                        <img src="/img/posts/{{ $featured->image }}" alt="" loading="eager">
                    </a>
                    <div class="m-featured__body">
                        <span class="m-tag">À la une</span>
                        <div class="m-meta">
                            <span><i class="fa fa-calendar"></i> {{ $featured->published_at?->format('d/m/Y') }}</span>
                            <span><i class="fa fa-user"></i> {{ $featured->authorName() }}</span>
                            <span><i class="fa fa-clock"></i> {{ $featured->readingTime() }} min de lecture</span>
                        </div>
                        <h2><a href="{{ route('actualites.show', $featured) }}">{{ $featured->title }}</a></h2>
                        <p>{{ $featured->excerpt(230) }}</p>
                        <a href="{{ route('actualites.show', $featured) }}" class="m-btn m-btn--primary">Lire l’article</a>
                    </div>
                </article>

                {{-- Derniers articles --}}
                @if ($posts->count() > 1)
                    <div class="row m-news-grid">
                        @foreach ($posts->skip(1) as $post)
                            <div class="col-lg-4 col-md-6 d-flex">
                                <article class="m-post-card">
                                    <a class="m-post-card__media" href="{{ route('actualites.show', $post) }}" tabindex="-1" aria-hidden="true">
                                        <img src="/img/posts/{{ $post->image }}" alt="" loading="lazy">
                                    </a>
                                    <div class="m-post-card__body">
                                        <div class="m-meta">
                                            <span><i class="fa fa-calendar"></i> {{ $post->published_at?->format('d/m/Y') }}</span>
                                            <span><i class="fa fa-clock"></i> {{ $post->readingTime() }} min</span>
                                        </div>
                                        <h3><a href="{{ route('actualites.show', $post) }}">{{ $post->title }}</a></h3>
                                        <p>{{ $post->excerpt(115) }}</p>
                                        <a href="{{ route('actualites.show', $post) }}" class="m-link m-link--arrow">Lire l’article <i class="ti-arrow-right"></i></a>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Pagination --}}
                @if ($totalPages > 1)
                    <nav class="m-pagination" aria-label="Pagination des actualités">
                        @if ($currentPage > 1)
                            <a class="m-pagination__btn" href="{{ $posts->previousPageUrl() }}" aria-label="Page précédente" rel="prev"><i class="ti-arrow-left"></i></a>
                        @endif

                        @php
                            $startPage = max(1, $currentPage - 2);
                            $endPage = min($totalPages, $startPage + 4);

                            if ($endPage - $startPage < 4) {
                                $startPage = max(1, $endPage - 4);
                            }
                        @endphp

                        @for ($i = $startPage; $i <= $endPage; $i++)
                            <a class="m-pagination__btn{{ $i === $currentPage ? ' is-active' : '' }}" href="{{ $posts->url($i) }}" @if ($i === $currentPage) aria-current="page" @endif>{{ $i }}</a>
                        @endfor

                        @if ($currentPage < $totalPages)
                            <a class="m-pagination__btn" href="{{ $posts->nextPageUrl() }}" aria-label="Page suivante" rel="next"><i class="ti-arrow-right"></i></a>
                        @endif
                    </nav>
                @endif
            @endif
        </div>
    </section>
</main>
@endsection
