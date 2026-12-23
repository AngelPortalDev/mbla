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
           <h2 style="color: #fff;">June 2025</h2>
            </div>
        </div>
        <!-- breadcrumb end -->

        <section class="tution-fees pt-20 pb-120">
            <div class="container">
 <div class="course-single-content mt-25">
                <p>As we approach the <strong>midpoint of 2025</strong>, one thing is certain for all of us here in Malta — summer has well and truly arrived! While some may be quietly lamenting the rising temperatures, others are already embracing beach days and sunshine. Amidst it all, our in-house Higher Education students are focused and determined, as they prepare to close out the Spring Semester with final assessments.</p>
                <p>Simultaneously, we are delighted to welcome a new cohort of students, full of enthusiasm and ready to embark on their Summer Semester journey beginning 1st July. There’s a tangible sense of renewal and ambition in the air — a reminder of why we are so passionate about the work we do.</p>
 </div>
                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/news-letters/june2025/tess_in_manila.webp" alt="Tess in Manila - temple during international travel and cultural learning experience" class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <p>June has also taken Ascencia further across the globe. Our dynamic Director, Tess — who you may remember as our in-house social media star from the last edition — embarked on an exciting journey to the Philippines, Thailand, and China. Her mission: to meet with students and agents, cultivating connections that reflect Ascencia’s growing international footprint. Tess, we are proud of your incredible work in building bridges and opening new doors!</p>
                    <p>And so, to all our students — here’s to a summer brimming with sunshine, discovery, and purpose. </p>
                    <p>Whether you're winding down from a demanding semester or just beginning your academic adventure with us, this season offers a unique opportunity to grow — intellectually, personally, and professionally. Embrace each challenge not as a hurdle, but as a stepping stone toward your future. Let this be a time of exploration and empowerment, where learning extends beyond the classroom and every experience contributes to the bigger picture of who you’re becoming.</p>
                    <p>Let’s move forward with curiosity, courage, and an unshakable commitment to lifelong learning — and of course, let’s not forget to have a little fun along the way!</p>
                    <p><strong>To new milestones & memories ✨ </strong></p>
                    <p><strong>Ascencia Team</strong></p>
                </div>


            <div class="hero-btns-news mt-25">
                <div class="btns ul_li_center heading">
                    <h2 style="color: #fff;">Student Spotlight</h2>
                </div>
            </div>
            <div class="newsletter-content course-single-content mt-25" style="margin-bottom: 45px;">
                <img src="/assets/img/news-letters/june2025/ozlem.jpg" alt="Ascencia Malta student Ozlem Kirici awarded English language certificate, showcasing student success and academic achievement in Malta" class="newsletter-img">
                <!-- <h2>Dear Students,</h2> -->
                <p><strong>Ozlem Kirici</strong></p>
                <p>This May, we are delighted to dedicate our newsletter to one of our <strong>inspiring English language students — Ozlem.</strong> Ozlem joined our academic community in January with one clear and determined objective: to improve her English. Since then, she has committed herself wholeheartedly to this goal, demonstrating unwavering dedication both inside and outside the classroom.</p>
                <p>Originally from Turkey, Ozlem now calls Malta home, where she lives with her family. Her presence in our school has been nothing short of heartwarming. With a gentle, nurturing spirit, Ozlem has become a motherly figure to her peers — always ready with a kind word or a helping hand. Her empathy and care have enriched the learning environment for everyone around her.</p>
                <p>Over the past five months, we have witnessed a remarkable transformation. Ozlem has not only made consistent progress in her English proficiency but has also taken full ownership of her learning journey. She embodies the courage it takes to push through self-doubt — a challenge familiar to many language learners — and reminds us all that resilience and determination are the true drivers of success.</p>
                <p><strong>Ozlem, we are immensely proud to walk this journey with you.</strong> Your growth is a testament to what can be achieved when heart and effort meet. You inspire us all. </p>
                <p>So here’s to you, Ozlem — let’s raise a cup of Turkish tea in your honor!</p>
            </div>
            <div class="hero-btns-news">
                <div class="btns ul_li_center heading">
                    <h2 style="color: #fff;">Staff Spotlight</h2>
                </div>
            </div>


            <div class="newsletter-content course-single-content mt-25" style="flex-direction: row-reverse; margin-bottom: 45px;">
                <img src="/assets/img/news-letters/june2025/eszter.jpg" alt="Eszter - Students and staff football activity at Ascencia Malta" class="newsletter-img-left">
                <!-- <h2>Dear Students,</h2> -->
                <p>June is dedicated to another member of our family: <strong>Eszter</strong> – The Heartbeat of Ascencia Malta!</p>
                <p>If you’ve ever walked through the doors of Ascencia Malta, chances are the first smile you saw—and the one you remember most—was Eszter’s. But don’t be fooled by the title “Receptionist.” Eszter is so much more. She’s our unofficial student whisperer, the go-to guru for all things Malta, and the friendly force that keeps the campus humming with positive vibes.</p>
                <p>Need help figuring out the best bus route? Eszter’s got you. Confused about paperwork or wondering where to get the best SIM card deal? She’s already ten steps ahead. She knows every student by name, remembers their stories, and notices when someone’s having an off day — and she’s always ready with a listening ear, a helpful tip, or a dose of encouragement.</p>
                <p>Eszter doesn’t just work at the front desk—she runs the show behind the scenes, making sure everyone feels seen, heard, and supported. From championing punctuality and responsibility to quietly checking in when someone’s missing, she embodies the very spirit of our community.</p>
                <p>No matter where you’re from or where you’re headed, Eszter makes Ascencia feel like home. She’s the warm welcome at the start of the day and the reassuring send-off at the end. </p>
                <p>So let’s give a virtual hand of applause to Eszter—our anchor, and newly appointed football coach!<strong> Go Team Ascencia!</strong></p>
            </div>

            <div class="hero-btns-news mb-20" style="background-color: #414029;">
                <div class="btns ul_li_center heading">
                    <h2 style="color: #fff;">Another English study tip for our dedicated English Students!</h2>
                </div>
            </div>
                
            <div class="hero-btns-news">
                <div class="btns ul_li_center heading">
                    <h2 style="color: #fff;">Study Tip of the Day: Talk to Yourself—In English !</h2>
                </div>
            </div>
            

            <div class="newsletter-content course-single-content mt-25">
                <img src="/assets/img/news-letters/june2025/think_in_english.jpg" alt="Study Tip of the Day: Talk to Yourself—In English !" class="newsletter-img">
                    <p>Yes, you read that right! One of the simplest (and slightly quirky) ways to boost your English fluency is to narrate your day to yourself—in English. Whether you're making breakfast, walking to school, or organizing your desk, try saying things like:</p>
                    <p><i>"Now I’m making coffee. I need a spoon. Where’s my mug?"</i></p>
                    <p><i>"I think I’ll wear my blue jacket today—it’s a bit chilly."</i></p>
                    <p><strong>Why It Works :</strong></p>
                    <ul style="margin-left: 20px;">
                        <li>Builds vocabulary in real-life contexts</li><br/>
                        <li>Strengthens thinking and speaking in English</li><br/>
                        <li>Boosts confidence when speaking aloud</li><br/>
                    </ul>
                    <p><strong>Pro Tip:</strong> Start small. Even just 5 minutes a day can make a big difference!</p>
                    <p>So go ahead—be your own English conversation partner today. (No one’s judging—we promise!)</p>
                </div>
            </div>
        </section>
        
        


    </main>
    @endsection