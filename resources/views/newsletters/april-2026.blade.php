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
                <h2 style="color: #fff;">APRIL 2026</h2>
            </div>
        </div>
        <!-- breadcrumb end -->

        <section class="tution-fees pt-20 pb-120">
            <div class="container">
                <div class="newsletter-content course-single-content">
                    <img 
                        src="/assets/img/bg/hell-spring.webp" 
                        alt="Hello Spring over a scenic Malta coastline with blooming pink wildflowers, blue Mediterranean Sea, and a bright sky with white clouds." 
                        class="newsletter-img"
                    >
                    <!-- <h2>Dear Students,</h2> -->
                    <p>With the arrival of April, we have welcomed spring – synonymous with new beginnings! The trees are slowly awakening from their slumber, flowers are blooming, and the sun is making itself more present; here in Malta, it also means that the beaches are already starting to fill up again. It feels like the whole island is stretching, smiling, and getting ready for a new season of possibilities.</p>
                    <p>Here at Ascencia Malta, we are also feeling this sense of renewal. Our April intake is well underway, with yet another cohort arriving to begin their new academic journey. From undergraduate to master’s courses starting over these days, we are eager to welcome our new students, who are full of hope, plans, and dreams for their future.</p>
                    <p>For many, this is not only a new course, but a new country, a new environment, and a new chapter in life – and we are delighted to be part of that story.</p>
                    <p>We are also buzzing as we prepare to celebrate our graduates on 8th May. Preparations are in full swing as we organise our third graduation – each one bigger, brighter, and more emotional than the last! This is an exciting moment for us as a school, as we stand side by side with our students and honour the hard work and perseverance they have shown throughout their courses.</p>
                    <p>As we move further into this new season, we hope you continue to set goals, stay curious, and believe in the progress you are making each day. Whether you are just starting out or getting ready to graduate, remember that every lesson, every challenge, and every small success is part of your journey forward.</p>
                    <p>We are proud to walk alongside you and look forward to seeing where your hard work and hope will take you next!</p>
                    <p>To more memories and milestones! </p>
                    <p>The Ascencia Team.</p>
                </div>
                <div class="hero-btns-news">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Staff Spotlight for April: Abel Petre</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
                    <img 
                        src="/assets/img/bg/abel.webp" 
                        alt="Abel, Marketing Manager at Ascencia Malta and Employee of the Month, smiling in formal business attire" 
                        class="newsletter-img"
                    >
                    <!-- <h2>Dear Students,</h2> -->
                    <p>You’ve definitely seen this friendly face around the school… and if not, you’ve probably at least heard his voice, his advice, or one of his motivational speeches.</p>
                    <p>Our Employee of the Month is Abel, our Marketing Manager, who has been part of the team for almost two years now. Abel is the creative mind behind our marketing strategy, but his role goes far beyond that. From organising events to making sure students feel welcomed, included, and part of the community, he’s always right in the middle of the action.</p>
                    <p>Recently married (yes, he’s officially off the market!), Abel continues to show up every day with a smile on his face and a positive attitude that lifts the whole team. That said… if he’s stressed, don’t worry,  you will know 😄</p>
                    <p>Abel is known for being approachable, kind, and always ready to listen. Whether you need advice, a quick chat, or a full-on life pep talk, the “preacher” in him will come out and somehow, you’ll walk away feeling better every time.</p>
                    <p>At this point, we’re fairly certain Abel does far more than what’s actually written in his job description… in fact, we may need to sit down and update it soon from marketer to event organiser, student support, and unofficial team motivator,  he somehow does it all.</p>
                    <p>This award recognises not just his strong performance this month, but his consistent hard work, dedication, and team spirit over time. Abel is truly a team player who goes above and beyond, and we are lucky to have him with us. </p>
                    <p>Congratulations, Abel — very well deserved!</p>
                </div>  
                <div class="hero-btns-news newslett-btn">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Student Spotlight: Hayrettin Yildirim & Mengjie JI</h2>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                            <div class="course-meta mt-none-30 ul_li mb-10">
                            
                            </div>
                            <!-- <h2>Dear Students,</h2> -->
                            <p>This month, we are delighted to celebrate the success of two of our students who have completed their English course and are now ready to begin their studies in Higher Education.</p>
                            <p>Hayrettin, from Turkey, and Mengjie, from China, arrived from opposite sides of the world but shared the same goal: to strengthen their English so they could move forward with their academic dreams. For almost six months, they worked hard, faced challenges, and kept going, proving that resilience and consistency really do pay off. Now, they are officially ready to join the April intake and take the next step on their journey.</p>
                            <p>In the classroom, Hayrettin’s sense of style, outgoing nature, and constant smile were a real asset. He participated actively in lessons and was always ready to encourage and support classmates who found things more difficult.</p>
                            <p>Mengjie’s laughter quickly became another familiar and welcome presence in class. Like many language learners, she had moments of frustration, but she took time to reflect on her learning process, adjusted her approach, and came out stronger each time.</p>
                        
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 mt-30">
                        <div class="tution-fees-image text-center">
                            <img src="/assets/img/bg/Hayrettin.webp" alt="Hayrettin receives an English course completion certificate at Ascencia Malta, marking the start of his Higher Education journey">
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 mt-30">
                        <div class="tution-fees-image text-center">
                            <img src="/assets/img/bg/Mengjie.webp" alt="Mengije receives an English course completion certificate at Ascencia Malta, marking the start of her Higher Education journey">
                        </div>
                    </div>
                    <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                            <div class="course-meta mt-none-30 ul_li mb-10">
                            
                            </div>
                            <!-- <h2>Dear Students,</h2> -->
                            <p>Hayrettin and Mengjie are a wonderful reminder that at Ascencia Malta, we walk alongside our students at every stage of their journey. With more confident linguistic skills and a clear sense of purpose, they are now ready to thrive in Business School. Well done to both of you – we are incredibly proud of how far you have already come and excited to see what you will achieve next. Our heartfelt good luck goes with you into this new chapter, and remember: we remain your biggest supporters, cheering you on every step of the way.</p>
                    
                        </div>
                    </div>
                </div>
                <div class="hero-btns-news newslett-btn">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">English Tip of the Month: Think in sentences, not words</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/bg/english-tips.webp" alt="Students working on a college project." class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <p>Many learners keep long lists of individual words when learning vocabulary, but then struggle to use them in real conversations. Instead of learning words in isolation, try learning them in full sentences. </p>
                    <p>When you meet a new word, write a short sentence with it, or connect it to a real situation from your own life.</p>
                    <p>For example, instead of only writing “resilient”, you could write: <strong><i>“I felt resilient when I moved to Malta and continued studying in English.”</i></strong> This way, you remember the meaning, the grammar, and the feeling behind the word all together. Over time, this makes it much easier to speak and write more naturally, because your brain is storing “ready-made” sentences, not just single words.</p> 
                </div>
            </div>
        </section>
        

    </main>
    @endsection