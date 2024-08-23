@extends('layouts.front')
@section('content')

    <!-- Hero Start -->
    <section class="srex-hero-one">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12">
                    <div class="srex-hero-one__box">
                        <h1 class="srex-hero-one__box__text">
                        <span
                            class="srex-hero-one__box__text__top d-flex align-items-center gap-3 justify-content-between">
                            Power For
                            <span class="srex-hero-one__box__text__top__line"></span>
                        </span>
                            A Sustainable Future <br>
                            with <span>Solar Energy</span>
                        </h1>
                        <p class="srex-hero-one__box__desc">
                            We are committed to powering a sustainable future by harnessing the limitless energy of the
                            sun. Our solar energy solutions are designed to provide clean, renewable power, reducing our
                            carbon footprint and contributing to a greener planet. By choosing solar energy, you not
                            only save on energy costs but also take a vital step towards a more sustainable and
                            environmentally friendly future. Join us in embracing solar power to ensure a cleaner,
                            brighter tomorrow for generations to come.
                        </p>

                        <a href="{{url('about')}}" class="srex-btn srex-btn--outline">
                            Discover More <i class="fa-solid fa-plus"></i>
                        </a>
                    </div>
                    <div class="d-flex gap-2 align-items-center justify-content-between"
                    >
                        <div class="srex-hero-one__left__enery__efficient">
                            <h2>70%</h2>
                            <p>Energy Efficient</p>
                        </div>
                        <div class="srex-hero-one__left__img">
                            <img
                                src="{{asset('assets/images/home-one/hero-img-1.png')}}"
                                alt="Solar Panel"
                            >
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="srex-hero-one__right">
                        <img
                            src="{{asset('assets/images/home-one/hero-img-2.png')}}"
                            alt="Women with Solar Panel"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero End -->

    @if(isset($data['services']) && !empty($data['services']))
    <!-- Service Start -->
    <section class="srex-service srex-section">
        <div class="container">
            <div class="srex-section__head text-center">
                <h5 class="srex-section__head__badge">
                    <img
                        src="{{asset('assets/images/badge-icon.svg')}}"
                        alt="Badge Icon"
                    >
                    Our Services
                </h5>
                <h2 class="srex-section__head__title">
                    Unlock the potential of the sun with solar energy!
                </h2>
            </div>
            <div class="srex-info-box">
                <div class="row">
                    @php $j = 1; @endphp
                    @foreach($data['services'] as $keyService => $valueService)
                        @if($j == 7) @php $j = 1; @endphp @endif
                        <div class="col-md-6 col-lg-4 col-12">
                            <div class="srex-info-box__item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="srex-info-box__item__img">
                                        <img
                                            src="{{asset('assets/images/home-one/service/service-' . $j . '.svg')}}"
                                            class="srex-info-box__item__logo"
                                            alt="PowerSun Assistance"
                                        >
                                    </div>
                                    <h2 class="srex-info-box__item__number">
                                        {{$keyService + 1}}
                                    </h2>
                                </div>
                                <h3 class="srex-info-box__item__text">
                                    {{$valueService->title}}
                                </h3>
                                <div class="srex-info-box__more">
                                    <a href="{{url('services/' . $valueService->slug)}}"
                                    >Read More
                                        <i class="fa-solid fa-arrow-right"></i
                                        ></a>
                                </div>
                            </div>
                        </div>
                        @php $j++; @endphp
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!-- Service End -->
    @endif


    <!-- About US Start-->
    <section class="srex-about-us-one srex-section">
        <div class="srex-about-us-one__container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12">
                    <div class="srex-about-us-one__left text-left">
                        <div class="srex-section__head">
                            <h5 class="srex-section__head__badge">
                                <img
                                    src="{{asset('assets/images/badge-icon.svg')}}"
                                    alt="Badge Icon"
                                >
                                About US
                            </h5>
                            <h2 class="srex-section__head__title">
                                Embrace the power the sun with solar energy!
                            </h2>
                            <p class="srex-section__head__desc">
                                Green Watt Energy is dedicated to delivering innovative solar solutions that power homes and businesses with clean, renewable energy. Our mission is to promote sustainability and reduce carbon footprints, ensuring a brighter and greener future for all.
                            </p>

                            <div class="srex-icon-list">
                                <ul>
                                    <li>
                                        <i class="fa-solid fa-check"></i>
                                        <p>
                                            Redefining Energy with Solar
                                            Technology
                                        </p>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-check"></i>
                                        <p>Unleash the Power of the Sun</p>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-check"></i>
                                        <p>
                                            Solar Solutions for a Brighter
                                            Tomorrow
                                        </p>
                                    </li>
                                </ul>
                            </div>

                            <a href="{{url('about')}}" class="srex-btn srex-btn--outline"
                            >
                                Read More <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12 px-0">
                    <div class="srex-about-us-one__right">
                        <img
                            src="{{asset('assets/images/about-us/about-us.png')}}"
                            alt="About Us"
                            class="srex-about-us-one__right__img"
                        >
                        <div>
                            <div class="srex-about-us-one__right__box d-flex gap-3">
                                <img
                                    src="{{asset('assets/images/about-us/medal.png')}}"
                                    alt="Medal"
                                >
                                <div class="srex-about-us-one__right__box__text">
                                    <h2>15+</h2>
                                    <p>Years of experience</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About US End-->


    <!-- About US Bottom Start-->
    <section class="srex-section-bottom srex-section">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-6 col-12">
                    <div class="srex-section-bottom__left">
                        <img
                            src="{{asset('assets/images/about-us/Shape.png')}}"
                            alt="Shape"
                        >
                        <img
                            class="srex-section-bottom__left__img"
                            src="{{asset('assets/images/about-us/about-us-bottom.png')}}"
                            alt="about-us-bottom-img"
                        >
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="srex-section-bottom__right">
                        <div class="mb-2">
                            <h3 class="srex-section-bottom__right__title">
                                Sun-Powered Solutions for a Sustainable
                                Future
                            </h3>
                            <p class="srex-section-bottom__right__desc">Discover our range of solar energy solutions tailored to meet your specific needs. Whether you are looking to power your home, business, or large-scale operations, Green-Watt-Energy offers efficient and reliable solar installations that maximize energy output while minimizing environmental impact.</p>
                        </div>

                        <div class="srex-icon-list srex-icon-list--multi-text">
                            <h4 class="mb-2">Why Choose Green-Watt-Energy?</h4>
                            <ul>
                                <li>
                                    <i class="fa-solid fa-chevron-right"></i>
                                    <div>
                                        <h3>Expertise in Solar Technology:</h3>
                                        <p>
                                            Our team of professionals is dedicated to providing the latest and most efficient solar technologies available. We ensure that every installation is optimized for maximum energy production and savings.
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <i class="fa-solid fa-chevron-right"></i>
                                    <div>
                                        <h3>Commitment to Sustainability:</h3>
                                        <p>
                                            We are passionate about making a positive impact on the environment. Our solar solutions are designed to reduce dependence on fossil fuels and promote sustainable energy practices.
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <i class="fa-solid fa-chevron-right"></i>
                                    <div>
                                        <h3>Reliable and Cost-Effective:</h3>
                                        <p>
                                            With Green-Watt-Energy, you get reliable solar solutions that are built to last. We offer competitive pricing and financing options to make solar energy accessible to everyone.
                                        </p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About US Bottom End-->


    <!-- Video Section Start -->
    <div class="srex-video srex-section mt-1">
        <div class="container-fluid">
            <div class="srex-video__box">
                <a
                    href="https://www.youtube.com/watch?v=bYsgGkKksvs"
                    class="srex-video__play__btn popup-video"
                >
                    <i class="fa-solid fa-play"></i>
                </a>
                <img src="{{asset('assets/images/video-section.png')}}" alt="Video">
            </div>
        </div>
    </div>
    <!-- Video Section End -->

    <!-- Contact Section Start -->
    <section class="srex-contact srex-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <div class="srex-contact__left">
                        <form action="#">
                            <div class="row justify-content-center">
                                <div class="col-md-6 col-12">
                                    <input name="full-name" placeholder="Your Name" type="text" required>
                                </div>
                                <div class="col-md-6 col-12">
                                    <input name="email" placeholder="Email Address" type="text" required>
                                </div>
                            </div>
                            <div>
                                <input placeholder="Your Phone" type="text" name="phone" required>
                            </div>
                            <div>
                            <textarea placeholder="Your Message" id="message" rows="5" name="message"
                                      required></textarea>
                            </div>
                            <div>
                                <button type="button" class="srex-btn srex-btn--secondary">
                                    Submit Now
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="srex-contact__right mt-5">
                        <div class="srex-section__head">
                            <h5 class="srex-section__head__badge">
                                <img
                                    src="{{asset('assets/images/badge-icon.svg')}}"
                                    alt="Badge Icon"
                                >
                                Contact US
                            </h5>
                            <h2 class="srex-section__head__title">Empowering
                                Communities with Solar Energy</h2>
                            <p class="mt-2 mb-4">
                                Green Watt Energy is dedicated to empowering communities with clean, renewable solar energy solutions. Our mission is to create a brighter, sustainable future for everyone by harnessing the power of the sun.
                            </p>

                            <div class="srex-icon-list">
                                <ul>
                                    <li>
                                        <i class="fa-solid fa-phone"></i>
                                        <h4>
                                            <a href="tel:{{config('settings.rel_number')}}"
                                            >{{config('settings.rel_number_display')}}</a
                                            >
                                        </h4>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-envelope"></i>
                                        <h4>
                                            <a
                                                href="mailto:{{config('settings.email')}}"
                                            >{{config('settings.email')}}</a
                                            >
                                        </h4>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-location-dot"></i>
                                        <h4>
                                            213, Blue Stone Complex, NR. Shyamdham Mandir, Sarthana Jakatnaka, Surat - 395006
                                        </h4>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Section End -->

    <!-- Sponsor Section Start -->
    <div class="srex-sponsor srex-section">
        <div class="container">
            <div class="srex-sponsor__items">
                <a href="#" class="zirox-brand__items-item">
                    <img src="{{asset('assets/images/sponsor/sponsor-2.png')}}" alt="Envato">
                </a>
                <a href="#" class="zirox-brand__items-item">
                    <img src="{{asset('assets/images/sponsor/sponsor-3.png')}}" alt="Envato">
                </a>
                <a href="#" class="zirox-brand__items-item">
                    <img src="{{asset('assets/images/sponsor/sponsor-4.png')}}" alt="Envato">
                </a>
                <a href="#" class="zirox-brand__items-item">
                    <img src="{{asset('assets/images/sponsor/sponsor-2.png')}}" alt="Envato">
                </a>
                <a href="#" class="zirox-brand__items-item">
                    <img src="{{asset('assets/images/sponsor/sponsor-3.png')}}" alt="Envato">
                </a>
                <a href="#" class="zirox-brand__items-item">
                    <img src="{{asset('assets/images/sponsor/sponsor-4.png')}}" alt="Envato">
                </a>
            </div>
        </div>
    </div>
    <!-- Sponsor Section End -->

    <!-- Stats Section Start -->
    <div class="srex-stats srex-section">
        <div class="container">
            <div class="srex-stats__items">
                <div class="row">
                    <div class="col-md-6 col-lg-3 col-12">
                        <div class="srex-stats__item">
                            <div class="srex-stats__item__icon">
                                <img
                                    src="{{asset('assets/images/home-one/stats/awards.svg')}}"
                                    alt="Winning Awards"
                                >
                            </div>
                            <div class="srex-stats__item__text">
                                <h2><span class="counter">20</span>+</h2>
                                <h3>Winning Awards</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 col-12">
                        <div class="srex-stats__item">
                            <div class="srex-stats__item__icon">
                                <img
                                    src="{{asset('assets/images/home-one/stats/projects.svg')}}"
                                    alt="Completed Projects"
                                >
                            </div>
                            <div class="srex-stats__item__text">
                                <h2><span class="counter">10</span>K+</h2>
                                <h3>Completed Projects</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 col-12">
                        <div class="srex-stats__item">
                            <div class="srex-stats__item__icon">
                                <img
                                    src="{{asset('assets/images/home-one/stats/members.svg')}}"
                                    alt="Team members"
                                >
                            </div>
                            <div class="srex-stats__item__text">
                                <h2><span class="counter">300</span>+</h2>
                                <h3>Team Members</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 col-12">
                        <div class="srex-stats__item">
                            <div class="srex-stats__item__icon">
                                <img
                                    src="{{asset('assets/images/home-one/stats/clients.svg')}}"
                                    alt="Clients Review"
                                >
                            </div>
                            <div class="srex-stats__item__text">
                                <h2><span class="counter">900</span>+</h2>
                                <h3>Clients Review</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Stats Section End -->

    <!-- Testimonial Section Start-->
    <section class="srex-testimonial-one srex-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-12">
                    <div class="srex-testimonial-one__left text-left">
                        <div class="srex-section__head">
                            <h2 class="srex-section__head__title">
                                What our clients say?
                            </h2>
                        </div>

                        <div class="srex-testimonial-one__slider">
                            <div class="srex-testimonial-one__slider__item">
                                <img
                                    src="{{asset('assets/images/quote.svg')}}"
                                    alt="Quote"
                                    class="srex-testimonial-one__slider__item__quote"
                                >
                                <p class="srex-testimonial-one__slider__item__text">
                                    "Switching to solar with Green-Watt-Energy has been one of the best decisions we've made. Our energy bills have significantly decreased, and we love knowing that we're doing our part for the environment. The installation process was smooth, and the team was professional and knowledgeable.
                                </p>
                                <div class="srex-testimonial-one__slider__item__author">
                                    <h3>Rajesh Sharma</h3>
                                    <p>Homeowner</p>
                                </div>
                            </div>

                            <div class="srex-testimonial-one__slider__item">
                                <img
                                    src="{{asset('assets/images/quote.svg')}}"
                                    alt="Quote"
                                    class="srex-testimonial-one__slider__item__quote"
                                >
                                <p class="srex-testimonial-one__slider__item__text">
                                    "Green Watt Energy transformed how our business operates by providing reliable and cost-effective solar energy solutions. Their expertise and commitment to sustainability align perfectly with our company values. We are thrilled with the results and the positive impact it has on our bottom line.
                                </p>
                                <div class="srex-testimonial-one__slider__item__author">
                                    <h3>Priya Mehta</h3>
                                    <p>CEO of EcoTech Solutions</p>
                                </div>
                            </div>

                            <div class="srex-testimonial-one__slider__item">
                                <img
                                    src="{{asset('assets/images/quote.svg')}}"
                                    alt="Quote"
                                    class="srex-testimonial-one__slider__item__quote"
                                >
                                <p class="srex-testimonial-one__slider__item__text">
                                    "Green Watt Energy made our transition to solar power seamless. Their team handled everything from start to finish with great attention to detail. We are now saving on energy costs and educating our students about the importance of renewable energy. It's been a win-win for our school and the community.
                                </p>
                                <div class="srex-testimonial-one__slider__item__author">
                                    <h3>Anil Kumar</h3>
                                    <p>Facilities Manager, Sunnydale School District</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-12">
                    <div class="srex-testimonial-one__right">
                        <img
                            src="{{asset('assets/images/home-one/testimonial/testimonial-right.png')}}"
                            alt="Testimonial"
                            class="srex-testimonial-one__right__img"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial Section End-->

    @if(isset($data['blog']) && !empty($data['blog']))
    <!-- Blog Section Start-->
    <section class="srex-blog-one srex-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="srex-blog-one__title">
                        <div class="srex-section__head">
                            <h5 class="srex-section__head__badge">
                                <img
                                    src="{{asset('assets/images/badge-icon.svg')}}"
                                    alt="Badge Icon"
                                >
                                Blog & News
                            </h5>
                            <h2 class="srex-section__head__title">
                                Shine Brighter with Solar
                            </h2>
                        </div>
                        <a href="{{url('blog')}}" class="srex-btn srex-btn--primary">
                            More Blogs <i class="fa-solid fa-plus"></i>
                        </a>
                    </div>
                </div>
                @foreach($data['blog'] as $keyBlog => $valueBlog)
                <div class="col-12 col-lg-4 col-md-6">
                    <div class="srex-blog-one__post">
                        <a href="{{url('blog/' . $valueBlog->slug)}}" class="srex-blog-one__post__img">
                            @if(isset($valueBlog->main_image) && !empty($valueBlog->main_image))
                                @php $image = $valueBlog->main_image->url; @endphp
                            @else
                                @php $image = url('assets/images/home-one/blog/blog-1.png'); @endphp
                            @endif
                            <img
                                src="{{$image}}"
                                alt="{{$valueBlog->title}}"
                            >
                        </a>
                        <div class="d-flex gap-5 mt-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-calendar-alt"></i>
                                <h6>{{date("M d, Y", strtotime($valueBlog->created_at))}}October 19, 2022</h6>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-user-alt"></i>
                                <h6>Green Watt Energy Team</h6>
                            </div>
                        </div>
                        <h3><a href="{{url('blog/'.$valueBlog->slug)}}">{{$valueBlog->title}}</a></h3>
                        <a href="{{url('blog/'.$valueBlog->slug)}}" class="srex-btn srex-btn--outline">
                            Read More<i class="fa-solid fa-plus"></i>
                        </a>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </section>
    <!-- Blog Section End-->
    @endif

@endsection
