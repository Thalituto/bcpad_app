@extends('layouts.app', ['page' => 'maitreoeuvre'])

@section('title', 'BCPAD')

@push('vendor_styles')
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
@endpush

@push('styles')
<link rel="stylesheet" href="/assets/css/services.css">
<link rel="stylesheet" href="/assets/css/activites.css">
<link rel="stylesheet" href="/assets/css/gallery.css">
@endpush

@push('head_scripts')
@verbatim
<script src="/assets/js/services.js"></script>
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
                                <h2>BCPAD<br>MAITRE D'OEUVRE</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- slider Area End-->

    <!-- ================ presentation section start ================= -->
       <div style="margin-bottom:35px" class="container box_1170">
      
       
               
    <div class="pres">
             <!-- slider Area Start-->
           
          
					
          <section class="sample-text-area">
		<div class="container box_1170">
          <div class="sec-title">
        <h3 style="font-size:28px" >LE BCPAD
             </h3>
        </div>
        <div class="presentext">
            <ul>
                 
        <p style="font-size:25px;">
          <b> Est Maître d’œuvre dans les filières suivantes : </b>  </p>
            <li style="font-size:26px">Eau et assainissement : aménagement des sources, construction des <br> citernes ferrociment, forage avec pompes manuelles, construction des 
            <br>latrines, douches et incinérateurs. </li>
            <li style="font-size:26px">Infrastructures de base : Pistes rurales, dalots, ponts et bâtiments. </li> 
            </ul>
      

</div>               
            
    
    </div>  
       

         </div>    </section>  
       </div>  
 

    <!-- ================ presentation section end ================= -->
    <!-- Want To Work Start -->
   <div class="wantToWork-area w-padding">
            <div class="container">
 <div class="row">
  <div class="col-md-12">

    <div id="mdb-lightbox-ui"></div>

    <div class="mdb-lightbox no-margin">

      <figure class="col-md-4">
       
          <img alt="picture" src="/assets/img/projetimg/forage.jpg" 
          idth="300" height="200" >
          <h3 class="text-center my-3">Forage Nsundi Kapita Longo, Luozi </h3>
        </a>
      </figure>

      <figure class="col-md-4">
      
          <img alt="picture" src="/assets/img/projetimg/incinerateur.jpg" width="300" height="200"
            />
          <h3 class="text-center my-3">Incinérateur,Kuilu-Ngongo</h3>
        </a>
      </figure>

      <figure class="col-md-4">
       
          <img alt="picture" src="/assets/img/projetimg/citerne.jpg" idth="300" height="200"
            />
          <h3 class="text-center my-3"> Citerne ferro-ciment 12000 litres, Kinshasa </h3>
        </a>
      </figure>

      <figure class="col-md-4">
        
          <img alt="picture" src="/assets/img/projetimg/Douches%20et%20latrines.jpg" width="300" height="200"
         />
          <h3 class="text-center my-3">Douches et latrines, Kwilu Ngongo</h3>
        </a>
      </figure>

      <figure class="col-md-4">
       
          <img alt="picture" src="/assets/img/projetimg/route.jpg"
           width="300" height="200" />
          <h3 class="text-center my-3">Réhabilitation pistes rurales </h3>
        </a>
      </figure>

      <figure class="col-md-4">
       
          <img alt="picture" src="/assets/img/projetimg/EPA%20Nkeban.jpg"
            width="300" height="200" />
          <h3 class="text-center my-3">C.S. Athénée</h3>
        </a>
      </figure>

      <figure class="col-md-4">
       
          <img alt="picture" src="/assets/img/projetimg/Pont%20NDUNDJI.jpg"  
               width="300" height="200"/>
          <h3 class="text-center my-3"> Pont NDUNDJI, axe Muanda</h3>
        </a>
      </figure>

      <figure class="col-md-4">
     
          <img alt="picture" src="/assets/img/projetimg/EP2%20Madimba.jpg"
            width="300" height="200"/>
          <h3 class="text-center my-3">   EP 2 Madimba</h3>
        </a>
      </figure>

      <figure class="col-md-4">
      
          <img alt="picture" src="/assets/img/projetimg/routr.jpg"
           width="300" height="200" />
          <h3 class="text-center my-3">Ouverture piste rurale,Luozi</h3>
        </a>
      </figure>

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
