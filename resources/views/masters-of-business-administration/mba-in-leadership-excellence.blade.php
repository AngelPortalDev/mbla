@extends('layouts.app')
@push('page-css')
    <style>
        #tableformate table {
            width: 100%;
            border-collapse: collapse;
        }

        #tableformate thead tr {
            background: #f5f5f5;
        }

        #tableformate th {
            padding: 10px 14px;
            text-align: left;
            font-weight: 500;
            color: #666;
            border-bottom: 1px solid #e0e0e0;
        }

        #tableformate td {
            padding: 9px 14px;
            border-bottom: 1px solid #e0e0e0;
            color: #111;
            vertical-align: middle;
        }

        #tableformate tr:last-child td {
            border-bottom: none;
        }

        #tableformate tr:hover td {
            background: #fafafa;
        }

        #tableformate .ects {
            font-weight: 500;
            text-align: center;
        }

        #tableformateth:last-child {
            text-align: center;
        }

        .wrapper-table {
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            overflow: hidden;
        }

        .programme-overview-table th,
        .programme-overview-table td {
            background-color: rgb(241, 241, 233) !important;
            font-size: 14px;
        }
    </style>
@endpush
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
                         <h1 class="breadcrumb__title_h1">Masters of Business Administration (MBA) in Leadership
                                    Excellence</h1>
                        <!-- <p class="breadcrumb__title_p">Courses details</p> -->
                        <!-- <p class="breadcrumb__desc">Explore Our Comprehensive Programme</p> -->
                    </div>
                </div>
            </section>
            <!-- breadcrumb end -->

            <!-- course single start -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <img src="/assets/img/course/MBA-B.webp" alt="participating in a business strategy meeting at Ascencia Malta">
                    </div>
                    <div class="row flex-row-reverse mt-none-30">
                        <div class="col-lg-4 mt-30">
                            <div class="course-sidebar" style="margin-bottom: 15px;">
                                <!-- <div class="course-sidebar__video pos-rel">
                                                                                                <img src="/assets/img/course/course_single2.jpg" alt="">
                                                                                                <a class="btn-video btn-video-center popup-video" href="https://www.youtube.com/watch?v=cRXm1p-CNyk"><i class="fas fa-play"></i></a>
                                                                                            </div> -->
                                <h3 class="course-sidebar__title">Programme Includes:</h3>
                                <ul class="course-sidebar__list list-border-none list-unstyled">
                                    <!-- <li><div><span><img src="/assets/img/icon/ci_01.svg" alt=""></span>Price:<span class="price">$120</span></div></li> -->
                                    <li><span><img src="/assets/img/icon/ci_02.svg" alt="">Intakes:</span><span>Jan
                                            /Apr /Jul /Oct</span>
                                    </li>
                                    <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Duration:</span><span>18
                                            Months</span></li>
                                    <li><span><img src="/assets/img/icon/ci_04.svg" alt="">ECTS:</span><span>90
                                            credits</span></li>
                                    <li><span><img src="/assets/img/icon/ci_05.svg"
                                                alt="">Mode:</span><span>Face-to-face</span></li>
                                    <li><span><img src="/assets/img/icon/ci_06.svg"
                                                alt="">Language:</span><span>English</span></li>
                                    <li><span><img src="/assets/img/icon/ci_07.svg" alt="">MQF Level / EQF Level
                                            :</span><span>Level 7</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">EU Students Fees
                                            :</span><span>€5,000</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Non-EU Students Fees
                                            :</span><span>€11,000</span></li>
                                </ul>
                                <div class="sidebar-btn mt-35">
                                    <a class="thm-btn" href="{{ url('enrol-form') }}" target="_blank"
                                        style="color:#ffffff">Enrol Now
                                    </a>
                                </div>
                                <div class="course-sidebar__social-wrap ul_li mt-25">
                                    <h4>Share on : </h4>
                                    <ul class="course-sidebar__social ul_li">
                                        <li><a href="https://www.facebook.com/ascenciamalta" target="_blank"><i
                                                    class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="https://www.instagram.com/ascenciamalta" target="_blank"><i
                                                    class="fab fa-instagram"></i></a></li>
                                        <li><a href="https://www.linkedin.com/school/ascencia-malta" target="_blank"><i
                                                    class="fab fa-linkedin-in"></i></a></li>
                                        <li><a href="https://www.youtube.com/@ascenciamalta" target="_blank"><i
                                                    class="fab fa-youtube"></i></a></li>
                                        <li> <a href="https://www.tiktok.com/@ascenciamalta" target="_blank">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                                    <path
                                                        d="M19.589 6.686a4.793 4.793 0 0 1-3.77-4.21h-3.357v13.458a2.886 2.886 0 1 1-2.886-2.886c.268 0 .526.038.772.104V9.75a6.243 6.243 0 0 0-.772-.048A6.243 6.243 0 1 0 15.82 16.0V8.937a8.143 8.143 0 0 0 4.769 1.548V6.686z" />
                                                </svg></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 mt-30">
                            <div class="course-single-content mt-25">
                                {{-- <div class="course-meta mt-none-30 ul_li mb-35">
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
                                    <h3 class="xb-item--desig">Management</h3>
                                </div>
                                <div class="course-meta-item mt-30">
                                    <span class="xb-item--title">Review</span>
                                    <ul class="xb-star ul_li">
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                    </ul>
                                </div>
                            </div> --}}
                                <!-- <h1 class="course-single-content_h1">Masters of Business Administration (MBA) in Leadership
                                    Excellence</h1> -->
                                     <div class="course-meta-item mt-30">
                                        <h2 class="course-single-content_h1 text-start">Programme Overview</h2>
                                    </div>
                                <p>The Master of Business Administration (MBA) programme in Leadership Excellence is
                                    designed to provide leaders of today and tomorrow with the skills, knowledge, and
                                    mindset
                                    required to navigate the challenges of an ever-increasing change-driven business
                                    landscape. This programme prepares individuals to excel in significant roles within
                                    organisations and to make strategic decisions that drive success at the individual, team
                                    and
                                    enterprise level. It provides the students with a deep focus on leadership development,
                                    exploring various dimensions of leadership, and is designed to enable students to expand
                                    their business knowledge, develop their analytical and critical thinking skills and
                                    refine their
                                    communication abilities. It delivers a solid foundation in the principles of effective
                                    leadership,
                                    as well as the practical tools and techniques necessary to inspire and guide diverse
                                    teams
                                    towards success.</p>
                                <p> Students will be provided with a comprehensive understanding of leadership principles,
                                    leadership styles, communication techniques and organisational dynamics. In addition,
                                    the
                                    programme is highly practical and offers a holistic approach to professional
                                    development.
                                    Students learn strategies to enhance their personal efficiency and effectiveness,
                                    ensuring
                                    they can manage their
                                    time and resources optimally. Students will also explore various
                                    technological solutions for facilitating and/or automating business processes across
                                    organisational functions. </p>
                                <!-- <h3 class="mt-60">What You'll Learn From This Course</h3>
                                                                                            <p>This course equips you with essential skills in strategic decision-making, leadership, and innovation. You’ll learn to navigate global markets, manage organizational change, and solve complex business challenges. Additionally, you'll enhance your communication.</p>
                                                                                            <h3>What You'll Learn From This Course</h3>
                                                                                            <p>This course equips you with essential skills in strategic decision-making, leadership, and innovation. You’ll learn to navigate global markets, manage organizational change, and solve complex business challenges. Additionally, you'll enhance your communication.</p>
                                                                                            <ul class="xb-list list-unstyled mb-55">
                                                                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Make impactful decisions that drive success.</li>
                                                                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Lead diverse teams and enhance performance.</li>
                                                                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Cultivate and implement innovative ideas.</li>
                                                                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Navigate global markets and cultural dynamics.</li>
                                                                                            </ul> -->


                                <!-- <h3>Your Instructors</h3>
                                                                                            <div class="admin-info ul_li mb-65">
                                                                                                <div class="xb-item--avatar">
                                                                                                    <img src="/assets/img/course/avatar2.jpg" alt="">
                                                                                                </div>
                                                                                                <div class="xb-item--holder">
                                                                                                    <h3 class="xb-item--name">david martinez</h3>
                                                                                                    <span class="xb-item--desig">Management Instructor</span>
                                                                                                    <ul class="xb-item--meta ul_li">
                                                                                                        <li><i class="fas fa-star"></i>4.7 Rating</li>
                                                                                                        <li><svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                                                            <path d="M5.61133 7.50075V6.53875C5.61133 5.29725 6.48883 4.79675 7.56133 5.41425L8.39333 5.89525L9.22533 6.37625C10.2978 6.99375 10.2978 8.00775 9.22533 8.62525L8.39333 9.10625L7.56133 9.58725C6.48883 10.2048 5.61133 9.69775 5.61133 8.46275V7.50075Z" stroke="#5C5C54" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                                                                            <path d="M7.5 14C11.0899 14 14 11.0899 14 7.5C14 3.91015 11.0899 1 7.5 1C3.91015 1 1 3.91015 1 7.5C1 11.0899 3.91015 14 7.5 14Z" stroke="#5C5C54" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                                                                                          </svg>58 Courses</li>
                                                                                                        <li><svg width="13" height="15" viewBox="0 0 13 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                                                            <path d="M6.57111 7.5C8.36216 7.5 9.81407 6.04493 9.81407 4.25C9.81407 2.45507 8.36216 1 6.57111 1C4.78006 1 3.32812 2.45507 3.32812 4.25C3.32812 6.04493 4.78006 7.5 6.57111 7.5Z" stroke="#5C5C54" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                                                                                            <path d="M12.1429 14C12.1429 11.4845 9.64577 9.44995 6.57143 9.44995C3.49709 9.44995 1 11.4845 1 14" stroke="#5C5C54" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                                                                                          </svg>45 Student</li>
                                                                                                    </ul>
                                                                                                    <p>With 15 years in business and 10 years of teaching, our instructor excels in strategic planning and leadership.</p>
                                                                                                    <ul class="xb-social ul_li mt-30">
                                                                                                        <li><a href="#!"><i class="fab fa-facebook-f"></i></a></li>
                                                                                                        <li><a href="#!"><i class="fab fa-linkedin-in"></i></a></li>
                                                                                                        <li><a href="#!"><i class="fab fa-pinterest-p"></i></a></li>
                                                                                                        <li><a href="#!"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                                                            <path d="M9.52217 6.77491L15.4785 0H14.0671L8.89516 5.88256L4.76437 0H0L6.24656 8.89547L0 16H1.41155L6.87321 9.78782L11.2356 16H16L9.52183 6.77491H9.52217ZM7.58887 8.97384L6.95596 8.08805L1.92015 1.03974H4.0882L8.15216 6.72795L8.78507 7.61374L14.0677 15.0075H11.8997L7.58887 8.97418V8.97384Z" fill="#161A2C" />
                                                                                                          </svg></a></li>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div> -->
                                <!-- <h3>Ratings & Reviews</h3>
                                                                                            <div class="course-review-info ul_li">
                                                                                                <div class="xb-item--review">
                                                                                                    <h2 class="xb-item--review-number">4.8</h2>
                                                                                                    <ul class="xb-star ul_li_center">
                                                                                                        <li><i class="fas fa-star"></i></li>
                                                                                                        <li><i class="fas fa-star"></i></li>
                                                                                                        <li><i class="fas fa-star"></i></li>
                                                                                                        <li><i class="fas fa-star"></i></li>
                                                                                                        <li><i class="fas fa-star"></i></li>
                                                                                                    </ul>
                                                                                                    <span class="xb-item--rating-text">1 rating</span>
                                                                                                </div>
                                                                                                <div class="xb-item--progress">
                                                                                                    <div class="xb-item--progress-item">
                                                                                                        <div class="xb-item--rating ul_li">
                                                                                                            <span>5</span>
                                                                                                            <i class="fas fa-star"></i>
                                                                                                        </div>
                                                                                                        <div class="progress" role="progressbar" aria-label="Example with label" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100">
                                                                                                            <div class="progress-bar" style="width: 95%"><span>25%</span></div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="xb-item--progress-item">
                                                                                                        <div class="xb-item--rating ul_li">
                                                                                                            <span>4</span>
                                                                                                            <i class="fas fa-star"></i>
                                                                                                        </div>
                                                                                                        <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="26" aria-valuemin="0" aria-valuemax="100">
                                                                                                            <div class="progress-bar" style="width: 26%"><span>26%</span></div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="xb-item--progress-item">
                                                                                                        <div class="xb-item--rating ul_li">
                                                                                                            <span>3</span>
                                                                                                            <i class="fas fa-star"></i>
                                                                                                        </div>
                                                                                                        <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100">
                                                                                                            <div class="progress-bar" style="width: 15%"><span>15%</span></div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="xb-item--progress-item">
                                                                                                        <div class="xb-item--rating ul_li">
                                                                                                            <span>2</span>
                                                                                                            <i class="fas fa-star-half-alt"></i>
                                                                                                        </div>
                                                                                                        <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="7" aria-valuemin="0" aria-valuemax="100">
                                                                                                            <div class="progress-bar" style="width: 7%"><span>7%</span></div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="xb-item--progress-item">
                                                                                                        <div class="xb-item--rating ul_li">
                                                                                                            <span>1</span>
                                                                                                            <i class="fas fa-star-half-alt"></i>
                                                                                                        </div>
                                                                                                        <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="2" aria-valuemin="0" aria-valuemax="100">
                                                                                                            <div class="progress-bar" style="width: 2%"><span>2%</span></div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div> -->
                                <!-- <div class="course-review ul_li mt-70">
                                                                                                <div class="xb-item--avatar">
                                                                                                    <img src="/assets/img/course/avatar3.jpg" alt="">
                                                                                                </div>
                                                                                                <div class="xb-item--holder">
                                                                                                    <div class="ul_li mb-10">
                                                                                                        <h3 class="xb-item--name">Amanda Nicole</h3>
                                                                                                        <ul class="xb-star ul_li">
                                                                                                            <li><i class="fas fa-star"></i></li>
                                                                                                            <li><i class="fas fa-star"></i></li>
                                                                                                            <li><i class="fas fa-star"></i></li>
                                                                                                            <li><i class="fas fa-star"></i></li>
                                                                                                            <li><i class="fas fa-star"></i></li>
                                                                                                        </ul>
                                                                                                    </div>
                                                                                                    <h4 class="xb-item--ttl">“ Outstanding Course ”</h4>
                                                                                                    <p class="xb-item--contact">"An exceptional course that not only deepened my knowledge but also enhanced my professional skills. The instructors were knowledgeable and supportive throughout the journey."</p>
                                                                                                </div>
                                                                                            </div> -->
                            </div>

                        </div>
                        <div class="course-single-content">

                            <p>
                                The Master of Business Administration (MBA) programme in Leadership Excellence is
                                designed to offer a transformative learning experience that prepares students to be
                                effective
                                and ethical leaders in today’s complex and rapidly changing business landscape and equips
                                graduates with the tools and the mindset needed to navigate the challenges and
                                opportunities of the global stage. Upon completion of the programme, graduates will be well-
                                prepared to excel in leadership roles across industries.
                            </p>
                        </div>
                    </div>
                    <!-- <div class="course-bottom mt-85">
                                                                                    <h2>Courses You May Like</h2>
                                                                                    <div class="row">
                                                                                        <div class="col-lg-4 col-md-6 col-sm-6">
                                                                                            <div class="xb-program__wrapper mt-30">
                                                                                                <div class="xb-item--img text-center">
                                                                                                    <a href="#!"><img src="/assets/img/program/pro-img02.png" alt=""></a>
                                                                                                </div>
                                                                                                <div class="xb-item--holder">
                                                                                                    <div class="xb-item--deprt ul_li_between">
                                                                                                        <span class="xb-item--group"># Management</span>
                                                                                                        <div class="xb-item--rating"><span>4.5</span> <img src="/assets/img/icon/rating.png" alt=""></div>
                                                                                                    </div>
                                                                                                    <h2 class="xb-item--title border-effect-2"><a href="#!">MBA in Mechanical Engineering..</a></h2>
                                                                                                    <ul class="xb-item--meta ul_li">
                                                                                                        <li><img src="/assets/img/icon/meta-icon01.png" alt="">250 Seat</li>
                                                                                                        <li><img src="/assets/img/icon/clock.png" alt="">14 Semester</li>
                                                                                                    </ul>
                                                                                                    <div class="xb-item--dep-btn">
                                                                                                        <a href="#!">enrol now</a>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-lg-4 col-md-6 col-sm-6">
                                                                                            <div class="xb-program__wrapper mt-30">
                                                                                                <div class="xb-item--img text-center">
                                                                                                    <a href="#!"><img src="/assets/img/program/pro-img03.png" alt=""></a>
                                                                                                </div>
                                                                                                <div class="xb-item--holder">
                                                                                                    <div class="xb-item--deprt ul_li_between">
                                                                                                        <span class="xb-item--group"># Construction</span>
                                                                                                        <div class="xb-item--rating"><span>5.0</span> <img src="/assets/img/icon/rating.png" alt=""></div>
                                                                                                    </div>
                                                                                                    <h2 class="xb-item--title border-effect-2"><a href="#!">MBA in Management and Strategic..</a></h2>
                                                                                                    <ul class="xb-item--meta ul_li">
                                                                                                        <li><img src="/assets/img/icon/meta-icon01.png" alt="">280 Seat</li>
                                                                                                        <li><img src="/assets/img/icon/clock.png" alt="">14 Semester</li>
                                                                                                    </ul>
                                                                                                    <div class="xb-item--dep-btn">
                                                                                                        <a href="#!">enrol now</a>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-lg-4 col-md-6 col-sm-6">
                                                                                            <div class="xb-program__wrapper mt-30">
                                                                                                <div class="xb-item--img text-center">
                                                                                                    <a href="#!"><img src="/assets/img/program/pro-img04.png" alt=""></a>
                                                                                                </div>
                                                                                                <div class="xb-item--holder">
                                                                                                    <div class="xb-item--deprt ul_li_between">
                                                                                                        <span class="xb-item--group"># Engineering</span>
                                                                                                        <div class="xb-item--rating"><span>5.0</span> <img src="/assets/img/icon/rating.png" alt=""></div>
                                                                                                    </div>
                                                                                                    <h2 class="xb-item--title border-effect-2"><a href="#!">MBA in Real Estate and Urban..</a></h2>
                                                                                                    <ul class="xb-item--meta ul_li">
                                                                                                        <li><img src="/assets/img/icon/meta-icon01.png" alt="">220 Seat</li>
                                                                                                        <li><img src="/assets/img/icon/clock.png" alt="">14 Semester</li>
                                                                                                    </ul>
                                                                                                    <div class="xb-item--dep-btn">
                                                                                                        <a href="#!">enrol now</a>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div> -->
                </div>
            </section>
            <section class="faq pt-115" data-bg-color="#F1F1E9" style="background-color: rgb(241, 241, 233);">
                <div class="container">
                    <!-- <div class="section-title text-center mb-60">
                                                                                    <span class="sub-title">Our academics offerings</span>
                                                                                    <h2 class="title">Tuition &amp; Fees</h2>
                                                                                </div> -->
                    <div class="faq-inner">

                        <ul class="accordion_box clearfix">
                            <li class="accordion block">
                                <div class="acc-btn text-uppercase">
                                    <span class="qus"><img src="/assets/img/icon/faq_01.svg" alt=""></span>
                                    Programme Overview
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body current" style="display: none;">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <div class="table-responsive">
                                                <table class="table table-bordered programme-overview-table"
                                                    style="background-color: rgb(241, 241, 233) !important; font-size: 16px !important;">
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row">Programme Title</th>
                                                            <td>Master of Business Administration (MBA) in Leadership
                                                                Excellence</td>
                                                        </tr>

                                                        <tr>
                                                            <th scope="row">Programme Code</th>
                                                            <td>MBA-LE</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Provider</th>
                                                            <td>Ascencia International</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Licence Number</th>
                                                            <td>2021-018</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Institution Category</th>
                                                            <td>Higher Education Institution</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Type of Course</th>
                                                            <td>Qualification</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">MQF/EQF Level</th>
                                                            <td>7</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Total ECTS</th>
                                                            <td>90</td>
                                                        </tr>

                                                        <tr>
                                                            <th scope="row">Total Learning Hours</th>
                                                            <td>2,250</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Contact Hours</th>
                                                            <td>450</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Supervised Placement/Practice Hours</th>
                                                            <td>65</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Self-Study Hours</th>
                                                            <td>1,073</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Assessment Hours</th>
                                                            <td>662</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Delivery</th>
                                                            <td>Blended Learning (Face-to-Face and Fully Online)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Attendance</th>
                                                            <td>Full-Time and Part-Time</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Full-Time)</th>
                                                            <td>18 Months (72 Weeks)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Part-Time)</th>
                                                            <td>36 Months (144 Weeks)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Target Audience</th>
                                                            <td>Ages 19–65+</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Language of Instruction</th>
                                                            <td>English</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Delivery Address</th>
                                                            <td><strong>Paris Campus :</strong>50 avenue des Champs-Élysées, 75008
                                                                Paris, FRN 1502, Malta
                                                                <!-- <strong>Swieqi Campus :</strong> 88, 90 Triq It-Tiben, Swieqi SWQ 3034, Malta. -->
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Subject Area</th>
                                                            <td>Business and Administration; Management and Leadership</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_02.svg" alt=""></span>
                                    PROGRAMME STRUCTURE
                                    <span class="arrow"><span></span></span>
                                </div>

                                <div class="acc_body font" style="margin-bottom: 22px;">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <div class="wrapper-table">
                                                <table id="tableformate">
                                                    <thead>
                                                        <tr>
                                                            <th>Module code</th>
                                                            <th>Module title</th>
                                                            <th>ECTS</th>
                                                            {{-- <th>MQF Level</th> --}}
                                                            <th>Mode of Teaching</th>
                                                            <th>Mode of Assessment</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="code">MBA-LE-D1</td>
                                                            <td>Leadership Frameworks and Principles</td>
                                                            <td class="ects">6</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials, Case
                                                                Studies</td>
                                                            <td class="ects">Individual assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-D2</td>
                                                            <td>Organisational and Change Management in VUCA Environments
                                                            </td>
                                                            <td class="ects">6</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials, Case
                                                                Studies</td>
                                                            <td class="ects">Individual assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-D3</td>
                                                            <td>Team Management and

                                                                Motivation</td>
                                                            <td class="ects">6</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials, Case
                                                                Studies</td>
                                                            <td class="ects">Group assignment,
                                                                Organisational
                                                                Interview</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-D4</td>
                                                            <td>Achieving Alignment:
                                                                Crafting Vision and
                                                                Strategy</td>
                                                            <td class="ects">5</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials, Case
                                                                Studies</td>
                                                            <td class="ects">Individual assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-D5</td>
                                                            <td>Decision Making
                                                                Frameworks and Data
                                                                Analysis</td>
                                                            <td class="ects">5</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials, Case
                                                                Studies</td>
                                                            <td class="ects">Case study</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-06</td>
                                                            <td>Ethics and Environmental
                                                                Social Governance (ESG)
                                                                Frameworks</td>
                                                            <td class="ects">5</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials, Case
                                                                Studies</td>
                                                            <td class="ects">Case study</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-07</td>
                                                            <td>Executive Presence and

                                                                Impression Management</td>
                                                            <td class="ects">6</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials, Case
                                                                Studies</td>
                                                            <td class="ects">Presentation,
                                                                Feedback report,
                                                                Reflective journal</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-08</td>
                                                            <td>Leader-as-Coach</td>
                                                            <td class="ects">6</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials, Case
                                                                Studies</td>
                                                            <td class="ects">Individual assignment
                                                                and Coaching
                                                                session</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-09</td>
                                                            <td>Project Management</td>
                                                            <td class="ects">10</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials, TED
                                                                Talks, Guest
                                                                speakers</td>
                                                            <td class="ects">Individual assignment
                                                                (business report)</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-10</td>
                                                            <td>Introduction to Artificial

                                                                Intelligence</td>
                                                            <td class="ects">10</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials, Guest
                                                                speakers</td>
                                                            <td class="ects">Exam, Individual
                                                                assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-11</td>
                                                            <td>International Corporate

                                                                Finance</td>
                                                            <td class="ects">10</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials,
                                                                Discussion-
                                                                based tutorials</td>
                                                            <td class="ects">Continuous
                                                                assessment (25%),
                                                                Individual assignment
                                                                (75%)</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-12</td>
                                                            <td>International Marketing</td>
                                                            <td class="ects">10</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials,
                                                                Practice
                                                                exercises,
                                                                Group sessions</td>
                                                            <td class="ects">Individual assignment
                                                                (business report)</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-13</td>
                                                            <td>Recruitment and Employee

                                                                Selection</td>
                                                            <td class="ects">5</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials,
                                                                Practice
                                                                workshops</td>
                                                            <td class="ects">Individual
                                                                assignment, Group
                                                                panel interview exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-14</td>
                                                            <td>Employee and Labour

                                                                Relations</td>
                                                            <td class="ects">5</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials,
                                                                Seminars</td>
                                                            <td class="ects">Written exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MBA-LE-15</td>
                                                            <td>Research in Projects and
                                                                Organisations</td>
                                                            <td class="ects">20</td>
                                                            {{-- <td class="ects">7</td> --}}
                                                            <td>Lectures,
                                                                Tutorials,
                                                                Supervised
                                                                research</td>
                                                            <td class="ects">Dissertation/Research
                                                                project</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">Total (for
                                                                completion)</td>
                                                            <td></td>
                                                            <td class="ects">90</td>
                                                            {{-- <td class="ects"></td> --}}
                                                            <td></td>
                                                            <td class="ects"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_03.svg" alt=""></span>
                                    ENTRY REQUIREMENTS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <h3>Target Group</h3>
                                            <p>ENTRY REQUIREMENTS Students who apply for a master’s programme are usually
                                                interested in advancing or
                                                changing their career, enhancing their personal development, gaining more
                                                knowledge in a
                                                subject that they love and creating more opportunities for themselves.</p>
                                            <p>
                                                This programme targets students who have previous qualifications in a
                                                related Level 6
                                                programme, and persons who have a Level 6 qualification in a non-related
                                                field, however
                                                require management skills in their current/future job. Other students may be
                                                life-long
                                                learners with a Level 6 qualification who are interested in achieving their
                                                Master of Business
                                                Administration (MBA). Other learners who may be interested to join might
                                                include those who
                                                have completed a Postgraduate Diploma from Ascencia Malta or elsewhere,
                                                seeking to
                                                advance their studies to obtain the MBA qualification.
                                            </p>
                                            <h3>Entry Requirements</h3>


                                            <ul class="xb-list list-unstyled mb-55">
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Bachelor's or postgraduate degree in Business, Management,
                                                    Administration, or a related field (minimum 180 ECTS).
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    At least 2 years of work experience.
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Minimum GPA of 2.5 (C+) or equivalent.
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    C1-level English proficiency.
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Significant leadership experience may be considered in lieu of some
                                                    academic requirements (subject to approval).
                                                </li>
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_04.svg" alt=""></span>
                                    RELATIONSHIP TO OCCUPATION
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <p>Graduates of this programme will be prepared for the following career paths:
                                            </p>
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Chief Executive Officer
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Chief Operating Officer</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Chief People Officer</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Director of Organisational Development
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>General Manager</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Change Specialist</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Corporate Social Responsibility Manager
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Organisational Diversity and Inclusion
                                                    Manager</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Executive Coach / Leadership Consultant
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Director of Business Development</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Public Relations Manager</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Entrepreneur</li>
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>

                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_06.svg" alt=""></span>
                                    PROGRAMME OUTCOMES
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <h3>Knowledge and Understanding</h3>
                                            <p>The learner will be able to:</p>
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Critically review and analyse the
                                                    framework of leadership and consider the
                                                    nature, strengths and weaknesses of the various approaches and
                                                    leadership styles</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Examine the traits, behaviours and
                                                    corresponding likelihood of what goes into
                                                    making a great leader within various organisations</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Gain a holistic view of the drivers,
                                                    behaviours, group dynamics and leadership
                                                    practices that influence the culture, environment, change and
                                                    performance of an
                                                    organisation</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Synthesize theoretical and practical
                                                    knowledge of the business landscape to
                                                    successfully navigate business challenges</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Synthesize practical and theoretical
                                                    knowledge of how an organisation is
                                                    structured and operates at all levels</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Draw on insights from management, human
                                                    resource management and
                                                    organisational psychology to focus on individual, group and
                                                    organisational level themes
                                                    for performance and development</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Critically evaluate theories on
                                                    perception, attitudes, values, personality,
                                                    motivation and performance, the nature and management of teams, leaders
                                                    and
                                                    leadership, communication, conflict and decision-making, as well as
                                                    organisational
                                                    structure, organisational culture and organisational change and
                                                    development</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Develop a solid foundation in the
                                                    principles of effective leadership as well as
                                                    knowledge of the practical tools and techniques necessary to inspire and
                                                    guide diverse
                                                    teams towards success</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Critically evaluate theories, models and frameworks to provide insights
                                                    on how
                                                    an organisation's life cycle evolves through various stages to reach
                                                    maturity and
                                                    sustainable growth
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Critically evaluate the concepts and theories that provide an in depth
                                                    understanding of the fundamentals, key features and effective methods
                                                    for project
                                                    management
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Critically evaluate how a business functions, including how it
                                                    organises,
                                                    markets, finances and accounts for its business activities
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Critically evaluate how business functions interrelate and contribute to
                                                    the
                                                    overall operation and success of an organisation
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Critically analyse a wide range of management theory and management
                                                    practices and their application in today’s complex environments
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Critically evaluate the interrelationship among strategy, stakeholder
                                                    expectations and organisational performance
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Critically evaluate the issues in business ethics and their potential
                                                    effect on
                                                    personal, managerial and corporate decisions
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Critique and apply the rules of domestic and international
                                                    professional ethics
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Critically evaluate the effectiveness of communication within an
                                                    organisation by
                                                    reviewing principles and barriers in workplace communication
                                                </li>
                                            </ul>
                                            <h3>Skills</h3>
                                            <p>The learner will be able to:</p>
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Recognise and adapt to complex and changing workplace environments
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Apply management and leadership theory to support organizational
                                                    direction
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Demonstrate leadership and critical thinking skills
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Develop and implement interpersonal skills and leadership strategies to
                                                    effectively lead teams and organisations
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Apply theories, frameworks and models to evaluate a business's
                                                    internal and
                                                    external environment
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Strategically align leadership actions with an organisation's core
                                                    values and
                                                    goals to impact and enhance the overall culture
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Evaluate strategic objectives that enhance organizational effectiveness
                                                    and
                                                    operational performance
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Apply established leadership values to translate strategic commercial
                                                    decisions
                                                    into sustainable trends
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Manage complexity and change and develop innovative approaches to tackle
                                                    the challenges facing teams and organisations
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Critically analyse business data in the context of organizational
                                                    decision-making
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Evaluate operational data and information for decision-making
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Investigate business dilemmas and create detailed action plans to
                                                    address
                                                    workplace issues
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Embed research activities into applied strategic business plans
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Develop professional business reports, showcasing the ability to
                                                    research and
                                                    synthesize relevant ideas, theories, models, frameworks and cases
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Analyse and solve complex business problems
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Explore various technological solutions for facilitating and/or
                                                    automating
                                                    business processes across organizational functions
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Develop strong communication skills including the ability to analyse
                                                    different
                                                    models of workplace communication, demonstrate proficiency in
                                                    interpersonal
                                                    interactions, and effectively communicate organisational objectives and
                                                    corporate goals
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Engage in current debates on the issues and challenges faced by leaders
                                                    today
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Act responsibly in delivering value to all stakeholders
                                                </li>

                                        </div>
                                    </div>
                                </div>
                            </li>

                            <li class="accordion block">
                                <div class="acc-btn text-uppercase">
                                    <span class="qus"><img src="/assets/img/icon/faq_02.svg" alt=""></span>
                                    Teaching, Learning, and Assessment
                                    <span class="arrow"><span></span></span>
                                </div>

                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <h3>Teaching, Learning, and Assessment</h3>
                                            <p><strong>General Pedagogical Methods</strong></p>
                                            <p> When it comes to pedagogical methods, we have included quite a variety of
                                                methods, to
                                                cater for different learning styles. Therefore, our lecturers deliver
                                                classes and supervised
                                                hours in traditional methods, or using case studies, promoting collaborative
                                                learning, through
                                                simulations and experiential learning, field trips, seminars, tutorials and
                                                workshops.</p>
                                            <p>
                                                Throughout the programme, students will engage in lectures and case studies,
                                                allowing
                                                them to apply their knowledge and skills in a real-world setting. The
                                                modules will be
                                                delivered through face-to-face lectures and face-to-face tutorials whereby
                                                relevant literature
                                                is reviewed with students and discussions are encouraged.</p>
                                            <p>
                                                Students are expected to be proactive in their own learning through
                                                independent study and
                                                self-directed learning. Students will develop a sense of responsibility
                                                through class
                                                discussions on various ethical issues involved in leadership decisions.</p>
                                            <p>
                                                Both students who apply for the programme on a part-time or full-time basis
                                                will receive the
                                                same style of teaching and learning (i.e. mixed methods to cater for
                                                different learning styles
                                                as indicated in the different modules mentioned below), however for
                                                part-time students, the
                                                duration of the programme will be double that of the full-time students, and
                                                part-time
                                                students will have between 1–2 modules per semester, to ensure that they are
                                                able to
                                                manage their time well.</p>
                                            <p>
                                                For the online programme, all components will be delivered online. Modes of
                                                delivery include
                                                podcasts, video clips, assigned readings, asynchronous forums, virtual
                                                office hours, and pre-
                                                recorded expert interviews. The material will draw from academic and
                                                professional literature,
                                                present real-world case studies, and present opportunities for collaborative
                                                learning through
                                                group projects, case study discussions and peer feedback.</p>
                                            <p><strong>General Assessment Methods</strong></p>
                                            <p> Assessment throughout the programme is varied and designed to measure
                                                different aspects
                                                of student learning and competence. Methods include:
                                            </p>
                                            <p> Individual assignments requiring critical analysis and application of theory
                                                to practice; group
                                                projects that foster collaborative skills; case study analyses that develop
                                                analytical thinking;
                                                presentations to build communication competence; reflective journals for
                                                personal
                                                development tracking; examinations that test theoretical understanding;
                                                coaching sessions
                                                demonstrating practical application of leadership skills; and a research
                                                dissertation that
                                                showcases advanced research capabilities.</p>
                                            <p>All assessments are designed to align with the programme learning outcomes
                                                and are
                                                subject to internal and external quality assurance processes. Students
                                                receive constructive
                                                feedback on all assessed work, enabling them to identify areas for
                                                improvement and build on
                                                their strengths.</p>

                                            <p><strong>Grading and Progression</strong></p>
                                            <p>For each module, students are required to achieve the minimum pass mark.
                                                Students who
                                                fail the module have an opportunity to resit. Should the student fail a
                                                second time, they will
                                                need to repeat the complete module.</p>
                                            <p>The programme uses a grading scale that reflects student achievement across
                                                different
                                                levels of performance. The grading criteria are communicated to students at
                                                the start of each
                                                module, and detailed marking rubrics are provided for each assessment.
                                                Internal verification
                                                and external examination processes ensure consistency and fairness in
                                                grading across the
                                                programme.</p>
                                        </div>
                                    </div>

                                </div>
                            </li>

                            <li class="accordion block">
                                <div class="acc-btn text-uppercase">
                                    <span class="qus"><img src="/assets/img/icon/faq_02.svg" alt=""></span>
                                    Exit Awards
                                    <span class="arrow"><span></span></span>
                                </div>

                                <div class="acc_body font">
                                    <!-- <div class="col-lg-12 mt-30">
                                                        <div class="course-single-content mt-25">
                                                            <p>Upon successful completion of the programme, the
                                                                following award is conferred:</p>
                                                            <div class="wrapper-table">
                                                                <table id="tableformate">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Award Title</th>
                                                                            <th>MQF/EQF

                                                                                Level</th>
                                                                            <th>ECTS</th>
                                                                            <th>Requirements</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td class="code">Master of Business
                                                                                Administration (MBA) in
                                                                                Leadership Excellence</td>
                                                                            <td>7</td>
                                                                            <td>90</td>
                                                                            <td class="ects">All compulsory modules
                                                                                (D1–D8, D15) plus 25 ECTS
                                                                                from elective modules
                                                                                (D9–D14)</td>
                                                                        </tr>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div> -->
                                    <br />
                                    <h5>1. MASTERS OF BUSINESS ADMINISTRATION (MBA) in Leadership Excellence, MQF/EQF Level
                                        7, 90 ECTS</h2><br />
                                        <p>In order to receive this award, the student must successfully complete the
                                            modules: </p><br />
                                        <ol type="a" class="content-list">
                                            <li>Leadership Frameworks and Principles MQF/EQF Level 7, 6 ECTS</li>
                                            <li>Organisational and Change Management in VUCA Environments MQF/EQF Level 7, 6
                                                ECTS</li>
                                            <li>Team Management and Motivation MQF/EQF Level 7, 6 ECTS</li>
                                            <li>Achieving Alignment: Crafting Vision and Strategy MQF/EQF Level 7, 5 ECTS
                                            </li>
                                            <li>Decision Making Frameworks and Data Analysis, MQF/EQF Level 7, 5 ECTS</li>
                                            
                                            <li>Ethics and Environmental Social Governance (ESG) Frameworks MQF/EQF Level 5,
                                                5 ECTS</li>
                                            <li>Executive Presence and Impression Management MQF/EQF Level 7, 6 ECTS</li>
                                            
                                            <li>Leader as Coach MQF/EQF Level 7, 6 ECTS</li>
                                            <li>Research in Projects and Organisations MQF/EQF Level 7, 20 ECTS</li>
                                        </ol><br />
                                        <h5>And a combination of 25 ECTS from the below:</h2><br />
                                            <ol type="a" start="10" class="content-list">
                                                <li>Project Management MQF/EQF Level 7, 10 ECTS</li>
                                                <li>Introduction to Artificial Intelligence MQF/EQF Level 7, 10 ECTS</li>
                                                
                                                <li>International Corporate Finance MQF/EQF Level 7, 10 ECTS</li>
                                                <li>International Marketing MQF/EQF Level 7, 10 ECTS</li>
                                                <li>Recruitment and Employee Selection MQF/EQF Level 7, 5 ECTS</li>
                                                <li>Employee and Labour Relations MQF/EQF Level 7, 5 ECTS</li>
                                            </ol><br />
                                            <h5>2. Post Graduate Certificate of Business Administration in Leadership
                                                Excellence MQF/EQF Level 7, 30 ECTS</h5><br />
                                            <p>In order to receive this award, the student must successfully complete the
                                                modules: </p><br />
                                            <ol type="a" start="16" class="content-list">
                                                <li>Leadership Frameworks and Principles MQF/EQF Level 7, 6 ECTS</li>
                                                <li>Organisational and Change Management in VUCA Environments MQF/EQF Level
                                                    7, 6 ECTS</li>
                                                <li>Team Management and Motivation MQF/EQF Level 7, 6 ECTS</li>
                                                <li>Executive Presence and Impression Management MQF/EQF Level 7, 6 ECTS
                                                </li>
                                                <li>Leader as Coach MQF/EQF Level 7, 6 ECTS</li>
                                            </ol><br />

                                            <h5>3. Post Graduate Diploma of Business Administration in Leadership Excellence
                                                MQF/EQF Level 7, 60 ECTS</h5><br />
                                            <p>In order to receive this award, the student must successfully complete the
                                                modules: </p><br />
                                            <ol type="a" class="content-list">
                                                <li>Leadership Frameworks and Principles MQF/EQF Level 7, 6 ECTS</li>
                                                <li>Organisational and Change Management in VUCA Environments MQF/EQF Level
                                                    7, 6 ECTS</li>
                                                <li>Team Management and Motivation MQF/EQF Level 7, 6 ECTS</li>
                                                <li> Executive Presence and Impression Management MQF/EQF Level 7, 6 ECTS
                                                </li>
                                                <li> Leader as Coach MQF/EQF Level 7, 6 ECTS</li>
                                                <li>Research in Projects and Organisations MQF/EQF Level 7, 20 ECTS</li>
                                            </ol><br />
                                            <h5>And a choice of 10 ECTS from the below:</h5><br />
                                            <p style="margin-bottom: 13px;">a) Achieving Alignment: Crafting Vision and Strategy MQF/EQF Level 7, 5 ECTS
                                            </p>
                                            <p style="margin-bottom: 13px;">b) Decision Making Frameworks and Data Analysis, MQF/EQF Level 7, 5 ECTS</p>
                                            <p style="margin-bottom: 13px;">c) Ethics and Environmental Social Governance (ESG) Frameworks MQF/EQF Level
                                                5, 5 ECTS</p><br />

                                            <h6>4. Award in Leadership Frameworks and Principles (Masters of Business
                                                Administration (MBA) in Leadership Excellence) MQF/EQF Level 7, 6 ECTS </h6>
                                            <br />
                                            <h6>5. Award in Organisational and Change Management in VUCA Environments
                                                (Masters of Business Administration (MBA) in Leadership Excellence) MQF/EQF
                                                Level 7, 6 ECTS </h6><br />
                                            <h6>6. Award in Team Management and Motivation (Masters of Business
                                                Administration (MBA) in Leadership Excellence) MQF/EQF Level 7, 6 ECTS</h6>
                                            <br />
                                            <h6>7. Award in Achieving Alignment: Crafting Vision and Strategy (Masters of
                                                Business Administration (MBA) in Leadership Excellence) MQF/EQF Level 7, 5
                                                ECTS </h6><br />
                                            <h6>8. Award in Decision Making Frameworks and Data Analysis (Masters of
                                                Business Administration (MBA) in Leadership Excellence) MQF/EQF Level 7, 5
                                                ECTS</h6><br />
                                            <h6>9. Award in Executive Presence and Impression Management (Masters of
                                                Business Administration (MBA) in Leadership Excellence) MQF/EQF Level 7, 6
                                                ECTS </h6><br />
                                            <h6>10. Award in Leader-as-Coach (Masters of Business Administration (MBA) in
                                                Leadership Excellence) MQF/EQF Level 7, 6 ECTS</h6><br />
                                            <h6>11. Award in Project Management (Masters of Business Administration (MBA) in
                                                Leadership Excellence) MQF/EQF Level 7, 10 ECTS </h6><br />
                                            <h6>12. Award in Introduction to Artificial Intelligence (Masters of Business
                                                Administration (MBA) in Leadership Excellence) MQF/EQF Level 7, 10 ECTS
                                            </h6><br />
                                            <h6>13. Award in International Corporate Finance (Masters of Business
                                                Administration (MBA) in Leadership Excellence) MQF/EQF Level 7, 10 ECTS</h6>
                                            <br />
                                            <h6>14. Award in International Marketing (Masters of Business Administration
                                                (MBA) in Leadership Excellence) MQF/EQF Level 7, 10 ECTS </h6><br />
                                            <h6>15. Award in Recruitment and Employee Selection (Masters of Business
                                                Administration (MBA) in Leadership Excellence) MQF/EQF Level 7, 5 ECTS </h6>
                                            <br />
                                            <h6>16. Award in Employee and Labour Relations (Masters of Business
                                                Administration (MBA) in Leadership Excellence) MQF/EQF Level 7, 5 ECTS </h6>
                                            <br />
                                            <h6>17. Award in Ethics and Environmental social Governance (ESG) Frameworks
                                                (MBA) in Leadership Excellence MQF/EQF Level 7, 5 ECTS </h6><br />
                                            <h6>18. Award in Research in Projects and Organisations (Masters of Business
                                                Administration (MBA) in Leadership Excellence) MQF/EQF Level 7, 20 ECTS
                                            </h6><br />
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </section>
            <!-- course single end -->

        </main>
        <!-- main area end  -->


    </div>
@endsection
