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
        <section class="breadcrumb bg_img ul_li" data-background="/assets/img/bg/breadcrumb_bg_newsletter.png">
            <div class="container">
                <div class="breadcrumb__content text-center">
                    <h3 class="breadcrumb__title_sub"style="color: #fff;" >MONTHLY</h3>
                    <h2 class="breadcrumb__title">NEWSLETTER</h2>
                    <!-- <p class="breadcrumb__desc">We are eager to give you the best education</p> -->
                </div>
            </div>
            
        </section>
        <div class="hero-btns">
            <div class="btns ul_li_center">
           <h2 style="color: #fff;">March 2026</h2>
            </div>
        </div>
        <!-- breadcrumb end -->

        <section class="tution-fees pt-20 pb-120">
            <div class="container">
                <div class="newsletter-content course-single-content mt-25">
                        <!-- <br/> -->
                    <img src="/assets/img/news-letters/march2026/1.jpg" alt="Spring in Malta" class="newsletter-img">
                    <p>March has arrived, and it’s hard not to notice the earlier mornings and the longer, sun-filled evenings. The refreshing sense of new beginnings that Spring brings is truly in the air! As the end of the month approaches, we’re also looking forward to March 28, when the clocks move forward by one hour. While we might lose a little sleep that weekend, it’s a small trade-off for the brighter, longer days that lie ahead.</p>
                </div>
                <p><strong>March in Malta brought with it a few holidays that are worth highlighting: </strong></p>
                <hr />

                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/news-letters/march2026/2.jpg" alt="St. Joseph's Day" class="newsletter-img">
                    <p><strong>19th March</strong> is a public holiday dedicated to St. Joseph. This is a religious holiday is dedicated to role of fathers in our families and society in general. We hope that those of you in Malta had some time to make your way to Rabat and witnessed the locals celebrating their patron saint! </p>
                    <p>It would not be a tradition if not complete with some delicacy to mark the occasion – Zeppole – which are dough balls filled with cream or ricotta! This delicious treat is originally Italian; however, the Maltese could not resist adopting it!</p>
                </div>

                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/news-letters/march2026/3.jpg" alt="Freedom Day" class="newsletter-img-left">    
                    <!-- <h2>Dear Students,</h2> -->
                    <p><strong>31st March</strong> is a national holiday – Freedom Day (in Maltese it is known as Jum il- Ħelsien). This is a very important day for the locals because it marks the day in 1979, when the last British troops and Royal Navy left Malta. This meant that the Maltese islands were no longer used as a foreign military base and the locals gained full control over their own territory. The Maltese chose Regatta racing as the national sport to commemorate this day, symbolically linking Malta’s maritime tradition with the withdrawal of British forces. This tradition is still honoured today, and can be observed in the Grand Harbour every year.</p>
                    <p>Between, national feasts and longer days, our students are slowly approaching the end of the January semester. The final lectures for most courses are being held and preparation for exams, assignments and assessments is well underway! The school corridors continue to be busy with laughter, chatter and occasionally even a disagreement or two – all part of growth and forming relationships.</p>
                    <p>The academic office is also busy preparing for the next intake, which will be in April – therefore, dealing with timetabling, lecturers and also preparing for new students who will be joining the Ascencia community in the coming weeks! There is a never a dull moment! This is no easy feat – organising the arrival of a new cohort, while continuing to support in house students requires time management, lots of bargaining and overcoming hurdles   – but it is all definitely worthed!  </p>
                    <p><strong>To more memories and milestones! </strong></p>
                    <p><strong>The Ascencia Team</strong></p>
                </div>

            <div class="hero-btns-news">
                <div class="btns ul_li_center heading">
                    <h2 style="color: #fff;">Staff Spotlight - John Michael Nieras</h2>
                </div>
            </div>

            <div class="newsletter-content course-single-content mt-25">
                        <!-- <h2>Dear Students,</h2> -->
                <img src="/assets/img/news-letters/march2026/4.jpg" alt="John Michael Nieras" class="newsletter-img">
                <p>If you’ve ever popped by the academic office, you’ve probably spotted a certain quiet, yet industrious gentleman hard at work. Don’t be fooled by his calm and collected vibe—John Michael’s lightning-fast wit can strike mid-conversation, catching everyone off guard before the whole room erupts in laughter!</p>
                <p>Our wonderful Undergraduate Programmes Coordinator, John Michael, is truly one of the pillars of our academic family. Originally from the Philippines, he’s been calling Malta home for quite some time—and has blended into the Maltese way of life so effortlessly that even locals are impressed! From speaking Maltese like a pro to whipping up delicious local dishes, John Michael has embraced the island spirit wholeheartedly. Safe to say, his heart beats to the rhythm of this beautiful Mediterranean gem we call home!</p>
                <p>We’re incredibly lucky to have John Michael as part of our academic family. His dedication, humour, and genuine warmth make the office brighter every single day. Thank you, John Michael, for all that you do—and for reminding us that a quiet presence can make the loudest impact!</p>
            </div>
        <div class="hero-btns-news">
            <div class="btns ul_li_center heading">
                <h2 style="color: #fff;">Student Spotlight - Victor Obinna Iheanacho</h2>
            </div>
        </div>
        <div class="newsletter-content course-single-content mt-25">
                <img src="/assets/img/news-letters/march2026/5.webp" alt="Victor Obinna Iheanacho" class="newsletter-img-left">
                <!-- <h2>Dear Students,</h2> -->
                <p>If there were such a thing as a “model student award,” Victor Ihenacho would claim the title hands down! Reading for a Master of Science in Computer Science (Data Science and Artificial Intelligence), he is consistently present, perfectly punctual, and fully engaged, brining energy and focus to every lecture—and never misses a deadline.</p>
                <p>Beyond his academic excellence, Victor’s kindness and maturity truly shine through. He’s that person everyone knows they can turn to for a helping hand, a listening ear, or a few wise words of advice.</p>
                <p>Originally from Nigeria, Victor has embraced life in Malta with open arms. He is picking up the Maltese language perfectly and has settled well on the island. His journey is a wonderful example of dedication, adaptability, and heart! </p>
                <p>We’re so proud to share this journey with you, Victor, and can’t wait to see where your drive, ambition, and genuine kindness will lead you next!</p>   
        </div>
        <div class="hero-btns-news">
            <div class="btns ul_li_center heading">
                <h2 style="color: #fff;">Study Tip!</h2>
            </div>
        </div>

        <div class="newsletter-content course-single-content mt-25">
                <img src="/assets/img/news-letters/march2026/6.webp" alt="Study Tip" class="newsletter-img">
                <p>With the end of semester fast approaching and exams are round the corner, here’s a study tip students might wish to adopt: </p>
                <p><strong>The "teach it to a friend" trick—also known as the Protégé Effect—</strong>is a powerhouse study method backed by science, where explaining material out loud reveals what you truly know (and don't).</p>
                <p><strong>Why It Works</strong></p>
                <p>Pretending you're the teacher forces your brain to organize ideas simply, spot gaps in understanding, and retrieve info. from memory instead of just re-reading passively. Studies show it boosts retention way better than rote review, as it mimics real teaching and highlights weak spots instantly.</p>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-12 mt-30">
            
                    <div class="course-single-content">
                        <p><strong>Step-by-Step Guide</strong></p>
                        <ul class="xb-list list-unstyled mb-55">
                            <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Prep (2 mins):</li>
                            <p>Pick one topic or concept from your notes. Close all books/apps—no peeking!</p>

                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Teach (5-10 mins):</li>
                            <p>Explain it aloud to a real friend, roommate, family member, or even a rubber duck/mirror/pet. Use plain language like you'd tell a curious kid—draw diagrams if it helps.</p>


                                <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Spot gaps:</li>
                            <p>If you stumble, say "um," or skip details, note those exact trouble spots right away.</p>

                            <p><strong>Quick Tips</strong></p>
                            <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Record yourself on your phone for instant playback and self-review.</li>
                            <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Do it daily after class for semester-long retention, or in exam week for sharp recall.</li>
                            <li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Pro move: Have your "student" ask random questions to simulate a real chat.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection