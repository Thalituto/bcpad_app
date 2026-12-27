@extends('layouts.app', ['page' => 'contact'])

@section('title', 'BCPAD')

@push('styles')
<link rel="stylesheet" href="/assets/css/activites.css">
<link rel="stylesheet" href="/assets/css/gallery.css">
@endpush

@section('body-style', 'background-color:#fff')

@section('content')
<!-- Preloader Start -->
     <!--
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="/assets/img/logo/logo.png" alt="">
                </div>
            </div>
        </div>
    </div>-->
    <!-- Preloader Start -->
 
    <!-- slider Area Start-->
    <div class="slider-area ">
        <!-- Mobile Menu -->
        <div class="single-slider slider-height2 d-flex align-items-center" data-background="/assets/img/hero/contact_hero.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap text-center">
                            <h2>Contactez Nous</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slider Area End-->

    <!-- ================ contact section start ================= -->
    <section class="contact-section">
            <div class="container">
                <div class="d-none d-sm-block mb-5 pb-4">
                  <img src="/assets/img/contact/BCPADMAPS.png" width="1200px" >
                </div>
    
    
                <div class="row">
                  
                    <div class="col-lg-8" id="formulaire-contact">
                        @if (session('contact_status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('contact_status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form class="form-contact contact_form" action="{{ route('contact.send') }}" method="post" id="contact-form">
                            @csrf
                            <div class="d-none" aria-hidden="true">
                                <input type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <textarea class="form-control w-100" name="message" id="message" cols="30" rows="9" placeholder="Entrez votre message" required>{{ old('message') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input class="form-control valid" name="name" id="name" type="text" placeholder="Entrez votre nom" value="{{ old('name') }}" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input class="form-control valid" name="email" id="email" type="email" placeholder="Entrez votre adresse mail" value="{{ old('email') }}" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <input class="form-control" name="subject" id="subject" type="text" placeholder="Entrez le motif" value="{{ old('subject') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <button type="submit" class="btn" style="background-color:#f27420; color:#ffffff;">Envoyer</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-3 offset-lg-1">
                        <div class="media contact-info">
                            <span class="contact-info__icon"><i class="ti-home"></i></span>
                            <div class="media-body">
                                <h3>REPUBLIQUE DEMOCRATIQUE DU CONGO .</h3>
                                <p>Cité de Kimpese, Territoire de Songololo, Kongo Central </p>
                            </div>
                        </div>
                        <div class="media contact-info">
                            <span class="contact-info__icon"><i class="ti-tablet"></i></span>
                            <div class="media-body">
                                <h3> (+243) 81 51 26 433 : 097419124</h3>
                                <p>contact</p>
                            </div>
                        </div>
                        <div class="media contact-info">
                            <span class="contact-info__icon"><i class="ti-email"></i></span>
                            <div class="media-body">
                                <h3>bcpad_cec@yahoo.fr/ tutomah@yahoo.fr </h3>
                                <p>Envoyez nous un message</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <!-- ================ contact section end ================= -->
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
