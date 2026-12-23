@extends('layouts.app')

@section('content')
    <!-- Paste ONLY the page body content here -->

    <!-- backtotop - start -->
    <style>
        #tableformate table {
            width: 100%;
            border-collapse: collapse;
        }

        #tableformate thead tr {
            background: #f5f5f5;
        }

        #tableformate th {
            padding: 10px 14px;
            text-align: left;
            font-weight: 500;
            color: #666;
            border-bottom: 1px solid #e0e0e0;
        }

        #tableformate td {
            padding: 9px 14px;
            border-bottom: 1px solid #e0e0e0;
            color: #111;
            vertical-align: middle;
        }

        #tableformate tr:last-child td {
            border-bottom: none;
        }

        #tableformate tr:hover td {
            background: #fafafa;
        }

        #tableformate .ects {
            font-weight: 500;
            text-align: center;
        }

        #tableformateth:last-child {
            text-align: center;
        }

        .wrapper-table {
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            overflow: hidden;
        }

        .programme-overview-table th,
        .programme-overview-table td {
            background-color: rgb(241, 241, 233) !important;
            font-size: 14px;
        }
    </style>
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
                        <h1 class="breadcrumb__title_h1">Post-Graduate Diploma in Business Economics</h1>
                        {{-- <p class="breadcrumb__desc">Explore Our Comprehensive Programs</p> --}}
                    </div>
                </div>
            </section>
            <!-- breadcrumb end -->

            <!-- course single start -->
            <section class="course-single pt-120 pb-30">
                <div class="container">
                    <div class="course-single-image">
                        <img src="/assets/img/course/PG-B.webp" alt="Students learning and collaborating on digital projects in Post Graduate Diploma in Business Economics program at Ascencia Malta.">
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
                                    <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Duration:</span><span>12
                                            Months</span></li>
                                    <li><span><img src="/assets/img/icon/ci_04.svg" alt="">ECTS:</span><span>60
                                            credits</span></li>
                                    <li><span><img src="/assets/img/icon/ci_05.svg"
                                                alt="">Mode:</span><span>Face-to-face</span></li>
                                    <li><span><img src="/assets/img/icon/ci_06.svg"
                                                alt="">Language:</span><span>English</span></li>
                                    <li><span><img src="/assets/img/icon/ci_07.svg" alt="">MQF Level / EQF Level
                                            :</span><span>Level 7</span></li>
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
                                    <div class="course-meta-item mt-30">

                                        <h2 class="course-single-content_h1 text-start">Programme Overview</h2>
                                    </div>
                                    <p>The Post Graduate Diploma in Business Economics is a graduate-level programme that
                                        combines the fields of business and economics to provide students with a
                                        comprehensive understanding of how economic theory and analysis can be applied in a
                                        business context. The programme aims to equip students with the knowledge and skills
                                        necessary to make strategic decisions, analyse market dynamics, and navigate the
                                        complexities of the business world. It integrates theoretical concepts with
                                        practical applications, enabling students to develop a deep understanding of how
                                        economic factors influence business operations, strategy formulation, and
                                        decision-making processes.</p>
                                    <p>The overall programme curriculum is structured across three semesters and covers a
                                        broad range of subjects, including advanced microeconomics, advanced macroeconomics,
                                        quantitative research techniques, managerial accounting, financial analysis,
                                        strategic leadership, ethics and ESG frameworks, international business
                                        transactions, and global business strategy. </p>
                                    <p>
                                        Students progressively build their knowledge and skills, beginning with core economic
                                        theories and analytical methods, advancing towards applied business and leadership concepts,
                                        and culminating in global strategic and ethical perspectives. The programme also enables
                                        students to explore various business areas such as marketing, finance, operations, and
                                        international business, and understand how economic principles influence decision-making in
                                        these domains.
                                    </p>
                                </div>
                            </div>

                        </div>
                        <div class="course-single-content">
                            <p>Practical components such as case studies and group projects provide students
                                with hands-on experience in applying economic principles to real-world business scenarios.
                                These opportunities enhance students’ critical thinking, problem-solving, and analytical
                                skills, preparing them for the challenges of the business world. Students will also have
                                opportunities to engage with industry professionals through guest lectures, networking
                                events, and career development workshops, fostering connections and practical insights.
                            </p>
                            <p>The programme is designed to serve the practical part of the business world in a theoretical
                                and analytical way.</p>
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
                                                <table class="table table-bordered mb-22 programme-overview-table"
                                                    style="background-color: rgb(241, 241, 233);">
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row">Programme Title</th>
                                                            <td>Post Graduate Diploma in Business Economics</td>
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
                                                            <th scope="row">Duration (Full-Time / Part Time)</th>
                                                            <td>12 months / 24 months</td>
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
                                <div class="acc_body font">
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
                                                            <td>Strategic Leadership</td>
                                                            <td>5</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                        <tr>

                                                            <td>Managerial Accounting and Financial Analysis</td>
                                                            <td>7</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                        <tr>
                                                            <td>Ethics and Environmental Social Governance (ESG) Frameworks</td>
                                                            <td>7</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                        <tr>
                                                            <td>Advanced Quantitative Techniques for Business Economics Research 1</td>
                                                            <td>6</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                        <tr>
                                                            <td>Advanced Quantitative Techniques for Business Economics Research 2</td>
                                                            <td>6</td>
                                                            {{-- <td>7</td> --}}
                                                        </tr>
                                                        <tr>
                                                            <td>Advanced Microeconomics</td>
                                                            <td>7</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                                                <tr>
                                                            <td>Advanced Macroeconomics</td>
                                                            <td>7</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                                                <tr>
                                                            <td>International Business Transactions</td>
                                                            <td>5</td>
                                                            {{-- <td>7</td> --}}

                                                        </tr>
                                                                                <tr>
                                                            <td>Global Business Strategy</td>
                                                            <td>10</td>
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

                                            <ul class="xb-list list-unstyled mb-25">

                                                <h3>Target Group :</h3>
                                                <p>The Post Graduate Diploma in Business Economics is a graduate-level
                                                    programme designed for both national and international students who wish
                                                    to develop advanced knowledge and analytical skills in the fields of
                                                    business and economics. The programme is particularly suitable for
                                                    graduates from disciplines such as economics, business administration,
                                                    management, finance, or related areas who aim to deepen their
                                                    understanding of economic applications in a business context. It also
                                                    attracts individuals seeking to enhance their strategic decision-making
                                                    capabilities and analytical competencies, as well as professionals who
                                                    wish to strengthen their expertise or transition into business and
                                                    economics-oriented roles.</p>
                                            </ul>
                                            <ul class="xb-list list-unstyled mb-25">
                                                <h3>Entry Requirements :</h3>



                                                <ul class="xb-list list-unstyled mb-25">


                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        Minimum 180 ECTS from a recognized higher education institution.
                                                    </li>

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        Applicants without a relevant bachelor's qualification must have a
                                                        minimum GPA of 2.2 (or equivalent).
                                                    </li>

                                                    <li>
                                                        <span><img src="/assets/img/icon/check-2.svg"
                                                                alt=""></span>
                                                        C1-level English proficiency.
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
                                                        Submission of academic qualifications and transcripts and is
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
                                    <span class="qus"><img src="/assets/img/icon/faq_04.svg" alt=""></span>
                                    RELATIONSHIP TO OCCUPATION
                                    <span class="arrow"><span></span></span>
                                </div>
                                <div class="acc_body">
                                    <div class="col-lg-12 mt-30">
                                        <div class="course-single-content mt-25">

                                            <p>The Post Graduate Diploma in Computer Science (Information Security and
                                                Cryptography) will prepare students for the following occupations:</p>
                                            <ul class="xb-list list-unstyled mb-25">
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Financial Analyst</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Business Analyst</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Management Consultant</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Economist</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Operations Analyst</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Research Associate (Economics)</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Data Analyst</li>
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
                                            <p>The learner will be able to:</p>

                                            <p>Master ethical issues in business and economics, as well as develop an
                                                understanding of sustainable business practices. The learner will evaluate
                                                the social and environmental implications of economic decisions and explore
                                                strategies for responsible and sustainable business management.
                                            </p>

                                            <p>Identify public policies and develop the ability to understand and assess the
                                                impact of public policy on industry and society.
                                            </p>

                                            <p>Master economic theories and models to analyse real-world business problems.
                                                Evaluate economic policies, assess the economic impact of business
                                                decisions, and make data-driven recommendations to support managerial and
                                                strategic decision-making.
                                            </p>

                                            <h3>Skills</h3>
                                            <p>The learner will be able to:</p>
                                            <ul class="xb-list list-unstyled mb-25">
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Skilfully apply economic principles to
                                                    analyse and interpret economic phenomena and their impact on business
                                                    decision-making.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Demonstrate the ability to evaluate
                                                    economic policies and business strategies using analytical and
                                                    data-driven approaches.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Apply critical thinking and
                                                    problem-solving skills to assess complex business and economic
                                                    situations and propose effective solutions.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Adopt a global mindset and understand the
                                                    implications of globalisation on business and economic dynamics. Analyse
                                                    how international factors influence business environments and
                                                    decision-making processes.</li>
                                                <li><span><img src="/assets/img/icon/check-2.svg"
                                                            alt=""></span>Communicate economic concepts, analyses,
                                                    and insights effectively through written reports, presentations, and
                                                    professional discussions.</li>

                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- TEACHING, LEARNING, AND ASSESSMENT -->
                            <li class="accordion block">
                                <div class="acc-btn text-uppercase">
                                    <span class="qus"><img src="/assets/img/icon/faq_02.svg" alt=""></span>
                                    Teaching, Learning, and Assessment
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
                                            <div class="wrapper-table font">
                                                <table id="tableformate">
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
                            <!-- <li class="accordion block">
                                                    <div class="acc-btn">
                                                        <span class="qus"><img src="/assets/img/icon/faq_03.svg" alt=""></span>
                                                        EXIT AWARDS
                                                        <span class="arrow"><span></span></span>
                                                    </div>
                                                    <div class="acc_body">
                                                        <div class="col-lg-12 mt-30">
                                                            <div class="course-single-content mt-25">

                                                                <h3>Exit Awards</h3>

                                                                <p><strong>Master of Philosophy (MPhil) in Organizational Philosophy</strong></p>

                                                                <p><span><img src="/assets/img/icon/check-2.svg" alt=""></span> MQF/EQF Level: 7</p>
                                                                <p><span><img src="/assets/img/icon/check-2.svg" alt=""></span> ECTS: N/A</p>

                                                                <p>In order to obtain this qualification the student must have:</p>

                                                                <p><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Successfully finished all phases, submitted a thesis; however, the thesis was not approved.</p>

                                                                <p><strong>OR</strong></p>

                                                                <p><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Completed the taught component but discontinued before presenting a proposal.</p>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </li> -->
            </section>
            <!-- course single end -->


        </main>
        <!-- main area end  -->


    </div>
@endsection
