@extends('layouts.front')

@section('style')
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Blog",
        "url": "https://greenwattenergy.co.in/blogs",
        "mainEntity": {
        "@type": "Organization",
        "name": "Green Watt Energy",
        "url": "https://greenwattenergy.co.in/",
        "logo": "{{ asset('assets/images/green-watt-energy.png') }}"
        },
        "blogPost": [
            @foreach ($data['blogs'] as $k=>$blogDetails)
            {
                "@type": "BlogPosting",
                "headline": "{{ $blogDetails->title }}",
                "description": "{{ $blogDetails->short_description }}",
                @php
                    $created_at = Carbon\Carbon::parse($blogDetails->created_at)->format('Y-m-d');
                @endphp
                "datePublished": "{{$created_at}}",
                "url": "https://greenwattenergy.co.in/blog/{{ $blogDetails->slug }}",
                "image": "{{ $blogDetails->main_image->url ?? '' }}",
                "publisher": {
                    "@type": "Organization",
                    "name": "Green Watt Energy",
                    "logo": {
                        "@type": "ImageObject",
                        "url": "{{ asset('assets/images/green-watt-energy.png') }}"
                    }
                }
            }{{$k+1==count($data['blogs']) ? '' : ','}}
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
                    <h1>Blogs</h1>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->

    <!-- START BLOG -->
    <section class="blog-page section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-sm-12 col-xs-12">
                    @foreach ($data['blogs'] as $blog)
                        <div class="post-slide-blog">
                            @if (isset($blog->main_image) && !empty($blog->main_image))
                                <div class="blog-img">
                                    <img src="{{ $blog->main_image->url ?? '' }}" class="img-fluid" alt="image" />
                                    <a href="#">{{ \Carbon\Carbon::parse($blog->created_at)->format('d F Y') }}</a>
                                </div>
                            @endif
                            <h2><a href="{{ url('blog/' . $blog->slug) }}">{{ $blog->title }}</a></h2>
                            <p>{{ $blog->sort_description }}</p>
                            <a href="{{ url('blog/' . $blog->slug) }}" class="srex-btn srex-btn--outline">
                                Read More<i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    @endforeach
                    <!--- START PAGINATION -->
                    {{ $data['blogs']->links() }}
                    <!--- END PAGINATION -->
                </div><!-- END COL-->
                <div class="col-lg-4 col-sm-12 col-xs-12">
                    <div class="latest_blog wow fadeInRight">
                        <h4 class="blog_sidebar_title">. Latest Blog</h4>
                        @foreach ($data['latest_blogs'] as $latest_blog)
                            <div class="single_latest_blog">
                                <div class="row">
                                    @if (isset($latest_blog->main_image) && !empty($latest_blog->main_image))
                                    <div class="col-md-4">
                                        <img src="{{ $latest_blog->main_image->url ?? '' }}" alt="" />
                                    </div>
                                    @endif
                                    <div class="{{ isset($latest_blog->main_image) && !empty($latest_blog->main_image) ? 'col-md-8' : 'col-md-12' }}">
                                        <span><i class="fa-regular fa-calendar-days"></i> {{ \Carbon\Carbon::parse($latest_blog->created_at)->format('M d, Y') }}</span>
                                        <a href="#">{{ $latest_blog->title }}</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div><!--- END COL -->
            </div><!-- END ROW-->
        </div><!-- END CONTAINER-->
    </section>
    <!-- END BLOG -->

    @include('partials.front.contact-form')
@endsection
