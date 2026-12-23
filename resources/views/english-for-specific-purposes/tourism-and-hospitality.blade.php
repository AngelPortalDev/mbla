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
                    <!-- {{-- <h2 class="breadcrumb__title">{{ $courseTitle ?? 'English Course' }}</h2> --}}
                    <p class="breadcrumb__title_p">{{ $courseTitle ?? 'English for Tourism and Hospitality' }}</p>
                    {{-- <h2 class="breadcrumb__title_2">{{ $courseTitle ?? 'English for Tourism and Hospitality' }}</h2> --}}
                    <p class="breadcrumb__desc">English for Tourism and Hospitality</p> -->

                    <h1 class="breadcrumb__title_h1">English for Tourism and Hospitality</h1>

                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- course single start -->
        <section class="course-single pt-120 pb-30">
            <div class="container">
                <div class="course-single-image">
                    <img src="/assets/img/course/EL7-B.webp" alt="Hospitality staff welcoming and assisting international guests in a hotel lobby, representing practical English communication skills for the travel and hospitality industry.">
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
                                <li><span><img src="/assets/img/icon/ci_03.svg" alt="">Duration:</span><span>12 Weeks</span></li>
                                <!-- <li><span><img src="/assets/img/icon/ci_04.svg" alt="">ECTS:</span><span>NA</span></li> -->
                                <li><span><img src="/assets/img/icon/ci_05.svg" alt="">Mode:</span><span>Face to Face</span></li>
                                <li><span><img src="/assets/img/icon/ci_06.svg" alt="">Language:</span><span>English</span></li>
                                <li><span><img src="/assets/img/icon/ci_07.svg" alt="">Level:</span><span>Pre-Intermediate (A2)</span></li>
                                <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Fees :</span><span>€2,590</span></li>
                            <!-- <li><span><img src="/assets/img/icon/ci_01.svg" alt="">Non-EU Students Fees :</span><span>€2,590</span></li> -->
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
                                    <h3 class="xb-item--desig">English Language</h3>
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
                            <!-- <h1 class="course-single-content_h1">{{ $courseTitle ?? 'English for Tourism and Hospitality' }}</h1> -->
                             <div class="course-meta-item mt-30"><h2 class="course-single-content_h1 text-start">Programme Overview</h2></div>

                            <!-- <h4>Course Description</h4> -->

                            <p class="course-meta-item mt-20">
                                Develop practical English skills for real-life interactions with tourists and paying guests in the travel and hospitality industry. The course focuses on clear, flexible communication rather than theory, using authentic language in context. Learners explore key vocabulary for airport procedures, ticket booking, hotel roles, travel documents, cultural activities, marketing, and new forms of tourism, while building useful phrases for excellent customer service. The course also develops strategies for handling difficult or emergency situations, showing cultural awareness and sensitivity, and becoming more confident with everyday oral and written communication, including presentations and business correspondence.
                            </p>

                            {{--
                            <p class="course-meta-item mt-20">Polish your English for everyday use in the special situations presented by tourists and paying guests. You do not need to have a high language level to join this course. It is pitched to A2 (Pre-Intermediate) level, and the course material, though designed around authentic English, is taught in context without spending too much time on theory. Achieve clarity, flexibility, and fluency over pinpoint accuracy through the vocabulary and grammar tasks in this course. Learn to keep clients, colleagues, and industry partners in mind as the target audience for your words. Explore vital vocabulary for airport procedures, ticket booking, hotel staff positions and duties, travel documents, cultural activities, marketing and promotions, words connected with new forms of tourism, and language to enhance the way you present yourself as a professional. Develop a personal list of useful phrases for delivering excellent customer service. Learn communication strategies for handling difficult or emergency situations. Receive tips for adjusting language to show cultural awareness, interest, and sensitivity. Become familiar with the forms of oral and written communication that you are most likely to handle every day. Excel when delivering presentations and preparing many types of business correspondence.
                            </p>
                            --}}
                        </div>
                    </div>
                </div>
                {{--
                <!-- <h4>Programme Structure</h4> -->
                <h4>Course Structure</h4>
                <h4 class="course-meta-item mt-20" >Topics Covered:</h4>
                <div class="course-single-content mt-25">
                    <ul class="xb-list list-unstyled mb-20">
                        <li>- Retail Travel, Bookings and Logistics: A Room with a View.</li>
                        <li>- Retail Travel, Bookings and Logistics: Who’s Who in Hotel Services.</li>
                        <li>- Retail Travel, Bookings and Logistics: Transporting.</li>
                        <li>- Retail Travel, Bookings and Logistics: Package Deal!</li>
                        <li>- International Tourism: Europe.</li>
                        <li>- International Tourism: The USA.</li>
                        <li>- International Tourism: Oceania and India.</li>
                        <li>- Projects in International Tourism.</li>
                        <li>- Tourism Trends, Naturally.</li>
                        <li>- Tourism Trends: The New Tourism.</li>
                        <li>- Professional Self-Presentation: Speak and Write Like You Work Here.</li>
                        <li>- Professional Self-Presentation: The Job Hunt.</li>
                    </ul>
                    <p>What will I be able to do after this Course?</p>
                        <h4 class="mb-15">Speaking:</h4>
                    <ul class="xb-list list-unstyled mb-20">
                        <li>- Communicate effectively with customers, colleagues, and industry partners, in person and over the phone, while planning trips, creating packages, or managing front desks.</li>
                        <li>- Handle difficult situations or people with tact and diplomacy.</li>
                        <li>- Give advice, make recommendations, guide tours, describe facilities, provide directions, and respond effectively in emergencies.</li>
                        <li>- Express opinions and reservations in formal and semi-formal settings.</li>
                    </ul>
                    <h4 class="mb-15">Reading:</h4>
                    <ul class="xb-list list-unstyled mb-20">
                        <li>- Read short real-world notices, workplace messages, and longer authentic texts.</li>
                        <li>- Apply fact-checking techniques to support comprehension and critical thinking.</li>
                        <li>- Understand textual structure and infer meaning of non-literal or advanced language from context.</li>
                    </ul>

                    <h4 class="mb-15">Vocabulary & Accuracy:</h4>
                    <ul class="xb-list list-unstyled mb-20">
                        <li>- Improve pronunciation and articulation for clear communication with non-native English speakers.</li>
                        <li>- Use tenses meaningfully, understand the function of adjectives, apply comparative forms, and gain confidence with the passive voice.</li>
                        <li>- Ask questions and structure sentences across different levels of politeness.</li>
                        <li>- Learn techniques to retain and use both everyday and specialist vocabulary in social and professional contexts.</li>
                        <li>- Use linking words and cohesive devices to create organised and coherent communication.</li>
                    </ul>

                    <h4 class="mb-15">Writing:</h4>
                    <ul class="xb-list list-unstyled mb-20">
                        <li>- Write professional documents such as semi-formal and formal emails, business letters, internal memos, guides, and itineraries.</li>
                        <li>- Present work creatively through formats like travel vlogs and social media content.</li>
                        <li>- Develop marketing materials and deliver pitches to clients and partners.</li>
                        <li>- Write effective CVs and cover letters for job applications and participate in mock interviews.</li>
                    </ul>

                </div>
                --}}
            </div>
        </section>

    </main>
    <!-- main area end  -->

</div>

@endsection

