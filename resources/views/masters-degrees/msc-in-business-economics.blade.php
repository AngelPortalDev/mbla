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
            <section class="breadcrumb bg_img ul_li" data-background="{{ asset('/assets/img/bg/breadcrumb_bg.webp') }}">
                <div class="container">
                    <div class="breadcrumb__content text-center">
                        <h1 class="breadcrumb__title_h1">Master Of Science (MSC) In Business Economics</h1>
                        <!-- <p class="breadcrumb__desc">Explore Our Comprehensive Programme</p> -->
                    </div>
                </div>
            </section>
            <!-- breadcrumb end -->

            <!-- course single start -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <img src="{{ asset('/assets/img/course/MA5-B.webp') }}"
                            alt="Master of Science in Business Economics">
                    </div>
                    <div class="row flex-row-reverse mt-none-30">
                        <div class="col-lg-4 mt-30">
                            <div class="course-sidebar">
                                <!-- <div class="course-sidebar__video pos-rel">
                                                    <img src="{{ asset('/assets/img/course/course_single2.jpg') }}" alt="">
                                                    <a class="btn-video btn-video-center popup-video" href="https://www.youtube.com/watch?v=cRXm1p-CNyk"><i class="fas fa-play"></i></a>
                                                </div> -->
                                <h3 class="course-sidebar__title">Programme Includes:</h3>
                                <ul class="course-sidebar__list list-border-none list-unstyled">
                                    <!-- <li><div><span><img src="{{ asset('/assets/img/icon/ci_01.svg') }}" alt=""></span>Price:<span class="price">$120</span></div></li> -->
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_02.svg') }}"
                                                alt="">Intakes:</span><span>Jan /Apr /Jul
                                            /Oct</span>
                                    </li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_03.svg') }}"
                                                alt="">Duration</span><span>18 months</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_04.svg') }}"
                                                alt="">ECTS:</span><span>90 Credits</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_05.svg') }}"
                                                alt="">Mode:</span><span>Face-to-face</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_06.svg') }}"
                                                alt="">Language:</span><span>English</span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_07.svg') }}" alt="">MQF Level
                                            / EQF Level :</span><span>Level 7</span></li>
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
                                        <h3 class="xb-item--desig">Business Economics</h3>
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
                                <P>The Master of Science (MSc) in Business Economics is a graduate-level programme that
                                    combines the fields of business and economics to provide students with a comprehensive
                                    understanding of how economic theory and analysis can be applied in a business context.
                                    The programme aims to equip students with the knowledge and skills necessary to make
                                    strategic decisions, analyse market dynamics, and navigate the complexities of the
                                    business world. It integrates theoretical concepts with practical applications, enabling
                                    students to develop a deep understanding of how economic factors influence business
                                    operations, strategy formulation, and decision-making processes.</p>
                                <p> The overall programme curriculum covers a broad range of subjects, including
                                    microeconomics, macroeconomics, econometrics, monetary theory and business strategy.
                                    Students also have the opportunity to explore various business areas such as marketing,
                                    finance, operations, and international business, and understand how economic principles
                                    influence decision-making in these domains. Practical components such as case studies
                                    and group projects provide students with hands-on experience in applying economic
                                    principles to real-world business scenarios. These opportunities enhance students'
                                    critical thinking, problem-solving, and analytical skills, preparing them for the
                                    challenges of the business world. Students will also have opportunities to engage with
                                    industry professionals through guest lectures, networking events, and career development
                                    workshops, fostering connections and practical insights.</p>
                                <p>The programme is designed to serve the practical part of the business world in a
                                    theoretical and analytical way.</p>
                                </P>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FAQ/Accordion Section -->
            <section class="faq pt-115" data-bg-color="#F1F1E9" style="background-color: rgb(241, 241, 233);">
                <div class="container">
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
                                                            <td>Master of Science (MSc) in Business Economics</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Programme Code</th>
                                                            <td>MSC-BE</td>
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
                                                            <td>2250</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Contact Hours</th>
                                                            <td>450</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Supervised Placement/Practice Hours</th>
                                                            <td>95</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Self-Study Hours</th>
                                                            <td>1178</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Assessment Hours</th>
                                                            <td>527</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Delivery</th>
                                                            <td>Fully Face-to-Face Learning</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mode of Attendance</th>
                                                            <td>Full-Time and Part-Time</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Full-Time)</th>
                                                            <td>1.5 years</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Duration (Part-Time)</th>
                                                            <td>3 years</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Target Audience</th>
                                                            <td>Ages 19-65</td>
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
                                                            <td>Business, Administration and Law</td>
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
                                    <span class="qus"><img src="{{ asset('/assets/img/icon/faq_01.svg') }}"
                                            alt=""></span>
                                    GENERAL INFORMATION
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body current" style="display: none;">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <h3>Duration</h3>
                                            <p>18 months full-time / 36 months part-time</p>
                                            <h3>Mode</h3>
                                            <p>Face-to-face</p>
                                            <h3>Address where the program will be delivered</h3>
                                            <p>23, Vincenzo Dimech Street, Paris, Malta</p>
                                            <h3>Language of instruction</h3>
                                            <p>English language</p>
                                            <h3>Assessment</h3>
                                            <p>When it comes to assessment methods, we have included quite a variety that
                                                will allow learners with different learning styles and abilities to complete
                                                the programme successfully. Students will also have to prepare individual,
                                                and team reports and presentations, apart from written and multiple-choice
                                                examinations. In addition, they will have to prepare a thesis, and submit
                                                assignments.</p>
                                            <h3>MQF Level / EQF Level / RNCP</h3>
                                            <p>Level 7</p>
                                            <h3>ACCREDITING BODY</h3>
                                            <p>Malta Further & Higher Education Authority</p>
                                            <h3>ECTS</h3>
                                            <p>90 Credits</p>
                                            <h3>Accreditation category</h3>
                                            <p>Higher Education Programme</p>
                                        </div>
                                    </div>
                                </div>
                            </li> --}}
                            {{-- <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="{{ asset('/assets/img/icon/faq_02.svg') }}"
                                            alt=""></span>
                                    PROGRAMME UNITS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <p>The full-time Master of Science (MSc) in Business Economics will be carried
                                                out over an 18-month period, into 4 semesters and will be structured as
                                                follows:</p>
                                            <h3>Semester 1:</h3>
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Microeconomics MQF/EQF Level 7,
                                                    7 ECTS</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Macroeconomics MQF/EQF Level 7,
                                                    7 ECTS</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Quantitative Techniques for
                                                    Business Economics Research 1 MQF/EQF Level 7, 6 ECTS</li>
                                            </ul>
                                            <h3>Semester 2:</h3>
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Managerial Accounting and financial
                                                    analysis MQF/EQF Level 7, 7 ECTS</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Policy Analysis MQF/EQF Level 7, 4 ECTS
                                                </li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Strategic Leadership MQF/EQF Level 7, 5
                                                    ECTS</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Quantitative Techniques for
                                                    Business Economics Research 2 MQF/EQF Level 7, 6 ECTS</li>
                                            </ul>
                                            <h3>Semester 3:</h3>
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Ethics and Environmental Social
                                                    Governance (ESG) Frameworks MQF/EQF Level 7, 7 ECTS</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>International Business Transactions
                                                    MQF/EQF Level 7, 5 ECTS</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Global Business Strategy MQF/EQF Level 7,
                                                    10 ECTS</li>
                                            </ul>
                                            <h3>Semester 4:</h3>
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Research in Projects and Organisations
                                                    MQF/EQF Level 7, 20 ECTS</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Public Speaking and Presentation Skills
                                                    MQF/EQF Level 7, 6 ECTS</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li> --}}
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
                                                <table class="table table-bordered mb-22 programme-overview-table font">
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
                                                            <td>MSC-BE-D1</td>
                                                            <td>Policy Analysis</td>
                                                            <td>4</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Interactive lecture and tutorial format; guest speakers,
                                                                group discussions</td>
                                                            <td>2-hour written exam (100%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-BE-D2</td>
                                                            <td>Strategic Leadership</td>
                                                            <td>5</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Interactive lectures and tutorials; guest speakers, group
                                                                discussions</td>
                                                            <td>Individual assignment (100%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-BE-D3</td>
                                                            <td>Managerial Accounting and Financial Analysis</td>
                                                            <td>7</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures and tutorials; in-class practice exercises</td>
                                                            <td>Exam 3 hours (70%), Individual assignment (30%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-BE-D4</td>
                                                            <td>Ethics and Environmental Social Governance (ESG) Frameworks
                                                            </td>
                                                            <td>7</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Interactive lecture and tutorial format; guest speakers,
                                                                group discussions</td>
                                                            <td>Case study 2000 words (100%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-BE-D5</td>
                                                            <td>Advanced Quantitative Techniques for Business Research 1
                                                            </td>
                                                            <td>6</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures and tutorials; in-class practice exercises, group
                                                                sessions</td>
                                                            <td>Exam 1.5 hours (70%), Continuous assignments (30%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-BE-D6</td>
                                                            <td>Advanced Quantitative Techniques for Business Research 2
                                                            </td>
                                                            <td>6</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures and tutorials; in-class practice exercises, group
                                                                sessions</td>
                                                            <td>Exam 1.5 hours (70%), Continuous assignments (30%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-BE-D7</td>
                                                            <td>Advanced Microeconomics</td>
                                                            <td>7</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Interactive lecture and tutorial format; guest speakers,
                                                                group discussions</td>
                                                            <td>Exam 3 hours (70%), Continuous assignments (30%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-BE-D8</td>
                                                            <td>Advanced Macroeconomics</td>
                                                            <td>7</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Interactive lecture and tutorial format; guest speakers,
                                                                group discussions</td>
                                                            <td>Exam 3 hours (70%), Continuous assignments (30%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-BE-D9</td>
                                                            <td>International Business Transactions</td>
                                                            <td>5</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures and tutorials</td>
                                                            <td>Individual assignment of 2500 words (100%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-BE-D10</td>
                                                            <td>Global Business Strategy</td>
                                                            <td>10</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures and tutorials; mock exams, group discussion</td>
                                                            <td>Written exam (50%), Individual assignment of 3000 words
                                                                (50%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-BE-D11</td>
                                                            <td>Research in Projects and Organisations</td>
                                                            <td>20</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Lectures and tutorials using an inquiry-based learning
                                                                approach</td>
                                                            <td>Individual thesis (15,000–20,000 words) (100%)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>MSC-BE-D12</td>
                                                            <td>Public Speaking and Presentation Skills</td>
                                                            <td>6</td>
                                                            {{-- <td>7</td> --}}
                                                            <td>Interactive lecture and tutorial format</td>
                                                            <td>Individual presentation 10 minutes (40%), Feedback report
                                                                (30%), 3 reflective journal entries (30%)</td>
                                                        </tr>

                                                        <tr>
                                                            <th colspan="2">Total</th>
                                                            <th>90</th>
                                                            <th colspan="3"></th>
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
                                        <img src="{{ asset('/assets/img/icon/faq_03.svg') }}" alt="">
                                    </span>
                                    TARGET GROUP AND ENTRY REQUIREMENTS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <h5 class="mb-10">3.1 Target Group</h5>
                                            <p>
                                                The Master of Science (MSc) in Business Economics is a graduate programme
                                                that attracts national and international students from various academic
                                                backgrounds who are interested in gaining advanced knowledge and skills in
                                                the field of business and economics.

                                                Students from different backgrounds may apply to the programme, specifically
                                                graduates from business majors such as business administration, economics,
                                                finance, accounting, or management. Graduates with a bachelor's degree in
                                                economics who want to specialise further in business-related applications of
                                                economic theory may choose to pursue this programme.

                                                The MSc in Business Economics may also target professionals working in
                                                finance-related roles, such as financial analysts, investment bankers, or
                                                portfolio managers, who seek to strengthen their quantitative and analytical
                                                skills.

                                                Additionally, professionals from diverse fields who wish to transition into
                                                business or economics-oriented roles and meet the entry requirements are
                                                encouraged to apply.
                                            </p>

                                            <h5 class="mt-30 mb-10">3.2 Entry Requirements</h5>

                                            <ul class="xb-list list-unstyled mb-10">
                                                <li>
                                                    <span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>
                                                    Bachelor's or postgraduate degree in Economics, Business,
                                                    Administration, Management, or a related field.
                                                </li>

                                                <li>
                                                    <span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>
                                                    Minimum 180 ECTS from a recognized higher education institution.
                                                </li>

                                                <li>
                                                    <span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>
                                                    For applicants without a relevant bachelor's qualification, a minimum
                                                    GPA of 2.2 (or equivalent) is required.
                                                </li>

                                                <li>
                                                    <span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>
                                                    C1-level English proficiency.
                                                </li>

                                                <li>
                                                    <span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>
                                                    Applicants may also be considered through the Recognition of Prior
                                                    Learning (RPL) process.
                                                </li>

                                                <li>
                                                    <span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>
                                                    Submission of academic qualifications and transcripts is required.
                                                </li>
                                            </ul>



                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="{{ asset('/assets/img/icon/faq_04.svg') }}"
                                            alt=""></span>
                                    RELATIONSHIP TO OCCUPATION
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <p>The Master of Science (MSc) in Business Economics will prepare students for
                                                the following occupations:</p>
                                            <ul class="xb-list list-unstyled mb-10">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Financial Analyst</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Business Analyst</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Management Consultant</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Economist</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Operations Analyst</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Research Associate (Economics)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Data Analyst</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            {{-- <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="{{ asset('/assets/img/icon/faq_05.svg') }}"
                                            alt=""></span>
                                    LEARNING HOURS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Public Policy Analysis 100 (Contact Hours
                                                    : 20 | Self-Study : 60 | Supervised, Placement and Tutorials : 8 |
                                                    Assessment : 12)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Strategic Leadership 125 (Contact Hours :
                                                    25 | Self-Study : 52 | Supervised, Placement and Tutorials : 8 |
                                                    Assessment : 40)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Managerial Accounting and Financial
                                                    Analysis 175 (Contact Hours : 35 | Self-Study : 97 | Supervised,
                                                    Placement and Tutorials : 8 | Assessment : 35)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Ethics and Environmental Social
                                                    Governance (ESG) Frameworks 175 (Contact Hours : 35 | Self-Study : 95 |
                                                    Supervised, Placement and Tutorials : 5 | Assessment : 40)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Quantitative Techniques for
                                                    Business Research 1 150 (Contact Hours : 30 | Self-Study : 75 |
                                                    Supervised, Placement and Tutorials : 5 | Assessment : 40)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Quantitative Techniques for
                                                    Business Research 2 150 (Contact Hours : 30 | Self-Study : 75 |
                                                    Supervised, Placement and Tutorials : 5 | Assessment : 40)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Microeconomics 175 (Contact
                                                    Hours : 35 | Self-Study : 97 | Supervised, Placement and Tutorials : 8 |
                                                    Assessment : 35)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Macroeconomics 175 (Contact
                                                    Hours : 35 | Self-Study : 97 | Supervised, Placement and Tutorials : 8 |
                                                    Assessment : 35)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>International Business Transactions 125
                                                    (Contact Hours : 25 | Self-Study : 50 | Supervised, Placement and
                                                    Tutorials : 10 | Assessment : 40)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Global Business Strategy 250 (Contact
                                                    Hours : 50 | Self-Study : 128 | Supervised, Placement and Tutorials : 10
                                                    | Assessment : 62)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Research in Projects and Organisations
                                                    500 (Contact Hours : 100 | Self-Study : 250 | Supervised, Placement and
                                                    Tutorials : 10 | Assessment : 140)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Public Speaking and Presentation Skills
                                                    150 (Contact Hours : 30 | Self-Study : 102 | Supervised, Placement and
                                                    Tutorials : 10 | Assessment : 8)</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li> --}}
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus">
                                        <img src="{{ asset('/assets/img/icon/faq_06.svg') }}" alt="">
                                    </span>
                                    PROGRAMME LEARNING OUTCOMES
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <h5 class="mb-10">5.1 Knowledge and Understanding</h5>
                                            <p>The learner will be able to:</p>

                                            <ul class="xb-list list-unstyled mb-55">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Master macro and microeconomics
                                                    theories, including concepts such as supply and demand, market
                                                    structures, consumer behaviour, production, inflation, employment,
                                                    monetary policy, and fiscal policy.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Master economic theories and models to
                                                    analyse real-world business problems. Learn to evaluate economic
                                                    policies, assess the economic impact of business decisions, and make
                                                    data-driven recommendations to support managerial and strategic
                                                    decision-making.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Master strong quantitative skills and
                                                    the ability to apply statistical and econometric methods to analyse
                                                    economic data, conduct forecasting, estimate economic models, and assess
                                                    the impact of economic variables on business outcomes.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Master how economic principles can
                                                    inform strategic decision-making in business settings. Learn to evaluate
                                                    competitive environments, conduct industry analysis, identify market
                                                    opportunities, and formulate effective business strategies.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Master principles of financial
                                                    management, including topics such as financial statement analysis,
                                                    capital budgeting, risk management, cost of capital, and financial
                                                    decision-making in the context of firms and investment projects.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Acquire research skills, including the
                                                    ability to design and conduct empirical research, collect and analyse
                                                    data, and critically evaluate economic literature. Also develop skills
                                                    in academic writing and presenting research findings.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Master ethical issues in business and
                                                    economics, as well as an understanding of sustainable business
                                                    practices. The social and environmental implications of economic
                                                    decisions will be considered and strategies for responsible and
                                                    sustainable business management explored.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Identify public policies and master the
                                                    ability to understand and assess the impact of public policy on industry
                                                    and society.</li>
                                            </ul>

                                            <h5 class="mb-10">5.2 Skills</h5>
                                            <p>The learner will be able to:</p>

                                            <ul class="xb-list list-unstyled mb-10">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Skilfully apply economic principles to
                                                    analyze and interpret economic phenomena and their impact on business
                                                    decision-making. Apply economic theory and analysis to specific business
                                                    areas such as marketing, finance, operations, and international
                                                    business. Understand how economic factors influence business decisions,
                                                    market behavior, pricing strategies, and consumer demand.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Skilfully apply quantitative methods,
                                                    statistical techniques, and econometric models to analyze economic data.
                                                    Use statistical software to conduct data analysis, interpret results,
                                                    and draw meaningful conclusions.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Masterfully practice the principles of
                                                    strategic management and develop the ability to assess the competitive
                                                    landscape, identify business opportunities, and formulate effective
                                                    business strategies. Analyze industry dynamics, market trends, and
                                                    competitive forces to make informed strategic decisions.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Skilfully apply financial analysis
                                                    techniques to evaluate investment opportunities, assess financial
                                                    performance, and make sound financial decisions. Understand the
                                                    principles of corporate finance, capital budgeting, risk management, and
                                                    financial planning.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Demonstrate proficiency in Public Policy
                                                    Analysis in investigating the theoretical principles and practical
                                                    expertise involved in policy analysis.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Demonstrate proficiency in conducting
                                                    independent research, including formulating research questions,
                                                    designing research studies, collecting and analyzing data, and drawing
                                                    conclusions based on empirical evidence. Develop critical thinking and
                                                    research evaluation skills.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Meticulously communicate complex
                                                    economic concepts and research findings to both specialized and
                                                    non-specialized audiences. Present information and ideas in a clear,
                                                    concise, and persuasive manner through written reports, presentations,
                                                    and discussions.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Masterfully recognize and address
                                                    ethical issues and social responsibility considerations in business and
                                                    economic decision-making. Understand the ethical implications of
                                                    economic policies, corporate practices, and societal impact.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Adopt a global mindset and understand
                                                    the implications of globalization on business and economic dynamics.
                                                    Analyze international trade, financial markets, and cross-cultural
                                                    issues in a business context.</li>

                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span> Champion professionalism, teamwork, and
                                                    leadership skills. Adapt to changing business environments, work
                                                    effectively in diverse teams, and continuously update knowledge and
                                                    skills in response to emerging economic trends.</li>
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
                                            <ul class="xb-list list-unstyled mb-10">
                                                <li>Ascencia Malta employs a variety of pedagogical methods to cater for
                                                    different learning styles. Although the majority of the lessons will be
                                                    taught via face-to-face lectures, other methods are also included such
                                                    as practical-based learning, field trips, seminars, tutorials and
                                                    workshops.</li>
                                                <li>Lectures at Ascencia Malta are balanced between theory and practice.
                                                    Students will be exposed to the theoretical underpinnings of the topic
                                                    they are following, and will also be provided with real workplace
                                                    examples or case study scenarios whereby students need to engage with
                                                    the material in class and provide suitable comments to the group. The
                                                    aim is to ensure that all theoretical material is understood and
                                                    connected to real-life examples that are carried out in practice. The
                                                    goal is to ensure that after completing each module, the student has
                                                    acquired workplace skills.</li>
                                                <li>Continuous assessments are a part of Ascencia Malta's programmes as they
                                                    help the students gauge their level of understanding of the topic, and
                                                    discuss this with their lecturers. In addition, students are given
                                                    timely and detailed feedback on continuous assessments which they are
                                                    welcome to discuss with their lecturers to ensure that the student knows
                                                    what their areas of development are in the topic and can work on them
                                                    accordingly.</li>
                                                <li>Guest lectures are also a part of Ascencia Malta's pedagogical approach
                                                    in order to ensure that students can connect what they are learning to
                                                    contemporary businesses, to engage with industry professionals on their
                                                    topics and to develop their professional network.</li>
                                                <li>Collaborative learning is built into the fabric of each class, whereby
                                                    small numbers facilitate in-class exercises, simulations, role-plays for
                                                    the learning experience to be enriched. Ascencia Malta's staff and
                                                    students are from all over the globe, presenting a rich and
                                                    international view of the topics that they are engaging with.</li>
                                                <li>The presence of supervised tutorials in each module also ensures that
                                                    students are given guidance and direction on the expectations of them
                                                    throughout their module and programme, that they understand their
                                                    coursework, and that they are given space and time to review any
                                                    concepts or theories that they feel they have not yet grasped fully in
                                                    regular classes.</li>
                                                <h5 class="mb-10 mt-10">8.2 General Assessment Methods</h5>
                                                <p>
                                                    Ascencia Malta has included a variety of assessment methods that will
                                                    allow learners with different learning styles and abilities to complete
                                                    the programme successfully. Students will have to prepare individual and
                                                    team reports and presentations, apart from written and multiple-choice
                                                    examinations. In addition, they will have to prepare a thesis and submit
                                                    assignments.
                                                </p>
                                                <h5 class="mb-10 mt-10">8.3 Grading and Progression</h5>
                                                <li>
                                                    For each module, students are required to achieve the minimum pass mark.
                                                    Students who fail the module have an opportunity to resit. Should the
                                                    student fail a second time, they will need to repeat the complete
                                                    module.
                                                </li>
                                                <li>
                                                    The grading system uses the following grades: A (80–100%) for work
                                                    displaying exceptional quality; B (70–79%) for work displaying
                                                    comprehensive and critical understanding; C (55–69%) for work displaying
                                                    substantial understanding; D (50–54%) for work displaying fair but below
                                                    average quality; P for pass/fail assessments; F (0–49%) for
                                                    unsatisfactory or failing work; I for temporary incomplete grades; and W
                                                    for approved withdrawals.

                                                </li>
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
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <h3>Postgraduate Certificate in Business Economics</h3>
                                            <p>MQF/EQF Level: 7 | ECTS: 30</p>
                                            <p>Duration: Full-time 6 months and/or Part-time 12 months</p>
                                            <p>To receive this award, the student must successfully complete the following
                                                modules:</p>

                                            <ul class="xb-list list-unstyled mb-25">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Policy Analysis (4 ECTS)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Quantitative Techniques for
                                                    Business Research 1 (6 ECTS)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Quantitative Techniques for
                                                    Business Research 2 (6 ECTS)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Microeconomics (7 ECTS)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Advanced Macroeconomics (7 ECTS)</li>
                                            </ul>

                                            <h3 class="mt-4">Postgraduate Diploma in Business Economics</h3>
                                            <p>MQF/EQF Level: 7 | ECTS: 60</p>
                                            <p>Duration: Full-time 12 months and/or Part-time 24 months</p>
                                            <p>To receive this award, the student must successfully complete the following
                                                modules:</p>

                                            <ul class="xb-list list-unstyled pb-40">
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Strategic Leadership (5 ECTS)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Managerial Accounting and Financial
                                                    Analysis (7 ECTS)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Ethics and ESG Frameworks (7 ECTS)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>International Business Transactions (5
                                                    ECTS)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Global Business Strategy (10 ECTS)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Public Speaking and Presentation Skills
                                                    (6 ECTS)</li>
                                                <li><span><img src="{{ asset('/assets/img/icon/check-2.svg') }}"
                                                            alt=""></span>Plus all Postgraduate Certificate modules
                                                    (30 ECTS)</li>
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </section>

            <!-- Form Section -->

        </main>
        <!-- main area end  -->

    </div>
@endsection
