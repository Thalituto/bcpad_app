@extends('layouts.app', ['page' => 'personelbcpad'])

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
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="team-info mb-30 pt-45">
                          <h2>PERSONNEL CLE DU BCPAD</h2>  
                          <p>Le BCPAD-ONGD dispose d’un personnel compétent et expérimenté</p>

                          <a href="{{ route('pages.contact') }}" class="btn">Contacter nous</a>
                        </div>
                    </div>
                    <!-- single Tem -->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/A.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                <span><a href="#">Ir. Sylvain TUTONDELE MAHEMA</a></span>
                                <p>Coordinateur </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/B.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                 <span><a href="#">Simon NLEMVO NKAMBU </a></span>
                                <p>Chargé des programmes </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/C.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                 <span><a href="#">TDR Justin MAYEMBA NLANDU</a></span>
                                <p>Chargé d’études et capitalisation </p>
                            </div>
                        </div>
                    </div>
                   
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/E.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                 <span><a href="#">Samson BAYAKIDI BATOMENE </a></span>
                                <p>Responsable Administratif et Financier </p>
                            </div>
                        </div>
                    </div>
                    
                      
                    
                     <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/rn.jpg" alt="">
                            </div>
                           <div class="team-caption">
                                 <span><a href="#">Roger MAYANGI  <br>MUANDA </a></span>
                                <p>Secrétaire Technique Bureau d'Etudes</p>
                            </div>
                        </div>
                    </div>
                    
                    
                     
                     <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/G.jpg" alt="">
                            </div>
                           <div class="team-caption">
                                 <span><a href="#"> Flodin BITALA<br> NTONTOLO </a></span>
                                <p>Chef du personnel du BCPAD</p>
                            </div>
                        </div>
                    </div>
                    
                    
                     <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/F.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                 <span><a href="#"> Rosalie MINA <br>LUNZAYILADIO </a></span>
                                <p>Logisticienne </p>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                  
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                        <div class="single-team mb-30">
                            <div class="team-img">
                                <img src="/assets/img/team/H.jpg" alt="">
                            </div>
                            <div class="team-caption">
                                 <span><a href="#"> Norbert LUNSEVILA MAYENIKINI</a></span>
                                <p>Chef de service Communication et Ressources humaines  </p>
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
        
        <!-- Want To Work Start -->
        <div class="wantToWork-area w-padding">
            <div class="container">
               <div class="section-top-border">
				<h3 class="mb-30">Liste du personnel clé dont les CV sont annexe </h3>
				<div class="progress-table-wrap">
					<div class="progress-table">
						<div class="table-head">
							<div class="serial"> </div>
							<div class="country">DESIGNATION</div>
							<div class="visit">EXPERIENCE PROFESSIONNELLE  </div>
							<div class="percentage">Diplôme</div>
						</div>
						<div class="table-row">
							<div class="serial"></div>
							<div class="country">Ir. Sylvain TUTONDELE MAHEMA </div>
							<div class="visit">27 ans </div>
							<div class="percentage">
								Ir Ponts et Chaussées & Expert en Ingénierie de Développement Local 
							</div>
						</div>
						<div class="table-row">
							<div class="serial"></div>
							<div class="country"> Simon NLEMVO NKAMBU</div>
							<div class="visit">15 ans</div>
							<div class="percentage">
								Master 1 développement 	
							</div>
						</div>
						<div class="table-row">
							<div class="serial"></div>
							<div class="country">TDR Justin MAYEMBA NLANDU</div>
							<div class="visit">25 ans</div>
							<div class="percentage">
								L2 Technique et Sciences de Développement 
							</div>
						</div>
						<div class="table-row">
							<div class="serial"></div>
							<div class="country"> Ir Vigny MUZANDI LUVINGILA</div>
							<div class="visit">20 ans</div>
							<div class="percentage">
								 	Architecte 	
							</div>
						</div>
						<div class="table-row">
							<div class="serial"></div>
							<div class="country"> Samson BAYAKIDI BATOMENE</div>
							<div class="visit">29 ans</div>
							<div class="percentage">
								G3 Sciences commerciales 
							</div>
						</div>
						<div class="table-row">
							<div class="serial"></div>
							<div class="country">Rose MINA</div>
							<div class="visit">10 ans</div>
							<div class="percentage">
									Logisticienne	
							</div>
						</div>
						<div class="table-row">
							<div class="serial"></div>
							<div class="country"> Norbert LUNSEVILA MAYENIKINI </div>
							<div class="visit">20 ans</div>
							<div class="percentage">
								L2 Sciences sociales
							</div>
						</div>
                        
						
					</div>
				</div>
			</div>
            </div>
        </div>
        <!-- personel End -->
        <!-- Rayon d'action debut -->
        
 
        <!-- Rayon d'action fin -->
    </main>
       
    

   
	<!-- JS here -->
	
		<!-- All JS Custom Plugins Link Here here -->
@endsection
