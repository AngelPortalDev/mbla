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
                        <h1 class="breadcrumb__title_h1">Master of Arts (MA) in International Management and Global Business</h1>
                        <!-- <p class="breadcrumb__desc">Explore Our Comprehensive Programme</p> -->
                    </div>
                </div>
            </section>
            <!-- breadcrumb end -->

            <!-- course single start -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <img src="/assets/img/course/MA3-B.webp"
                            alt="Master of Arts in International Management and Global Business">
                    </div>
                    <div class="row flex-row-reverse mt-none-30">
                        <div class="col-lg-4 mt-30">
                            <div class="course-sidebar">
                                <!-- <div class="course-sidebar__video pos-rel">
                                                <img src="/assets/img/course/course_single2.jpg" alt="">
                                                <a class="btn-video btn-video-center popup-video"
                                                    href="https:/www.youtube.com/watch?v=cRXm1p-CNyk"><i class="fas fa-play"></i></a>
                                            </div> -->
                                <h3 class="course-sidebar__title">Programme Includes:</h3>
                                <ul class="course-sidebar__list list-border-none list-unstyled">
                                    <!-- <li><div><span><img src="/assets/img/icon/ci_01.svg" alt=""></span>Price:<span class="price">$120</span></div></li> -->
                                    <li><span><img src="/assets/img/icon/ci_02.svg" alt="">Intakes:</span><span
                                            class="ml-10">Jan /Apr /Jul /Oct</span>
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
                                <!-- <h1 class="course-single-content_h1">Master of Arts (MA) in International Management and
                                    Global Business</h1> -->
                                    <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>

                                <p>The Master of Arts in International Management and Global Business is designed to develop
                                    professionals who can operate effectively in the global business environment. This
                                    programme covers international organisational management, global business strategy,
                                    international corporate finance, international business transactions, international
                                    marketing,
                                    and project management.</p>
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
                                                                    <li><svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http:/www.w3.org/2000/svg">
                                                                        <path d="M5.61133 7.50075V6.53875C5.61133 5.29725 6.48883 4.79675 7.56133 5.41425L8.39333 5.89525L9.22533 6.37625C10.2978 6.99375 10.2978 8.00775 9.22533 8.62525L8.39333 9.10625L7.56133 9.58725C6.48883 10.2048 5.61133 9.69775 5.61133 8.46275V7.50075Z" stroke="#5C5C54" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                                        <path d="M7.5 14C11.0899 14 14 11.0899 14 7.5C14 3.91015 11.0899 1 7.5 1C3.91015 1 1 3.91015 1 7.5C1 11.0899 3.91015 14 7.5 14Z" stroke="#5C5C54" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                                                      </svg>58 Courses</li>
                                                                    <li><svg width="13" height="15" viewBox="0 0 13 15" fill="none" xmlns="http:/www.w3.org/2000/svg">
                                                                        <path d="M6.57111 7.5C8.36216 7.5 9.81407 6.04493 9.81407 4.25C9.81407 2.45507 8.36216 1 6.57111 1C4.78006 1 3.32812 2.45507 3.32812 4.25C3.32812 6.04493 4.78006 7.5 6.57111 7.5Z" stroke="#5C5C54" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                                                        <path d="M12.1429 14C12.1429 11.4845 9.64577 9.44995 6.57143 9.44995C3.49709 9.44995 1 11.4845 1 14" stroke="#5C5C54" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                                                      </svg>45 Student</li>
                                                                </ul>
                                                                <p>With 15 years in business and 10 years of teaching, our instructor excels in strategic planning and leadership.</p>
                                                                <ul class="xb-social ul_li mt-30">
                                                                    <li><a href="#!"><i class="fab fa-facebook-f"></i></a></li>
                                                                    <li><a href="#!"><i class="fab fa-linkedin-in"></i></a></li>
                                                                    <li><a href="#!"><i class="fab fa-pinterest-p"></i></a></li>
                                                                    <li><a href="#!"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http:/www.w3.org/2000/svg">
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
                                            <p>The following table presents a summary of the consolidated Master of Arts
                                                programme offered by Ascencia International.</p>

                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-22 programme-overview-table"
                                                    style="background-color: rgb(241, 241, 233);">
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row">Provider</th>
                                                            <td>Ascencia International</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Licence Number</th>
                                                            <td>2021-018</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Programme Title</th>
                                                            <td>Master of Arts (MA) Programme</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Qualifications Awarded</th>
                                                            <td>MA in International Management and Global Business</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">MQF/EQF Level</th>
                                                            <td>Level 7</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Total ECTS per Pathway</th>
                                                            <td>90 ECTS</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Total Learning Hours</th>
                                                            <td>2,250 hours </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Contact Hours</th>
                                                            <td>450 hours</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Supervised Placement Hours</th>
                                                            <td>90 hours</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Self-Study Hours</th>
                                                            <td>1,216 hours</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Assessment Hours</th>
                                                            <td>494 hours</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Delivery</th>
                                                            <td>Fully Face-to-Face</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Attendance</th>
                                                            <td>Full-Time and Part-Time</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Full-Time)</th>
                                                            <td>18 months (1.5 years)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Part-Time)</th>
                                                            <td>36 months (3 years)</td>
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

                                <div class="acc_body font">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25 mb-25">

                                            <div class="wrapper-table">
                                                <table id="tableformate">
                                                    <thead>
                                                        <tr>
                                                            <th>Module code</th>
                                                            <th>Module title</th>
                                                            <th>ECTS</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="code">MA-HRM-D4</td>
                                                            <td>International Organisational Management and Development</td>
                                                            <td class="ects">10</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D5</td>
                                                            <td>Global Business Strategy</td>
                                                            <td class="ects">10</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D6</td>
                                                            <td>Project Management</td>
                                                            <td class="ects">12</td>
                                                        </tr>


                                                        <tr>
                                                            <td class="code">MA-HRM-D7</td>
                                                            <td>Professional Development</td>
                                                            <td class="ects">12</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D8</td>
                                                            <td>Research in Projects and Organisations</td>
                                                            <td class="ects">20</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D9</td>
                                                            <td>Public Speaking and Presentation Skills</td>
                                                            <td class="ects">6</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D10</td>
                                                            <td>International Corporate Finance</td>
                                                            <td class="ects">7</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D11</td>
                                                            <td>International Business Transactions</td>
                                                            <td class="ects">5</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D12</td>
                                                            <td>International Marketing</td>
                                                            <td class="ects">8</td>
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

                                            <ul class="xb-list list-unstyled">

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Completed a bachelor's degree in a
                                                    relevant subject or MQF Level 6 qualification.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Five years of relevant working experience
                                                    may be accepted via RPL policy.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>B2-level English proficiency (IELTS grade
                                                    6 or equivalent).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Previously obtained qualifications and
                                                    transcripts must be presented.</li>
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

                                            <ul class="xb-list list-unstyled">
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>International Business Manager</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Global Strategy Director</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>International Marketing Manager</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Export/Import Manager</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>International Finance Manager</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Country Manager</li>

                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>
                            {{-- <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_05.svg" alt=""></span>
                                    LEARNING HOURS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>International Corporate Finance – 175
                                                    (Contact Hours : 35 | Self-Study : 126 | Supervised, Placement and
                                                    Tutorials : 10 | Assessment : 4).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>International Business Transactions – 125
                                                    (Contact Hours : 25 | Self-Study : 50 | Supervised, Placement and
                                                    Tutorials : 10 | Assessment : 40).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>International Marketing – 200 (Contact
                                                    Hours : 40 | Self-Study : 100 | Supervised, Placement and Tutorials : 10
                                                    | Assessment : 50).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Global Business Strategy – 250 (Contact
                                                    Hours : 50 | Self-Study : 128 | Supervised, Placement and Tutorials : 10
                                                    | Assessment : 62).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Project Management – 300 (Contact Hours :
                                                    60 | Self-Study : 150 | Supervised, Placement and Tutorials : 10 |
                                                    Assessment : 80).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Strategic Leadership – 100 (Contact Hours
                                                    : 20 | Self-Study : 30 | Supervised, Placement and Tutorials : 10 |
                                                    Assessment : 40).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Public Speaking and Presentation Skills –
                                                    150 (Contact Hours : 30 | Self-Study : 102 | Supervised, Placement and
                                                    Tutorials : 10 | Assessment : 8).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>International Organisational Management
                                                    and Development – 250 (Contact Hours : 50 | Self-Study : 110 |
                                                    Supervised, Placement and Tutorials : 10 | Assessment : 80)./li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Professional Development – 300 (Contact
                                                    Hours : 60 | Self-Study : 200 | Supervised, Placement and Tutorials : 10
                                                    | Assessment : 30).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Research in Projects and Organisations –
                                                    500 (Contact Hours : 100 | Self-Study : 250 | Supervised, Placement and
                                                    Tutorials : 10 | Assessment : 140).</li>
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li> --}}
                            <li class="accordion block">
                                <div class="acc-btn text-uppercase">
                                    <span class="qus"><img src="/assets/img/icon/faq_06.svg" alt=""></span>
                                    Programme Learning Outcomes
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <ul class="xb-list list-unstyled">
                                                <h3><strong>Knowledge and Understanding</strong></h3>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master comprehensive knowledge of methods
                                                    and tools for employee selection and
                                                    recruitment.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master comprehensive knowledge of
                                                    importance of workplace learning and
                                                    development.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master comprehensive knowledge of
                                                    employment legislation in Europe and
                                                    employee/labour relations.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master comprehensive knowledge of
                                                    effective global business strategy including
                                                    market entry and globalisation.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master comprehensive knowledge of
                                                    development, implementation and execution of
                                                    business strategies for global operations.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master comprehensive knowledge of
                                                    compliance with ethics and professional
                                                    standards.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master comprehensive knowledge of
                                                    business research, the research process and
                                                    the role of theory and empirical evidence.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master comprehensive knowledge of
                                                    communication skills to articulate ideas and
                                                    engage an audience.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Master comprehensive knowledge of key principles of project management.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Master comprehensive knowledge of financial management in multinational
                                                    companies.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Master comprehensive knowledge of factors in choosing a business
                                                    location.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Master comprehensive knowledge of international marketing in the global
                                                    marketplace.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Master comprehensive knowledge of entrepreneurship and new venture
                                                    formation.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Master comprehensive knowledge of fundamental concepts of finance from
                                                    an
                                                    entrepreneurial perspective.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Master comprehensive knowledge of brand positioning and differentiation.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Master comprehensive knowledge of marketing concepts including
                                                    segmentation,
                                                    messaging and branding.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Master comprehensive knowledge of performance management and
                                                    compensation.
                                                </li>
                                                <h3 class="pt-3"><strong>Skills</strong></h3>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Evaluate and improve recruitment and selection processes.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Design and implement training and development programmes.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Analyse employment legislation and manage employee relations.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Formulate and evaluate global business strategies.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Lead and manage complex projects.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Design and conduct independent research projects.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Communicate effectively at a professional level.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Analyse international financial markets.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Evaluate international business transactions.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Develop international marketing strategies.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Create business plans for new ventures.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Develop and execute brand strategies.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Design cross-media marketing campaigns.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Develop performance management and compensation strategies.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"></span>
                                                    Demonstrate strategic leadership capabilities.
                                                </li>
                                            </ul>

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
                                            <ul class="xb-list list-unstyled mb-25">
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Face-to-face lectures with practical applications
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Case study analysis
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Group discussions
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Guest lectures from industry practitioners
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Workshop-based sessions
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"alt=""></span>
                                                    Supervised independent research
                                                </li>
                                            </ul>
                                            <p><strong>Grading</strong></p>
                                            <div class="wrapper-table font">
                                                <table id="tableformate">
                                                    <thead>
                                                        <tr>
                                                            <th>Grade</th>
                                                            <th>Classification</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="code">70–100%</td>
                                                            <td>Distinction</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">60–69%</td>
                                                            <td>Merit</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">50–59%</td>
                                                            <td>Pass</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">40–49%</td>
                                                            <td>Marginal Fail</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">0–39%</td>
                                                            <td>Fail</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn text-uppercase">
                                    <span class="qus"><img src="/assets/img/icon/faq_06.svg" alt=""></span>
                                    Exit Awards
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body pb-20">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <p>MQF/EQF Level 7 | 90 ECTS | Full-Time: 18 months | Part-Time: 36 months</p>
                                            <p>To receive this award, the student must successfully complete the following
                                                modules:</p>
                                            <div class="wrapper-table font">
                                                <table id="tableformate">
                                                    <thead>
                                                        <tr>
                                                            <th>Module code</th>
                                                            <th>Module title</th>
                                                            <th>ECTS</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="code">MA-HRM-D4</td>
                                                            <td>International Organisational Management and Development</td>
                                                            <td class="ects">10</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D5</td>
                                                            <td>Global Business Strategy</td>
                                                            <td class="ects">10</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D6</td>
                                                            <td>Project Management</td>
                                                            <td class="ects">12</td>
                                                        </tr>


                                                        <tr>
                                                            <td class="code">MA-HRM-D7</td>
                                                            <td>Professional Development</td>
                                                            <td class="ects">12</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D8</td>
                                                            <td>Research in Projects and Organisations</td>
                                                            <td class="ects">20</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D9</td>
                                                            <td>Public Speaking and Presentation Skills</td>
                                                            <td class="ects">6</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D10</td>
                                                            <td>International Corporate Finance</td>
                                                            <td class="ects">7</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D11</td>
                                                            <td>International Business Transactions</td>
                                                            <td class="ects">5</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="code">MA-HRM-D12</td>
                                                            <td>International Marketing</td>
                                                            <td class="ects">8</td>
                                                        </tr>
                                                        <tr style="background: #f5f5f5;">
                                                            <td>Total ECTS</td>
                                                            <td></td>
                                                            <td class="ects">90</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>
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
