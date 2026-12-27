@extends('layouts.app', ['page' => 'home'])

@push('styles')
<link rel="stylesheet" href="/assets/css/activites.css">
<link rel="stylesheet" href="/assets/css/gallery.css">
@endpush

@section('content')
<main>
    {{-- ==================== HERO / SLIDER ==================== --}}
    @if ($slides->isNotEmpty())
        <section class="m-hero" data-slider aria-label="À la une">
            <div class="m-hero__slides">
                @foreach ($slides as $slide)
                    <article class="m-hero__slide{{ $loop->first ? ' is-active' : '' }}" data-slide aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                        <div class="m-hero__bg" style="background-image: url('{{ $slide->imageUrl() }}')"></div>
                        <div class="m-hero__shade"></div>
                        <div class="container m-hero__content">
                            <span class="m-hero__eyebrow">BCPAD · 23e CEC</span>
                            <h2 class="m-hero__title">{{ $slide->title }}</h2>
                            @if (filled($slide->subtitle))
                                <p class="m-hero__subtitle">{{ $slide->subtitle }}</p>
                            @endif
                            <div class="m-hero__actions">
                                <a href="{{ route('pages.gallerybcpad') }}" class="m-btn m-btn--primary">Nos réalisations</a>
                                <a href="{{ route('pages.presentation') }}" class="m-btn m-btn--ghost">Découvrir le BCPAD</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($slides->count() > 1)
                <div class="m-hero__controls">
                    <div class="container m-hero__controls-inner">
                        <div class="m-hero__dots" role="tablist" aria-label="Choisir un slide">
                            @foreach ($slides as $slide)
                                <button type="button" class="m-hero__dot{{ $loop->first ? ' is-active' : '' }}" data-slide-to="{{ $loop->index }}" aria-label="Slide {{ $loop->iteration }} : {{ $slide->title }}"></button>
                            @endforeach
                        </div>
                        <div class="m-hero__arrows">
                            <button type="button" data-slide-prev aria-label="Slide précédent"><i class="ti-arrow-left"></i></button>
                            <button type="button" data-slide-next aria-label="Slide suivant"><i class="ti-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            @endif
        </section>
    @endif

    {{-- ==================== NOS SERVICES ==================== --}}
    <section class="m-services" aria-label="Nos domaines d'intervention">
        <div class="container">
            <div class="m-services__grid">
                <article class="m-service-card">
                    <div class="m-service-card__icon">
                        <img src="/assets/img/icon/services_icon_1.png" alt="">
                    </div>
                    <h3>BCPAD-Opérateur</h3>
                    <p>Le BCPAD est Opérateur dans l’ingénierie des projets de développement (élaboration, suivi et évaluation).</p>
                    <a href="{{ route('pages.Operateur') }}" class="m-link m-link--arrow">En savoir plus <i class="ti-arrow-right"></i></a>
                </article>
                <article class="m-service-card">
                    <div class="m-service-card__icon">
                        <img src="/assets/img/icon/services_icon_2.png" alt="">
                    </div>
                    <h3>BCPAD-Maître d’œuvre</h3>
                    <p>Le BCPAD est Maître d’œuvre dans les filières de l’eau et l’assainissement, des infrastructures de base et du bâtiment.</p>
                    <a href="{{ route('pages.maitreoeuvre') }}" class="m-link m-link--arrow">En savoir plus <i class="ti-arrow-right"></i></a>
                </article>
                <article class="m-service-card">
                    <div class="m-service-card__icon">
                        <img src="/assets/img/icon/services_icon_3.png" alt="">
                    </div>
                    <h3>BCPAD-Maître d’ouvrage délégué</h3>
                    <p>Le BCPAD est Maître d’ouvrage délégué, comme Agence Locale d’Exécution (ALE) dans plusieurs filières.</p>
                    <a href="{{ route('pages.maitreouvrage') }}" class="m-link m-link--arrow">En savoir plus <i class="ti-arrow-right"></i></a>
                </article>
            </div>
        </div>
    </section>

    {{-- ==================== ACTUALITÉS ==================== --}}
    <section class="m-section m-news" aria-labelledby="home-news-title">
        <div class="container">
            <header class="m-head">
                <div class="m-head__text">
                    <span class="m-head__rule"></span>
                    <h2 id="home-news-title">Actualités</h2>
                    <p>Les dernières activités et réalisations du BCPAD sur le terrain.</p>
                </div>
                <a href="{{ route('actualites.index') }}" class="m-link m-link--arrow m-head__link">Toutes les actualités <i class="ti-arrow-right"></i></a>
            </header>

            <div class="row">
                @forelse ($posts as $post)
                    <div class="col-lg-6">
                        <article class="m-news-card">
                            <a class="m-news-card__media" href="{{ route('actualites.show', $post) }}" tabindex="-1" aria-hidden="true">
                                <img src="/img/posts/{{ $post->image }}" alt="" loading="lazy">
                                <span class="m-chip"><i class="fa fa-calendar"></i> {{ $post->published_at?->format('d/m/Y') }}</span>
                            </a>
                            <div class="m-news-card__body">
                                <div class="m-meta">
                                    <span><i class="fa fa-user"></i> {{ $post->authorName() }}</span>
                                    <span><i class="fa fa-clock"></i> {{ $post->readingTime() }} min de lecture</span>
                                </div>
                                <h3><a href="{{ route('actualites.show', $post) }}">{{ $post->title }}</a></h3>
                                <p>{{ $post->excerpt(130) }}</p>
                                <a href="{{ route('actualites.show', $post) }}" class="m-link m-link--arrow">Lire l’article <i class="ti-arrow-right"></i></a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="m-empty">Aucun article publié pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ==================== RÉALISATIONS EN IMAGES ==================== --}}
    @php
        $galleryHighlights = [
            ['number' => '01', 'title' => 'C.S. Monga', 'image' => '/assetsgallery/images/galleryhome/gmonga.jpg', 'text' => 'Le Centre de santé Monga se situe dans le Bas-Uélé ; le projet était financé par le Ministère du Plan, Japon 2019.'],
            ['number' => '02', 'title' => 'Pont Luozi', 'image' => '/assetsgallery/images/galleryhome/galpont.jpg', 'text' => 'Construit dans la cité de Luozi, financé par le Ministère du Plan.'],
            ['number' => '03', 'title' => 'Forage Nsundi Kapita Longo', 'image' => '/assetsgallery/images/galleryhome/gforage.jpg', 'text' => 'Forage Nsundi Kapita Longo, Luozi / Ministère du Plan.'],
            ['number' => '04', 'title' => 'ITP Lubau Mbanza-Ngoyo', 'image' => '/assetsgallery/images/galleryhome/gecole.jpg', 'text' => 'École construite à Mbanza-Ngoyo, financée par World Vision / BCECO-PRISS.'],
        ];
    @endphp
    <section class="m-section m-gallery" aria-labelledby="home-gallery-title">
        <div class="container">
            <header class="m-head">
                <div class="m-head__text">
                    <span class="m-head__rule"></span>
                    <h2 id="home-gallery-title">Quelques réalisations en images</h2>
                    <p>Écoles, ponts, forages et centres de santé : le BCPAD au service des communautés.</p>
                </div>
                <a href="{{ route('pages.gallerybcpad') }}" class="m-link m-link--arrow m-head__link">Voir la galerie <i class="ti-arrow-right"></i></a>
            </header>

            <div class="m-gallery-grid">
                @foreach ($galleryHighlights as $item)
                    <a href="{{ route('pages.gallerybcpad') }}" class="m-gallery-card">
                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                        <div class="m-gallery-card__caption">
                            <span class="m-gallery-card__number">{{ $item['number'] }}</span>
                            <h3>{{ $item['title'] }}</h3>
                            <p>{{ $item['text'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ==================== VIDÉO ==================== --}}
    <section class="m-section m-video" aria-labelledby="home-video-title">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <a class="m-video__facade" href="https://youtu.be/Taj-HoffZv8?si=nzcB8n9dz09MQz1u" target="_blank" rel="noopener" aria-label="Regarder la vidéo « Résumé des activités 2023-2025 – BCPAD / 23e CEC » sur YouTube">
                        <img src="https://i.ytimg.com/vi/Taj-HoffZv8/hqdefault.jpg" alt="Résumé des activités 2023-2025 du BCPAD" loading="lazy">
                        <span class="m-video__overlay"></span>
                        <span class="m-video__play"><i class="fa fa-play"></i></span>
                        <span class="m-video__label">Regarder sur YouTube</span>
                    </a>
                </div>
                <div class="col-lg-4">
                    <div class="m-video__aside">
                        <h2 id="home-video-title">Le BCPAD en vidéo</h2>
                        <p>Retrouvez toutes nos vidéos sur notre chaîne YouTube.</p>
                        <ul class="m-video__list">
                            <li><a href="https://youtu.be/Taj-HoffZv8?si=nzcB8n9dz09MQz1u" target="_blank" rel="noopener"><i class="fa fa-play"></i><span>Résumé des activités 2023-2025 – BCPAD / 23e CEC</span></a></li>
                            <li><a href="https://www.youtube.com/watch?v=lNCCLmx9mkA" target="_blank" rel="noopener"><i class="fa fa-play"></i><span>Activités du BCPAD 2021-2023</span></a></li>
                            <li><a href="https://youtu.be/Q1Zf7LBvKe8" target="_blank" rel="noopener"><i class="fa fa-play"></i><span>BCPAD, travaux territoire de Luozi 2017-2018</span></a></li>
                            <li><a href="https://youtu.be/8Rv1LGidzak" target="_blank" rel="noopener"><i class="fa fa-play"></i><span>BCPAD, activités 2017-2019</span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== MISSION ==================== --}}
    <section class="m-section m-mission" aria-labelledby="home-mission-title">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="m-mission__visual">
                        <img src="/assets/img/mission/mission.jpg" alt="La mission du BCPAD" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="m-mission__content">
                        <span class="m-head__rule"></span>
                        <h2 id="home-mission-title">La mission du BCPAD</h2>
                        <p class="m-mission__lead">
                            Le BCPAD a pour mission le développement de tout homme et de tout l’homme par l’amélioration des conditions de vie des communautés de base dans le rayon d’action de la CEC.
                        </p>
                        <p>
                            En ce qui concerne la branche du BCPAD-ONGD, son rayon d’action s’étend aussi dans les autres provinces et en dehors de la République Démocratique du Congo.
                        </p>
                        <ul class="m-mission__values">
                            <li>Éthique chrétienne</li>
                            <li>Travail et prière</li>
                            <li>Dignité humaine</li>
                        </ul>
                        <a href="{{ route('pages.mission') }}" class="m-link m-link--arrow">Découvrir notre mission et notre vision <i class="ti-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== CHIFFRES CLÉS ==================== --}}
    <section class="m-counters" aria-label="Le BCPAD en chiffres">
        <div class="container">
            <div class="m-counters__grid">
                <div class="m-counter">
                    <i class="fa fa-briefcase"></i>
                    <h3 class="timer count-title count-number" data-to="28" data-speed="1500">28</h3>
                    <p class="count-text">Années d’expérience</p>
                </div>
                <div class="m-counter">
                    <i class="fa fa-file-alt"></i>
                    <h3 class="timer count-title count-number" data-to="3" data-speed="1500">3</h3>
                    <p class="count-text">Rapports publiés</p>
                </div>
                <a href="/assets/pdf/RéalisationsBCPAD.pdf#toolbar=0" class="m-counter m-counter--link" target="_blank" rel="noopener">
                    <i class="fa fa-building"></i>
                    <h3 class="timer count-title count-number" data-to="110" data-speed="1500">110</h3>
                    <p class="count-text">Projets réalisés</p>
                </a>
                <a href="{{ route('pages.partenaires') }}" class="m-counter m-counter--link">
                    <i class="fa fa-handshake"></i>
                    <h3 class="timer count-title count-number" data-to="11" data-speed="1500">11</h3>
                    <p class="count-text">Partenaires</p>
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
