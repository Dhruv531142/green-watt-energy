@extends('layouts.front')

@section('style')
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ItemList",
        "url": "https://greenwattenergy.co.in/projects",
        "mainEntity": {
          "@type": "Organization",
          "name": "Green Watt Energy",
          "url": "https://greenwattenergy.co.in/",
          "logo": "{{ asset('assets/images/green-watt-energy.png') }}"
        },
        "itemListElement": [
          @foreach ($data['projects'] as $k=>$projectItem)
          {
            "@type": "ListItem",
            "position": {{$k+1}},
            "item": {
              "@type": "Project",
              "name": "{{$projectItem->title}}",
              "image": "{{$projectItem->main_image->url ?? ''}}",
              "description": "{{$projectItem->sort_description}}",
              "brand": {
                "@type": "Brand",
                "name": "Green Watt Energy"
              }
            }
          }{{$k+1==count($data['projects']) ? '' : ','}}
          @endforeach
        ]
    }
</script>
@endsection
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
            <div class="row" id="srex-ho-filter">
                @foreach ($data['projects'] as $k => $project)
                    @php
                        $actualKey = ($data['projects']->currentPage() - 1) * $data['projects']->perPage() + $k + 1;
                    @endphp
                    <div class="col-md-6 col-lg-4 col-xl-4 col-12 filter-item solar-pro">
                        <a href="{{url('projects/'.$project->slug)}}">
                            <div class="srex-portfolio__item wow ud-fade-in-up" data-wow-delay="200ms">
                                <img src="{{ $project->main_image->url ?? '' }}" alt="project-img">
                                <div class="srex-portfolio__item__title">
                                    <h2>{{ sprintf('%02d', $actualKey) }}</h2>
                                    <h3>{{ $project->title }}</h3>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
                {{ $data['projects']->links() }}
            </div>
        </div>
    </section>
    <!--  Latest PortFolio End -->

    @include('partials.front.contact-form')
@endsection
