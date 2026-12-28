<header>
    <div class="header-area">
        <div class="main-header">
            <div class="header-top top-bg d-none d-lg-block">
                <div class="container">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="header-info-left">
                            <ul>
                                <li>
                                    <i class="fa fa-phone"></i>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteInfo['phone']) }}">{{ $siteInfo['phone'] }}</a>
                                </li>
                                <li>
                                    <i class="fa fa-envelope"></i>
                                    <a href="mailto:{{ $siteInfo['email'] }}">{{ $siteInfo['email'] }}</a>
                                </li>
                            </ul>
                        </div>
                        <div class="header-info-right">
                            <ul>
                                <li><i class="fa fa-clock"></i> {{ $siteInfo['hours'] }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-bottom header-sticky">
                <div class="container">
                    <div class="row align-items-center">
                        <!-- Logo -->
                        <div class="col-xl-2 col-lg-2 col-md-2 col-6">
                            <div class="logo">
                                <a href="{{ route('home') }}">
                                    <img src="/assets/img/logo/CEC.jpg" height="64" alt="BCPAD - CEC">
                                </a>
                            </div>
                        </div>
                        <div class="col-xl-8 col-lg-8 col-md-7">
                            <!-- Main-menu -->
                            <div class="main-menu f-right d-none d-lg-block">
                                <nav aria-label="Navigation principale">
                                    <ul id="navigation">
                                        <li class="{{ $page === 'home' ? 'active' : '' }}">
                                            <a href="{{ route('home') }}">Accueil</a>
                                        </li>
                                        <li class="{{ $page === 'blog' ? 'active' : '' }}">
                                            <a href="{{ route('actualites.index') }}">Actualités</a>
                                        </li>
                                        <li class="has-children">
                                            <a href="#" aria-haspopup="true">Activités</a>
                                            <ul class="submenu">
                                                <li class="{{ $page === 'tep' ? 'active' : '' }}"><a href="{{ route('pages.tep') }}">TEP</a></li>
                                                <li><a href="#?page=PDL">PDL</a></li>
                                                <li class="{{ $page === 'loiorganique' ? 'active' : '' }}"><a href="{{ route('pages.loiorganique') }}">Vulgarisation loi organique</a></li>
                                                <li><a href="#?page=Entrepreneuriat">Entrepreneuriat</a></li>
                                                <li><a href="#?page=Monitoring Droits Humains">Monitoring Droits Humains</a></li>
                                                <li><a href="#?page=ContrôleC ">Contrôle Citoyens</a></li>
                                                <li><a href="#?page=AppuiFONSDEV">Appui au FONSDEV</a></li>
                                                <li><a href="#?page=AppuiMPME">Appui au MPME</a></li>
                                            </ul>
                                        </li>
                                        <li class="has-children">
                                            <a href="#" aria-haspopup="true">Services</a>
                                            <ul class="submenu">
                                                <li class="{{ $page === 'Operateur' ? 'active' : '' }}"><a href="{{ route('pages.Operateur') }}">Opérateur</a></li>
                                                <li class="{{ $page === 'maitreoeuvre' ? 'active' : '' }}"><a href="{{ route('pages.maitreoeuvre') }}">Maître d'œuvre</a></li>
                                                <li class="{{ $page === 'maitreouvrage' ? 'active' : '' }}"><a href="{{ route('pages.maitreouvrage') }}">Maître d'ouvrage délégué</a></li>
                                            </ul>
                                        </li>
                                        <li class="has-children">
                                            <a href="#" aria-haspopup="true">Qui sommes-nous ?</a>
                                            <ul class="submenu">
                                                <li class="{{ $page === 'presentation' ? 'active' : '' }}"><a href="{{ route('pages.presentation') }}">Présentation</a></li>
                                                <li class="{{ $page === 'historique' ? 'active' : '' }}"><a href="{{ route('pages.historique') }}">Historique</a></li>
                                                <li class="{{ $page === 'mission' ? 'active' : '' }}"><a href="{{ route('pages.mission') }}">Mission et Vision</a></li>
                                                <li class="{{ $page === 'valeurs' ? 'active' : '' }}"><a href="{{ route('pages.valeurs') }}">Valeurs</a></li>
                                                <li class="{{ $page === 'axeorientation' ? 'active' : '' }}"><a href="{{ route('pages.axeorientation') }}">Axes stratégiques du BCPAD</a></li>
                                                <li class="{{ $page === 'organesdeliberants' ? 'active' : '' }}"><a href="{{ route('pages.organesdeliberants') }}">Organes délibérants du BCPAD</a></li>
                                                <li class="{{ $page === 'personelbcpad' ? 'active' : '' }}"><a href="{{ route('pages.personelbcpad') }}">Personnel du BCPAD</a></li>
                                            </ul>
                                        </li>
                                        <li class="{{ $page === 'contact' ? 'active' : '' }}">
                                            <a href="{{ route('pages.contact') }}">Contact</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-3">
                            <!-- Header-btn -->
                            <div class="header-btn d-none d-lg-block">
                                <a href="{{ route('pages.gallerybcpad') }}" class="get-btn">Galerie projets</a>
                            </div>
                        </div>
                        <!-- Mobile Menu -->
                        <div class="col-12">
                            <div class="mobile_menu d-block d-lg-none">
                                <div class="m-nav-overlay" data-nav-overlay aria-hidden="true"></div>
                                <button type="button" class="m-nav-close" data-nav-close aria-label="Fermer le menu">
                                    <i class="ti-close" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
