@extends('layouts.app', ['page' => 'post'])

@section('title', $post->title.' - BCPAD')

@section('description', $post->excerpt(155))

@section('content')
<main>
    <article class="m-article">
        <header class="m-article__hero">
            <div class="container">
                <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                    <a href="{{ route('home') }}">Accueil</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('actualites.index') }}">Actualités</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">Article</span>
                </nav>
                <h1>{{ $post->title }}</h1>
                <div class="m-article__meta">
                    <span class="m-avatar">{{ $post->authorInitials() }}</span>
                    <div>
                        <strong>{{ $post->authorName() }}</strong>
                        <span>Publié le {{ $post->published_at?->format('d/m/Y') }} · {{ $post->readingTime() }} min de lecture</span>
                    </div>
                </div>
            </div>
        </header>

        <div class="container">
            <figure class="m-article__figure">
                <button type="button" class="m-article__zoom"
                    data-lightbox-src="/img/posts/{{ $post->image }}"
                    data-lightbox-caption="{{ $post->title }}"
                    data-lightbox-category="Article"
                    aria-label="Voir la photo en plein écran : {{ $post->title }}">
                    <img src="/img/posts/{{ $post->image }}" alt="{{ $post->title }}">
                    <span class="m-article__zoom-hint"><i class="fa fa-search-plus"></i> Agrandir la photo</span>
                </button>
            </figure>
        </div>

        <div class="container">
            <div class="m-article__main">
                <div class="m-article__body m-prose">
                    {!! $post->contentHtml() !!}
                </div>

                <footer class="m-article__footer">
                    <div class="m-article__author">
                        <span class="m-avatar">{{ $post->authorInitials() }}</span>
                        <div>
                            <span>Publié par</span>
                            <strong>{{ $post->authorName() }}</strong>
                        </div>
                    </div>
                    <div class="m-share">
                        <span>Partager</span>
                        @php
                            $shareUrl = route('actualites.show', $post);
                            $shareText = $post->title;
                        @endphp
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="Partager sur Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://wa.me/?text={{ urlencode($shareText.' '.$shareUrl) }}" target="_blank" rel="noopener" aria-label="Partager sur WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="mailto:?subject={{ urlencode($shareText) }}&body={{ urlencode($shareUrl) }}" aria-label="Partager par e-mail"><i class="fa fa-envelope"></i></a>
                    </div>
                </footer>

                <div class="m-article__back">
                    <a href="{{ route('actualites.index') }}" class="m-btn m-btn--outline"><i class="ti-arrow-left"></i> Toutes les actualités</a>
                </div>
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="m-section m-related" aria-labelledby="related-title">
            <div class="container">
                <header class="m-head">
                    <div class="m-head__text">
                        <span class="m-head__rule"></span>
                        <h2 id="related-title">À lire aussi</h2>
                    </div>
                </header>
                <div class="row m-news-grid">
                    @foreach ($related as $item)
                        <div class="col-lg-4 col-md-6 d-flex">
                            <article class="m-post-card">
                                <a class="m-post-card__media" href="{{ route('actualites.show', $item) }}" tabindex="-1" aria-hidden="true">
                                    <img src="/img/posts/{{ $item->image }}" alt="" loading="lazy">
                                </a>
                                <div class="m-post-card__body">
                                    <div class="m-meta">
                                        <span><i class="fa fa-calendar"></i> {{ $item->published_at?->format('d/m/Y') }}</span>
                                        <span><i class="fa fa-clock"></i> {{ $item->readingTime() }} min</span>
                                    </div>
                                    <h3><a href="{{ route('actualites.show', $item) }}">{{ $item->title }}</a></h3>
                                    <p>{{ $item->excerpt(110) }}</p>
                                    <a href="{{ route('actualites.show', $item) }}" class="m-link m-link--arrow">Lire l’article <i class="ti-arrow-right"></i></a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.lightbox')
</main>
@endsection
