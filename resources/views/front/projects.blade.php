@extends('layouts.front')

@section('content')
<!-- START SECTION TOP -->
<section class="section-top">
    <div class="container">
        <div class="col-lg-10 offset-lg-1 text-center">
            <div class="section-top-title">
                <h1>Projects</h1>
            </div><!-- //.HERO-TEXT -->
        </div><!--- END COL -->
    </div><!--- END CONTAINER -->
</section>
<!-- END SECTION TOP -->

 <!--  Latest PortFolio Start -->
<section class="srex-portfolio sp_pad srex-section">
    <div class="container-fluid">
        <div class="controls wow ud-fade-in-up" data-wow-delay="200ms">
            <ul id="filters">
                <li class="filter active" data-filter="all">All</li>
                <li class="filter" data-filter=".power">Power</li>
                <li class="filter" data-filter=".eco-solar">
                    Eco Solar
                </li>
                <li class="filter" data-filter=".solar-pro">
                    Solar Pro
                </li>
                <li class="filter" data-filter=".energy">Energy</li>
            </ul>
        </div>
        <div class="row" id="srex-ho-filter">
            <div class="col-md-6 col-lg-4 col-xl-4 col-12 filter-item solar-pro">
                <a href="project-details.html">
                    <div class="srex-portfolio__item wow ud-fade-in-up" data-wow-delay="200ms">
                        <img
                            src="assets/images/portfolio/portfolio-1.png"
                            alt="portfolio-1"
                        >
                        <div class="srex-portfolio__item__title">
                            <h3>Equality and solidarity</h3>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-4 col-12 filter-item power">
                <a href="project-details.html">
                    <div class="srex-portfolio__item wow ud-fade-in-up" data-wow-delay="200ms">
                        <img
                            src="assets/images/portfolio/portfolio-2.png"
                            alt="portfolio-1"
                        >
                        <div class="srex-portfolio__item__title">
                            <h2>02</h2>
                            <h3>Windward Renewables</h3>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-4 col-12 filter-item eco-solar">
                <a href="project-details.html">
                    <div class="srex-portfolio__item wow ud-fade-in-up" data-wow-delay="200ms">
                        <img
                            src="assets/images/portfolio/portfolio-3.png"
                            alt="portfolio-1"
                        >
                        <div class="srex-portfolio__item__title">
                            <h2>03</h2>
                            <h3>Sun Breeze Power</h3>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-4 col-12 filter-item energy">
                <a href="project-details.html">
                    <div class="srex-portfolio__item wow ud-fade-in-up" data-wow-delay="200ms">
                        <img
                            src="assets/images/portfolio/portfolio-4.png"
                            alt="portfolio-1"
                        >
                        <div class="srex-portfolio__item__title">
                            <h2>04</h2>
                            <h3>Wind Whisper Energy</h3>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-4 col-12 filter-item power">
                <a href="project-details.html">
                    <div class="srex-portfolio__item wow ud-fade-in-up" data-wow-delay="200ms">
                        <img
                            src="assets/images/portfolio/portfolio-2.png"
                            alt="portfolio-1"
                        >
                        <div class="srex-portfolio__item__title">
                            <h2>02</h2>
                            <h3>Windward Renewables</h3>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-4 col-12 filter-item eco-solar">
                <a href="project-details.html">
                    <div class="srex-portfolio__item wow ud-fade-in-up" data-wow-delay="200ms">
                        <img
                            src="assets/images/portfolio/portfolio-3.png"
                            alt="portfolio-1"
                        >
                        <div class="srex-portfolio__item__title">
                            <h2>03</h2>
                            <h3>Sun Breeze Power</h3>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
<!--  Latest PortFolio End -->

@include('partials.front.contact-form')

@endsection
