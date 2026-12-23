<style>
    .program-menu button.active,
    .program-menu button:hover {
        background-color: #263475 !important;
        color: var(--color-white);
    }
</style>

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
            <section class="breadcrumb ul_li" data-background="assets/img/bg/breadcrumb_bg.webp">
                <div class="container">
                    <div class="breadcrumb__content text-center">
                        <h1 class="breadcrumb__title">Programmes</h1>
                        <!-- <p class="breadcrumb__desc">Latest Announcements and Updates</p> -->
                    </div>
                </div>
            </section>
            <!-- breadcrumb end -->


            <div style="width: 100%;">
                <div class="container">

                    <div class="mobile-filter">
                        <select id="mobileFilter" class="custom-select">
                            <option value="*">All</option>
                            <option value=".cat1">Doctoral Degrees</option>
                            <option value=".cat2">MBA Degrees</option>
                            <option value=".cat3">Master's Degrees</option>
                            <option value=".cat4">Postgraduate Diplomas</option>
                            <option value=".cat5">Bachelor's Degrees</option>
                            <option value=".cat6">Diploma Programmes</option>
                            <option value=".cat7">Award & Certificates</option>
                        </select>

                        <!-- Icons -->
                        <span class="custom-arrow">
                            <svg class="arrow-down custom-arrow" width="12" height="12" viewBox="0 0 320 512"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M143 352.3L7 216.3C-2.4 206.9-2.4 191.7 7 182.3L29.7 159.7C39.1 150.3 54.3 150.3 63.7 159.7L160 256l96.3-96.3c9.4-9.4 24.6-9.4 34 0l22.7 22.7c9.4 9.4 9.4 24.6 0 34L177 352.3c-9.4 9.4-24.6 9.4-34 0z" />
                            </svg>
                            <svg class="arrow-up custom-arrow" width="12" height="12" viewBox="0 0 320 512"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M177 159.7l136 136c9.4 9.4 9.4 24.6 0 34L290.3 352.3c-9.4 9.4-24.6 9.4-34 0L160 256 63.7 352.3c-9.4 9.4-24.6 9.4-34 0L7 329.7c-9.4-9.4-9.4-24.6 0-34l136-136c9.4-9.4 24.6-9.4 34 0z" />
                            </svg>
                        </span>

                    </div>

                    <div class="program-menu text-center newsletter-btns degree-btns" style="justify-content: center;">
                        <button class="active newsletter-btn" data-filter="*">ALL</button>
                        <button data-filter=".cat1" class="newsletter-btn">Doctoral Degrees</button>
                        <button data-filter=".cat2" class="newsletter-btn">MBA Degrees</button>
                        <button data-filter=".cat3" class="newsletter-btn">Master's Degrees</button>
                        <button data-filter=".cat4" class="newsletter-btn">Postgraduate Diplomas</button>
                        <button data-filter=".cat5" class="newsletter-btn">Bachelor's Degrees</button>
                        <button data-filter=".cat6" class="newsletter-btn">Diploma Programmes</button>
                        <button data-filter=".cat7" class="newsletter-btn">Award & Certificates</button>
                    </div>
                </div>
            </div>

            <section class="courses pt-30 pb-80">
                <div class="container">

                    <h2 style="margin: 30px 0;">Doctoral Degrees</h2>
                    <div class="row grid mt-none-30">
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat1">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('/dba-degrees/doctor-of-business-administration') }}"
                                        target="_blank"><img src="assets/img/program/dba_t.jpg"
                                            alt="DBA Degree in Doctorate of Business Administration"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">DBA degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png"
                                                alt="rating"></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('/dba-degrees/doctor-of-business-administration') }}"
                                            target="_blank">Doctorate of Business Administration (DBA)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Blended</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">36 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('/dba-degrees/doctor-of-business-administration') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h2 style="margin: 30px 0;">MBA Degrees</h2>
                    <div class="row grid mt-none-30">
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat2">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('masters-of-business-administration/mba-in-leadership-excellence') }}"
                                        target="_blank"><img src="assets/img/program/MBA-T.webp"
                                            alt="MBA Degree in Leadership Excellence"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">MBA degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('masters-of-business-administration/mba-in-leadership-excellence') }}"
                                            target="_blank">Masters of Business Administration (MBA) in Leadership
                                            Excellence</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('masters-of-business-administration/mba-in-leadership-excellence') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h2 style="margin: 30px 0;">Master's Degrees</h2>
                    <div class="row grid mt-none-30">
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat3">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('masters-degrees/ma-in-entrepreneurship') }}" target="_blank"><img
                                            src="assets/img/program/MA1-T.webp"
                                            alt="Master of Arts in Entrepreneurship"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Masters degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('masters-degrees/ma-in-entrepreneurship') }}"
                                            target="_blank">Master of Arts (MA) in Entrepreneurship</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('masters-degrees/ma-in-entrepreneurship') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat3">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('masters-degrees/ma-in-leadership-and-business-development') }}"
                                        target="_blank"><img src="assets/img/program/MA2-T.webp"
                                            alt="Master of Arts in Leadership and Business Development"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Masters degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('masters-degrees/ma-in-leadership-and-business-development') }}"
                                            target="_blank">Master of Arts (MA) in Leadership and Business Development</a>
                                    </h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('masters-degrees/ma-in-leadership-and-business-development') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat3">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('masters-degrees/msc-in-business-economics') }}" target="_blank"><img
                                            src="assets/img/program/MA5-T.webp"
                                            alt="Master of Science in Business Economics"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Masters degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('masters-degrees/msc-in-business-economics') }}"
                                            target="_blank">MASTER OF SCIENCE (MSc) IN BUSINESS ECONOMICS</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('masters-degrees/msc-in-business-economics') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat3">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('masters-degrees/ma-in-human-resource-management') }}"
                                        target="_blank"><img src="assets/img/program/MA4-T.webp"
                                            alt="Master of Arts in Human Resource Management"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Masters degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('masters-degrees/ma-in-human-resource-management') }}"
                                            target="_blank">Master of Arts (MA) in Human Resource Management</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('masters-degrees/ma-in-human-resource-management') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat3">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('masters-degrees/msc-in-computer-science') }}" target="_blank"><img
                                            src="assets/img/program/MA6-T.webp"
                                            alt="Master of Science in Computer Science"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Masters degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('masters-degrees/msc-in-computer-science') }}"
                                            target="_blank">Master of Science (MSc) in Computer Science</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('masters-degrees/msc-in-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat3">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('masters-degrees/msc-in-computer-science-blockchain-and-fintech') }}"
                                        target="_blank"><img src="assets/img/program/MA7-T.webp"
                                            alt="Master of Science in Computer Science (Blockchain and Fintech)"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Masters degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('masters-degrees/msc-in-computer-science-blockchain-and-fintech') }}"
                                            target="_blank">Master of Science (MSc) in Computer Science (Blockchain and
                                            Fintech)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('masters-degrees/msc-in-computer-science-blockchain-and-fintech') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat3">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('masters-degrees/msc-in-computer-science-data-science-and-artificial-intelligence') }}"
                                        target="_blank"><img src="assets/img/program/MA8-T.webp"
                                            alt="Master of Science in Computer Science (Data Science and Artificial Intelligence)"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Masters degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('masters-degrees/msc-in-computer-science-data-science-and-artificial-intelligence') }}"
                                            target="_blank">Master of Science (MSc) in Computer Science (Data Science and
                                            Artificial Intelligence)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('masters-degrees/msc-in-computer-science-data-science-and-artificial-intelligence') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat3">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('masters-degrees/msc-in-computer-science-information-security-and-cryptography') }}"
                                        target="_blank"><img src="assets/img/program/MA9-T.webp"
                                            alt="Master of Science in Computer Science (Information Security and Cryptography)"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Masters degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('masters-degrees/msc-in-computer-science-information-security-and-cryptography') }}"
                                            target="_blank">Master of Science (MSc) in Computer Science (Information
                                            Security and Cryptography)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('masters-degrees/msc-in-computer-science-information-security-and-cryptography') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat3">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('masters-degrees/ma-in-international-management-and-global-business') }}"
                                        target="_blank"><img src="assets/img/program/MA3-T.webp"
                                            alt="Master of Arts in International Management and Global Business"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Masters degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('masters-degrees/ma-in-international-management-and-global-business') }}"
                                            target="_blank">Master of Arts (MA) in International Management and Global
                                            Business</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">18 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('masters-degrees/ma-in-international-management-and-global-business') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h2 style="margin: 30px 0;">Postgraduate Diplomas</h2>
                    <div class="row grid mt-none-30">
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat4">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-business-economics') }}"
                                        target="_blank"><img src="assets/img/program/PG-T.webp"
                                            alt="Postgraduate Diploma in Business Economics"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Postgraduate programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('postgraduate-diploma-programmes/pg-in-business-economics') }}"
                                            target="_blank">Post graduate Diploma in Business Economics</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('postgraduate-diploma-programmes/pg-in-business-economics') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat4">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-entrepreneurship') }}"
                                        target="_blank"><img src="assets/img/program/PG9-T.webp"
                                            alt="Postgraduate Diploma in Entrepreneurship"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Postgraduate programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('postgraduate-diploma-programmes/pg-in-entrepreneurship') }}"
                                            target="_blank">Post Graduate Diploma in Entrepreneurship</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('postgraduate-diploma-programmes/pg-in-entrepreneurship') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat4">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/PG5-T.webp"
                                            alt="Postgraduate Diploma in Computer Science"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Postgraduate programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science') }}"
                                            target="_blank">Post Graduate Diploma in Computer Science</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat4">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-data-science-and-artificial-intelligence') }}"
                                        target="_blank"><img src="assets/img/program/PG7-T.webp"
                                            alt="Postgraduate Diploma in Computer Science (Data Science and Artificial Intelligence)"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Postgraduate programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-data-science-and-artificial-intelligence') }}"
                                            target="_blank">Post Graduate Diploma in Computer Science (Data Science and
                                            Artificial Intelligence)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-data-science-and-artificial-intelligence') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat4">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-business-administration-in-leadership-excellence') }}"
                                        target="_blank"><img src="assets/img/program/PG2-T.webp"
                                            alt="Postgraduate Diploma in Business Administration in Leadership Excellence"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Postgraduate programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('postgraduate-diploma-programmes/pg-in-business-administration-in-leadership-excellence') }}"
                                            target="_blank">Post Graduate Diploma of Business Administration in Leadership
                                            Excellence</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('postgraduate-diploma-programmes/pg-in-business-administration-in-leadership-excellence') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat4">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-information-security-and-cryptography') }}"
                                        target="_blank"><img src="assets/img/program/PG8-T.webp"
                                            alt="Postgraduate Diploma in Computer Science (Information Security and Cryptography)"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Postgraduate programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-information-security-and-cryptography') }}"
                                            target="_blank">Post Graduate Diploma in Computer Science (Information Security
                                            and Cryptography)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-information-security-and-cryptography') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat4">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-leadership-and-business-development') }}"
                                        target="_blank"><img src="assets/img/program/PG3-T.webp"
                                            alt="Postgraduate Diploma in Leadership and Business Development"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Postgraduate programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('postgraduate-diploma-programmes/pg-in-leadership-and-business-development') }}"
                                            target="_blank">Post Graduate Diploma in Leadership and Business
                                            Developement</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('postgraduate-diploma-programmes/pg-in-leadership-and-business-development') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat4">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-international-management-and-global-business') }}"
                                        target="_blank"><img src="assets/img/program/PG4-T.webp"
                                            alt="Postgraduate Diploma in International Management and Global Business"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Postgraduate programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('postgraduate-diploma-programmes/pg-in-international-management-and-global-business') }}"
                                            target="_blank">Post Graduate Diploma in International Management and Global
                                            Business</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('postgraduate-diploma-programmes/pg-in-international-management-and-global-business') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat4">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-blockchain-and-fintech') }}"
                                        target="_blank"><img src="assets/img/program/PG6-T.webp"
                                            alt="Postgraduate Diploma in Computer Science (Blockchain and Fintech)"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Postgraduate programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-blockchain-and-fintech') }}"
                                            target="_blank">Post Graduate Diploma in Computer Science (Blockchain and
                                            Fintech)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('postgraduate-diploma-programmes/pg-in-computer-science-blockchain-and-fintech') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat4">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('postgraduate-diploma-programmes/pg-in-human-resource-management') }}"
                                        target="_blank"><img src="assets/img/program/PG1-T.webp"
                                            alt="Postgraduate Diploma in Human Resource Management"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Postgraduate programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('postgraduate-diploma-programmes/pg-in-human-resource-management') }}"
                                            target="_blank">Post Graduate Diploma in Human Resource Management</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('postgraduate-diploma-programmes/pg-in-human-resource-management') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h2 style="margin: 30px 0;">Bachelor's Degrees</h2>
                    <div class="row grid mt-none-30 cat4">
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat5">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('bachelor-degrees/bsc-in-computer-science') }}" target="_blank"><img
                                            src="assets/img/program/BA-T.webp"
                                            alt="Bachelor of Science in Computer Science"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Bachelor degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('bachelor-degrees/bsc-in-computer-science') }}"
                                            target="_blank">Bachelor of Science (B.Sc.) in Computer Science</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">36 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('bachelor-degrees/bsc-in-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat5">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('bachelor-degrees/bba-business-administration') }}"
                                        target="_blank"><img src="assets/img/program/BA1-T.webp"
                                            alt="Bachelor of Business Administration"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Bachelor degrees</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('bachelor-degrees/bba-business-administration') }}"
                                            target="_blank">Bachelor of Business Administration(BBA)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">36 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('bachelor-degrees/bba-business-administration') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h2 style="margin: 30px 0;">Diploma Programmes</h2>
                    <div class="row grid mt-none-30 cat5">
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat6">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('diploma-programmes/undergraduate-in-computer-networks-engineering') }}"
                                        target="_blank"><img src="assets/img/program/UG-T.webp"
                                            alt="Undergraduate Diploma in Computer Networks Engineering"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Diploma programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('diploma-programmes/undergraduate-in-computer-networks-engineering') }}"
                                            target="_blank">Undergraduate Diploma in Computer Networks Engineering</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('diploma-programmes/undergraduate-in-computer-networks-engineering') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat6">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('diploma-programmes/undergraduate-in-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/UG1-T.webp"
                                            alt="Undergraduate Diploma in Computer Science"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Diploma programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('diploma-programmes/undergraduate-in-computer-science') }}"
                                            target="_blank">Undergraduate Diploma in Computer Science</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('diploma-programmes/undergraduate-in-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat6">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('diploma-programmes/undergraduate-in-business-administration') }}"
                                        target="_blank"><img src="assets/img/program/UG2-T.webp"
                                            alt="Undergraduate Diploma in Business Administration"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Diploma programmes</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('diploma-programmes/undergraduate-in-business-administration') }}"
                                            target="_blank">Undergraduate Diploma in Business Administration</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">12 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('diploma-programmes/undergraduate-in-business-administration') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h2 style="margin: 30px 0;">Award & Certificates</h2>
                    <div class="row grid mt-none-30">

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-advanced-microeconomics') }}"
                                        target="_blank"><img src="assets/img/program/A1-T.webp"
                                            alt="Award in Advanced Microeconomics"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-advanced-microeconomics') }}"
                                            target="_blank">Award in Advanced Microeconomics</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-advanced-microeconomics') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-introduction-to-databases') }}"
                                        target="_blank"><img src="assets/img/program/A2-T.webp"
                                            alt="Award in Introduction to Databases"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-introduction-to-databases') }}"
                                            target="_blank">Award in Introduction to Databases</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-introduction-to-databases') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-scientific-reading-and-writing-in-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A3-T.webp"
                                            alt="Award in Scientific reading and writing in Computer Science"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-scientific-reading-and-writing-in-computer-science') }}"
                                            target="_blank">Award in Scientific reading and writing in Computer Science</a>
                                    </h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-scientific-reading-and-writing-in-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-computer-architecture-and-operating-systems') }}"
                                        target="_blank"><img src="assets/img/program/A4-T.webp"
                                            alt="Award in Computer Architecture and Operating Systems"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-computer-architecture-and-operating-systems') }}"
                                            target="_blank">Award in Computer Architecture and Operating Systems</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-computer-architecture-and-operating-systems') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-introduction-to-programming-with-python') }}"
                                        target="_blank"><img src="assets/img/program/A5-T.webp"
                                            alt="Award in Introduction to Programming with Python"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-introduction-to-programming-with-python') }}"
                                            target="_blank">Award in Introduction to Programming with Python</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-introduction-to-programming-with-python') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-introduction-to-formal-logic') }}"
                                        target="_blank"><img src="assets/img/program/A6-T.webp"
                                            alt="Award in Introduction to Formal Logic"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-introduction-to-formal-logic') }}"
                                            target="_blank">Award in Introduction to Formal Logic</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-introduction-to-formal-logic') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-advanced-quantitative-techniques-for-business-research-1') }}"
                                        target="_blank"><img src="assets/img/program/A7-T.webp"
                                            alt="Award in Advanced Quantitative Techniques for Business Research 1"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-advanced-quantitative-techniques-for-business-research-1') }}"
                                            target="_blank">Award in Advanced Quantitative Techniques for Business Research
                                            1</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-advanced-quantitative-techniques-for-business-research-1') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-ethics-and-environmental-social-governance-esg-frameworks') }}"
                                        target="_blank"><img src="assets/img/program/A10-T.webp"
                                            alt="Award in Ethics and Environmental Social Governance (ESG) Frameworks"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-ethics-and-environmental-social-governance-esg-frameworks') }}"
                                            target="_blank">Award in Ethics and Environmental Social Governance (ESG)
                                            Frameworks</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-ethics-and-environmental-social-governance-esg-frameworks') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-advanced-quantitative-techniques-for-business-research-2') }}"
                                        target="_blank"><img src="assets/img/program/A11-T.webp"
                                            alt="Award in Advanced Quantitative Techniques for Business Research 2"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-advanced-quantitative-techniques-for-business-research-2') }} "
                                            target="_blank">Award in Advanced Quantitative Techniques for Business Research
                                            2</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-advanced-quantitative-techniques-for-business-research-2') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-managerial-accounting-and-financial-analysis') }}"
                                        target="_blank"><img src="assets/img/program/A8-T.webp"
                                            alt="Award in Managerial Accounting and Financial Analysis"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-managerial-accounting-and-financial-analysis') }}"
                                            target="_blank">Award in Managerial Accounting and financial analysis</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-managerial-accounting-and-financial-analysis') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-advanced-macroeconomics') }}"
                                        target="_blank"><img src="assets/img/program/A12-T.webp"
                                            alt="Award in Advanced Macroeconomics"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-advanced-macroeconomics') }}"
                                            target="_blank">Award in Advanced Macroeconomics</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-advanced-macroeconomics') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-fintech-and-blockchain-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A14-T.webp"
                                            alt="Award in Fintech and Blockchain (Computer Science)"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-fintech-and-blockchain-computer-science') }}"
                                            target="_blank">Award in Fintech and Blockchain (Computer Science)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-fintech-and-blockchain-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-cryptography-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A13-T.webp"
                                            alt="Award in Cryptography (Computer Science)"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-cryptography-computer-science') }}"
                                            target="_blank">Award in Cryptography (Computer Science)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-cryptography-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-data-structures-and-algorithms-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A17-T.webp"
                                            alt="Award in Data Structures and Algorithms"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-data-structures-and-algorithms-computer-science') }}"
                                            target="_blank">Award in Data structures and algorithms (Computer Science)</a>
                                    </h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-data-structures-and-algorithms-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-formal-verification-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A16-T.webp"
                                            alt="Award in Formal Verification"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-formal-verification-computer-science') }}"
                                            target="_blank">Award in Formal Verification (Computer Science)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-formal-verification-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-data-visualisation-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A18-T.webp"
                                            alt="Award in Data Visualisation"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-data-visualisation-computer-science') }}"
                                            target="_blank">Award in Data Visualisation (Computer Science)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-data-visualisation-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-data-intensive-systems-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A20-T.webp"
                                            alt="Award in Data Intensive Systems"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-data-intensive-systems-computer-science') }}"
                                            target="_blank">Award in Data Intensive Systems (Computer Science)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-data-intensive-systems-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-software-engineering-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A21-T.webp"
                                            alt="Award in Software Engineering"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-software-engineering-computer-science') }}"
                                            target="_blank">Award in Software Engineering (Computer Science)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-software-engineering-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-natural-language-processing-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A23-T.webp"
                                            alt="Award in Natural Language Processing"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-natural-language-processing-computer-science') }}"
                                            target="_blank">Award in Natural Language Processing (Computer Science)</a>
                                    </h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-natural-language-processing-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-machine-learning-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A22-T.webp"
                                            alt="Award in Machine Learning"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-machine-learning-computer-science') }}"
                                            target="_blank">Award in Machine Learning (Computer Science)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-machine-learning-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-object-oriented-modelling-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A25-T.webp"
                                            alt="Award in Object Oriented Modelling"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-object-oriented-modelling-computer-science') }}"
                                            target="_blank">Award in Object Oriented Modelling (Computer Science)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-object-oriented-modelling-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-principles-of-brand-formation-entrepreneurship') }}"
                                        target="_blank"><img src="assets/img/program/A29-T.webp"
                                            alt="Award in Principles of Brand Formation"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-principles-of-brand-formation-entrepreneurship') }}"
                                            target="_blank">Award in Principles of Brand Formation (Entrepreneurship)</a>
                                    </h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-principles-of-brand-formation-entrepreneurship') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-principles-of-venture-formation') }}"
                                        target="_blank"><img src="assets/img/program/A28-T.webp"
                                            alt="Award in Principles of Venture Formation"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-principles-of-venture-formation') }}"
                                            target="_blank">Award in Principles of Venture Formation</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-principles-of-venture-formation') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-principles-of-entrepreneurship') }}"
                                        target="_blank"><img src="assets/img/program/A30-T.webp"
                                            alt="Award in Principles of Entrepreneurship"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-principles-of-entrepreneurship') }}"
                                            target="_blank">Award in Principles of Entrepreneurship</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-principles-of-entrepreneurship') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-research-methods-in-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A26-T.webp"
                                            alt="Award in Research Methods in Computer Science"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-research-methods-in-computer-science') }}"
                                            target="_blank">Award in Research Methods in Computer Science</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-research-methods-in-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-introduction-to-artificial-intelligence') }}"
                                        target="_blank"><img src="assets/img/program/A24-T.webp"
                                            alt="Award in Introduction to Artificial Intelligence"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-introduction-to-artificial-intelligence-computer-science') }}"
                                            target="_blank">Award in Introduction to Artificial Intelligence (Computer
                                            Science)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-introduction-to-artificial-intelligence-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-international-organisational-management-and-development') }}"
                                        target="_blank"><img src="assets/img/program/A38-T.webp"
                                            alt="Award in International Organisational Management and Development"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-international-organisational-management-and-development') }}"
                                            target="_blank">Award in International Organisational Management and
                                            Development</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-international-organisational-management-and-development') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-strategic-leadership') }}"
                                        target="_blank"><img src="assets/img/program/A32-T.webp"
                                            alt="Award in Strategic Leadership"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-strategic-leadership') }}"
                                            target="_blank">Award in Strategic Leadership</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-strategic-leadership') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-project-management') }}"
                                        target="_blank"><img src="assets/img/program/A31-T.webp"
                                            alt="Award in Project Management"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-project-management') }}"
                                            target="_blank">Award in Project Management</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-project-management') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-international-marketing') }}"
                                        target="_blank"><img src="assets/img/program/A43-T.webp"
                                            alt="Award in International Marketing"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-international-marketing') }}"
                                            target="_blank">Award in International Marketing</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-international-marketing') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-international-business-transactions') }}"
                                        target="_blank"><img src="assets/img/program/A33-T.webp"
                                            alt="Award in International Business Transactions"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-international-business-transactions') }}"
                                            target="_blank">Award in International Business Transactions</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-international-business-transactions') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-international-corporate-finance') }}"
                                        target="_blank"><img src="assets/img/program/A35-T.webp"
                                            alt="Award in International Corporate Finance"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-international-corporate-finance') }}"
                                            target="_blank">Award in International Corporate Finance</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-international-corporate-finance') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-public-speaking-and-presentation-skills') }}"
                                        target="_blank"><img src="assets/img/program/A34-T.webp"
                                            alt="Award in Public Speaking and Presentation Skills"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-public-speaking-and-presentation-skills') }}"
                                            target="_blank">Award in Public Speaking and Presentation Skills</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-public-speaking-and-presentation-skills') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-global-business-strategy') }}"
                                        target="_blank"><img src="assets/img/program/A36-T.webp"
                                            alt="Award in Global Business Strategy"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-global-business-strategy') }}"
                                            target="_blank">Award in Global Business Strategy</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-global-business-strategy') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-recruitment-and-employee-selection') }}"
                                        target="_blank"><img
                                            src="assets/img/program/A42-T.webp
                                "
                                            alt="Award in Recruitment and Employee Selection"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-recruitment-and-employee-selection') }}"
                                            target="_blank">Award in Recruitment and Employee Selection</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-recruitment-and-employee-selection') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-performance-management-and-compensation') }}"
                                        target="_blank"><img src="assets/img/program/A39-T.webp"
                                            alt="Award in Performance Management and Compensation"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-performance-management-and-compensation') }}"
                                            target="_blank">Award in Performance Management and Compensation</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-performance-management-and-compensation') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-public-policy-analysis') }}"
                                        target="_blank"><img src="assets/img/program/A9-T.webp"
                                            alt="Award in Public Policy Analysis"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-public-policy-analysis') }}"
                                            target="_blank">Award in Public Policy Analysis</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-public-policy-analysis') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-cross-media-marketing') }}"
                                        target="_blank"><img src="assets/img/program/A27-T.webp"
                                            alt="Award in Cross Media Marketing"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-cross-media-marketing') }}"
                                            target="_blank">Award in Cross Media Marketing</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-cross-media-marketing') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-professional-development-leadership-and-business-development') }}"
                                        target="_blank"><img src="assets/img/program/A37-T.webp"
                                            alt="Award in Professional Development (Leadership and Business Development)"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-professional-development-leadership-and-business-development') }}"
                                            target="_blank">Award in Professional Development (Leadership and Business
                                            Development)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-professional-development-leadership-and-business-development') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-introduction-to-computer-security-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A15-T.webp"
                                            alt="Award in Introduction to Computer Security"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-introduction-to-computer-security-computer-science') }}"
                                            target="_blank">Award in Introduction to Computer Security (Computer
                                            Science)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-introduction-to-computer-security-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-database-systems-implementation-computer-science') }}"
                                        target="_blank"><img src="assets/img/program/A19-T.webp"
                                            alt="Award in Database Systems Implementation"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-database-systems-implementation-computer-science') }}"
                                            target="_blank">Award in Database Systems Implementation (Computer
                                            Science)</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-database-systems-implementation-computer-science') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-employee-and-labour-relations') }}"
                                        target="_blank"><img src="assets/img/program/A41-T.webp"
                                            alt="Award in Employee and Labour Relations"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-employee-and-labour-relations') }}"
                                            target="_blank">Award in Employee and Labour Relations</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-employee-and-labour-relations') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 grid-item cat7">
                            <div class="xb-program__wrapper mt-30">
                                <div class="xb-item--img text-center">
                                    <a href="{{ url('award-certificates/award-in-training-and-development') }}"
                                        target="_blank"><img src="assets/img/program/A40-T.webp"
                                            alt="Award in Training and Development"></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group">Award certificates</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img
                                                src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2 card-title"><a
                                            href="{{ url('award-certificates/award-in-training-and-development') }}"
                                            target="_blank">Award in Training and Development</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">Face to Face</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">3 Months</li>
                                    </ul>
                                    <div class="xb-item--dep-btn">
                                        <a href="{{ url('award-certificates/award-in-training-and-development') }}"
                                            target="_blank">enrol now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


        </main>
        <!-- main area end  -->



        <script>
            document.addEventListener("DOMContentLoaded", function() {

                const buttons = document.querySelectorAll(".newsletter-btn");
                const items = document.querySelectorAll(".grid-item");
                const grids = document.querySelectorAll(".courses .row.grid");

                buttons.forEach(btn => {
                    btn.addEventListener("click", function() {

                        // active button UI
                        buttons.forEach(b => b.classList.remove("active"));
                        this.classList.add("active");

                        const filter = this.dataset.filter;

                        // ✔ FILTER CARDS
                        items.forEach(item => {

                            if (filter === "*") {
                                item.style.display = "block";
                            } else if (item.classList.contains(filter.replace('.', ''))) {
                                item.style.display = "block";
                            } else {
                                item.style.display = "none";
                            }

                        });


                        grids.forEach(grid => {

                            const heading = grid.previousElementSibling;
                            const visibleItems = grid.querySelectorAll(
                                ".grid-item:not([style*='display: none'])");

                            if (visibleItems.length === 0) {
                                grid.style.display = "none";
                                if (heading) heading.style.display = "none";
                            } else {
                                grid.style.display = "flex";
                                if (heading) heading.style.display = "block";
                            }

                        });

                    });
                });

            });


            document.getElementById("mobileFilter").addEventListener("change", function() {

                const filter = this.value;

                const items = document.querySelectorAll(".grid-item");
                const grids = document.querySelectorAll(".courses .row.grid");

                // FILTER ITEMS
                items.forEach(item => {

                    if (filter === "*") {
                        item.style.display = "block";
                    } else if (item.classList.contains(filter.replace('.', ''))) {
                        item.style.display = "block";
                    } else {
                        item.style.display = "none";
                    }

                });

                // SHOW/HIDE SECTIONS
                grids.forEach(grid => {

                    const heading = grid.previousElementSibling;
                    const visibleItems = grid.querySelectorAll(".grid-item:not([style*='display: none'])");

                    if (visibleItems.length === 0) {
                        grid.style.display = "none";
                        if (heading) heading.style.display = "none";
                    } else {
                        grid.style.display = "flex";
                        if (heading) heading.style.display = "block";
                    }

                });

            });


            const select = document.getElementById("mobileFilter");
            const wrapper = document.querySelector(".mobile-filter");

            let isOpen = false;


            select.addEventListener("mousedown", function() {
                isOpen = true;
                wrapper.classList.add("open");
            });


            select.addEventListener("change", function() {
                isOpen = false;
                wrapper.classList.remove("open");
            });


            document.addEventListener("click", function(e) {
                if (!wrapper.contains(e.target)) {
                    isOpen = false;
                    wrapper.classList.remove("open");
                }
            });


            document.addEventListener("keydown", function(e) {
                if (e.key === "Escape") {
                    isOpen = false;
                    wrapper.classList.remove("open");
                }
            });
        </script>
    @endsection
