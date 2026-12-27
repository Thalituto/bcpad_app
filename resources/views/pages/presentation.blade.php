@extends('layouts.app', ['page' => 'presentation'])

@section('title', 'BCPAD')

@push('vendor_styles')
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
@endpush

@push('styles')
<link rel="stylesheet" href="/assets/css/presentation.css">
<link rel="stylesheet" href="/assets/css/activites.css">
<link rel="stylesheet" href="/assets/css/gallery.css">
@endpush

@push('head_scripts')
@verbatim
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
@endverbatim
@endpush

@section('content')
<!-- Preloader Start 
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="/assets/img/logo/CEC.jpg" alt=""> 
                </div>
            </div>
        </div>
    </div>
    -->
     

    
     <div class="slider-area ">
            <!-- Mobile Menu -->
            <div class="single-slider slider-height2 d-flex align-items-center" data-background="/assets/img/hero/Industries_hero.jpg">
                   
                  <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="hero-cap text-center">
                                <h2>Présentation du BCPAD </h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- slider Area End-->

    <!-- ================ presentation section start ================= -->
    <div class="container box_1170">
        <br><br>
        
           <div class="frame">
  <img style="width: 100%;height: 100%;" src="/assets/img/presentation/Bureau%20BCPAD.jpg" alt="Nature">
</div>
       
             
    <div class="pres">
             <!-- slider Area Start-->
          
			<div class="sec-title">
        <br><h3><u style="color: #f27420;">Présentation du BCPAD</u>
             </h3>
              
        </div>
        <!--debut -->
     
        <div class="presentext">
          
       
             <h1 style="font-size:25px"> LE BUREAU DE COORDINATION ET D’APPUI AUX ACTIONS DE DEVELOPPEMENT(BCPAD) EST:</h1> 
 <ul>  
     
	<li><p style="margin-top:20px;line-height:25px;font-size:23px">1.Un Bureau Technique au rang des départements dans la CEC (BCPAD-CEC) ; 	</p></li>
            
<li><p style="font-size:23px;line-height:40px;">2. Une  Organisation Non Gouvernementale de Développement de la Communauté Evangélique du Congo (ONGD BCPAD-23ème CEC)  </p></li>
     </ul>       
            
</div>               
            
               <div class="sec-title">
        <br> <h2 style="font-size:25px">La Structure organisationnelle du BCPAD se presente de la manière suivante:</h2>
        </div>
 
	  <div class="frame1">
  <img style="width: 100%;height: 100%;" src="/assets/img/presentation/orni.png" alt="Nature">
</div>
       
         
           		<div class="sec-title">
        <br><h2 style="font-size:30px">Rayon d'action du BCPAD, voir dans la carte ci-dessous
             </h2>
        </div>
      
              <div class="frame">
  <img style="width: 100%;height: 100%;" src="/assets/img/presentation/rayonda.png" alt="Nature">
</div>  
    
              </div></div>
       <br><br>
    <!-- ================ presentation section end ================= -->
    <!-- Want To Work Start -->
  <div class="wantToWork-area w-padding">
            <div class="container">
                
		<div class="row text-center">
	        <div class="col">
	        <div class="counter">
      <i class="fa fa-briefcase fa-4x"></i>
      <h2 class="timer count-title count-number" data-to="28" data-speed="1500"></h2>
       <p class="count-text ">Années d'expériences</p>
    </div>
	        </div>
              <div class="col">
               <div class="counter">
      <i class="fa fa-file fa-4x"></i>
      <h2 class="timer count-title count-number" data-to="5" data-speed="1500"></h2>
      <p class="count-text ">rapport</p>
    </div>
              </div>
              <div class="col">
                  <div class="counter">
                    
      <i class="fa fa-building fa-4x"></i>
      <h2 class="timer count-title count-number" data-to="110" data-speed="1500"></h2>
                      <a style="color:#212529;"href="/assets/pdf/RéalisationsBCPAD.pdf#toolbar=0"><p class="count-text ">Projets réalisés</p></a>
    </div></div>
              <div class="col">
              <div class="counter">
             
      <i class="fa fa-handshake fa-4x"></i>
      <h2 class="timer count-title count-number" data-to="11" data-speed="1500"></h2>
                  <a style="color:#212529;"href="{{ route('pages.partenaires') }}">
                  <p class="count-text ">Partenaires</p></a>
    </div>
              </div>
         </div>
</div>

    </div>

    <!-- Want To Work End -->
    
    
    <!-- JS here -->
	
		<!-- All JS Custom Plugins Link Here here -->
@endsection

@push('scripts')
@verbatim
<script>
        $('#datepicker').datepicker({
            iconsLibrary: 'fontawesome',
            disableDaysOfWeek: [0, 0],
        //     icons: {
        //      rightIcon: '<span class="fa fa-caret-down"></span>'
        //  }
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
