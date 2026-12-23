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
        <section class="breadcrumb bg_img ul_li" data-background="assets/img/bg/breadcrumb_bg-master.png">
            <div class="container">
                <div class="breadcrumb__content">
                    <h1 class="breadcrumb__title">Master's</h1>
                    <!-- <p class="breadcrumb__desc">Discover the Masters degrees offered on the Ascencia Business School campus in Malta.</p> -->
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
                                <a href="{{ url('masters-degrees/ma-in-entrepreneurship') }}" target="_blank"><img src="assets/img/program/MA1-T.webp" alt="Students collaborating on an entrepreneurship project for the Master of Arts (MA) in Entrepreneurship at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Masters degrees</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('masters-degrees/ma-in-entrepreneurship') }}" target="_blank">Master of Arts (MA) in Entrepreneurship</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('masters-degrees/ma-in-entrepreneurship') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('masters-degrees/ma-in-leadership-and-business-development') }}" target="_blank"><img src="assets/img/program/MA2-T.webp" alt="Students attending a leadership and business development presentation for the Master of Arts (MA) in Leadership and Business Development at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Masters degrees</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('masters-degrees/ma-in-leadership-and-business-development') }}" target="_blank">Master of Arts (MA) in Leadership and Business Development</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('masters-degrees/ma-in-leadership-and-business-development') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('masters-degrees/msc-in-business-economics') }}" target="_blank"><img src="assets/img/program/MA5-T.webp" alt="Student presenting financial market analysis for the Master of Science (MSc) in Business Economics at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Masters degrees</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('masters-degrees/msc-in-business-economics') }}" target="_blank">Master Of Science (MSC) In Business Economics</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('masters-degrees/msc-in-business-economics') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('masters-degrees/ma-in-human-resource-management') }}" target="_blank"><img src="assets/img/program/MA4-T.webp" alt="Students participating in a professional networking session for the Master of Arts (MA) in Human Resource Management at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Masters degrees</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('masters-degrees/ma-in-human-resource-management') }}" target="_blank">Master of Arts (MA) in Human Resource Management</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('masters-degrees/ma-in-human-resource-management') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('masters-degrees/msc-in-computer-science') }}" target="_blank"><img src="assets/img/program/MA6-T.webp" alt="Students collaborating on a computer science project for the Master of Science (MSc) in Computer Science at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Masters degrees</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('masters-degrees/msc-in-computer-science') }}" target="_blank">Master of Science (MSc) in Computer Science</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('masters-degrees/msc-in-computer-science') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('masters-degrees/msc-in-computer-science-blockchain-and-fintech') }}" target="_blank"><img src="assets/img/program/MA7-T.webp" alt="Students collaborating on a blockchain and fintech project for the Master of Science (MSc) in Computer Science (Blockchain and Fintech) at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Masters degrees</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('masters-degrees/msc-in-computer-science-blockchain-and-fintech') }}" target="_blank">Master of Science (MSc) in Computer Science (Blockchain and Fintech)</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('masters-degrees/msc-in-computer-science-blockchain-and-fintech') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('masters-degrees/msc-in-computer-science-data-science-and-artificial-intelligence') }}" target="_blank"><img src="assets/img/program/MA8-T.webp" alt="Student analysing data and artificial intelligence systems for the Master of Science (MSc) in Computer Science (Data Science and Artificial Intelligence) at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Masters degrees</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('masters-degrees/msc-in-computer-science-data-science-and-artificial-intelligence') }}" target="_blank">Master of Science (MSc) in Computer Science (Data Science and Artificial Intelligence)</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('masters-degrees/msc-in-computer-science-data-science-and-artificial-intelligence') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('masters-degrees/msc-in-computer-science-information-security-and-cryptography') }}" target="_blank"><img src="assets/img/program/MA9-T.webp" alt="Students developing cybersecurity and cryptography solutions for the Master of Science (MSc) in Computer Science (Information Security and Cryptography) at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Masters degrees</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('masters-degrees/msc-in-computer-science-information-security-and-cryptography') }}" target="_blank">Master of Science (MSc) in Computer Science (Information Security and Cryptography)</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('masters-degrees/msc-in-computer-science-information-security-and-cryptography') }}" target="_blank">enrol now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1 cat4">
                        <div class="xb-program__wrapper mt-30">
                            <div class="xb-item--img text-center">
                                <a href="{{ url('masters-degrees/ma-in-international-management-and-global-business') }}" target="_blank"><img src="assets/img/program/MA3-T.webp" alt="Students collaborating during a business strategy presentation for the Master of Arts (MA) in International Management and Global Business programme at Ascencia Malta"></a>
                            </div>
                            <div class="xb-item--holder">
                                <div class="xb-item--deprt ul_li_between">
                                    <span class="xb-item--group">Masters degrees</span>
                                    <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                </div>
                                <h2 class="xb-item--title border-effect-2 card-title"><a href="{{ url('masters-degrees/ma-in-international-management-and-global-business') }}" target="_blank">Master of Arts (MA) in International Management and Global Business</a></h2>
                                <ul class="xb-item--meta ul_li">
                                    <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                    <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                </ul>
                                <div class="xb-item--dep-btn">
                                    <a href="{{ url('masters-degrees/ma-in-international-management-and-global-business') }}" target="_blank">enrol now</a>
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
