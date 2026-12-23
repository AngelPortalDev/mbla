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
                        <h1 class="breadcrumb__title_h1">Undergraduate Diploma in Computer Science</h1>
                        <!-- {{-- <p class="breadcrumb__desc">Explore Our Comprehensive Programs</p> --}} -->
                    </div>
                </div>
            </section>
            <!-- breadcrumb end -->

            <!-- course single start -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <img src="/assets/img/course/UG1-B.webp" alt="Undergraduate Diploma in Computer Science" />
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
                                    <li><span><img src="/assets/img/icon/ci_02.svg" alt="">Intakes:</span><span
                                            class="ml-10">Jan/Apr/Jul/Oct</span></li>
                                    <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Duration:</span><span>1
                                            year</span></li>
                                    <li><span><img src="/assets/img/icon/ci_04.svg" alt="">ECTS:</span><span>60
                                            credits</span></li>
                                    <li><span><img src="/assets/img/icon/ci_05.svg"
                                                alt="">Mode:</span><span>Face-to-face</span></li>
                                    <li><span><img src="/assets/img/icon/ci_06.svg"
                                                alt="">Language:</span><span>English</span></li>
                                    <li><span><img src="/assets/img/icon/ci_07.svg" alt="">MQF Level / EQF Level
                                            :</span><span>Level 5</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">EU Students Fees
                                            :</span><span>€3,000</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Non-EU Students Fees
                                            :</span><span>€7,000</span></li>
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
                            <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>
                                <!-- <h1 class="course-single-content_h1">Undergraduate Diploma in Computer Science</h1> -->
                                <p>The Undergraduate Diploma in Computer Science provides students with a comprehensive
                                    foundation in computer science principles, theories, and practical skills. Designed to
                                    prepare
                                    students for entry-level positions in the field of computing or further academic study,
                                    the
                                    programme offers a diverse curriculum encompassing key areas of computer science.
                                </p>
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
                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="/assets/img/icon/faq_01.svg" alt=""></span>
                                GENERAL INFORMATION
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body current" style="display: none;">
                    <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">

                         <h3>Duration</h3>
                            <p>1 year full-time, 2 years part-time</p>
                          <h3>Mode</h3>
                            <p>Face-to-face</p>
                           <h3>Next start date</h3>
                            <p>October</p>
                            <h3>Address where the program will be delivered</h3>
                            <p>50 avenue des Champs-Élysées, 75008 Paris, France..</p>
                            <h3>Language of instruction</h3>
                            <p>English language</p>
                            <h3>Assessment</h3>
                            <p>When it comes to assessment methods, we have included quite a variety that will allow learners with different learning styles and abilities to complete the programme successfully. Students will also have to prepare individual and team reports and presentations, apart from written and multiple-choice examinations. Most modules have a heavy assignment component which vary from term papers to implementing algorithms stemming from the unit.</p>
                            <h3>MQF Level </h3>
                            <p>Level 5</p>
                            <h3>ACCREDITING BODY</h3>
                            <p>Malta Further & Higher Education Authority</p>
                            <h3>ECTS</h3>
                            <p>60 Credits</p>
                            <h3>Accreditation category</h3>
                            <p>Higher Education Programme</p>

                        </div>
                    </div>

                            </div>
                        </li> --}}
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_01.svg" alt=""></span>
                                    PRORAMME OVERVIEW
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body current" style="display: none;">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25 font mb-25">

                                            <table
                                                style="border-collapse: collapse; width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Programme
                                                                Title</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Undergraduate
                                                            Diploma in Computer Science</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Programme
                                                                Code</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">UGDIP-CS</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Provider</b>
                                                        </td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Ascencia International
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Licence
                                                                Number</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">2021-018</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Institution
                                                                Category</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Higher Education
                                                            Institution</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Type of
                                                                Course</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Qualification</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>MQF/EQF
                                                                Level</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Level 5</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Total ECTS</b>
                                                        </td>
                                                        <td style="border:1px solid #ccc; padding:8px;">60</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Total Learning
                                                                Hours</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">1,500</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Contact
                                                                Hours</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">300</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Supervised
                                                                Placement/Practice Hours</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">60</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Self-Study
                                                                Hours</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">812</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Assessment
                                                                Hours</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">328</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Mode of
                                                                Delivery</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Fully Face-to-Face
                                                            (100% Face-to-Face)</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Mode of
                                                                Attendance</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Full-Time and
                                                            Part-Time</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Duration
                                                                (Full-Time)</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">52 weeks / 12
                                                            months / 1 year</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Duration
                                                                (Part-Time)</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">104 weeks / 24
                                                            months / 2 years</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Target
                                                                Audience</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Ages 19–30, Ages
                                                            31–65</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Language of
                                                                Instruction</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;">English</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Delivery Address</b></td>
                                                        <td style="border:1px solid #ccc; padding:8px;"><strong>Paris Campus :</strong> 50 avenue des Champs-Élysées, 75008
                                                            Paris, France.
                                                            <!-- <strong>Swieqi Campus :</strong> 88, 90 Triq It-Tiben, Swieqi SWQ 3034, Malta. -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;"><b>Subject Area</b>
                                                        </td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Information and
                                                            Communication Technologies</td>
                                                    </tr>
                                                </tbody>
                                            </table>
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

                                            <table
                                                style="border-collapse: collapse; width: 100%;">
                                                <thead>
                                                    <tr style="background-color: #e9ecef;">
                                                        <th style="border:1px solid #ccc; padding:8px;">Module Code</th>
                                                        <th style="border:1px solid #ccc; padding:8px;">Module Title</th>
                                                        <th style="border:1px solid #ccc; padding:8px;">ECTS</th>
                                                        {{-- <th style="border:1px solid #ccc; padding:8px;">MQF Level</th> --}}
                                                        <th style="border:1px solid #ccc; padding:8px;">Mode of Teaching
                                                        </th>
                                                        <th style="border:1px solid #ccc; padding:8px;">Mode of Assessment
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;">UGDIP-CS-D1</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Introduction to
                                                            Formal Logic</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">10</td>
                                                        {{-- <td style="border:1px solid #ccc; padding:8px;">5</td> --}}
                                                        <td style="border:1px solid #ccc; padding:8px;">Lectures, tutorials
                                                        </td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Exams and
                                                            Assignments</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;">UGDIP-CS-D2</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Introduction to
                                                            Programming in Python</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">10</td>
                                                        {{-- <td style="border:1px solid #ccc; padding:8px;">5</td> --}}
                                                        <td style="border:1px solid #ccc; padding:8px;">Lectures,
                                                            tutorials, Lab Sessions</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Assignments</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;">UGDIP-CS-D3</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Computer System
                                                            Architecture and Operating Systems</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">10</td>
                                                        {{-- <td style="border:1px solid #ccc; padding:8px;">5</td> --}}
                                                        <td style="border:1px solid #ccc; padding:8px;">Lectures</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Exams and
                                                            Assignments</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;">UGDIP-CS-D4</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Introduction to
                                                            Databases</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">10</td>
                                                        {{-- <td style="border:1px solid #ccc; padding:8px;">5</td> --}}
                                                        <td style="border:1px solid #ccc; padding:8px;">Lectures, Lab
                                                            Sessions</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Exams and
                                                            Assignments</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;">UGDIP-CS-D5</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Scientific Reading
                                                            and Writing for Computer Science</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">10</td>
                                                        {{-- <td style="border:1px solid #ccc; padding:8px;">5</td> --}}
                                                        <td style="border:1px solid #ccc; padding:8px;">Lectures, tutorials
                                                        </td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Assignments</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border:1px solid #ccc; padding:8px;">UGDIP-CS-D6</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Software
                                                            Engineering</td>
                                                        <td style="border:1px solid #ccc; padding:8px;">10</td>
                                                        {{-- <td style="border:1px solid #ccc; padding:8px;">5</td> --}}
                                                        <td style="border:1px solid #ccc; padding:8px;">Lectures, tutorials
                                                        </td>
                                                        <td style="border:1px solid #ccc; padding:8px;">Exams and
                                                            Assignments</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2"
                                                            style="border:1px solid #ccc; padding:8px; font-weight:bold;">
                                                            TOTAL</td>
                                                        <td style="border:1px solid #ccc; padding:8px; font-weight:bold;">
                                                            60</td>
                                                        <td colspan="3" style="border:1px solid #ccc; padding:8px;">
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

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
                                            <h3>Target Group</h3>

                                            <ul class="xb-list list-unstyled mb-25">
                                                <p>This undergraduate course is designed for students who are interested in
                                                    pursuing a career or further studies in computer science or related
                                                    fields. It is suitable for students who have little to no prior
                                                    experience in computer science but have a strong interest in technology
                                                    and logical problem-solving.</p>
                                            </ul>
                                        </div>

                                        <div class="course-single-content mt-25">
                                            <div class="course-single-content mt-25">
                                                <h3>Entry Requirements :</h3>
                                                <ul class="xb-list list-unstyled mb-25">

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        B2-level English proficiency (IELTS 6.0 or equivalent).
                                                    </li>

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        Post-secondary qualifications in Mathematics and/or Computing (or
                                                        equivalent).
                                                    </li>

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        OR an MQF/EQF Level 6 degree in another field together with
                                                        post-secondary qualifications in Mathematics and/or Computing.
                                                    </li>

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        OR a minimum of 10 years of IT-related work experience and a Level 4
                                                        qualification.
                                                    </li>

                                                </ul>
                                            </div>

                                        </div>
                                    </div>
                            </li>
                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="/assets/img/icon/faq_02.svg" alt=""></span>
                            Programme Units
                                <span class="arrow"><span></span></span>
                            </div>

                            <div class="acc_body">
                <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                          <h3>Undergraduate Diploma in Computer Science 12 months – 3 semesters</h3>
                         <h3>Semester 1</h3>
                         <ul class="xb-list list-unstyled mb-55">
                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Introduction to Formal Logic 10 ECTS</li>
                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Introduction to Programming with Python 10 ECTS</li>

                            </ul>

                      <h3>Semester 2</h3>
                         <ul class="xb-list list-unstyled mb-25">
                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Computer Architecture and Operating Systems 10 ECTS</li>
              <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Introduction to Databases 10 ECTS</li>
                            </ul>

                            <h3>Semester 3</h3>
                         <ul class="xb-list list-unstyled mb-25">
                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Scientific reading and writing in Computer Science 10 ECTS</li>
                          <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Software Engineering 10 ECTS</li>
                            </ul>



                        </div>
                    </div>
                    </div>
                        </li> --}}
                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="/assets/img/icon/faq_03.svg" alt=""></span>
                               ENTRY REQUIREMENTS
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                              <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                        <div class="elementor-widget-container">
									<h3>Entry Requirements:</h3>
                                        <ol>
                                        <li>Proficiency in English language skills- IELTS level/grade 6, B2 level of English or the student’s country equivalent, as the course will involve reading technical materials and communicating concepts effectively.</li>
                                        <li>Post secondary Education (Pure Maths and/Or Computing A level) (MATSEC) or equivalent OR</li>
                                        <li>A degree at level 6 (MQF/EQF) or equivalent in another subject together with a Post secondary Education (Pure Maths and/Or Computing A level) (MATSEC)<br>
                                        OR</li>
                                        <li>10 years of work experience in an IT related job paired with a strong interest in the field, together with a minimum level 4 qualification</li>
                                        </ol>
                                     </div>
                        </div>
                    </div>
                </div>
                        </li> --}}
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
                                                <p>The programme prepares students for the following entry-level
                                                    occupations:</p>
                                                <ol>

                                                    <li>1. Junior Software Developer/Engineer: <br>
                                                        Develop and maintain software applications and systems using
                                                        programming languages like Python. Collaborate with cross-functional
                                                        teams to design, implement, and test software solutions based on
                                                        client requirements.
                                                    </li>

                                                    <li>2. Junior Systems Analyst:<br>
                                                        Analyse business requirements and user needs to design and implement
                                                        IT solutions. Evaluate existing systems, identify areas for
                                                        improvement, and propose enhancements to streamline processes and
                                                        increase efficiency.
                                                    </li>

                                                    <li>3. Junior Web Developer:<br>
                                                        Design and develop web applications, websites, and e-commerce
                                                        platforms using frontend and backend technologies such as HTML/CSS,
                                                        JavaScript, and frameworks like Django or Flask. Ensure websites are
                                                        responsive, user-friendly, and optimised for performance across
                                                        different devices and browsers.
                                                    </li>

                                                    <li>4. Junior Database Administrator (DBA):<br>
                                                        Manage and maintain databases, including installation,
                                                        configuration, backup, and recovery. Optimise database performance,
                                                        troubleshoot issues, and implement security measures to protect data
                                                        integrity.
                                                    </li>

                                                    <li>5. Junior IT Support Specialist:<br>
                                                        Provide technical support and assistance to end-users,
                                                        troubleshooting hardware and software problems, and resolving
                                                        technical issues. Install, configure, and maintain computer systems,
                                                        peripherals, and software applications.
                                                    </li>

                                                    <li>6. Junior Quality Assurance (QA) Analyst/Tester:<br>
                                                        Develop and execute test plans, scenarios, and scripts to ensure the
                                                        quality and reliability of software products. Identify and report
                                                        software defects, collaborate with developers to resolve issues, and
                                                        ensure adherence to quality standards and best practices.
                                                    </li>

                                                    <li>7. Junior Data Analyst:<br>
                                                        Analyse and interpret data to extract meaningful insights and trends
                                                        using statistical techniques and data visualisation tools. Prepare
                                                        reports and presentations to communicate findings and
                                                        recommendations to stakeholders.
                                                    </li>

                                                    <li>8. Junior Technical Consultant:<br>
                                                        Provide expert advice and guidance to clients on technical
                                                        solutions, best practices, and industry trends. Assist with system
                                                        implementation, integration, and customisation to meet client
                                                        requirements.
                                                    </li>

                                                    <li>9. Junior Cybersecurity Analyst:<br>
                                                        Assist in monitoring and analysing security events and incidents to
                                                        detect and mitigate cyber threats. Assist in implementing security
                                                        measures, policies, and procedures to safeguard IT infrastructure
                                                        and data /assets against unauthorised access and attacks.
                                                    </li>

                                                </ol>
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>
                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="/assets/img/icon/faq_04.svg" alt=""></span>
                              RELATIONSHIP TO OCCUPATION
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">

                         <ul class="xb-list list-unstyled mb-55">
                            <h3>Relationship To Occupation</h3>
                                <ol>
                                <li>1. Junior Software Developer/Engineer</li>
                                <li>2. Junior Systems Analyst</li>
                                <li>3. Junior Web Developer</li>
                                <li>4. Junior Database Administrator (DBA)</li>
                                <li>5. Junior IT Support Specialist</li>
                                <li>6. Junior Quality Assurance (QA) Analyst/Tester</li>
                                <li>7. Junior Data Analyst</li>
                                <li>8. Junior Technical Consultant</li>
                                <li>9. Junior Cybersecurity Analyst</li>
                                </ol>
                            </ul>

                        </div>
                    </div>
                            </div>
                        </li> --}}
                            {{-- <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_06.svg" alt=""></span>
                                    PROGRAMME LEARNING OUTCOMES
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">

                                        <div class="course-single-content mt-25">

                                            <h3>Knowledge and Understanding</h3>
                                            <p>The learner will be able to:</p>

                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                 Master fundamental programming concepts and demonstrate proficiency in Python programming for solving computational problems and automating tasks.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                 Apply modular programming principles and develop debugging skills for efficient code organisation and error resolution.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                 Develop knowledge of formal logic principles, including propositional and predicate logic, enabling deductive reasoning and logical analysis.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                 Develop critical thinking skills for identifying logical fallacies, inconsistencies, and errors in reasoning, and apply formal logic concepts to real-world scenarios.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                 Demonstrate advanced reading comprehension and scientific writing skills for evaluating academic literature and communicating technical concepts effectively.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                 Apply citation and referencing techniques for proper documentation and communication of research findings.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                 Apply knowledge of software engineering methodologies and best practices for designing, developing, and maintaining software systems.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                 Develop knowledge of database management systems, relational database concepts, and SQL for designing and optimising databases.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                 Understand computer architecture principles and operating system concepts for managing hardware resources and ensuring system reliability.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                     Demonstrate proficiency in system-level programming, shell scripting, and command-line tools for troubleshooting and optimising systems.
                                                </li>
                                            </ul>

                                            <h3>Skills</h3>
                                            <p>The learner will be able to:</p>

                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                     Write Python programs proficiently to solve computational problems and automate tasks using modular programming principles.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                     Apply formal logic principles for deductive reasoning, logical analysis, and critical evaluation of arguments.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                     Demonstrate advanced reading, writing, and research skills for evaluating literature and communicating technical concepts effectively.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                     Apply software engineering methodologies to design, develop, and maintain high-quality software systems.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                     Design and optimise databases using SQL and relational database concepts.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                     Apply knowledge of computer architecture and operating systems to manage resources and ensure system performance and security.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                     Use system-level programming, shell scripting, and command-line tools to analyse and troubleshoot system issues.
                                                </li>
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

                                            <h3>Knowledge and Understanding</h3>
                                            <p>The learner will be able to:</p>

                                            <h4 class="mb-10">Programming Proficiency</h4>
                                            <ul class="xb-list list-unstyled mb-30">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Mastery of fundamental programming concepts and proficiency in Python
                                                    programming for solving computational problems and automating tasks.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Application of modular programming principles and development of
                                                    debugging skills for efficient code organisation and error resolution.
                                                </li>
                                            </ul>

                                            <h4 class="mb-10">Logical Reasoning and Critical Thinking</h4>
                                            <ul class="xb-list list-unstyled mb-30">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Develop knowledge on and explain formal logic principles, including
                                                    propositional and predicate logic, enabling deductive reasoning and
                                                    logical analysis.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Development of critical thinking skills for identifying logical
                                                    fallacies, inconsistencies, and errors in reasoning, and application of
                                                    formal logic concepts to real-world scenarios.
                                                </li>
                                            </ul>

                                            <h4 class="mb-10">Effective Communication and Research Skills</h4>
                                            <ul class="xb-list list-unstyled mb-30">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Advanced reading comprehension skills and proficiency in scientific
                                                    reading and writing for critically evaluating academic literature and
                                                    communicating technical concepts effectively.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Application of citation and referencing techniques for proper
                                                    documentation and communication of research findings to diverse
                                                    audiences.
                                                </li>
                                            </ul>

                                            <h4 class="mb-10">Software Development and Database Management</h4>
                                            <ul class="xb-list list-unstyled mb-30">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Knowledge of software engineering methodologies and best practices for
                                                    designing, developing, and maintaining software systems that meet user
                                                    requirements and quality standards.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Develop knowledge on and explain database management systems, relational
                                                    database concepts, and SQL for designing and optimising database schemas
                                                    and executing database operations effectively.
                                                </li>
                                            </ul>

                                            <h4 class="mb-10">Computer Systems Understanding and Troubleshooting</h4>
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Develop knowledge on and explain computer architecture principles and
                                                    operating system concepts for managing hardware resources, executing
                                                    processes, and ensuring system security and reliability.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Proficiency in system-level programming, shell scripting, and
                                                    command-line interface usage for analysing and troubleshooting
                                                    system-level issues and optimising system performance.
                                                </li>
                                            </ul>

                                            <h3>Skills</h3>
                                            <p>The learner will be able to:</p>

                                            <h4 class="mb-10">Proficient Programming Skills</h4>
                                            <ul class="xb-list list-unstyled mb-30">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Ability to proficiently write Python programs to solve computational
                                                    problems and automate tasks, demonstrating mastery of fundamental
                                                    programming concepts and modular programming principles.
                                                </li>
                                            </ul>

                                            <h4 class="mb-10">Logical and Critical Thinking Abilities</h4>
                                            <ul class="xb-list list-unstyled mb-30">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Mastery of formal logic principles, enabling deductive reasoning,
                                                    logical analysis, and critical thinking for identifying and evaluating
                                                    logical fallacies, inconsistencies, and errors in reasoning.
                                                </li>
                                            </ul>

                                            <h4 class="mb-10">Effective Communication and Research Competence</h4>
                                            <ul class="xb-list list-unstyled mb-30">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Advanced reading comprehension skills and proficiency in scientific
                                                    reading and writing for critically evaluating academic literature,
                                                    effectively communicating technical concepts, and properly documenting
                                                    research findings.
                                                </li>
                                            </ul>

                                            <h4 class="mb-10">Software Development and Database Management Proficiency</h4>
                                            <ul class="xb-list list-unstyled mb-30">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Competence in software engineering methodologies and best practices for
                                                    designing, developing, and maintaining software systems meeting user
                                                    requirements and quality standards.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Develop knowledge on and explain database management systems, relational
                                                    database concepts, and SQL for designing and optimising database schemas
                                                    and executing database operations efficiently.
                                                </li>
                                            </ul>

                                            <h4 class="mb-10">Comprehensive Understanding of Computer Systems</h4>
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Develop knowledge on and explain computer architecture principles and
                                                    operating system concepts for managing hardware resources, executing
                                                    processes, ensuring system security, and optimising system performance.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Proficiency in system-level programming, shell scripting, and
                                                    command-line interface usage for analysing and troubleshooting
                                                    system-level issues.
                                                </li>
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
                            <h3>Learning Hours</h3>
                             <p><strong>Hours per module:</strong></p>
                                <ul>
                                 <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Introduction to Formal Logic 250 hours (Contact Hours :50 | Self-Study :148 | Supervised, Placement and Tutorials :10 | Assessment :42 ).</li>
                                 <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Introduction to Programming with Python 250 hours (Contact Hours :50 | Self-Study :110 | Supervised, Placement and Tutorials : 10 | Assessment :80 )</li>
                                 <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Computer Architecture and Operating Systems 250 hours (Contact Hours :50 | Self-Study :148 | Supervised, Placement and Tutorials :10 | Assessment :42 ).</li>
                                 <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Introduction to Databases 250 hours (Contact Hours :50 | Self-Study :148 | Supervised, Placement and Tutorials :10 | Assessment :42 ).</li>
                                 <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Scientific reading and writing in Computer Science 250 hours (Contact Hours :50 | Self-Study :110 | Supervised, Placement and Tutorials : 10 | Assessment :80 )</li>
                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Software Engineering 250 hours (Contact Hours :50 | Self-Study :148 | Supervised, Placement and Tutorials :10 | Assessment :42 ).</li>
                                </ul>

                        </div>
                    </div>
                            </div>
                        </li> --}}
                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="/assets/img/icon/faq_06.svg" alt=""></span>
                               MODULE OUTCOMES
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                 <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">

                        <div class="elementor-widget-container">
							<h3>Business Skills</h3>
                        <ul>
<li>Define key terms and concepts in formal logic, such as propositions, truth values, logical operators, and inference rules.</li>
<li>Recall the basic principles and rules of logical reasoning, including modus ponens, modus tollens, and truth tables.</li>
<li>Recognize different types of logical fallacies and errors in reasoning.</li>
</ul><br>
<h3>Introduction to Programming with Python</h3>
<ul>
<li>Explain the purpose and functionality of different Python data structures, including lists, tuples, dictionaries, and sets.</li>
<li>Interpret code snippets and understand how they execute within the Python interpreter.</li>
<li>Comprehend the concept of object-oriented programming (OOP) and its implementation in Python.</li>
</ul><br>
<h3>Computer Architecture and Operating Systems</h3>
<ul>
<li>Explain the principles and mechanisms of computer system architecture, including von Neumann architecture, instruction execution cycle, and memory hierarchy.</li>
<li>Interpret the roles and responsibilities of an operating system, including process management, memory management, file system management, and I/O management.</li>
</ul><br>
<h3>Introduction to Databases</h3>
<ul>
<li>Explain the purpose and significance of databases in modern information systems, including data storage, retrieval, and manipulation.</li>
<li>Develop knowledge on and explain the relational model and its components, including entities, attributes, relationships, and constraints.</li>
<li>Interpret database schemas, entity-relationship diagrams (ERDs), and other visual representations of database structures.</li>
</ul><br>
<h3>Scientific reading and writing in Computer Science</h3>
<ul>
<li>Develop knowledge on and explain the structure and organization of research papers and technical reports.</li>
<li>Comprehend the purpose and significance of literature reviews in identifying gaps and trends in computer science research.</li>
<li>Interpret and explain the findings, methodologies, and conclusions presented in scientific literature.</li>
</ul><br>
<p>&nbsp;</p>
<h3>Software Engineering</h3>
<ul>
<li>Ability to create software requirements and specifications based on stakeholder needs</li>
<li>Develop knowledge on and explain of different software development life cycles and methodologies, and ability to select the most appropriate for a given project</li>
<li>Ability to design software systems and architectures that meet performance, scalability, and maintainability requirements</li>
</ul><br>

                        </div>
                    </div>
                            </div>
                        </li> --}}
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_06.svg" alt=""></span>
                                    TEACHING, LEARNING, AND ASSESSMENT
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">

                                        <div class="course-single-content mt-25">

                                            <h3>General Pedagogical Methods</h3>
                                            <p>
                                                When it comes to pedagogical methods, we have included quite a variety of
                                                student-centric methods, to cater for different learning styles. All
                                                components of the programmes will be delivered face-to-face. Our modes of
                                                delivery include lectures, tutorials, group work, project work, hackathons
                                                and competitions.
                                            </p>
                                            <p>
                                                In our classes with the students, we will draw from academic and
                                                professional literature, present real-world case studies, present current
                                                affairs, show videos such as TED talks, invite experts on the topic as guest
                                                speakers, and ask students to actively participate in their own learning by
                                                participating in class, as well as carrying out their own reading. In
                                                addition, students will be asked to prepare questions and comments on
                                                current affairs or on an agreed article (academic or professional) to be
                                                discussed during tutorials.
                                            </p>
                                            <p>
                                                For students who will require additional assistance, our lecturers can also
                                                be reached by email to support the students in their learning process.
                                            </p>

                                            <h3>General Assessment Methods</h3>
                                            <p>
                                                When it comes to assessment methods, we have included quite a variety that
                                                will allow learners with different learning styles and abilities to complete
                                                the programme successfully. Students will also have to prepare individual
                                                and team reports and presentations, apart from written and multiple-choice
                                                examinations. Most modules have a heavy assignment component which vary from
                                                term papers to implementing algorithms stemming from the unit.
                                            </p>

                                            <h3>Grading and Progression</h3>
                                            <p>
                                                For each module, students are required to achieve the minimum pass mark.
                                                Students who fail the module have an opportunity to resit. Should the
                                                student fail a second time, they will need to repeat the complete module.
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_02.svg" alt=""></span>
                                    EXIT AWARDS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body font pb-25">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <ul class="xb-list list-unstyled mb-25">

                                                <li>1. Undergraduate Certificate in Computer Science (MQF/EQF Level 5, 30
                                                    ECTS) —
                                                    requires successful completion of: (a) Introduction to Formal Logic (10
                                                    ECTS), (b)
                                                    Introduction to Programming with Python (10 ECTS), (c) Introduction to
                                                    Databases
                                                    (10 ECTS).</li>
                                                <li>2. Award in Introduction to Formal Logic (Undergraduate Diploma in
                                                    Computer Science)
                                                    (MQF/EQF Level 5, 10 ECTS).</li>
                                                <li>3. Award in Introduction to Programming with Python (Undergraduate
                                                    Diploma in
                                                    Computer Science) (MQF/EQF Level 5, 10 ECTS).</li>
                                                <li>4. Award in Computer Architecture and Operating Systems (Undergraduate
                                                    Diploma in
                                                    Computer Science) (MQF/EQF Level 5, 10 ECTS).</li>
                                                <li>5. Award in Introduction to Databases (Undergraduate Diploma in Computer
                                                    Science)
                                                    (MQF/EQF Level 5, 10 ECTS).</li>
                                                <li>6. Award in Scientific Reading and Writing in Computer Science
                                                    (Undergraduate
                                                    Diploma in Computer Science) (MQF/EQF Level 5, 10 ECTS).</li>
                                                <li>7. Award in Software Engineering (Undergraduate Diploma in Computer
                                                    Science)
                                                    (MQF/EQF Level 5, 10 ECTS).</li>
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>


            </section>
            <section class="course_details_section section_space pb-0">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="course_details_content">
                                <div class="course_details_item">
                                    <p>
                                    <h3 style="color: #a52a2a">Join Ascencia</h3>
                                    </p>
                                    <h4 class="details_item_title">Admission Process</h4>
                                    <div class="details_item_desc">

                                        <p>All students interested in further educational progress hold a level 4 or Level 5
                                            at least 120 ECTS or equivalent.</p>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="admission_process_wrapper">
                                                    <div class="process_step_card mb-3">
                                                        <div class="step_number">1</div>
                                                        <div class="step_content">
                                                            <h5>STEP 1 - Evaluation of credentials</h5>
                                                        </div>
                                                    </div>
                                                    <div class="process_step_card mb-3">
                                                        <div class="step_number">2</div>
                                                        <div class="step_content">
                                                            <h5>STEP 2 - Application confirmation</h5>
                                                        </div>
                                                    </div>
                                                    <div class="process_step_card mb-3">
                                                        <div class="step_number">3</div>
                                                        <div class="step_content">
                                                            <h5>STEP 3 - Selection interview</h5>
                                                        </div>
                                                    </div>
                                                    <div class="process_step_card mb-3">
                                                        <div class="step_number">4</div>
                                                        <div class="step_content">
                                                            <h5>STEP 4 - Admission</h5>
                                                        </div>
                                                    </div>
                                                    <div class="process_step_card mb-3">
                                                        <div class="step_number">5</div>
                                                        <div class="step_content">
                                                            <h5>STEP 5 - Enrollment</h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <style>
                .admission_process_wrapper {
                    margin-top: 30px;
                }

                .process_step_card {
                    background: #fff;
                    border: 1px solid #e0e0e0;
                    border-radius: 8px;
                    padding: 20px;
                    display: flex;
                    align-items: center;
                    transition: all 0.3s ease;
                    position: relative;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                }

                .process_step_card:hover {
                    transform: translateX(10px);
                    box-shadow: 0 5px 20px rgba(139, 0, 0, 0.15);
                    border-color: #8B0000;
                }

                .step_number {
                    width: 50px;
                    height: 50px;
                    background: #8B0000;
                    color: #fff;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 20px;
                    font-weight: bold;
                    margin-right: 20px;
                    flex-shrink: 0;
                }

                .step_content h5 {
                    color: #333;
                    font-size: 16px;
                    font-weight: 600;
                    margin: 0;
                }

                .process_step_card:hover .step_number {
                    background: #A52A2A;
                }

                .process_step_card:hover .step_content h5 {
                    color: #8B0000;
                }
            </style>
            <!-- course single end -->


        </main>
        <!-- main area end  -->


    </div>
@endsection
