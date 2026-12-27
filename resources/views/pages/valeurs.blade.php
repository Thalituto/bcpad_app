@extends('layouts.app', ['page' => 'valeurs'])

@section('title', 'BCPAD')

@push('styles')
<link rel="stylesheet" href="/assets/css/activites.css">
<link rel="stylesheet" href="/assets/css/gallery.css">
@endpush

@section('content')
<!-- Preloader Start -->
    <!-- <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="/assets/img/logo/logo.png" alt="">
                </div>
            </div>
        </div>
    </div> -->
    <!-- Preloader Start -->

   

    <main>

        <!-- slider Area Start-->
        <div class="slider-area ">
            <!-- Mobile Menu -->
            <div class="single-slider slider-height2 d-flex align-items-center" data-background="/assets/img/hero/Industries_hero.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="hero-cap text-center">
                                <h2>LES VALEURS DU BCPAD</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- slider Area End-->
        <div class="whole-wrap">
		<div class="container box_1170">
<div class="section-top-border">
					<h3 style="font-size:40px;text-align:center" class="text-heading"><u style="color: #f27420;">VALEURS </u></h3><br>
				<div class="row">
					<div class="col-md-3">
						<img src="/assets/img/mission/histo.jpg" alt="" class="img-fluid">
					</div>
					<div class="col-md-9 mt-sm-20">
				<p style="font-size:28px;line-height:50px;"class="sample-text">
          1. L’Ethique chrétienne
La Parole de Dieu est le fondement de notre norme de conduite et de philosophie morale. <br>
2. Le travail et la prière (Sala - Sambila)<br>
Les deux réalités sont indissociables. Le travail est reconnu non comme une corvée, une punition ou une malédiction, mais comme une vocation noble de dur labeur.  <br>
3. Le respect de la dignité humaine
C’est qui implique la justice,  transparence  et la redevabilité à tous égard.

                
			</p>
					</div>
				</div>
			</div>
           
            </div>
			</div>
        <!--Mission -->
    
        <!-- mission fin-->

    </main>
    
	<!-- JS here -->
	
		<!-- All JS Custom Plugins Link Here here -->
@endsection
