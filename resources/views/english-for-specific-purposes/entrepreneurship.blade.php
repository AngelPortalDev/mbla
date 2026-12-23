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
           <div class="loader-icon"><img src="{{ asset('/assets/img/logo/preloader.png') }}" alt="preloader"></div>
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
        <section class="breadcrumb bg_img ul_li" data-background="/assets/img/bg/breadcrumb_bg.webp">
            <div class="container">
                <div class="breadcrumb__content text-center">
                    <!-- <h2 class="breadcrumb__title_2">{{ $courseTitle ?? 'English for Entrepreneurship' }}</h2> -->
                    <h1 class="breadcrumb__title_h1">English for Entrepreneurship</h1>
                    <!-- <p class="breadcrumb__desc">English for Entrepreneurship</p> -->
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- course single start -->
        <section class="course-single pt-120 pb-30">
            <div class="container">
                <div class="course-single-image">
                    <img src="/assets/img/course/EL12-B.webp" alt="English for Entrepreneurship at Ascencia Malta">
                </div>
                <div class="row flex-row-reverse mt-none-30">
                    <div class="col-lg-4 mt-30">
                        <div class="course-sidebar">
                            <!-- <div class="course-sidebar__video pos-rel">
                                <img src="/assets/img/course/course_single2.jpg" alt="">
                                <a class="btn-video btn-video-center popup-video" href="https://www.youtube.com/watch?v=cRXm1p-CNyk"><i class="fas fa-play"></i></a>
                            </div> -->
                            <h3 class="course-sidebar__title">Course Includes:</h3>
                            <ul class="course-sidebar__list list-border-none list-unstyled">
                                <!-- <li> - - ---<div><span><img src="/assets/img/icon/ci_01.svg" alt=""></span>Price:<span class="price">$120</span></div></li> -->
                                <!-- <li><div><span><img src="/assets/img/icon/ci_02.svg" alt=""></span>Intakes:<span class="ml-10">Monthly</span></div></li> -->
                                <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Intakes:</span><span>Weekly</span></li>
                                <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Duration:</span><span>12 Weeks</span></li>
                                <!-- <li><span><img src="/assets/img/icon/ci_04.svg" alt="">ECTS:</span><span>NA</span></li> -->
                                <li><span><img src="/assets/img/icon/ci_05.svg" alt="">Mode:</span><span>Face to Face</span></li>
                                <li><span><img src="/assets/img/icon/ci_06.svg" alt="">Language:</span><span>English</span></li>
                                <li><span><img src="/assets/img/icon/ci_07.svg" alt="">Level:</span><span>Beginner to Advanced</span></li>
                                <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Fees :</span><span>€2,590</span></li>
                                <!-- <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Non-EU Students Fees :</span><span>€2,590</span></li> -->
                            </ul>
                            <div class="sidebar-btn mt-35">
                               <a class="thm-btn" href="{{ url('enrol-form') }}" target="_blank" style="color:#ffffff">Enrol Now
                                </a>
                            </div>
                            <div class="course-sidebar__social-wrap ul_li mt-25">
                                <h4>Share on : </h4>
                                <ul class="course-sidebar__social ul_li">
                              <li><a href="https://www.facebook.com/ascenciamalta" target="_blank"><i class="fab fa-facebook-f"></i></a></li>     
                         <li><a href="https://www.instagram.com/ascenciamalta" target="_blank"><i class="fab fa-instagram"></i></a></li>
                         <li><a href="https://www.linkedin.com/school/ascencia-malta" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                         <li><a href="https://www.youtube.com/@ascenciamalta" target="_blank"><i class="fab fa-youtube"></i></a></li>
                         <li> <a href="https://www.tiktok.com/@ascenciamalta" target="_blank">
                         <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                         <path d="M19.589 6.686a4.793 4.793 0 0 1-3.77-4.21h-3.357v13.458a2.886 2.886 0 1 1-2.886-2.886c.268 0 .526.038.772.104V9.75a6.243 6.243 0 0 0-.772-.048A6.243 6.243 0 1 0 15.82 16.0V8.937a8.143 8.143 0 0 0 4.769 1.548V6.686z"/></svg></a>
                         </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 mt-30">
                        <div class="course-single-content mt-25">
                            {{--<div class="course-meta mt-none-30 ul_li mb-35">
                                <div class="course-meta-item mt-30">
                                    <div class="course-meta-author ul_li">
                                        <div class="xb-item--avatar">
                                            <img src="/assets/img/course/avatar.png" alt="">
                                        </div>
                                        <div class="xb-item--holder">
                                            <span class="xb-item--title">Teacher</span>
                                            <h3 class="xb-item--desig">David Martinez</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="course-meta-item mt-30">
                                    <span class="xb-item--title">Category</span>
                                    <h3 class="xb-item--desig">English Language</h3>
                                </div>
                                <div class="course-meta-item mt-30">
                                    <span class="xb-item--title">Review</span>
                                    <ul class="xb-star ul_li">
                                        <li> <i class="fas fa-star"></i></li>
                                        <li> <i class="fas fa-star"></i></li>
                                        <li> <i class="fas fa-star"></i></li>
                                        <li> <i class="fas fa-star"></i></li>
                                        <li> <i class="fas fa-star"></i></li>
                                    </ul>
                                </div>
                            </div>--}}
                            <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>

                            <!-- <h4>Course Description</h4> -->
                            
                            <p class="course-meta-item mt-20">Are you a business-minded, innovation-focused learner with ambitions to create or
grow your own venture? Our English for Entrepreneurship course is designed to help
you do just that, by developing both your entrepreneurial mindset and your English
skills for business. Over 12 weeks, you will explore what it means to be an
entrepreneur, from understanding entrepreneurial roles and characteristics to
generating and refining your own business ideas. You will work with topics such as
leadership, creativity, problem-solving, market analysis, and product or service
development, while building the language you need to discuss opportunities, risks,
and growth strategies in English. Through hands-on activities, real-world case
studies, and collaborative projects, you will practise pitching ideas, discussing
failures and resilience, and learning from successful entrepreneurs as well as from
your peers. By the end of the course, you will be better equipped to communicate
your ideas clearly, participate in entrepreneurial discussions and networking, and
continue your journey with a toolkit of resources for further self-study and business
development</p>
                        </div>
                    </div>
                </div>
      
                </div>
        </section>
   
    </main>
    <!-- main area end  -->

</div>

@endsection

