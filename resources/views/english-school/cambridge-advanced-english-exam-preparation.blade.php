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
                    <!-- <p class="breadcrumb__title_p">Course Details</p>
                    <p class="breadcrumb__desc">Explore Our Comprehensive Programs</p> -->
                    <h1 class="breadcrumb__title_h1">Exam Preparation Classes: Cambridge Advanced English (CAE) Exam Preparation</h1>

                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- course single start -->
        <section class="course-single pt-120 pb-30">
            <div class="container">
                <div class="course-single-image">
                    <img src="/assets/img/course/EL4-B.webp" alt="Students studying with an instructor during an Ascencia Malta CAE (Cambridge Advanced English) preparation course, developing advanced English language and communication skills.">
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
                                <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Duration:</span><span>Minimum 12 Weeks</span></li>
                                <!-- <li><span><img src="/assets/img/icon/ci_04.svg" alt="">ECTS:</span><span>NA</span></li> -->
                                <li><span><img src="/assets/img/icon/ci_05.svg" alt="">Mode:</span><span>Face to Face</span></li>
                                <li><span><img src="/assets/img/icon/ci_06.svg" alt="">Language:</span><span>English</span></li>
                                <li><span><img src="/assets/img/icon/ci_07.svg" alt="">Level:</span><span>Advanced (C1)</span></li>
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
                            <!-- <h1 class="course-single-content_h1">Exam Preparation Classes: Cambridge Advanced English (CAE) Exam Preparation</h1> -->
                             <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>
                            <p class="mt-2">
                                The CAE preparation course (Cambridge Advanced English) is for confident users of English who want to prove their level with a respected international qualification. The course focuses on refining high-level language skills, extending vocabulary range, and improving accuracy in both spoken and written communication. Learners also develop practical exam techniques for each paper, so they can approach the test with confidence and show they are ready to study, work, and live in demanding English-speaking environments.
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








<h3 class= "mt-30">Why Choose CAE?<h3>

<table class= "mt-05">
<tbody>
<tr>
<td width="708"><strong>Comparison</strong></td>
<td width="113"><strong>FCE</strong></td>
<td width="104"><strong>IELTS</strong></td>
</tr>
<tr>
<td width="708">C1 Level</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>yes</strong></td>
</tr>
<tr>
<td width="708">You don’t know exactly where you want to study or work but want acceptance by 20,000+ organisations?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
<tr>
<td width="708">You want a visa to live and work in the UK with qualifications above degree level?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
<tr>
<td width="708">You want the qualification to last a lifetime – no need for retaking the test?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
<tr>
<td width="708">You want more time for listening and writing during the exam?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
<tr>
<td width="708">You want to address broader and more varied speaking and writing topics?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
<tr>
<td width="708">You want to prove that you can collaborate with fellow speakers in real and natural discussion?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
<tr>
<td width="708">You want to prove you are bilingual or near bilingual?</td>
<td width="113"><strong>yes</strong></td>
<td width="104"><strong>no</strong></td>
</tr>
</tbody>
</table>


{{--
<h3 class= "mt-30">Course Outline (8-Week Programme with Extension to 12-Week Programme)<h3>

<table width="100%">
<tbody>
<tr>
<td width="10%"><strong>Week</strong></td>
<td width="50%"><strong>General Focus</strong></td>
<td width="21%"><strong>Vocabulary Themes</strong></td>
<td width="17%"><strong>Exam Section Practice </strong></td>
</tr>
<tr>
<td width="10%">Week 1</td>
<td width="50%">
<ul>
<li>Introduction to the Exam</li>
<li>Exam Structure, Format, and Marking Criteria</li>
<li>Familiarisation with the question types</li>
<li>Interactions possible with examiner/ partner(s)</li>
<li>Speaking strategy: talk about the people in the pictures not yourself, interacting in a two-way conversation</li>
<li>Listening strategy: using time before each conversation to familiarise oneself with questions and options and to anticipate what one is likely to hear, identifying cues</li>
<li>Reading strategy: complete and thorough reading, understanding the structure of a text and text organisation features</li>
<li>Use of English strategy: prefixes, suffixes, internal word changes, compounding</li>
<li>Writing strategy: using formal words, phrases, and structures in essays, letters of application, and avoiding contractions</li>
</ul>
</td>
<td width="21%">&nbsp;&nbsp; Money matters</td>
<td width="17%">
<ul>
<li>&nbsp;Speaking Parts 2, 3</li>
<li>Listening Parts 2, 3</li>
<li>Reading Part 7</li>
<li>Use of English Parts 2, 3</li>
<li>Writing Part 2 (formal letter)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 2</td>
<td width="50%">
<ul>
<li>Speaking strategy: adding phrases for giving reasons and adding information to elongate your turns, comparing</li>
<li>Listening strategy: identifying purpose and function, understanding specific information and stated opinion</li>
<li>Reading strategy: choosing the correct answer based on whether it is mentioned at all, understanding inference and implication</li>
<li>Use of English strategy: easily confused words</li>
<li>Writing strategy: structuring an essay, using semi-formal words, phrases, and structures in a proposal, appropriate to context and reader, structuring a report</li>
</ul>
</td>
<td width="21%">
<ul>
<li>Eating and drinking</li>
<li>Food for thought</li>
<li>Deception</li>
<li>The World about Us</li>
<li>Attitude adverbials</li>
<li>Expressions with ‘work’</li>
</ul>
</td>
<td width="17%">
<ul>
<li>Speaking Parts 2, 3, 4</li>
<li>Listening Parts 1, 2, 4</li>
<li>Reading Parts 5, 8</li>
<li>Use of English Parts 1, 2, 3, 4</li>
<li>Writing Parts 1 (essay), 2 (informal letter, report)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 3</td>
<td width="50%">
<ul>
<li>Speaking strategy: manage speaking time carefully to respond to questions as well as compare and contrast the two pictures, speculating</li>
<li>Listening strategy: identifying agreement, incorrect information can also fit in each of the gaps for listening gap-fills so think about the meaning to decide</li>
<li>Reading strategy: choosing from words or ideas that occur, sometimes more than once, in the text/listening but are distractors vs. choosing according to whether the meaning matches after reviewing all the information, using context to guess the meanings of unknown words</li>
<li>Writing strategy: common expressions used in formal language, word-building and learning all possible forms of words (verbs, nouns, adjectives, adverbs)</li>
</ul>
</td>
<td width="21%">
<ul>
<li>Ambition and Aiming High</li>
<li>Collocations</li>
<li>Word-building (nouns)</li>
</ul>
</td>
<td width="17%">
<ul>
<li>Speaking Parts 2, 3</li>
<li>Listening Part 1</li>
<li>Reading Part 5</li>
<li>Use of English Part 3</li>
<li>Writing Part 2 (formal letter)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 4</td>
<td width="50%">
<ul>
<li>Speaking strategy:&nbsp; respond to your partner, comment on their opinions, dis/agree, but remember to be polite and respectful throughout and to give general examples to support what you say to give your partner something to respond to</li>
<li>Listening strategy: identifying feeling, dealing with paraphrase, using the second listening to check and confirm answers</li>
<li>Reading strategy: gap-filling with conscious choice of word form, using content clues</li>
<li>Writing strategy: structuring a review, using descriptive and dramatic language, avoiding putting opinions or recommendations in the section of the report where factual detail is being given, referring to research</li>
</ul>
</td>
<td width="21%">
<ul>
<li>Changes</li>
<li>Smell</li>
<li>Word-building (adjectives, adverbs)</li>
</ul>
</td>
<td width="17%">
<ul>
<li>Speaking Part 3</li>
<li>Listening Parts 1, 2, 3, 4</li>
<li>Reading Parts 7, 8</li>
<li>Use of English Parts 2, 3, 4</li>
<li>Writing Part 2 (review, report)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 5</td>
<td width="50%">
<ul>
<li>Speaking strategy: structure your long turn with linkers and signposting phrases</li>
<li>Listening &amp; Reading strategy: the importance of learning English in lexical chunks involving collocations and phrasal verbs, understanding gist/ the main point</li>
<li>Use of English strategy: dependent prepositions</li>
<li>Writing strategy: making recommendations, avoiding repetition of adjectives and adverbs in the same text to avoid narrow-sounding vocabulary</li>
</ul>
</td>
<td width="21%">
<ul>
<li>This is the modern world</li>
<li>Amount</li>
<li>Words: Verbs formed with up, down, over, under</li>
</ul>
</td>
<td width="17%">
<ul>
<li>Speaking Part 2</li>
<li>Listening Parts 2, 4</li>
<li>Reading Part 7</li>
<li>Use of English Parts 1, 2, 4</li>
<li>Writing Part 2 (report)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 6</td>
<td width="50%">
<ul>
<li>Speaking strategy: avoid giving all your opinions on all the prompts in one go, dealing with unfamiliar vocabulary, evaluating/ referring/ reassessing</li>
<li>Listening strategy: thinking about the heard context for the words made out, correcting mistakes</li>
<li>Reading strategy: identifying paraphrases and synonyms, correct sentences or paragraphs for gaps often add similar/ contrasting ideas to sentences, give reasons or examples</li>
<li>Writing strategy: giving reasons for what you choose to discuss</li>
</ul>
</td>
<td width="21%">
<ul>
<li>Time</li>
<li>Body idioms</li>
</ul>
</td>
<td width="17%">
<ul>
<li>Speaking Parts 2, 3</li>
<li>Listening Parts 2, 4</li>
<li>Reading Part 6</li>
<li>Use of English Part 4</li>
<li>Writing Part 1 (essay)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 7</td>
<td width="50%">
<ul>
<li>&nbsp;Speaking strategy: take the opportunity to improve your answers by using extension questions to your partner’s task but do not speak for too long, developing a discussio</li>
<li>Listening and Reading strategy: find the information that the question relates to then re-read carefully to work out person’s opinion, identifying similar and contrasting opinions</li>
<li>Writing strategy: using examples in essays and reviews to support opinions and to add detail to what is discussed</li>
</ul>
</td>
<td width="21%">
<ul>
<li>Health</li>
<li>Risk</li>
<li>Feeling Good</li>
<li>Word-building (verbs)</li>
</ul>
<p>&nbsp;</p></td>
<td width="17%">
<ul>
<li>Speaking Parts 3, 4</li>
<li>Listening Part 3</li>
<li>Reading Parts 5, 6</li>
<li>Use of English Parts 1, 3</li>
</ul>
<p>Writing Part 1 (essay)</p></td>
</tr>
<tr>
<td width="10%">Week 8</td>
<td width="50%">
<ul>
<li>Practice Exam under Exam Conditions</li>
<li>Review and Mock Exam</li>
<li>Feedback and Error Analysis</li>
<li>Speaking strategy: if you don’t know much about a topic, say that you do not have an opinion or encourage your partner to give the first response if the examiner asks you both</li>
<li>Writing strategy: using adjectives that indicate opinion</li>
<li>Reading strategy: finding information using pronouns and reference words, remembering that pronouns have backwards and forwards reference to whole ideas as well as single words</li>
<li>Writing strategy: impersonal sentences</li>
</ul>
</td>
<td width="21%">
<ul>
<li>Sleep</li>
<li>Intelligence and ability</li>
<li>All in the mind?</li>
</ul>
</td>
<td width="17%">
<ul>
<li>Speaking Parts 2, 3, 4</li>
<li>Listening Parts 2, 4</li>
<li>Reading Part 5</li>
<li>Use of English Parts 3, 4</li>
<li>Writing Part 2 (review)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 9</td>
<td width="50%">
<ul>
<li>Additional practice tests and review of weak areas (Part 1)</li>
<li>Speaking strategy: negotiating towards a decision, when discussing/ negotiating, it doesn’t matter if you don’t reach a final decision in the time given – it’s the language you use that counts</li>
<li>Writing strategy: effective introductions and conclusions, persuasive language</li>
</ul>
</td>
<td width="21%">
<ul>
<li>Relationships</li>
<li>Getting on</li>
<li>Verb + noun collocations</li>
</ul>
</td>
<td width="17%">
<ul>
<li>Speaking Parts 2, 3, 4</li>
<li>Listening Parts 1, 3</li>
<li>Reading Part 7</li>
<li>Use of English Parts 1, 2</li>
<li>Writing Part 2 (proposal)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 10</td>
<td width="50%">
<ul>
<li>Additional practice tests and review of weak areas (Part 2)</li>
<li>Speaking strategy: information about yourself does not have to be true but equally, no one is judging you and your opinions – only your language is being evaluated, using a range of language, asking for repetition of the question</li>
<li>Reading strategy: understanding purpose and attitude</li>
<li>Writing strategy: using correct register</li>
</ul>
</td>
<td width="21%">
<ul>
<li>Describing rooms, houses</li>
<li>Home</li>
<li>Sound and noise</li>
</ul>
</td>
<td width="17%">
<ul>
<li>Speaking Part 1</li>
<li>Listening Part 4</li>
<li>Reading Parts 5, 6</li>
<li>Use of English Parts 1, 2, 3</li>
<li>Writing Part 2 (informal e-mail)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 11</td>
<td width="50%">
<ul>
<li>Skills and Exam Strategy (Part 1)</li>
<li>Time management and identifying common mistakes (Part 1)</li>
<li>Speaking strategy: examiners can only repeat the question, they cannot rephrase it</li>
</ul>
</td>
<td width="21%">
<ul>
<li>Going places</li>
<li>Describing an adventure</li>
<li>Anger</li>
<li>Word-building (alternatives from the same prompt word)</li>
</ul>
</td>
<td width="17%">
<ul>
<li>Speaking Part 2</li>
<li>Listening Parts 2, 3</li>
<li>Reading Part 8</li>
<li>Use of English Parts 2, 3, 4</li>
<li>Writing Part 1 (essay)</li>
</ul>
</td>
</tr>
<tr>
<td width="10%">Week 12</td>
<td width="50%">
<ul>
<li>Skills and Exam Strategy (Part 2)</li>
<li>Time management and identifying common mistakes (Part 2)</li>
<li>Exam Wellbeing: Mindfulness for Exams</li>
<li>Speaking strategy: think about types of questions you may be asked but avoid rehearsing answers to avoid sounding like you prepared them before the exam, justifying your opinions</li>
<li>Writing strategy: engaging the reader</li>
</ul>
</td>
<td width="21%">
<ul>
<li>A cultural education</li>
<li>Sight</li>
<li>Nouns formed with in, out, up, down, back</li>
</ul>
</td>
<td width="17%">
<ul>
<li>Speaking Parts 3, 4</li>
<li>Listening Parts 1, 2</li>
<li>Reading Part 7</li>
<li>Use of English Parts 2, 3</li>
<li>Writing Part 2 (proposal, review)</li>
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
