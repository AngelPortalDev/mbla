@extends('layouts.app')

@section('content')
  <!-- Paste ONLY the page body content here -->

 <!-- backtotop - start -->
<div class="xb-backtotop">
    <a href="#" class="scroll">
        <i class="far fa-arrow-up"></i>
    </a>
</div>
<!-- backtotop - end -->

 <!-- Preloader - Start -->
 <div id="preloader">
    <div id="loader" class="loader">
        <div class="loader-container">
            <div class="loader-icon"><img src="{{ asset('assets/img/logo/preloader.png') }}" alt="preloader"></div>
        </div>
    </div>
</div>
<!-- Preloader - End -->

<div class="body_wrap">

    <!-- header search start -->
    <div class="header-search-form-wrapper">
        <div class="xb-search-close xb-close"></div>
        <div class="header-search-container">
            <form role="search" class="search-form" action="#">
                <input type="search" class="search-field" placeholder="Search …" value="" name="s">
                <button type="submit" class="search-submit"><i class="far fa-search"></i></button>
            </form>
        </div>
    </div>
    <div class="body-overlay"></div>
    <!-- header search end -->

    <!-- main area start  -->
      <main>

        <!-- breadcrumb start -->
        <section class="breadcrumb bg_img ul_li" data-background="assets/img/bg/breadcrumb_bg-undergrade.png">
            <div class="container">
                <div class="breadcrumb__content">
                    <h1 class="breadcrumb__title">Undergraduate</h1>
                    <!-- <p class="breadcrumb__desc">Discover the Diploma degrees offered on the Ascencia Business School campus in Malta.</p> -->
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- courses start -->
        <section class="courses pt-120 pb-120">
            <div class="container">
                <!-- <div class="text-center">
                    <div class="program-menu mb-70 text-center">
                        <button class="active" data-filter="*">ALL</button>
                        <button data-filter=".cat1" class="">Development</button>
                        <button data-filter=".cat2">Construction</button>
                        <button data-filter=".cat3">Science</button>
                        <button data-filter=".cat4">Art & Design</button>
                        <button data-filter=".cat5">Marketing</button>
                    </div>
                </div> -->
                <div class="row grid mt-none-30">



                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('diploma-programmes/undergraduate-in-computer-networks-engineering') }}" target="_blank"><img src="assets/img/program/UG-T.webp" alt="Students working with network servers during the Undergraduate Diploma in Computer Networks Engineering at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Diploma programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('diploma-programmes/undergraduate-in-computer-networks-engineering') }}" target="_blank">Undergraduate Diploma in Computer Networks Engineering</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('diploma-programmes/undergraduate-in-computer-networks-engineering') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('diploma-programmes/undergraduate-in-computer-science') }}" target="_blank"><img src="assets/img/program/UG1-T.webp" alt="Students collaborating on digital projects in the Undergraduate Diploma in Computer Science at Ascencia Malta."></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Diploma programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('diploma-programmes/undergraduate-in-computer-science') }}" target="_blank">Undergraduate Diploma in Computer Science</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('diploma-programmes/undergraduate-in-computer-science') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>

                     <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('diploma-programmes/undergraduate-in-business-administration') }}" target="_blank"><img src="assets/img/program/UG2-T.webp" alt="Students participating in a business discussion during the Undergraduate Diploma in Business Administration at Ascencia Malta."></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Diploma programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('diploma-programmes/undergraduate-in-business-administration') }}" target="_blank">Undergraduate Diploma in Business Administration</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('diploma-programmes/undergraduate-in-business-administration') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>

                         <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('diploma-programmes/undergraduate-certificate-in-business-english') }}" target="_blank"><img src="assets/img/program/EL2-T.webp" alt="Students participating in a business discussion during the Undergraduate Certificate in Business English at Ascencia Malta."></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Diploma programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('diploma-programmes/undergraduate-certificate-in-business-english') }}" target="_blank">Undergraduate Certificate in Business English</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('diploma-programmes/undergraduate-certificate-in-business-english') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>







                </div>
            </div>
        </section>
        <!-- courses end -->

    </main>
        @endsection
