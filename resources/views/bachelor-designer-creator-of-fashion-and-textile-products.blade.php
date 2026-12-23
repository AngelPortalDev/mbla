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
            <div class="loader-icon"><img src="{{ asset('assets/img/logo/preloader.png') }}" alt="preloader"></div>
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
        <section class="breadcrumb bg_img ul_li" data-background="assets/img/bg/breadcrumb_bg.webp">
            <div class="container">
                <div class="breadcrumb__content text-center">
                    <p class="breadcrumb__title_p">Course details</p>
                    {{-- <p class="breadcrumb__desc">Explore Our Comprehensive Programs</p> --}}
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- course single start -->
        <section class="course-single pt-120 pb-30">
            <div class="container">
                <div class="course-single-image">
                    <img src="assets/img/course/course_single.jpg" alt="">
                </div>
                <div class="row flex-row-reverse mt-none-30">
                    <div class="col-lg-4 mt-30">
                        <div class="course-sidebar">
                            <div class="course-sidebar__video pos-rel">
                                <img src="assets/img/course/course_single2.jpg" alt="">
                                <a class="btn-video btn-video-center popup-video" href="https://www.youtube.com/watch?v=cRXm1p-CNyk"><i class="fas fa-play"></i></a>
                            </div>
                            <h3 class="course-sidebar__title">Course Includes:</h3>
                            <ul class="course-sidebar__list list-border-none list-unstyled">
                                <!-- <li><div><span><img src="assets/img/icon/ci_01.svg" alt=""></span>Price:<span class="price">$120</span></div></li> -->
                                <li><div><span><img src="assets/img/icon/ci_02.svg" alt=""></span>Intakes:<span class="ml-10">Jan, Apr, Jul, Oct</span></div></li>
                                <li><span><img src="assets/img/icon/ci_03.svg" alt="">Duration:</span><span>3 years, Part-Time.</span></li>
                                <li><span><img src="assets/img/icon/ci_04.svg" alt="">ECTS:</span><span>180 credits</span></li>
                                <li><span><img src="assets/img/icon/ci_05.svg" alt="">Mode:</span><span>Face-to-face</span></li>
                                <li><span><img src="assets/img/icon/ci_06.svg" alt="">Language:</span><span>English</span></li>
                                <li><span><img src="assets/img/icon/ci_07.svg" alt="">MQF Level / EQF Level :</span><span>Level 6</span></li>
                            </ul>
                            <div class="sidebar-btn mt-35">
                                <a class="thm-btn" href="#!" style="color:#ffffff">Request for information
                                    <!-- <span><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M22 4.85005V16.7401C22 17.7101 21.21 18.6001 20.24 18.7201L19.93 18.7601C18.29 18.9801 15.98 19.6601 14.12 20.4401C13.47 20.7101 12.75 20.2201 12.75 19.5101V5.60005C12.75 5.23005 12.96 4.89005 13.29 4.71005C15.12 3.72005 17.89 2.84005 19.77 2.68005H19.83C21.03 2.68005 22 3.65005 22 4.85005Z" fill="#170006"></path>
                                        <path d="M10.7102 4.71005C8.88023 3.72005 6.11023 2.84005 4.23023 2.68005H4.16023C2.96023 2.68005 1.99023 3.65005 1.99023 4.85005V16.7401C1.99023 17.7101 2.78023 18.6001 3.75023 18.7201L4.06023 18.7601C5.70023 18.9801 8.01023 19.6601 9.87023 20.4401C10.5202 20.7101 11.2402 20.2201 11.2402 19.5101V5.60005C11.2402 5.22005 11.0402 4.89005 10.7102 4.71005ZM5.00023 7.74005H7.25023C7.66023 7.74005 8.00023 8.08005 8.00023 8.49005C8.00023 8.91005 7.66023 9.24005 7.25023 9.24005H5.00023C4.59023 9.24005 4.25023 8.91005 4.25023 8.49005C4.25023 8.08005 4.59023 7.74005 5.00023 7.74005ZM8.00023 12.2401H5.00023C4.59023 12.2401 4.25023 11.9101 4.25023 11.4901C4.25023 11.0801 4.59023 10.7401 5.00023 10.7401H8.00023C8.41023 10.7401 8.75023 11.0801 8.75023 11.4901C8.75023 11.9101 8.41023 12.2401 8.00023 12.2401Z" fill="#170006"></path>
                                      </svg></span> -->
                                </a>
                            </div>
                            <div class="course-sidebar__social-wrap ul_li mt-25">
                                <h4>Share on : </h4>
                                <ul class="course-sidebar__social ul_li">
                                    <li><a href="#!"><i class="fab fa-linkedin-in"></i></a></li>
                                    <li><a href="#!"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#!"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.4893 6.77491L15.3176 0H13.9365L8.87577 5.88256L4.8338 0H0.171875L6.28412 8.89547L0.171875 16H1.55307L6.8973 9.78782L11.1659 16H15.8278L9.48896 6.77491H9.4893ZM7.59756 8.97384L6.97826 8.08805L2.05073 1.03974H4.17217L8.14874 6.72795L8.76804 7.61374L13.9371 15.0075H11.8157L7.59756 8.97418V8.97384Z" fill="#5C5C54" />
                                      </svg></a></li>
                                    <li><a href="#!"><i class="fab fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 mt-30">
                        <div class="course-single-content mt-25">
                            <div class="course-meta mt-none-30 ul_li mb-35">
                                <div class="course-meta-item mt-30">
                                    <div class="course-meta-author ul_li">
                                        <div class="xb-item--avatar">
                                            <img src="assets/img/course/avatar.png" alt="">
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
                            <h1 class="course-single-content_h1">Bachelor Designer, Creator of Fashion and Textile Products</h1>
                            <p>The Bachelor’s degree in Fashion and Textile Product Designer is ideal for developing your creativity. You will learn drawing, modeling, pattern making and clothing manufacturing, and you will also learn to work in a team, manage your time and communicate effectively.Request for information</p>
                            <h3>About the Bachelor Designer, Creator of Fashion and Textile Products</h3>
                            <p>The Bachelor’s degree in Fashion and Textile Product Designer is ideal for developing your creativity. You will learn drawing, modeling, pattern making and clothing manufacturing, and you will also learn to work in a team, manage your time and communicate effectively.</p>
                            <!-- <h3 class="mt-60">What You'll Learn From This Course</h3>
                            <p>This course equips you with essential skills in strategic decision-making, leadership, and innovation. You’ll learn to navigate global markets, manage organizational change, and solve complex business challenges. Additionally, you'll enhance your communication.</p>
                            <h3>What You'll Learn From This Course</h3>
                            <p>This course equips you with essential skills in strategic decision-making, leadership, and innovation. You’ll learn to navigate global markets, manage organizational change, and solve complex business challenges. Additionally, you'll enhance your communication.</p>
                            <ul class="xb-list list-unstyled mb-55">
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Make impactful decisions that drive success.</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Lead diverse teams and enhance performance.</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Cultivate and implement innovative ideas.</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Navigate global markets and cultural dynamics.</li>
                            </ul> -->


                            <!-- <h3>Your Instructors</h3>
                            <div class="admin-info ul_li mb-65">
                                <div class="xb-item--avatar">
                                    <img src="assets/img/course/avatar2.jpg" alt="">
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
                                    <img src="assets/img/course/avatar3.jpg" alt="">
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
                                    <a href="#!"><img src="assets/img/program/pro-img02.png" alt=""></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group"># Management</span>
                                        <div class="xb-item--rating"><span>4.5</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2"><a href="#!">MBA in Mechanical Engineering..</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">250 Seat</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">14 Semester</li>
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
                                    <a href="#!"><img src="assets/img/program/pro-img03.png" alt=""></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group"># Construction</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2"><a href="#!">MBA in Management and Strategic..</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">280 Seat</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">14 Semester</li>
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
                                    <a href="#!"><img src="assets/img/program/pro-img04.png" alt=""></a>
                                </div>
                                <div class="xb-item--holder">
                                    <div class="xb-item--deprt ul_li_between">
                                        <span class="xb-item--group"># Engineering</span>
                                        <div class="xb-item--rating"><span>5.0</span> <img src="assets/img/icon/rating.png" alt=""></div>
                                    </div>
                                    <h2 class="xb-item--title border-effect-2"><a href="#!">MBA in Real Estate and Urban..</a></h2>
                                    <ul class="xb-item--meta ul_li">
                                        <li><img src="assets/img/icon/meta-icon01.png" alt="">220 Seat</li>
                                        <li><img src="assets/img/icon/clock.png" alt="">14 Semester</li>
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
                                <span class="qus"></span>
                                GENERAL INFORMATION
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body current" style="display: none;">
                    <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">

                         <h3>Duration</h3>
                            <p>3 years, Part-Time.</p>
                          <h3>Mode</h3>
                            <p>Face-to-face</p>
                           <h3>Next start date</h3>
                            <p>July</p>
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
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"></span>
                              ABOUT US
                                <span class="arrow"><span></span></span>
                            </div>

                            <div class="acc_body">
                <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                         <ul class="xb-list list-unstyled mb-55">
                                <p>Founded in 1949, the Ecole Conte has a proven track record. Halfway between creation and professionalization, the school’s courses are designed to train the designers and creators of tomorrow.</p>
                                <p> The school provides its students with a solid cultural background and ensures that they are ready to enter the professional world as soon as they leave the school.</p>
                                <p> In the fields of textile and fashion creation, design, luxury goods or gastronomy and oenology, Ecole Conte has positioned itself as the benchmark establishment for tomorrow’s professionals. All courses prepare students for state-recognized certification at levels 6 and 7.</p>
                                <p>Excellence and professional immersion are key learning concepts at Ecole Conte, a founding member of College de Paris. Open to the world through internationally oriented courses, our aim is to export our students’ expertise ever further into a promising and meaningful future. Since 1949, thousands of students have been trained by Ecole Conte’s professional teachers, opening the door to remarkable, exciting, and fulfilling careers.</p>
                            </ul>
                        </div>
                    </div>

                            </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"></span>
                               KEY POINTS
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                              <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                         <ul class="xb-list list-unstyled mb-55">
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Silhouette Drawings</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Fashion and Textile Project</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Graphic Expression</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Sewing Cutting Technique</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Accessory</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Textile Graphic Design</li>
                                 <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Mesh</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Textile Technology</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Infographic</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Materials Laboratory</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Weaving</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Green Luxury</li>
                                 <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Culture Design Fashion Product</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Creative Strategy</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Material Design</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Screen Printing</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Graphic Expression</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Infographic</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Textile Collection</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Semantic Culture</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Professional English</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Research into Fashion and Textile Trends</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Market Data Study</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Creative Proposal </li>
                            </ul>
                        </div>
                    </div>
                </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"></span>
                              CERTIFICATION
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                                <h3>Designer and Creator of Fashion and Textile Products</h3>
                                <p>Level 6 certification registered in the National Directory of Professional Certifications (RNCP), by decision of France Compétences dated July 19, 2023, issued by the Ecole Conte – College de Paris. File number: 37828.</p>


                        </div>
                    </div>
                            </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"></span>
                               ENTRY REQUIREMENTS
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                   <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                                   <h3>Entry Requirements</h3>
                         <ul class="xb-list list-unstyled mb-55">
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>The applicant must hold a Baccalaureate or RNCP Level IV diploma.</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Applicants who do not hold the diploma mentioned above or qualification but have more than two years of experience in a managerial, commercial or marketing role may be admitted (at the discretion of the Training Committee).</li>
                            </ul>

                        </div>
                    </div>
                            </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"></span>
                               TARDET GROUP
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                 <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                                <h4>Tardet Group</h4>

                         <ul class="xb-list list-unstyled mb-55">
                              <p>Students interested in marketing, human resources, management or commerce wish to advance to eventual managerial positions.</p>
                              <p>Moreover, the course targets several legal aspects therefore, students should have an interest in obtaining the legal basics which govern commerce.</p>
                            </ul>

                        </div>
                    </div>
                            </div>
                        </li>

                        <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"></span>
                              RELATIONSHIP TO OCCUPATION
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                               <h4>Relationship to occupation</h4><br>
                         <ul class="xb-list list-unstyled mb-55">
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Purchase manager</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Logistics manager</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Supply chain</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Customer marketing manager</li>
                                 <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Sales manager</li>
                                 <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Service and customer relationship manager</li>
                                 <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>International business manager</li>
                                 <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Human Resource manager</li>
                            </ul>

                        </div>
                    </div>
                            </div>
                        </li>

                    <li class="accordion block">
                            <div class="acc-btn">
                                <span class="qus"></span>
                             LEARNING HOURS
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                            <h3>Total Learning Hours 4500</h3>

                         <ul class="xb-list list-unstyled mb-55">
                            <h6>Hours per module:</h6><br>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>General Business Knowledge – 250 (Contact Hours : 100 | Self-Study : 100 | Supervised, Placement and Tutorials : 44 | Assessment : 6).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Fundamentals principle of management in a global environment – 150 (Contact Hours : 60 | Self-Study : 60 | Supervised, Placement and Tutorials : 22 | Assessment : 8).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Fundamentals principal of economics concepts– 75 (Contact Hours : 35 | Self-Study : 35 | Supervised, Placement and Tutorials : 1 | Assessment : 4).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Fundamentals principal of communication & marketing digital – 250 (Contact Hours : 90 | Self-Study : 90 | Supervised, Placement and Tutorials : 62 | Assessment : 8).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Fundamentals principal of Human Resource Management – 125 (Contact Hours : 55 | Self-Study : 55 | Supervised, Placement and Tutorials : 11 | Assessment : 4).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Professional Development – 650 (Contact Hours : 142.5 | Self-Study : 450 | Supervised, Placement and Tutorials : 56.5 | Assessment : 1).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Business Skills – 250 (Contact Hours : 100 | Self-Study : 100 | Supervised, Placement and Tutorials : 44 | Assessment : 6).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Business Accounting – 150 (Contact Hours : 60 | Self-Study : 60 | Supervised, Placement and Tutorials : 26 | Assessment : 4).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Culture & international business– 100 (Contact Hours : 40 | Self-Study : 40 | Supervised, Placement and Tutorials : 16 | Assessment : 4).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Marketing & Communication with Digital Technology – 200 (Contact Hours : 80 | Self-Study : 80 | Supervised, Placement and Tutorials : 32 | Assessment : 8).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Entrepreneurship – 100 (Contact Hours : 40 | Self-Study : 40 | Supervised, Placement and Tutorials : 16 | Assessment : 4).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Professional Development – 700 (Contact Hours : 177.5 | Self-Study : 450 | Supervised, Placement and Tutorials : 71.5 | Assessment : 1).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Strategic Management – 75 (Contact Hours : 45 | Self-Study : 20 | Supervised, Placement and Tutorials : 4 | Assessment : 6).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Marketing and Communication in a Global Environment – 150 (Contact Hours : 60 | Self-Study : 60 | Supervised, Placement and Tutorials : 22 | Assessment : 8).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Business Development – 400 (Contact Hours : 130 | Self-Study : 130 | Supervised, Placement and Tutorials : 130 | Assessment : 10).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Human Resources in a global environment – 100 (Contact Hours : 45 | Self-Study : 45 | Supervised, Placement and Tutorials : 4 | Assessment : 6).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Business Accounting – 150 (Contact Hours : 45 | Self-Study : 45 | Supervised, Placement and Tutorials : 54 | Assessment : 6).</li>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Professional Development – 625 (Contact Hours : 162.5 | Self-Study : 450 | Supervised, Placement and Tutorials : 9.5 | Assessment : 3).</li>
                            </ul>
                        </div>
                    </div>
                 </div>
            </li>
             <li class="accordion block">
                <div class="acc-btn">
                 <span class="qus"></span>
                    MODULE OUTCOMES
                     <span class="arrow"><span></span></span>
                    </div>
                    <div class="acc_body">
                         <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">

<p><strong>Year 1 – General Business Knowledge</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Identify the different legal regimes for the exercise of professional activity</li>
<li>Creating a legal structure</li>
<li>Developing a legal structure</li>
<li>Carry out a competitive analysis</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>History, Society, Economics and Politics</li>
<li>Philosophy, Science and Technology</li>
<li>Literature and Arts</li>
<li>Access to an occupation</li>
<li>Employment law</li>
<li>Criteria for selecting an occupation</li>
<li>Adapting employment</li>
<li>Protection of employment</li>
<li>Identify the issues at stake in collective bargaining – Identify the links between the various legal sources</li>
<li>Negotiated labour law</li>
<li>Contracts formation between professionals</li>
<li>Contractual relations with public entities</li>
<li>The process and path of the customer relationship</li>
<li>The commercial proposal and its follow-up</li>
<li>Commercial contracts</li>
<li>Management and follow-up of payments and reminders</li>
<li>Updating and improving the customer information system</li>
<li>Processing and follow-up of complaints</li>
<li>Research and choice of suppliers</li>
<li>Study of purchase requests</li>
<li>Search for suppliers for referencing</li>
<li>Comparison and selection of supplier offers</li>
<li>Placing orders</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Understand the multiple dimensions of problems, their historical roots and their contemporary issues</li>
<li>Understand what our era owes to ancient times</li>
<li>Understand and master the legal environment of business</li>
<li>Know the formalities and conditions of access to a profession and to a recruitment procedure</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Analyse the influence of price level or its variation on the decisions of economic agents</li>
<li>Justify the choice of a structure adapted to a given situation</li>
<li>Analysing the difficulties of a company and characterising the procedure to be implemented or to be recommended</li>
<li>Analysing the appropriateness of choosing a status in a given situation</li>
<li>Analysing all or part of a professional engagement</li>
<li>Assessing the effectiveness of information and protection of employees in a given situation</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Improve his editorial skills</li>
<li>Ensuring relations with customers and suppliers</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Manage purchasing and procurement</li>
<li>Drawing up a business proposal</li>
<li>Drafting the company’s legal documents</li>
<li>Managing orders and complaints</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Using digital tools to manage the customer relationship remotely</li>
<li>Mastering the information system linked to customer relations</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 1 – Fundamentals principal of management in a global environment</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Define performance criteria</li>
<li>Building performance indicators</li>
<li>Characterize leadership styles</li>
<li>Astering the different organizational forms</li>
<li>Mastering the interest of objectives, risk management and problem anticipation</li>
<li>Mastering the fundamentals of management and individual and collective culture</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Managerial and entrepreneurial logic</li>
<li>Purpose and CSR</li>
<li>The performance of the company</li>
<li>Management and decision making in the company</li>
<li>Stakeholders, counter-power, and governance model</li>
<li>The strategic approach</li>
<li>External strategic diagnosis</li>
<li>Internal strategic diagnosis</li>
<li>Global strategies</li>
<li>The strategy of the domains</li>
<li>Growth and internationalization of the company</li>
<li>Organization: concept and model</li>
<li>Elements of the department</li>
<li>The different strategies</li>
<li>Coordination of means and resources</li>
<li>The implementation of a strategic plan</li>
<li>Objectives: qualitative, quantitative, temporal</li>
<li>The management of risks, hazards and unforeseen events</li>
<li>Anticipating problems, alternative solutions</li>
<li>The origins of the word culture, definition and variants, functional and structuralist notions</li>
<li>National culture versus corporate culture</li>
<li>Individual culture versus corporate culture</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Propose development modalities</li>
<li>Demonstrate consistency between the purpose and the objectives of the business</li>
<li>Identify the place and role of the individual in the organization</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Distinguish the notions of entrepreneurship and leadership</li>
<li>Analyse the decision-making process</li>
<li>Assess the influence of stakeholders on the decision-making process</li>
<li>Identify and justify development modalities</li>
<li>Explain the possible strategic choices</li>
<li>Analysing the issues</li>
<li>Understand the organization of a sales team and its function</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Identifying and publicizing CSR systems</li>
<li>Animate the sales team</li>
<li>Communicating with a cross-cultural team, anticipating predictable behaviours</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Make a thoughtful decision</li>
<li>Set up performance measurement tools</li>
<li>Lead the sales team</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>N/A</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 1 – Fundamentals principal of economics concepts</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Deepen its economic and sociological culture</li>
<li>Identify the expected effects of globalization</li>
<li>Identify the various methods of financing economic activities</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>The role of price and currency</li>
<li>The State and the functioning of the markets</li>
<li>The international dimension of the exchange</li>
<li>The foundations of international exchange</li>
<li>The notion of economy</li>
<li>The notion of work</li>
<li>The exchange between individuals</li>
<li>The property</li>
<li>The business</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Characterize and analyse the role of financial institutions</li>
<li>Understand the different notions of economy, work, the individual, property and enterprise</li>
<li>Know the interactions between the concepts of economy, work, the individual, property, and enterprise</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Analyse the different functions of the financial market</li>
<li>Compare the various methods of financing economic activities</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>N/A</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Highlight the complementarities and interdependence between institutions and the financial market</li>
<li>Measure the interactions between the concepts of economy, work, the individual, property, and enterprise</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>N/A</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 1 – Fundamentals principal of communication &amp; marketing digital</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Controlling your digital identity</li>
<li>Mastering the fundamentals of internal communication: challenges and objectives</li>
<li>Mastering the different components of communication</li>
<li>Analyse the global environment of the company</li>
<li>Controlling the impact of the company’s external communications</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Personal identity vs. digital identity</li>
<li>Declarative identity</li>
<li>The acting identity</li>
<li>Calculated identity</li>
<li>E-reputation: the challenges of controlling digital identity</li>
<li>Online privacy: rights and risks</li>
<li>The geographical location of the company: the country, the region</li>
<li>The market and the competition</li>
<li>The product or service (concept, idea, packaging)</li>
<li>The distribution networks</li>
<li>The target</li>
<li>The analysis of the company and strategic diagnosis: SWOT method, recommendations for evolution</li>
<li>The fundamentals of internal communication: definitions, issues, objectives…</li>
<li>The place of internal communication in the company’s global strategy</li>
<li>The means and actors of internal communication</li>
<li>Formal and informal communication in the company</li>
<li>The business environment (PESTEL method)</li>
<li>Analysis of competitive forces (PORTER matrix)</li>
<li>Product / service analysis (study of the marketing mix 4/7 P)</li>
<li>Managerial analysis (Mc Kinsley’s 7S matrix)</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Understand the personal and professional stakes of e-reputation</li>
<li>Understand the global functioning of communication in companies</li>
<li>Understand effective and efficient communication techniques for sales promotion</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Analyse the company’s formal and non-formal communication</li>
<li>Analyse verbal and non-verbal communication</li>
<li>Analyse the company’s environment</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Master the rules of use and form to communicate in writing within the company</li>
<li>Building an effective sales pitch</li>
<li>Control your brand’s digital identity</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Develop an internal communication strategy</li>
<li>Mastering the census and data processing</li>
<li>Identify the profile and needs of the consumer</li>
<li>Ensure competitive intelligence</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Define the digital identity of your brand</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 1 –Fundamentals principal of Human Resource Management</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Mastering the birth of Human Resources</li>
<li>Know the origin of the “personal” function in the company</li>
<li>Know the different HR functions of the company</li>
<li>Mastering the imperative recruitment function in any core business</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Management’s ideas</li>
<li>Roles, responsibilities, and qualities of the manager</li>
<li>Knowledge of the team: the diversity of men / women and youth / seniors, the disabled and contractual diversity</li>
<li>The motivations of each type of human resources</li>
<li>Know how to convince and communicate</li>
<li>Communication adapted according to the interlocutor</li>
<li>The federation of the teams</li>
<li>The evolution of the notion of work and origin of HRM</li>
<li>The different HR functions in today’s company</li>
<li>The recruitment process (from need to integration)</li>
<li>Internal and external sources</li>
<li>Recruitment regulations (law on discrimination / publication of advertisement)</li>
<li>The different types of maintenance and their animations</li>
<li>Administrative procedures related to hiring</li>
<li>Reception, integration, and follow-up</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Understand the role of management in business and of the manager in the organization</li>
<li>Understand the evolution of the notion of work overtime</li>
<li>Understand the roles and interactions of the different HR functions in the company</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Analyse the HR strategy</li>
<li>Analyse candidate profiles</li>
<li>Evaluate candidates to make its decision</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Master the drafting of administrative documents related to hiring and follow-up</li>
<li>Leading your team</li>
<li>Know how to convince and communicate</li>
<li>Communication adapted according to the interlocutor</li>
<li>The federation of the teams</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Controlling regulations related to recruitment</li>
<li>Mastering the different stages of recruitment</li>
<li>(co)Conducting a job interview</li>
<li>Know the team’s facilitation tools and know how to put them into practice</li>
<li>Identify the needs and motivations of a team</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Mastering digital recruitment tools</li>
</ol>
<p><strong>Year 1 – Professional Development</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Linking cross-functional skills related to the marketing mix and market positioning</li>
<li>Ensure a product feasibility study on a potential market</li>
<li>Master the customer satisfaction and quality process</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Reflection and choice of an innovative product</li>
<li>Determination of product components (concept, range, brand, design, packaging, life cycle)</li>
<li>Reflection on the components of price: strategy (skimming, penetration or alignment) and determination (production price, magic price, acceptability price)</li>
<li>Elaboration of distribution components: typology (intensive, selective, exclusive, franchised), channels (channels and merchandising) and sales method</li>
<li>Proposal of communication components: non-media (sponsoring, public relations, sales promotions, direct marketing) and media (internet, television, radio, press, cinema, …)</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Transactional analysis and NLP for knowledge of the other</li>
<li>Understand business strategy issues</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Work optimally by getting to know each other better</li>
<li>Confronting real business issues</li>
<li>Analyse the needs of the current market according to the expected HR competencies</li>
<li>Assess strategic and commercial risks</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Analyse your interlocutor(s) in order to improve communication and collaboration</li>
<li>Assertiveness and empathy in a successful approach</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Manage your time</li>
<li>Manage your priorities</li>
<li>Having a good organization</li>
<li>Practice group work techniques</li>
<li>Writing objectives</li>
<li>Propose solutions in line with the company’s culture</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Evolve in a digitalized professional world in search of innovation</li>
<li>Collaborative work and efficiency of digital tools</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 2 – Business Skills</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Know how to manage stocks</li>
<li>Master the notions of investment, profitability, forecasting and risk management</li>
<li>Master the process of a negotiation</li>
<li>Master standard word processing functionalities</li>
<li>Master the standard features of the spreadsheet</li>
<li>Master standard DTP functionalities</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Dashboards</li>
<li>Margin calculations</li>
<li>Profitability analysis</li>
<li>Acquisition of fixed assets</li>
<li>Capital asset monitoring</li>
<li>Investments and their profitability</li>
<li>Forecasting methods</li>
<li>Risk management</li>
<li>Reading and interpreting the summary documents</li>
<li>Introduction: the different phases of a negotiation and their characteristics</li>
<li>Preparation and knowledge of the other party</li>
<li>Active listening during exchanges</li>
<li>Controlling one’s emotions: emotional intelligence</li>
<li>Expression and affirmation according to one’s objectives</li>
<li>The desire to collaborate</li>
<li>The development of the ability to influence</li>
<li>Self-confidence</li>
<li>Word processing, spreadsheet and DTP software</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Identify the needs in tangible and intangible assets</li>
<li>Identify the characteristics of the buyer</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Analyse operations and balance sheet</li>
<li>Distinguishing between a fixed asset and a load</li>
<li>Evaluate the return on investment</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Master document modeling</li>
<li>Creation of newsletter, advertising leaflet</li>
<li>Creation and use of the “direct mail” function</li>
<li>Format professional animated media</li>
<li>Develop active listening during exchanges</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Building a dashboard</li>
<li>Build an amortization plan</li>
<li>Acquire advanced word processing technical capabilities</li>
<li>Acquire advanced spreadsheet technical capabilities</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Mastering the main office automation software</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 2 – Business Accounting</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Know how to analyse and develop a budget</li>
<li>Master the management tools</li>
<li>Master the commercial indicators</li>
<li>Master the different tools</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Analysis of activity and results</li>
<li>Margins on variable costs, direct costs and contribution margins</li>
<li>Break-even calculation</li>
<li>The budget calendar</li>
<li>Budgeting of a service and construction of action plans</li>
<li>Intermediate management balances</li>
<li>Ratios: margins and results, overheads</li>
<li>Calculations and analysis of the differences on mage</li>
<li>Cash flow from operations</li>
<li>Diagnosis</li>
<li>Approaches to Management Control</li>
<li>Sales and marketing objectives</li>
<li>Reporting</li>
<li>Sales and marketing performance</li>
<li>The action plans</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Accompanying the company in its action plans</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Analyse a budget</li>
<li>Analyse its activity and results</li>
<li>Analysing numbers to increase sales efficiency</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<p>In this module, the learner does not acquire specific communication skills.</p>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Building a budget</li>
<li>Optimize the management of its service</li>
<li>Calculate the break-even point</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<p>In this module, the learner does not acquire specific digital skills.</p>
<p>&nbsp;</p>
<p><strong>Year 2 – Cultural &amp; International Business</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Develop your intercultural skills</li>
<li>Master the work habits in other countries</li>
<li>Master the cultural codes of your company</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Management: reminder of the definition and characteristics</li>
<li>The study of the intercultural phenomenon</li>
<li>Observable cultural variations: Ethnic, religious, economic, technological, political, aesthetic, and national education systems</li>
<li>The fundamental values of the corporate culture: rituals, “heroes”, symbols, etc.</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Understand the impact of cultural differences on individuals within the company</li>
<li>Deciphering the cultural codes of his company</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Analysing cultural differences to adapt our behaviour</li>
<li>Preventing misunderstandings and confusion</li>
<li>Advise managers on observation and alert points on a multicultural team</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Adapt your communication to the known cultural specificities</li>
<li>To make the employer brand shine</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>To have a reading grid to understand other cultures</li>
<li>Boosting the efficiency of a multicultural team</li>
<li>Instil the corporate culture in its team and encourage their commitment</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<p>In this module, the learner does not acquire specific digital skills.</p>
<p>&nbsp;</p>
<p><strong>Year 2 –Marketing &amp; Communication with Digital Technology</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Define a digital communication strategy</li>
<li>Define a digital marketing strategy</li>
<li>Know how to extend its visibility via the various social networks</li>
<li>Master the definition and use of the most important KPIs according to the type of campaign</li>
<li>Master the fundamentals of coding</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Analysis of competition, trends and consumer typology</li>
<li>The definition of the webmarketing, its integration and its adequacy to the global/classical marketing strategy</li>
<li>The implementation of online or offline communication actions around the website</li>
<li>The referencing strategy of the site and the positioning of the latter in search engines via keywords related to the strategy implemented</li>
<li>Definition of the digital communication strategy</li>
<li>Manage the digital editorial strategy</li>
<li>Budget, planning and performance monitoring of the digital communication actions carried out</li>
<li>Meet with partners for the creation of one-off events</li>
<li>Definition of the SMO</li>
<li>Discovering the characteristics of each social media</li>
<li>Using Ads tools to develop a brand</li>
<li>Introduction to programming by creating web content via HTML and CSS programming</li>
<li>Use of different tags to set up different titles and paragraphs in the realization of a web page</li>
<li>Insertion of content for the realization of websites via CSS programming</li>
<li>Creation of different sites or personal projects using the classic HTML and CSS programming tools with a first step on the reading of JAVASCRIPT</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Know all the key factors of a good social media campaign</li>
<li>Know the tools of digital marketing</li>
<li>Understand the stakes of your company’s presence on the web</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Adapt an appropriate response to the needs of the consumer</li>
<li>Analyse competition, trends, and consumer typology</li>
<li>To develop a language and a technical vocabulary sufficient to be a force of proposal towards the different actors of the web world</li>
<li>Measuring the performance of its digital communications actions</li>
<li>Propose solutions in the field of digital communication</li>
<li>Ensure a clear and homogeneous editorial line between the different communication networks</li>
<li>Broadcasting an advertising campaign on social networks to develop its brand</li>
<li>Manage external relations with digital partners</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Ensure a clear and homogeneous editorial line between the different communication networks</li>
<li>Broadcasting an advertising campaign on social networks to develop its brand</li>
<li>Manage external relations with digital partners</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Building the marketing and sales strategy of the company on the Internet</li>
<li>Manage a budget and a schedule</li>
<li>Set up affiliation and partnership programs</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Identify and qualifying consumer demands on the internet</li>
<li>Build a referencing strategy for your website</li>
<li>Know and master the basics of web development by learning the basic languages: HTML 5 and CSS</li>
<li>Optimise the use of new technologies and new media</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 2 – Entrepreneurship</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Know the origins of entrepreneurship</li>
<li>Mastering the tools of fundraising</li>
<li>To master the managerial, commercial and management specificities of Start-ups</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Definition of entrepreneurship</li>
<li>Entrepreneurship from the industrial era to the present day</li>
<li>The emergence of start-ups at the global, European, and national levels</li>
<li>The managerial and commercial specificities and the management of start-ups</li>
<li>The different forms of financing</li>
<li>The start-up cultures</li>
<li>The analysis of today’s rising start-ups</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Apprehend the world of the start-up and its origins</li>
<li>Identify the roles and responsibilities of the team manager</li>
<li>Identifying markets with potential for innovation</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Analyse markets and identify opportunities</li>
<li>Anticipate and deal with delicate situations between teams</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Adopt the right communication strategy with financial decision-makers</li>
<li>Leading a team daily</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Developing a business idea</li>
<li>Manage conflicts</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Build your brand identity on the internet</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 2 – Professional Development</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Reinforce the technical skills acquired in Marketing – Communication</li>
<li>Correlate strategic choices with expected results</li>
<li>Mastering the origins and vocabulary around personal branding</li>
<li>Mastering the effects of e-reputation</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Deciphering a company’s market</li>
<li>Perform a product/service analysis</li>
<li>Choose the right communication plan according to the market/sector and customer target</li>
<li>Analyze a current market</li>
<li>Analyze the characteristics of a product</li>
<li>Wages and social policy</li>
<li>Product and partnership decisions</li>
<li>Monitoring dashboards</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Apprehend different managerial actions and marketing decisions around the same objective</li>
<li>Understand a specific work context</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Developing an analysis and being able to justify it</li>
<li>Self-analyze and critically reflect on the results obtained</li>
<li>Establish a personal diagnosis using the 4Ps method (personal, professional, private, public)</li>
<li>Determine a business problem and propose an action plan</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Master the graphic charter according to the product/service, the market/sector or the target audience/customer</li>
<li>Create virtual, real or simulated tools</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Reinforce their ability to work in groups</li>
<li>Building a specification</li>
<li>Putting a price tag on your action plan</li>
<li>Manage your time and priorities</li>
<li>Developing assertiveness</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Collaborative work and the efficiency of digital tools</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 3 – Strategic Management</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Master the notions of profit center and global strategy</li>
<li>Mastering cultural differences in the company</li>
<li>Master the different steps and constraints of preparation and facilitation of a meeting</li>
<li>Mastering the tools for facilitating a meeting</li>
<li>Master the legal framework on discrimination</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>The company’s overall strategy</li>
<li>Introduction to geopolitics</li>
<li>Reminder of the observable variations of diversity: ethnic, religious, economic, technological, political, aesthetic criteria and the national education system</li>
<li>Reminder of the respect of the legal framework on discrimination in the observation of intercultural variables</li>
<li>The analysis of divisive factors: multiculturalism, plurilingualism, etc.</li>
<li>Reminder of the basic notions of meeting facilitation</li>
<li>The different types of meetings</li>
<li>Preparation of the meeting</li>
<li>The course of the meeting</li>
<li>The specificities of remote meeting</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Accompanying the leader in organizing, retaining and solving problems</li>
<li>Accompanying change within the company</li>
<li>Identify the factors of division within a team</li>
<li>To identify the sources of motivation of the individuals in the service</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>To take into account the individuality of the men for the animation of a team</li>
<li>Analyze the factors of division within a team and propose solutions</li>
<li>Propose a management of interculturality in the service of development and sustainability</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Mastering the codes of interpersonal communication</li>
<li>Adapt your communication to your interlocutor</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Facilitating a meeting</li>
<li>Translating strategic orientations into operational objectives</li>
<li>Coordinate resources</li>
<li>Define the objectives</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Mastering remote meeting tools</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 3 – Marketing and Communication in a Global Environment</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Mastering multi-channel media and integrating the web and social media in a process of</li>
<li>Master external audit and market segmentation in order to be able to propose strategic choices</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>From marketing strategy to operational marketing action plan</li>
<li>The definition of an operational marketing strategy</li>
<li>The multi-channel operational marketing plan</li>
<li>The web and social media in the operational marketing plan</li>
<li>The marketing-sales synergy</li>
<li>Product orientation to the customer experience</li>
<li>The external audit</li>
<li>Market segmentation</li>
<li>From audit to strategic choices</li>
<li>The adequacy of the communication strategy in coherence with the general strategy of the company</li>
<li>The definition of objectives</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Know the roles and missions of strategic marketing, the limits of product orientation and the value of the strategic customer approach</li>
<li>Understanding the positioning process</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Plan budgets and understand the expected results</li>
<li>Reinforce reflection while taking action into account</li>
<li>Monitor and measure results</li>
<li>Analyze past and present communication</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Implement communication consistent with the overall strategy</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Building a communication plan</li>
<li>Building a marketing strategy</li>
<li>Building an attractive print and web message</li>
<li>Develop market positioning as a source of value</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>To have the necessary knowledge to understand digital and its impact on organizations</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 3 – Business Development</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Master the legal rules governing commercial activity on the Internet</li>
<li>Master the knowledge of the sales function, the sales strategy and the implementation of sales objectives</li>
<li>Master the project management approach applied to a commercial action plan</li>
<li>Mastering the difference between traditional and large account negotiation</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>The domain name and associated trademarks: rights, monitoring, etc.</li>
<li>Intellectual property and creation: rights, risks, the scope of the sale</li>
<li>Editorial content: liability regimes, legal notices, third party rights</li>
<li>The conditions of sale on the Internet, elements of law related to: ordering process, pricing policies, promotional offers, right of withdrawal, abusive clauses</li>
<li>File management: CNIL rules and formalities, the obligations of the person in charge, confidentiality, etc.</li>
<li>Payment: contracts with service providers, sensitive data, etc.</li>
<li>Contracts for the provision of services: clauses, risks, etc.</li>
<li>A reminder of the fundamentals of the sales function, sales strategy and sales objectives</li>
<li>The performance indicators to be set up to monitor commercial activity</li>
<li>Ask yourself before you act</li>
<li>The business action plan as an internal company document</li>
<li>The planning of commercial actions</li>
<li>Concrete examples of business action plans</li>
<li>The setting of objectives</li>
<li>Budget forecasting</li>
<li>Analysis of the results</li>
<li>The specificities of a major account</li>
<li>The interlocutors</li>
<li>Preparing for negotiations</li>
<li>Buyers’ pitfalls to foil</li>
<li>Face-to-face negotiation</li>
<li>The development plan for key accounts</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>To know the legal authorities that govern commercial activity on the Internet and the sources of relevant information</li>
<li>Understand the overall approach of a sales action plan</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>To advise and accompany the manager in the formalities and the prevention of risks</li>
<li>Analyze performance results</li>
<li>Propose a plan of action in front of the right negotiation partners</li>
<li>Follow the action of its negotiation</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Prepare a negotiation in an autonomous way</li>
<li>Develop the relational capital of the key account</li>
<li>Consolidate the business relationship</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Carry out a business intelligence</li>
<li>Define and manage business objectives</li>
<li>Plan the actions</li>
<li>Manage a project and a budget</li>
<li>Implement a strategic sales plan</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Master the technical tools of e-commerce</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 3 – Human Resources in a Global Environment</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Master the fundamentals of human resources management</li>
<li>Master the fundamentals of labour regulations</li>
<li>Define a skills development policy in response to current and future challenges</li>
<li>Master the tools for conflict resolution</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>The fundamentals of recruitment</li>
<li>Recruitment 2.0</li>
<li>The fundamentals of labor law in an international environment</li>
<li>Collaboration between the local manager and the HR department</li>
<li>Training evaluation</li>
<li>The dashboards of a department HR department</li>
<li>The definition of a conflict</li>
<li>The differentiation between a problem, a tension, a crisis and a conflict</li>
<li>Effective behaviour to get out of conflicts</li>
<li>Responsibilities in the face of conflict</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Understanding the cultural environments of our scope of action</li>
<li>Understanding the notion of skill obsolescence</li>
<li>Know the HR functions related to coaching</li>
<li>Know the tools and methods of a department’s HR department</li>
<li>Understanding the notion of conflict in the professional context</li>
<li>To know the behavioral solutions to adopt when faced with conflict situations</li>
<li>Understand the specificities of labor law in an international environment</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Propose methods of resolution</li>
<li>Analyze the stakes of his company</li>
<li>Measuring the results of its actions</li>
<li>Advising the manager in his social initiatives with employees</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Adapting one’s behavior to foreseeable cultural differences</li>
<li>Communicate at a distance</li>
<li>Promote your employer brand on social networks</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Dealing with conflict</li>
<li>Resolve a conflict</li>
<li>Manage the recruitment process</li>
<li>Translating HR policy into operational objectives</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>To master the digital tools to manage your team remotely</li>
<li>Set up a strategy for hunting talent on the Internet</li>
<li>Master the digital tools of recruitment</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 3 – Business Accounting – Advanced</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Mastering the economic environment of your company</li>
<li>Mastering audit and management control tools</li>
<li>Master the basics of business management</li>
<li>To master the tools of management piloting</li>
<li>Master the techniques of cost calculation</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Audit and management control</li>
<li>Financial management</li>
<li>The tools of piloting</li>
<li>Applied computer tools</li>
<li>The company in its economic environment</li>
<li>Introduction to Macroeconomics</li>
<li>The constraints of the company</li>
<li>The main current financial documents and their role</li>
<li>The financial performance of the company</li>
<li>Budget monitoring</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Know the principle of auditing and management control</li>
<li>Understand the challenges of corporate financial management</li>
<li>Know common financial terms</li>
<li>Coordinate the establishment of the budget of his unit</li>
<li>Identify useful indicators</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Analyze the financial performance of the company</li>
<li>Increase the profitability of the activities</li>
<li>Analyze the causes of budget variances</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Writing summary documents</li>
<li>Communicate internally on results and performance</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Implement the principles of auditing and management control</li>
<li>Building a business plan</li>
<li>Costing activities</li>
<li>Build the budget of his unit</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Digital Skills and Competences</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p>The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Mastering computer tools</li>
<li>To master the software of management control</li>
</ol>
<p>&nbsp;</p>
<p><strong>Year 3 – Professional Development</strong></p>
<p>&nbsp;</p>
<p><strong>Learning Outcomes</strong></p>
<p>&nbsp;</p>
<p><strong>Competences: – at the end of the module/unit the learner will have acquired the responsibility and autonomy to:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Linking cross-functional skills related to the marketing mix</li>
<li>Identify its professional activities and missions to establish its competencies</li>
</ol>
<p>&nbsp;</p>
<p><strong>Knowledge – at the end of the module/unit the learner will have been exposed to the following:</strong></p>
<p>&nbsp;</p>
<ol>
<li>Reflection and definition of the creation project in a group setting</li>
<li>Determination of the group leader, elaboration of the task list, scheduling of actions</li>
<li>Feasibility study in relation to the market</li>
<li>Choice of company and employee status</li>
<li>Study of the communication campaign</li>
<li>Establishment of management tables</li>
</ol>
<p>&nbsp;</p>
<p><strong>Skills – at the end of the module/unit the learner will have acquired the following skills:</strong></p>
<p>&nbsp;</p>
<p><strong>Applying knowledge and understanding</strong><br>
The learner will be able to:</p>
<p>&nbsp;</p>
<ol>
<li>Apprehend all the fundamentals of marketing and financial and legal management of companies</li>
<li>Ensure a market feasibility study and a product/service study</li>
<li>Present a company’s marketing strategy in its competitive context</li>
</ol>
<p>&nbsp;</p>
<p><strong>Judgment Skills and Critical Abilities</strong><br>
This section has been made sufficiently open to accommodate both vocational and academic orientations. Applicants can refer to Judgement Skills, or Critical Abilities (critical skills, dispositions, values and actions), or both.</p>
<p>&nbsp;</p>
<p><span style="vertical-align: inherit;"><span style="vertical-align: inherit;">The learner will be able to:</span></span></p>
<p>&nbsp;</p>
<ol>
<li>Choosing the status of his company and its employees</li>
<li>Analyze a real professional context</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Communication Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p><span style="vertical-align: inherit;"><span style="vertical-align: inherit;">The learner will be able to:</span></span></p>
<p>&nbsp;</p>
<ol>
<li>Writing of professional materials</li>
<li>Present your project orally</li>
<li>Conducting interviews with professionals to discover their job, their career path, etc.</li>
</ol>
<p>&nbsp;</p>
<p><strong>Module-Specific Learner Skills</strong><br>
(Over and above those mentioned in Section B)</p>
<p>&nbsp;</p>
<p><span style="vertical-align: inherit;"><span style="vertical-align: inherit;">The learner will be able to:</span></span></p>
<p>&nbsp;</p>
<ol>
<li>Practice group work techniques</li>
<li>Building management charts</li>
</ol>
<p>&nbsp;</p>
<p><strong><span style="vertical-align: inherit;"><span style="vertical-align: inherit;">Module-Specific Digital Skills and Competences</span></span></strong><br>
<span style="vertical-align: inherit;"><span style="vertical-align: inherit;">(Over and above those mentioned in Section B)</span></span></p>
<p>&nbsp;</p>
<p><span style="vertical-align: inherit;"><span style="vertical-align: inherit;">The learner will be able to:</span></span></p>
<p>&nbsp;</p>
<ol>
<li>Collaborative work and the efficiency of digital tools</li>
</ol>
                        </div>
                    </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
                  <section class="course_details_section section_space pb-0">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="course_details_content">
                            <div class="course_details_item">
                                <h3 style="color: #a52a2a">Join Ascencia</h3>
                                <h4 class="details_item_title">Admission Process</h4>
                                <div class="details_item_desc">

                                    <p>The applicant must hold a Baccalaureate or RNCP Level IV diploma. Applicants who do not hold the diploma mentioned above or qualification but have more than two years of experience in a managerial, commercial or marketing role may be admitted (at the discretion of the Training Committee).</p>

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
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .process_step_card:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 20px rgba(139,0,0,0.15);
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
                      <div class="form-group">

                       <input type="checkbox" id="terms_condition" name="terms_condition" value="Yes" >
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
