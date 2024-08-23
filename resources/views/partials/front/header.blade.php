<!-- Header Start -->
<header class="srex-header srex-header--home-one">
    <div class="container">
        <nav
            class="ud-main-menu ud-main-menu--home-one d-flex align-items-center justify-content-between"
            aria-label="Main Navigation"
        >
            <div class="ud-main-menu__logo">
                <a href="{{url('/')}}">
                    <img src="{{asset('assets/images/green-watt-energy.png')}}" alt="Green Watt Energy">
                </a>
            </div>
            <ul class="ud-main-menu__links d-none d-lg-flex">
                <li>
                    <a href="{{url('/')}}">Home</a>
                </li>
                <li>
                    <a href="{{url('about')}}">About Us</a>
                </li>
                <li>
                    <a href="{{url('services')}}">Services <i class="fa-solid fa-angle-down"></i></a>
                    <ul class="ud-main-menu__sub-menu">
                        <li>
                            <a href="{{url('solar-photovoltaic-system')}}">Solar Photovoltaic (PV) System</a>
                        </li>
                        <li>
                            <a href="{{url('concentrated-solar-thermal')}}">Concentrated Solar Thermal</a>
                        </li>
                        <li>
                            <a href="{{url('emerging-technologies')}}">Emerging Technologies</a>
                        </li>
                        <li>
                            <a href="{{url('diesel-gas-based-captive-and-co-generation-power-plants')}}">Diesel/Gas-based
                                Captive / Co-generation Power Plants</a>
                        </li>
                        <li>
                            <a href="{{url('building-integrated-photovoltaic-system')}}">Building Integrated
                                Photovoltaic System</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="{{url('projects')}}">Projects</a>
                </li>
                <li>
                    <a href="{{url('blog')}}">Blog</a>
                </li>
                <li>
                    <a href="{{url('contact')}}">Contact</a>
                </li>
            </ul>

            <div class="ud-hamburger-menu d-block d-lg-none">
                <div class="ud-hamburger-menu__btn">
                    <span></span>
                </div>
            </div>

            <div class="srex-header__call d-flex align-items-center gap-2 m-0 d-none d-xl-flex">
                <img src="{{asset('assets/images/chat.svg')}}" alt="Chat">
                <div>
                    <span>Need help?</span>
                    <h4>
                        <a href="tel:{{config('settings.rel_number')}}">{{config('settings.rel_number_display')}}</a>
                    </h4>
                </div>
            </div>
        </nav>
    </div>

    <!-- Side Popup -->
    <div class="ud-side-popup ud-side-popup--home-one">
        <div class="ud-side-popup__header">
            <div class="ud-side-popup__header-logo">
                <img src="{{asset('assets/images/logo.png')}}" alt="Green Watt Energy Sidebar">
            </div>
            <button class="side-popup-close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="ud-side-popup__body">
            <ul class="metismenu" id="side-menu">
                <li>
                    <a href="{{url('/')}}">Home</a>
                </li>
                <li>
                    <a href="{{url('about')}}">About Us</a>
                </li>
                <li>
                    <a href="{{url('services')}}">Services <i class="fa-solid fa-plus"></i></a>
                    <ul class="sub-menu collapse" aria-expanded="false">
                        <li>
                            <a href="{{url('solar-photovoltaic-system')}}">Solar Photovoltaic (PV) System</a>
                        </li>
                        <li>
                            <a href="{{url('concentrated-solar-thermal')}}">Concentrated Solar Thermal</a>
                        </li>
                        <li>
                            <a href="{{url('emerging-technologies')}}">Emerging Technologies</a>
                        </li>
                        <li>
                            <a href="{{url('diesel-gas-based-captive-and-co-generation-power-plants')}}">Diesel/Gas-based
                                Captive / Co-generation Power Plants</a>
                        </li>
                        <li>
                            <a href="{{url('building-integrated-photovoltaic-system')}}">Building Integrated
                                Photovoltaic System</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="{{url('projects')}}">Projects</a>
                </li>
                <li>
                    <a href="{{url('blog')}}">Blog</a>
                </li>
                <li>
                    <a href="{{url('contact')}}">Contact</a>
                </li>
            </ul>
        </div>
        <div class="ud-side-popup__bottom">
            <div class="ud-side-popup__bottom-info">
                <div
                    class="ud-side-popup__bottom-info-box d-flex align-items-center gap-3 py-0 m-0"
                >
                    <i class="fa-solid fa-phone"></i>
                    <div class="ud-header-info-box__details">
                        <span>Need Help?</span>
                        <h4>
                            <a href="tel:{{config('settings.rel_number')}}">{{config('settings.rel_number_display')}}</a>
                        </h4>
                    </div>
                </div>
                <div
                    class="ud-side-popup__bottom-info-box d-flex align-items-center gap-3 py-0 m-0"
                >
                    <i class="fa-solid fa-paper-plane"></i>
                    <div class="ud-header-info-box__details">
                        <span>213, Blue Stone Complex, NR. Shyamdham Mandir, Sarthana Jakatnaka, Surat - 395006</span>
                        <h4>Gree Watt Energy</h4>
                        <small>Energy Of The Feature</small>
                    </div>
                </div>
                <div
                    class="ud-side-popup__bottom-info-box d-flex align-items-center gap-3 py-0 m-0"
                >
                    <i class="fa-solid fa-envelope"></i>
                    <div class="ud-header-info-box__details">
                        <span>Send email</span>
                        <h4>
                            <a href="mailto:{{config('settings.rel_number')}}">{{config('settings.rel_number')}}</a>
                        </h4>
                    </div>
                </div>
            </div>
            <ul class="ud-side-popup__bottom-socials">
                <li>
                    <a href="{{config('settings.facebook_url')}}">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                </li>
                <li>
                    <a href="{{config('settings.twitter_url')}}">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                </li>
                <li>
                    <a href="{{config('settings.instagram_url')}}">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </li>
                <li>
                    <a href="{{config('settings.youtube_url')}}">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>
<!-- Header End -->
