@extends('layouts.app', ['page' => 'maitreouvrage'])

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
                                <h2>Maître d’ouvrage délégué, comme Agence Locale d’Exécution (ALE)</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- slider Area End-->

        <!--Mission -->
       <section class="sample-text-area">
		<div class="container box_1170">
          
			
			<h3 style="font-size:35px" class="text-heading"><u style="color: #f27420;">BCPAD-MAÎTRE D’OUVRAGE DÉLÉGUÉ</u></h3>
			<ul>
            <p style="font-size:26px;" class="sample-text">
		Le BCPAD est Maître d’ouvrage délégué, comme Agence Locale d’Exécution (ALE) dans les filières suivantes :<br> 

<li style="font-size:26px"> -Eau et assainissement : aménagement des sources, construction des citernes ferrociment, <br> forage avec pompes manuelles,construction des latrines, douches et incinérateurs. </li> 
<li style="font-size:26px"> -Infrastructures de base : Pistes rurales, dalots, ponts et bâtiments. </li><br>
<li style="font-size:26px"> -Equipements en matériels informatique et médicaux. </li><br>

                
			</p>
            
            </ul>
            <!-- Second -->
           
		</div>
	</section>
        <!-- mission fin-->

    </main>
    
	<!-- JS here -->
	
		<!-- All JS Custom Plugins Link Here here -->
@endsection
