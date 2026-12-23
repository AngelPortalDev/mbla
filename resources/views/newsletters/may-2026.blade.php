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
           <h2 style="color: #fff;">May 2026</h2>
            </div>
        </div>
        <!-- breadcrumb end -->

        <section class="tution-fees pt-20 pb-120">
            <div class="container">
                <div class="row align-items-center" style="justify-content: center;">
                    <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25 ">
                            <div class="course-meta mt-none-30 ul_li mb-10">
                            
                            </div>
                            <!-- <h2>Dear Students,</h2> -->
                            <p>As May settles in across Malta, the island is beginning to shift from the comfort and cosiness of home to the freshness of outdoor life. Longer days, warmer evenings, and the pull of the sea invite people to study, work, and unwind in open spaces - whether by the promenade, at a quiet cafe terrace, or simply with a notebook near the coast. Here are some places to visit when with breathtaking views and stunning displays of colour that will surely inspire you in one way or another:</p>               
                            <p><span><strong>Sunrise - East Side locations: </strong></span>Ta' Fra Ben in Bugibba, L'Ahrax tal-Mellieha, Sliema Promenade, Valletta, Xghajra or even Qala for those visiting Gozo</p>
                            <p><span><strong>Sunset - West Side locations: </strong>Golden Bay, Dingli Cliffs, Fomm ir-Rih, St Agatha's Tower(Red Tower) in Mellieha.</span></p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 mt-30">
                        <div class="tution-fees-image text-center">
                            <img src="/assets/img/news-letters/may-2026/sunrise.png" alt="Sunrise breaking through the Upper Barrakka in Valletta">
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 mt-30">
                        <div class="tution-fees-image text-center">
                            <img src="/assets/img/news-letters/may-2026/sunset.png" alt="Sunset from a natural window facing Dingli Cliffs">
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 mt-30">
                        <div class="tution-fees-image text-center">
                            <img src="/assets/img/news-letters/may-2026/goldan_bay.jpg" alt="Golden Bay Sunset">
                        </div>
                    </div>
                    <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25 ">
                            <p>For our April intake students, the exciting momentum of their journey is well underway. Lectures are in full swing, newly formed friendships are blooming and normality for our new cohort is kicking in.</p>
                            <p>It is a time to build routines, stay focused, and find balance between productivity and wellbeing. Progress happens gradually - through small, consistent steps. This month, we encourage all our students to embrace the energy of new beginnings, stay motivated, and remember that success grows strongest when focus is paired with rest, purpose, and a little sunshine by the sea!</p>
                            <p>To more memories and milestones</p>
                            <p><strong>The Ascencia Team</strong></p>
                        </div>
                    </div>
                </div>  

                <div class="hero-btns-news mt-30">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Staff Spotlight for May: Mariyana Ivanova</h2>
                    </div>
                </div>
            
                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/news-letters/may-2026/mariyana.png" alt="Staff Spotlight for May: Mariyana Ivanova" class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <p>This month we shine a Spotlight on the one and only Mariyana!</p>
                    <p>Mariyana plays a very important role in our company: one that is highly respected, highly needed, and honestly... slightly feared when the floor is wet. One look from her and suddenly everyone remembers how to walk around the signs properly!</p>
                    <p>For almost two years, Mariyana has been part of our extended multi-cultural family as our amasing housekeeper. What many of you may not know is that she is a true early bird, starting her day at around 4am every single morning. By the time most of us arrive at the office, still half asleep with a coffee in hand, Mariyana has probably already cleaned the entire school and made sure everything is spotless.</p>
                    <p>That is why you always see her moving around like a little tsunami; fast, efficient, and everywhere at once!</p>
                    <p>Thank you, Mariyana, for keeping us all in check and for making our workplace such a welcoming, clean, and comfortable environment every single day. Your hard work never goes unnoticed, and we appreciate you more than words can say.</p>
                </div>

                <div class="hero-btns-news">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Student Spotlight</h2>
                    </div>
                </div>
                
                <!-- sec-web -->
                <!-- <div class="row align-items-center mt-30 sec-web">
					<div class="col-12">

						<div class="row">
							<div class="col-xl-6 col-lg-6">
								<div class="tution-fees-image mb-10">
									<img src="/assets/img/news-letters/may-2026/1.jpg" alt="">
								</div>
							</div>
							<div class="col-xl-6 col-lg-6">
								<div class="tution-fees-image mb-10">
									<img src="/assets/img/news-letters/may-2026/2.png" alt="">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-xl-6 col-lg-6 pt-20">
								<div class="course-single-content">
									<p>
										In this edition, we are shining our spotlight on a group of students who have proved that hard work pays off – our May 2026 Graduates!
									</p>

								</div>
							</div>
							<div class="col-xl-6 col-lg-6 pt-20">
								<div class="course-single-content">
									<p>
                                        Friday 8th May 2026 will remain imprinted in the heart of our 29 graduates – a day where all the sacrifices they made culminated into that moment of achievement! As we, the staff at Ascencia Malta looked on with pride, it reminded us why we are all passionate about our jobs. We jump hurdles with our students – from visa processes to daily living – for this precise moment - witnessing them reach their goals!
									</p>

								</div>
							</div>
						</div>

					</div>
				
                </div> -->
                
                <!-- sec-mob -->
                <div class="newsletter-content course-single-content mt-25">
                    <p style="margin-bottom: 30px;">
                        In this edition, we are shining our spotlight on a group of students who have proved that hard work pays off – our May 2026 Graduates!
                    </p>

                    <div class="newsletter-images">
                        <img src="/assets/img/news-letters/may-2026/1.jpg" alt="Graduates posing with certificates at Ascencia Malta graduation ceremony" class="newsletter-img1">
                        <img src="/assets/img/news-letters/may-2026/2.png" alt="Students celebrating graduation by throwing caps in the air at Ascencia Malta" class="newsletter-img1">
                    </div>
                </div>
                <!-- sec-mob --> 
                <div class="newsletter-content course-single-content mt-25">
                    <p>Friday 8th May 2026 will remain imprinted in the heart of our 29 graduates – a day where all the sacrifices they made culminated into that moment of achievement! As we, the staff at Ascencia Malta looked on with pride, it reminded us why we are all passionate about our jobs. We jump hurdles with our students – from visa processes to daily living – for this precise moment - witnessing them reach their goals!</p>
                </div>

                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/news-letters/may-2026/7.1.jpg" alt="Dr Tess Giordmaina" class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <div class="speech-cont">
                        <p>In her speech, Dr Tess Giordmaina applauded the courage that all the students demonstrated, from the moment they chose to leave their comfort zone - families, friends and country - to pursue their dreams of studying abroad!</p>
                        <p>Dr Gianluca Abela encouraged the new graduates to step into the world with both curiosity and kindness. He reminded them moments of failure are an inevitable part of their journey, and when they arise, they should reflect back on the courage it took to try in the first place.</p>
                    </div>
                </div>

                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/news-letters/may-2026/8.1.jpg" alt="Yasmine Belhadi" class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <p>Lastly, but not least, Yasmine Belhadi, who was chosen as the Student Representative, highlighted the challenges all students face when leaving their home country and trying to navigate their new life in Malta. The bond that they create, supporting each other in the difficult moments and celebrating their successes together.</p>
                    <p>As each student went up on stage, retrieving their certificates, in front of friends and family, there was a resonating atmosphere of relief, gratitude and well-deserved excitement.</p>

                    <p>To the graduating class of May 2026: we are incredibly proud of you and wish you all the very best in your next chapter. As we always remind you, know that we will continue to cheer you on and you will forever be part of the Ascencia Malta family.</p>
                </div>
            


                <div class="hero-btns-news mt-20 mb-20" style="margin-bottom: 0;">
                    <div class="btns ul_li_center heading"> 
                        <h2 style="color: #fff;">EXCITING NEWS:</h2>
                    </div>
                </div>
                <div class="hero-btns-news mt-20 mb-20" style="margin-top: 0; background-color: #96081B;">
                    <div class="btns ul_li_center heading"> 
                        <h2 style="color: #fff; font-size: 28px;">Introducing E-Ascencia: Our new Digital Campus</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
		
					<img src="/assets/img/news-letters/may-2026/9.png" alt="Introducing E-Ascencia: Our new Digital Campus" class="newsletter-img-left">
                
					<!-- <h2>Dear Students,</h2> -->
					<p>
						Flexible learning, internationally recognised qualifications, and career-focused skills — all in one innovative platform. We are excited to announce the launch of E-Ascencia, the new Digital Campus of Ascencia Malta!
					</p>
                    <p>E-Ascencia was created to provide students and professionals with a modern, accessible, and internationally oriented learning experience. Through a 100% online environment, learners can study from anywhere in the world while benefiting from structured academic programmes, professional mentoring, and high educational standards.</p>

                    <p>One of the key strengths of E-Ascencia is its collaboration with ATHE (Awards for Training and Higher Education), a UK awarding body regulated by Ofqual. This means that the qualifications offered through the Digital Campus follow internationally recognised academic standards and can be easily mapped to the European Qualification Frameworks.</p>
                    <p>Unlike many online learning platforms that focus on short courses or participation certificates, E-Ascencia delivers regulated and quality-assured qualifications designed to support both academic progression and professional development. Students are not only learning new skills — they are building qualifications with real international value.</p>
                    <p>The Digital Campus is organised into two main faculties:</p>

                    <ul style="margin-left: 30px;">
                        <li>Faculty of Business and Management</li>
                        <li>Faculty of Health and Social Care</li>
                    </ul> <br />
                    <p>Offering programmes in areas such as:</p>
                    <div style="display: flex; gap: 50px; margin-left: 30px;">
                        <ul>
                            <li>Project Management</li>
                            <li>Strategic Management</li>
                            <li>Marketing</li>
                            <li>Managing People</li>
                        </ul>
                        <ul>
                            <li>Healthcare Management</li>
                            <li>Finance</li>
                            <li>International Management</li>
                        </ul>
                    </div>
                    <br />
                    <p>All programmes are delivered in a flexible self-paced format, allowing students to balance their studies with work, internships, and personal commitments. Learners also benefit from guided modules, digital resources, assignment-based assessments, and ongoing support from e-mentors throughout their academic journey.</p>
                    <br/> <p>With the launch of E-Ascencia, our school is taking an important step toward the future of education — combining innovation, flexibility, and academic excellence in a truly global learning environment.</p>
                    <p>The future of learning is digital - and it starts here. <a href="https://www.eascencia.mt/" target="_blank">www.eascencia.mt</a></p>
                </div>
        


                <div class="hero-btns-news mt-30">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Study Technique of the Month: The Focused 50-10 Method</h2>
                    </div>
                </div>
        
                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/news-letters/may-2026/10.jpg" alt="Study Technique of the Month: The Focused 50-10 Method" class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <p>Study techniques vary depending on one’s learning style or task at hand. For those learners who find study methods, like the Pomodoro technique, too short or disruptive, here is an alternative style of learning—the Focused 50-10 method. This style of learning suits students who prefer deeper, sustained concentration on a single task rather than rapid switches between short bursts of work.</p>
                    <p><strong>How the Focused 50-10 Method works</strong></p><br />
                    <p><b>1. Choose one clear task.</b></p>
                    <p>Decide in advance what you will work on: for example, drafting an essay, reading a text and answering questions, or revising a specific lesson. This helps you stay focused, and reduces the urge to switch between topics.</p>
                    <p><b>2. Work for 50 minutes with full focus.</b></p>
                    <p>Turn off notifications and commit to working only on that task. Use this time to read deeply, write without constant editing, or solve problems without distractions. If your mind wanders, gently bring it back without stopping the timer.</p>
                    <p><b>3. Take a 10 minute break.</b></p>
                    <p>After 50 minutes, step away from your desk. Stand up, stretch, walk around, or step outside if possible. Avoid screens during this break so your brain can truly reset. Use this time to relax, not to start a new task.</p>
                    <p><b>4. Repeat 2-3 cycles, then rest longer.</b></p>
                    <p>After 2–3 rounds of 50-10, take a longer 20–30 minute break. This structure keeps your energy and focus steady over several hours of study, helping you stay productive without feeling overwhelmed.</p>
                    <p>By adjusting the rhythm to longer, more thoughtful blocks, the Focused 50-10 method becomes a powerful tool for learners who want to go deeper into their work while still protecting their concentration and well being.</p>
                </div>

            </div>

        </section>
        
        


    </main>
    @endsection