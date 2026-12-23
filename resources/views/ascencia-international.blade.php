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
                        <h1 class="breadcrumb__title">About us</h1>
                        <p class="breadcrumb__desc">We are eager to give you the best education</p>
                    </div>
                </div>
            </section>
            <!-- breadcrumb end -->
            <section class="about pt-100 pb-120 pos-rel">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4 mt-20">
                        <div class="xb-feature_wrap pos-rel ul_li">
                            <div class="xb-item--icon">
                                <img src="assets/img/icon/about-icon01.png" alt="">
                            </div>
                            <div class="xb-item--holder">
                                <h3 class="xb-item--title">Academic Resources</h3>
                                <span class="xb-item--content">We offers essential resources.</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mt-20">
                        <div class="xb-feature_wrap pos-rel ul_li">
                            <div class="xb-item--icon">
                                <img src="assets/img/icon/about-icon02.png" alt="">
                            </div>
                            <div class="xb-item--holder">
                                <h3 class="xb-item--title">Aid &amp; Scholarships</h3>
                                <span class="xb-item--content">Financial Aid &amp; Scholarships.</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mt-20">
                        <div class="xb-feature_wrap pos-rel ul_li">
                            <div class="xb-item--icon">
                                <img src="assets/img/icon/about-icon03.png" alt="">
                            </div>
                            <div class="xb-item--holder">
                                <h3 class="xb-item--title">Your Coaching teacher</h3>
                                <span class="xb-item--content">Our teacher is committed success.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section-title about-sec-title mb-60 pt-115 wow fadeInUp" data-wow-delay="0ms" data-wow-duration=".6s" style="visibility: visible; animation-duration: 0.6s; animation-delay: 0ms; animation-name: fadeInUp;">
                    <span class="sub-title">Our academics supports</span>
                    <h1 class="title">Founded in 2023, Ascencia International is a global leader in education, committed to quality, innovation, and sustainability, we continue of learning.</h1>
                </div>
                <div class="row align-items-center mt-none-30">
                    <div class="col-lg-6 mt-30">
                        <div class="xb-about_left wow fadeInLeft" data-wow-delay="100ms" data-wow-duration=".6s" style="visibility: visible; animation-duration: 0.6s; animation-delay: 100ms; animation-name: fadeInLeft;">
                            <video width="100%" height="100%" loop="" muted="" playsinline="" autoplay="" poster="assets/img/about/about-img01.jpg">
                            <source src="https://html.xpressbuddy.com/edubost/about_video.mp4" type="video/mp4">
                        </video>                        
                        </div>
                    </div>
                    <div class="col-lg-6 mt-30">
                        <div class="xb-about-right ml-40 wow fadeInRight" data-wow-delay="200ms" data-wow-duration=".6s" style="visibility: visible; animation-duration: 0.6s; animation-delay: 200ms; animation-name: fadeInRight;">
                            <h4 class="xb-item--title mb-15">Innovation and Creativity</h4>
                            <p class="xb-item--content">At Ascencia International, innovation and creativity are at the heart ofeducational philosophy. We strive to foster an environment where students encouraged to think outside the box, explore new ideas, and push the boundaries of conventional learning. Our programs are designed to inspire originality and critical thinking, equipping students with the skills to innovate and create in their chosen fields, Through hands-on projects.</p><br>
                            <p class="xb-item--content">At Ascencia International, innovation and creativity are at the heart ofeducational philosophy. We strive to foster an environment where students encouraged to think outside the box, explore new ideas, and push the boundaries of conventional learning.</p>
                           
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-shape">
                <img src="assets/img/shape/about-shape.png" alt="">
            </div>
         </section>

            <!-- mission vision start -->

            <section class="admission pt-60 pb-120" data-background="assets/img/bg/vm_bg.jpg">
                <div class="container">
                    <div class="row justify-content-center pb-30">
                        <div class="col-lg-8">
                            <div class="section-title text-center">
                                <h2 class="title mb-15">Our Core Value</h2>
                                <p>Ascencia International's commitment to Quality Education is rooted in Diversity</p>
                            </div>
                        </div>
                    </div>
                    <div class="row align-items-center mt-none-30">
                        <div class="col-xl-6 mt-30">
                            <div class="admission-iconbox-item ul_li">
                                <div class="xb-item--icon">
                                    <img src="assets/img/icon/am_02.svg" alt="Graduation Cap Icon / Logo">
                                </div>
                                <div class="xb-item--holder">
                                    <h3 class="xb-item--title">Course diversity:</h3>
                                    <p class="xb-item--content">We offer a diverse range of accredited courses, making us
                                        one of the leading schools in the sector.</p>
                                </div>
                            </div>
                            <div class="admission-iconbox-item ul_li">
                                <div class="xb-item--icon">
                                    <img src="assets/img/icon/am_02.svg" alt="">
                                </div>
                                <div class="xb-item--holder">
                                    <h3 class="xb-item--title">Student diversity:</h3>
                                    <p class="xb-item--content">Our broad course portfolio attracts students from all over
                                        the world, bringing together people from many different backgrounds and walks of
                                        life.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 mt-30">

                            <div class="admission-iconbox-item ul_li">
                                <div class="xb-item--icon">
                                    <img src="assets/img/icon/am_02.svg" alt="">
                                </div>
                                <div class="xb-item--holder">
                                    <h3 class="xb-item--title">Team diversity:</h3>
                                    <p class="xb-item--content">Our team is wonderfully multicultural, helping us better
                                        understand and support our student body.</p>
                                </div>
                            </div>
                            <div class="admission-iconbox-item ul_li">
                                <div class="xb-item--icon">
                                    <img src="assets/img/icon/am_02.svg" alt="">
                                </div>
                                <div class="xb-item--holder">
                                    <h3 class="xb-item--title">Diverse educational approach:</h3>
                                    <p class="xb-item--content">We believe learning happens in many different ways, from
                                        engaging classroom discussions to hands-on experience and in-company visits,
                                        creating a rich and rewarding educational experience.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
    </div>
    </section>

    <!-- mission vision end -->

   
    <!-- fanfact section end  -->
    <!-- <section class="mission-vission z-1 pos-rel pt-110">
                                <div class="mission-vission-bg" data-background="assets/img/bg/vm_bg.jpg"></div>
                                <div class="container">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-8">
                                            <div class="section-title text-center mb-65">
                                                <h2 class="title mb-15">our mission and vision</h2>
                                                <p>EduFord University's mission & vision is to empower students with a transformative education that fosters academic excellence, innovation, and social responsibility. We aim to create an inclusive environment where students develop critical thinking and prepare for impactful societal roles.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-none-30">
                                        <div class="col-lg-6 mt-30">
                                            <div class="mission-vission-item">
                                                <h3 class="xb-item--title">Our Mission</h3>
                                                <p class="xb-item--content">EduFord University empowers students through transformative education, promoting excellence, innovation, and societal impact.</p>
                                                <h4 class="xb-item--subtitle">With edubost, you can:</h4>
                                                <ul class="xb-item--list list-unstyled">
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Connect with communities through service.</li>
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Advance through cutting-edge research.</li>
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Encourage continuous learning and adaptability.</li>
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Deliver a challenging education.</li>
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Support critical thinking and leadership.</li>
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Foster an inclusive, equitable environment.</li>
                                                </ul>
                                                <div class="xb-item--shape">
                                                    <div class="shape shape--1">
                                                        <img src="assets/img/shape/vm_shape1.png" alt="">
                                                    </div>
                                                    <div class="shape shape--2">
                                                        <img src="assets/img/shape/vm_shape2.png" alt="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mt-30">
                                            <div class="mission-vission-item">
                                                <h3 class="xb-item--title">Our Vision</h3>
                                                <p class="xb-item--content">EduFord University's vision is to lead globally in education, driving innovation and preparing students for success in a dynamic.</p>
                                                <h4 class="xb-item--subtitle">With edubost, you can:</h4>
                                                <ul class="xb-item--list list-unstyled">
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Lead in global education and research.</li>
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Embrace new teaching methods.</li>
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Champion sustainability efforts.</li>
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Prepare students for a diverse world.</li>
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Build strong collaborations.</li>
                                                    <li><span><img src="assets/img/icon/check.svg" alt=""></span>Equip students for a changing world.</li>
                                                </ul>
                                                <div class="xb-item--shape">
                                                    <div class="shape shape--1">
                                                        <img src="assets/img/shape/vm_shape1.png" alt="">
                                                    </div>
                                                    <div class="shape shape--2">
                                                        <img src="assets/img/shape/vm_shape2.png" alt="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section> -->
    <!-- team start -->
    <section class="team pt-120 pb-120" data-bg-color="#F1F1E9">
        <div class="container">
            <div class="program-top pos-rel">
                <div class="section-title mb-60">
                    <span class="sub-title">Partner Institutions</span>
                    <p>We are proud to be partnered with the following institutions!</p>
                </div>
                <div class="clg-testimonial-carousel">
                    <div class="xb-arrow xb-program-prev"><img src="assets/img/icon/left-arrrow.png" alt="">
                    </div>
                    <div class="xb-arrow xb-program-next"><img src="assets/img/icon/right-arrow01.png" alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="team-slider" style="overflow: hidden;">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="team-item">
                        <div class="xb-item--img pos-rel">
                            <img src="assets/img/team/team_01.webp" alt="Amity University Logo">

                        </div>


                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-item">
                        <div class="xb-item--img pos-rel">
                            <img src="assets/img/team/team_02.webp" alt="Jaipuria Institute of Management Logo">

                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-item">
                        <div class="xb-item--img pos-rel">
                            <img src="assets/img/team/team_03.webp" alt="Poddar Group of Institutions Logo">

                        </div>


                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-item">
                        <div class="xb-item--img pos-rel">
                            <img src="assets/img/team/team_04.webp" alt="Rajagiri Centre for Business Studies Logo">

                        </div>


                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-item">
                        <div class="xb-item--img pos-rel">
                            <img src="assets/img/team/team_05.webp" alt="Nirmala College of Arts & Science">

                        </div>


                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-item">
                        <div class="xb-item--img pos-rel">
                            <img src="assets/img/team/team_06.webp" alt="Graphic Era Deemed to be University Logo">

                        </div>


                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-item">
                        <div class="xb-item--img pos-rel">
                            <img src="assets/img/team/team_07.webp" alt="Auro University Logo">

                        </div>


                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="team-item">
                        <div class="xb-item--img pos-rel">
                            <img src="assets/img/team/team_08.webp" alt="Parul University Logo">

                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- team end -->


    </main>
@endsection
