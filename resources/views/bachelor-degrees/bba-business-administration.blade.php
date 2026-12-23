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
                        <h1 class="breadcrumb__title_h1">Bachelor of Business Administration (BBA)</h1>
                        <!-- {{-- <p class="breadcrumb__desc">Explore Our Comprehensive Programme</p> --}} -->
                    </div>
                </div>
            </section>

            <!-- Course Details -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <!-- Placeholder Image -->
                        <img src="{{ asset('/assets/img/course/BA1-B.webp') }}" alt="Bachelor of Business Administration">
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
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_02.svg') }}"
                                                alt="">Intakes:</span><span>Jan/Apr/Jul/Oct</span></li>
                                    <!-- DURATION LOGIC: If "18 months / 36 months", simplify to "18/36 months" -->
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_03.svg') }}"
                                                alt="">Duration:</span><span>3 years</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_04.svg') }}"
                                                alt="">ECTS:</span><span>180 Credits</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_05.svg') }}"
                                                alt="">Mode:</span><span>Face to Face</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_06.svg') }}"
                                                alt="">Language:</span><span>English</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_07.svg') }}" alt="">MQF Level
                                            / EQF Level :</span><span>Level 6</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">EU Students Fees
                                            :</span><span>€4,000/Year</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Non-EU Students Fees
                                            :</span><span>€6,000/Year</span></li>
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
                                {{--
                            <div class="course-meta mt-none-30 ul_li mb-35">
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
                            </div>
                            --}}

                                <!-- CONTENT MAPPING HERE -->
                                <!-- <h1 class="course-single-content_h1">Bachelor of Business Administration (BBA)</h1> -->
                                 <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>
                                <div class="course-single-content mt-25">
                                    <p>
                                        Ascencia Malta, was created by business leaders to renew management education around
                                        three main themes:
                                    </p>

                                    <p>
                                        <b>Entrepreneurship:</b> Promoting business creation by young people of all
                                        backgrounds
                                        and encouraging initiative in every company, regardless of their size.
                                    </p>
                                    <p>
                                        <b>The management of the web:</b> Placing digital technologies at the heart of all
                                        formations, whatever their specialty is.
                                    </p>
                                    <p>

                                        <b>The culture of responsibility:</b> Giving future managers the ability to act as a
                                        responsible
                                        person with a philosophical and anthropological curricula integrated into all
                                        streams.
                                    </p>

                                    <p>
                                        Ascencia Malta provides programmes in the fields of management and
                                        human resources, marketing and sales management. The teachers are professionals
                                        within
                                        the business and management sectors.
                                    </p>
                                    <p>
                                        By the end of the course, the student will have gained the necessary study skills
                                        and strategies to succeed in a challenging global business environment.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FAQ / ACCORDION SECTION (This is separate from course-single) -->
            <section class="faq pt-115 pb-115" data-bg-color="#F1F1E9" style="background-color: rgb(241, 241, 233);">
                <div class="container">
                    <div class="faq-inner">
                        <ul class="accordion_box clearfix">

                            <!-- [START: ACCORDION ITEM TEMPLATE] -->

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
                                                                Bachelor of Business Administration (BBA)
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Programme Code</th>
                                                            <td>BBA</td>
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
                                                            <td>1467.5</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">
                                                                Supervised Placement/Practice Hours
                                                            </th>
                                                            <td>1468</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Self-Study Hours</th>
                                                            <td>1467.5</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Assessment Hours</th>
                                                            <td>97</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Delivery</th>
                                                            <td>Traditional / Face-to-Face Learning</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Attendance</th>
                                                            <td>Full-Time</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Full-Time)</th>
                                                            <td>3 Years</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Target Audience</th>
                                                            <td>
                                                                Students with a keen interest in marketing, human
                                                                resources, management or commerce who wish to
                                                                advance to eventual managerial positions. Moreover,
                                                                the course targets several legal aspects, therefore
                                                                students should have an interest in obtaining the legal
                                                                basics which govern commerce.
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Language of Instruction</th>
                                                            <td>English</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Delivery Address</th>
                                                            <td><strong>Paris Campus :</strong> 50 avenue des Champs-Élysées, 75008
                                                                Paris, FRN 1502, Malta
                                                                <!-- <strong>Swieqi Campus :</strong> 88, 90 Triq It-Tiben, Swieqi SWQ 3034, Malta. -->
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Subject Area</th>
                                                            <td>Business and Administration</td>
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
                                                            <th scope="row">Code</th>
                                                            <th scope="row">Module Title</th>
                                                            <th scope="row">ECTS</th>
                                                            <th scope="row">Teaching</th>
                                                            <th scope="row">Assessment</th>
                                                        </tr>

                                                        <!-- Year 1 -->
                                                        <tr>
                                                            <td colspan="5"><strong>Year 1 (60 ECTS)</strong></td>
                                                        </tr>

                                                        <tr>
                                                            <td>BBA-D1</td>
                                                            <td class="text-left">General Business Knowledge</td>
                                                            <td>10</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D2</td>
                                                            <td class="text-left">Fundamental Principles of Management in a
                                                                Global Environment</td>
                                                            <td>6</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D3</td>
                                                            <td class="text-left">Fundamental Principles of Economic
                                                                Concepts</td>
                                                            <td>3</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D4</td>
                                                            <td class="text-left">Fundamental Principles of Communication
                                                                &amp; Digital Marketing</td>
                                                            <td>10</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D5</td>
                                                            <td class="text-left">Fundamental Principles of Human Resource
                                                                Management</td>
                                                            <td>5</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D6</td>
                                                            <td class="text-left">Professional Development</td>
                                                            <td>26</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>

                                                        <!-- Year 2 -->
                                                        <tr>
                                                            <td colspan="5"><strong>Year 2 (60 ECTS)</strong></td>
                                                        </tr>

                                                        <tr>
                                                            <td>BBA-D7</td>
                                                            <td class="text-left">Business Skills</td>
                                                            <td>10</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D8</td>
                                                            <td class="text-left">Business Accounting</td>
                                                            <td>6</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D9</td>
                                                            <td class="text-left">Culture &amp; International Business</td>
                                                            <td>4</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D10</td>
                                                            <td class="text-left">Marketing &amp; Communication with
                                                                Digital Technology</td>
                                                            <td>8</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D11</td>
                                                            <td class="text-left">Entrepreneurship</td>
                                                            <td>4</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D12</td>
                                                            <td class="text-left">Professional Development</td>
                                                            <td>28</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>

                                                        <!-- Year 3 -->
                                                        <tr>
                                                            <td colspan="5"><strong>Year 3 (60 ECTS)</strong></td>
                                                        </tr>

                                                        <tr>
                                                            <td>BBA-D13</td>
                                                            <td class="text-left">Strategic Management</td>
                                                            <td>3</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D14</td>
                                                            <td class="text-left">Marketing and Communication in a Global
                                                                Environment</td>
                                                            <td>6</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D15</td>
                                                            <td class="text-left">Business Development</td>
                                                            <td>16</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D16</td>
                                                            <td class="text-left">Human Resources in a Global Environment
                                                            </td>
                                                            <td>4</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D17</td>
                                                            <td class="text-left">Business Accounting – Advanced</td>
                                                            <td>6</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>
                                                        <tr>
                                                            <td>BBA-D18</td>
                                                            <td class="text-left">Professional Development</td>
                                                            <td>25</td>
                                                            <td>Lectures</td>
                                                            <td>CA + Exam</td>
                                                        </tr>

                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="2"
                                                                style="text-align: right; font-weight: bold;">Total</td>
                                                            <td style="font-weight: bold;">180</td>
                                                            <td colspan="4"></td>
                                                        </tr>
                                                    </tfoot>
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
                                                    Students with a keen interest in marketing, human resources, management
                                                    or commerce
                                                    who wish to advance to eventual managerial positions. Moreover, the
                                                    course targets several
                                                    legal aspects, therefore students should have an interest in obtaining
                                                    the legal basics which
                                                    govern commerce.
                                                </p>
                                            </ul>

                                            <ul class="xb-list list-unstyled mb-25">
                                                <h3>Entry Requirements</h3>
                                                {{-- <p>
												The applicant must hold a Baccalaureate or RNCP Level IV diploma.
											</p> --}}
                                                <p>
                                                    Baccalaureate or RNCP Level IV qualification, or a
                                                    minimum of 2 years of relevant professional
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
                                                Graduates of this programme may pursue the following careers:
                                            </p>
                                            <ul class="xb-list list-unstyled mb-15">
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Purchase manager
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Logistics manager
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Supply chain manager
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Customer marketing manager
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Sales manager
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Service and customer relationship manager
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    International business manager
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Human Resource manager
                                                </li>
                                            </ul>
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
                                                Upon successful completion of this programme, learners will be able to:
                                            </p>
                                            <ul class="xb-list list-unstyled mb-15">
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Manage the commercial development
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Manage the customer relationship
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Be a team manager
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Analyse the numerical data
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Develop the turnover
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Understand and participate in the business strategy
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Demonstrate knowledge of the corporate environment
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Demonstrate understanding for key business foundation disciplines such
                                                    as management roles and controls
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Understand the main legal aspects governing the corporate sphere
                                                </li>
                                            </ul>
                                        </div>

                                        <!-- Skills -->
                                        <div class="course-single-content mt-25">
                                            <h3>Skills</h3>
                                            <ul class="xb-list list-unstyled mb-15">
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Master the company's internal and external communication tools
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Master the key steps of effective communication
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Master the concepts of brand identity
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Distribute advertising content and promote your brand
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Communicate effectively and consider cultural specificities
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Understand the business environment
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Understand the roles and responsibilities of the manager
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Master the implementation of commercial actions
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Monitor the performance of his team and department
                                                </li>
                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt="" /></span>
                                                    Know how to integrate into the organisation and control its perimeter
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
                                                All the hours declared are in pedagogical face-to-face teaching. Learning
                                                tools used include:
                                                television, DVD player, video projectors, laptops running Windows 10 Pro
                                                (equipped with
                                                Office Pro Plus Pack, CIEL, EBP, Gantt Project, Sphinx, Adobe CS4 and CS6),
                                                printer, WIFI
                                                network for secure and individual connection for each student, online
                                                library (Scholarvox),
                                                and French e-learning platform.
                                            </p>
                                            <p>
                                                In light of the recent COVID-19 changes, the school has a main focus to
                                                ensure the
                                                continuity of training and support missions. This includes preparation and
                                                training of
                                                permanent teams, preparation and coaching of trainers, preparation and
                                                support of students
                                                on remote tools, and student follow-up.
                                            </p>

                                            <h3>General Assessment Methods</h3>
                                            <p>
                                                Final examinations are held at the end of the 1st semester and 2nd semester.
                                                The ratios are
                                                distributed as follows: Continuous Assessment 33% and Final Exam 67%. A mark
                                                for
                                                participation and attendance may increase the continuous assessment average.
                                            </p>
                                            <p>
                                                Students must complete an internship each year. From the 2nd year, they must
                                                present their internship orally before an assessment panel.
                                            </p>
                                            <p>
                                                Students who are more than 10% absent will not be able to attend the
                                                end-of-year examinations.
                                            </p>

                                            <h3>Grading and Progression</h3>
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
                                                No exit awards are specified for this programme. Students must complete all
                                                180 ECTS to be awarded the Bachelor of Business Administration (BBA) at
                                                MQF/EQF Level 6.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            {{--
                        <li class="accordion block">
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
                                        <p>3 years, Part-Time.</p>
                                        <h4>Mode</h4>
                                        <p>Face to Face.</p>
                                        <h4>Next start date</h4>
                                        <p>April</p>
                                        <h4>Address where the program will be delivered</h4>
                                        <p>23, Vincenzo Dimech Street – Paris – Malta</p>
                                        <h4>Assessment</h4>
                                        <p>A continuous assessments cover evaluation in the following forms: oral presentation, structured response to a question, structured writing, research, etc. And end-of-module assessment: Written – 2 hr</p>
                                        <h4>Language of instruction</h4>
                                        <p>English language</p>
                                        <h4>MQF Level</h4>
                                        <p>Level 6</p>
                                        <h4>Accrediting Body</h4>
                                        <p>Malta Further & Higher Education Authority</p>
                                        <h4>ECTS</h4>
                                        <p>180 Credits</p>
                                        <h4>Accreditation category</h4>
                                        <p>Higher Education Programme</p>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_02.svg') }}" alt=""></span>
                                1st Year Study Units
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <h4>1. GENERAL BUSINESS KNOWLEDGE – 10 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Humanities</li>
                                            <li>- Law Moot Court</li>
                                            <li>- Customer & Supplier Relationship Management</li>
                                        </ul>
                                        <h4>2. FUNDAMENTALS PRINCIPLE OF MANAGEMENT IN A GLOBAL ENVIRONMENT – 6 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Management of companies</li>
                                            <li>- Management of activities</li>
                                            <li>- Management of a department</li>
                                            <li>- Introduction to Intercultural Management</li>
                                        </ul>
                                        <h4>3. FUNDAMENTALS PRINCIPAL OF ECONOMICS CONCEPTS – 3 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Economic concepts and current affairs</li>
                                            <li>- Philosophy of Business and Economics</li>
                                        </ul>
                                        <h4>4. FUNDAMENTALS PRINCIPAL OF COMMUNICATION & MARKETING DIGITAL – 10 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Digital Identity</li>
                                            <li>- Marketing Analysis</li>
                                            <li>- Internal Communication – Professional Documents</li>
                                            <li>- Marketing & External Communication</li>
                                        </ul>
                                        <h4>5. FUNDAMENTALS PRINCIPAL OF HUMAN RESOURCE MANAGEMENT – 5 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Team management</li>
                                            <li>- Human Resource Administration</li>
                                        </ul>
                                        <h4>6. PROFESSIONAL DEVELOPMENT – 26 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Business project: Creating a product</li>
                                            <li>- Professional Effectiveness Tools – This module will be conducted over two years in two blocks of 20 hours. The participant will divide up the program and the sequences according to the profile of the students.</li>
                                            <li>- Open Innovation</li>
                                            <li>- Customer relations study project</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_03.svg') }}" alt=""></span>
                                2nd Year Study Units
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <h4>1. BUSINESS SKILLS – 10 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Business Management</li>
                                            <li>- Negotiation Techniques</li>
                                            <li>- Managing Collaborative tools & ERP</li>
                                        </ul>
                                        <h4>2. BUSINESS ACCOUNTING – 6 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Departmental Management and Budget</li>
                                            <li>- Financial control of Marketing & sales activities</li>
                                        </ul>
                                        <h4>3. CULTURE & INTERNATIONAL BUSINESS – 4 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Intercultural Management</li>
                                            <li>- Corporate Culture</li>
                                        </ul>
                                        <h4>4. MARKETING & COMMUNICATION WITH DIGITAL TECHNOLOGY – 8 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Social Media</li>
                                            <li>- Introduction to Web Marketing</li>
                                            <li>- Digital Communication</li>
                                        </ul>
                                        <h4>5. ENTREPRENEURSHIP – 4 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Fundamentals principal of entrepreneurship</li>
                                            <li>- Start-up & entrepreneurship</li>
                                        </ul>
                                        <h4>6. PROFESSIONAL DEVELOPMENT – 28 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Business project : Communication campaign</li>
                                            <li>- Business game</li>
                                            <li>- Personal Branding</li>
                                            <li>- Professional effectiveness tools</li>
                                            <li>- Corporate development project</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_04.svg') }}" alt=""></span>
                                3rd Year Study Unit
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <h4>1. STRATEGIC MANAGEMENT – 3 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Introduction to Business policy</li>
                                            <li>- Intercultural management advanced</li>
                                            <li>- Team management advanced</li>
                                        </ul>
                                        <h4>2. MARKETING AND COMMUNICATION IN A GLOBAL ENVIRONMENT – 6 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Operational Marketing</li>
                                            <li>- Strategic planning</li>
                                            <li>- International Marketing</li>
                                            <li>- Global communication</li>
                                        </ul>
                                        <h4>3. BUSINESS DEVELOPMENT – 16 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Legal framework for trade and e-commerce</li>
                                            <li>- Commercial performance</li>
                                            <li>- Management Sales action plan</li>
                                            <li>- Key accounts negotiation</li>
                                        </ul>
                                        <h4>4. HUMAN RESOURCES IN A GLOBAL ENVIRONMENT – 4 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- HRM Intercultural</li>
                                            <li>- Conflict management</li>
                                            <li>- HR policy</li>
                                        </ul>
                                        <h4>5. BUSINESS ACCOUNTING – ADVANCED – 6 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Business Economic</li>
                                            <li>- Business management & budget</li>
                                            <li>- Financial control of business activities</li>
                                        </ul>
                                        <h4>6. PROFESSIONAL DEVELOPMENT – 25 ECTS MQF/EQF LEVEL 6</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Business project: Starting a Business</li>
                                            <li>- Professional Development Tools</li>
                                            <li>- Activity Report (as part of the company Internship)</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_05.svg') }}" alt=""></span>
                                Entry Requirements
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- The applicant must hold a Baccalaureate or RNCP Level IV diploma.</li>
                                            <li>- Applicants who do not hold the diploma mentioned above or qualification but have more than two years of experience in a managerial, commercial or marketing role may be admitted (at the discretion of the Training Committee).</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_06.svg') }}" alt=""></span>
                                Target Group
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <p>Students interested in marketing, human resources, management or commerce wish to advance to eventual managerial positions.</p>
                                        <p>Moreover, the course targets several legal aspects therefore, students should have an interest in obtaining the legal basics which govern commerce.</p>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_01.svg') }}" alt=""></span>
                                Relationship to Occupation
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <p>Purchase manager Logistics manager Supply chain Customer marketing manager Sales manager Service and customer relationship manager International business manager Human Resource manager</p>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_01.svg') }}" alt=""></span>
                                Learning Hours
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <h4>Total Learning Hours 4500</h4>
                                        <p>Hours per module:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- General Business Knowledge – 250 (Contact Hours : 100 | Self-Study : 100 | Supervised, Placement and Tutorials : 44 | Assessment : 6).</li>
                                            <li>- Fundamentals principle of management in a global environment – 150 (Contact Hours : 60 | Self-Study : 60 | Supervised, Placement and Tutorials : 22 | Assessment : 8).</li>
                                            <li>- Fundamentals principal of economics concepts– 75 (Contact Hours : 35 | Self-Study : 35 | Supervised, Placement and Tutorials : 1 | Assessment : 4).</li>
                                            <li>- Fundamentals principal of communication & marketing digital – 250 (Contact Hours : 90 | Self-Study : 90 | Supervised, Placement and Tutorials : 62 | Assessment : 8).</li>
                                            <li>- Fundamentals principal of Human Resource Management – 125 (Contact Hours : 55 | Self-Study : 55 | Supervised, Placement and Tutorials : 11 | Assessment : 4).</li>
                                            <li>- Professional Development – 650 (Contact Hours : 142.5 | Self-Study : 450 | Supervised, Placement and Tutorials : 56.5 | Assessment : 1).</li>
                                            <li>- Business Skills – 250 (Contact Hours : 100 | Self-Study : 100 | Supervised, Placement and Tutorials : 44 | Assessment : 6).</li>
                                            <li>- Business Accounting – 150 (Contact Hours : 60 | Self-Study : 60 | Supervised, Placement and Tutorials : 26 | Assessment : 4).</li>
                                            <li>- Culture & international business– 100 (Contact Hours : 40 | Self-Study : 40 | Supervised, Placement and Tutorials : 16 | Assessment : 4).</li>
                                            <li>- Marketing & Communication with Digital Technology – 200 (Contact Hours : 80 | Self-Study : 80 | Supervised, Placement and Tutorials : 32 | Assessment : 8).</li>
                                            <li>- Entrepreneurship – 100 (Contact Hours : 40 | Self-Study : 40 | Supervised, Placement and Tutorials : 16 | Assessment : 4).</li>
                                            <li>- Professional Development – 700 (Contact Hours : 177.5 | Self-Study : 450 | Supervised, Placement and Tutorials : 71.5 | Assessment : 1).</li>
                                            <li>- Strategic Management – 75 (Contact Hours : 45 | Self-Study : 20 | Supervised, Placement and Tutorials : 4 | Assessment : 6).</li>
                                            <li>- Marketing and Communication in a Global Environment – 150 (Contact Hours : 60 | Self-Study : 60 | Supervised, Placement and Tutorials : 22 | Assessment : 8).</li>
                                            <li>- Business Development – 400 (Contact Hours : 130 | Self-Study : 130 | Supervised, Placement and Tutorials : 130 | Assessment : 10).</li>
                                            <li>- Human Resources in a global environment – 100 (Contact Hours : 45 | Self-Study : 45 | Supervised, Placement and Tutorials : 4 | Assessment : 6).</li>
                                            <li>- Business Accounting – 150 (Contact Hours : 45 | Self-Study : 45 | Supervised, Placement and Tutorials : 54 | Assessment : 6).</li>
                                            <li>- Professional Development – 625 (Contact Hours : 162.5 | Self-Study : 450 | Supervised, Placement and Tutorials : 9.5 | Assessment : 3).</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_03.svg') }}" alt=""></span>
                                Module Outcomes
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <h4>Year 1 – General Business Knowledge</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Identify the different legal regimes for the exercise of professional activity</li>
                                            <li>- Creating a legal structure</li>
                                            <li>- Developing a legal structure</li>
                                            <li>- Carry out a competitive analysis</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- History, Society, Economics and Politics</li>
                                            <li>- Philosophy, Science and Technology</li>
                                            <li>- Literature and Arts</li>
                                            <li>- Access to an occupation</li>
                                            <li>- Employment law</li>
                                            <li>- Criteria for selecting an occupation</li>
                                            <li>- Adapting employment</li>
                                            <li>- Protection of employment</li>
                                            <li>- Identify the issues at stake in collective bargaining – Identify the links between the various legal sources</li>
                                            <li>- Negotiated labour law</li>
                                            <li>- Contracts formation between professionals</li>
                                            <li>- Contractual relations with public entities</li>
                                            <li>- The process and path of the customer relationship</li>
                                            <li>- The commercial proposal and its follow-up</li>
                                            <li>- Commercial contracts</li>
                                            <li>- Management and follow-up of payments and reminders</li>
                                            <li>- Updating and improving the customer information system</li>
                                            <li>- Processing and follow-up of complaints</li>
                                            <li>- Research and choice of suppliers</li>
                                            <li>- Study of purchase requests</li>
                                            <li>- Search for suppliers for referencing</li>
                                            <li>- Comparison and selection of supplier offers</li>
                                            <li>- Placing orders</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Understand the multiple dimensions of problems, their historical roots and their contemporary issues</li>
                                            <li>- Understand what our era owes to ancient times</li>
                                            <li>- Understand and master the legal environment of business</li>
                                            <li>- Know the formalities and conditions of access to a profession and to a recruitment procedure</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analyse the influence of price level or its variation on the decisions of economic agents</li>
                                            <li>- Justify the choice of a structure adapted to a given situation</li>
                                            <li>- Analysing the difficulties of a company and characterising the procedure to be implemented or to be recommended</li>
                                            <li>- Analysing the appropriateness of choosing a status in a given situation</li>
                                            <li>- Analysing all or part of a professional engagement</li>
                                            <li>- Assessing the effectiveness of information and protection of employees in a given situation</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Improve his editorial skills</li>
                                            <li>- Ensuring relations with customers and suppliers</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Manage purchasing and procurement</li>
                                            <li>- Drawing up a business proposal</li>
                                            <li>- Drafting the company's legal documents</li>
                                            <li>- Managing orders and complaints</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Using digital tools to manage the customer relationship remotely</li>
                                            <li>- Mastering the information system linked to customer relations</li>
                                        </ul>

                                        <h4>Year 1 – Fundamentals principal of management in a global environment</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Define performance criteria</li>
                                            <li>- Building performance indicators</li>
                                            <li>- Characterize leadership styles</li>
                                            <li>- Astering the different organizational forms</li>
                                            <li>- Mastering the interest of objectives, risk management and problem anticipation</li>
                                            <li>- Mastering the fundamentals of management and individual and collective culture</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Managerial and entrepreneurial logic</li>
                                            <li>- Purpose and CSR</li>
                                            <li>- The performance of the company</li>
                                            <li>- Management and decision making in the company</li>
                                            <li>- Stakeholders, counter-power, and governance model</li>
                                            <li>- The strategic approach</li>
                                            <li>- External strategic diagnosis</li>
                                            <li>- Internal strategic diagnosis</li>
                                            <li>- Global strategies</li>
                                            <li>- The strategy of the domains</li>
                                            <li>- Growth and internationalization of the company</li>
                                            <li>- Organization: concept and model</li>
                                            <li>- Elements of the department</li>
                                            <li>- The different strategies</li>
                                            <li>- Coordination of means and resources</li>
                                            <li>- The implementation of a strategic plan</li>
                                            <li>- Objectives: qualitative, quantitative, temporal</li>
                                            <li>- The management of risks, hazards and unforeseen events</li>
                                            <li>- Anticipating problems, alternative solutions</li>
                                            <li>- The origins of the word culture, definition and variants, functional and structuralist notions</li>
                                            <li>- National culture versus corporate culture</li>
                                            <li>- Individual culture versus corporate culture</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Propose development modalities</li>
                                            <li>- Demonstrate consistency between the purpose and the objectives of the business</li>
                                            <li>- Identify the place and role of the individual in the organization</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Distinguish the notions of entrepreneurship and leadership</li>
                                            <li>- Analyse the decision-making process</li>
                                            <li>- Assess the influence of stakeholders on the decision-making process</li>
                                            <li>- Identify and justify development modalities</li>
                                            <li>- Explain the possible strategic choices</li>
                                            <li>- Analysing the issues</li>
                                            <li>- Understand the organization of a sales team and its function</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Identifying and publicizing CSR systems</li>
                                            <li>- Animate the sales team</li>
                                            <li>- Communicating with a cross-cultural team, anticipating predictable behaviours</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Make a thoughtful decision</li>
                                            <li>- Set up performance measurement tools</li>
                                            <li>- Lead the sales team</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- N/A</li>
                                        </ul>

                                        <h4>Year 1 – Fundamentals principal of economics concepts</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Deepen its economic and sociological culture</li>
                                            <li>- Identify the expected effects of globalization</li>
                                            <li>- Identify the various methods of financing economic activities</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- The role of price and currency</li>
                                            <li>- The State and the functioning of the markets</li>
                                            <li>- The international dimension of the exchange</li>
                                            <li>- The foundations of international exchange</li>
                                            <li>- The notion of economy</li>
                                            <li>- The notion of work</li>
                                            <li>- The exchange between individuals</li>
                                            <li>- The property</li>
                                            <li>- The business</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Characterize and analyse the role of financial institutions</li>
                                            <li>- Understand the different notions of economy, work, the individual, property and enterprise</li>
                                            <li>- Know the interactions between the concepts of economy, work, the individual, property, and enterprise</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analyse the different functions of the financial market</li>
                                            <li>- Compare the various methods of financing economic activities</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- N/A</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Highlight the complementarities and interdependence between institutions and the financial market</li>
                                            <li>- Measure the interactions between the concepts of economy, work, the individual, property, and enterprise</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- N/A</li>
                                        </ul>

                                        <h4>Year 1 – Fundamentals principal of communication & marketing digital</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Controlling your digital identity</li>
                                            <li>- Mastering the fundamentals of internal communication: challenges and objectives</li>
                                            <li>- Mastering the different components of communication</li>
                                            <li>- Analyse the global environment of the company</li>
                                            <li>- Controlling the impact of the company's external communications</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Personal identity vs. digital identity</li>
                                            <li>- Declarative identity</li>
                                            <li>- The acting identity</li>
                                            <li>- Calculated identity</li>
                                            <li>- E-reputation: the challenges of controlling digital identity</li>
                                            <li>- Online privacy: rights and risks</li>
                                            <li>- The geographical location of the company: the country, the region</li>
                                            <li>- The market and the competition</li>
                                            <li>- The product or service (concept, idea, packaging)</li>
                                            <li>- The distribution networks</li>
                                            <li>- The target</li>
                                            <li>- The analysis of the company and strategic diagnosis: SWOT method, recommendations for evolution</li>
                                            <li>- The fundamentals of internal communication: definitions, issues, objectives…</li>
                                            <li>- The place of internal communication in the company's global strategy</li>
                                            <li>- The means and actors of internal communication</li>
                                            <li>- Formal and informal communication in the company</li>
                                            <li>- The business environment (PESTEL method)</li>
                                            <li>- Analysis of competitive forces (PORTER matrix)</li>
                                            <li>- Product / service analysis (study of the marketing mix 4/7 P)</li>
                                            <li>- Managerial analysis (Mc Kinsley's 7S matrix)</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Understand the personal and professional stakes of e-reputation</li>
                                            <li>- Understand the global functioning of communication in companies</li>
                                            <li>- Understand effective and efficient communication techniques for sales promotion</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analyse the company's formal and non-formal communication</li>
                                            <li>- Analyse verbal and non-verbal communication</li>
                                            <li>- Analyse the company's environment</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Master the rules of use and form to communicate in writing within the company</li>
                                            <li>- Building an effective sales pitch</li>
                                            <li>- Control your brand's digital identity</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Develop an internal communication strategy</li>
                                            <li>- Mastering the census and data processing</li>
                                            <li>- Identify the profile and needs of the consumer</li>
                                            <li>- Ensure competitive intelligence</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Define the digital identity of your brand</li>
                                        </ul>

                                        <h4>Year 1 –Fundamentals principal of Human Resource Management</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Mastering the birth of Human Resources</li>
                                            <li>- Know the origin of the "personal" function in the company</li>
                                            <li>- Know the different HR functions of the company</li>
                                            <li>- Mastering the imperative recruitment function in any core business</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Management's ideas</li>
                                            <li>- Roles, responsibilities, and qualities of the manager</li>
                                            <li>- Knowledge of the team: the diversity of men / women and youth / seniors, the disabled and contractual diversity</li>
                                            <li>- The motivations of each type of human resources</li>
                                            <li>- Know how to convince and communicate</li>
                                            <li>- Communication adapted according to the interlocutor</li>
                                            <li>- The federation of the teams</li>
                                            <li>- The evolution of the notion of work and origin of HRM</li>
                                            <li>- The different HR functions in today's company</li>
                                            <li>- The recruitment process (from need to integration)</li>
                                            <li>- Internal and external sources</li>
                                            <li>- Recruitment regulations (law on discrimination / publication of advertisement)</li>
                                            <li>- The different types of maintenance and their animations</li>
                                            <li>- Administrative procedures related to hiring</li>
                                            <li>- Reception, integration, and follow-up</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Understand the role of management in business and of the manager in the organization</li>
                                            <li>- Understand the evolution of the notion of work overtime</li>
                                            <li>- Understand the roles and interactions of the different HR functions in the company</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analyse the HR strategy</li>
                                            <li>- Analyse candidate profiles</li>
                                            <li>- Evaluate candidates to make its decision</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Master the drafting of administrative documents related to hiring and follow-up</li>
                                            <li>- Leading your team</li>
                                            <li>- Know how to convince and communicate</li>
                                            <li>- Communication adapted according to the interlocutor</li>
                                            <li>- The federation of the teams</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Controlling regulations related to recruitment</li>
                                            <li>- Mastering the different stages of recruitment</li>
                                            <li>- (co)Conducting a job interview</li>
                                            <li>- Know the team's facilitation tools and know how to put them into practice</li>
                                            <li>- Identify the needs and motivations of a team</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Mastering digital recruitment tools</li>
                                        </ul>

                                        <h4>Year 1 – Professional Development</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Linking cross-functional skills related to the marketing mix and market positioning</li>
                                            <li>- Ensure a product feasibility study on a potential market</li>
                                            <li>- Master the customer satisfaction and quality process</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Reflection and choice of an innovative product</li>
                                            <li>- Determination of product components (concept, range, brand, design, packaging, life cycle)</li>
                                            <li>- Reflection on the components of price: strategy (skimming, penetration or alignment) and determination (production price, magic price, acceptability price)</li>
                                            <li>- Elaboration of distribution components: typology (intensive, selective, exclusive, franchised), channels (channels and merchandising) and sales method</li>
                                            <li>- Proposal of communication components: non-media (sponsoring, public relations, sales promotions, direct marketing) and media (internet, television, radio, press, cinema, …)</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Transactional analysis and NLP for knowledge of the other</li>
                                            <li>- Understand business strategy issues</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Work optimally by getting to know each other better</li>
                                            <li>- Confronting real business issues</li>
                                            <li>- Analyse the needs of the current market according to the expected HR competencies</li>
                                            <li>- Assess strategic and commercial risks</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analyse your interlocutor(s) in order to improve communication and collaboration</li>
                                            <li>- Assertiveness and empathy in a successful approach</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Manage your time</li>
                                            <li>- Manage your priorities</li>
                                            <li>- Having a good organization</li>
                                            <li>- Practice group work techniques</li>
                                            <li>- Writing objectives</li>
                                            <li>- Propose solutions in line with the company's culture</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Evolve in a digitalized professional world in search of innovation</li>
                                            <li>- Collaborative work and efficiency of digital tools</li>
                                        </ul>


                                        <h4>Year 2 – Business Skills</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Know how to manage stocks</li>
                                            <li>- Master the notions of investment, profitability, forecasting and risk management</li>
                                            <li>- Master the process of a negotiation</li>
                                            <li>- Master standard word processing functionalities</li>
                                            <li>- Master the standard features of the spreadsheet</li>
                                            <li>- Master standard DTP functionalities</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Dashboards</li>
                                            <li>- Margin calculations</li>
                                            <li>- Profitability analysis</li>
                                            <li>- Acquisition of fixed /assets</li>
                                            <li>- Capital asset monitoring</li>
                                            <li>- Investments and their profitability</li>
                                            <li>- Forecasting methods</li>
                                            <li>- Risk management</li>
                                            <li>- Reading and interpreting the summary documents</li>
                                            <li>- Introduction: the different phases of a negotiation and their characteristics</li>
                                            <li>- Preparation and knowledge of the other party</li>
                                            <li>- Active listening during exchanges</li>
                                            <li>- Controlling one's emotions: emotional intelligence</li>
                                            <li>- Expression and affirmation according to one's objectives</li>
                                            <li>- The desire to collaborate</li>
                                            <li>- The development of the ability to influence</li>
                                            <li>- Self-confidence</li>
                                            <li>- Word processing, spreadsheet and DTP software</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Identify the needs in tangible and intangible /assets</li>
                                            <li>- Identify the characteristics of the buyer</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analyse operations and balance sheet</li>
                                            <li>- Distinguishing between a fixed asset and a load</li>
                                            <li>- Evaluate the return on investment</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Master document modeling</li>
                                            <li>- Creation of newsletter, advertising leaflet</li>
                                            <li>- Creation and use of the "direct mail" function</li>
                                            <li>- Format professional animated media</li>
                                            <li>- Develop active listening during exchanges</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Building a dashboard</li>
                                            <li>- Build an amortization plan</li>
                                            <li>- Acquire advanced word processing technical capabilities</li>
                                            <li>- Acquire advanced spreadsheet technical capabilities</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Mastering the main office automation software</li>
                                        </ul>

                                        <h4>Year 2 – Business Accounting</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Know how to analyse and develop a budget</li>
                                            <li>- Master the management tools</li>
                                            <li>- Master the commercial indicators</li>
                                            <li>- Master the different tools</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analysis of activity and results</li>
                                            <li>- Margins on variable costs, direct costs and contribution margins</li>
                                            <li>- Break-even calculation</li>
                                            <li>- The budget calendar</li>
                                            <li>- Budgeting of a service and construction of action plans</li>
                                            <li>- Intermediate management balances</li>
                                            <li>- Ratios: margins and results, overheads</li>
                                            <li>- Calculations and analysis of the differences on mage</li>
                                            <li>- Cash flow from operations</li>
                                            <li>- Diagnosis</li>
                                            <li>- Approaches to Management Control</li>
                                            <li>- Sales and marketing objectives</li>
                                            <li>- Reporting</li>
                                            <li>- Sales and marketing performance</li>
                                            <li>- The action plans</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Accompanying the company in its action plans</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analyse a budget</li>
                                            <li>- Analyse its activity and results</li>
                                            <li>- Analysing numbers to increase sales efficiency</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- In this module, the learner does not acquire specific communication skills.</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Building a budget</li>
                                            <li>- Optimize the management of its service</li>
                                            <li>- Calculate the break-even point</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- In this module, the learner does not acquire specific digital skills.</li>
                                        </ul>

                                        <h4>Year 2 – Cultural & International Business</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Develop your intercultural skills</li>
                                            <li>- Master the work habits in other countries</li>
                                            <li>- Master the cultural codes of your company</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Management: reminder of the definition and characteristics</li>
                                            <li>- The study of the intercultural phenomenon</li>
                                            <li>- Observable cultural variations: Ethnic, religious, economic, technological, political, aesthetic, and national education systems</li>
                                            <li>- The fundamental values of the corporate culture: rituals, "heroes", symbols, etc.</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Understand the impact of cultural differences on individuals within the company</li>
                                            <li>- Deciphering the cultural codes of his company</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analysing cultural differences to adapt our behaviour</li>
                                            <li>- Preventing misunderstandings and confusion</li>
                                            <li>- Advise managers on observation and alert points on a multicultural team</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Adapt your communication to the known cultural specificities</li>
                                            <li>- To make the employer brand shine</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- To have a reading grid to understand other cultures</li>
                                            <li>- Boosting the efficiency of a multicultural team</li>
                                            <li>- Instil the corporate culture in its team and encourage their commitment</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- In this module, the learner does not acquire specific digital skills.</li>
                                        </ul>

                                        <h4>Year 2 –Marketing & Communication with Digital Technology</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Define a digital communication strategy</li>
                                            <li>- Define a digital marketing strategy</li>
                                            <li>- Know how to extend its visibility via the various social networks</li>
                                            <li>- Master the definition and use of the most important KPIs according to the type of campaign</li>
                                            <li>- Master the fundamentals of coding</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analysis of competition, trends and consumer typology</li>
                                            <li>- The definition of the webmarketing, its integration and its adequacy to the global/classical marketing strategy</li>
                                            <li>- The implementation of online or offline communication actions around the website</li>
                                            <li>- The referencing strategy of the site and the positioning of the latter in search engines via keywords related to the strategy implemented</li>
                                            <li>- Definition of the digital communication strategy</li>
                                            <li>- Manage the digital editorial strategy</li>
                                            <li>- Budget, planning and performance monitoring of the digital communication actions carried out</li>
                                            <li>- Meet with partners for the creation of one-off events</li>
                                            <li>- Definition of the SMO</li>
                                            <li>- Discovering the characteristics of each social media</li>
                                            <li>- Using Ads tools to develop a brand</li>
                                            <li>- Introduction to programming by creating web content via HTML and CSS programming</li>
                                            <li>- Use of different tags to set up different titles and paragraphs in the realization of a web page</li>
                                            <li>- Insertion of content for the realization of websites via CSS programming</li>
                                            <li>- Creation of different sites or personal projects using the classic HTML and CSS programming tools with a first step on the reading of JAVASCRIPT</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Know all the key factors of a good social media campaign</li>
                                            <li>- Know the tools of digital marketing</li>
                                            <li>- Understand the stakes of your company's presence on the web</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Adapt an appropriate response to the needs of the consumer</li>
                                            <li>- Analyse competition, trends, and consumer typology</li>
                                            <li>- To develop a language and a technical vocabulary sufficient to be a force of proposal towards the different actors of the web world</li>
                                            <li>- Measuring the performance of its digital communications actions</li>
                                            <li>- Propose solutions in the field of digital communication</li>
                                            <li>- Ensure a clear and homogeneous editorial line between the different communication networks</li>
                                            <li>- Broadcasting an advertising campaign on social networks to develop its brand</li>
                                            <li>- Manage external relations with digital partners</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Ensure a clear and homogeneous editorial line between the different communication networks</li>
                                            <li>- Broadcasting an advertising campaign on social networks to develop its brand</li>
                                            <li>- Manage external relations with digital partners</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Building the marketing and sales strategy of the company on the Internet</li>
                                            <li>- Manage a budget and a schedule</li>
                                            <li>- Set up affiliation and partnership programs</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Identify and qualifying consumer demands on the internet</li>
                                            <li>- Build a referencing strategy for your website</li>
                                            <li>- Know and master the basics of web development by learning the basic languages: HTML 5 and CSS</li>
                                            <li>- Optimise the use of new technologies and new media</li>
                                        </ul>

                                        <h4>Year 2 – Entrepreneurship</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Know the origins of entrepreneurship</li>
                                            <li>- Mastering the tools of fundraising</li>
                                            <li>- To master the managerial, commercial and management specificities of Start-ups</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Definition of entrepreneurship</li>
                                            <li>- Entrepreneurship from the industrial era to the present day</li>
                                            <li>- The emergence of start-ups at the global, European, and national levels</li>
                                            <li>- The managerial and commercial specificities and the management of start-ups</li>
                                            <li>- The different forms of financing</li>
                                            <li>- The start-up cultures</li>
                                            <li>- The analysis of today's rising start-ups</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Apprehend the world of the start-up and its origins</li>
                                            <li>- Identify the roles and responsibilities of the team manager</li>
                                            <li>- Identifying markets with potential for innovation</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analyse markets and identify opportunities</li>
                                            <li>- Anticipate and deal with delicate situations between teams</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Adopt the right communication strategy with financial decision-makers</li>
                                            <li>- Leading a team daily</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Developing a business idea</li>
                                            <li>- Manage conflicts</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Build your brand identity on the internet</li>
                                        </ul>

                                        <h4>Year 2 – Professional Development</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Reinforce the technical skills acquired in Marketing – Communication</li>
                                            <li>- Correlate strategic choices with expected results</li>
                                            <li>- Mastering the origins and vocabulary around personal branding</li>
                                            <li>- Mastering the effects of e-reputation</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Deciphering a company's market</li>
                                            <li>- Perform a product/service analysis</li>
                                            <li>- Choose the right communication plan according to the market/sector and customer target</li>
                                            <li>- Analyze a current market</li>
                                            <li>- Analyze the characteristics of a product</li>
                                            <li>- Wages and social policy</li>
                                            <li>- Product and partnership decisions</li>
                                            <li>- Monitoring dashboards</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Apprehend different managerial actions and marketing decisions around the same objective</li>
                                            <li>- Understand a specific work context</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Developing an analysis and being able to justify it</li>
                                            <li>- Self-analyze and critically reflect on the results obtained</li>
                                            <li>- Establish a personal diagnosis using the 4Ps method (personal, professional, private, public)</li>
                                            <li>- Determine a business problem and propose an action plan</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Master the graphic charter according to the product/service, the market/sector or the target audience/customer</li>
                                            <li>- Create virtual, real or simulated tools</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Reinforce their ability to work in groups</li>
                                            <li>- Building a specification</li>
                                            <li>- Putting a price tag on your action plan</li>
                                            <li>- Manage your time and priorities</li>
                                            <li>- Developing assertiveness</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Collaborative work and the efficiency of digital tools</li>
                                        </ul>


                                        <h4>Year 3 – Strategic Management</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Master the notions of profit center and global strategy</li>
                                            <li>- Mastering cultural differences in the company</li>
                                            <li>- Master the different steps and constraints of preparation and facilitation of a meeting</li>
                                            <li>- Mastering the tools for facilitating a meeting</li>
                                            <li>- Master the legal framework on discrimination</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- The company's overall strategy</li>
                                            <li>- Introduction to geopolitics</li>
                                            <li>- Reminder of the observable variations of diversity: ethnic, religious, economic, technological, political, aesthetic criteria and the national education system</li>
                                            <li>- Reminder of the respect of the legal framework on discrimination in the observation of intercultural variables</li>
                                            <li>- The analysis of divisive factors: multiculturalism, plurilingualism, etc.</li>
                                            <li>- Reminder of the basic notions of meeting facilitation</li>
                                            <li>- The different types of meetings</li>
                                            <li>- Preparation of the meeting</li>
                                            <li>- The course of the meeting</li>
                                            <li>- The specificities of remote meeting</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Accompanying the leader in organizing, retaining and solving problems</li>
                                            <li>- Accompanying change within the company</li>
                                            <li>- Identify the factors of division within a team</li>
                                            <li>- To identify the sources of motivation of the individuals in the service</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- To take into account the individuality of the men for the animation of a team</li>
                                            <li>- Analyze the factors of division within a team and propose solutions</li>
                                            <li>- Propose a management of interculturality in the service of development and sustainability</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Mastering the codes of interpersonal communication</li>
                                            <li>- Adapt your communication to your interlocutor</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Facilitating a meeting</li>
                                            <li>- Translating strategic orientations into operational objectives</li>
                                            <li>- Coordinate resources</li>
                                            <li>- Define the objectives</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Mastering remote meeting tools</li>
                                        </ul>

                                        <h4>Year 3 – Marketing and Communication in a Global Environment</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Mastering multi-channel media and integrating the web and social media in a process of</li>
                                            <li>- Master external audit and market segmentation in order to be able to propose strategic choices</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- From marketing strategy to operational marketing action plan</li>
                                            <li>- The definition of an operational marketing strategy</li>
                                            <li>- The multi-channel operational marketing plan</li>
                                            <li>- The web and social media in the operational marketing plan</li>
                                            <li>- The marketing-sales synergy</li>
                                            <li>- Product orientation to the customer experience</li>
                                            <li>- The external audit</li>
                                            <li>- Market segmentation</li>
                                            <li>- From audit to strategic choices</li>
                                            <li>- The adequacy of the communication strategy in coherence with the general strategy of the company</li>
                                            <li>- The definition of objectives</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Know the roles and missions of strategic marketing, the limits of product orientation and the value of the strategic customer approach</li>
                                            <li>- Understanding the positioning process</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Plan budgets and understand the expected results</li>
                                            <li>- Reinforce reflection while taking action into account</li>
                                            <li>- Monitor and measure results</li>
                                            <li>- Analyze past and present communication</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Implement communication consistent with the overall strategy</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Building a communication plan</li>
                                            <li>- Building a marketing strategy</li>
                                            <li>- Building an attractive print and web message</li>
                                            <li>- Develop market positioning as a source of value</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- To have the necessary knowledge to understand digital and its impact on organizations</li>
                                        </ul>

                                        <h4>Year 3 – Business Development</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Master the legal rules governing commercial activity on the Internet</li>
                                            <li>- Master the knowledge of the sales function, the sales strategy and the implementation of sales objectives</li>
                                            <li>- Master the project management approach applied to a commercial action plan</li>
                                            <li>- Mastering the difference between traditional and large account negotiation</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- The domain name and associated trademarks: rights, monitoring, etc.</li>
                                            <li>- Intellectual property and creation: rights, risks, the scope of the sale</li>
                                            <li>- Editorial content: liability regimes, legal notices, third party rights</li>
                                            <li>- The conditions of sale on the Internet, elements of law related to: ordering process, pricing policies, promotional offers, right of withdrawal, abusive clauses</li>
                                            <li>- File management: CNIL rules and formalities, the obligations of the person in charge, confidentiality, etc.</li>
                                            <li>- Payment: contracts with service providers, sensitive data, etc.</li>
                                            <li>- Contracts for the provision of services: clauses, risks, etc.</li>
                                            <li>- A reminder of the fundamentals of the sales function, sales strategy and sales objectives</li>
                                            <li>- The performance indicators to be set up to monitor commercial activity</li>
                                            <li>- Ask yourself before you act</li>
                                            <li>- The business action plan as an internal company document</li>
                                            <li>- The planning of commercial actions</li>
                                            <li>- Concrete examples of business action plans</li>
                                            <li>- The setting of objectives</li>
                                            <li>- Budget forecasting</li>
                                            <li>- Analysis of the results</li>
                                            <li>- The specificities of a major account</li>
                                            <li>- The interlocutors</li>
                                            <li>- Preparing for negotiations</li>
                                            <li>- Buyers' pitfalls to foil</li>
                                            <li>- Face-to-face negotiation</li>
                                            <li>- The development plan for key accounts</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- To know the legal authorities that govern commercial activity on the Internet and the sources of relevant information</li>
                                            <li>- Understand the overall approach of a sales action plan</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- To advise and accompany the manager in the formalities and the prevention of risks</li>
                                            <li>- Analyze performance results</li>
                                            <li>- Propose a plan of action in front of the right negotiation partners</li>
                                            <li>- Follow the action of its negotiation</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Prepare a negotiation in an autonomous way</li>
                                            <li>- Develop the relational capital of the key account</li>
                                            <li>- Consolidate the business relationship</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Carry out a business intelligence</li>
                                            <li>- Define and manage business objectives</li>
                                            <li>- Plan the actions</li>
                                            <li>- Manage a project and a budget</li>
                                            <li>- Implement a strategic sales plan</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Master the technical tools of e-commerce</li>
                                        </ul>

                                        <h4>Year 3 – Human Resources in a Global Environment</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Master the fundamentals of human resources management</li>
                                            <li>- Master the fundamentals of labour regulations</li>
                                            <li>- Define a skills development policy in response to current and future challenges</li>
                                            <li>- Master the tools for conflict resolution</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- The fundamentals of recruitment</li>
                                            <li>- Recruitment 2.0</li>
                                            <li>- The fundamentals of labor law in an international environment</li>
                                            <li>- Collaboration between the local manager and the HR department</li>
                                            <li>- Training evaluation</li>
                                            <li>- The dashboards of a department HR department</li>
                                            <li>- The definition of a conflict</li>
                                            <li>- The differentiation between a problem, a tension, a crisis and a conflict</li>
                                            <li>- Effective behaviour to get out of conflicts</li>
                                            <li>- Responsibilities in the face of conflict</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Understanding the cultural environments of our scope of action</li>
                                            <li>- Understanding the notion of skill obsolescence</li>
                                            <li>- Know the HR functions related to coaching</li>
                                            <li>- Know the tools and methods of a department's HR department</li>
                                            <li>- Understanding the notion of conflict in the professional context</li>
                                            <li>- To know the behavioral solutions to adopt when faced with conflict situations</li>
                                            <li>- Understand the specificities of labor law in an international environment</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Propose methods of resolution</li>
                                            <li>- Analyze the stakes of his company</li>
                                            <li>- Measuring the results of its actions</li>
                                            <li>- Advising the manager in his social initiatives with employees</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Adapting one's behavior to foreseeable cultural differences</li>
                                            <li>- Communicate at a distance</li>
                                            <li>- Promote your employer brand on social networks</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Dealing with conflict</li>
                                            <li>- Resolve a conflict</li>
                                            <li>- Manage the recruitment process</li>
                                            <li>- Translating HR policy into operational objectives</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- To master the digital tools to manage your team remotely</li>
                                            <li>- Set up a strategy for hunting talent on the Internet</li>
                                            <li>- Master the digital tools of recruitment</li>
                                        </ul>

                                        <h4>Year 3 – Business Accounting – Advanced</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Mastering the economic environment of your company</li>
                                            <li>- Mastering audit and management control tools</li>
                                            <li>- Master the basics of business management</li>
                                            <li>- To master the tools of management piloting</li>
                                            <li>- Master the techniques of cost calculation</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Audit and management control</li>
                                            <li>- Financial management</li>
                                            <li>- The tools of piloting</li>
                                            <li>- Applied computer tools</li>
                                            <li>- The company in its economic environment</li>
                                            <li>- Introduction to Macroeconomics</li>
                                            <li>- The constraints of the company</li>
                                            <li>- The main current financial documents and their role</li>
                                            <li>- The financial performance of the company</li>
                                            <li>- Budget monitoring</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Know the principle of auditing and management control</li>
                                            <li>- Understand the challenges of corporate financial management</li>
                                            <li>- Know common financial terms</li>
                                            <li>- Coordinate the establishment of the budget of his unit</li>
                                            <li>- Identify useful indicators</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Analyze the financial performance of the company</li>
                                            <li>- Increase the profitability of the activities</li>
                                            <li>- Analyze the causes of budget variances</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Writing summary documents</li>
                                            <li>- Communicate internally on results and performance</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Implement the principles of auditing and management control</li>
                                            <li>- Building a business plan</li>
                                            <li>- Costing activities</li>
                                            <li>- Build the budget of his unit</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Mastering computer tools</li>
                                            <li>- To master the software of management control</li>
                                        </ul>

                                        <h4>Year 3 – Professional Development</h4>
                                        <h5>Learning Outcomes</h5>
                                        <h5>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Linking cross-functional skills related to the marketing mix</li>
                                            <li>- Identify its professional activities and missions to establish its competencies</li>
                                        </ul>
                                        <h5>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</h5>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Reflection and definition of the creation project in a group setting</li>
                                            <li>- Determination of the group leader, elaboration of the task list, scheduling of actions</li>
                                            <li>- Feasibility study in relation to the market</li>
                                            <li>- Choice of company and employee status</li>
                                            <li>- Study of the communication campaign</li>
                                            <li>- Establishment of management tables</li>
                                        </ul>
                                        <h5>Skills – at the end of the module/unit the learner will have acquired the following skills:</h5>
                                        <h5>Applying knowledge and understanding</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Apprehend all the fundamentals of marketing and financial and legal management of companies</li>
                                            <li>- Ensure a market feasibility study and a product/service study</li>
                                            <li>- Present a company's marketing strategy in its competitive context</li>
                                        </ul>
                                        <h5>Judgment Skills and Critical Abilities</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Choosing the status of his company and its employees</li>
                                            <li>- Analyze a real professional context</li>
                                        </ul>
                                        <h5>Module-Specific Communication Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Writing of professional materials</li>
                                            <li>- Present your project orally</li>
                                            <li>- Conducting interviews with professionals to discover their job, their career path, etc.</li>
                                        </ul>
                                        <h5>Module-Specific Learner Skills</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Practice group work techniques</li>
                                            <li>- Building management charts</li>
                                        </ul>
                                        <h5>Module-Specific Digital Skills and Competences</h5>
                                        <p>The learner will be able to:</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>- Collaborative work and the efficiency of digital tools</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                        --}}
                            <!-- [END: ACCORDION ITEM TEMPLATE] -->

                        </ul>
                    </div>
                </div>
            </section>

            <!-- Join Ascencia Admission Process Section -->
            <section class="course_details_section section_space pb-0">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="course_details_content">
                                <div class="course_details_item">
                                    <h3 style="color: #a52a2a">Join Ascencia</h3>
                                    <h4 class="details_item_title">Admission Process</h4>
                                    <div class="details_item_desc">

                                        <p style="font-size: 16px;">The applicant must hold a Baccalaureate or RNCP Level IV diploma. Applicants who
                                            do not hold the diploma mentioned above or qualification but have more than two
                                            years of experience in a managerial, commercial or marketing role may be
                                            admitted (at the discretion of the Training Committee).</p>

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

            <!-- Form Section (STRICT: DO NOT CHANGE) -->

        </main>
    </div>
@endsection
