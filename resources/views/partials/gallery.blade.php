@php
    $galleryId = $galleryId ?? 'galerie';
    $perPage = $perPage ?? 12;
    $totalPhotos = collect($gallery)->sum(static fn (array $category): int => count($category['images']));
@endphp

<div class="m-gal" id="{{ $galleryId }}" data-gallery data-per-page="{{ $perPage }}">
    <div class="m-gal__bar">
        <div class="m-gal__filters" role="group" aria-label="Filtrer les photos par catégorie">
            <button type="button" class="m-filter is-active" data-gallery-filter="all" aria-pressed="true">
                Tout <span>{{ $totalPhotos }}</span>
            </button>
            @foreach ($gallery as $category)
                <button type="button" class="m-filter" data-gallery-filter="{{ $category['id'] }}" aria-pressed="false">
                    {{ $category['label'] }} <span>{{ count($category['images']) }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <div class="m-gal__grid" data-gallery-grid>
        @foreach ($gallery as $category)
            @foreach ($category['images'] as $image)
                <button type="button" class="m-photo"
                    data-gallery-item
                    data-category="{{ $category['id'] }}"
                    data-category-label="{{ $category['label'] }}"
                    data-src="{{ $image['src'] }}"
                    data-caption="{{ $image['caption'] }}"
                    aria-label="Agrandir la photo : {{ $image['caption'] }}">
                    <img src="{{ $image['src'] }}" alt="{{ $image['caption'] }}" loading="lazy">
                    <span class="m-photo__overlay">
                        <span class="m-photo__caption">{{ $image['caption'] }}</span>
                        <span class="m-photo__zoom" aria-hidden="true"><i class="fa fa-search-plus"></i></span>
                    </span>
                </button>
            @endforeach
        @endforeach
    </div>

    <div class="m-gal__footer">
        <p class="m-gal__count" data-gallery-count aria-live="polite"></p>
        <button type="button" class="m-btn m-btn--outline" data-gallery-more hidden>Afficher plus de photos</button>
    </div>
</div>

@include('partials.lightbox')
