<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Page Title -->
    <title>{{ $data['meta_title'] }}</title>
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1"/>
    <meta property="og:title" content="{{ $data['meta_title'] }}">
    <meta property="og:description" content="{{ $data['meta_description'] }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{url('assets/images/logo.png')}}">
    <meta property="og:image:secure_url" content="{{url('assets/images/logo.png')}}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="Green Watt Energy">
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{$data['meta_title'] }}" />
    <meta name="twitter:description" content="{{$data['meta_description'] }}" />
    <meta name="twitter:url" content="{{url()->current()}}" />
    <meta name="twitter:image" content="{{ asset('front/images/logo.png') }}" />
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="description" content="{{ $data['meta_description'] }}">
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{asset('assets/images/favicon/favicon.ico')}}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('assets/vendors/bootstrap/css/bootstrap.min.css')}}">
    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="{{asset('assets/vendors/font-awesome/css/all.min.css')}}">
    <!-- Slick Slider CSS -->
    <link rel="stylesheet" href="{{asset('assets/vendors/slick-slider/slick.css')}}">
    <!-- Slick Slider Theme -->
    <link rel="stylesheet" href="{{asset('assets/vendors/slick-slider/slick-theme.css')}}">

    <!-- MetisMenu CSS -->
    <link rel="stylesheet" href="{{asset('assets/vendors/metismenu/metismenu.css')}}">

    <!-- Magnific Popup -->
    <link rel="stylesheet" href="{{asset('assets/vendors/magnific-popup/magnific-popup.css')}}">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <style>
        .error{
            color: red
        }
        .invalid-feedback{
            display: block !important;
        }
    </style>
    @yield('style')
</head>
<body class="body-wrapper home-one" data-scroll-animation="true">
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-DQ4K17XX48"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-DQ4K17XX48');
</script>
@include('partials.front.header')
@if($errors->any())
@foreach ($errors->all() as $error)
<div class="alert alert-danger"> {{$error}} </div>
@endforeach
@endif
@if (session('success'))
<div class="alert alert-success" role="alert">
    {{ session('success') }}
</div>
@endif
@if (session('error'))
<div class="alert alert-danger" role="alert">
    {{ session('error') }}
</div>
@endif
@yield('content')

@include('partials.front.footer')


<!-- Footer Start-->

</body>
</html>
