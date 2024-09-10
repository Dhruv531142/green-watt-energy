@extends('layouts.front')

@section('style')
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Project",
        "name": "{{ $project->title }}",
        "description": "{{ $project->sort_description }}",
        "image": [
          @if (isset($project->main_image) && !empty($project->main_image))
            "{{$project->main_image->url}}"{{isset($project->gallary) && count($project->gallary)>0 ? ',' : ''}}
          @endif
          @if (isset($project->gallary) && !empty($project->gallary))
            @foreach ($project->gallary as $k=>$gallery_image_item)
                "{{ $gallery_image_item->url }}"{{$k+1==count($project->gallary) ? '' : ','}}
            @endforeach
          @endif
        ],
        "url": "https://greenwattenergy.co.in/projects/{{ $project->slug }}"
    }
</script>
@endsection
@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title">
                    <h1>{{ $project->title }}</h1>
                    <ul>
                        <li><a href="{{ url('projects') }}">Projects</a></li>
                        <li> > {{ $project->title }}</li>
                    </ul>
                </div><!-- //.HERO-TEXT -->
            </div><!--- END COL -->
        </div><!--- END CONTAINER -->
    </section>
    <!-- END SECTION TOP -->

    <!--  Latest PortFolio Start -->
    <section class="srex-single-project srex-section">
        @if ((isset($project->main_image) && !empty($project->main_image)) || (isset($project->description) && !empty($project->description)))
            <div class="container">
                <div class="row">
                    @if (isset($project->main_image) && !empty($project->main_image))
                        <div class="col-lg-12">
                            <div class="srex-single-pro-img">
                                <img src="{{ $project->main_image->url ?? '' }}" alt="" />
                            </div>
                        </div>
                    @endif
                    @if (isset($project->description) && !empty($project->description))
                        <div class="col-lg-12 col-sm-12 col-xs-12">
                            <div class="single_pro_details">
                                {!! $project->description !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif
        @if (isset($project->gallary) && !empty($project->gallary))
            <div class="container">
                <div class="row">
                    @foreach ($project->gallary as $gallery_image)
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
