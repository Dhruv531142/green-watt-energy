@extends('layouts.front')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title">
                    <h1>{{$blog->title}}</h1>
                    <ul>
                        <li><a href="{{url('blog')}}">Blog</a></li>
                        <li> > {{$blog->title}}</li>
                    </ul>
                </div><!-- //.HERO-TEXT -->
            </div><!--- END COL -->
        </div><!--- END CONTAINER -->
    </section>
    <!-- END SECTION TOP -->

    <!-- START BLOG -->
    <section class="blog-page section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-sm-12 col-xs-12">
                    <div class="post-slide-blog post-single">
                        @if (isset($blog->main_image) && !empty($blog->main_image))
                        <div class="blog-img">
                            <img src="{{ $blog->main_image->url ?? '' }}" class="img-fluid" alt="image" />
                            <a href="#">{{ \Carbon\Carbon::parse($blog->created_at)->format('d F') }}</a>
                        </div>
                        @endif
                        <span><i class="fa-regular fa-calendar-days"></i> {{ \Carbon\Carbon::parse($blog->created_at)->format('F d, Y') }}</span>
                        <h2>Harnessing the power of the sun: A guide to solar Energy</h2>
                        <p>It is a long established fact that a reader will be distracted by the readable content of a page
                            when looking at its layout. The point of using is that it has a more-or-less normal distribution
                            of letters, as opposed to using here making it look like readable English. Many desktop
                            publishing packages.</p>
                        <p>It is a long established fact that a reader will be distracted by the readable content of a page
                            when looking at its layout. The point of using is that it has a more-or-less normal distribution
                            of letters, as opposed to using here making it look like readable English. Many desktop
                            publishing packages.</p>
                        <div class="single_quote">
                            <i class="fa-solid fa-quote-right"></i>
                            <p>It is a long established fact that a reader will be distracted by the readable content of a
                                page when looking at its layout.</p>
                            <span>- Mark Wood</span>
                        </div>
                        <p>It is a long established fact that a reader will be distracted by the readable content of a page
                            when looking at its layout. The point of using is that it has a more-or-less normal distribution
                            of letters, as opposed to using here making it look like readable English. Many desktop
                            publishing packages.</p>
                        <div class="sb_img">
                            <img src="assets/images/blog/3.png" class="img-fluid" alt="" />
                            <h4>Country the popular</h4>
                            <p>It is a long established fact that a reader will be distracted by the readable content of a
                                page when looking at its layout. The point of using is that it has a more-or-less normal
                                distribution of letters, as opposed to using here making it look like readable English. Many
                                desktop publishing packages.</p>
                        </div>

                    </div>
                    <div class="container">

                    </div>
                </div><!-- END COL-->
                <div class="col-lg-4 col-sm-12 col-xs-12">
                    <div class="latest_blog wow fadeInRight">
                        <h4 class="blog_sidebar_title">. Latest Blog</h4>
                        @foreach ($latest_blogs as $latest_blog)
                            <div class="single_latest_blog">
                                <div class="row">
                                    @if (isset($latest_blog->main_image) && !empty($latest_blog->main_image))
                                        <div class="col-md-4">
                                            <img src="{{ $latest_blog->main_image->url ?? '' }}" alt="" />
                                        </div>
                                    @endif
                                    <div
                                        class="{{ isset($latest_blog->main_image) && !empty($latest_blog->main_image) ? 'col-md-8' : 'col-md-12' }}">
                                        <span><i class="fa-regular fa-calendar-days"></i>
                                            {{ \Carbon\Carbon::parse($latest_blog->created_at)->format('M d, Y') }}</span>
                                        <a href="#">{{ $latest_blog->title }}</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div><!--- END COL -->
            </div><!-- END ROW-->
        </div><!-- END CONTAINER-->

        @include('partials.front.contact-form')
    </section>
    <!-- END BLOG -->
@endsection
