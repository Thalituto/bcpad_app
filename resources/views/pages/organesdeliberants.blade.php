@extends('layouts.app', ['page' => 'organesdeliberants'])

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
                                <h2>ORGANES DELIBERANTS DU BCPAD</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- slider Area End-->
        <div class="whole-wrap">
		<div class="container box_1170">

            <section class="sample-text-area">
		<div class="container box_1170">
             <!--Premier--><h3 style="font-size:35px;text-align:left" class="text-heading"><u style="color: #f27420;">ORGANES DELIBERANTS DU BCPAD</u></h3>
            <h3 style="font-size:30px"class="text-heading">Les deux branches du BCPAD, à savoir le <b style="color: #f27420;"> BCPAD-CEC</b> et le<b style="color: #f27420;"> BCPAD-ONGD</b> ont des organes délibérants différents :</h3>
           
			<p style="font-size:25px;line-height:50px;"class="sample-text">
-Les organes délibérants du BCPAD-CEC sont : Le Comité de pilotage et le comité de gestion ;<br>
-Les organes délibérants du BCPAD-ONGD sont : l’Assemblée Générale, le Conseil d’Administration et le comité de gestion.

			</p><br><br>
                      <!--second-->
             <h3 style="font-size:30px;text-align:center"class="text-heading">Plus d'infos:<br></h3>
             <!--trois-->
            <h3 style="font-size:30px;text-align:center"class="text-heading"><a href="/assets/pdf/ORGANES%20DELIBERANTS%20DU%20BCPAD,%20attributions%20et%20membres.pdf#toolbar=0"><img src="/assets/pdf/pdf1.png" height="140px"><br>Cliquez ici</a></h3>
             <!--trois-->
           
          
		</div>
	</section>
            </div>
			</div>
        <!--Mission -->
    
        <!-- mission fin-->

    </main>
  
	<!-- JS here -->
	
		<!-- All JS Custom Plugins Link Here here -->
@endsection
