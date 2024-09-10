@extends('layouts.front')

@section('content')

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
                            <p>GreenWatt Energy offers a wide range of eco-friendly power solutions to meet various energy needs, ensuring both sustainability and efficiency. Our Solar Photovoltaic (PV) Systems use sunlight to produce clean electricity, while our Concentrated Solar Thermal (CST) technology provides high-temperature heat for large-scale uses, making it ideal for industrial applications. We also explore new technologies to ensure we offer the latest and most effective solutions to our customers. For dependable power, our Diesel/Gas-Based systems are reliable and adaptable, and our Captive/Co-Generation Power Plants efficiently combine heat and electricity production, maximizing energy utilization. At GreenWatt Energy, we’re committed to delivering advanced, cutting-edge solutions that help create a greener, more sustainable future.</p>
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

@endsection
