@extends('layouts.app', ['page' => 'mission'])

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
                                <h2>Mission et Vision du BCPAD</h2>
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
					<h3 style="font-size:40px;text-align:center" class="text-heading"><u style="color: #f27420;">LA VISION DU BCPAD</u></h3><br>
				<div class="row">
					<div class="col-md-3">
						<img src="/assets/img/mission/vision.png" alt="" class="img-fluid">
					</div>
					<div class="col-md-9 mt-sm-20">
				<p style="font-size:28px;line-height:50px;"class="sample-text">
             Le BCPAD aspire une société émergente, libérée et capable<br> de se prendre en charge, jouissant de son bien-être et de la <br>dignité humaine. 
                
			</p>
					</div>
				</div>
			</div>
            <div class="section-top-border">
					<h3 style="font-size:40px;text-align:center" class="text-heading"><u style="color: #f27420;">LA MISSION DU BCPAD</u></h3><br>
				<div class="row">
					<div class="col-md-3">
						<img src="/assets/img/mission/mission.jpg" alt="" class="img-fluid">
					</div>
					<div class="col-md-9 mt-sm-20">
				<p style="font-size:26px;line-height:50px;"class="sample-text">
             Le BCPAD a pour mission le développement de tout homme et de tout l’homme par l’amélioration des conditions de vie des communautés de base dans le  rayon d’action de la CEC. <br>
           En ce qui concerne la branche du BCPAD-ONGD son rayon d'action s'etend aussi dans les autres provinces et en dehors de la République Démocratique du Congo. 
                
                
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
