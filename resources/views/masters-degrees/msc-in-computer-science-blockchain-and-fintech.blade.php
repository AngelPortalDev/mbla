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
                    <h1 class="breadcrumb__title_h1">Master of Science (MSc) in Computer Science (Blockchain and Fintech)</h1>
                        <!-- <p class="breadcrumb__title_p">Course details</p> -->
                        <!-- {{-- <p class="breadcrumb__desc">Explore Our Comprehensive Programme</p> --}} -->
                    </div>
                </div>
            </section>
            <!-- breadcrumb end -->

            <!-- course single start -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <img src="/assets/img/course/MA7-B.webp"
                            alt="Master of Science in Computer Science (Blockchain and Fintech)">
                    </div>
                    <div class="row flex-row-reverse mt-none-30">
                        <div class="col-lg-4 mt-30">
                            <div class="course-sidebar">
                                <!-- <div class="course-sidebar__video pos-rel">
                                                                    <img src="/assets/img/course/course_single2.jpg" alt="">
                                                                    <a class="btn-video btn-video-center popup-video" href="https://www.youtube.com/watch?v=cRXm1p-CNyk"><i class="fas fa-play"></i></a>
                                                                </div> -->
                                <h3 class="course-sidebar__title">Programme Includes:</h3>
                                <ul class="course-sidebar__list list-border-none list-unstyled">
                                    <!-- <li><div><span><img src="/assets/img/icon/ci_01.svg" alt=""></span>Price:<span class="price">$120</span></div></li> -->
                                    <li><span><img src="/assets/img/icon/ci_02.svg" alt="">Intakes:</span><span>Jan
                                            /Apr /Jul /Oct</span></li>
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
                                            :</span><span>€14,000</span></li>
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
                                <div class="course-meta mt-none-30 ul_li mb-35">
                                    <!-- <div class="course-meta-item mt-30">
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
                                                                    </div> -->
                                    <!-- <div class="course-meta-item mt-30">
                                                                        <span class="xb-item--title">Review</span>
                                                                        <ul class="xb-star ul_li">
                                                                            <li><i class="fas fa-star"></i></li>
                                                                            <li><i class="fas fa-star"></i></li>
                                                                            <li><i class="fas fa-star"></i></li>
                                                                            <li><i class="fas fa-star"></i></li>
                                                                            <li><i class="fas fa-star"></i></li>
                                                                        </ul>
                                                                    </div> -->
                                </div>
                                <!-- <h1 class="course-single-content_h1">Master of Science (MSc) in Computer Science
                                    (Blockchain and Fintech)</h1> -->
                                <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>
                                <p>The FinTech and Blockchain track is a multidisciplinary course focusing on the
                                    application of Computer
                                    Science into the financial sector in order to make transactions and data research more
                                    practical and efficient. Students are given a deep dive into financial modelling and the
                                    application of Digital Ledger technology into financial applications.</p>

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
                                <div class="acc-btn">
                                    <span class="qus"><img src="{{ asset('/assets/img/icon/faq_01.svg') }}"
                                            alt=""></span>
                                    PROGRAMME OVERVIEW
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <style>
                                                .programme-overview-table th,
                                                .programme-overview-table td {
                                                    background-color: rgb(241, 241, 233) !important;
                                                }
                                            </style>
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-22 programme-overview-table"
                                                    style="background-color: rgb(241, 241, 233);">
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row">Programme Title</th>
                                                            <td>Master of Science (MSc) in Computer Science (Blockchain and
                                                                Fintech)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Programme Code</th>
                                                            <td>MSC-CS</td>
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
                                                            <td>Variable (dependent on module combination)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Supervised Placement/Practice Hours</th>
                                                            <td>Variable (dependent on pathway)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Self-Study Hours</th>
                                                            <td>Variable (dependent on module combination)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Assessment Hours</th>
                                                            <td>Variable (dependent on module combination)</td>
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
                                                            <td>1.5 Years (18 months)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Part-Time)</th>
                                                            <td>3 Years (36 months)</td>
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
                                                            <td>Information and Communication Technologies</td>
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
                                    <span class="qus">
                                        <img src="{{ asset('/assets/img/icon/faq_02.svg') }}" alt="">
                                    </span>
                                    PROGRAMME STRUCTURE
                                    <span class="arrow"><span></span></span>
                                </div>

                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <style>
                                                .programme-overview-table th,
                                                .programme-overview-table td {
                                                    background-color: rgb(241, 241, 233) !important;
                                                    font-size: 14px;
                                                }
                                            </style>

                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-0 programme-overview-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Module Code</th>
                                                            <th>Module Title</th>
                                                            <th>ECTS</th>
                                                            {{-- <th>MQF Level</th> --}}
                                                            <th>Mode of Teaching</th>
                                                            <th>Mode of Assessment</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        <tr>
                                                            <td>MSC-CS-D1</td>
                                                            <td>Object Oriented Modelling</td>
                                                            <td>8</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Lab sessions</td>
                                                            <td>Assignment (50%) and Capstone project (50%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D2</td>
                                                            <td>Research Methods in Computer Science</td>
                                                            <td>6</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Tutorials</td>
                                                            <td>Research Project/Thesis Proposal (70%), Presentation (30%)
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D3</td>
                                                            <td>Introduction to Artificial Intelligence</td>
                                                            <td>12</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Tutorials, Guest speakers</td>
                                                            <td>Written Exam (70%) and Assignment (30%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D4</td>
                                                            <td>Applied Artificial Intelligence</td>
                                                            <td>12</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Lab Sessions</td>
                                                            <td>Written Exam (70%) and Assignment (30%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D5</td>
                                                            <td>Machine Learning</td>
                                                            <td>10</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Lab Sessions, Tutorials</td>
                                                            <td>Written Exam (60%), Capstone project (30%), Presentation
                                                                (10%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D6</td>
                                                            <td>Natural Language Processing</td>
                                                            <td>10</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Lab Sessions, Tutorials</td>
                                                            <td>Written Exam (70%), Capstone project (30%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D7</td>
                                                            <td>Software Engineering</td>
                                                            <td>10</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Lab Sessions, Tutorials</td>
                                                            <td>Exam (50%), Assignment (50%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D8</td>
                                                            <td>Database Systems Implementation</td>
                                                            <td>10</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Lab Sessions, Tutorials</td>
                                                            <td>Exam (60%), Assignments (40%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D9</td>
                                                            <td>Data Intensive Systems</td>
                                                            <td>12</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Lab Sessions, Group Presentations</td>
                                                            <td>Exam (60%), Assignments (40%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D10</td>
                                                            <td>Data Visualisation</td>
                                                            <td>12</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Lab Sessions, Tutorials</td>
                                                            <td>Assignments (100%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D11</td>
                                                            <td>Formal Languages and Automata</td>
                                                            <td>12</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures</td>
                                                            <td>Exam (60%), Assignments (40%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D12</td>
                                                            <td>Data Structures and Algorithms</td>
                                                            <td>12</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Lab Sessions, Tutorials</td>
                                                            <td>Exam (60%), Assignments (40%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D13</td>
                                                            <td>Introduction to Computer Security</td>
                                                            <td>12</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Tutorials, Guest speakers</td>
                                                            <td>Exam (70%), Case Study (20%), Lab Assignments (10%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D14</td>
                                                            <td>Cryptography</td>
                                                            <td>12</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Tutorials</td>
                                                            <td>Exam (60%), Project work (20%), Presentation (10%), Class
                                                                participation (10%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D15</td>
                                                            <td>Fintech and Blockchain</td>
                                                            <td>12</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures, Tutorials</td>
                                                            <td>Exam (60%), Project work (20%), Presentation (10%), Class
                                                                participation (10%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D16</td>
                                                            <td>Final Project</td>
                                                            <td>20</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Weekly supervision</td>
                                                            <td>Written Thesis (70%), Poster Presentation (20%), Oral
                                                                defence (10%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-CS-D17</td>
                                                            <td>Practicum</td>
                                                            <td>20</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Weekly check-ups with placement</td>
                                                            <td>Write-up, Progress reports</td>
                                                        </tr>

                                                        {{-- <tr>
                                                            <th colspan="2">Total ECTS Requesting Accreditation</th>
                                                            <th>202</th>
                                                            <th colspan="3"></th>
                                                        </tr>

                                                        <tr>
                                                            <th colspan="2">Total ECTS for Programme Completion</th>
                                                            <th>90</th>
                                                            <th colspan="3">(per track)</th>
                                                        </tr> --}}

                                                    </tbody>



                                                </table>
                                                <h6 class="mb-10 mt-15">Total ECTS Requesting Accreditation: 202 ECTS</h6>
                                                <h6 class="mb-10 mt-10">Total ECTS for Programme Completion: 90 ECTS (per track)</h6>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </li>

                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_03.svg" alt=""></span>
                                    TARGET GROUP AND ENTRY REQUIREMENTS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <h5 class="mb-10">3.1 Target Group</h5>
                                            <ul class="xb-list list-unstyled mb-25">
                                                <p>Students who have a background in STEM who want to specialise in Computer
                                                    Science whilst obtaining a holistic background on the applications of
                                                    Computer Science and its fields. Students need to have completed a BSc
                                                    in a STEM subject and a C1 level of English.</p>

                                                <h5 class="mb-10">3.2 Entry Requirements</h5>

                                                <ul class="xb-list list-unstyled">
                                                    <li>
                                                        <span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                                alt=""></span>
                                                        Bachelor's degree in Computer Science, Information Technology, or a
                                                        STEM-related field.
                                                    </li>

                                                    <li>
                                                        <span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                                alt=""></span>
                                                        Applicants without the required academic background may be
                                                        considered based on 2–5 years of relevant industry experience.
                                                    </li>

                                                    <li>
                                                        <span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                                alt=""></span>
                                                        English proficiency: IELTS 7.0 or above (or equivalent), unless
                                                        previous studies were completed in English.
                                                    </li>

                                                    <li>
                                                        <span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                                alt=""></span>
                                                        Submission of academic qualifications and transcripts is required.
                                                    </li>
                                                </ul>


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

                                            <ul class="xb-list list-unstyled mb-25">

                                                <h5 class="mb-10">MSc in Computer Science (FinTech and Blockchain)</h5>
                                                <p>DLT Developer, Software Engineer, Trading Analyst, Machine Learning
                                                    Engineer, Team Lead</p>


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
                                                            alt=""></span>Object Oriented Modelling – 200 (Contact
                                                    Hours : 40 | Self-Study : 58 | Supervised, Placement and Tutorials : 2 |
                                                    Assessment : 100).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Research Methods in Computer Science –
                                                    150 (Contact Hours : 30 | Self-Study : 68 | Supervised, Placement and
                                                    Tutorials : 2 | Assessment : 50).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Introduction to Artificial Intelligence –
                                                    300 (Contact Hours : 60 | Self-Study : 158 | Supervised, Placement and
                                                    Tutorials : 0 | Assessment : 80).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Final Project – 500 (Contact Hours : 100
                                                    | Self-Study : 250 | Supervised, Placement and Tutorials : 10|
                                                    Assessment : 140).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Practicuum – 500 (Contact Hours : 5 |
                                                    Self-Study : 235 | Practicuum : 240 | Assessment : 20).</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Cryptography – 300 (Contact Hours : 60 |
                                                    Self-Study : 188 | Supervised, Placement and Tutorials: 2 | Assessment :
                                                    50).</li>
                                                <p style="padding-top: 10px;"><strong></strong></p>
                                                <p><strong>– Students need to then choose a few of the following modules,
                                                        adding up to 32 ECTS:</strong></p>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Introduction to Artificial Intelligence
                                                    MQF/EQF Level 7, 12 ECTS</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Applied Artificial Intelligence MQF/EQF
                                                    Level 7, 12 ECTS</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Machine Learning MQF/EQF Level 7, 10 ECTS
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Natural Language Processing MQF/EQF Level
                                                    7, 10 ECTS</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Software Engineering MQF/EQF Level 7, 10
                                                    ECTS</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Database Systems Implementation MQF/EQF
                                                    Level 7, 10 ECTS</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Data Intensive Systems MQF/EQF Level 7, 8
                                                    ECTS</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Data Visualisation MQF/EQF Level 7, 8
                                                    ECTS</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Formal Verification MQF/EQF Level 7, 8
                                                    ECTS</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Fintech and Blockchain MQF/EQF Level 7,
                                                    12 ECTS</li>


                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li> --}}
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_06.svg" alt=""></span>
                                    PROGRAMME LEARNING OUTCOMES
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <h5 class="mb-10">5.1 Knowledge and Understanding</h5>
                                            <ul class="xb-list list-unstyled mb-25">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Advanced understanding of computer
                                                    science theory and principles:
                                                    Graduates of the program should have a deep understanding of the
                                                    fundamental concepts and principles that underpin computer science,
                                                    including algorithms, data structures, complexity theory, and
                                                    programming languages.</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Ability to design, implement and
                                                    evaluate complex computer systems:
                                                    Graduates should be able to design, implement and evaluate large and
                                                    complex computer systems, using a range of programming languages,
                                                    software development methodologies, and tools.
                                                </li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Ability to conduct research and
                                                    contribute to the advancement of
                                                    computer science: Graduates should have the ability to conduct original
                                                    research in computer science, and to contribute to the advancement of
                                                    the field through publications, presentations, and other forms of
                                                    scholarly communication.</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Ability to apply computer science to
                                                    real-world problems:
                                                    Graduates should be able to apply their knowledge of computer science to
                                                    solve real-world problems, and to work effectively in interdisciplinary
                                                    teams.</li>
                                            </ul>

                                            <h5 class="mb-10">5.2 Skills</h5>
                                            <ul class="xb-list list-unstyled mb-25">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Strong problem solving, analytical and
                                                    critical thinking skills:
                                                    Graduates should have strong problem-solving, analytical and critical
                                                    thinking skills which they should be able to apply to complex computer
                                                    science problems.</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Proficiency in the use of current
                                                    technologies and tools:
                                                    Graduates should have a good proficiency with current technologies and
                                                    tools, including programming languages, development environments, and
                                                    software engineering tools.</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Communication and leadership skills.
                                                    Graduates should have strong
                                                    communication and leadership skills, enabling them to effectively
                                                    explain complex technical ideas to non-technical audiences and to manage
                                                    teams of developers.</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Awareness and understanding of ethical,
                                                    social and professional
                                                    issues in computing. Graduates should be aware of ethical, social and
                                                    professional issues in computing and be able to navigate them and make
                                                    informed decisions in their professional practice.</li>
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_03.svg" alt=""></span>
                                    TEACHING, LEARNING, AND ASSESSMENT
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <h5 class="mb-10">8.1 General Pedagogical Methods</h5>
                                            <ul class="xb-list list-unstyled mb-25">
                                                <li>When it comes to pedagogical methods, the programme includes a wide
                                                    variety of student-centric methods to cater for different learning
                                                    styles. All components of the programmes will be delivered face-to-face.
                                                    The modes of delivery include lectures, tutorials, group work, project
                                                    work, hackathons and competitions.</li>
                                                <li>In classes with students, lecturers draw from academic and professional
                                                    literature, present real-world case studies, present current affairs,
                                                    show videos such as TED talks, invite experts on the topic as guest
                                                    speakers, and ask students to actively participate in their own
                                                    learning. Students are also asked to prepare questions and comments on
                                                    current affairs or on an agreed article to be discussed during
                                                    tutorials.</li>
                                                <li>For students who require additional assistance, lecturers can also be
                                                    reached by email to support students in their learning process.
                                                    Facilities include classrooms equipped with presentation tools, computer
                                                    labs with workstations, virtual machine images, high-speed internet
                                                    connectivity, virtual learning environments, and cloud computing
                                                    resources.</li>
                                                <h5 class="mb-10 mt-15">8.2 General Assessment Methods</h5>
                                                <p>
                                                    Assessment methods include written examinations, coursework assignments,
                                                    capstone projects, presentations, case studies, project work, and class
                                                    participation. Most modules have a substantial assignment component
                                                    which may vary from term papers to implementing algorithms stemming from
                                                    the unit. The specific assessment weighting is detailed in each module
                                                    descriptor.
                                                </p>
                                                <h5 class="mb-10">8.3 Grading and Progression</h5>
                                                <P>
                                                    For each module, students are required to achieve the minimum pass mark.
                                                    Students who fail the module have an opportunity to resit. Should the
                                                    student fail a second time, they will need to repeat the complete
                                                    module.
                                                </P>


                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus">
                                        <img src="{{ asset('/assets/img/icon/faq_02.svg') }}" alt="">
                                    </span>
                                    EXIT AWARDS
                                    <span class="arrow"><span></span></span>
                                </div>

                                <div class="acc_body" style="display: none;">
                                    <div class="col-lg-12 mt-30 pb-15">
                                        <div class="course-single-content mt-25">


                                            <p>Depending on whether the student chooses to complete the programme on a
                                                part-time or full-time basis, this will be included in the title of the
                                                final certificate.</p>

                                            <h5 class="mb-10">4. Master of Science (MSc) in Computer Science (FinTech and Blockchain)</h5>
                                            <p>MQF/EQF Level 7, 90 ECTS</p>
                                            <p>Required modules: Object Oriented Modelling (8 ECTS), Research Methods in
                                                Computer Science (6 ECTS), Fintech and Blockchain (12 ECTS), Final Project
                                                (20 ECTS) or Practicum (20 ECTS), plus elective modules totalling 12–32
                                                ECTS.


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
