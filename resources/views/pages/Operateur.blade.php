@extends('layouts.app', ['page' => 'Operateur'])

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
<div class="slider-area ">
            <!-- Mobile Menu -->
            <div class="single-slider slider-height2 d-flex align-items-center" data-background="/assets/img/hero/Industries_hero.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="hero-cap text-center">
                                <h2>BCPAD Opérateur </h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- slider Area End-->

    <!-- ================ presentation section start ================= -->
     
		<div class="container">
        <section class="sample-text-area">
				<div class="container box_1170">

			
			<h3 style="font-size:35px" class="text-heading"><u style="color: #f27420;">BCPAD-OPERATEUR</u></h3>
			<ul>
            <p style="font-size:26px;line-height:40px" class="sample-text">
		Le BCPAD est Opérateur dans l’ingénierie des projets de développement (élaboration-suivi-évaluation) dans les domaines suivants : 

<li style="font-size:26px">-Genre, démocratie et droits humains  </li> 
<li style="font-size:26px">-Environnement, micro finances et entrepreneuriat</li>
<li style="font-size:26px">-Santé  </li>
     <li style="font-size:26px">-Education et archives </li>
                
			</p>
            
            </ul>
            <!-- Second -->
            </div>
		
	</section>
       </div>
    <!-- ================ presentation section end ================= -->
    <!-- Want To Work Start -->
  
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
