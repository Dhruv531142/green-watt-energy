@extends('layouts.front')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title">
                    <h1>About Us</h1>
                </div><!-- //.HERO-TEXT -->
            </div><!--- END COL -->
        </div><!--- END CONTAINER -->
    </section>
    <!-- END SECTION TOP -->

    <!-- About Us Section Start -->
    <section class="srex-about-us-two sbut srex-section">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-12 col-lg-8">
                    <div class="srex-section__head wow ud-fade-in-up" data-wow-delay="200ms">
                        <h5 class="srex-section__head__badge">
                            About Us
                        </h5>
                        <div class="d-flex align-content-center gap-5">
                            <h2 class="srex-section__head__title">
                                Advanced Eco-Friendly Power Solutions
                            </h2>
                            <img src="{{asset('assets/images/frame.png')}}" alt="About_Us_Frame"
                                class="srex-about-us-two__img wow ud-fade-in-down" data-wow-delay="200ms">
                        </div>
                    </div>
                    <div class="srex-about-us-two__left-content wow ud-fade-in-up" data-wow-delay="200ms">
                        <div class="srex-about-us-two__left-content__img">
                            <img src="{{asset('assets/images/home-two/about-us/about-us-left.png')}}" alt="About_Us_Left">
                        </div>
                        <div class="srex-about-us-two__left-content__right wow ud-fade-in-up" data-wow-delay="200ms">
                            <p>GreenWatt Energy offers a wide range of eco-friendly power solutions to meet various energy needs. Our Solar Photovoltaic (PV) Systems use sunlight to produce clean electricity, while our Concentrated Solar Thermal (CST) technology provides high-temperature heat for large-scale uses. We also explore new technologies to ensure we offer the latest and most effective solutions. For dependable power, our Diesel/Gas-Based systems are reliable and adaptable, and our Captive/Co-Generation Power Plants efficiently combine heat and electricity production. At GreenWatt Energy, we’re committed to delivering advanced solutions that help create a greener future.</p>
                            <a href="about-us.html" class="srex-btn srex-btn--primary mt-4">
                                Read More <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <img src="{{asset('assets/images/home-two/about-us/about-us-right.png')}}" alt="About_Us_Right"
                        class="srex-about-us-two__right-content__img wow ud-fade-in-up" data-wow-delay="200ms">
                    <div class="srex-about-us-two__box d-flex gap-3 wow ud-fade-in-up" data-wow-delay="200ms">
                        <img src="{{asset('assets/images/about-us/medal.png')}}" alt="Medal">
                        <div class="srex-about-us-two__box__text">
                            <h2>15+ Years</h2>
                            <p>of experience</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About Us Section End -->

    <!-- Features Start -->
    <section class="srex-features srex-section pb-4">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-12 col-12">
                    <div class="text-left">
                        <div class="srex-section__head">
                            <h5 class="srex-section__head__badge wow ud-fade-in-up" data-wow-delay="200ms">
                                <img src="{{asset('assets/images/badge-icon.svg')}}" alt="Badge Icon">
                                Our Features
                            </h5>
                            <h2 class="srex-section__head__title wow ud-fade-in-up" data-wow-delay="250ms">
                                Innovative and Reliable Green Energy Solutions
                            </h2>
                            <p class="mb-5  wow ud-fade-in-up" data-wow-delay="200ms">
                                At GreenWatt Energy, our diverse range of eco-friendly power solutions is designed to meet various energy needs. Our Solar Photovoltaic (PV) Systems convert sunlight into clean electricity, while our Concentrated Solar Thermal (CST) technology provides high-temperature heat for industrial-scale applications. We stay at the forefront of innovation, continuously exploring new technologies to offer the most advanced and efficient energy solutions. Our Diesel/Gas-Based systems provide reliable and adaptable power, and our Captive/Co-Generation Power Plants optimize energy use by efficiently producing both heat and electricity. With a commitment to sustainability, GreenWatt Energy delivers cutting-edge solutions that contribute to a greener future.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-12">
                    <div class="srex-info-box srex-info-box--feature-box">
                        <div class="row">
                            <div class="col-md-4 col-12">
                                <div class="srex-info-box__item wow ud-fade-in-up" data-wow-duration="1s">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="srex-info-box__item__img">
                                            <img src="{{asset('assets/images/about-us/our-mission.svg')}}"
                                                class="srex-info-box__item__logo" alt="GreenSun Support">
                                        </div>
                                    </div>
                                    <h3 class="srex-info-box__item__text">
                                        Our Mission
                                    </h3>
                                    <p class="mb-3">
                                        Our mission is to empower a sustainable future by providing innovative, reliable, and eco-friendly power solutions.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="srex-info-box__item wow ud-fade-in-up" data-wow-duration="1.3s">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="srex-info-box__item__img">
                                            <img src="{{asset('assets/images/about-us/our-vision.svg')}}"
                                                class="srex-info-box__item__logo" alt="BrightSun Support">
                                        </div>
                                    </div>
                                    <h3 class="srex-info-box__item__text">
                                        Our Vision
                                    </h3>
                                    <p class="mb-3">
                                        We envision a world where renewable energy powers reducing carbon footprints and creating a sustainable future for generations to come.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="srex-info-box__item wow ud-fade-in-up" data-wow-duration="1.6s">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="srex-info-box__item__img">
                                            <img src="{{asset('assets/images/about-us/Aim.svg')}}"
                                                class="srex-info-box__item__logo" alt="SolarPro Solutions">
                                        </div>
                                    </div>
                                    <h3 class="srex-info-box__item__text">
                                        Our Aim
                                    </h3>
                                    <p class="mb-3">
                                        Our aim is to be a global leader in the renewable energy sector, setting the standard for excellence in sustainable energy production.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Features End -->

    <!-- Testimonial Section Start -->
    <section class="srex-testi-ab srex-section mt-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="srex-section__head srex-section__head--mw wow ud-fade-in-up" data-wow-delay="200ms">
                        <h5 class="srex-section__head__badge">
                            Testimonial
                        </h5>
                        <h2 class="srex-section__head__title">What our clients say? </h2>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center align-items-center">
                <div class="col-12 col-lg-10 col-md-12 relative">
                    <div class="srex-testimonial-three__slider wow ud-fade-in-left" data-wow-delay="200ms">
                        <div class="srex-testimonial-three__slider__item">
                            <div class="srex-testimonial-three__slider__item__icon"><i
                                    class="fa-solid fa-quote-right"></i></div>
                            <div class="d-flex justify-content-between align-content-center">
                                <div class="srex-testimonial-three__slider__item__author">
                                    <h3>Rajesh Sharma</h3>
                                    <p>Homeowner</p>
                                </div>
                            </div>
                            <p class="srex-testimonial-three__slider__item__text">
                                Switching to solar with Green-Watt-Energy has been one of the best decisions we've made. Our energy bills have significantly decreased, and we love knowing that we're doing our part for the environment. The installation process was smooth, and the team was professional and knowledgeable.
                            </p>
                        </div>
                        <div class="srex-testimonial-three__slider__item">
                            <div class="srex-testimonial-three__slider__item__icon"><i
                                    class="fa-solid fa-quote-right"></i></div>
                            <div class="d-flex justify-content-between align-content-center">
                                <div class="srex-testimonial-three__slider__item__author">
                                    <h3>Priya Mehta</h3>
                                    <p>CEO of EcoTech Solutions</p>
                                </div>
                            </div>
                            <p class="srex-testimonial-three__slider__item__text">
                                Green Watt Energy transformed how our business operates by providing reliable and cost-effective solar energy solutions. Their expertise and commitment to sustainability align perfectly with our company values. We are thrilled with the results and the positive impact it has on our bottom line.
                            </p>
                        </div>
                        <div class="srex-testimonial-three__slider__item">
                            <div class="srex-testimonial-three__slider__item__icon"><i
                                    class="fa-solid fa-quote-right"></i></div>
                            <div class="d-flex justify-content-between align-content-center">
                                <div class="srex-testimonial-three__slider__item__author">
                                    <h3>Anil Kumar</h3>
                                    <p>Facilities Manager, Sunnydale School District</p>
                                </div>
                            </div>
                            <p class="srex-testimonial-three__slider__item__text">
                                Green Watt Energy made our transition to solar power seamless. Their team handled everything from start to finish with great attention to detail. We are now saving on energy costs and educating our students about the importance of renewable energy. It's been a win-win for our school and the community.
                            </p>
                        </div>
                    </div>
                    <div class="srex-testimonial-three__slider__nav">
                        <div class="srex-testimonial-three__slider__nav__prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="46"
                                viewBox="0 0 45 46" fill="currentColor">
                                <path
                                    d="M6.03633 23.7642L18.6926 36.4205C18.9564 36.6843 19.3143 36.8326 19.6875 36.8326C20.0607 36.8326 20.4186 36.6843 20.6824 36.4205C20.9463 36.1566 21.0945 35.7987 21.0945 35.4256C21.0945 35.0524 20.9463 34.6945 20.6824 34.4306L10.4256 24.1756H37.9688C38.3417 24.1756 38.6994 24.0274 38.9631 23.7637C39.2268 23.5 39.375 23.1423 39.375 22.7693C39.375 22.3963 39.2268 22.0387 38.9631 21.7749C38.6994 21.5112 38.3417 21.3631 37.9688 21.3631H10.4256L20.6824 11.108C20.9463 10.8441 21.0945 10.4862 21.0945 10.1131C21.0945 9.73989 20.9463 9.382 20.6824 9.11813C20.4186 8.85426 20.0607 8.70602 19.6875 8.70602C19.3143 8.70602 18.9564 8.85426 18.6926 9.11813L6.03633 21.7744C5.90558 21.905 5.80186 22.0601 5.73109 22.2308C5.66032 22.4015 5.6239 22.5845 5.6239 22.7693C5.6239 22.9541 5.66032 23.1371 5.73109 23.3078C5.80186 23.4785 5.90558 23.6336 6.03633 23.7642Z"
                                    fill="currentColor" />
                            </svg>
                        </div>
                        <div class="srex-testimonial-three__slider__nav__next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="46"
                                viewBox="0 0 45 46" fill="none">
                                <path
                                    d="M38.9637 23.7642L26.3074 36.4205C26.0436 36.6843 25.6857 36.8326 25.3125 36.8326C24.9393 36.8326 24.5814 36.6843 24.3176 36.4205C24.0537 36.1566 23.9055 35.7987 23.9055 35.4256C23.9055 35.0524 24.0537 34.6945 24.3176 34.4306L34.5744 24.1756H7.03125C6.65829 24.1756 6.3006 24.0274 6.03688 23.7637C5.77316 23.5 5.625 23.1423 5.625 22.7693C5.625 22.3963 5.77316 22.0387 6.03688 21.7749C6.3006 21.5112 6.65829 21.3631 7.03125 21.3631H34.5744L24.3176 11.108C24.0537 10.8441 23.9055 10.4862 23.9055 10.1131C23.9055 9.73989 24.0537 9.382 24.3176 9.11813C24.5814 8.85426 24.9393 8.70602 25.3125 8.70602C25.6857 8.70602 26.0436 8.85426 26.3074 9.11813L38.9637 21.7744C39.0944 21.905 39.1981 22.0601 39.2689 22.2308C39.3397 22.4015 39.3761 22.5845 39.3761 22.7693C39.3761 22.9541 39.3397 23.1371 39.2689 23.3078C39.1981 23.4785 39.0944 23.6336 38.9637 23.7642Z"
                                    fill="currentColor" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- Testimonial Section End -->

    @include('partials.front.contact-form')

@endsection

