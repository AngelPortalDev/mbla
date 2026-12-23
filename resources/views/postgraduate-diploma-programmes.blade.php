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
        <section class="breadcrumb bg_img ul_li" data-background="assets/img/bg/breadcrumb_bg-postgrade.png">
            <div class="container">
                <div class="breadcrumb__content">
                    <h1 class="breadcrumb__title">Postgraduate</h1>
                    <!-- <p class="breadcrumb__desc">Discover the Postgraduate programmes offered on the Ascencia Business School campus in Malta.</p> -->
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
                                <a href="{{ url('postgraduate-diploma-programmes/pg-in-business-economics') }}" target="_blank"><img src="assets/img/program/PG-T.webp" alt="Lecturer presenting financial market analysis to students during the Postgraduate Diploma in Business Economics programme at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Postgraduate programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('postgraduate-diploma-programmes/pg-in-business-economics') }}" target="_blank">Post graduate Diploma in Business Economics</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-business-economics') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>

                     <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('postgraduate-diploma-programmes/pg-in-entrepreneurship') }}" target="_blank"><img src="assets/img/program/PG9-T.webp" alt="Students collaborating and celebrating teamwork during the Postgraduate Diploma in Entrepreneurship programme at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Postgraduate programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('postgraduate-diploma-programmes/pg-in-entrepreneurship') }}" target="_blank">Post Graduate Diploma in Entrepreneurship</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-entrepreneurship') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                       <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science') }}" target="_blank"><img src="assets/img/program/PG5-T.webp" alt="Students collaborating on a software development project during the Postgraduate Diploma in Computer Science programme at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Postgraduate programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science') }}" target="_blank">Post Graduate Diploma in Computer Science</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>


                         <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-data-science-and-artificial-intelligence') }}" target="_blank"><img src="assets/img/program/PG7-T.webp" alt="Students working on data science and artificial intelligence projects during the Postgraduate Diploma in Computer Science (Data Science and Artificial Intelligence) programme at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Postgraduate programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-data-science-and-artificial-intelligence') }}" target="_blank">Post Graduate Diploma in Computer Science (Data Science and Artificial Intelligence)</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-data-science-and-artificial-intelligence') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('postgraduate-diploma-programmes/pg-in-business-administration-in-leadership-excellence') }}" target="_blank"><img src="assets/img/program/PG2-T.webp" alt="Lecturer leading a leadership and business management class during the Postgraduate Diploma of Business Administration in Leadership Excellence programme at Ascencia Malta."></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Postgraduate programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('postgraduate-diploma-programmes/pg-in-business-administration-in-leadership-excellence') }}" target="_blank">Post Graduate Diploma of Business Administration in Leadership Excellence</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-business-administration-in-leadership-excellence') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-information-security-and-cryptography') }}" target="_blank"><img src="assets/img/program/PG8-T.webp" alt="Students collaborating on cybersecurity and encryption projects during the Postgraduate Diploma in Computer Science (Information Security and Cryptography) programme at Ascencia Malta."></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Postgraduate programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-information-security-and-cryptography') }}" target="_blank">Post Graduate Diploma in Computer Science (Information Security and Cryptography)</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-information-security-and-cryptography') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>

                      <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('postgraduate-diploma-programmes/pg-in-leadership-and-business-development') }}" target="_blank"><img src="assets/img/program/PG3-T.webp" alt="Lecturer leading a business leadership discussion during the Postgraduate Diploma in Leadership and Business Development programme at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Postgraduate programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('postgraduate-diploma-programmes/pg-in-leadership-and-business-development') }}" target="_blank">Post Graduate Diploma in Leadership and Business Developement</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-leadership-and-business-development') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                      <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('postgraduate-diploma-programmes/pg-in-international-management-and-global-business') }}" target="_blank"><img src="assets/img/program/PG4-T.webp" alt="Students building global business partnerships during the Postgraduate Diploma in International Management and Global Business programme at Ascencia Malta."></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Postgraduate programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('postgraduate-diploma-programmes/pg-in-international-management-and-global-business') }}" target="_blank">Post Graduate Diploma in International Management and Global Business</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-international-management-and-global-business') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                      <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-blockchain-and-fintech') }}" target="_blank"><img src="assets/img/program/PG6-T.webp" alt="Students collaborating on blockchain and fintech software development, reviewing code and discussing digital finance solutions as part of the Post Graduate Diploma in Computer Science (Blockchain and Fintech) at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Postgraduate programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-blockchain-and-fintech') }}" target="_blank">Post Graduate Diploma in Computer Science (Blockchain and Fintech)</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-blockchain-and-fintech') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('postgraduate-diploma-programmes/pg-in-human-resource-management') }}" target="_blank"><img src="assets/img/program/PG1-T.webp" alt="Students shaking hands during a professional HR meeting, demonstrating recruitment, workplace collaboration, and employee relations for the Post Graduate Diploma in Human Resource Management at Ascencia Malta."></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Postgraduate programmes</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('postgraduate-diploma-programmes/pg-in-human-resource-management') }}" target="_blank">Post Graduate Diploma in Human Resource Management</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-human-resource-management') }}" target="_blank">enrol now</a>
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
