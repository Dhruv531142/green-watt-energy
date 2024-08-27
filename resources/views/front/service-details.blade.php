@extends('layouts.front')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title">
                    <h1>{{$service->title}}</h1>
                    <ul>
                        <li><a href="{{url('services')}}">Services</a></li>
                        <li> > {{$service->title}}</li>
                    </ul>
                </div><!-- //.HERO-TEXT -->
            </div><!--- END COL -->
        </div><!--- END CONTAINER -->
    </section>
    <!-- END SECTION TOP -->

    <!--  Latest PortFolio Start -->
    <section class="srex-single-project srex-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-sm-12 col-xs-12">
                    <div class="single_ser_info">
                        <h4>Services</h4>
                        <a href="#">Business Advice <i class="fa-solid fa-arrow-right"></i></a>
                        <a href="#">Logo Marketing <i class="fa-solid fa-arrow-right"></i></a>
                        <a href="#">Regular the product <i class="fa-solid fa-arrow-right"></i></a>
                        <a href="#">Precious metal stant <i class="fa-solid fa-arrow-right"></i></a>
                        <a href="#">Labratory big service <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="single_brochure">
                        <h4>Brochure</h4>
                        <div class="single_bro_doc">
                            <div class="sbd_icon"><i class="fa-regular fa-folder"></i></div>
                            <h5>Document New business</h5>
                            <p>Business Consulation</p>
                            <div class="sbd_icon_two"><i class="fa-solid fa-cloud-arrow-down"></i></div>
                        </div>
                        <div class="single_bro_doc">
                            <div class="sbd_icon"><i class="fa-regular fa-folder"></i></div>
                            <h5>Document New business</h5>
                            <p>Business Consulation</p>
                            <div class="sbd_icon_two"><i class="fa-solid fa-cloud-arrow-down"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-sm-12 col-xs-12">
                    <div class="single_pro_details single_ser_details">
                        <div class="srex-single-pro-img">
                            <img src="{{asset('assets/images/single_pro_img.png')}}" alt="" />
                        </div>
                        <h1>Benefit Of Solar Energy</h1>
                        <p>Nullam vel nibh facilisis lectus fermentum ultrices quis non risus. Lore ipsum dolor sit
                            amet, consectetur adipiscing elit.</p>
                        <ul>
                            <li><i class="fa-solid fa-check"></i> Creating a Bananced And Nutritions</li>
                            <li><i class="fa-solid fa-check"></i> The importance Of staying Hydraed</li>
                            <li><i class="fa-solid fa-check"></i> The Link Between Mental Health</li>
                            <li><i class="fa-solid fa-check"></i> How to get Enough Sleep</li>
                        </ul>
                        <p>Nullam vel nibh facilisis lectus fermentum ultrices quis non risus. Lore ipsum dolor sit
                            amet, consectetur adipiscing elit. In hac habit asse pla dictumst. Duis porta, quam ut
                            finibus ultrices, lorem lacus. Nullam vel nibh facilisis lectus fermentum ultrices quis non
                            risus. Lore ipsum dolor sit amet, consectetur adipiscing elit. In hac habit asse pla
                            dictumst. Duis porta, quam ut finibus ultrices, lorem lacus.</p>
                        <h4>Simple Four Steps</h4>
                        <p>Nullam vel nibh facilisis lectus fermentum ultrices quis non risus. Lore ipsum dolor sit
                            amet, consectetur adipiscing elit. In hac habit asse pla dictumst. Duis porta, quam ut
                            finibus ultrices, lorem lacus</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--  Latest PortFolio End -->
    @include('partials.front.contact-form')
@endsection
