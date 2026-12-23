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
                    <h1 class="breadcrumb__title_h1">Exam Preparation Classes: First Certificate English (FCE) Exam Preparation</h1>
                    <!-- <p class="breadcrumb__title_p">Course Details</p> -->
                    <!-- <h2 class="breadcrumb__title">Courses details</h2> -->
                    <!-- <p class="breadcrumb__desc">Explore Our Comprehensive Programs</p> -->
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- course single start -->
        <section class="course-single pt-120 pb-30">
            <div class="container">
                <div class="course-single-image">
                    <img src="/assets/img/course/EL5-B.webp" alt="Students studying together in a classroom during an Ascencia Malta FCE (First Certificate English) preparation course, developing English language and communication skills.">
                </div>
                <div class="row flex-row-reverse mt-none-30">
                    <div class="col-lg-4 mt-30">
                        <div class="course-sidebar">
                            <!-- <div class="course-sidebar__video pos-rel">
                                <img src="/assets/img/course/course_single2.jpg" alt="">
                                <a class="btn-video btn-video-center popup-video" href="https://www.youtube.com/watch?v=cRXm1p-CNyk"><i class="fas fa-play"></i></a>
                            </div> -->
                            <h3 class="course-sidebar__title">Course Includes:</h3>
                           <ul class="course-sidebar__list list-border-none list-unstyled">
                                <!-- <li><div><span><img src="/assets/img/icon/ci_01.svg" alt=""></span>Price:<span class="price">$120</span></div></li> -->
                                <!-- <li><div><span><img src="/assets/img/icon/ci_02.svg" alt=""></span>Intakes:<span class="ml-10">Monthly</span></div></li> -->
                                <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Intakes:</span><span>Weekly</span></li>
                                <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Duration:</span><span>8 - 12 Weeks</span></li>
                                <!-- <li><span><img src="/assets/img/icon/ci_04.svg" alt="">ECTS:</span><span>NA</span></li> -->
                                <li><span><img src="/assets/img/icon/ci_05.svg" alt="">Mode:</span><span>Face to Face</span></li>
                                <li><span><img src="/assets/img/icon/ci_06.svg" alt="">Language:</span><span>English</span></li>
                                 <li><span><img src="/assets/img/icon/ci_07.svg" alt="">Level:</span><span>Upper-Intermediate (B2)</span></li>
                                          <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Fees :</span><span>€300/Week</span></li>
        <!-- <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Non-EU Students Fees :</span><span></span></li> -->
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
                            {{--<div class="course-meta mt-none-30 ul_li mb-35">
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
                            </div>--}}
                            <!-- <h1 class="course-single-content_h1">Exam Preparation Classes: First Certificate English (FCE) Exam Preparation</h1> -->
                             <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>

                            <!-- <h3><strong>Course Description</strong></h3> -->
                            <p class="mt-2">
                                The FCE preparation course (First Certificate English) is designed for upper-intermediate learners who want to prove they can use English confidently in everyday study, work, and travel situations. The course helps students strengthen core skills such as reading, writing, listening, and speaking, while expanding vocabulary and improving grammatical control at B2 level. Through regular practice with exam-style tasks and feedback, learners build the techniques and confidence needed to achieve a solid result and show they are ready for more independent use of English in real life.
							</p>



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



{{--
<h3>Cambridge First Certificate English (FCE): Exam Preparation</h3>

<h3 class= "mt-30">Why Choose FCE? <h3>

<table >
<tbody>
<tr>
<td width="708"><strong>Comparison</strong></td>
<td width="113"><strong>FCE</strong></td>
<td width="104"><strong>IELTS</strong></td>
</tr>
<tr>
<td width="708">B2 Level</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>yes</strong></td>
</tr>
<tr>
<td width="708">You don’t know exactly where you want to study or work but want acceptance by 20,000+ organisations?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
<tr>
<td width="708">You want a qualification on your CV that will make you stand out from the crowd?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
<tr>
<td width="708">You want the qualification to last a lifetime – no need for retaking the test?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
<tr>
<td width="708">You want to directly test your knowledge of the structures of the English language – especially vocabulary and grammar?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
<tr>
<td width="708">You want to take the first step to becoming – and proving you are – bilingual?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
</tbody>
</table>

<h3 class= "mt-30">Course Outline (8-Week Programme with Extension to 12-Week Programme)<h3>
    <table width="100%">
<tbody>
<tr>
<td width="10%"><strong>Week</strong></td>
<td width="45%"><strong>General Focus</strong></td>
<td width="23%"><strong>Vocabulary Themes</strong></td>
<td width="20%"><strong>Exam Section Practice</strong></td>
</tr>
<tr>
<td width="10%">Week 1</td>
<td width="45%">
<ul>
<li>&nbsp;&nbsp;&nbsp; Introduction to the Exam</li>
<li>Exam Structure, Format, and Marking Criteria</li>
<li>Familiarisation with the question types</li>
<li>Speaking strategies: introducing oneself, giving true/ present/ personal information</li>
<li>Reading strategies: skimming, scanning techniques</li>
<li>Listening strategies: for gist, to follow main points, for specific information</li>
<li>Writing strategies: recognising the level of formality required by form, some informal/ formal/ academic phrases</li>
</ul>
</td>
<td width="23%">
<ul>
<li>Personality</li>
<li>Friends, family, and relationships</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Listening Parts 3, 4</li>
<li>Reading &amp; Use of English Parts 1, 5</li>
<li>Writing Parts 1 (essay), 2 (article)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 2</td>
<td width="45%">
<ul>
<li>Speaking strategies: describing pictures 1: tenses to use, talking about setting and character</li>
<li>Reading strategies: understanding the text, grammar and vocabulary tasks</li>
<li>Listening strategies: understanding the content of what you hear in depth, especially opinions and attitudes of speakers</li>
<li>Writing strategies: planning and writing drafts, organising ideas, using related word families and appropriate language</li>
</ul>
</td>
<td width="23%">
<ul>
<li>Feelings</li>
<li>The Past, time</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Reading &amp; Use of English Parts 1, 5, 7</li>
<li>Listening Part 1</li>
<li>Writing Part 2 (article, review)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 3</td>
<td width="45%">
<ul>
<li>Speaking strategies: describing pictures 2: strategies for talking about the obvious, guessing and speculating</li>
<li>Listening strategies: note-taking, information transfer, keeping it short, spelling</li>
<li>Reading strategies: predicting answers before looking at multiple-choice options, choosing answers closest to predictions</li>
<li>Writing strategies: Introductions: features, the language involved, analysing yours,</li>
</ul>
</td>
<td width="23%">
<ul>
<li>Travel</li>
<li>Cities and towns</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Listening Part 2</li>
<li>Reading &amp; Use of English Parts 1, 4, 7</li>
<li>Writing Part 2 (article)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 4</td>
<td width="45%">
<ul>
<li>Speaking strategies: gambits for answering questions, ways of masking hesitation</li>
<li>Reading strategies: inferring topic, context, the stance of the writer, and the meaning of words from context</li>
<li>Writing strategies: Conclusions: features, the language involved, analysing yours</li>
</ul>
</td>
<td width="23%">
<ul>
<li>Houses and homes</li>
<li>Rooms</li>
<li>Clothes</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Reading &amp; Use of English Parts 1, 3, 6</li>
<li>Writing Parts 1 (essay), 2 (story)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 5</td>
<td width="45%">
<ul>
<li>Speaking strategies: answering questions about read information and using prompts to justify responses</li>
<li>Reading strategies: reading for understanding of structure and the role of linking words, reading to insert missing titles/ topic sentences/ sentences</li>
<li>Writing strategies: subject-verb agreement, topic sentences, discourse markers: linkers, using semi-colons instead of linking words</li>
</ul>
</td>
<td width="23%">
<ul>
<li>Leisure time, hobbies and games</li>
<li>Sport</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Reading &amp; Use of English Parts 2, 3, 4</li>
<li>Writing Part 2 (e-mail)</li>
</ul>
<p>&nbsp;</p></td>
</tr>
<tr>
<td width="10%">Week 6</td>
<td width="45%">
<ul>
<li>Speaking strategies: expressing personal opinions, talking about how something affects you, building on what others have said</li>
<li>Listening strategies: predicting answers, specific words, listening for specific words/ phrases/ numbers, listening to different accents and rates of speech</li>
<li>Reading strategies: familiarity with a range of complex texts (e.g., newspapers, magazines, websites, advertisements, brochures, blogs, text messages, timetables and schedules, nutritional information etc.)</li>
<li>Writing strategies: expressing opinions, developing a stance, using intensifiers when building a stance, writing a thesis statement, evaluative writing</li>
</ul>
</td>
<td width="23%">
<ul>
<li>Food</li>
<li>Art</li>
<li>Music, sounds</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Listening Parts 1, 2</li>
<li>Reading &amp; Use of English Parts 2, 6</li>
<li>Writing Part 1 (essay)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 7</td>
<td width="45%">
<ul>
<li>Speaking strategies: expressing convictions, giving a reason, checking that it’s a good reason, recognising other perspectives, reaching a balanced conclusion</li>
<li>Reading strategies: applying the best reading strategy to the type of text (e.g., scanning to find information on a leaflet, reading a text message or e-mail to compose a reply)</li>
<li>Listening strategies: the effects of linking on sounds</li>
<li>Writing strategies: supporting and exemplifying</li>
</ul>
</td>
<td width="23%">
<ul>
<li>Television, cinema and theatre</li>
<li>Books and writing</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Listening Part 3</li>
<li>Reading &amp; Use of English Parts 3, 5, 7</li>
<li>Writing Part 2 (review)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 8</td>
<td width="45%">
<ul>
<li>Practice Exam under Exam Conditions</li>
<li>Review and Mock Exam</li>
<li>Feedback and Error Analysis</li>
<li>Speaking strategies: actions in order, telling a story, adding things, finishing your story</li>
<li>Reading strategies: difficult vocabulary: skip it, guess from context and the rest of the text, use word-building powers to guess a word’s function, finding synonyms from multiple choice questions in the text to get at correct answers</li>
<li>Listening strategies: talks about specialist subjects</li>
<li>Writing strategies: relevance, not going ‘out of point’</li>
</ul>
</td>
<td width="23%">
<ul>
<li>School and education</li>
<li>University courses</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Reading &amp; Use of English Parts 2, 4, 6, 7</li>
<li>Writing Parts 1 (essay), 2 (story and report)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 9</td>
<td width="45%">
<ul>
<li>Additional practice tests and review of weak areas (Part 1)</li>
<li>Speaking strategies: expressing reservations, arguing and counter-arguing, generalising and making exceptions</li>
<li>Reading strategies: timed reading, having enough time to find answers</li>
<li>Listening strategies: make intelligent guesses if you don’t understand what you hear</li>
</ul>
<p>&nbsp;</p>
<p>&nbsp;</p></td>
<td width="23%">
<ul>
<li>Health, fitness, lifestyle</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Reading &amp; Use of English Part 4</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 10</td>
<td width="45%">
<ul>
<li>Additional practice tests and review of weak areas (Part 2)</li>
<li>Speaking strategies: changing the subject, correcting yourself, getting to what you really mean</li>
<li>Reading/ listening strategies: think about why a multiple choice answer is right or wrong, demonstrate why some choices are wrong and the correct answer is correct, justify choices, the role of distractor questions and how these can lead to wrong answers</li>
</ul>
<p>&nbsp;</p></td>
<td width="23%">
<ul>
<li>Jobs, personal qualities</li>
<li>Business and finance</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Reading &amp; Use of English Parts 2, 3</li>
<li>Writing Part 2 (letter of application)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 11</td>
<td width="45%">
<ul>
<li>Skills and Exam Strategy (Part 1)</li>
<li>Time management and identifying common mistakes (Part 1)</li>
</ul>
</td>
<td width="23%">
<ul>
<li>Science</li>
<li>The environment and sustainability</li>
<li>Technology and communication</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Listening Part 4</li>
<li>Reading &amp; Use of English Parts 1, 4</li>
<li>Writing Parts 2 (letter)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 12</td>
<td width="45%">
<ul>
<li>Skills and Exam Strategy (Part 2)</li>
<li>Time management and identifying common mistakes (Part 2)</li>
<li>Exam Wellbeing: Mindfulness for Exams</li>
</ul>
<p>&nbsp;</p></td>
<td width="23%">
<ul>
<li>Geography, climate, and weather</li>
<li>Social Issues and global challenges</li>
</ul>
</td>
<td width="20%">
<ul>
<li>Reading &amp; Use of English Parts 1, 2, 6</li>
<li>Writing Part 2 (e-mail)</li>
</ul>
</td>
</tr>
</tbody>
</table>
--}}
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


        <!-- course single end -->


    </main>
    <!-- main area end  -->


</div>



@endsection
