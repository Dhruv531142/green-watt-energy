@extends('layouts.front')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title">
                    <h1>Terms and Condition</h1>
                </div><!-- //.HERO-TEXT -->
            </div><!--- END COL -->
        </div><!--- END CONTAINER -->
    </section>
    <!-- END SECTION TOP -->

    <!-- About Us Section Start -->
    <section class="srex-about-us-two sbut srex-section">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-12 col-lg-12">
                    <div class="srex-section__head wow ud-fade-in-up" data-wow-delay="200ms">
                        <div class="d-flex align-content-center gap-5">
                            <h2 class="srex-section__head__title">
                                Terms and Conditions for GreenWatt Energy
                            </h2>
                        </div>
                    </div>
                    <div class="srex-about-us-two__left-content wow ud-fade-in-up" style="display: block !important;text-align:justify" data-wow-delay="200ms">
                        <div class="srex-about-us-two__left-content__right wow ud-fade-in-up" data-wow-delay="200ms">
                            <p>Welcome to GreenWatt Energy. These Terms and Conditions govern your use of our website and the services provided by GreenWatt Energy, including but not limited to our Solar Photovoltaic (PV) Systems, Concentrated Solar Thermal (CST) technology, Diesel/Gas-Based systems, and Captive/Co-Generation Power Plants.</p>
                        </div>
                    </div>
                    <div class="srex-about-us-two__left-content wow ud-fade-in-up" style="display: block !important;text-align:justify" data-wow-delay="200ms">
                        <div class="srex-about-us-two__left-content__right wow ud-fade-in-up" data-wow-delay="200ms">
                            <h3><b>By using our website or services, you agree to the following terms:</b></h3>
                            <ul>
                                <li class="mt-3">
                                    <h3>1. Service Description</h3>
                                    <p>GreenWatt Energy offers eco-friendly power solutions tailored to meet various energy needs. Our Solar PV systems generate electricity using sunlight, while CST technology delivers high-temperature heat for industrial applications. We also provide reliable Diesel/Gas-based power systems and Captive/Co-Generation plants that combine heat and electricity for efficiency. We continuously explore new technologies to provide advanced and effective energy solutions.</p>
                                </li>
                                <li class="mt-3">
                                    <h3>2. Use of Information</h3>
                                    <p>The content on our website, including descriptions of our products and services, is provided for informational purposes. GreenWatt Energy reserves the right to update or modify any information or offerings at any time without prior notice. Users are encouraged to verify any details before making decisions based on the content.</p>
                                </li>
                                <li class="mt-3">
                                    <h3>3. Intellectual Property</h3>
                                    <p>All intellectual property, including trademarks, logos, text, images, and other content displayed on our website, is the exclusive property of GreenWatt Energy. Unauthorized use, reproduction, or distribution of any content is prohibited.</p>
                                </li>
                                <li class="mt-3">
                                    <h3>4. Product Availability</h3>
                                    <p>Availability of our energy solutions may vary depending on location and other factors. GreenWatt Energy makes every effort to provide accurate information about availability but does not guarantee the immediate availability of all services.</p>
                                </li>
                                <li class="mt-3">
                                    <h3>5. Limitation of Liability</h3>
                                    <p>GreenWatt Energy is committed to providing reliable and sustainable power solutions. However, we do not warrant that our systems will be error-free or uninterrupted. GreenWatt Energy is not liable for any direct, indirect, incidental, or consequential damages arising from the use of our services.</p>
                                </li>
                                <li class="mt-3">
                                    <h3>6. Changes to Services</h3>
                                    <p>GreenWatt Energy reserves the right to modify, suspend, or discontinue any of its services at any time without prior notice. We also reserve the right to update these terms periodically, and users are encouraged to review this page regularly.</p>
                                </li>
                                <li class="mt-3">
                                    <h3>7. Contact Information</h3>
                                    <p>If you have any questions about these Terms and Conditions or the services we provide, please contact us at <a href="tel:{{config('settings.rel_number')}}" style="color: #24231D !important">{{config('settings.rel_number_display')}}</a>.</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="srex-about-us-two__left-content wow ud-fade-in-up" style="display: block !important;text-align:justify" data-wow-delay="200ms">
                        <div class="srex-about-us-two__left-content__right wow ud-fade-in-up" data-wow-delay="200ms">
                            <p>By using GreenWatt Energy’s website and services, you acknowledge that you have read, understood, and agree to be bound by these Terms and Conditions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About Us Section End -->

@endsection

