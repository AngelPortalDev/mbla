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
                        <h1 class="breadcrumb__title_h1">Post Graduate Diploma in Computer Science</h1>
                        <!-- {{-- <p class="breadcrumb__desc">Explore Our Comprehensive Programs</p> --}} -->
                    </div>
                </div>
            </section>

            <!-- Course Details -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <!-- Placeholder Image -->
                        <img src="{{ asset('/assets/img/course/PG5-B.webp') }}"
                            alt="Postgraduate Diploma in Computer Science (Artificial Intelligence and Data Science)">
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
                                                alt="">Language:</span><span>English
                                        </span></li>
                                    <li><span><img src="{{ asset('/assets/img/icon/ci_07.svg') }}" alt="">MQF Level
                                            / EQF Level :</span><span>Level 7</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">EU Students Fees
                                            :</span><span>€4,000</span></li>
                                    <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Non-EU Students Fees
                                            :</span><span>€12,000</span></li>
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
                                    <h3 class="xb-item--desig">Computer Science</h3>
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
                                <!-- <h1 class="course-single-content_h1">Post Graduate Diploma in Computer Science</h1> -->
                                 <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>
                                <p>The Post Graduate Diploma in Computer Science is a graduate-level programme designed to
                                    provide students with advanced knowledge and practical skills in core areas of computer
                                    science. The programme offers a flexible, research-led learning environment where
                                    students can explore specialised modules such as Artificial Intelligence, Distributed
                                    Systems, Security, FinTech, and Software Engineering. It aims to equip students with the
                                    ability to understand, design, and develop complex computing systems while applying
                                    modern software development methodologies.</p>
                                <p>The overall programme curriculum covers fundamental concepts including algorithms, data
                                    structures, complexity theory, and programming languages, alongside applied and emerging
                                    areas of computing. Students develop the ability to design, implement, and evaluate
                                    large-scale systems, while also gaining experience in conducting research and
                                    contributing to the field through scholarly work. Practical learning is emphasised
                                    through project-based work and collaborative activities, enabling students to apply
                                    their knowledge to real-world problems and work effectively within interdisciplinary
                                    teams.
                                </p>
                                <p>The programme is designed to integrate theoretical foundations with practical
                                    application, preparing students for advanced roles in the evolving field of computer
                                    science.</p>
                                {{-- <h3>About the Post Graduate Diploma in Computer Science</h3>
                            <p>Graduates of the Post Graduate Diploma in Computer Science program will develop a deep understanding of the fundamental concepts and principles that underpin computer science, including algorithms, data structures, complexity theory, and programming languages. Students will be able to design, implement and evaluate large and complex computer systems, using a range of programming languages, and software development methodologies. Students will also develop expertise for conducting original research in computer science, and to contribute to the advancement of the field through publications, presentations, and other forms of scholarly communication. Finally, students will be able to apply their knowledge of computer science to solve real-world problems, and to work effectively in interdisciplinary teams.</p> --}}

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
                                                                <td>Post Graduate Diploma in Computer Science</td>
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
                                                                    <!-- Swieqi Campus: 88, 90 Triq It-Tiben, Swieqi SWQ 3034,Malta -->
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
                                                            <td>Object Oriented Modelling</td>
                                                            <td>8</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Research Methods in Computer Science</td>
                                                            <td>6</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Data Structures and Algorithms</td>
                                                            <td>12</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">
                                                                <strong>

                                                                    Elective Modules (Choose modules totaling 34
                                                                    ECTS):</strong>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Introduction to Artificial Intelligence</td>
                                                            <td>12</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Applied Artificial Intelligence</td>
                                                            <td>12</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Machine Learning</td>
                                                            <td>10</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Natural Language Processing</td>
                                                            <td>10</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Software Engineering</td>
                                                            <td>10</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Database Systems Implementation</td>
                                                            <td>10</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Data Intensive Systems</td>
                                                            <td>8</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Data Visualisation</td>
                                                            <td>8</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Formal Verification</td>
                                                            <td>8</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Introduction to Computer Security</td>
                                                            <td>12</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Cryptography</td>
                                                            <td>12</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Fintech and Blockchain</td>
                                                            <td>12</td>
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
                                        <p>23, Vincenzo Dimech Street, Paris, Malta</p>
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
                        </li>
                         --}}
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
                                        <ol class="xb-list list-unstyled mb-55">
                                            <li>1. Object Oriented Modelling MQF/EQF Level 7, 8 ECTS</li>
                                            <li>2. Research Methods in Computer Science MQF/EQF Level 7, 6 ECTS</li>
                                            <li>3. Data structures and algorithms MQF/EQF Level 7, 12 ECTS</li>
                                        </ol>
                                        <h4>Semesters 2 and 3 (Students need to then choose between the following modules, adding up to 34 ECTS):</h4>
                                        <ol class="xb-list list-unstyled mb-55">
                                            <li>1. Introduction to Artificial Intelligence MQF/EQF Level 7, 12 ECTS</li>
                                            <li>2. Applied Artificial Intelligence MQF/EQF Level 7, 12 ECTS</li>
                                            <li>3. Machine Learning MQF/EQF Level 7, 10 ECTS</li>
                                            <li>4. Natural Language Processing MQF/EQF Level 7, 10 ECTS</li>
                                            <li>5. Software Engineering MQF/EQF Level 7, 10 ECTS</li>
                                            <li>6. Database Systems Implementation MQF/EQF Level 7, 10 ECTS</li>
                                            <li>7. Data Intensive Systems MQF/EQF Level 7, 12 ECTS</li>
                                            <li>8. Data Visualisation MQF/EQF Level 7, 12 ECTS</li>
                                            <li>9. Formal languages and automata MQF/EQF Level 7, 12 ECTS</li>
                                            <li>10. Introduction to Computer Security MQF/EQF Level 7, 12 ECTS</li>
                                            <li>11. Cryptography MQF/EQF Level 7, 12 ECTS</li>
                                            <li>12. Fintech and Blockchain MQF/EQF Level 7, 12 ECTS</li>
                                        </ol>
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
                                                    The Post Graduate Diploma in Computer Science is a graduate-level
                                                    programme designed for both national and international students who wish
                                                    to develop advanced knowledge and technical expertise in computer
                                                    science. The programme is particularly suitable for graduates from
                                                    Computer Science, Information Technology, and STEM-related disciplines
                                                    who aim to deepen their understanding of advanced computing concepts and
                                                    applications. It also attracts professionals seeking to enhance their
                                                    technical skills, transition into specialised computing roles, or
                                                    advance their careers in areas such as software development, data
                                                    science, and emerging technologies.

                                                </p>
                                            </ul>
                                            <ul class="xb-list list-unstyled mb-25">
                                                <h3>Entry Requirements :</h3>



                                                <ul class="xb-list list-unstyled mb-25">
                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        Bachelor's degree in Computer Science, Information Technology, or a
                                                        STEM-related field.
                                                    </li>

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        Applicants without the required academic background may be
                                                        considered with 2–5 years of relevant professional experience.
                                                    </li>

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        IELTS 7.0+ (or equivalent), unless the previous degree was completed
                                                        in an English-speaking country.
                                                    </li>

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        Applicants may also be considered through the Recognition of Prior
                                                        Learning (RPL) process.
                                                    </li>

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        Submission of academic qualifications and is required.
                                                    </li>
                                                </ul>

                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>
                            {{-- <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="{{ asset('/assets/img/icon/faq_03.svg') }}"
                                            alt=""></span>
                                    Entry Requirements
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <p>Students who have no training in the field must have completed a bachelor's
                                                in Computer Science, Information technology or in a STEM subject. This
                                                applies to students applying for the MSc program, the Post-graduate
                                                certificate, the Post-graduate diploma and the awards.</p>
                                            <p>Students without the required background may be allowed to join the course
                                                depending on the students' circumstances and background (2 to 5 years of
                                                industry experience may also be considered). Please find our RPL policy as
                                                authorised by the MFHEA at the end of the document.</p>
                                            <p>A good grasp of scientific English is also required in order to follow the
                                                course. Students will be asked to provide an IELTS certificate higher than
                                                grade 7 (or equivalent) or proof of an equivalent level of English before
                                                commencing the course if the student has not followed their BSc in a
                                                primarily English-speaking country.</p>
                                            <p>Candidates will be asked to present their previously obtained qualifications
                                                along with their respective transcripts.</p>
                                        </div>
                                    </div>
                                </div>
                            </li> --}}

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
                                                The Post Graduate Diploma in Computer Science will prepare students for the
                                                following occupations:
                                            </p>

                                            <ul class="xb-list list-unstyled mb-25">

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Policy Maker</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Software Engineer</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Risk Analyst</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Threat Management Specialist</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Secure Systems Designer/Programmer</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Information Systems Administrator</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Specialist System Administrator</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Forensic Analyst</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Lead Forensic Analyst</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Cyber Penetration and Verification
                                                    Analyst</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Cyber Security Analyst</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Cyber Security Manager</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Cyber Solutions Architect</li>

                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Cyber Security Consultant</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Information Security Specialist</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Cyber Security Risk Consultant</li>
                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </li>

                            {{-- <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="qus"><img src="{{ asset('/assets/img/icon/faq_05.svg') }}"
                                            alt=""></span>
                                    Learning Hours
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">
                                            <ul class="xb-list list-unstyled mb-55">
                                                <li>Object Oriented Modelling – 200 (Contact Hours : 40 | Self-Study : 58 |
                                                    Supervised, Placement and Tutorials : 2 | Assessment : 100).</li>
                                                <li>Research Methods in Computer Science – 150 (Contact Hours : 30 |
                                                    Self-Study : 68 | Supervised, Placement and Tutorials : 2 | Assessment :
                                                    50).</li>
                                                <li>Introduction to Artificial Intelligence – 300 (Contact Hours : 60 |
                                                    Self-Study : 158 | Supervised, Placement and Tutorials : 0 | Assessment
                                                    : 80).</li>
                                                <li>Final Project – 500 (Contact Hours : 100 | Self-Study : 250 |
                                                    Supervised, Placement and Tutorials : 10 | Assessment : 140).</li>
                                                <li>Practicuum – 500 (Contact Hours : 5 | Self-Study : 235 | Practicuum :
                                                    240 | Assessment : 20).</li>
                                                <li>Cryptography – 300 (Contact Hours : 60 | Self-Study : 188 | Supervised,
                                                    Placement and Tutorials: 2 | Assessment : 50).</li>
                                            </ul>
                                            <p>– Students need to then choose a few of the following modules, adding up to
                                                32 ECTS:</p>
                                            <ol class="xb-list list-unstyled mb-55">
                                                <li>1. Introduction to Artificial Intelligence MQF/EQF Level 7, 12 ECTS</li>
                                                <li>2. Applied Artificial Intelligence MQF/EQF Level 7, 12 ECTS</li>
                                                <li>3. Machine Learning MQF/EQF Level 7, 10 ECTS</li>
                                                <li>4. Natural Language Processing MQF/EQF Level 7, 10 ECTS</li>
                                                <li>5. Software Engineering MQF/EQF Level 7, 10 ECTS</li>
                                                <li>6. Database Systems Implementation MQF/EQF Level 7, 10 ECTS</li>
                                                <li>7. Data Intensive Systems MQF/EQF Level 7, 8 ECTS</li>
                                                <li>8. Data Visualisation MQF/EQF Level 7, 8 ECTS</li>
                                                <li>9. Formal Verification MQF/EQF Level 7, 8 ECTS</li>
                                                <li>10. Fintech and Blockchain MQF/EQF Level 7, 12 ECTS</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </li> --}}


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
                                                            alt=""></span>Develop an advanced understanding of
                                                    security and cryptography theories and techniques, including network
                                                    security, web security, cryptographic algorithms, intrusion detection
                                                    and prevention, and secure coding practices.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Understand the principles and
                                                    methodologies required to design and implement secure systems using
                                                    appropriate programming languages, tools, and software development
                                                    approaches.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Demonstrate knowledge of relevant
                                                    security standards, regulations, and compliance frameworks, particularly
                                                    in relation to data protection and privacy.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Understand methods for evaluating system
                                                    security, including threat modelling, penetration testing, and incident
                                                    response strategies.</li>
                                                {{-- <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Understand international marketing concepts, including product development, pricing, distribution, and promotion strategies in global markets.</li>
                    <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Understand the impact of human capital factors such as cultural attitudes, entrepreneurial ecosystems, networks, talent, and education systems on business growth and development.</li> --}}
                                            </ul>

                                            <h3 class="mt-30">5.2 Skills</h3>
                                            <p>The learner will be able to:</p>

                                            <ul class="xb-list list-unstyled mb-25">
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Design and implement secure systems using
                                                    appropriate technologies, tools, and development methodologies.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Evaluate the security of systems and
                                                    identify vulnerabilities using techniques such as penetration testing
                                                    and threat analysis.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Apply security principles and
                                                    cryptographic techniques to protect data, systems, and networks in
                                                    real-world environments.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Make informed decisions based on security
                                                    standards, regulatory requirements, and best practices in cybersecurity.
                                                </li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Respond effectively to security incidents
                                                    and implement strategies to improve system resilience and protection.
                                                </li>
                                                {{-- <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Predict, recognise, adapt to, and manage human capital challenges that may impact entrepreneurial growth and organisational performance.</li> --}}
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

                                <div class="acc_body font">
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
                            <!-- [END: ACCORDION ITEM TEMPLATE] -->

                        </ul>
                    </div>
                </div>
            </section>


            <!-- Form Section (STRICT: DO NOT CHANGE) -->

        </main>
    </div>
@endsection
