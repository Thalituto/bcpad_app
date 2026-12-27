@extends('layouts.app', ['page' => 'personelbcpadb'])

@section('title', 'BCPAD')

@push('styles')
<link rel="stylesheet" href="/assets/css/histo.css">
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
                                <h2>PERSONEL DU BCPAD</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- slider Area End-->

        <!-- Safe Industery Start -->
       
            
        
        
        
        
        <!-- Team Start -->
        <div class="team-area section2-padding30">
            <div class="container">
                <div class="row">
                    <!-- Team Info -->
                    
                    <!-- single Tem -->
                     <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/J.jpg" alt="">
                            </div>
                             <div class="team-caption">
                                 <span><a href="#">William MAZAYAKANA<br>NOTA </a></span>
                                <p>Consultant Auditeur interne  </p>
                            </div>
                           
                        </div>
                         
                    </div>
                    
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/L.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                <span><a href="#">Ferdinand NZAU<br> MPEZO</a></span>
                                <p> Magasinier du BCPAD </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/I.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                 <span><a href="#">Abrahama MATONDO </a></span>
                                <p>Logisticien BCPAD ONGD </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/K.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                 <span><a href="#"></a></span>
                                <p>Directeur de l'école populaire de Kasi-PRODAK</p>
                            </div>
                        </div>
                    </div>
                   
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/M.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                 <span><a href="#">Franck LUKALAKIESE <br> DISWASANI</a></span>
                                <p> Animateur de Pool de Matadi  </p>
                            </div>
                        </div>
                    </div>
                    
                      
                    
                     <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/N.jpg" alt="">
                            </div>
                           <div class="team-caption">
                                 <span><a href="#"> Scott LUWAWU<br>  NZEZA </a></span>
                                <p> Animatrice, Sous-Pool de Kimpese</p>
                            </div>
                        </div>
                    </div>
                     <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/O.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                 <span><a href="#"> Vital NSIMBA NSUMBU <br>LUTANGU </a></span>
                                <p> Animateur de Pool de LUOZI  </p>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                  
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/P.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                 <span><a href="#"> Judith MANEKA <br>NZUZI</a></span>
                                <p> Animatrice du Sous-Pool de Sundi-Lutete  </p>
                            </div>
                        </div>
                    </div>
                    
                    
                </div>
                    <nav class="blog-pagination justify-content-center d-flex">
                            <ul class="pagination">
                                <li class="page-item">
                                    <a href="{{ route('pages.personelbcpad') }}" class="page-link" aria-label="Previous">
                                        <i class="ti-angle-left"></i>
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a href="{{ route('pages.personelbcpad') }}" class="page-link">1</a>
                                </li>
                                <li class="page-item active">
                                    <a href="{{ route('pages.personelbcpadb') }}" class="page-link">2</a>
                                </li>
                                <li class="page-item">
                                    <a href="{{ route('pages.personelbcpadb') }}" class="page-link" aria-label="Next">
                                        <i class="ti-angle-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
            </div>
        </div>
        <!-- Team End -->
        
      
        <!-- personel End -->
        <!-- Rayon d'action debut -->
        
 
        <!-- Rayon d'action fin -->
    </main>
       
    

   
	<!-- JS here -->
	
		<!-- All JS Custom Plugins Link Here here -->
@endsection
