@extends('layouts.app', ['page' => 'blog'])

@section('title', 'BCPAD - Actualités')

@push('styles')
<link rel="stylesheet" href="/assets/css/activites.css">
<link rel="stylesheet" href="/assets/css/gallery.css">
@verbatim
<style>
        .single-david {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            margin-bottom: 30px;
        }
        
        .single-david:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        .blog_item_img {
            height: 200px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .blog_item_img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .single-david:hover .blog_item_img img {
            transform: scale(1.05);
        }
        
        .blog_details {
            padding: 20px;
        }
        
        .blog_details h2 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 12px;
            line-height: 1.4;
            color: #2c3e50;
            height: 50px;
            overflow: hidden;
        }
        
        .blog_details p {
            color: #555;
            font-size: 14px;
            line-height: 1.6;
            padding-top:5px;
            height: 115px;
        }
        
        .d-btn {
            display: inline-block;
            color: #3498db;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
            margin-top: 0px;
        }
        
        .d-btn:hover {
            color: #2980b9;
            text-decoration: underline;
        }
        
        .blog-info-link {
            list-style: none;
            padding: 10px;
            margin: 15px 0 0 0;
            display: flex;
            flex-wrap: wrap;     
            flex-direction:column; 
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
        
        .blog-info-link li {
            margin-right: 0px;
            font-size: 12px;
            color: #7f8c8d;
        }
        
        .blog-info-link a {
            color: #7f8c8d;
            text-decoration: none;
        }
        
        .blog-info-link a:hover {
            color: #3498db;
        }
        
        .blog-info-link i {
            margin-right: 5px;
        }
        
        /* Pagination améliorée */
        .pagination-container {
            margin-top: 50px;
            display: flex;
            justify-content: center;
        }
        
        .pagination {
            margin: 0;
        }
        
        .page-item {
            margin: 0 5px;
        }
        
        .page-item.active .page-link {
            background-color: #f27420;
            border-color: #f27420;
            color: white;
        }
        
        .page-link {
            color: #343a40;
            padding: 8px 16px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .page-link:hover {
            background-color: #f8f9fa;
            color: #f27420;
            border-color: #ddd;
        }
        
        /* Ajustement pour 3-4 cartes par ligne */
        .card-column {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
            padding: 15px 15px;
        }
        
        /* Responsive */
        @media (min-width: 1200px) {
            .card-column {
                flex: 0 0 25%;
                max-width: 25%;
            }
        }
        
        @media (max-width: 992px) {
            .card-column {
                flex: 0 0 50%;
                max-width: 50%;
            }
            
            .blog_details h2 {
                height: auto;
            }
            
            .blog_details p {
                height: auto;
            }
        }
        
        @media (max-width: 768px) {
            .card-column {
                flex: 0 0 100%;
                max-width: 100%;
            }
            
            .blog_details {
                padding: 15px;
            }
        }
        
        @media (max-width: 576px) {
            .blog_item_img {
                height: 180px;
            }
            
            .blog-info-link {
                flex-direction: column;
            }
            
            .blog-info-link li {
                margin-bottom: 5px;
            }
        }
        
        /* Correction pour le header */
        .slider-area {
            position: relative;
        }
        
        .single-slider {
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            align-items: center;
        }
        
        .hero-cap h2 {
            color: white;
            font-size: 48px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
    </style>
@endverbatim
@endpush

@section('content')
<!-- Preloader -->
    <div id="preloader">
        <div class="loader"></div>
    </div>

    <main>
        <!-- slider Area Start-->
        <div class="slider-area">
            <div class="single-slider slider-height2 d-flex align-items-center" style="background-image: url('/assets/img/hero/Industries_hero.jpg')">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="hero-cap text-center">
                                <h2>Actualités</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- slider Area End-->

        <!--================Blog Area =================-->
        <section class="blog_area section-padding">
            <div class="david-droga-area">
                <div class="container">
                    <div class="row">
                        @php
    $currentPage = $posts->currentPage();
    $totalPages = $posts->lastPage();
@endphp
@foreach ($posts as $post)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <!-- single-david -->
                            <div class="single-david">
                                <div class="blog_item_img">
                                    <img class="card-img rounded-0" src="/img/posts/{{ $post->image }}" alt="{{ $post->title }}">
                                </div>
                                <div class="blog_details">
                                    <h2>{{ $post->title }}</h2>
                                    <p>
                                        {!! nl2br(e(Str::limit($post->content, 100))) !!}...
                                        <br>
                                        <a href="{{ route('actualites.show', $post) }}" class="d-btn">Voir plus</a>
                                    </p>
                                    <ul class="blog-info-link">
                                        <li><i class="fa fa-user"></i> BCPAD</li>
                                        <li><i class="fa fa-clock"></i> Le {{ $post->published_at->format('d/m/Y à H:i') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    @if ($totalPages > 1)
                    <div class="pagination-container">
                        <nav aria-label="Page navigation">
                            <ul class="pagination">
                                @if ($currentPage > 1)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $posts->previousPageUrl() }}" aria-label="Précédent">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                @endif

                                @php
                                    $startPage = max(1, $currentPage - 2);
                                    $endPage = min($totalPages, $startPage + 4);

                                    if ($endPage - $startPage < 4) {
                                        $startPage = max(1, $endPage - 4);
                                    }
                                @endphp

                                @for ($i = $startPage; $i <= $endPage; $i++)
                                <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $posts->url($i) }}">{{ $i }}</a>
                                </li>
                                @endfor

                                @if ($currentPage < $totalPages)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $posts->nextPageUrl() }}" aria-label="Suivant">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </section>
        <!--================Blog Area =================-->
    </main>

    <!-- JS here -->
    <!-- Chargement unique de jQuery et Bootstrap -->
@endsection

@push('scripts')
@verbatim
<script>
        // Préloader
        $(window).on('load', function() {
            $('#preloader').fadeOut('slow', function() {
                $(this).remove();
            });
        });
    </script>
@endverbatim
@endpush
