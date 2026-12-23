<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    {{-- <meta name="description" content=""> --}}
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- <title>Ascencia Malta Business School</title> -->
    <title>{{ $meta_title ?? 'Ascencia Malta' }}</title>
    <meta name="description" content="{{ $meta_description ?? 'Ascencia Malta' }}">
    <meta name="keywords" content="{{ $meta_keywords ?? 'Ascencia Malta' }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Social Media Meta Tags -->
    <meta property="og:title" content="{{ $meta_title ?? 'Ascencia Malta' }}">
    <meta property="og:description" content="{{ $meta_description ?? 'Ascencia Malta' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('assets/img/logo/AscenciaInternational-logo.png') }}">
    <meta property="og:site_name" content="Ascencia Malta">

    <meta name="twitter:card" content="info@ascenciamalta.mt">
    <meta name="twitter:title" content="{{ $meta_title ?? 'Ascencia Malta' }}">
    <meta name="twitter:description" content="{{ $meta_description ?? 'Ascencia Malta' }}">
    <meta name="twitter:image" content="{{ asset('assets/img/logo/AscenciaInternational-logo.png') }}">
    <meta name="twitter:image:alt" content="Ascencia Malta">



    <!-- SEO Protection for Non-Production Site -->
    @if ( !app()->environment("production") )
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="index, follow">
    @endif

    <link rel="shortcut icon" href="{{ asset('assets/img/favicon-ascencia-international.png') }}" type="image/png"/>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/odometer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/recoleta-font.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @stack('page-css')

<script>
window.axeptioSettings = {
  clientId: "69dde299af8a032c102fd109"
};
(function(d,s){
  var t = d.getElementsByTagName(s)[0],e = d.createElement(s);
  e.async = true; e.src = "//static.axept.io/sdk.js";
  t.parentNode.insertBefore(e,t);
})(document,"script");
</script>
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-PJJK9NC4');</script>
<!-- End Google Tag Manager -->
<!-- Zoho SalesIQ -->
<style>
    :root {
        --zsiq-custom-bg-color: #263475 !important;
        --zsiq-custom-cbg: #263475 !important;
        --zsiq-cb-color: #263475 !important;
    }
</style>
<script>window.$zoho=window.$zoho || {};$zoho.salesiq=$zoho.salesiq||{ready:function(){}}</script><script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siqc8280ccf8314cd44c16ad4c0da0e03d1a608f315e62d40397a16c83d8e2cbdde" defer></script>
</head>

    <style>
  .heroSlider,
.heroSlider .swiper-slide,
.heroSlider .hero-bg {
    height: 86vh;
}

.heroSlider .hero-bg {
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
    position: relative;
}

.heroSlider .hero-bg::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(122, 0, 32, 0.35);
}

.heroSlider .container {
    position: relative;
    z-index: 2;
}

.heroSlider .swiper-button-next,
.heroSlider .swiper-button-prev {
    color: #fff;
}

.heroSlider .swiper-pagination-bullet {
    background: #fff;
    opacity: 0.7;
}

.heroSlider .swiper-pagination-bullet-active {
    opacity: 1;
}


.preloader-contact{
            display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    width: 100%;
    position: fixed;
    z-index: 1090;
    background-color: rgba(0, 0, 0, 0.2);
        }
       .preloader-contact .loader {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        position: relative;
        animation: rotate 1s linear infinite
      }
       .preloader-contact .loader::before , .loader::after {
        content: "";
        box-sizing: border-box;
        position: absolute;
        inset: 0px;
        border-radius: 50%;
        border: 5px solid #FFF;
        animation: prixClipFix 2s linear infinite ;
      }
       .preloader-contact .loader::after{
        transform: rotate3d(90, 90, 0, 180deg );
        border-color: #263475;
      }

      @keyframes rotate {
        0%   {transform: rotate(0deg)}
        100%   {transform: rotate(360deg)}
      }

      @keyframes prixClipFix {
          0%   {clip-path:polygon(50% 50%,0 0,0 0,0 0,0 0,0 0)}
          50%  {clip-path:polygon(50% 50%,0 0,100% 0,100% 0,100% 0,100% 0)}
          75%, 100%  {clip-path:polygon(50% 50%,0 0,100% 0,100% 100%,100% 100%,100% 100%)}
      }



    </style>
<body>
 <div class="preloader-contact" id="loader" style="display: none;">
         <span class="loader"></span>
         </div>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PJJK9NC4"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->


    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    {{-- JS files (add yours here) --}}
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
document.addEventListener("DOMContentLoaded", function () {

    const counters = document.querySelectorAll(".counter");
    const speed = 200;

    const startCounter = (counter) => {
        const target = +counter.getAttribute("data-target");
        const suffix = counter.getAttribute("data-suffix") || "";
        const increment = target / speed;

        let count = 0;

        const updateCount = () => {
            if (count < target) {
                count += increment;
                counter.innerText = Math.ceil(count).toLocaleString() + suffix;
                requestAnimationFrame(updateCount);
            } else {
                counter.innerText = target.toLocaleString() + suffix;
            }
        };

        updateCount();
    };

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                startCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => {
        observer.observe(counter);
    });

});
</script>
</body>
</html>
