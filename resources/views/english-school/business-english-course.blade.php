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
                    <!-- <p class="breadcrumb__title_p">Course Details</p> -->
                    <h1 class="breadcrumb__title_h1">Business English Course</h1>

                    <!-- <p class="breadcrumb__desc">Explore Our Comprehensive Programs</p> -->
                    <!-- <p class="breadcrumb__desc">Course Details</p> -->
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- course single start -->
        <section class="course-single pt-120 pb-30">
            <div class="container">
                <div class="course-single-image">
                    <img src="/assets/img/course/EL2-B.webp" alt="Professionals attending a Business English course at Malta, developing workplace communication skills for international careers.">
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
                                <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Duration:</span><span>Flexible</span></li>
                                <!-- <li><span><img src="/assets/img/icon/ci_04.svg" alt="">ECTS:</span><span>NA</span></li> -->
                                <li><span><img src="/assets/img/icon/ci_05.svg" alt="">Mode:</span><span>Face to Face</span></li>
                                <li><span><img src="/assets/img/icon/ci_06.svg" alt="">Language:</span><span>English</span></li>
                                <li><span><img src="/assets/img/icon/ci_07.svg" alt="">Level:</span><span>Intermediate Plus (B1+)</span></li>
                              <!-- <li><span><img src="/assets/img/icon/ci_01.svg" alt="">EU Students Fees :</span><span>€3,000/Year</span></li> -->
          <!-- <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Fees :</span><span>€5,000/Year</span></li> -->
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
                            <!-- <h1 class="course-single-content_h1">Business English Course</h1> -->
                             <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>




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

							<!-- this section is copied from below 2nd 'Programme Description' -->
							<!-- <h3><strong>Course Description</strong></h3> -->

							<p class="mt-2">
								Business English courses at our school are ideal for adults who need to use English confidently in real work
								situations. The course focuses on practical skills for meetings, presentations, emails, and phone calls, enabling
								clear and professional communication with colleagues and clients. Students can choose an intensive short stay to
								focus on specific goals, or a longer course that allows time to build strong fluency, expand business vocabulary,
								and feel fully prepared to use English in their career.
							</p>

							<!-- <H3 class="mt-30">What will I be able to do after this Award?</h3>
							<H3 class="mt-30">SPEAKING</h3> -->

							<!-- <ul class="mt-15">
								<li>Ask for factual information, understand and reflect on the answer</li>
								<li>Deal with routine requests for goods and services</li>
								<li>Contribute effectively to meetings, brainstorming sessions, and interviews with guest speakers and seminars,
									amongst other likely scenarios</li>
								<li>Express own opinion, present arguments with a reasonable amount of practice, and argue for or against a case
								</li>
								<li>Confidently deliver prepared presentations that are well-structured, signposted, and which make reference to
									visual data as well as research material</li>
								<li>Deliver competent performances in an individual capacity as well as in a team setting</li>
								<li>Engage in extended conversation with visitors and new connections (for instance, at trade fairs or acquaintances
									made during conferences) on matters within areas of general business competence, as well as socialise with
									colleagues, clients, and guests in entertainment settings such as over a meal</li>
								<li>Practise using English in real-world business scenarios and receive feedback to improve communication skills
									over the phone and in online as well as in-person scenarios</li>
							</ul>

							<H3 class="mt-30">LISTENING</h3>

							<ul class="mt-15 paragraph-justify">
								<li>Follow discussion with only occasional need for clarification</li>
								<li>Take and pass on most messages during a normal working day</li>
								<li>Understand a large variety of speakers – sometimes monologuing, dialoguing, or speaking at the same time –
									speaking at different speeds, with different accents, and at various degrees of technical difficulty</li>
								<li>Understand the importance of and practise active listening for quality communication, to respond appropriately
									in business situations, and to prevent communication breakdowns</li>
							</ul> -->

							<!-- <H3 class="mt-30">READING</h3>

							<ul class="mt-15">
								<li>Follow discussion with only occasional need for clarification</li>
								<li>Take and pass on most messages during a normal working day</li>
								<li>Understand a large variety of speakers – sometimes monologuing, dialoguing, or speaking at the same time –
									speaking at different speeds, with different accents, and at various degrees of technical difficulty</li>
								<li>Understand the importance of and practise active listening for quality communication, to respond appropriately
									in business situations, and to prevent communication breakdowns</li>
							</ul> -->

							<!-- <H3 class="mt-30">VOCABULARY & ACCURACY</h3>

							<ul class="mt-15">
								<li>Recall chunks of language (e.g., phrasal verbs, word partnerships, fixed expressions, idioms, colloquialisms,
									conversational phrases) and know when to use them appropriately in speaking or writing</li>
								<li>Evolve a comprehensive vocabulary for a variety of business-related topics, such as finance, marketing,
									management, human resources, energy, technology, and law</li>
								<li>Be able to define and use a number of technical terms appropriately in English</li>
								<li>Identify and adopt linguistic strategies for developing interpersonal relationships, networking, bargaining,
									negotiating deals, resolving conflicts, and problem-solving in a wide range of business contexts</li>
								<li>Improve working grammar and vocabulary to ensure clear and effective communication in business settings</li>
								<li>Show good to excellent control of a range of simple to complex grammatical forms in language production</li>
								<li>Increase cross-cultural awareness and understand how to create rapport with business partners from diverse
									backgrounds</li>
							</ul> -->
							<!-- <H3 class="mt-30">WRITING</h3>

							<ul class="mt-15">
								<li>Apply knowledge of the various written forms used for professional interaction to construct them according to
									requirements</li>
								<li>Get lots of practice writing e-mails, memos, factual reports, press releases, instant messaging and social media
									updates, business proposals, meeting minutes, plans, and more</li>
								<li>Learn to summarise, inform, evaluate, advise….all the things you can do in speaking but in writing</li>
							</ul>
                        </div>
                    </div> -->

                    <table class=" aligncenter">
<thead>
   <strong>Weekly English Courses:</strong>
<tr>
<th>Course</th>
<th>Lessons/Week</th>
<th>1–11 Weeks</th>
<th>12–23 Weeks</th>
<th>24+ Weeks</th>
</tr>
<tr>
<td>Business English</td>
<td>20</td>
<td>€220</td>
<td>€175</td>
<td>€125</td>
</tr>
<tr>
<td>Business Intensive</td>
<td>30</td>
<td>€250</td>
<td>€200</td>
<td>€150</td>
</tr>



</thead>
</table>
{{--
<h3><strong>Programme Description</strong></h3>
<br>

<table>
<thead>
<tr>
<th>AWARD TITLE</th>
<th>STUDY-UNITS COVERED</th>
<th>TOTAL NUMBER OF ECTS</th>
<th>TOTAL DURATION OF AWARD</th>
<th>TOTAL HOURS OF LESSONS</th>
<th>TOTAL HOURS OF TUTORIALS/ WORKSHOPS</th>
<th>TOTAL SELF-STUDY HOURS</th>
</tr>
<tr>
<td>Undergraduate Certificate in Business English</td>
<td>
<ul>
<li>Communication</li>
<li>Building Business Relationships</li>
<li>Alliances between Persons &amp; Businesses</li>
<li>The Information Age: the Right to Privacy at Work?</li>
<li>Crunch Time: Handling Conflict</li>
<li>Team Building</li>
<li>Teams: Meet one, Work in one, Lead one</li>
<li>An Introduction to Global Brand Marketing</li>
<li>Luxury and Corporate Branding</li>
<li>Success</li>
<li>RiskyBusiness</li>
<li>Finding Finance &amp; Raising Money</li>
<li>Investment: Folly &amp; Finance?</li>
<li>Launched: Going Public</li>
<li>Banking, Poverty, Development</li>
<li>“I prefer management”: Management Styles</li>
<li>Crisis: Manage This!</li>
<li>Energy</li>
<li>Technology: Measuring the Pace of Change</li>
<li>Get your projects off the ground</li>
<li>MotivationalTraining</li>
<li>I Can’t Get No (Job) Satisfaction</li>
<li>IntheNameoftheLaw</li>
<li>Business (Ad)ventures: Mergers &amp; Acquisitions • Sell, Sell, Sell! Advertise!</li>
<li>The Art of Complaining &amp; Customer Service</li>
<li>Consulting: The Advice Business</li>
</ul>
</td>
<td style="text-align: center;">30 ECTS</td>
<td>
<ul>
<li>52 weeks</li>
<li>Full-time only</li>
<li>3 semesters</li>
</ul>
</td>
<td style="text-align: center;">750 hours</td>
<td style="text-align: center;">37 hours</td>
<td style="text-align: center;">62 hours</td>
</tr>
</thead>
</table>
<Br>

<table>
<thead>
<tr>
<th>ASSESSMENT TYPES</th>
<th>ASSESSMENT TYPE &amp; TIMINGS</th>
</tr>
</thead>
<tbody>
<tr>
<td>End-of-Unit Assessment of Communicative Skills<br>
(Speaking, Reading, Listening, Vocabulary &amp; Accuracy, Writing)</td>
<td>
<div>
<ul>
<li>Summative</li>
<li>At the end of each study-unit (i.e. at the end of every 2 weeks)</li>
</ul>
</div>
</td>
</tr>
<tr>
<td>3-Month Review of Communicative Skills<br>
(Speaking, Reading, Listening, Vocabulary &amp; Accuracy, Writing)</td>
<td>
<ul>
<li>Summative</li>
<li>At the end of every semester</li>
<li>Tests everything learnt in all the study-units in that semester</li>
</ul>
</td>
</tr>
<tr>
<td>End-of-Course Assessment of Communicative Skills (Speaking, Reading, Listening, Vocabulary &amp; Accuracy, Writing)</td>
<td>
<ul>
<li>Summative</li>
<li>At the end of the last semester of the course</li>
<li>Tests everything learnt during the course</li>
</ul>
</td>
</tr>
<tr>
<td>
<ul>
<li>Presentations</li>
<li>Group Work</li>
<li>Written Assignments</li>
<li>Classroom Quizzes</li>
<li>Self-Evaluation</li>
</ul>
</td>
<td>
<ul>
<li>Formative</li>
<li>Ongoing</li>
<li>At least 3 of these types in each study-unit</li>
</ul>
</td>
</tr>
</tbody>
</table>
--}}

{{--
<h3><strong>Programme Description</strong></h3>
<br></br>

<p>The Undergraduate Certificate in Business English is the programme for you if you are:</p>
<ul>
<li>A professional or aspiring professional who uses English in the workplace</li>
<li>Interested in using English on a professional level.</li>
<li>Facing linguistic gaps or language barriers whenever you consider doing further education business courses or whenever you try to deepen your industry-specific knowledge and skills.</li>
</ul>

<p class= "mt-30">The study-units have been carefully selected and combined to ensure that you leave the programme with a balance of language ability and subject knowledge. This means that the broader themes of communications, conflict, management, branding, risk, banking and finance, energy, technology, human resources, and law serve as a context for key vocabulary and accuracy tips. It also means that you will access these technical subjects through graded and actual material for reading and listening. We aim to develop your specialist vocabulary, evolve your conversational English for professional, social, and cultural exchanges, and bring your reading skills up to the level of sharp understanding which will allow you start thinking critically in English and about English material. Focus on perfecting your language skills specifically to both formal and informal business communication, such as writing e-mails, listening to and participating in meetings, making presentations, and negotiating deals. Through interactive lessons, group discussions, and real-world scenarios, you will build confidence, improve your adaptability to different contexts, and above all, gain fluency in English for use in a business environment.</p>

 <H3 class= "mt-30">What will I be able to do after this Award?</h3>
  <H3 class= "mt-30">SPEAKING</h3>


<ul class= "mt-15">
<li>Ask for factual information, understand and reflect on the answer</li>
<li>Deal with routine requests for goods and services</li>
<li>Contribute effectively to meetings, brainstorming sessions, and interviews with guest speakers and seminars, amongst other likely scenarios</li>
<li>Express own opinion, present arguments with a reasonable amount of practice, and argue for or against a case</li>
<li>Confidently deliver prepared presentations that are well-structured, signposted, and which make reference to visual data as well as research material</li>
<li>Deliver competent performances in an individual capacity as well as in a team setting</li>
<li>Engage in extended conversation with visitors and new connections (for instance, at trade fairs or acquaintances made during conferences) on matters within areas of general business competence, as well as socialise with colleagues, clients, and guests in entertainment settings such as over a meal</li>
<li>Practise using English in real-world business scenarios and receive feedback to improve communication skills over the phone and in online as well as in-person scenarios</li>
</ul>

 <H3 class= "mt-30">LISTENING</h3>


<ul class= "mt-15">
<li>Follow discussion with only occasional need for clarification</li>
<li>Take and pass on most messages during a normal working day</li>
<li>Understand a large variety of speakers – sometimes monologuing, dialoguing, or speaking at the same time – speaking at different speeds, with different accents, and at various degrees of technical difficulty</li>
<li>Understand the importance of and practise active listening for quality communication, to respond appropriately in business situations, and to prevent communication breakdowns</li>
</ul>

 <H3 class= "mt-30">READING</h3>


<ul class= "mt-15">
<li>Follow discussion with only occasional need for clarification</li>
<li>Take and pass on most messages during a normal working day</li>
<li>Understand a large variety of speakers – sometimes monologuing, dialoguing, or speaking at the same time – speaking at different speeds, with different accents, and at various degrees of technical difficulty</li>
<li>Understand the importance of and practise active listening for quality communication, to respond appropriately in business situations, and to prevent communication breakdowns</li>
</ul>

 <H3 class= "mt-30">VOCABULARY & ACCURACY</h3>

<ul class= "mt-15">
<li>Recall chunks of language (e.g., phrasal verbs, word partnerships, fixed expressions, idioms, colloquialisms, conversational phrases) and know when to use them appropriately in speaking or writing</li>
<li>Evolve a comprehensive vocabulary for a variety of business-related topics, such as finance, marketing, management, human resources, energy, technology, and law</li>
<li>Be able to define and use a number of technical terms appropriately in English</li>
<li>Identify and adopt linguistic strategies for developing interpersonal relationships, networking, bargaining, negotiating deals, resolving conflicts, and problem-solving in a wide range of business contexts</li>
<li>Improve working grammar and vocabulary to ensure clear and effective communication in business settings</li>
<li>Show good to excellent control of a range of simple to complex grammatical forms in language production</li>
<li>Increase cross-cultural awareness and understand how to create rapport with business partners from diverse backgrounds</li>
</ul>
 <H3 class= "mt-30">WRITING</h3>

<ul class= "mt-15">
<li>Apply knowledge of the various written forms used for professional interaction to construct them according to requirements</li>
<li>Get lots of practice writing e-mails, memos, factual reports, press releases, instant messaging and social media updates, business proposals, meeting minutes, plans, and more</li>
<li>Learn to summarise, inform, evaluate, advise….all the things you can do in speaking but in writing</li>
</ul>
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


 <table class=" aligncenter">
<thead>
   <strong>Short-Term Courses:</strong>
<tr>
<th>Course</th>
<th>Duration</th>
<th>Price (EUR)</th>

</tr>
<tr>
<td>Business English</td>
<td>3 Months</td>
<td>€1,500</td>

</tr>

</thead>
</table>

 <!-- <table class=" aligncenter">
<thead>
   <strong>Long-Term Courses:</strong>
<tr>
<th>Course</th>
<th>Duration</th>
<th>Price (EUR)</th>

</tr>
<tr>
<td>Business English</td>
<td>6 Months</td>
<td>€3,000</td>

</tr>




</thead>
</table> -->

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
