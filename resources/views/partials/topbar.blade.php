


<header>
        <!-- Header Start -->
       <div class="header-area">
            <div class="main-header ">
                <div class="header-top top-bg d-none d-lg-block">
                   <div class="container">
                       <div class="col-xl-12">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="header-info-left">
                                <ul>     
                                    <li>+243 81 51 26 433 </li>
                                    <li>bcpad_cec@yahoo.fr</li>
                                </ul>
                            </div>
                            <div class="header-info-right">
                                <ul>     
                                    <li>Lundi - Vendredi: 8:00 - 16:00 /fermer le week-end</li>
                                </ul>
                            </div>
                       </div>
                       </div>
                   </div>
                </div>
               <div style="background-color:#fff" class="header-bottom  header-sticky">
                    <div class="container">
                        <div class="row align-items-center">
                            <!-- Logo -->
                            <div class="col-xl-2 col-lg-1 col-md-1">
                                <div class="logo">
                                 <a href="{{ route('home') }}"><img src="/assets/img/logo/CEC.jpg" height="85px"alt=""></a>
                                            
                                </div>
                            </div>
                            <div class="col-xl-8 col-lg-8 col-md-8">
                                <!-- Main-menu -->
                                <div class="main-menu f-right d-none d-lg-block">
                                    <nav>
                                        <ul id="navigation">                                                                                                                                     
                                           
                                            <li class="{{ $page === 'home' ? 'active' : '' }}"><a href="{{ route('home') }}">Acceuil</a></li>
                                            
                                      <li class="{{ $page === 'blog' ? 'active' : '' }}"><a href="{{ route('actualites.index') }}">Actualités</a></li>
                                            
                                            <li><a href="#">Activités</a>
                                                <ul class="submenu">
                                                     <li class="{{ $page === 'tep' ? 'active' : '' }}"><a href="{{ route('pages.tep') }}">TEP</a></li>
                                                    
                                                    <li class="{{ $page === 'PDL' ? 'active' : '' }}"><a href="#?page=PDL">PDL</a></li>
                                                      <li class="{{ $page === 'loiorganique' ? 'active' : '' }}"><a href="{{ route('pages.loiorganique') }}">Vulgarisation loi organique</a></li>
                                                     <li class="{{ $page === 'Entrepreneuriat' ? 'active' : '' }}"><a href="#?page=Entrepreneuriat">Entrepreneuriat</a></li>
                                                  
                                                     <li class="{{ $page === 'Monitoring ' ? 'active' : '' }}"><a href="#?page=Monitoring Droits Humains">Monitoring Droits Humains</a></li>
                                                   <li class="{{ $page === 'ContrôleC ' ? 'active' : '' }}"><a href="#?page=ContrôleC ">Contrôle Citoyens</a></li>
                                                   
                                                   <li class="{{ $page === 'AppuiFONSDEV ' ? 'active' : '' }}"><a href="#?page=AppuiFONSDEV">Appui au FONSDEV</a></li>
                                                 
                                                     <li class="{{ $page === 'AppuiMPME ' ? 'active' : '' }}"><a href="#?page=AppuiMPME">Appui au MPME</a></li>
                                                 
                                                        
                                                </ul>
                                            </li>
                                            
                                            <li><a href="#">Services</a>
                                                 <ul class="submenu">
                                                     <li class="{{ $page === 'Operateur' ? 'active' : '' }}"><a href="{{ route('pages.Operateur') }}">OPÉRATEUR</a></li>
                                                     
                                                      <li class="{{ $page === 'maitreoeuvre' ? 'active' : '' }}"><a href="{{ route('pages.maitreoeuvre') }}">MAITRE D'OEUVRE</a></li>
                                              
                                                      <li class="{{ $page === 'maitreouvrage' ? 'active' : '' }}"><a href="{{ route('pages.maitreouvrage') }}">MAITRE D'OUVRAGE DELEGUÉ</a></li>
                                                    
                                                   
                                                     </ul>
                                            </li>
                                           
                                            <li><a href="#">Qui sommes nous?</a>
                                                <ul class="submenu">
                                <li class="{{ $page === 'presentation' ? 'active' : '' }}"><a href="{{ route('pages.presentation') }}">Présentation</a></li>
                                <li class="{{ $page === 'historique' ? 'active' : '' }}"><a href="{{ route('pages.historique') }}">Historique</a></li>
                                                    
                                     <li class="{{ $page === 'mission' ? 'active' : '' }}"><a href="{{ route('pages.mission') }}">Mission et Vision</a></li>
                                         
                                    <li class="{{ $page === 'valeurs' ? 'active' : '' }}"><a href="{{ route('pages.valeurs') }}">Valeurs</a></li>
                                              
                                  <li class="{{ $page === 'axeorientation' ? 'active' : '' }}"><a href="{{ route('pages.axeorientation') }}">AXES STRATEGIQUES DU BCPAD</a></li>
                                        
                                 
                                         <li class="{{ $page === 'organesdeliberants' ? 'active' : '' }}"><a href="{{ route('pages.organesdeliberants') }}">ORGANES DELIBERANTS DU BCPAD</a></li> 
                                                    
                                                    
                                         <li class="{{ $page === 'personelbcpad' ? 'active' : '' }}"><a href="{{ route('pages.personelbcpad') }}">PERSONNEL DU BCPAD</a></li> 
                                         
                                                </ul>
                                                
                                            </li>
                                           
                                            <li class="{{ $page === 'contact' ? 'active' : '' }}"><a href="{{ route('pages.contact') }}">Contact</a></li> 
                                        </ul>
                                    </nav>
                                </div>
                            </div>             
                            <div class="col-xl-2 col-lg-3 col-md-3">
                                <!-- Header-btn -->
                                <div class="header-btn d-none d-lg-block">
                                    
                                          <a href="{{ route('pages.gallerybcpad') }}"  class="get-btn">Galerie projets</a>
                                   
                                </div>
                            </div>
                            <!-- Mobile Menu -->
                            <div class="col-12">
                                <div class="mobile_menu d-block d-lg-none"></div>
                            </div>
                        </div>
                    </div>
               </div>
            </div>
       </div>
        <!-- Header End -->
    </header>