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

        <!-- Header Search (Keep As Is) -->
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

        <main>
            <!-- Breadcrumb -->
            <section class="breadcrumb bg_img ul_li" data-background="{{ asset('/assets/img/bg/breadcrumb_bg.webp') }}">
                <div class="container">
                    <div class="breadcrumb__content text-center">
                        <h1 class="breadcrumb__title_h1">Post Graduate Diploma in International Management and Global Business</h1>
                        <!-- {{-- <p class="breadcrumb__desc">Explore Our Comprehensive Programs</p> --}} -->
                    </div>
                </div>
            </section>

            <!-- Course Details -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <!-- Placeholder Image -->
                        <img src="{{ asset('/assets/img/course/PG4-B.webp') }}"
                            alt="Postgraduate Diploma in International Management and Global Business">
                    </div>

                    <!-- Layout Row: Sidebar (col-4) & Content (col-8) -->
                    <div class="row flex-row-reverse mt-none-30">

                        <!-- SIDEBAR SECTION -->
                        <div class="col-lg-4 mt-30">
                            <div class="course-sidebar">
                                <!-- <div class="course-sidebar__video pos-rel">
                                            <img src="{{ asset('/assets/img/course/course_single2.jpg') }}" alt="">
                                            <a class="btn-video btn-video-center popup-video" href="https://www.youtube.com/watch?v=cRXm1p-CNyk"><i class="fas fa-play"></i></a>
                                        </div> -->
                                <h3 class="course-sidebar__title">Programme Includes:</h3>
                                <ul class="course-sidebar__list list-border-none list-unstyled">
                                    <!-- DATA MAPPING REQUIRED HERE -->
                                    <li><span><img src="/assets/img/icon/ci_02.svg" alt="">Intakes:</span><span>Jan
                                            /Apr /Jul /Oct</span></li>
                                    <!-- DURATION LOGIC: If "18 months / 36 months", simplify to "18/36 months" -->
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_03.svg') }}"
                                                alt="">Duration:</span><span>12 Months</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_04.svg') }}"
                                                alt="">ECTS:</span><span>60 credits</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_05.svg') }}"
                                                alt="">Mode:</span><span>Face-to-face</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_06.svg') }}"
                                                alt="">Language:</span><span>English</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_07.svg') }}" alt="">MQF Level
                                            / EQF Level :</span><span>Level 7</span></li>

                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">EU Students Fees
                                            :</span><span>€4,000</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Non-EU Students Fees
                                            :</span><span>€8,000</span></li>
                                </ul>
                                <div class="sidebar-btn mt-35">
                                    <a class="thm-btn" href="{{ url('enrol-form') }}" target="_blank"
                                        style="color:#ffffff">Enrol Now
                                    </a>
                                </div>
                                <!-- Social Share -->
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

                        <!-- MAIN CONTENT SECTION -->
                        <div class="col-lg-8 mt-30">
                            <div class="course-single-content mt-25">
                                {{-- <div class="course-meta mt-none-30 ul_li mb-35">
                                <div class="course-meta-item mt-30">
                                    <div class="course-meta-author ul_li">
                                        <div class="xb-item--avatar">
                                            <img src="{{ asset('/assets/img/course/avatar.png') }}" alt="">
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

                                <!-- CONTENT MAPPING HERE -->
                                <!-- <h1 class="course-single-content_h1">Post Graduate Diploma in International Management and
                                    Global Business</h1> -->

                                    <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>
                                <p>The Post Graduate Diploma in International Management and Global Business is a
                                    graduate-level programme designed to provide students with advanced knowledge and skills
                                    required to operate effectively in a global business environment. The programme focuses
                                    on key areas such as cross-cultural management, international marketing, global
                                    strategy, and international trade, equipping students with the ability to understand and
                                    manage the complexities of international business. It integrates theoretical concepts
                                    with practical applications, enabling students to develop a comprehensive understanding
                                    of how global dynamics influence business operations and strategic decision-making.</p>

                                {{-- <h3>About the Post Graduate Diploma in International Management and Global Business</h3> --}}
                                <p>The overall programme curriculum covers a broad range of subjects related to
                                    international management and global business practices. Students develop the ability to
                                    manage and operate businesses across different cultural and regulatory environments
                                    while addressing the challenges associated with globalisation. The programme also
                                    exposes students to current trends, best practices, and emerging issues in international
                                    business, allowing them to apply this knowledge to improve organisational performance in
                                    a global context. Practical learning approaches, including case studies and applied
                                    exercises, help students enhance their analytical, problem-solving, and decision-making
                                    skills.</p>
                                <p>
                                    The programme is designed to combine theoretical knowledge with practical global
                                    business insights, preparing students for careers in international management across
                                    industries such as consulting, finance, marketing, and international trade.
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FAQ / ACCORDION SECTION (This is separate from course-single) -->
            <section class="faq pt-115" data-bg-color="#F1F1E9" style="background-color: rgb(241, 241, 233);">
                <div class="container">
                    <div class="faq-inner">
                        <ul class="accordion_box clearfix">
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img
                                            src="https://www.ascenciamalta.edu.mt/assets/img/icon/faq_02.svg"
                                            alt=""></span>
                                    PROGRAMME OVERVIEW
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body font" style="display: none;">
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
                                                    style="background-color: rgb(241, 241, 233);">
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row">Programme Title</th>
                                                            <td>Post Graduate Diploma in International Management and Global
                                                                Business</td>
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
                                                            <th scope="row">Accrediting Body</th>
                                                            <td>Malta Further & Higher Education Authority</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">MQF/EQF Level</th>
                                                            <td>Level 7</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Total ECTS</th>
                                                            <td>60</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Total Learning Hours</th>
                                                            <td>1500</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Contact Hours</th>
                                                            <td>300</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Supervised Placement/Practice Hours</th>
                                                            <td>75</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Self-Study Hours</th>
                                                            <td>800</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Assessment Hours</th>
                                                            <td>325</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Delivery</th>
                                                            <td>Fully Face-to-Face Learning</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Attendance</th>
                                                            <td>Full-Time</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration(Full-Time)</th>
                                                            <td>12 months </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Language of Instruction</th>
                                                            <td>English</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Delivery Address</th>
                                                            <td>Paris Campus: 50 avenue des Champs-Élysées, 75008 Paris, FRN 1502,
                                                                Malta<br>
                                                                <!-- Swieqi Campus: 88, 90 Triq It-Tiben, Swieqi SWQ 3034, Malta. -->
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Assessment Methods</th>
                                                            <td>Individual and group reports, presentations, written exams,
                                                                multiple-choice exams, assignments, and thesis</td>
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
                                    <span class="qus"><img
                                            src="https://www.ascenciamalta.edu.mt/assets/img/icon/faq_02.svg"
                                            alt=""></span>
                                    PROGRAMME STRUCTURE
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body font" style="display: none;">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <style>
                                                .programme-structure-table th,
                                                .programme-structure-table td {
                                                    background-color: rgb(241, 241, 233) !important;
                                                }
                                            </style>
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-25 programme-structure-table"
                                                    style="background-color: rgb(241, 241, 233);">
                                                    <thead>
                                                        <tr>
                                                            <th>Module Title</th>
                                                            <th>ECTS</th>
                                                            {{-- <th>MQF Level</th> --}}

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>International Corporate Finance</td>
                                                            <td>7</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                        <tr>

                                                            <td>International Business Transactions</td>
                                                            <td>5</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                        <tr>
                                                            <td>International Marketing</td>
                                                            <td>8</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                        <tr>
                                                            <td>International Organisational Management and Development</td>
                                                            <td>10</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                        <tr>
                                                            <td>Project Management</td>
                                                            <td>12</td>
                                                            {{-- <td>7</td> --}}
                                                        </tr>
                                                        <tr>
                                                            <td>Professional Development</td>
                                                            <td>12</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                        <tr>

                                                            <td>Public Speaking and Presentation Skills</td>
                                                            <td>6</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                        <tr>
                                                            <td>Total ECTS</td>
                                                            <td>60</td>
                                                            {{-- <td></td> --}}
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
                                    TARGET GROUP AND ENTRY REQUIREMENTS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body" style="display: none;">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <ul class="xb-list list-unstyled mb-25">

                                                <h3>Target Group :</h3>
                                                <p>The Post Graduate Diploma in International Management and Global Business
                                                    is a graduate-level programme designed for both national and
                                                    international students who wish to develop advanced knowledge and skills
                                                    in global business environments. The programme is particularly suitable
                                                    for graduates from disciplines such as business, management, humanities,
                                                    communication, psychology, and related fields who aim to build expertise
                                                    in international management and cross-cultural business practices. It
                                                    also attracts individuals seeking to enhance their global perspective,
                                                    as well as professionals aiming to transition into international
                                                    business roles or advance their careers in global organisations.</p>
                                            </ul>
                                            <ul class="xb-list list-unstyled mb-25">
                                                <h3>Entry Requirements :</h3>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Bachelor's degree or MQF/EQF Level 6 qualification in a relevant field.
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Minimum 180 ECTS from a recognized higher education institution.
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Relevant academic background in Business, Management, Administration,
                                                    Communication,
                                                    Journalism, Psychology, Humanities, Sciences, Arts, or a related
                                                    discipline.
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Strong written and verbal communication skills.
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    One year of business-related work experience is considered an asset.
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Applicants may also be considered through the Recognition of Prior
                                                    Learning (RPL) process.
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Submission of academic qualifications and transcripts is required.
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

                                            <p>The Post Graduate Diploma in International Management and Global Business
                                                will prepare students for the following occupations:</p>
                                            <ul class="xb-list list-unstyled mb-25">
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Executive Managers</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Logistics Managers</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Business Continuity Planners</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Business Intelligence Analysts</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Business Operations Specialists</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Management Analysts</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Sales Managers</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Supply Chain Managers</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Strategic Operations Managers</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Property Managers</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Project Managers</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Administrative Service Managers</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Operations Managers</li>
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
                                <div class="acc_body font" style="display: none;">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <h3>Knowledge and Understanding</h3>
                                            <p>The learner will be able to:</p>
                                            <ul class="xb-list list-unstyled mb-25">
                                                <li> <span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master multidisciplinary knowledge of
                                                    effective global business strategy, including market entry strategies,
                                                    globalisation processes, and business growth in international contexts.
                                                </li>
                                                <li> <span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master theoretical and practical
                                                    knowledge of global business strategy, including the development,
                                                    implementation, and execution of strategies for global operations.</li>
                                                <li> <span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master knowledge of key project
                                                    management principles and their application to real-world business
                                                    projects.</li>


                                                <li> <span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master multidisciplinary theoretical and
                                                    practical knowledge of compliance with ethics and professional
                                                    standards, including the ability to critically evaluate industry trends
                                                    and best practices.</li>

                                                <li> <span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Master theoretical and practical
                                                    knowledge of business research, including research methodologies, the
                                                    role of theory and empirical evidence, and the design and execution of
                                                    research in real-world settings.</li>
                                            </ul>
                                            <h3>Skills</h3>
                                            <p>The learner will be able to:</p>
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Apply global business strategy concepts
                                                    to develop, implement, and evaluate business strategies in international
                                                    environments.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Apply project management principles to
                                                    plan, execute, and manage projects effectively in complex organisational
                                                    settings.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Demonstrate ethical decision-making and
                                                    ensure compliance with professional standards and industry best
                                                    practices.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Conduct business research using
                                                    appropriate methodologies, analyse data, and apply findings to support
                                                    strategic decision-making.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Apply critical thinking and
                                                    problem-solving skills to address complex global business challenges and
                                                    support organisational growth.</li>

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn text-uppercase">
                                    <span class="qus"><img src="/assets/img/icon/faq_02.svg" alt=""></span>
                                    TEACHING, LEARNING, AND ASSESSMENT
                                    <span class="arrow"><span></span></span>
                                </div>

                                <div class="acc_body" style="display: none;">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <ul class="xb-list list-unstyled mb-25">
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Face-to-face lectures with practical applications
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Case study analysis
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Group discussions
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Guest lectures from industry practitioners
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Workshop-based sessions
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Supervised independent research
                                                </li>
                                            </ul>
                                            <p><strong>Grading</strong></p>
                                            <div class="wrapper-table pb-15 font table-responsive1">
                                                <table id="tableformate" class="table table-bordered programme-structure-table">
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
                            <!-- [START: ACCORDION ITEM TEMPLATE] -->
                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <!-- Cycle icons: faq_01.svg, faq_02.svg ... faq_06.svg -->
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_01.svg') }}" alt=""></span>
                                General Information
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <h4>Duration</h4>
                                        <p>12 Months (Full-time)</p>
                                        <h4>Mode</h4>
                                        <p>Face-to-face</p>
                                        <h4>Address where the program will be delivered</h4>
                                        <p>50 avenue des Champs-Élysées, 75008 Paris, France.</p>
                                        <h4>Language of instruction</h4>
                                        <p>English language</p>
                                        <h4>Assessment</h4>
                                        <p>When it comes to assessment methods, we have included quite a variety that will allow learners with different learning styles and abilities to complete the programme successfully. Students will also have to prepare individual, and team reports and presentations, apart from written and multiple-choice examinations. In addition, they will have to prepare a thesis, and submit assignments.</p>
                                        <h4>MQF Level / EQF Level / RNCP</h4>
                                        <p>Level 7</p>
                                        <h4>ACCREDITING BODY</h4>
                                        <p>Malta Further & Higher Education Authority</p>
                                        <h4>ECTS</h4>
                                        <p>60 Credits</p>
                                        <h4>Accreditation category</h4>
                                        <p>Higher Education Programme</p>
                                    </div>
                                </div>
                            </div>
                        </li> --}}

                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_02.svg') }}" alt=""></span>
                                Programme Units
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <h4>Semester 1:</h4>
                                        <ol class="xb-list list-unstyled mb-25">
                                            <li>1. International Corporate Finance – 7 ECTS MQF / EQF LEVEL 7</li>
                                            <li>2. International Business Transactions – 5 ECTS MQF / EQF LEVEL 7</li>
                                            <li>3. International Marketing – 8 ECTS MQF / EQF LEVEL 7</li>
                                        </ol>
                                        <h4>Semester 2:</h4>
                                        <ol class="xb-list list-unstyled mb-25">
                                            <li>1. International Organisational Management and Development – 10 ECTS MQF / EQF LEVEL 7 or Global Business Strategy – 10 ECTS MQF / EQF LEVEL 7</li>
                                        </ol>
                                        <h4>Semester 3:</h4>
                                        <ol class="xb-list list-unstyled mb-25">
                                            <li>1. Project Management – 12 ECTS MQF / EQF LEVEL 7</li>
                                            <li>2. Professional Development – 12 ECTS MQF / EQF LEVEL 7</li>
                                            <li>3. Public Speaking and Presentation Skills – 6 ECTS MQF / EQF LEVEL 7</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </li> --}}

                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_03.svg') }}" alt=""></span>
                                Entry Requirements
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <p>Students who have no training in the field must have completed a bachelors in a relevant subject or have completed an MQF/EQF Level 6 qualification.</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- A bachelor's degree or graduate degree in humanities, sciences, human resources, organisational behaviour, business, administration, management, communication, journalism, psychology, arts or a related field</li>
                                            <li>- Minimum 180 ECTS at MQF/EQF Level 6 previously acquired at a Higher Education institution</li>
                                            <li>- Outstanding written and oral communication skills</li>
                                            <li>- A minimum of one year of work experience in a business environment will be considered as an asset</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li> --}}

                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_04.svg') }}" alt=""></span>
                                Relationship to Occupation
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <p>a) Executive Managers <br/>b) Logistics Managers <br/>c) Business Continuity Planners <br/>d) Business Intelligence Analysts <br/>e) Business Operations Specialists <br/>f) Management Analysts <br/>g) Sales Managers <br/>h) Supply Chain Managers <br/>i) Strategic Operations Managers <br/>j) Property Managers <br/>k) Project Managers <br/>l) Administrative Service Managers <br/>m) Operations Managers</p>
                                    </div>
                                </div>
                            </div>
                        </li> --}}

                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_05.svg') }}" alt=""></span>
                                Learning Hours
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>International Corporate Finance – 175 (Contact Hours : 35 | Self-Study : 126 | Supervised, Placement and Tutorials : 10 | Assessment : 4).</li>
                                            <li>International Business Transactions – 125 (Contact Hours : 25 | Self-Study : 50 | Supervised, Placement and Tutorials : 10 | Assessment : 40).</li>
                                            <li>International Marketing – 200 (Contact Hours : 40 | Self-Study : 100 | Supervised, Placement and Tutorials : 10 | Assessment : 50).</li>
                                            <li>Global Business Strategy – 250 (Contact Hours : 50 | Self-Study : 128 | Supervised, Placement and Tutorials : 10 | Assessment : 62).</li>
                                            <li>Project Management – 300 (Contact Hours : 60 | Self-Study : 150 | Supervised, Placement and Tutorials : 10 | Assessment : 80).</li>
                                            <li>Strategic Leadership – 100 (Contact Hours : 20 | Self-Study : 30 | Supervised, Placement and Tutorials : 10 | Assessment : 40).</li>
                                            <li>Public Speaking and Presentation Skills – 150 (Contact Hours : 30 | Self-Study : 102 | Supervised, Placement and Tutorials : 10 | Assessment : 8).</li>
                                            <li>International Organisational Management and Development – 250 (Contact Hours : 50 | Self-Study : 110 | Supervised, Placement and Tutorials : 10 | Assessment : 80).</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li> --}}

                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_06.svg') }}" alt=""></span>
                                Programme Outcomes
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <p>a) Master multidisciplinary knowledge of effective global business strategy, including market entry, globalisation and growth </br> b) Master theoretical and practical knowledge of global business strategy including the development, implementation and execution of business strategies for global operations </br> c) Master knowledge of the key principles of project management and their application to real-world projects </br> d) Master multi-disciplinary theoretical and practical knowledge of compliance with ethics and professional standards (including critically appraising industry trends and monitoring best practices) within their profession and industry / aspiring profession and industry </br> e) Master theoretical and practical knowledge of business research, the research process and the role of theory and empirical evidence in the creation of knowledge, the design and conduct of research projects in real-world settings</p>
                                    </div>
                                </div>
                            </div>
                        </li> --}}
                            <!-- [END: ACCORDION ITEM TEMPLATE] -->

                        </ul>
                    </div>
                </div>
            </section>


            <!-- Form Section (STRICT: DO NOT CHANGE) -->

        </main>
    </div>
@endsection
