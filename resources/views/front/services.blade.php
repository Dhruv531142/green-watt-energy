@extends('layouts.front')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title">
                    <h1>Services</h1>
                    <ul>
                        <li><a href="index-2.html">Home</a></li>
                        <li> > Services</li>
                    </ul>
                </div><!-- //.HERO-TEXT -->
            </div><!--- END COL -->
        </div><!--- END CONTAINER -->
    </section>
    <!-- END SECTION TOP -->

    <!-- Service Start -->
    <section class="srex-service">
        <div class="container">
            <div class="srex-info-box">
                <div class="row">
                    @foreach ($data['services'] as $service)
                    <div class="col-md-4 col-12">
                        <div class="srex-info-box__item wow ud-fade-in-up" data-wow-delay="200ms">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="srex-info-box__item__img">
                                    <img src="assets/images/home-one/service/service-1.svg"
                                        class="srex-info-box__item__logo" alt="PowerSun Assistance">
                                </div>
                            </div>
                            <h3 class="srex-info-box__item__text">
                                {{$service->title}}
                            </h3>
                            <p class="srex-service-text">
                                {{$service->sort_description}}
                            </p>
                            <div class="srex-info-box__more">
                                <a href="{{url('services/'.$service->slug)}}">Read More
                                    <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!-- Service End -->

    <!-- Contact Section Start -->
    @include('partials.front.contact-form')
    <!-- Contact Section End -->
@endsection
