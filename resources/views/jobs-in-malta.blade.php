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
        <section class="breadcrumb bg_img ul_li" data-background="assets/img/bg/breadcrumb_bg.webp">
            <div class="container">
                <div class="breadcrumb__content text-center">
                    <h2 class="breadcrumb__title">Jobs in Malta</h2>
                    <p class="breadcrumb__desc">
                    </p>
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->
         <section class="about hs-about pb-115 pos-rel">
            <div class="container">

                <div class="row align-items-center pt-100">
                    <div class="col-lg-6">
                        <div class="hs-about_left mt-20">
                            <div class="about-img wow skewIn" style="visibility: visible;">
                                <img src="assets/img/about/about-img02.webp" alt="Jobs in Malta guide at Ascencia Malta">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hs-about-right ml-70 mt-20 wow fadeInLeft" data-wow-delay="200ms" data-wow-duration=".6s" style="visibility: visible; animation-duration: 0.6s; animation-delay: 200ms; animation-name: fadeInLeft;">
                            <div class="section-title mb-20">
                                <h2 class="title">Jobs in Malta</h2>
                                <p class="hs-content mt-25">Are you thinking of an English course and a job in Malta? If you want to study English in Malta, you will need to have an adequate budget, as all courses will have to be fully paid up before your arrival.
                        </p>
                            </div>
                            <ul class="xb-item--list list-unstyled">
                                <li>Wide range of part-time and full-time job opportunities for students</li>
                                <li>Growing industries offering real-world experience and career exposure</li>
                                <li>Strong demand for English-speaking students across multiple sectors</li>
                                <!-- <li>Excellent pathways to long-term careers with competitive salaries</li> -->
                            </ul>

                        </div>
                    </div>
                </div>
            </div>
         </section>



        <section class="cta">
            <div class="cta-wrapper bg_img pt-115 pb-50" data-background="assets/img/cta/cta-bg.jpg" style="background-image: url(&quot;assets/img/cta/cta-bg.jpg&quot;);">
                <div class="container">
                    <div class="xb-cta-wrap z-1 pos-rel">
                        <div class="section-title mb-40">
                            <!-- <span class="sub-title">Let's Get Started</span>    -->
                            <h2 class="title mb-35">Jobs for Students</h2>
                            <p class="cta-content">It’s possible, if you want, to cushion the costs with a part-time job, for example, on afternoons or evenings. This will usually help you speak English even after classes. You can find a part-time job at any time of the year; from March to October, the chances are higher because of the high season. If you are thinking about a catering industry job, you usually don’t need a curriculum; it’s enough in 90% of cases to enter and propose yourself.
                            </p>
                            <p class="cta-content  pt-20">There are over 600 restaurants, pubs, and ice cream parlours in Malta and nearly 200 hotels. So if you’re preparing a curriculum, it’s better to make it short, obviously in English and not necessarily in a European format: it’s not very widespread in Malta.</p>
                            <p class="cta-content pt-20">Better to include a Maltese phone number: buy a phone card as soon as you get to Malta; otherwise, few employers will be willing to call you.</p>
                             <p class="cta-content pt-20">Finding part-time work in your country is almost impossible. You will not find all job offers on the internet, and above all, no employer will be interested in your “desire to work” if you are not already in Malta and don’t already have accommodation. The part-time pay for students is quite low, typically around 6 Euro per hour. With a part-time of 5 hours a day, your salary will be, for example, 30 Euros per day.</p>
                              <p class="cta-content">In a month, you will be able to cushion your course costs by around 600 Euro. Then, depending on your skills, you can search and find jobs in many different sectors with higher pay. Nevertheless, it’s indispensable to be in Malta before looking for a job.</p>

                        </div>
                        <!-- <div class="cta-btn btns justify-content-center ul_li">
                            <a class="thm-btn thm-btn--white" href="courses.html">find the right program
                                <span><img src="assets/img/icon/book.svg" alt=""></span>
                            </a>
                            <a class="thm-btn thm-btn--white" href="contact.html">start you application
                                <span><img src="assets/img/icon/learning.png" alt=""></span>
                            </a>
                            <a class="thm-btn thm-btn--white" href="contact.html">request information
                                <span><img src="assets/img/icon/warning.png" alt=""></span>
                            </a>
                        </div> -->
                    </div>
                </div>
            </div>
         </section>

        <section class="cta pos-rel bg_img z-1 pt-120 pb-120 mb-none-55">
            <div class="hs-cta_bg bg_img" ></div>
            <div class="container">
                <div class="hs-cta-inner pb-50">
                    <div class="section-title mb-50">
                        <span class="sub-title">The Labor Market</span>
                        <h1 class="title">About employment in Malta</h1>
                    </div>
                    <!-- <ul class="xb-item--list list-unstyled ul_li">
                        <li><span><img src="assets/img/icon/Check-icon.svg" alt=""></span>Opportunities to socialise</li>
                        <li><span><img src="assets/img/icon/Check-icon.svg" alt=""></span>A flexible school</li>
                        <li><span><img src="assets/img/icon/Check-icon.svg" alt=""></span>Teacher-led education</li>
                    </ul> -->
                    <div class="">
                        <p class="xb-item--content">Malta is one of Europe’s countries with the lowest unemployment rate, just after Germany and Austria, and the lowest unemployment rate in the Mediterranean.

                        </p>
                         <p class="xb-item--content pt-20">Contrary to what you think, Malta doesn’t only live in tourism but also in other areas.

                        </p>
                           <p class="xb-item--content pt-20">There are, in fact, areas that represent the towing of the whole economy of the country: in addition to tourism and related services such as catering, also financial engineering, e-gaming, transport, pharmaceuticals, The ICT sector, the maritime sector, the training sector, the wholesale trade sector and closely related to import-export, the industrial and handicraft sector, the real estate sales and construction sector, the Naval, air and intermodal transport.

                        </p>
                           <p class="xb-item--content pt-20">Many of these sectors have developed thanks to strong incentives that attract foreign investments. As a result, labor costs are, in fact, lower than in many Eurozone countries, tax incentives are high, plus the political and economic stability is one of the best in Europe.
                        </p>
                           <p class="xb-item--content pt-20">Foreign companies based in Malta are numerous, so there are numerous employees in every sector and many States working in Malta.

                        </p>
                           <p class="xb-item--content pt-20">Over 30 private employment agencies and companies deal with selecting staff worldwide for companies based in Malta. The agencies select very “skilled” profiles, which means that for jobs that don’t require special skills, you will not need to turn to job agencies to find employment.

                        </p>
                           <p class="xb-item--content pt-20">However, if your professional profile is high-level and your English language knowledge is high, you can find high-profile jobs and get paid very well, thanks to the job agencies.

                        </p>
                           <p class="xb-item--content pt-20">Another way to find work is to enroll at Jobs Plus, the employment and job placement office. Working in Malta for high-level profiles means finding opportunities for professional growth, good salaries and contracts for an indefinite period from the first moment.

                        </p>

                    </div>
                    <!-- <div class="hs-btn mt-30">
                        <a class="thm-btn thm-btn--two" href="contact.html">apply now
                            <span><img src="assets/img/icon/learning01.png" alt=""></span>
                        </a>
                    </div> -->
                </div>
            </div>
            <div class="hs-cta_shape">
                <div class="shape"><img src="assets/img/cta/cta-bg01.png" alt=""></div>
            </div>
         </section>



    </main>
    <!-- main area end  -->




       @endsection
