@extends('layouts.app', ['page' => 'videos'])

@section('title', 'Vidéos BCPAD - BCPAD')

@section('description', 'Retrouvez toutes les vidéos du BCPAD sur sa chaîne YouTube.')

@section('content')
<main>
    <section class="m-page-hero">
        <div class="container">
            <nav class="m-breadcrumb" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Vidéos BCPAD</span>
            </nav>
            <h1>Vidéos BCPAD</h1>
        </div>
    </section>

    <section class="m-section m-page">
        <div class="container">
            <div class="m-narrow">
                <span class="m-rule"></span>
                <h2>Retrouvez toutes les vidéos sur notre chaîne YouTube</h2>
            </div>

            <div class="m-videos-grid">
                @foreach ($videos as $video)
                    <article class="m-video-card">
                        @if ($video->embedUrl())
                            <button type="button" class="m-video-card__media" data-video-embed="{{ $video->embedUrl() }}" data-video-title="{{ $video->title }}" aria-label="Lire la vidéo « {{ $video->title }} »">
                                @if ($video->thumbnailUrl())
                                    <img src="{{ $video->thumbnailUrl() }}" alt="{{ $video->title }}" loading="lazy">
                                @endif
                                <span class="m-video-card__overlay"></span>
                                <span class="m-video-card__play"><i class="fa fa-play"></i></span>
                            </button>
                        @else
                            <a class="m-video-card__media" href="{{ $video->url }}" target="_blank" rel="noopener" aria-label="Regarder la vidéo « {{ $video->title }} »">
                                <span class="m-video-card__overlay"></span>
                                <span class="m-video-card__play"><i class="fa fa-play"></i></span>
                            </a>
                        @endif

                        <div class="m-video-card__body">
                            <h3>{{ $video->title }}</h3>
                            <a class="m-video-card__link" href="{{ $video->url }}" target="_blank" rel="noopener">
                                <i class="fa fa-play"></i> Regarder sur YouTube
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
