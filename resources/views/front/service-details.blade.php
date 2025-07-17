@extends('layouts.front')

@section('style')
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Service",
        "name": "{{ $service->title }}",
        "description": "{{ $service->sort_description }}",
        "provider": {
          "@type": "Organization",
          "name": "Green Watt Energy",
          "url": "https://greenwattenergy.co.in/"
        },
        "areaServed": {
          "@type": "Place",
          "name": "Location or regions where the service is available"
        },
        "serviceType": "Type of service offered (e.g., Consulting, Web Development)",
        "image": "{{$service->main_image->url ?? ''}}",
        "url": "https://greenwattenergy.co.in/services/{{ $service->slug }}"
      }

</script>
@endsection
@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title">
                    <h1>{{ $service->title }}</h1>
                    <ul>
                        <li><a href="{{ url('services') }}">Services</a></li>
                        <li> > {{ $service->title }}</li>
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
                        @foreach ($other_services as $other_service)
                            <a href="{{ url('services/' . $other_service->slug) }}">{{ $other_service->title }}<i
                                    class="fa-solid fa-arrow-right"></i></a>
                        @endforeach
                    </div>
                    <div class="single_brochure">
                        <h4>Brochure</h4>

                        <a href="{{ asset('assets/images/Brocher_ V_ 17.pdf') }}" download class="text-decoration-none text-dark">
                            <div class="single_bro_doc">
                                <div class="sbd_icon"><i class="fa-regular fa-folder"></i></div>
                                <h5>Green Energy Solutions</h5>
                                <p>Explore Our Solar Service Brochure</p>
                                <div class="sbd_icon_two"><i class="fa-solid fa-cloud-arrow-down"></i></div>
                            </div>
                        </a>
{{-- 
                        <a href="Brocher_ V_ 17" download class="text-decoration-none text-dark">
                            <div class="single_bro_doc">
                                <div class="sbd_icon"><i class="fa-regular fa-folder"></i></div>
                                <h5>Document New Business</h5>
                                <p>Business Consultation</p>
                                <div class="sbd_icon_two"><i class="fa-solid fa-cloud-arrow-down"></i></div>
                            </div>
                        </a> --}}
                    </div>

                </div>
                <div class="col-lg-8 col-sm-12 col-xs-12">
                    <div class="single_pro_details single_ser_details">
                        @if (isset($service->main_image) && !empty($service->main_image))
                            <div class="srex-single-pro-img">
                                <img src="{{ $service->main_image->url ?? '' }}" alt="" />
                            </div>
                        @endif
                        {!! $service->description !!}
                    </div>
                </div>
            </div>
        </div>
        @if (isset($service->gallary) && !empty($service->gallary))
            <div class="container">
                <div class="row">
                    @foreach ($service->gallary as $gallery_image)
                        <div class="col-md-3">
                            <img src="{{ $gallery_image->url }}">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
    <!--  Latest PortFolio End -->
    @include('partials.front.contact-form')
@endsection
