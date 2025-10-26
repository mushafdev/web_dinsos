<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="" />
    <meta name="msapplication-TileColor" content="#dd3d31">
    <meta name="theme-color" content="#dd3d31">
    <link rel="icon" type="image/png" href="{{asset('website/assets/images/logo/favicon.ico')}}">
    <!-- Preload in script-->
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('website/assets/images/logo/favicon.ico')}}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('website/assets/images/logo/favicon.ico')}}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('website/assets/images/logo/favicon.ico')}}">
    <link rel="mask-icon" href="{{asset('website/assets/images/logo/favicon.ico')}}" color="#dd3d31">
    

    <meta name="description" content="{{ $meta['description'] ?? identity()['deskripsi'] }}" data-dynamic="true">
    <meta name="og:description" content="{{ $meta['description'] ?? identity()['deskripsi'] }}" data-dynamic="true">
    <meta name="og:image" content="{{ $meta['image'] ?? identity()['image_url'] }}" data-dynamic="true">
    <meta name="og:image:alt" content="{{ $meta['image_alt'] ?? identity()['title'] }}" data-dynamic="true">
    <meta name="og:image:height" content="630" data-dynamic="true">
    <meta name="og:image:secure_url" content="{{ $meta['image'] ?? identity()['image_url'] }}" data-dynamic="true">
    
    <meta name="og:site_name" content="{{identity()['title']}}" data-dynamic="true">
    <meta name="og:type" content="website" data-dynamic="true">
    <meta name="og:url" content="{{ $meta['url'] ?? url()->current() }}" data-dynamic="true">
    <meta name="og:title" content="{{ $meta['title'] ?? identity()['title'] }}" data-dynamic="true">
    
    <meta name="twitter:site" content="{{identity()['title']}}" data-dynamic="true">
    <meta name="twitter:title" content="{{ $meta['title'] ?? identity()['title'] }}" data-dynamic="true">
    <meta name="twitter:card" content="summary_large_image" data-dynamic="true">
    <meta name="twitter:description" content="{{ $meta['description'] ?? identity()['deskripsi'] }}" data-dynamic="true">
    <meta name="twitter:image" content="{{ $meta['image'] ?? identity()['image_url'] }}" data-dynamic="true">

    <title>{{$title}} - {{identity()['title']}}</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Custom Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/> --}}
    

    <link href="{{asset('website/assets/css/styles.css')}}?v={{identity()['assets_version']}}" rel="stylesheet" />
    
</head>

<body>
    {{-- <div id="preloader">
        <img src="{{asset('website/assets/images/logo/logo.png')}}">
    </div> --}}
    @include('u.layouts.nav')
    <div id="main-content">
        @yield('content')
    </div>

    @include('u.layouts.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> 
    <script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
    <script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>

    <script type="text/javascript" src="{{asset('website/assets/pages/setup.js')}}?v={{identity()['assets_version']}}"></script>
    

</body>

</html>