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
                        <h1 class="breadcrumb__title_h1">Post Graduate Diploma of Business Administration in Leadership Excellence</h1>
                        <!-- {{-- <p class="breadcrumb__desc">Explore Our Comprehensive Programs</p> --}} -->
                    </div>
                </div>
            </section>

            <!-- Course Details -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <!-- Placeholder Image -->
                        <img src="{{ asset('/assets/img/course/PG2-B.webp') }}"
                            alt="Postgraduate Diploma in Business Administration in Leadership Excellence">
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
                                                alt="">Duration:</span><span>12 months</span></li>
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
                                <!-- <h1 class="course-single-content_h1">Post Graduate Diploma of Business Administration in
                                    Leadership Excellence</h1> -->
                                    <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>
                                <p>The Post Graduate Diploma of Business Administration in Leadership Excellence is a
                                    graduate-level programme designed to equip current and aspiring leaders with the skills,
                                    knowledge, and mindset required to navigate the challenges of an increasingly dynamic
                                    and change-driven business environment. The programme aims to prepare individuals to
                                    take on significant leadership roles within organisations and to make strategic
                                    decisions that drive success at individual, team, and organisational levels. It
                                    integrates theoretical concepts with practical leadership applications, enabling
                                    students to develop a strong foundation in leadership principles and effective
                                    decision-making.</p>
                                <p>The overall programme curriculum focuses on leadership development and covers a broad
                                    range of areas, including strategic leadership, organisational behaviour,
                                    decision-making, communication, and team management. Students progressively build their
                                    knowledge and capabilities by exploring different dimensions of leadership, enhancing
                                    their analytical and critical thinking skills, and refining their communication
                                    abilities. Practical components such as case studies, real-world scenarios, and
                                    collaborative activities provide students with hands-on experience in applying
                                    leadership concepts within organisational contexts. These opportunities help students
                                    develop the ability to inspire, manage, and guide diverse teams effectively while
                                    addressing complex business challenges.
                                </p>
                                <p>The programme is designed to combine theoretical knowledge with practical leadership
                                    skills, preparing students to lead organisations effectively in a rapidly evolving
                                    business landscape.</p>

                                {{-- <h3>About the Post Graduate Diploma of Business Administration in Leadership Excellence</h3>
                            <p>The Post Graduate Diploma of Business Administration in Leadership Excellence is designed to provide leaders of today and tomorrow with the skills, knowledge, and mindset required to navigate the challenges of an ever increasing change-driven business landscape. This program prepares individuals to excel in significant roles within organisations and to make strategic decisions that drive success and the individual, team and enterprise level. It provides the students with a deep focus on leadership development, exploring various dimensions of leadership, and is designed to enable students to expand their business knowledge, develop their analytical and critical thinking skills and refine their communication abilities. It delivers a solid foundation in the principles of effective leadership, as well as the practical tools and techniques necessary to inspire and guide diverse teams towards success.</p> --}}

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
                                        <p>12 months full-time / 24 months part-time</p>
                                        <h4>Mode</h4>
                                        <p>Face-to-face</p>
                                        <h4>Address where the program will be delivered</h4>
                                        <p>50 avenue des Champs-Élysées, 75008 Paris, France..</p>
                                        <h4>Language of instruction</h4>
                                        <p>English language</p>
                                        <h4>Assessment</h4>
                                        <p>When it comes to assessment methods, we have included quite a variety that will allow learners with different learning styles and abilities to complete the programme successfully. Students will also have to prepare individual and team reports and presentations, apart from written and multiple-choice examinations. Most modules have a heavy assignment component which vary from term papers to implementing algorithms stemming from the unit.</p>
                                        <p>For pass marks, grading and resist systems please refer to the Grading System at the end of the document. In specific reference to the situation where a student fails a module, they will be given one chance to resit, and if they fail the resit too, they will need to redo the module.</p>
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
                                                                <td>Post Graduate Diploma of Business Administration in
                                                                    Leadership Excellence</td>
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
                                                                    <!-- Swieqi Campus: 88, 90 Triq It-Tiben, Swieqi SWQ 3034, Malta. -->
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
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Leadership Frameworks and Principles</td>
                                                            <td>6</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Organisational &amp; Change Management in VUCA Environments
                                                            </td>
                                                            <td>6</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Team Management and Motivation</td>
                                                            <td>6</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Executive Presence and Impression Management</td>
                                                            <td>6</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Leader as Coach</td>
                                                            <td>6</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Research in Projects and Organisations</td>
                                                            <td>20</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">
                                                                <strong>

                                                                    Students must then choose 10 ECTS from the following
                                                                    elective modules:</strong>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Achieving Alignment: Crafting Vision and Strategy</td>
                                                            <td>5</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Decision Making Frameworks and Data Analysis</td>
                                                            <td>5</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Ethics &amp; Environmental Social Governance (ESG)
                                                                Frameworks</td>
                                                            <td>5</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Total ECTS</strong></td>
                                                            <td><strong>60</strong></td>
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
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_02.svg') }}" alt=""></span>
                                Programme Units
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <p>In order to receive this program the student must successfully complete the modules:</p>
                                        <ul class="xb-list list-unstyled mb-25">
                                            <li>A. Leadership Frameworks and Principles – MQF/EQF Level 7, 6 ECTS</li>
                                            <li>B. Organisational and Change Management in VUCA Environments – MQF/EQF Level 7, 6 ECTS</li>
                                            <li>C. Team Management and Motivation – MQF/EQF Level 7, 6 ECTS</li>
                                            <li>D. Executive Presence and Impression Management – MQF/EQF Level 7, 6 ECTS</li>
                                            <li>E. Leader as Coach – MQF/EQF Level 7, 6 ECTS</li>
                                            <li>F. Research in Projects and Organisations – MQF/EQF Level 7, 20 ECTS</li>
                                        </ul>
                                        <p>Students then need to choose a few of the following modules, adding up to 10 ECTS:</p>
                                        <ul class="xb-list list-unstyled mb-25">
                                            <li>A. Achieving Alignment: Crafting Vision and Strategy – MQF/EQF Level 7, 5 ECTS</li>
                                            <li>B. Decision Making Frameworks and Data Analysis – MQF/EQF Level 7, 5 ECTS</li>
                                            <li>C. Ethics and Environmental Social Governance (ESG) Frameworks – MQF/EQF Level 5, 5 ECTS</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                         --}}
                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_03.svg') }}" alt=""></span>
                                Entry Requirements
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <p>Applicants to the Post Graduate Diploma of Business Administration in Leadership Excellence program should have:</p>
                                        <ul class="xb-list list-unstyled mb-25">
                                            <li>- Bachelor's degree or post-graduate degree in business, administration, management, or a related field</li>
                                            <li>- Minimum 180 ECTS previously acquired at a Higher Education institution</li>
                                            <li>- 2 years of work experience</li>
                                            <li>- a GPA score of 2.5 (C+) or higher (or equivalent) will be required</li>
                                            <li>- Proof of C1 level of English or equivalent</li>
                                            <li>- Individuals may apply and ask for consideration to be given to considerable high level leadership experience in lieu of some of typical academic requirements.</li>
                                        </ul>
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
                                    <span class="qus"><img src="/assets/img/icon/faq_03.svg" alt=""></span>
                                    TARGET GROUP AND ENTRY REQUIREMENTS
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <ul class="xb-list list-unstyled mb-25">

                                                <h3>Target Group :</h3>
                                                <p>
                                                    The Post Graduate Diploma of Business Administration in Leadership
                                                    Excellence is a graduate-level programme designed for both national and
                                                    international students who aim to develop advanced leadership
                                                    capabilities and strategic management skills. The programme is
                                                    particularly suitable for graduates in business, administration,
                                                    management, or related disciplines who aspire to take on leadership
                                                    roles within organisations. It also attracts professionals seeking to
                                                    enhance their leadership effectiveness, improve decision-making
                                                    abilities, and progress into senior management or executive positions.
                                                </p>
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
                                                    At least 2 years of work experience.
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Minimum GPA of 2.5 (C+) or equivalent.
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    C1-level English proficiency (or equivalent).
                                                </li>

                                                <li>
                                                    <span><img src="/assets/img/icon/check-2.svg" alt=""></span>
                                                    Applicants with significant leadership experience may be considered in
                                                    lieu of some academic requirements, subject to assessment.
                                                </li>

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
                                                The Post Graduate Diploma of Business Administration in Leadership
                                                Excellence will prepare students for the following occupations:
                                            </p>

                                            <ul class="xb-list list-unstyled mb-25">

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Leadership Development Manager / Trainer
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
                                                            alt=""></span>Director of Business Development
                                                </li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Public Relations Manager</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Entrepreneur</li>

                                                {{-- <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Product Marketing Manager</li>

                    <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Entrepreneur</li> --}}

                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>
                            {{-- <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"><img src="{{ asset('/assets/img/icon/faq_05.svg') }}" alt=""></span>
                                Studying Benefits
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                                    <div class="course-single-content mt-25">
                                        <ul class="xb-list list-unstyled mb-25">
                                            <li>- Gain a globally recognized degree taught in English</li>
                                            <li>- Emerging business tech career opportunities</li>
                                            <li>- No language barrier</li>
                                            <li>- Schengen country</li>
                                            <li>- Easy visa process</li>
                                        </ul>
                                        <p><strong>Accreditation Category:</strong></p>
                                        <p>Higher Education Programme MQF Level 7 equivalent to EQF Level 7 MQF (Malta Quality Framework) EQF (European Quality Framework)</p>
                                    </div>
                                </div>
                            </div>
                        </li>
                         --}}
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="/assets/img/icon/faq_03.svg" alt=""></span>
                                    PROGRAMME LEARNING OUTCOMES
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <h3>5.1 Knowledge and Understanding</h3>
                                            <p>The learner will be able to:</p>

                                            <ul class="xb-list list-unstyled mb-25">
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Understand how to recognise and adapt to
                                                    complex and rapidly changing workplace environments.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Understand management and leadership
                                                    theories and their application in guiding organisational direction and
                                                    decision-making.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Understand the importance of aligning
                                                    leadership actions with organisational values, culture, and strategic
                                                    goals.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Understand strategic objectives and their
                                                    role in enhancing organisational effectiveness and operational
                                                    performance.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Understand leadership principles required
                                                    to manage change, complexity, and innovation within organisations.</li>
                                            </ul>

                                            <h3 class="mt-30">5.2 Skills</h3>
                                            <p>The learner will be able to:</p>

                                            <ul class="xb-list list-unstyled mb-25">
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Apply management and leadership theories
                                                    to support organisational direction and strategic initiatives.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Demonstrate strong leadership and
                                                    critical thinking skills in solving organisational challenges.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Develop and implement interpersonal
                                                    skills and leadership strategies to effectively lead teams and
                                                    organisations.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Evaluate and align leadership decisions
                                                    with organisational goals to enhance culture and performance.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Translate strategic commercial decisions
                                                    into sustainable and impactful organisational practices.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Manage complexity and change effectively
                                                    while developing innovative approaches to address organisational
                                                    challenges.
                                                </li>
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
                                            <div class="wrapper-table table-responsive1 pb-15 font">
                                                <table id="tableformate" class="table table-bordered programme-overview-table">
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
                            </li><!-- [END: ACCORDION ITEM TEMPLATE] -->

                        </ul>
                    </div>
                </div>
            </section>


            <!-- Form Section (STRICT: DO NOT CHANGE) -->

        </main>
    </div>
@endsection
