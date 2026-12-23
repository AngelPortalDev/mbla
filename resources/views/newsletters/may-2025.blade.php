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
           <h2 style="color: #fff;">MAY 2025</h2>
            </div>
        </div>
        <!-- breadcrumb end -->

        <section class="tution-fees pt-20 pb-120">
            <div class="container">
                <div class="row align-items-center">
                  <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25 ">
                            <div class="course-meta mt-none-30 ul_li mb-10">
                            
                            </div>
                            <h3>Welcome everybody, to the May Edition of our Newsletter!</h3>
                            <p>As this month winds down, a gentle but collective exhale can be felt throughout our community — exams have been sat, final projects submitted, and the pressure of the past few weeks is finally giving way to a sense of relief. Whether you're a student, lecturer, or part of our dedicated support team, this moment marks more than just the end of a busy period — it's a time to reflect, recharge, and recognize how much we’ve achieved together.</p>
                            <p>May has reminded us that academic life is about more than just grades or deadlines. It’s about growth — personal, intellectual, and communal. Many students have not only tackled challenging coursework but have also stepped into new responsibilities, helped peers through difficult moments, or found their voice in the classroom. That growth may not always be visible at first glance, but it’s undeniably powerful.</p>
                            <p>Behind every success this month, there has been effort, resilience, and quiet determination. The kind that doesn’t always get celebrated but lays the foundation for real, lasting progress. It’s in the late-night study sessions, the brave questions asked in class, the encouraging words passed between classmates, and the gentle guidance from educators who genuinely care.</p>                            
                            <p>And while May has been full of academic intensity, it’s also been rich with human connection. We’ve witnessed community spirit thrive — a reminder that no one walks this journey alone. Growth happens best when it’s shared, and here at Ascencia, that’s exactly what we’re doing.</p>               
                            <p>So, as we step into the second part of the year, we invite you to carry this momentum forward — not with pressure, but with purpose. Take this moment to breathe, to acknowledge how far you've come, and to prepare for what’s next. </p>
                            <p>Together, we’re not just progressing — we’re building a learning community grounded in courage, compassion, and continuous growth.</p>
                            <p><strong>To new milestones & memories.. ✨</strong></p>
                            <p> <strong>Ascencia Team</strong></p>
                        
                        </div>

                    </div>
                 
               
            <div class="hero-btns-news mt-30">
            <div class="btns ul_li_center heading">
           <h2 style="color: #fff;">Student & Staff Combo Highlight</h2>
         
            </div>
           </div>
           
                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/news-letters/may-2025/ambre.webp" alt="Celebrating Ambre Ibrahim: From Student to Colleague to Graduate!" class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <p><strong>Celebrating Ambre Ibrahim: From Student to Colleague to Graduate!</strong></p>
                    <p>This May brings a bittersweet milestone as we prepare to say goodbye to one of our own — Ambre — who has not only been a dedicated student but also a valued colleague and an integral part of the Ascencia family.</p>
                    <p>Over the past year and a half, Ambre has made Malta her home. Originally from France — the land of Camembert, baguettes, and the Eiffel Tower — Ambre arrived with her French charm. And yes, despite her best efforts, her h’s still prefer to stay silent when she speaks English! 😊 But her unmistakable accent quickly became a beloved fixture in our corridors.</p>
                    <p>Many of you know Ambre as a classmate, but her impact extends well beyond the classroom. From conducting student interviews to streamlining registration processes, Ambre has played a pivotal role behind the scenes. Her collaboration with Abel in organizing Student Life activities has helped foster the vibrant, social community we all enjoy today.</p>
                    <p>Now, as she prepares to leave Malta in just a few short weeks, she doesn’t just take memories with her — she leaves with a Master’s degree in International Management and Global Business, and a wealth of experience that will serve her well on the global stage.</p>
                    <p>Ambre, we are so proud to have been part of your journey — and so grateful that you’ve been part of ours. While we celebrate your achievements and future opportunities, we will deeply miss your energy and humour. Though we may no longer hear your French twang echoing through the office, you will always have a special place in the heart of Ascencia.</p>
                    <p>From all of us — merci, bon voyage, and à bientôt. We’ll be cheering you on from afar and supporting you every step of the way.</p>
                </div>

                     
                <div class="hero-btns-news mt-30">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Staff Spotlight</h2>      
                    </div>
                </div>
           
                  <div class="row align-items-center">
                     <div class="col-xl-5 col-lg-6 mt-30">
                    <div class="tution-fees-image text-center">
                     <img src="/assets/img/news-letters/may-2025/tess.webp" alt="Our Director, Tess Giordmaina">
                    </div>
                    </div>
                  <div class="col-lg-7 mt-30">
                        <div class="course-single-content mt-25">
                            <div class="course-meta mt-none-30 ul_li mb-10">
                            
                            </div>
                            <p><strong>Our Director, Tess Giordmaina</strong></p>
                            <p>At Ascencia, we pride ourselves on being more than just an educational institution — we’re a family. And every family has someone at its core; the person who keeps the wheels turning and the hearts aligned. For us, that person is none other than our very own Tess Giordmaina — the heart, soul, and vibrant spark of Ascencia Malta.💖 </p>
                            <p>If you’ve had the pleasure of meeting Tess, you’ll know her smile radiates positivity, her laughter is infectious, and her presence fills the room with energy. </p>
                            <p>She can affectionately be compared to the “mum” of the house — not because she’s soft (although her compassion runs deep), but because she leads with strength, fairness, and an unwavering belief in people.</p>
                            <p>Tess began her journey in education as a teacher, and it’s this foundation that grounds everything she does. Her approach to leadership is deeply rooted in the classroom — where empathy, patience, and passion converge. She knows the student experience inside and out, and it shows in every decision she makes.</p>
                            <p>But don’t be fooled — behind that signature red hair and her warm demeanor lies a woman on a mission. Tess means business, and she’s not afraid to roll up her sleeves, set the standard, or deliver some tough love when it's needed. Her work ethic is legendary, and even as one of the busiest people on campus, she never turns down a chat, a check-in, or a heart-to-heart.</p>
                            <p>And if you haven’t met her in person yet, don’t worry — she’s also our unofficial social media star! 🌟  Just scroll through our platforms and you’ll spot her — fiery, fierce, and always representing Ascencia with pride.</p>
                          
                        </div>
                    </div>
                    <div class="course-single-content mt-25">
                      <p>To our students: it’s Tess’s vision, grit, and tenacity that have opened the door for you to learn, grow, and dream in Malta. To us, her staff: she is the lighthouse — guiding, supporting, and inspiring us to be our best selves. </p>
                            <p>Tess, from all of us: thank you for being the anchor and the spark of the Ascencia Malta family. We are privileged to walk this journey with you.</p>
                          </div>                  
                         </div>

                <div class="col-lg-12 mt-30">
                          <div class="tution-fees-image text-center">
                     <img src="/assets/img/news-letters/may-2025/tess-2.webp" alt="Ascencia Malta staff team group photo with Director Tess Giordmaina, showcasing international team, workplace culture, and education community in Malta">
                    </div>
                        </div>
                <div class="hero-btns-news mt-30">
            <div class="btns ul_li_center heading">
           <h2 style="color: #fff;">Exciting Upcoming Event this month</h2>
            
            </div>
           
           </div>
      
           
                  <div class="row align-items-center">
                  
            
                      <div class="col-xl-12 col-lg-6 mt-30" style="width: 100%;">
                              <h4 class="mb-30">  Save the Date: Friday 30th May </h4>
                    <div class="tution-fees-image text-center">
                     <img src="/assets/img/news-letters/may-2025/business-conference.webp" alt="Ascencia Malta Business Conference 2025 poster with speakers Amy Talbot, Gianluca Abela, Joseph Taliana, and Tess Giordmaina focusing on empowering students and overcoming challenges">
                    </div>
                    </div>
                </div>

             <div class="hero-btns-news mt-30">
            <div class="btns ul_li_center heading">
                <h2 style="color: #fff;">English Study Tip of the Month</h2>      
            </div>
           </div>
            <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25 ">
                            <div class="course-meta mt-none-30 ul_li mb-10">
                            
                            </div>
                            <h3>“Don’t just study English — live it.”</h3>
                            <p><i>Fluency doesn’t happen only at a desk. It happens in your mind, in your daily routines, and in your willingness to make mistakes.</i></p>
                            <h3>Practical ways to make English part of your life:</h3>
                            <ul class="xb-list list-unstyled mb-0">
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Think in English</li>
                                <p>Label everyday items, write your to-do list in English, or talk to yourself out loud — narrate what you’re doing!</p>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Immerse through media</li>
                                <p>Watch shows, listen to podcasts, or follow YouTubers in English. Start with subtitles, then try without. Repeat phrases and practice pronunciation.</p>
                                <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Be social in English</li>
                                <p>Chat with classmates or staff, join language meetups, or switch your phone and apps to English — even 10 minutes a day makes a difference.</p>
                                 <li><span><img src="assets/img/icon/check-2.svg" alt=""></span>Mistakes are progress</li>
                                 <p>Every error is a step forward. Be bold, be brave, and don’t hold back. Confidence grows with use.</p>
                            </ul>
                       
                        
                        </div>

                    </div>
                            <div class="hero-btns-news mt-30">
            <div class="btns ul_li_center heading">
                <h2 style="color: #fff;">Challenge for the Month</h2>      
            </div>
           </div>
                    <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25 ">
                            <div class="course-meta mt-none-30 ul_li mb-10">
                            
                            </div>
                       
                            <p><strong>Choose one everyday activity to do entirely in English — </strong> journaling, grocery shopping, texting a friend, or even your internal thoughts. </p>
                       <p><i>Stick with it for a week and see how your fluency shifts!</i></p>
                           
                       </div>

                    </div>

            </div>


        </section>
        
        


    </main>
    @endsection