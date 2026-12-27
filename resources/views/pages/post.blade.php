@extends('layouts.app', ['page' => 'post'])

@push('styles')
<link rel="stylesheet" href="/assetsgallery/web/assets/mobirise-icons/mobirise-icons.css">
<link rel="stylesheet" href="/assetsgallery/tether/tether.min.css">
<link rel="stylesheet" href="/assetsgallery/bootstrap/css/bootstrap-grid.min.css">
<link rel="stylesheet" href="/assetsgallery/bootstrap/css/bootstrap-reboot.min.css">
<link rel="stylesheet" href="/assetsgallery/theme/css/style.css">
<link rel="stylesheet" href="/assetsgallery/gallery/style.css">
<link rel="stylesheet" href="/assetsgallery/mobirise/css/mbr-additionals.css" type="text/css">
@endpush

@section('content')
<div class="slider-area">
        <div class="single-slider slider-height2 d-flex align-items-center" data-background="/assets/img/hero/Industries_hero.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap text-center">
                            <h2>{{ $post->title }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="blog_area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog_left_sidebar">
                        <article class="blog_item">
                            <!-- Image de l'article -->
                            <div class="blog_item_img">
                                <img class="card-img rounded-0" 
                                     src="/img/posts/{{ $post->image }}" 
                                     alt="{{ $post->title }}" 
                                     style="width:100%; height:auto; max-height:500px; object-fit:cover;">
                            </div>

                            <!-- Contenu de l'article -->
                            <div class="blog_details" style="padding: 30px 0;">
                                <h2 style="font-size: 32px; margin-bottom: 15px;">
                                    {{ $post->title }}
                                </h2>
                                
                                <h6 style="color:#f27420; margin-bottom: 25px;">
                                    Publié par {{ $post->authorName() }} 
                                    le {{ $post->published_at->format('d/m/Y à H:i') }}
                                </h6>
                                
                                <div style="text-align:justify; font-size:18px; line-height:1.8;">
                                    {!! nl2br(e($post->content)) !!}
                                </div>
                                
                                <!-- Bouton retour -->
                                <div style="margin-top: 40px;">
                                    <a href="{{ route('actualites.index') }}" 
                                       style="display:inline-block; padding:10px 25px; background-color:#f27420; color:white; text-decoration:none; border-radius:5px;">
                                        ← Retour aux actualités
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
@verbatim
<script>
        $('#datepicker').datepicker({
            iconsLibrary: 'fontawesome',
            disableDaysOfWeek: [0, 0],
        });
        $('#datepicker2').datepicker({
            iconsLibrary: 'fontawesome',
            icons: {
                rightIcon: '<span class="fa fa-caret-down"></span>'
            }
        });
        var timepicker = $('#timepicker').timepicker({
            format: 'HH.MM'
        });
    </script>
@endverbatim
@endpush
