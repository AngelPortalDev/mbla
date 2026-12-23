@extends('layouts.app') @section('content')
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
                <div class="loader-icon">
                    <img src="{{ asset('/assets/img/logo/preloader.png') }}" alt="preloader" />
                </div>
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
                    <input type="search" class="search-field" placeholder="Search …" value="" name="s" />
                    <button type="submit" class="search-submit">
                        <i class="far fa-search"></i>
                    </button>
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
                        <h1 class="breadcrumb__title_h1">Bachelor of Science (B.Sc.) in Computer Science</h1>
                        <!-- <p class="breadcrumb__desc">Explore Our Comprehensive Programme</p> -->
                    </div>
                </div>
            </section>
            <!-- breadcrumb end -->

            <!-- course single start -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <img src="/assets/img/course/BA-B.webp" alt="Students collaborating on coding and software development during the Bachelor of Science in Computer Science programme at Ascencia Malta" />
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
                                    <li><span><img src="/assets/img/icon/ci_02.svg" alt="" />Intakes:</span><span
                                            class="ml-10">Jan/Apr/Jul/Oct</span>
                                    </li>
                                    <li>
                                        <span><img src="/assets/img/icon/ci_03.svg" alt="" />Duration:</span><span>3
                                            years</span>
                                    </li>
                                    <li>
                                        <span><img src="/assets/img/icon/ci_04.svg" alt="" />ECTS:</span><span>180
                                            credits</span>
                                    </li>
                                    <li>
                                        <span><img src="/assets/img/icon/ci_05.svg"
                                                alt="" />Mode:</span><span>Face-to-face</span>
                                    </li>
                                    <li>
                                        <span><img src="/assets/img/icon/ci_06.svg"
                                                alt="" />Language:</span><span>British
                                            English</span>
                                    </li>
                                    <li>
                                        <span><img src="/assets/img/icon/ci_07.svg" alt="" />MQF Level /
                                            EQF Level :</span><span>Level 6</span>
                                    </li>

                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">EU Students Fees
                                            :</span><span>€4,000/Year</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Non-EU Students Fees
                                            :</span><span>€7,000/Year</span></li>
                                </ul>
                                <div class="sidebar-btn mt-35">
                                    <a class="thm-btn" href="{{ url('enrol-form') }}" target="_blank"
                                        style="color:#ffffff">Enrol Now
                                    </a>
                                </div>
                                <div class="course-sidebar__social-wrap ul_li mt-25">
                                    <h4>Share on :</h4>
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
                                <!-- <div class="course-meta mt-none-30 ul_li mb-35">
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
                                </div> -->
                                <!-- <h1 class="course-single-content_h1">Bachelor of Science (B.Sc.) in Computer Science</h1> -->
                                 <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>

                                <p>
                                    The Bachelor of Science in Computer Science is a three-year,
                                    full-time programme totalling 180 ECTS, designed to provide
                                    students with the scientific foundations, technical skills, and
                                    professional autonomy required for an MQF/EQF Level 6 graduate.
                                    The programme aims to transform students into specialised
                                    problem-solvers who can analyse and innovate within the rapidly
                                    evolving global technology landscape.
                                </p>
                                <p>
                                    This is achieved through mandatory scientific training,
                                    theoretical depth, practical application, progressive
                                    specialisation, and a capstone project. The Scientific Reading
                                    and Writing in Computer Science module in Year 1 is compulsory,
                                    providing essential skills to critically evaluate academic
                                    papers, synthesise complex information, and formally document
                                    research findings. Modules in Algorithms, Discrete Mathematics,
                                    and Formal Logic enforce the rigorous mathematical and
                                    analytical framework underlying all of computer science.
                                    Hands-on lab sessions, coding projects, and hackathons translate
                                    theory into practical competence across programming, databases,
                                    networking, and software engineering.
                                </p>
                                <p>
                                    In Year 3, students choose one elective module from a curated
                                    set of four advanced topics: Computer Vision, Blockchain and
                                    Cryptocurrencies, Robotics, or Advanced Software Engineering.
                                    This elective provides a controlled degree of specialisation
                                    aligned with the student's career aspirations while preserving
                                    the programme's comprehensive scope. The Capstone Project is a
                                    team-based, 10-ECTS module integrating knowledge and skills
                                    acquired from previous modules into a substantial, independently
                                    developed project that demonstrates MQF Level 6 competence.
                                </p>
                                <!-- <p>
                                    In Year 3, students choose one elective module from a curated set of four advanced topics: Computer Vision, Blockchain and Cryptocurrencies, Robotics, or Advanced Software Engineering. This elective provides a controlled degree of specialisation aligned with the student's career aspirations while preserving the programme's comprehensive scope. The Capstone Project is a team-based, 10-ECTS module integrating knowledge and skills acquired from previous modules into a substantial, independently developed project that demonstrates MQF Level 6 competence.
                                </p> -->

                                <!-- <p>Our degree will give you the skills and practical experience you need to pursue projects with international organizations in different fields.</p>
                                <h3>About the Bachelor in Computer Science</h3>
                                <p>The Bachelor of Science (B.Sc.) in Computer Science blended delivery is a robust model designed to satisfy all formal academic requirements,including 900 mandated Contact Hours, through an optimal combination of 80% face-to-face engagement and 20% online synchronous classes. This flexible approach empowers students to prioritise different learning methods, ensuring they gain essential professional expertise in collaborative development and complex infrastructure troubleshooting.

                                    Mandatory Face-to-Face Tutorials and Workshops (80%): These form the program’s core, offering the primary setting for hands-on labs,in-depth problem-solving, and immediate instructor support. They facilitate high-fidelity group interaction, which is critical for practical skill development.
                                    Mandatory Synchronous Online Lectures (20%): Delivered live, these classes cover essential theoretical concepts, allowing for real-time Q&A and providing a more flexible attendance option for structured learning.

                                    </p> -->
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
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="course-single-content">
                                <!-- <p>
                                    In Year 3, students choose one elective module from a curated
                                    set of four advanced topics: Computer Vision, Blockchain and
                                    Cryptocurrencies, Robotics, or Advanced Software Engineering.
                                    This elective provides a controlled degree of specialisation
                                    aligned with the student's career aspirations while preserving
                                    the programme's comprehensive scope. The Capstone Project is a
                                    team-based, 10-ECTS module integrating knowledge and skills
                                    acquired from previous modules into a substantial, independently
                                    developed project that demonstrates MQF Level 6 competence.
                                </p> -->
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
            <section class="faq pt-115 pb-115" data-bg-color="#F1F1E9" style="background-color: rgb(241, 241, 233)">
                <div class="container">
                    <!-- <div class="section-title text-center mb-60">
                        <span class="sub-title">Our academics offerings</span>
                        <h2 class="title">Tuition &amp; Fees</h2>
                    </div> -->
                    <div class="faq-inner">
                        <ul class="accordion_box clearfix">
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
                                            <p>3 years</p>
                                        <h3>Mode</h3>
                                            <p>Face-to-face</p>
                                        <h3>Next start date</h3>
                                            <p>Jan, Apr, Jul, Oct</p>
                                            <h3>Address where the program will be delivered</h3>
                                            <p>23, Vincenzo Dimech Street, Paris, Malta</p>
                                            <h3>Language of instruction</h3>
                                            <p>English language</p>
                                            <h3>Assessment</h3>
                                            <p>A continuous assessments cover evaluation in the following forms: oral presentation, structured response to a question, structured writing, research, etc. And end-of-module assessment: Written – 2 hr</p>
                                            <h3>MQF Level </h3>
                                            <p>Level 6</p>
                                            <h3>ACCREDITING BODY</h3>
                                            <p>Malta Further & Higher Education Authority</p>
                                            <h3>ECTS</h3>
                                            <p>180 Credits</p>
                                            <h3>Accreditation category</h3>
                                            <p>Higher Education Programme</p>

                                        </div>
                                    </div>

                                </div>
                            </li> -->

                            <!-- PROGRAMME OVERVIEW -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="{{ asset('/assets/img/icon/faq_01.svg') }}"
                                            alt=""></span>
                                    PROGRAMME OVERVIEW
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body font">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <style>
                                                .programme-overview-table th,
                                                .programme-overview-table td {
                                                    background-color: rgb(241, 241, 233) !important;
                                                }
                                            </style>
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-25 programme-overview-table"
                                                    style="background-color: rgb(241, 241, 233)">
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row">Programme Title</th>
                                                            <td>
                                                                Bachelor of Science (BSc) in Computer Science
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Programme Code</th>
                                                            <td>BSC-CS</td>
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
                                                            <td>6</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Total ECTS</th>
                                                            <td>180</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Total Learning Hours</th>
                                                            <td>4500</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Contact Hours</th>
                                                            <td>900</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">
                                                                Supervised Placement/Practice Hours
                                                            </th>
                                                            <td>36</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Self-Study Hours</th>
                                                            <td>2673</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Assessment Hours</th>
                                                            <td>891</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Delivery</th>
                                                            <td>Face to Face / Online</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Attendance</th>
                                                            <td>Full-Time / Part-Time</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Full-Time)</th>
                                                            <td>3 Years (36 Months)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Part-Time)</th>
                                                            <td>6 Years (72 Months)</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Target Audience</th>
                                                            <td>Ages 19+</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Language of Instruction</th>
                                                            <td>English</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Delivery Address</th>
                                                            <td><strong>Paris Campus :</strong> 50 avenue des Champs-Élysées, 75008
                                                                Paris, France.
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

                            <!-- PROGRAMME STRUCTURE -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="{{ asset('/assets/img/icon/faq_02.svg') }}"
                                            alt="" /></span>
                                    PROGRAMME STRUCTURE
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body font">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <style>
                                                .programme-overview-table th,
                                                .programme-overview-table td {
                                                    background-color: rgb(241, 241, 233) !important;
                                                }
                                            </style>
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-25 programme-overview-table"
                                                    style="background-color: rgb(241, 241, 233)">
                                                    <tbody>

                                                        <!-- head row -->
                                                        <tr>
                                                            <th scope="row">Module Code</th>
                                                            <th scope="row">Module Title</th>
                                                            <!-- <th scope="row">C/E</th> -->
                                                            <th scope="row">ECTS </th>
                                                            {{-- <th scope="row">MQF </th> --}}
                                                            <th scope="row">Mode of Teaching</th>
                                                            <th scope="row">Mode of Assessment</th>
                                                        </tr>

                                                        <!-- Year 1 -->
                                                        <tr style="background-color: #333;">
                                                            <td colspan="7"><strong>Year 1 (60 ECTS)</strong></td>
                                                        </tr>

                                                        <!-- data rows -->
                                                        <tr>
                                                            <td>BSC-CS-D1</td>
                                                            <td>Introduction to Formal Logic</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D2</td>
                                                            <td>Introduction to Programming in Python</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D3</td>
                                                            <td>Computer System Architecture and Operating Systems</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D4</td>
                                                            <td>Introduction to Databases</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D5</td>
                                                            <td>Scientific Reading and Writing for Computer Science</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D6</td>
                                                            <td>Software Engineering</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>

                                                        <!-- Year 2 -->
                                                        <tr style="background-color: #333;">
                                                            <td colspan="7"><strong>Year 2 (60 ECTS)</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D7</td>
                                                            <td>Algorithms and Data Structures</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D8</td>
                                                            <td>Object-Oriented Programming</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D9</td>
                                                            <td>Discrete Mathematics for Computer Science</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D10</td>
                                                            <td>Computer Networks and Distributed Systems</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D11</td>
                                                            <td>Web Development and Technologies</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D12</td>
                                                            <td>Human-Computer Interaction (HCI)</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>

                                                        <!-- Continue Year 3 -->
                                                        <tr style="background-color: #333;">
                                                            <td colspan="7"><strong>Year 3 (60 ECTS - 50 Compulsory + 10
                                                                    Elective)</strong></td>
                                                        </tr>

                                                        <tr>
                                                            <td>BSC-CS-D13</td>
                                                            <td>Artificial Intelligence and Machine Learning</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D14</td>
                                                            <td>Software Project</td>
                                                            <!-- <td>C</td> -->
                                                            <td>20</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Project Supervision</td>
                                                            <td>Project Report, Presentation</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D15</td>
                                                            <td>Cybersecurity and Ethical Hacking</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>

                                                        <tr>
                                                            <td>BSC-CS-D16</td>
                                                            <td>Parallel and Cloud Computing</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D17</td>
                                                            <td>Capstone Project</td>
                                                            <!-- <td>C</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D18</td>
                                                            <td>Computer Vision</td>
                                                            <!-- <td>E</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D19</td>
                                                            <td>Blockchain and Cryptocurrencies</td>
                                                            <!-- <td>E</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D20</td>
                                                            <td>Robotics</td>
                                                            <!-- <td>E</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BSC-CS-D21</td>
                                                            <td>Advanced Software Engineering</td>
                                                            <!-- <td>E</td> -->
                                                            <td>10</td>
                                                            {{-- <td>6</td> --}}
                                                            <td>Lectures, Tutorials, Lab Sessions</td>
                                                            <td>Assignment</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- TARGET GROUP AND ENTRY REQUIREMENTS -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_03.svg" alt=""></span>
                                    TARGET GROUP AND ENTRY REQUIREMENTS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <!-- <h3>Target Group and Entry Requirements</h3> -->

                                            <ul class="xb-list list-unstyled mb-25">
                                                <h3>Target Group</h3>
                                                <p>
                                                    This programme is designed for a diverse target group
                                                    who possess IT-related education and English
                                                    proficiency. To manage the wide range of prior
                                                    competence inherent in this group, all students must
                                                    complete a Diagnostic Phase upon enrolment. Ascencia
                                                    Malta offers the Ascend Programme that helps students
                                                    prepare via the Ascend Digital Skills bridging course if
                                                    they need additional preparation before the programme
                                                    starts. This ensures foundational knowledge is
                                                    standardised, preventing issues with varying skill
                                                    levels in core modules.
                                                </p>
                                            </ul>

                                            <ul class="xb-list list-unstyled mb-25">
                                                <h3>Entry Requirements</h3>
                                                <p>
                                                    B2-level English proficiency (IELTS 6.0, TOEFL iBT 78, or equivalent),
                                                    plus post-secondary
                                                    qualifications in Maths and/or Computing, or an MQF/EQF Level 6 degree
                                                    with relevant
                                                    qualifications, or a minimum of 2 years of IT-related professional
                                                    experience (subject to approval).
                                                </p>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- RELATIONSHIP TO OCCUPATION -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_04.svg" alt=""></span>
                                    RELATIONSHIP TO OCCUPATION
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <p>
                                                The BSc in Computer Science programme prepares students for the following
                                                occupations:
                                            </p>
                                            <ul class="xb-list list-unstyled mb-15">
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Software Engineer / Developer
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Systems Architect / Engineer
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Data Scientist / Data Analyst
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Machine Learning / AI Engineer
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Cybersecurity Specialist / Analyst
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Cloud Solutions Architect / DevOps Engineer
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    IT Consultant / Technical Project Manager
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Product Manager
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Quality Assurance / Test Engineer
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Research Scientist / Academic
                                                </li>
                                            </ul>
                                            <p>
                                                The programme is designed around a two-tiered professional preparation model
                                                ensuring
                                                that the required 180 ECTS covers both the general scope of the field and
                                                provides the
                                                necessary depth for high-level specialist roles, in compliance with MQF
                                                Level 6
                                                requirements.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- PROGRAMME LEARNING OUTCOMES -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_06.svg" alt=""></span>
                                    PROGRAMME LEARNING OUTCOMES
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">

                                        <!-- Knowledge and Understanding -->
                                        <div class="course-single-content mt-25">
                                            <h3>
                                                Knowledge and Understanding
                                            </h3>
                                            <p>
                                                Upon completion of this programme, learners will have acquired knowledge and
                                                understanding of:
                                            </p>
                                            <ul class="xb-list list-unstyled mb-15">
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Basics of propositional and predicate logic.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Logical connectives, truth tables, and quantifiers.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Formal proofs, logical reasoning, and set theory.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Python syntax, data types, and control structures.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Functions, recursion, and object-oriented programming basics.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Error handling, file manipulation, and working with libraries.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Von Neumann architecture, CPU, memory, and I/O.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Process management, threading, and synchronization.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    File systems, virtual memory, and basic shell scripting.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Relational database concepts (tables, primary/foreign keys).
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    SQL queries: SELECT, INSERT, UPDATE, DELETE, JOIN.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    ACID properties, normalization, and indexing.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Research methodologies and academic writing structure.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    How to critically evaluate and summarize scientific papers.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Citation styles, referencing, and plagiarism avoidance.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Software development life cycle (SDLC).
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Agile methodologies, version control (Git), and testing.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    UML diagrams and software design principles (SOLID).
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Time and space complexity (Big-O notation).
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Sorting (MergeSort, QuickSort), searching (binary search).
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Data structures: linked lists, stacks, queues, trees, graphs.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    OOP principles: encapsulation, inheritance, polymorphism.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Abstract classes, interfaces, and design patterns.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Exception handling and memory management in OOP.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Combinatorics, permutations, and probability.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Graph theory: adjacency lists, shortest path algorithms.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Boolean algebra, finite automata, and formal languages.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    OSI, TCP/IP models, network protocols.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Routing, switching, and wireless networking concepts.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Basics of distributed computing and fault tolerance.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    HTML, CSS, JavaScript, and front-end frameworks (React, Vue).
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Backend development with Node.js, Flask, or Django.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    RESTful APIs, authentication, and web security concepts.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Principles of user-centered design and usability testing.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Prototyping, wireframing, and accessibility guidelines.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Cognitive psychology in HCI and human perception models.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Supervised, unsupervised, and reinforcement learning.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Neural networks, deep learning, and natural language processing.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    AI ethics, bias in machine learning, and real-world applications.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    NoSQL databases (MongoDB, Cassandra, Firebase).
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Big Data frameworks (Hadoop, Spark) and ETL processes.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Data warehousing, indexing, and distributed database management.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Cybersecurity principles, threat modeling, and cryptography.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Penetration testing, malware analysis, and secure coding practices.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Compliance with cybersecurity regulations (GDPR, ISO 27001).
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Basics of multithreading, parallel algorithms, and GPU computing.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Cloud service models (IaaS, PaaS, SaaS) and virtualization.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Serverless computing, Kubernetes, and microservices architecture.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Industry-based problem-solving and software development.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Application of software engineering methodologies.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Technical documentation, testing, and deployment.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Computer Vision: Image processing, feature extraction, object detection.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Blockchain and Cryptocurrencies: Distributed ledger technologies,
                                                    consensus mechanisms, and smart contracts.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Robotics: Autonomous systems, sensor fusion, motion planning.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Advanced Software Engineering: DevOps, CI/CD, large-scale software
                                                    architecture, and microservices.
                                                </li>
                                            </ul>
                                        </div>

                                        <!-- Skills -->
                                        <div class="course-single-content mt-25">
                                            <h3>
                                                Skills
                                            </h3>
                                            <p>
                                                Upon completion of this programme, learners will have acquired the following
                                                skills:
                                            </p>
                                            <ul class="xb-list list-unstyled mb-15">
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Construct and evaluate logical arguments.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Apply formal proofs and truth tables in problem-solving.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Use propositional and predicate logic in computing applications.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Write clean, efficient Python programs.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Debug and troubleshoot code effectively.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Implement basic algorithms and data structures.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Analyze CPU performance and memory management techniques.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Use basic shell scripting for process automation.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Manage file systems and OS-level configurations.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Design and normalize relational database schemas.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Write and optimize SQL queries for data retrieval and management.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Perform basic database administration tasks.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Critically analyze and summarize academic papers.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Write structured technical reports and research papers.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Use proper citation and referencing techniques.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Apply Agile development methodologies in projects.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Use Git for version control and collaborative development.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Implement software design principles in coding projects.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Implement efficient sorting and searching algorithms.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Optimize code using appropriate data structures.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Analyze time and space complexity of algorithms.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Develop modular, maintainable applications using OOP principles.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Use design patterns to improve software architecture.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Implement exception handling and unit testing.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Solve problems using combinatorial techniques.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Apply graph theory to networking and pathfinding problems.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Use Boolean algebra to design digital circuits.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Configure basic network protocols and troubleshoot connectivity issues.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Develop simple client-server applications.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Implement basic distributed computing solutions.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Build responsive web applications using HTML, CSS, JavaScript.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Develop RESTful APIs and handle authentication.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Optimize front-end and back-end performance.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Conduct user research and usability testing.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Create wireframes and prototypes using design tools.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Implement accessibility and UX best practices in web applications.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Develop machine learning models using leading frameworks such as
                                                    TensorFlow and PyTorch.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Preprocess and analyze datasets for AI applications.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Optimize and fine-tune deep learning models.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Manage and query large-scale NoSQL databases.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Work with big data processing frameworks like Hadoop and Spark.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Implement efficient indexing and distributed storage solutions.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Perform penetration testing and vulnerability assessments.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Implement cryptographic techniques to secure applications.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Analyze and mitigate cyber threats in real-world scenarios.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Develop parallel algorithms for high-performance computing.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Deploy and manage cloud-based applications on AWS, Azure, or Google
                                                    Cloud.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Use containerization (Docker, Kubernetes) for scalable applications.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Design and implement a full-scale software or AI-based system.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Follow best practices in testing, deployment, and project documentation.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Present and defend project outcomes to a technical audience.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Computer Vision: Implement image recognition and object detection
                                                    models.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Blockchain and Cryptocurrencies: Develop and deploy functional smart
                                                    contracts on a distributed ledger platform.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Robotics: Program robotic systems for autonomous operations.
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Advanced Software Engineering: Apply CI/CD pipelines and DevOps
                                                    practices.
                                                </li>
                                            </ul>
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
                                            <h3>General Pedagogical Methods</h3>
                                            <p>
                                                In-Person Learning: Sessions feature traditional lectures covering
                                                theoretical principles,
                                                terminology, and best practices. These sessions use multimedia
                                                presentations, real-world
                                                examples, and case studies to engage students actively. Students participate
                                                in tutorials,
                                                project work, hackathons, and competitions, which foster a collaborative and
                                                dynamic
                                                learning environment.
                                            </p>
                                            <p>
                                                Online Learning: The online delivery model rigorously accounts for contact
                                                hours through a
                                                verified blend of mandatory synchronous live tutorials and asynchronous,
                                                tutor-led
                                                personalised feedback on all student submissions. Recorded video lectures
                                                deliver core
                                                content, accompanied by individual exercises designed for self-paced
                                                learning, with email
                                                support for any questions or challenges encountered during the online
                                                learning process.
                                            </p>

                                            <h3>General Assessment Methods</h3>
                                            <p>
                                                A variety of assessment methods are employed to allow learners with
                                                different learning
                                                styles and abilities to complete the programme successfully. Students
                                                prepare individual and
                                                team reports and presentations (where specified), apart from written and
                                                multiple-choice
                                                examinations. Most modules have a heavy assignment component which varies
                                                from term
                                                papers to implementing algorithms stemming from the unit.
                                            </p>
                                            <p>
                                                Formative assessments include quizzes, class discussions, and draft
                                                submissions.
                                                Summative assessments include assignments, examinations, projects, and
                                                presentations.
                                                Assessments are designed to test both theoretical understanding and
                                                practical application of
                                                concepts.
                                            </p>

                                            <h3>Grading and Progression</h3>
                                            <p>
                                                For each module, students are required to achieve the minimum pass mark.
                                                Students who
                                                fail the module have an opportunity to resit. Should the student fail a
                                                second time, they will
                                                need to repeat the complete module.
                                            </p>
                                            <p>
                                                To be promoted to the following year, students must have passed all the
                                                previous year
                                                credits. The Capstone Project is the terminal, 10-ECTS module of the
                                                programme,
                                                specifically designed to validate the student's final attainment of all
                                                programme learning
                                                outcomes and demonstrate independent operation at MQF Level 6 autonomy.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- EXIT AWARDS -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_02.svg" alt=""></span>
                                    EXIT AWARDS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <p>
                                                Bachelor of Science (BSc) in Computer Science — MQF/EQF Level 6, 180 ECTS
                                            </p>
                                            <p>
                                                To complete the Bachelor of Science (BSc) in Computer Science, the student
                                                must
                                                successfully validate all 18 compulsory modules (170 ECTS) and one elective
                                                module (10
                                                ECTS) from the Year 3 elective pool.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- Programme Units -->
                            {{--
						<li class="accordion block">
							<div class="acc-btn">
								<span class="qus"><img src="/assets/img/icon/faq_02.svg" alt="" /></span>
								Programme Units
								<span class="arrow"><span></span></span>
							</div>

							<div class="acc_body">
								<div class="col-lg-12 mt-30">
									<div class="course-single-content mt-25">
										<p>
											The full-time The Bachelor of Science (B.Sc.) in Computer
											Science will be carried out over an 36-months period, into
											6 semesters and will be structured as follows:
										</p>
										<h3>YEAR 1 (12 MONTHS / 60 ECTS)</h3>
										<ul class="xb-list list-unstyled mb-55">
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S1.1 –
												Introduction to Formal Logic
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S1.2 –
												Introduction to Programming with Python
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S1.3 –
												Computer Architecture and Operating Systems
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S1.4
												-Introduction to Databases
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S1.5 –
												Scientific reading and writing in Computer
												Science
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S1.6 –
												Software Engineering
											</li>
										</ul>

										<h3>YEAR 2 (12 MONTHS / 60 ECTS)</h3>
										<ul class="xb-list list-unstyled mb-55">
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S2.1 –
												Algorithms and Data Structures – (Prerequisites:
												Introduction to Programming with Python, Discrete
												Mathematics)
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S2.2 –
												Object-Oriented Programming – (Prerequisites:
												Introduction to programming with Python, Software
												Engineering)
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S2.3 –
												Discrete Mathematics for Computer Science
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S2.4 –
												Computer Networks and Distributed Systems
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S2.5 – Web
												Development and Technologies
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S2.6 –
												Human-Computer Interaction (HCI)
											</li>
										</ul>

										<h3>YEAR 3 (12 MONTHS / 60 ECTS)</h3>
										<ul class="xb-list list-unstyled mb-55">
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S3.1 –
												Artificial Intelligence and Machine Learning
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S3.2 –
												Advanced Databases and Big Data –
												(Prerequisites: Introduction to Databases, Algorithms
												and Data Structures)
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S3.3 –
												Cybersecurity and Ethical Hacking
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S3.4 –
												Parallel and Cloud Computing
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S3.5 –
												Capstone Project – (Prerequisites: Successful
												completion of all Year 1 and Year 2 modules)
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S3.6 –
												Elective Modules (one of below):
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S3.6.1-
												Computer Vision
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S3.6.2-
												Blockchain and Cryptocurrencies
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S3.6.3-
												Robotics
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>S3.6.4 –
												Advanced Software Engineering
											</li>
										</ul>
									</div>
								</div>
							</div>
						</li>
						--}}

                            <!-- Our Mission & Values -->
                            {{--
						<li class="accordion block">
							<div class="acc-btn">
								<span class="qus"><img src="/assets/img/icon/faq_05.svg" alt="" /></span>
								Our Mission & Values
								<span class="arrow"><span></span></span>
							</div>
							<div class="acc_body">
								<div class="col-lg-12 mt-30">
									<div class="course-single-content mt-25">
										<ul class="xb-list list-unstyled mb-55">
											<h3>Lifting Learners Higher & Further</h3>
											<p>
												Achieving your potential is Ascencia’s ambition. Through
												individualized monitoring of students, our teams are at
												the service of your future: come and present your
												projects to us, and we will do everything possible to
												help you make them a reality.
											</p>
											<p>
												Our training courses are based on a participatory and
												innovative pedagogy based on the value of example and
												constant exchange between learners and experienced
												professionals. The realities of corporate life lie at
												the very heart of the personalized learning methods we
												employ. They are intended to identify potential and
												foster the vocations of managers and business
												developers.
											</p>
											<h3>Excellence, a Priority for Ascencia Malta</h3>
											<p>
												Excellence is also embodied in our speakers, whom we
												recruit from among the best professionals in order to
												teach the company’strades as they are practiced.
											</p>
										</ul>
									</div>
								</div>
							</div>
						</li>
						--}}

                            <!-- STUDYING BENEFITS -->
                            {{--
						<li class="accordion block">
							<div class="acc-btn">
								<span class="qus"><img src="/assets/img/icon/faq_06.svg" alt="" /></span>
								STUDYING BENEFITS
								<span class="arrow"><span></span></span>
							</div>
							<div class="acc_body">
								<div class="col-lg-12 mt-30">
									<div class="course-single-content mt-25">
										<ul class="xb-list list-unstyled mb-55">
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>Gain a
												globally recognized degree taught in English
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>Emerging
												business tech career opportunities
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>No language
												barrier
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>Schengen
												country
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>Easy visa
												process
											</li>
											<h3>Accreditation Category:</h3>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>Higher
												Education Programme MQF Level 6 equivalent to
												EQF Level 6
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>MQF (Malta
												Quality Framework)
											</li>
											<li>
												<span><img src="/assets/img/icon/check-2.svg" alt="" /></span>EQF
												(European Quality Framework)
											</li>
										</ul>
									</div>
								</div>
							</div>
						</li>
						--}}
                        </ul>
                    </div>
                </div>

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
                        border-color: #8b0000;
                    }

                    .step_number {
                        width: 50px;
                        height: 50px;
                        background: #8b0000;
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
                        background: #a52a2a;
                    }

                    .process_step_card:hover .step_content h5 {
                        color: #8b0000;
                    }
                </style>
            </section>

            <!-- Join Ascencia - Admission Process -->
            <section class="course_details_section section_space pb-0">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="course_details_content">
                                <div class="course_details_item">
                                    <h3 style="color: #a52a2a">Join Ascencia</h3>
                                    <h4 class="details_item_title">Admission Process</h4>
                                    <div class="details_item_desc">

                                        <p style="font-size: 16px;">
                                            The applicant must hold a Baccalaureate or RNCP Level IV
                                            diploma. Applicants who do not hold the diploma mentioned
                                            above or qualification but have more than two years of
                                            experience in a managerial, commercial or marketing role
                                            may be admitted (at the discretion of the Training
                                            Committee).
                                        </p>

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

            <!-- course single end -->

            <!-- Request for information -->

        </main>
        <!-- main area end  -->
    </div>
@endsection
