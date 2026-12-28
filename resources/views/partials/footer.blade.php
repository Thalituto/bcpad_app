<footer class="m-footer">
    <div class="m-footer__main">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="m-footer__brand">
                        <a href="{{ route('home') }}" class="m-footer__logo">
                            <img src="/assets/img/logo/CEC.jpg" alt="BCPAD - CEC">
                            <span>BCPAD</span>
                        </a>
                        <ul class="m-footer__about">
                            <li>Le Bureau de Coordination des Projets et d’Appui aux actions de développement est:</li>
                            <li>Un Bureau Technique au rang des départements dans la CEC (BCPAD-CEC) ;</li>
                            <li>Une Organisation Non Gouvernementale de Développement de la Communauté Evangélique du Congo (ONGD BCPAD-23ème CEC)</li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-6">
                    <h3 class="m-footer__title">Contact Info</h3>
                    <ul class="m-footer__contact">
                        <li>
                            <i class="ti-location-pin"></i>
                            <span>Siège Social : Kongo Central<br>74 S.U du plan cadastral, en diagonale de l’hôpital IME, Cité de Kimpese, Territoire de Songololo</span>
                        </li>
                        <li>
                            <i class="ti-mobile"></i>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteInfo['phone']) }}">{{ $siteInfo['phone'] }}</a>
                        </li>
                        <li>
                            <i class="ti-email"></i>
                            <a href="mailto:{{ $siteInfo['email'] }}">{{ $siteInfo['email'] }}</a>
                        </li>
                    </ul>
                </div>

                <div class="col-xl-2 col-lg-2 col-md-6">
                    <h3 class="m-footer__title">Liens Important</h3>
                    <ul class="m-footer__links">
                        <li class="{{ $page === 'videos' ? 'active' : '' }}"><a href="{{ route('pages.videos') }}">Videos</a></li>
                        <li class="{{ $page === 'gallerybcpad' ? 'active' : '' }}"><a href="{{ route('pages.gallerybcpad') }}">Voir les projets en images</a></li>
                        <li class="{{ $page === 'contact' ? 'active' : '' }}"><a href="{{ route('pages.contact') }}">Contact</a></li>
                        <li><a href="#">Services</a></li>
                        <li><a href="#">Support</a></li>
                    </ul>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-6">
                    <h3 class="m-footer__title">Partenaires</h3>
                    <div class="m-footer__partners">
                        @foreach ($partners as $partner)
                            @if (filled($partner->url))
                                <a href="{{ $partner->url }}" target="_blank" rel="noopener" aria-label="{{ $partner->name }}">
                                    <img src="{{ $partner->logoUrl() }}" alt="{{ $partner->name }}" loading="lazy">
                                </a>
                            @else
                                <span>
                                    <img src="{{ $partner->logoUrl() }}" alt="{{ $partner->name }}" loading="lazy">
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="m-footer__bottom">
        <div class="container">
            <div class="m-footer__bottom-inner">
                <p>Copyright &copy; {{ date('Y') }} Tout droit reservé | <i class="ti-heart" aria-hidden="true"></i> by_Thaliservices</p>
                <div class="m-footer__social">
                    <a href="https://web.facebook.com/Bcpad-Cec-100535101748908/?ref=your_pages" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.youtube.com/channel/UCnVLnaX6hyqxwyrFlG9rqdg?view_as=subscriber" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>
