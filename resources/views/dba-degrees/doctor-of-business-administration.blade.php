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
                        <h1 class="breadcrumb__title_h1">Doctorate of Business Administration (DBA)</h1>
                        <!-- <p class="breadcrumb__desc">Course details</p> -->
                    </div>
                </div>
            </section>
            <!-- breadcrumb end -->

            <!-- course single start -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <img src="/assets/img/course/DBA-B.webp" alt="DBA Degree in Doctorate of Business Administration">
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
                                    <li><span><img src="/assets/img/icon/ci_02.svg"
                                                alt="">Intakes:</span><span>Feb/May/Aug/Nov</span></li>
                                    <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Duration:</span><span>3
                                            Years</span></li>
                                    <li><span><img src="/assets/img/icon/ci_05.svg"
                                                alt="">Mode:</span><span>Blended</span></li>
                                    <li><span><img src="/assets/img/icon/ci_06.svg"
                                                alt="">Language:</span><span>English</span></li>
                                    <li><span><img src="/assets/img/icon/ci_07.svg" alt="">MQF Level / EQF Level
                                            :</span><span>Level 8</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">EU Students Fees
                                            :</span><span>€7,790/Year</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Non-EU Students Fees
                                            :</span><span>€10,000/Year</span></li>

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
                                                            <div class="course-meta-author ul_li"> -->
                                    <!-- <div class="xb-item--avatar">
                                                                    <img src="/assets/img/course/avatar.png" alt="">
                                                                </div> -->
                                    <!-- <div class="xb-item--holder">
                                                                    <span class="xb-item--title">Teacher</span>
                                                                    <h3 class="xb-item--desig">David Martinez</h3>
                                                                </div> -->
                                    <!-- </div>
                                                        </div> -->
                                    <!-- <div class="course-meta-item mt-30">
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
                                    <div class="course-meta-item mt-30">
                                        <h2 class="course-single-content_h1 text-start m-0">Programme Overview</h2>
                                    </div>
                                </div>
                                <!-- <h1 class="course-single-content_h1">Doctorate of Business Administration (DBA)</h1> -->
                                <p>The Doctor of Business Administration (DBA) programme is meticulously designed to provide
                                    seasoned professionals with an enriching and comprehensive academic journey aimed at
                                    attaining the highest level of scholarly and strategic expertise in business leadership.
                                    Over a structured period of three years (full-time) or, if applicable, five to seven
                                    years (part-time), the first part of the programme consists of online classes, followed
                                    by six weekend schools, each dedicated to specific components that form the bedrock of
                                    advanced research and strategic thinking in the field.</p>
                                <p>The core modules meticulously guide candidates through advanced research methods,
                                    critical thinking, scholarly writing, and the foundational aspects of inquiry, laying a
                                    robust foundation for their doctoral journey.</p>
                                <p>Part 2 of the programme is a critical juncture, featuring the Doctoral Thesis Proposal
                                    Presentation and Defence. Candidates present a succinct thesis proposal, limited to
                                    7,500 words, articulating their research objectives, questions, and methodologies.</p>


                                <!-- <h3 class="mt-60">What You'll Learn From This Course</h3>
                                                  <h3 class="mt-60">What You'll Learn From This Course</h3>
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
                        <div class="course-single-content mt-25">
                            <p>Part 3 focuses on crafting the Doctoral Thesis, allowing candidates to choose between the
                                traditional monograph or the Compilation Thesis. The monograph, not exceeding 60,000 words,
                                adheres to prescribed guidelines, while the Compilation Thesis showcases a curated
                                collection of research contributions.</p>

                            <p>Part 4, the Viva Examination, serves as the pinnacle of the DBA journey. Candidates undergo a
                                rigorous assessment led by internal and external examiners, providing a platform for
                                candidates to defend their research and demonstrate a profound understanding of their
                                scholarly contributions.</p>

                            <p>Throughout the programme, candidates benefit from dedicated supervision, a blend of
                                face-to-face and online interactions, written feedback, and reviews of draft chapters. This
                                ensures a balanced amalgamation of theoretical insights and practical applications,
                                fostering the development of critical thinking, research skills, and strategic
                                decision-making capabilities.</p>

                            <p>This DBA is distinct from a PhD in its emphasis on practical application and strategic
                                business leadership. While a PhD focuses on generating new theoretical knowledge through
                                original research, this DBA aims to apply existing theories to solve real-world business
                                problems, integrating advanced research with practical managerial decision-making. This
                                practical orientation makes this DBA ideal for experienced professionals seeking to enhance
                                their strategic leadership skills and apply research directly to their professional
                                practice.</p>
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
                                    <span class="qus"><img src="{{ asset('/assets/img/icon/faq_02.svg') }}"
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
                                                <table class="table table-bordered programme-overview-table mb-22"
                                                    style="background-color: rgb(241, 241, 233);">
                                                    <tbody class="font">
                                                        <tr>
                                                            <th scope="row">Programme Title</th>
                                                            <td>Doctorate of Business Administration (DBA)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Programme Code</th>
                                                            <td>DBA</td>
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
                                                            <td>8</td>
                                                        </tr>
                                                        <!-- <tr>
                                                                                    <th scope="row">Total ECTS</th>
                                                                                    <td>180</td>
                                                                                </tr> -->
                                                        <tr>
                                                            <th scope="row">Total Learning Hours</th>
                                                            <td>6000</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Contact Hours</th>
                                                            <td>305</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Supervised Placement/Practice Hours</th>
                                                            <td>200</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Self-Study Hours</th>
                                                            <td>4435</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Assessment Hours</th>
                                                            <td>1110</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Delivery</th>
                                                            <td>Blended Learning (60% Online / 40% Face-to-Face)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Attendance</th>
                                                            <td>Full-Time and Part-Time</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Full-Time)</th>
                                                            <td>3 years</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Part-Time)</th>
                                                            <td>5-7 years</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Target Audience</th>
                                                            <td>Experienced professionals, executives, managers,
                                                                consultants, coaches, and academics in business settings
                                                                (Ages 19–65+)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Language of Instruction</th>
                                                            <td>English</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Delivery Address</th>
                                                            <td><strong>Paris Campus :</strong> 50 avenue des Champs-Élysées, 75008
                                                                Paris, France.
                                                                <!-- <strong>Swieqi Campus :</strong> 88/90 Triq It-Tiben, Swieqi SWQ 3034, Malta. -->
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Subject Area</th>
                                                            <td>Business, Administration and Law</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- <li class="accordion block">
                                                    <div class="acc-btn">
                                                        <span class="qus"><img src="/assets/img/icon/faq_01.svg" alt=""></span>
                                                        GENERAL INFORMATION
                                                        <span class="arrow"><span></span></span>
                                                    </div>
                                                    <div class="acc_body current" style="display: none;">
                                            <div class="col-lg-12 mt-30">
                                                <div class="course-single-content mt-25">

                                                 <h3>Duration</h3>
                                                    <p>3 years (full-time) or 5 to 7 years (part-time)</p>
                                                  <h3>Mode</h3>
                                                    <p>Blended</p>
                                                    <h3>Address where the program will be delivered</h3>
                                                    <p>23, Vincenzo Dimech Street, Paris, Malta</p>
                                                    <h3>Language of instruction</h3>
                                                    <p>English language</p>
                                                    <h3>MQF Level / EQF Level / RNCP</h3>
                                                    <p>Level 8</p>
                                                    <h3>ACCREDITING BODY</h3>
                                                    <p>MFHEA - License No: 2021-018</p>
                                                    <h3>ECTS</h3>
                                                    <p>180</p>
                                                    <h3>Accreditation category</h3>
                                                    <p>Higher Education Programme</p>

                                                </div>
                                            </div>

                                                    </div>
                                                </li> -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="{{ asset('/assets/img/icon/faq_02.svg') }}"
                                            alt=""></span>
                                    PROGRAMME STRUCTURE
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <style>
                                                .programme-structure-table th,
                                                .programme-structure-table td {
                                                    background-color: rgb(241, 241, 233) !important;
                                                }
                                            </style>
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-22 programme-structure-table"
                                                    style="background-color: rgb(241, 241, 233);">
                                                    <thead class="font">
                                                        <tr>
                                                            <th>Module Code</th>
                                                            <th>Module Title</th>
                                                            <!-- <th>ECTS</th> -->
                                                            {{-- <th>MQF Level</th> --}}
                                                            <th>Mode of Teaching</th>
                                                            <th>Mode of Assessment</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="font">
                                                        <tr>
                                                            <td>DBA-D1</td>
                                                            <td>Advanced Quantitative Research Methods for Business
                                                                Leadership</td>
                                                            <!-- <td>N/A</td> -->
                                                            {{-- <td>8</td> --}}
                                                            <td>Blended</td>
                                                            <td>100% Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>DBA-D2</td>
                                                            <td>Advanced Qualitative Research Methods for Business
                                                                Leadership</td>
                                                            <!-- <td>N/A</td> -->
                                                            {{-- <td>8</td> --}}
                                                            <td>Blended</td>
                                                            <td>100% Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>DBA-D3</td>
                                                            <td>Advanced Critical Thinking in Business Decision-Making</td>
                                                            <!-- <td>N/A</td> -->
                                                            {{-- <td>8</td> --}}
                                                            <td>Blended</td>
                                                            <td>100% Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>DBA-D4</td>
                                                            <td>Scholarly Writing for Doctoral Success</td>
                                                            <!-- <td>N/A</td> -->
                                                            {{-- <td>8</td> --}}
                                                            <td>Blended</td>
                                                            <td>100% Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>DBA-D5</td>
                                                            <td>Foundations of Inquiry: Unravelling Ontology and
                                                                Epistemology in Doctoral Research</td>
                                                            <!-- <td>N/A</td> -->
                                                            {{-- <td>8</td> --}}
                                                            <td>Blended</td>
                                                            <td>100% Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>DBA-D6</td>
                                                            <td>Crafting Significance: Strategic Decision-Making for Your
                                                                Doctoral Inquiry</td>
                                                            <!-- <td>N/A</td> -->
                                                            {{-- <td>8</td> --}}
                                                            <td>Blended</td>
                                                            <td>100% Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>DBA-D7</td>
                                                            <td>Thesis Proposal</td>
                                                            <!-- <td>N/A</td> -->
                                                            {{-- <td>8</td> --}}
                                                            <td>Blended</td>
                                                            <td>80% Presentation / 20% Viva</td>
                                                        </tr>
                                                        <tr>
                                                            <td>DBA-D8</td>
                                                            <td>Doctoral Thesis</td>
                                                            <!-- <td>N/A</td> -->
                                                            {{-- <td>8</td> --}}
                                                            <td>Blended</td>
                                                            <td>Research Project</td>
                                                        </tr>
                                                        <!-- <tr>
                                                        <th scope="row" colspan="3">Total ECTS</th>
                                                        <td colspan="4">180 (for the DBA)</td>
                                                    </tr> -->
                                                        <tr>
                                                            <th scope="row" colspan="3">Total Learning Hours</th>
                                                            <td colspan="4">6,000</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <!-- <li class="accordion block">
                                                    <div class="acc-btn">
                                                        <span class="qus"><img src="/assets/img/icon/faq_02.svg" alt=""></span>
                                               PROGRAMME STRUCTURE
                                                        <span class="arrow"><span></span></span>
                                                    </div>

                                                    <div class="acc_body">
                                        <div class="col-lg-12 mt-30">
                                                <div class="course-single-content mt-25">
                                                    <h3>Pathway 1 :</h3>
                                                   <p>The Doctor of Business Administration (DBA) program is meticulously designed to provide seasoned professionals with an enriching and comprehensive academic journey aimed at attaining the highest level of scholarly and strategic expertise in business leadership. Over a structured duration of 3 years (full-time) or 5 to 7 years (part-time), candidates engage in six weekend schools, each dedicated to specific components that form the bedrock of advanced research and strategic thinking in the field.</p>
                                                 <ul class="xb-list list-unstyled mb-55">
                                                        <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Advanced Quantitative Research Methods for Business Leadership</li>
                                                        <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Advanced Qualitative Research Methods for Business Leadership</li>
                                                        <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Advanced Critical Thinking in Business Decision-Making</li>
                                                        <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Scholarly Writing for Doctoral Success</li>
                                                        <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Foundations of Inquiry: Unraveling Ontology and Epistemology in Doctoral Research</li>
                                                        <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Crafting Significance: Strategic Decision-Making for Your Doctoral InquiryThese core modules meticulously guide candidates through advanced research methods, critical thinking, scholarly writing, and the foundational aspects of inquiry, laying a robust foundation for their doctoral journey.</li>
                                                    </ul>

                                              <h3>Pathway 2 :</h3>
                                              <p>Part 2 of the program is a critical juncture, featuring the Doctoral Thesis Proposal Presentation and Defense. This phase contributes 80% to the overall evaluation and entails a comprehensive examination, including an interview and defense with the Level 8 Doctoral Theses and Professional Research Committee. Candidates present a succinct thesis proposal, limited to 7,500 words, articulating their research objectives, questions, and methodologies.</p>

                                            <h3>Pathway 3 :</h3>
                                              <p>Part 3 focuses on crafting the Doctoral Thesis, allowing candidates to choose between the traditional monograph or the Compilation Thesis. The monograph, not exceeding 60,000 words, adheres to prescribed guidelines, while the Compilation Thesis showcases a curated collection of research contributions.</p>

                                            <h3>Pathway 4 :</h3>
                                              <p>Part 4, the Viva Examination, serves as the pinnacle of the DBA journey. Candidates undergo a rigorous assessment led by internal and external examiners. This final stage provides a platform for candidates to defend their research and demonstrate a profound understanding of their scholarly contributions.</p>
                                              <p>Throughout the program, candidates benefit from dedicated supervision, a blend of face-to-face and online interactions, written feedback, and reviews of draft chapters. This ensures a balanced amalgamation of theoretical insights and practical applications, fostering the development of critical thinking, research skills, and strategic decision-making capabilities.</p>

                                                    </div>
                                                </li> -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_03.svg" alt=""></span>
                                    TARGET GROUP AND ENTRY REQUIREMENTS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <ul class="xb-list list-unstyled mb-55">

                                                <h3>Target Group :</h3>
                                                <p>The Doctor of Business Administration (DBA) programme is tailored for
                                                    individuals with a solid foundation in business and management,
                                                    typically acquired through previous master's level studies and
                                                    substantial professional experience. The programme is particularly
                                                    well-suited for:</p>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Experienced Professionals:</li>
                                                <p>Individuals with a wealth of practical experience in business and
                                                    management who seek to advance their knowledge, skills, and expertise.
                                                </p>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Executives:</li>
                                                <p>Seasoned executives looking to augment their strategic leadership
                                                    abilities and contribute to cutting-edge research in business practices.
                                                </p>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Experienced Managers:</li>
                                                <p>Those with a background in managerial roles aiming to deepen their
                                                    understanding of advanced management principles and refine their
                                                    decision-making capabilities.</p>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Consultants:</li>
                                                <p>Professionals in consulting roles who wish to integrate theoretical
                                                    insights with practical applications and contribute to the development
                                                    of innovative business solutions.</p>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Coaches:</li>
                                                <p>Individuals engaged in coaching, mentoring, or leadership
                                                    development,aiming to combine their practical insights with scholarly
                                                    research to enhance coaching strategies.</p>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Academics in Business Settings:</li>
                                                <p>Educators and researchers within business environments seeking to bridge
                                                    the gap between academia and industry by conducting research directly
                                                    relevant to professional practice.</p>





                                            </ul>



                                            <ul class="xb-list list-unstyled mb-55">
                                                <h3>Entry Requirements :</h3>
                                                <ul>

                                                    <strong>Pathway 1:</strong>
                                                    <li class='mt-10'>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        MQF Level 6 Degree and MQF Level 7 Master's Degree totaling 240 ECTS
                                                        in a relevant field.
                                                    </li>

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        OR applicants from other disciplines with equivalent qualifications
                                                        (240 ECTS) and at least 7 years of managerial experience.
                                                    </li>

                                                    <strong>Pathway 2:</strong>
                                                    <li class='mt-10'>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        MQF Level 7 Master's Degree (90 ECTS) in a relevant field and a
                                                        Level 5 Higher Diploma (120 ECTS).
                                                    </li>

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        Minimum 5 years of management experience in a field related to the
                                                        proposed doctoral research topic.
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

                                            <p>The mission of a DBA graduate is to bridge the gap between top management
                                                decisions and operational implementation, ensuring the effective translation
                                                and execution of strategic initiatives. Upon successful completion,
                                                graduates will be prepared for one or more of the following roles:</p>
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>1.
                                                    Lecturer :</li>
                                                <p>DBA graduates often enter academia, teaching courses in business
                                                    administration, conducting research, and publishing scholarly articles.
                                                </p>

                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>2.
                                                    Researcher: </li>
                                                <p>
                                                    DBA graduates can work as researchers in academic institutions, think
                                                    tanks, or research organizations, conducting research on various aspects
                                                    of business and management.</p>

                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>3.
                                                    Consultant: </li>
                                                <p>
                                                    Many DBA graduates choose to work as consultants, providing expert
                                                    advice to businesses on strategic planning, organizational development,
                                                    change management, and other areas.</p>

                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>4.
                                                    Executive/Corporate Leadership: </li>
                                                <p>
                                                    DBA graduates may take up executive positions in companies, such as
                                                    Chief Executive Officer (CEO), Chief Operating Officer (COO), Chief
                                                    Financial Officer (CFO), or other senior management roles.</p>

                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>5.
                                                    Entrepreneur: </li>
                                                <p>
                                                    Some DBA graduates start their own businesses or join startups, using
                                                    their knowledge and expertise in business administration to develop and
                                                    grow successful ventures.</p>

                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>6.
                                                    Policy Analyst: </li>
                                                <p>
                                                    DBA graduates can work as policy analysts, analyzing business-related
                                                    policies, evaluating their impact, and making recommendations to policy
                                                    makers.</p>

                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>7.
                                                    Business Development Manager: </li>
                                                <p>
                                                    DBA graduates may work as business development managers, identifying
                                                    growth opportunities, conducting market research, and creating
                                                    strategies to expand the business.</p>

                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>8.
                                                    Chief of Strategy: </li>
                                                <p>
                                                    DBA graduates can work as strategic planners, assisting organizations in
                                                    developing long-term goals, formulating business strategies, and
                                                    implementing initiatives to achieve competitive advantage.</p>
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_03.svg" alt=""></span>
                                    PROGRAMME LEARNING OUTCOMES
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <h3>Knowledge and Understanding</h3>
                                            <p>At the end of the programme, the learner will be able to:</p>

                                            <p><strong>PLO 1: </strong>Analyse the complex philosophical foundations that
                                                inform advanced management
                                                research, understanding their significant impact on new research paradigms
                                                in the nuanced
                                                environment of doctoral studies by examining and interpreting these
                                                foundations to design
                                                and execute innovative research projects.</p>

                                            <p><strong>PLO 2: </strong>Utilise advanced concepts in global economics and
                                                international business to conduct
                                                in-depth evaluations of essential theories, detailed concepts, subtle
                                                assumptions, and
                                                persuasive arguments within the field of international business management,
                                                demonstrating
                                                high-level critical analysis by integrating these insights to develop
                                                strategic business
                                                solutions and policy recommendations.</p>

                                            <p><strong>PLO 3: </strong>Engage in sophisticated discussions on the complex
                                                cultural, political, economic,
                                                and technological drivers of globalisation, demonstrating an advanced
                                                comprehension
                                                appropriate for the detailed exploration typical of doctoral research by
                                                leading and
                                                contributing to academic and professional forums with insights and solutions
                                                to globalisation-
                                                related challenges.</p>

                                            <p><strong>PLO 4: </strong>Clarify subtle differences among various complex
                                                methods of advanced critical
                                                thinking by examining and assessing the applicability of different
                                                methodologies available in
                                                doctoral academic work to develop robust research designs and analyses
                                                addressing
                                                complex business problems.</p>

                                            <p><strong>PLO 5: </strong>Identify and address the complex intercultural and
                                                interdisciplinary challenges
                                                common in advanced academic writing, focusing on equality, diversity,
                                                belonging, and
                                                decolonisation in academic discourse to produce inclusive and ethical
                                                scholarly work that
                                                contributes to equitable academic communities.</p>

                                            <p><strong>PLO 6: </strong>Acknowledge the critical importance of Knowledge
                                                Management and critically
                                                evaluate the complex influence of organisational culture in supporting it by
                                                developing and
                                                implementing strategies that align with and enhance organisational culture,
                                                driving
                                                innovation and performance.</p>

                                            <p><strong>PLO 7: </strong>Examine and critically evaluate both qualitative and
                                                quantitative research
                                                methodologies, making precise decisions to conduct advanced,
                                                methodologically sound, and
                                                dependable research within the specialised area of study that defines a
                                                doctoral programme of
                                                exceptional quality by designing and executing robust research studies that
                                                contribute
                                                significantly to the field.</p>


                                            <h3>Skills</h3>
                                            <p>At the end of the programme, the learner will be able to:</p>

                                            <p><strong>PLO 8: </strong>Master and apply advanced Knowledge Management tools
                                                and cutting-edge
                                                techniques to demonstrate expertise in doctoral-level scholarship.</p>

                                            <p><strong>PLO 9: </strong>Design, implement, and manage innovative Knowledge
                                                Management strategies,
                                                demonstrating the ability to execute sophisticated initiatives
                                                characteristic of doctoral
                                                scholarship.</p>

                                            <p><strong>PLO 10: </strong>Analyse international business opportunities with
                                                advanced understanding,
                                                navigating the complexities of the global business landscape with precision.
                                            </p>

                                            <p><strong>PLO 11: </strong>Evaluate the impacts of globalisation on various
                                                management functions such as
                                                human resources, marketing, and supply chain management, showcasing advanced
                                                scholarly comprehension.</p>

                                            <p><strong>PLO 12: </strong>Critically evaluate research methodologies for
                                                capturing and codifying knowledge
                                                sharing and communities of practice, demonstrating high-level methodological
                                                acumen.</p>

                                            <p><strong>PLO 13: </strong> Analyse local and global business studies,
                                                evaluating scenarios to identify
                                                contextual differences and challenges with advanced discernment.</p>

                                            <p><strong>PLO 14: </strong>Position individual research projects within the
                                                broader context of Business
                                                Administration, demonstrating awareness of the interconnected nature of
                                                research within the
                                                discipline.</p>

                                            <p><strong>PLO 15: </strong>Design and conduct pioneering qualitative and/or
                                                quantitative research that
                                                contributes original knowledge to Business Administration, meeting the
                                                rigorous standards
                                                required for publication in top-tier academic journals.</p>

                                            <p><strong>PLO 16: </strong> Conduct systematic literature reviews to identify
                                                gaps and contribute meaningfully
                                                to scholarly discourse in the specialised domain.</p>

                                            <p><strong>PLO 17: </strong>Formulate research questions or hypotheses that
                                                address complex issues in
                                                advanced doctoral-level research, demonstrating critical framing abilities.
                                            </p>

                                            <p><strong>PLO 18: </strong>Align epistemological and ontological perspectives
                                                with appropriate methodologies,
                                                demonstrating nuanced understanding of the philosophical foundations of
                                                advanced research. </p>

                                            <p><strong>PLO 19:</strong> Employ the conventions, language, and principles of
                                                academic writing with high
                                                proficiency, meeting the standards of scholarly publishing at the doctoral
                                                level.</p>

                                            <p><strong>PLO 20: </strong>Develop sophisticated arguments and produce
                                                scholarly material that meets the
                                                standards for publication in esteemed academic journals.</p>

                                            <p><strong>PLO 21: </strong>Tailor writing processes and strategies to different
                                                audiences, purposes, and
                                                genres, demonstrating versatility and acumen in scholarly communication.</p>

                                            <p><strong>PLO 22: </strong>Produce groundbreaking insights and original work
                                                that significantly contributes to
                                                the field, facilitating the dissemination of new knowledge and further
                                                research.</p>

                                            <p><strong>PLO 23: </strong>Disseminate research findings effectively,
                                                contributing novel knowledge to
                                                Business Administration through comprehensive and impactful scholarly
                                                communication
                                                strategies.</p>

                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- TEACHING, LEARNING, AND ASSESSMENT -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_02.svg" alt=""></span>
                                    TEACHING, LEARNING, AND ASSESSMENT
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <h4 class="mb-10">General Pedagogical Methods</h4>
                                            <p>
                                                The pedagogical methods employed in this programme reflect a judicious blend
                                                of
                                                interactive strategies, encompassing face-to-face sessions, online learning
                                                activities, and a
                                                balance of guided and independent self-study and research. This multifaceted
                                                approach is
                                                designed to offer adult learners the flexibility to navigate their
                                                educational journey while
                                                concurrently managing familial, professional, and personal commitments.
                                            </p>
                                            <h4 class="mb-10">Face-to-Face Sessions</h4>
                                            <p>Incorporating lectures, tutorials, discussions, presentations, and workshop
                                                activities, face-to-
                                                face sessions form a cornerstone of the pedagogical structure. These
                                                sessions are
                                                meticulously curated to foster peer-to-peer learning, providing a
                                                collaborative and engaging
                                                environment for participants.
                                            </p>

                                            <h4 class="mb-10">Online Learning Activities</h4>
                                            <p>Online learning hours are seamlessly integrated into the overall contact
                                                hours of the
                                                programme. These activities encompass tutorials and discussions, engaging
                                                participants in meaningful interactions beyond the confines of physical
                                                classrooms.</p>

                                            <h4 class="mb-10">Self-Study and Independent Research</h4>
                                            <p>A significant proportion of the programme is dedicated to self-study and
                                                independent
                                                research. DBA students are expected to take the initiative in their
                                                learning, identifying their
                                                learning needs, setting goals, and seeking out resources. This approach
                                                fosters the
                                                development of critical thinking skills, adaptability, and lifelong learning
                                                habits essential for
                                                doctoral-level scholarship.
                                            </p>

                                            <h4 class="mb-10">Tutor Support</h4>
                                            <p>Each module is supported by dedicated tutors who are available for one-to-one
                                                academic
                                                support, group supervision, and feedback on assignments and research
                                                progress.
                                            </p>

                                            <h4 class="mb-10">General Assessment Methods</h4>
                                            <p>The programme employs a comprehensive assessment strategy designed to
                                                evaluate
                                                candidate's knowledge, skills, and competences at the doctoral level:</p>

                                            <h4 class="mb-10">Section 1: Thematic Weekend School Assignments (Modules 1–6)</h4>
                                            <p>This phase encompasses a series of carefully designed thematic assignments,
                                                each
                                                approximately 5,000 words, encapsulating the disciplines covered during
                                                weekend school
                                                sessions. Over the course of six assignments, participants actively engage
                                                in scholarly
                                                discourse to deepen their understanding within specified discipline areas.
                                            </p>
                                            <h4 class="mb-10">Section 2: Doctoral Thesis Proposal Presentation and Defence (Module 7)</h4>
                                            <p>The presentation and defence of the doctoral thesis proposal represent a
                                                pivotal element in
                                                the doctoral journey. Candidates undergo a comprehensive examination,
                                                inclusive of an interview and defence with the Level 8 Doctoral Theses and
                                                Professional Research
                                                Committee.</p>
                                            <h4 class="mb-10">Section 3: The Doctoral Thesis</h4>
                                            <p>The culmination of the programme involves the development of a doctoral
                                                thesis, which can
                                                manifest as a traditional monograph (not exceeding 60,000 words or 250
                                                pages) or a
                                                Compilation Thesis.
                                            </p>
                                            <h4 class="mb-10">Section 4: Viva Examination</h4>
                                            <p>Upon the successful completion of the thesis, candidates undergo a viva
                                                examination led by
                                                internal and external examiners. This final stage provides candidates with
                                                the opportunity to
                                                defend their research and demonstrate a profound understanding of their
                                                scholarly
                                                contributions.
                                            </p>

                                            <h4 class="mb-10">Grading and Progression</h4>
                                            <p>
                                                For each module, students are required to achieve the minimum pass mark.
                                                Students who
                                                fail the module have an opportunity to resit. Should the student fail a
                                                second time, they will
                                                need to repeat the complete module.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_03.svg" alt=""></span>
                                    EXIT AWARDS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content1 mt-25">

                                            <h3 class="mb-10">Exit Awards</h3>

                                            <p><strong>Master of Philosophy (MPhil) in Organisational Philosophy</strong>
                                            </p>

                                            <p><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                MQF/EQF Level: 7</p>
                                            <p><span><img src="/assets/img/icon/check-2.svg" alt=""></span> ECTS:
                                                N/A</p>

                                            <p>In order to obtain this qualification the student must have:</p>

                                            <p><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                Successfully finished all phases, submitted a thesis; however, the thesis
                                                was not approved.</p>

                                            <p><strong>OR</strong></p>

                                            <p><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                Completed the taught component but discontinued before presenting a
                                                proposal.</p>

                                        </div>
                                    </div>
                                </div>
                            </li>
            </section>
            <!-- course single end -->


        </main>
        <!-- main area end  -->


    </div>
@endsection
