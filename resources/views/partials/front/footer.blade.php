<footer class="srex-footer-one">
    <div class="container">
        <div class="row justify-content-between align-items-center srex-footer-one__top">
            <div class="col-6 col-lg-6 col-md-6">
                <img
                    src="{{asset('assets/images/green-watt-energy.png')}}"
                    alt="Logo">
            </div>
            <div class="col-lg-6 col-6 col-md-6">
                <ul class="srex-footer__social_links">
                    <li>
                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    </li>
                    <li><a href="#"><i class="fa-brands fa-x"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-pinterest"></i></a></li>
                </ul>
            </div>
        </div>
        <hr>
        <div class="srex-footer__links">
            <div class="row">
                <div class="col-12 col-lg-3 col-md-6">
                    <div class="srex-footer__links__wrapper">
                        <h4>Contact US</h4>
                        <div class="srex-footer__links__content">
                            <ul class="srex-footer__contact">
                                <li>
                                    <div class="srex-footer__contact__icon">
                                        <i class="fa-solid fa-phone"></i>
                                    </div>
                                    <div class="srex-footer__contact__text">
                                        <p>
                                            <a href="tel:{{config('settings.rel_number')}}">{{config('settings.rel_number_display')}}</a>
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <div class="srex-footer__contact__icon" style="width: 90px">
                                        <i class="fa-solid fa-paper-plane"></i>
                                    </div>
                                    <div class="srex-footer__contact__text">
                                        <p>
                                            {{config('settings.address')}}
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <div class="srex-footer__contact__icon">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>
                                    <div class="srex-footer__contact__text">
                                        <p>
                                            <a href="mailto:info@driller.com">info@driller.com</a>
                                        </p>
                                        <p>
                                            <a href="mailto:info.example@driller.com">info.example@driller.com</a>
                                        </p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="srex-footer__links__wrapper">
                        <h4>Useful Links</h4>
                        <div class="srex-footer__links__content">
                            <ul class="srex-footer__links__list">
                                <li>
                                    <a href="{{url('')}}">Home</a>
                                </li>
                                <li>
                                    <a href="{{url('about')}}">About US</a>
                                </li>
                                <li>
                                    <a href="{{url('services')}}">Services</a>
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
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="srex-footer__links__wrapper">
                        <h4>More Service</h4>
                        <div class="srex-footer__links__content">
                            <ul class="srex-footer__links__list">
                                <li>
                                    <a href="#">Accounting</a>
                                </li>
                                <li>
                                    <a href="#">Risk Management</a>
                                </li>
                                <li>
                                    <a href="#">Accounting</a>
                                </li>
                                <li>
                                    <a href="#">Marketing</a>
                                </li>
                                <li>
                                    <a href="#">Financial</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-3 col-md-6">
                    <div class="srex-footer__links__wrapper">
                        <h4>Contact Us</h4>
                        <div class="srex-footer__links__content">
                            <div class="srex-footer__newsletter">
                                <p>
                                    It is a long established fact that a reader will be distracted
                                </p>
                                <div class="srex-news-letter__box__right">
                                    <form class="text-center" action="{{url('inquiry')}}" method="POST">
                                        @csrf
                                        <input placeholder="Enter your phone" type="text" name="mobile">
                                        <button type="submit" class="srex-btn srex-btn--primary">
                                            Get A Quoat
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        <div class="srex-footer__bottom">
            <div class="row">
                <div class="col-12 col-md-6">
                    <p>
                        &copy; {{date('Y')}} Green Watt Energy | All Rights Reserved
                    </p>
                </div>
                <div class="col-12 col-md-6">
                    <ul class="srex-footer__bottom__links">
                        <li>
                            <a href="#">Service</a>
                        </li>
                        <li>
                            <a href="#">Section</a>
                        </li>
                        <li>
                            <a href="#">About</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- jQuery -->
    <script src="{{asset('assets/vendors/jquery/jquery-3.6.0.min.js')}}"></script>
    <!-- Popper JS -->
    <script src="{{asset('assets/vendors/bootstrap/js/popper.min.js')}}"></script>
    <!-- Bootstrap JS -->
    <script src="{{asset('assets/vendors/bootstrap/js/bootstrap.min.js')}}"></script>
    <!-- Slick Slider JS -->
    <script src="{{asset('assets/vendors/slick-slider/slick.js')}}"></script>
    <!-- WOW JS -->
    <script src="{{asset('assets/vendors/wow/wow.min.js')}}"></script>
    <!-- MetisMenu JS -->
    <script src="{{asset('assets/vendors/metismenu/metismenu.js')}}"></script>

    <!-- Magnific Popup JS -->
    <script src="{{asset('assets/vendors/magnific-popup/magnific-popup.min.js')}}"></script>

    <!-- Waypoints JS -->
    <script src="{{asset('assets/vendors/waypoints/waypoints.min.js')}}"></script>
    <!-- CounterUp JS -->
    <script src="{{asset('assets/vendors/counterup/counterup.js')}}"></script>

    <!-- Mixitup -->
    <script src="{{asset('assets/vendors/jquery-mixitup/jquery-mixitup.min.js')}}"></script>

    <!-- Custom JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/additional-methods.min.js"></script>
    <script src="{{asset('assets/js/custom.js')}}"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</footer>
