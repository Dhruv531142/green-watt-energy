@extends('layouts.front')

@section('style')
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ContactPage",
        "url": "https://greenwattenergy.co.in/contact",
        "mainEntity": {
            "@type": "Organization",
            "name": "Green Watt Energy",
            "url": "https://greenwattenergy.co.in/",
            "logo": "{{ asset('assets/images/green-watt-energy.png') }}",
            "contactPoint": {
                "@type": "ContactPoint",
                "telephone": "{{config('settings.rel_number')}}",
                "contactType": "Customer Service",
                "email": "{{config('settings.email')}}",
                "areaServed": "IN",
                "availableLanguage": ["gu", "hi", "en"]
            },
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "213, Blue Stone Complex, NR. Shyamdham Mandir, Sarthana Jakatnaka",
                "addressLocality": "Surat",
                "addressRegion": "GJ",
                "postalCode": "395006",
                "addressCountry": "IN"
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
                    <h1>Contact</h1>
                </div><!-- //.HERO-TEXT -->
            </div><!--- END COL -->
        </div><!--- END CONTAINER -->
    </section>
    <!-- END SECTION TOP -->

    <!-- Contact Section Start -->
    <section class="srex-contact--three srex-contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <div class="srex_contact_address">
                        <div class="srex_contact_content">
                            <h4>- Information</h4>
                            <h1>Get In touch</h1>
                            <p>Connect with us to explore how our innovative energy solutions can power a greener future for
                                you.</p>
                        </div>
                        <div class="srex-single-address">
                            <div class="address_icon"><i class="fa-solid fa-location-dot"></i></div>
                            <h4>Address</h4>
                            <p>{{ config('settings.address') }}</p>
                        </div>
                        <div class="srex-single-address">
                            <div class="address_icon"><i class="fa-solid fa-envelope"></i></div>
                            <h4>Email Address</h4>
                            <p>{{ config('settings.email') }}</p>
                        </div>
                        <div class="srex-single-address">
                            <div class="address_icon"><i class="fa-solid fa-phone"></i></div>
                            <h4>Phone</h4>
                            <p>{{ config('settings.rel_number_display') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="srex-contact__left srex_contact_address wow ud-fade-in-up" data-wow-delay="300ms">
                        <div class="srex_contact_content">
                            <h4>- Message Us</h4>
                            <h1>Send Us Message</h1>
                        </div>
                        <form action="{{ url('inquiry') }}" id="inquiry-form" method="POST">
                            @csrf
                            <div class="row justify-content-center">
                                <div class="col-md-12 col-12">
                                    <input name="name" placeholder="Your Name" type="text"
                                        oninput=checkValidInput(this)>
                                </div>
                                <div class="col-md-12 col-12">
                                    <input name="email" placeholder="Email Address" type="email"
                                        oninput=checkValidInput(this)>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-md-12 col-12">
                                    <input placeholder="Your Phone" type="text" name="mobile" required
                                        onkeypress="return isNumber(event)">
                                </div>
                            </div>
                            <div>
                                <textarea placeholder="Your Message" id="message" rows="5" name="description" oninput=checkValidInput(this)></textarea>
                            </div>
                            <div>
                                <div id="captcha1" class="g-recaptcha" data-sitekey="{{ config('settings.captcha_site_key') }}">
                                </div>
                                <input type="hidden" name="hiddenRecaptcha" id="hiddenRecaptcha">
                                @if ($errors->has('g-recaptcha-response'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('g-recaptcha-response') }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <button type="submit" class="srex-btn srex-btn--secondary">Send A Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Section End -->

    <div class="map_area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3718.848108271317!2d72.90765617471997!3d21.237870930564604!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be045acce739fc7%3A0xa80fd82f1577a8a3!2sTata%20Power%20Solaroof%20-%20Green%20Watt%20Energy!5e0!3m2!1sen!2sin!4v1724830430471!5m2!1sen!2sin"
                            style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
