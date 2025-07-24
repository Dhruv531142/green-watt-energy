@extends('layouts.front')

@section('style')
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "AboutPage",
        "url": "https://greenwattenergy.co.in/about",
        "mainEntity": {
          "@type": "Organization",
          "name": "Green Watt Energy",
          "url": "https://greenwattenergy.co.in/",
          "logo": "{{ asset('assets/images/green-watt-energy.png') }}",
          "description": "Explore the range of eco-friendly power solutions offered by GreenWatt Energy, including Solar PV Systems, CST technology, Diesel/Gas-Based systems, and Captive/Co-Generation Power Plants.",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "213, Blue Stone Complex, NR. Shyamdham Mandir, Sarthana Jakatnaka",
            "addressLocality": "Surat",
            "addressRegion": "GJ",
            "postalCode": "395006",
            "addressCountry": "IN"
          },
          "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "{{config('settings.rel_number')}}",
            "contactType": "Customer Service"
          }
          {{-- "sameAs": [
            "https://wa.me/+917359352645",
            "https://www.facebook.com/JPSONSENGINEERING",
            "https://in.linkedin.com/company/jp-sons-engineering"
          ] --}}
        }
    }
</script>
@endsection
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
                            <img src="{{ asset('assets/images/frame.png') }}" alt="About_Us_Frame"
                                class="srex-about-us-two__img wow ud-fade-in-down" data-wow-delay="200ms">
                        </div>
                    </div>
                    <div class="srex-about-us-two__left-content wow ud-fade-in-up" data-wow-delay="200ms">
                        <div class="srex-about-us-two__left-content__img">
                            <img src="{{ asset('assets/images/home-two/about-us/about-us-left.png') }}" alt="About_Us_Left">
                        </div>
                        <div class="srex-about-us-two__left-content__right wow ud-fade-in-up" data-wow-delay="200ms">
                            <p>GreenWatt Energy offers a wide range of eco-friendly power solutions to meet various energy
                                needs, ensuring both sustainability and efficiency. Our Solar Photovoltaic (PV) Systems use
                                sunlight to produce clean electricity, while our Concentrated Solar Thermal (CST) technology
                                provides high-temperature heat for large-scale uses, making it ideal for industrial
                                applications. We also explore new technologies to ensure we offer the latest and most
                                effective solutions to our customers. For dependable power, our Diesel/Gas-Based systems are
                                reliable and adaptable, and our Captive/Co-Generation Power Plants efficiently combine heat
                                and electricity production, maximizing energy utilization. At GreenWatt Energy, we’re
                                committed to delivering advanced, cutting-edge solutions that help create a greener, more
                                sustainable future.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <img src="{{ asset('assets/images/home-two/about-us/about-us-right.png') }}" alt="About_Us_Right"
                        class="srex-about-us-two__right-content__img wow ud-fade-in-up" data-wow-delay="200ms">
                    <div class="srex-about-us-two__box d-flex gap-3 wow ud-fade-in-up" data-wow-delay="200ms">
                        <img src="{{ asset('assets/images/about-us/medal.png') }}" alt="Medal">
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
                                <img src="{{ asset('assets/images/badge-icon.svg') }}" alt="Badge Icon">
                                Our Features
                            </h5>
                            <h2 class="srex-section__head__title wow ud-fade-in-up" data-wow-delay="250ms">
                                Innovative and Reliable Green Energy Solutions
                            </h2>
                            <p class="mb-5  wow ud-fade-in-up" data-wow-delay="200ms">
                                At GreenWatt Energy, our diverse range of eco-friendly power solutions is designed to meet
                                various energy needs. Our Solar Photovoltaic (PV) Systems convert sunlight into clean
                                electricity, while our Concentrated Solar Thermal (CST) technology provides high-temperature
                                heat for industrial-scale applications. We stay at the forefront of innovation, continuously
                                exploring new technologies to offer the most advanced and efficient energy solutions. Our
                                Diesel/Gas-Based systems provide reliable and adaptable power, and our Captive/Co-Generation
                                Power Plants optimize energy use by efficiently producing both heat and electricity. With a
                                commitment to sustainability, GreenWatt Energy delivers cutting-edge solutions that
                                contribute to a greener future.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-12">
                    <div class="srex-info-box srex-info-box--feature-box">
                        <div class="row">
                            <div class="col-md-4 col-12">
                                <div class="srex-info-box__item wow ud-fade-in-up text-center" data-wow-duration="1s">
                                    <div class="d-flex justify-content-center align-items-center mb-3">
                                        <div class="srex-info-box__item__img">
                                            <img src="{{ asset('assets/images/about-us/our-mission.svg') }}"
                                                class="srex-info-box__item__logo" alt="Our Mission"
                                                style="max-width: 60px;">
                                        </div>
                                    </div>
                                    <h3 class="srex-info-box__item__text mb-3">Our Mission</h3>
                                    <ul class="text-start d-inline-block text-muted" style="max-width: 320px;">
                                        <li>Keeping the customer at the center of all we do.</li>
                                        <li>Operating assets and executing projects at benchmark level through technology &
                                            innovation.</li>
                                        <li>Sustainable growth with a focus on profitability and market leadership.</li>
                                        <li>Creating an empowered workforce driven by passion and purpose.</li>
                                        <li>‘Leadership with Care’ for all stakeholders.</li>
                                    </ul>
                                </div>

                            </div>
                            <div class="col-md-4 col-12">
                                <div class="srex-info-box__item wow ud-fade-in-up" data-wow-duration="1.3s">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="srex-info-box__item__img">
                                            <img src="{{ asset('assets/images/about-us/our-vision.svg') }}"
                                                class="srex-info-box__item__logo" alt="BrightSun Support">
                                        </div>
                                    </div>
                                    <h3 class="srex-info-box__item__text">
                                        Our Vision
                                    </h3>
                                    <p class="mb-3">
                                        “Empower a billion lives through sustainable, affordable, and innovative energy
                                        solutions.”


                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="srex-info-box__item wow ud-fade-in-up" data-wow-duration="1.6s">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="srex-info-box__item__img">
                                            <img src="{{ asset('assets/images/about-us/Aim.svg') }}"
                                                class="srex-info-box__item__logo" alt="SolarPro Solutions">
                                        </div>
                                    </div>
                                    <h3 class="srex-info-box__item__text">
                                        Our Values
                                    </h3>
                                    <p class="mb-3">
                                        Safety, Care, Agility, Learning, Ethics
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

    @include('partials.front.contact-form')
@endsection
