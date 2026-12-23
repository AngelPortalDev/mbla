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
                    <h1 class="breadcrumb__title_h1">Award in Ethics and Environmental Social Governance (ESG) Frameworks</h1>

                    <!-- {{-- <p class="breadcrumb__desc">Explore Our Comprehensive Programs</p> --}} -->
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- course single start -->
        <section class="course-single pt-120 pb-30">
            <div class="container">
                <div class="course-single-image">
                    <img src="/assets/img/course/A10-B.webp" alt="Award in Ethics and Environmental, Social Governance (ESG) Frameworks">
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
                             	  <li><span><img src="/assets/img/icon/ci_02.svg" alt="">Intakes:</span><span>Jan /Apr /Jul /Oct</span></li> <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Duration:</span><span>3/6 months</span></li>
                                 <li><span><img src="/assets/img/icon/ci_04.svg" alt="">ECTS:</span><span>7 credits</span></li>
                                <li><span><img src="/assets/img/icon/ci_05.svg" alt="">Mode:</span><span>Face-to-face</span></li>
                                <li><span><img src="/assets/img/icon/ci_06.svg" alt="">Language:</span><span>English</span></li>
                                <li><span><img src="/assets/img/icon/ci_07.svg" alt="">MQF Level / EQF Level :</span><span>Level 7</span></li>
                                   <li><span><img src="/assets/img/icon/ci_01.svg" alt="">EU Students Fees :</span><span>€1,200</span></li>
                                <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Non-EU Students Fees :</span><span>€1,500</span></li>
                            </ul>
                            <div class="sidebar-btn mt-35">
                              <a class="thm-btn" href="{{ url('enrol-form') }}" target="_blank" style="color:#ffffff">Enrol Now
                                </a>
                            </div>
                            <div class="course-sidebar__social-wrap ul_li mt-25">
                                <h4>Share on : </h4>
                                <ul class="course-sidebar__social ul_li">
                                  <li><a href="https://www.facebook.com/ascenciamalta" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                         <li><a href="https://www.instagram.com/ascenciamalta" target="_blank"><i class="fab fa-instagram"></i></a></li>
                         <li><a href="https://www.linkedin.com/school/ascencia-malta" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                         <li><a href="https://www.youtube.com/@ascenciamalta" target="_blank"><i class="fab fa-youtube"></i></a></li>
                         <li> <a href="https://www.tiktok.com/@ascenciamalta" target="_blank">
                         <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                         <path d="M19.589 6.686a4.793 4.793 0 0 1-3.77-4.21h-3.357v13.458a2.886 2.886 0 1 1-2.886-2.886c.268 0 .526.038.772.104V9.75a6.243 6.243 0 0 0-.772-.048A6.243 6.243 0 1 0 15.82 16.0V8.937a8.143 8.143 0 0 0 4.769 1.548V6.686z"/></svg></a>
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
                            <!-- <h1 class="course-single-content_h1">Award in Ethics and Environmental Social Governance (ESG) Frameworks</h1> -->
                             <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>
                            <p>This module seeks to give students the basis for a moral compass in business with a focus
                                on the important emerging Environmental Social Governance (ESG) criteria and
                                frameworks, including the relevant EU Directives to navigate an increasingly complex
                                landscape of responsible business practices and sustainability. - Introduction to Ethics and
                                ESG: covers the significance of ethical business practices and corporate social responsibility
                                (CSR), investigating the concept of ESG and its function in assessing an organization's
                                sustainability and societal influence, and analyzing the ethical quandaries confronted by
                                businesses while emphasizing the necessity for ethical decision-making frameworks. - ESG
                                Frameworks and Standards: provides an overview of prominent ESG frameworks and
                                standards, including the Global Reporting Initiative (GRI), Sustainability Accounting
                                Standards Board (SASB), and Task Force on Climate-related Financial Disclosures (TCFD),
                                delving into their essential components and reporting obligations, while also assessing the
                                advantages and hurdles organizations may encounter when implementing ESG frameworks.
                                - EU Directives and Regulations: delves into pertinent EU Directives and regulations that
                                centre on ESG and sustainability,</p>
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
                        <li class="accordion block">
    <div class="acc-btn">
        <span class="qus">
            <img src="{{ asset('/assets/img/icon/faq_01.svg') }}" alt="">
        </span>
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
                    <table class="table table-bordered mb-24 programme-overview-table">
                        <tbody>

                            <tr>
                                <th>Module Code</th>
                                <td>MSC-BE-D4</td>
                            </tr>

                            <tr>
                                <th>Module Title</th>
                                <td>Ethics and Environmental Social Governance (ESG) Frameworks</td>
                            </tr>

                            <tr>
                                <th>MQF/EQF Level</th>
                                <td>7</td>
                            </tr>



                            <tr>
                                <th>ECTS</th>
                                <td>7</td>
                            </tr>
                            <tr>
                                <th>Licence Number</th>
                                <td>2021-018</td>
                            </tr>

                            <tr>
                                <th>Total Learning Hours</th>
                                <td>175</td>
                            </tr>

                            <tr>
                                <th>Contact Hours</th>
                                <td>35</td>
                            </tr>

                            <tr>
                                <th>Supervised Placement/Practice Hours</th>
                                <td>7</td>
                            </tr>

                            <tr>
                                <th>Self-Study Hours</th>
                                <td>109</td>
                            </tr>

                            <tr>
                                <th>Assessment Hours</th>
                                <td>24</td>
                            </tr>

                            <tr>
                                <th>Mode of Delivery</th>
                                <td>Fully Face-to-Face Learning</td>
                            </tr>

                            <tr>
                                <th>Language</th>
                                <td>English</td>
                            </tr>
                            <tr>
                                <th scope="row">Delivery Address</th>
                                        <td>
                                            <strong>Paris Campus :</strong>50 avenue des Champs-Élysées, 75008 Paris, France.
                                            <!-- <strong>Swieqi Campus :</strong> 88, 90 Triq It-Tiben, Swieqi SWQ 3034, Malta. -->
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
    <div class="acc-btn">
        <span class="qus">
            <img src="{{ asset('/assets/img/icon/faq_01.svg') }}" alt="">
        </span>
        TEACHING, LEARNING, AND ASSESSMENT
        <span class="arrow"><span></span></span>
    </div>

    <div class="acc_body">
        <div class="col-lg-12 mt-30">
            <div class="course-single-content mt-25">

                <style>
                    .assessment-table th,
                    .assessment-table td {
                        background-color: rgb(241, 241, 233) !important;
                    }
                </style>
                      <h5>Teaching and Learning Methods</h5>
                    <p>Interactive lecture and tutorial format; guest speakers, group discussions</p>
                    <h5>Assessment</h5>
                    <p>Case study 2000 words (100%)</p>


            </div>
        </div>
    </div>
</li>

        <!-- course single end -->
         <section class="contact_section section_space" data-bg-color="#F1F1E9" style="background-color: rgb(241, 241, 233);">
          <div class="container">
            <div class="row justify-content-lg-between mt-none-30">
              <div class="col-lg-8 mt-30 mx-auto">
                <div class="contact_form mb-0">
                  <h3 class="title">Request for information</h3>
                  <p class="content">

                  </p>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <!-- <label class="input_title" for="input_name">First Name
                        </label> -->
                        <input id="input_name" class="form-control" type="text" name="name" placeholder="First Name" required="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <!-- <label class="input_title" for="input_name">Last Name
                        </label> -->
                        <input id="input_last_name" class="form-control" type="text" name="last_name" placeholder="Last Name" required="">
                      </div>
                    </div>
                       <div class="col-md-6">
                      <div class="form-group">
                        <!-- <label class="input_title" for="input_name">First Name
                        </label> -->
                        <input id="input_name" class="form-control" type="text" name="name" placeholder="Age" required="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <!-- <label class="input_title" for="input_name">Last Name
                        </label> -->
                     <select name="Gender" id="seelct" class="form-control">
                          <option value="0">Gender</option>
                            <option value="1">Male</option>
                            <option value="2">Female </option>

                        </select></div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <!-- <label class="input_title" for="input_email">Email
                        </label> -->
                        <input id="input_email" class="form-control" type="email" name="email" placeholder="Email" required="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <!-- <label class="input_title" for="input_phone">Phone</label> -->
                        <input id="input_phone" class="form-control" type="number" name="phone" placeholder="Phone">
                      </div>
                    </div>
                    <div class="col-12">
                      <div class="form-group font" style="display: flex; align-items: baseline; gap: 12px;">

                       <input type="checkbox" id="terms_condition" name="terms_condition" value="Yes">
                       <label for="terms_condition"> I agree that Ascencia Malta collects and uses the personal data i have just entered in this form in order to send me educational proposals adapted to my project, which i have agreed to receive, in accordance with our data protection policy.</label>
                    </div>
                      <button type="submit" class="thm-btn" style="color:#ffffff">Submit

                    </button>
                    </div>
                  </div>
                </div>
              </div>

            </div>


          </div>
        </section>

    </main>
    <!-- main area end  -->


</div>



@endsection
