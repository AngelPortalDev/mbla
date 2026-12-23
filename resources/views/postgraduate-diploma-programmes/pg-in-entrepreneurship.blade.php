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
                            <h1 class="breadcrumb__title_h1">Post Graduate Diploma in Entrepreneurship</h1>
                            <!-- {{-- <p class="breadcrumb__desc">Explore Our Comprehensive Programs</p> --}} -->
                        </div>
                    </div>
                </section>

                <!-- Course Details -->
                <section class="course-single pt-120 pb-30">
                    <div class="container">
                        <div class="course-single-image">
                            <!-- Placeholder Image -->
                            <img src="{{ asset('/assets/img/course/PG9-B.webp') }}"
                                alt="Postgraduate Diploma in Entrepreneurship">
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
                                        <li><span><img src="/assets/img/icon/ci_02.svg"
                                                    alt="">Intakes:</span><span>Jan /Apr /Jul /Oct</span></li>
                                        <li><span><img src="{{ asset('/assets/img/icon/ci_03.svg') }}"
                                                    alt="">Duration:</span><span>12 Months</span></li>
                                        <li><span><img src="{{ asset('/assets/img/icon/ci_04.svg') }}"
                                                    alt="">ECTS:</span><span>60 credits</span></li>
                                        <li><span><img src="{{ asset('/assets/img/icon/ci_05.svg') }}"
                                                    alt="">Mode:</span><span>Face-to-face</span></li>
                                        <li><span><img src="{{ asset('/assets/img/icon/ci_06.svg') }}"
                                                    alt="">Language:</span><span>English</span></li>
                                        <li><span><img src="{{ asset('/assets/img/icon/ci_07.svg') }}" alt="">MQF
                                                Level / EQF Level :</span><span>Level 7</span></li>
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
                                                    <svg width="16" height="16" viewBox="0 0 24 24"
                                                        fill="currentColor">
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
                            <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>

                                    <!-- <h1 class="course-single-content_h1">Post Graduate Diploma in Entrepreneurship</h1> -->
                                    <p>The Post Graduate Diploma in Entrepreneurship is designed for aspiring entrepreneurs
                                        and individuals seeking to work in small or growing businesses, equipping them with
                                        the knowledge and skills required to identify, evaluate, and develop business
                                        opportunities. This programme covers key areas such as branding, marketing, business
                                        theory and practice, business planning, and finance, while fostering the ability to
                                        develop effective strategies and tactics to bring ideas to fruition. It also focuses
                                        on cultivating an entrepreneurial mindset, enabling students to turn ideas into
                                        reality and take calculated risks in dynamic business environments.</p>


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
                                        <span class="qus"><img src="{{ asset('/assets/img/icon/faq_02.svg') }}"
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
                                                    <table class="table table-bordered mb-0 programme-overview-table"
                                                        style="background-color: rgb(241, 241, 233);">
                                                        <table class="table table-bordered mb-25 programme-overview-table">
                                                            <tbody>

                                                                <tr>
                                                                    <th>Programme Title</th>
                                                                    <td>Post Graduate Diploma in Entrepreneurship</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Provider</th>
                                                                    <td>Ascencia International</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Licence Number</th>
                                                                    <td>2021-018</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Institution Category</th>
                                                                    <td>Higher Education Institution</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Accrediting Body</th>
                                                                    <td>Malta Further & Higher Education Authority</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>MQF/EQF Level</th>
                                                                    <td>Level 7</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Total ECTS</th>
                                                                    <td>60</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Total Learning Hours</th>
                                                                    <td>1500</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Contact Hours</th>
                                                                    <td>300</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Supervised Placement/Practice Hours</th>
                                                                    <td>75</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Self-Study Hours</th>
                                                                    <td>800</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Assessment Hours</th>
                                                                    <td>325</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Mode of Delivery</th>
                                                                    <td>Fully Face-to-Face Learning</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Mode of Attendance</th>
                                                                    <td>Full-Time</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Duration (Full-Time)</th>
                                                                    <td>12 months</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Language of Instruction</th>
                                                                    <td>English</td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Delivery Address</th>
                                                                    <td>
                                                                        Paris Campus: 50 avenue des Champs-Élysées, 75008 Paris, FRN
                                                                        1502, Malta.
                                                                        <!-- Swieqi Campus: 88, 90 Triq It-Tiben, Swieqi SWQ 3034, Malta -->
                                                                    </td>
                                                                </tr>

                                                                <tr>
                                                                    <th>Assessment Methods</th>
                                                                    <td>
                                                                        Individual and group reports, presentations, written
                                                                        exams,
                                                                        multiple-choice exams, assignments, and thesis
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
                                    <div class="acc-btn ">
                                        <span class="qus"><img
                                                src="https://www.ascenciamalta.edu.mt/assets/img/icon/faq_02.svg"
                                                alt=""></span>
                                        PROGRAMME STRUCTURE
                                        <span class="arrow"><span></span></span>
                                    </div>
                                    <div class="acc_body font" style="display: none">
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
                                                                <td>Principles of Venture Formation</td>
                                                                <td>8</td>
                                                                {{-- <td>7</td> --}}
                                                            </tr>
                                                            <tr>
                                                                <td>Principles of Entrepreneurship</td>
                                                                <td>12</td>
                                                                {{-- <td>7</td> --}}
                                                            </tr>
                                                            <tr>
                                                                <td>Principles of Brand Formation</td>
                                                                <td>8</td>
                                                                {{-- <td>7</td> --}}
                                                            </tr>
                                                            <tr>
                                                                <td>Project Management</td>
                                                                <td>12</td>
                                                                {{-- <td>7</td> --}}
                                                            </tr>
                                                            <tr>
                                                                <td>Research in Projects and Organisations</td>
                                                                <td>20</td>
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
                                {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_01.svg') }}" alt=""></span>
                              GENERAL INFORMATION
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li><strong>Duration:</strong> 12 months full-time</li>
                                            <li><strong>Mode:</strong> Face-to-face</li>
                                            <li><strong>Address where the program will be delivered:</strong> 50 avenue des Champs-Élysées, 75008 Paris, France.</li>
                                            <li><strong>Language of instruction:</strong> English language</li>
                                        </ul>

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
                .programme-details-table th,
                .programme-details-table td {
                    background-color: rgb(241, 241, 233) !important;
                }
            </style>

            <div class="table-responsive">
                <table class="table table-bordered mb-0 programme-details-table"
                       style="background-color: rgb(241, 241, 233);">

                    <tbody>
                        <tr>
                            <th><strong>Module Code</strong></th>
                            <td>MA-HRM-D13</td>
                        </tr>
                        <tr>
                            <th><strong>Module Title</strong></th>
                            <td>Principles of Entrepreneurship</td>
                        </tr>
                        <tr>
                            <th><strong>ECTS Credits</strong></th>
                            <td>12</td>
                        </tr>
                        <tr>
                            <th><strong>MQF/EQF Level</strong></th>
                            <td>7</td>
                        </tr>
                        <tr>
                            <th><strong>Compulsory For</strong></th>
                            <td>LBD, ENT</td>
                        </tr>
                        <tr>
                            <th><strong>Total Learning Hours</strong></th>
                            <td>300 hours</td>
                        </tr>
                        <tr>
                            <th><strong>Mode of Delivery</strong></th>
                            <td>Fully Face-to-Face</td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>
</li> --}}

                                <li class="accordion block">
                                    <div class="acc-btn">
                                        <span class="qus"><img src="/assets/img/icon/faq_03.svg"
                                                alt=""></span>
                                        TARGET GROUP AND ENTRY REQUIREMENTS
                                        <span class="arrow"><span></span></span>
                                    </div>
                                    <div class="acc_body">
                                        <div class="col-lg-12 mt-30">
                                            <div class="course-single-content mt-25">

                                                <ul class="xb-list list-unstyled mb-25">

                                                    <h3>Target Group :</h3>
                                                    <p>
                                                        The Post Graduate Diploma in Entrepreneurship is a graduate-level
                                                        programme designed for both national and international students who
                                                        aspire to develop entrepreneurial capabilities and pursue careers in
                                                        starting or managing businesses. The programme is particularly
                                                        suitable for graduates from diverse academic backgrounds such as
                                                        humanities, sciences, business, management, communication,
                                                        psychology, and related fields who wish to gain practical and
                                                        strategic knowledge in entrepreneurship. It also attracts
                                                        individuals aiming to enhance their creativity, leadership, and
                                                        decision-making skills, as well as professionals seeking to
                                                        transition into entrepreneurial roles or contribute to innovation
                                                        within organisations.
                                                    </p>
                                                </ul>
                                                <ul class="xb-list list-unstyled mb-25">
                                                    <h3>Entry Requirements :</h3>



                                                    <ul class="xb-list list-unstyled mb-25">
                                                        <li>
                                                            <span><img src="/assets/img/icon/check-2.svg"
                                                                    alt=""></span>
                                                            Bachelor's degree or MQF/EQF Level 6 qualification in a relevant
                                                            field.
                                                        </li>

                                                        <li>
                                                            <span><img src="/assets/img/icon/check-2.svg"
                                                                    alt=""></span>
                                                            Minimum 180 ECTS from a recognized higher education institution.
                                                        </li>

                                                        <li>
                                                            <span><img src="/assets/img/icon/check-2.svg"
                                                                    alt=""></span>
                                                            Relevant academic background in Business, Management,
                                                            Administration, Communication, Journalism, Psychology,
                                                            Humanities, Sciences, Arts, or a related discipline.
                                                        </li>

                                                        <li>
                                                            <span><img src="/assets/img/icon/check-2.svg"
                                                                    alt=""></span>
                                                            Strong written and verbal communication skills.
                                                        </li>

                                                        <li>
                                                            <span><img src="/assets/img/icon/check-2.svg"
                                                                    alt=""></span>
                                                            One year of business-related work experience is considered an
                                                            asset.
                                                        </li>

                                                        <li>
                                                            <span><img src="/assets/img/icon/check-2.svg"
                                                                    alt=""></span>
                                                            Applicants may also be considered through the Recognition of
                                                            Prior Learning (RPL) process.
                                                        </li>

                                                        <li>
                                                            <span><img src="/assets/img/icon/check-2.svg"
                                                                    alt=""></span>
                                                            Submission of academic qualifications and transcripts is
                                                            required.
                                                        </li>
                                                    </ul>

                                                </ul>

                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="accordion block">
                                    <div class="acc-btn">
                                        <span class="qus">
                                            <img src="/assets/img/icon/faq_04.svg" alt="">
                                        </span>
                                        RELATIONSHIP TO OCCUPATION
                                        <span class="arrow"><span></span></span>
                                    </div>

                                    <div class="acc_body">
                                        <div class="col-lg-12 mt-30">
                                            <div class="course-single-content mt-25">

                                                <p>
                                                    The Post Graduate Diploma in Entrepreneurship will prepare students for
                                                    the following occupations:
                                                </p>

                                                <ul class="xb-list list-unstyled mb-25">

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Business Development Managers</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Strategic Operations Managers</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Executive Managers</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Business Continuity Planners</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Business Operations Specialists</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Management Analysts</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Public Relations Managers</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Chief Executives</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Marketing Specialists</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Marketing Managers</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Market Research Analysts</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Brand Specialists</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Agents and Business Managers of
                                                        Artists, Performers and Athletes</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Product Marketing Manager</li>

                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Entrepreneur</li>

                                                </ul>

                                            </div>
                                        </div>
                                    </div>
                                </li>
                                {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_01.svg') }}" alt=""></span>
                                PROGRAMME UNITS
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <h4>Semester 1:</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>Principles of Venture Formation, MQF/EQF Level 7, 8 ECTS</li>
                                            <li>Principles of Entrepreneurship, MQF/EQF Level 7, 12 ECTS</li>
                                        </ul>
                                        <h4>Semester 2:</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>Principles of Brand Formation, MQF/EQF Level 7, 8 ECTS</li>
                                            <li>Project Management, MQF/EQF Level 7, 12 ECTS</li>
                                        </ul>
                                        <h4>Semester 3:</h4>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>Professional Development -12 ECTS MQF / EQF LEVEL 7</li>
                                            <li>International Marketing – 8 ECTS MQF / EQF LEVEL 7</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li> --}}

                                {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_02.svg') }}" alt=""></span>
                                ENTRY REQUIREMENTS
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <p>Students who have no training in the field must have completed a bachelors in a relevant subject or have completed an MQF/EQF Level 6 qualification.</p>
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>A bachelor’s degree or graduate degree in humanities, sciences, human resources, organisational behaviour, business, administration, management, communication, journalism, psychology, arts or a related field</li>
                                            <li>Minimum 180 ECTS at MQF/EQF Level 6 previously acquired at a Higher Education institution</li>
                                            <li>Outstanding written and oral communication skills</li>
                                            <li>A minimum of one year of work experience in a business environment will be considered as an asset</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li> --}}

                                {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_03.svg') }}" alt=""></span>
                                RELATIONSHIP TO OCCUPATION
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li>Business Development Managers</li>
                                            <li>Strategic Operations Managers</li>
                                            <li>Executive Managers</li>
                                            <li>Business Continuity Planners</li>
                                            <li>Business Operations Specialists</li>
                                            <li>Management Analysts</li>
                                            <li>Public Relations Managers</li>
                                            <li>Chief Executives</li>
                                            <li>Marketing Specialists</li>
                                            <li>Marketing Managers</li>
                                            <li>Market Research Analysts</li>
                                            <li>Brand Specialists</li>
                                            <li>Agents and Business Managers of Artists, Performers and Athletes</li>
                                            <li>Product Marketing Manager</li>
                                            <li>Entrepreneur</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li> --}}

                                {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_04.svg') }}" alt=""></span>
                                LEARNING HOURS
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <ul class="xb-list list-unstyled mb-55">
                                            <li><strong>Principles of Venture Formation – 200</strong> (Contact Hours : 40 | Self-Study : 106 | Supervised, Placement and Tutorials : 10 | Assessment : 44).</li>
                                            <li><strong>Principles of Entrepreneurship – 300</strong> (Contact Hours : 60 | Self-Study : 140 | Supervised, Placement and Tutorials : 10 | Assessment : 90).</li>
                                            <li><strong>Principles of Brand Formation – 200</strong> (Contact Hours : 40 | Self-Study : 100 | Supervised, Placement and Tutorials : 10 | Assessment : 50).</li>
                                            <li><strong>International Marketing – 200</strong> (Contact Hours : 40 | Self-Study : 100 | Supervised, Placement and Tutorials : 10 | Assessment : 50).</li>
                                            <li><strong>Project Management – 300</strong> (Contact Hours : 60 | Self-Study : 150 | Supervised, Placement and Tutorials : 10 | Assessment : 80).</li>
                                            <li><strong>Public Speaking and Presentation Skills – 150</strong> (Contact Hours : 30 | Self-Study : 102 | Supervised, Placement and Tutorials : 10 | Assessment : 8).</li>
                                            <li><strong>Cross Media Marketing – 100</strong> (Contact Hours : 20 | Self-Study : 30 | Supervised, Placement and Tutorials : 10 | Assessment : 40).</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li> --}}

                                <li class="accordion block">
                                    <div class="acc-btn">
                                        <span class="qus"><img src="/assets/img/icon/faq_03.svg"
                                                alt=""></span>
                                        PROGRAMME LEARNING OUTCOMES
                                        <span class="arrow"><span></span></span>
                                    </div>
                                    <div class="acc_body">
                                        <div class="col-lg-12 mt-30">
                                            <div class="course-single-content mt-25">

                                                <h3>5.1 Knowledge and Understanding</h3>
                                                <p>The learner will be able to:</p>

                                                <ul class="xb-list list-unstyled mb-55">
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Understand and apply project and
                                                        resource planning principles to address business problems in both
                                                        managerial and consultancy contexts.</li>
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Understand the importance of peer
                                                        review and feedback mechanisms in improving decision-making and
                                                        professional development.</li>
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Understand appropriate research
                                                        methodologies and ethical frameworks required to conduct empirical
                                                        work in business and entrepreneurial settings.</li>
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Understand the role of communication
                                                        and presentation strategies in aligning with organisational goals
                                                        and objectives.</li>
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Understand international marketing
                                                        concepts, including product development, pricing, distribution, and
                                                        promotion strategies in global markets.</li>
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Understand the impact of human
                                                        capital factors such as cultural attitudes, entrepreneurial
                                                        ecosystems, networks, talent, and education systems on business
                                                        growth and development.</li>
                                                </ul>

                                                <h3 class="mt-30">5.2 Skills</h3>
                                                <p>The learner will be able to:</p>

                                                <ul class="xb-list list-unstyled mb-25">
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Apply project and resource planning
                                                        principles effectively to solve business problems as both a project
                                                        manager and a consultant.</li>
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Strategically engage in peer review
                                                        and actively seek and incorporate feedback to improve performance
                                                        and outcomes.</li>
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Conduct empirical research using
                                                        appropriate methodologies while adhering to ethical standards.</li>
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Develop and implement effective
                                                        communication and presentation strategies that align with
                                                        organisational objectives.</li>
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Execute comprehensive marketing plans
                                                        for international markets, including product development, pricing,
                                                        distribution, and promotion strategies.</li>
                                                    <li><span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>Predict, recognise, adapt to, and
                                                        manage human capital challenges that may impact entrepreneurial
                                                        growth and organisational performance.</li>
                                                </ul>

                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <!-- TEACHING, LEARNING, AND ASSESSMENT -->
                                <li class="accordion block">
                                    <div class="acc-btn text-uppercase">
                                        <span class="qus"><img src="/assets/img/icon/faq_02.svg"
                                                alt=""></span>
                                        TEACHING, LEARNING, AND ASSESSMENT
                                        <span class="arrow"><span></span></span>
                                    </div>

                                    <div class="acc_body pb-25">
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
                                                <div class="wrapper-table font table-responsive1 pb-15">
                                                    <table class="table table-bordered programme-overview-table" id="tableformate">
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
                            </ul>
                        </div>
                    </div>
                </section>


                <!-- Form Section (STRICT: DO NOT CHANGE) -->

            </main>
        </div>
    @endsection
