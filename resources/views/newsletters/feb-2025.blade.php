@extends('layouts.app')

@push('page-css')
	<style>
		.highlight_color {
			color: #BB004F;
		}
	</style>
@endpush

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
					<h3 class="breadcrumb__title_sub" style="color: #fff;">MONTHLY</h3>
					<h2 class="breadcrumb__title">NEWSLETTER</h2>
					<!-- <p class="breadcrumb__desc">We are eager to give you the best education</p> -->
				</div>
			</div>

		</section>

		<div class="hero-btns">
			<div class="btns ul_li_center">
				<h2 style="color: #fff;">FEBRUARY 2025</h2>
			</div>
		</div>
		<!-- breadcrumb end -->

		<section class="tution-fees pt-20 pb-120">
			<div class="container">

				<!-- First Section -->
				<div class="row align-items-center">
					<div class="col-lg-12 col-md-12 mt-30">
						<div class="course-single-content mt-25">
							<div class="course-meta mt-none-30 ul_li mb-10">

							</div>
							<!-- <h2>Dear Students,</h2> -->
							<p>
                                Welcome to the very first edition of the Ascencia Malta Newsletter!🎉 This is your go-to spot to relive the amazing moments from last month, stay in the loop about upcoming events, and celebrate all the fantastic milestones you achieve as a student community.
                            </p>
                            <p>
                                We may be watching from the sidelines of your academic journey, and yes, we know some of us might seem a little strict at times (we see you thinking it! 😆) but trust us—our one and only goal is to see you <strong>succeed!</strong>
                            </p>
							<p>
								A big shoutout to our <strong>January 2025 intake at the Business School</strong> — your adventure has officially begun! 🚀 To all our new and returning students, the entire <strong>Ascencia Team</strong> is cheering you on as you dive into this semester. With the guidance of your amazing lecturers and academic team, we have no doubt that <strong>you can go far!</strong> But don’t just take our word for it—let’s take inspiration from Dr. Lawrence Gonzi, the former Prime Minister of Malta, who recently visited our school and shared these wise words:
							</p>
							<p class="fst-italic">
								"Focus on your studies, enjoy yourselves, make it a wonderful experience. Be encouraged, because eventually, you will be able to translate all of that into a career that will be successful for all of you."
							</p>
							<p>
								Let’s carry that encouragement with us! And remember, if things ever feel a little overwhelming, <strong>we’ve all been there before</strong> — and we’re here to support you every step of the way.
							</p>
							<p>
								Wishing you all a <strong>wonderful and love—filled February!</strong>❤️
							</p>

							<p><strong>
								To new milestones & memories!
							</strong></p>
							<p><strong>
								Ascencia Team
							</strong></p>

						</div>
					</div>
                    
				</div>
				<!-- First Section End -->
				
				<!-- Second Section -->
				<div class="hero-btns-news mt-20">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">What to expect in this Newsletter?</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25 heading-flexibility">
					<h3 class="highlight_color heading-mob">1. Student Highlights</h3>
					<img src="/assets/img/news-letters/feb-2025/Estefania.jpg" alt="International student Estefania from Mexico studying at Ascencia Malta" class="newsletter-img-left">
					
					<h3 class="highlight_color heading-web">1. Student Highlights</h3>
					<p>
						With many of our students making the exciting leap from <strong>English School to Business School</strong> this intake, we want to take a moment to <strong>celebrate</strong> one incredible student who has shown courage, determination, and a whole lot of hard work! 🌟
					</p>
					<p>
						She faced her fears, embraced the learning journey (mistakes and all!), and proved that every challenge is just a stepping stone to success. And guess what? She <strong>aced</strong> her English Progress Test and is now kicking off her <strong>Master’s in International Management!</strong>🎓👏
					</p>
					<p>
						Now, here’s a fun question for you—Estefania comes from a country famous for its <strong>vibrant Mariachi music, mouthwatering tacos, and legendary tequila</strong>(among many other amazing traditions!). Any guesses? 🤔🎶🌮
					</p>
					<p>
						<strong>That’s right—Mexico!</strong> Estefania travelled all the way from Mexico to Malta to chase her dreams, and we are beyond proud to be part of her journey!💙
					</p>
                </div>
                <div class="newsletter-content course-single-content mt-25 heading-flexibility">
					<h3 class="highlight_color heading-mob">2. Staff Spotlight</h3>
                    <img src="/assets/img/news-letters/feb-2025/Laura 2.webp" alt="Laura, Academic Admin Coordinator at Ascencia Malta, supporting international students and academic administration" class="newsletter-img">
					<h3 class="highlight_color heading-web">2. Staff Spotlight</h3>
					<p>
						With the start of the <strong>January intake</strong>, a lot of work has gone on in the background. Liaising with lecturers for the best times to deliver the lessons, coordinating with the English School for classroom allocation and placing students in their classes, while avoiding timetable clashes, are a few of the challenges our newly-appointed <strong>Academic Admin Coordinator, Laura,</strong> has had to face!
					</p>
					<p>
						Hailing from Colombia, Laura has been part of the Ascencia family for two years now. With her calm demeanour and pleasant smile, Laura has managed to capture the hearts of all her colleagues. Observing her with students and agents as well, one can see the passion she puts into her job! She may not always have it easy, yet her determination prevails, making her a key player in the success of our school.
					</p>
					<p>
						She proudly and diligently represented Ascencia Malta in Bogota last December, and we couldn’t be more honoured to have her as part of our team!! Keep up the amazing work Laura! We value your contribution every day!
					</p>
                </div>
                
				<div class="row align-items-center mt-30">
                    <div class="col-xl-12 col-lg-12">
                        <div class="course-single-content">
                            <!-- <div class="course-meta mt-none-30 ul_li mb-10">

                            </div> -->
                            <h3 class="highlight_color">3. January and February Highlights</h3>
							<p><strong>
								Kicking Off the New Year with Inspiring Guests! 
							</strong></p>
                            <p>
								The new year started with a bang as we rolled out the red carpet for some truly distinguished local figures! Not only did they tour our premises, but they also shared golden nuggets of wisdom from their incredible careers proving that learning never stops!
							</p>

                        </div>
                    </div>
                </div>

				<div class="row align-items-center mt-30">
					<div class="col-12">

						<div class="row">
							<div class="col-xl-6 col-lg-6">
								<div class="tution-fees-image mb-10">
									<img src="/assets/img/news-letters/feb-2025/Dr Lawrence Gonzi.webp" alt="Dr. Lawrence Gonzi, former Prime Minister of Malta, speaking at Ascencia Malta's January student leadership event">
								</div>
							</div>
							<div class="col-xl-6 col-lg-6">
								<div class="tution-fees-image mb-10">
									<img src="/assets/img/news-letters/feb-2025/Evarist Bartolo.jpg" alt="Evarist Bartolo, former Minister of Education, visiting Ascencia Malta to inspire international students">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-xl-6 col-lg-6 pt-20">
								<div class="course-single-content">
									<p>
										<strong><span class="highlight_color">Dr. Lawrence Gonzi,</span> former Prime Minister of Malta,</strong> gave our students a fascinating glimpse into the world of leadership and decision-making. Whether you're running a country or choosing a career path, making smart decisions is a skill that lasts a lifetime!
									</p>

								</div>
							</div>
							<div class="col-xl-6 col-lg-6 pt-20">
								<div class="course-single-content">
									<p>
										<strong><span class="highlight_color">Evarist Bartolo,</span> former Minister of Education,</strong> highlighted the power of professional development and lifelong learning. Drawing from his political journey, he emphasized how education and the workplace go hand in hand.
									</p>

								</div>
							</div>
						</div>

					</div>
					
					<div class="col-12">

						<div class="row">
							<div class="col-xl-6 col-lg-6">
								<div class="tution-fees-image text-start mb-10">
									<img src="/assets/img/news-letters/feb-2025/Dr George Vella.jpg" alt="Dr. George Vella, former President of Malta, attending an educational guest session at Ascencia Malta">
								</div>
							</div>
							<div class="col-xl-6 col-lg-6 mb-10">
								<div class="tution-fees-image text-end">
									<img src="/assets/img/news-letters/feb-2025/Keith (1) (2).jpg" alt="Keith Demicoli, Maltese journalist and broadcaster, sharing career insights with Ascencia Malta students">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-xl-6 col-lg-6 pt-20">
								<div class="course-single-content">
									<p>
										<strong><span class="highlight_color">Dr. George Vella,</span> former President of Malta,</strong> shared insights from both his medical and political careers, stressing the importance of always being prepared—no matter what profession you choose.
									</p>

								</div>
							</div>
							<div class="col-xl-6 col-lg-6 pt-20">
								<div class="course-single-content">
									<p>
										<strong><span class="highlight_color">Keith Demicoli,</span> a well-known local journalist,</strong> captivated students with his personal career journey, including his bold decision to leave public broadcasting. His story reminded us all of the importance of following your passion and embracing change.
									</p>

								</div>
							</div>
						</div>

					</div>
                </div>

				<div class="row align-items-center">
                    <div class="col-xl-12 col-lg-12">
                        <div class="course-single-content">
							<p>
								Despite their different career paths, all our esteemed guests echoed the same powerful message: <strong>education is a lifelong journey.</strong> Staying open to learning allows us to grow, adapt, and thrive—both personally and professionally!
							</p>
							<p><strong>
								What an incredible way to start the year!
							</strong></p>
							<p class="fst-italic">
								We don’t stop there! As February started, we continued to celebrate milestones with our students!
							</p>

                        </div>
                    </div>
                </div>
				<!-- Second Section End -->

				<!-- Third Section -->

				<!-- TITLE + TEXT -->
				<div class="row mt-4">
					<div class="col-12">
						<div class="course-single-content">
							<h3 class="highlight_color">4. Events</h3>

							<p><strong>7th February 2025: Graduation Day!</strong></p>
							<p>
								Sai and Manasa, who came all the way from India, achieved a Postgraduate Diploma in Human Resource Management! On the other hand, Kartik, who also comes from the exotic country of India, is our first ever student to achieve an Undergraduate Certificate in Business English! To say that we are proud is an understatement! We wish all three students all the success they deserve and look forward to hearing of more of their achievements in their next chapter.
							</p>
						</div>
					</div>
				</div>

				<!-- 2 IMAGES -->
				<div class="row g-3 mt-2">
					<div class="col-12 col-md-6">
						<div class="tution-fees-image">
							<img src="/assets/img/news-letters/feb-2025/Graduation 1.JPG" class="img-fluid" alt="Ascencia Malta graduation ceremony celebrating international students earning diploma and certificate qualifications">
						</div>
					</div>
					<div class="col-12 col-md-6">
						<div class="tution-fees-image">
							<img src="/assets/img/news-letters/feb-2025/Graduation 2.JPG" class="img-fluid" alt="International graduates celebrating Graduation Day at Ascencia Malta with caps in the air">
						</div>
					</div>
				</div>

				<!-- TEXT -->
				<div class="row mt-4">
					<div class="col-12">
						<div class="course-single-content">
							<p><strong>18th February 2025: Orientation Day!</strong></p>
							<p>
								Being a student isn’t just about hitting the books—it comes with its fair share of responsibilities too! That’s why Orientation Day at Ascencia Malta is such a big deal. It’s the perfect chance for new students to get the inside scoop on what student life is all about. From important guidelines to essential procedures, everything is laid out to ensure a smooth and safe journey through your studies. Think of it as your ultimate crash course in student life—minus the exams!
							</p>
						</div>
					</div>
				</div>

				<!-- 3 IMAGES -->
				<div class="row g-3 mt-2">
					<div class="col-12 col-md-4">
						<div class="tution-fees-image">
							<img src="/assets/img/news-letters/feb-2025/Orientation 3.webp" class="img-fluid" alt="New international students networking during Orientation Day at Ascencia Malta">
						</div>
					</div>
					<div class="col-12 col-md-4">
						<div class="tution-fees-image">
							<img src="/assets/img/news-letters/feb-2025/Orientation 1.PNG" class="img-fluid" alt="Students attending the Ascencia Malta Orientation Day classroom introduction session">
						</div>
					</div>
					<div class="col-12 col-md-4">
						<div class="tution-fees-image">
							<img src="/assets/img/news-letters/feb-2025/Orientation 2.webp" class="img-fluid" alt="Ascencia Malta staff welcoming new international students with orientation gifts and refreshments">
						</div>
					</div>
				</div>

				<!-- TEXT -->
				<div class="row mt-4">
					<div class="col-12">
						<div class="course-single-content">
							<p class="highlight_color"><strong>Some other activities to expect this month are:</strong></p>

							<p>
								<strong>20th February – Football</strong>
								<span class="fst-italic d-block d-md-inline">(yes!! We have an awesome football team)</span>
							</p>

							<p>
								<strong>28th February – Welcome Party & Aperitivo Night</strong>
								<span class="fst-italic d-block d-md-inline">(because being a student also means having fun at times!)</span>
							</p>

							<p>
								Don’t forget to subscribe to our WhatsApp channel, where more updates are given regularly!
							</p>
						</div>
					</div>
				</div>

				<!-- FINAL IMAGES -->
				<div class="row g-3 mt-2">
					<div class="col-12 col-md-6 text-center text-md-start">
						<div class="tution-fees-image">
							<img src="/assets/img/news-letters/feb-2025/Football Team.webp" class="img-fluid" alt="Ascencia Malta international student football team participating in the AVC ELT Cup tournament">
						</div>
					</div>
					<div class="col-12 col-md-6 text-center text-md-end">
						<div class="tution-fees-image">
							<img src="/assets/img/news-letters/feb-2025/Football 2.webp" class="img-fluid" alt="International students representing Ascencia Malta during a friendly football match in Malta">
						</div>
					</div>
				</div>

				<!-- Third Section End -->

				<!-- Fourth Section -->
				 <div class="row align-items-center mt-30">
                    <div class="col-xl-12 col-lg-12">
                        <div class="course-single-content">
							<h3 class="highlight_color">5. Study Tip!</h3>
                        </div>
                    </div>
                </div>
				<div class="newsletter-content course-single-content mt-25">
					
					<img src="/assets/img/news-letters/feb-2025/Study-Tip.webp" alt="Pomodoro Technique timer on a study desk promoting effective time management and student productivity" class="newsletter-img-left" style="max-width: 300px;">
					<p>
						For all our students, here is a study tip for you:
					</p>
					<p><strong>
						The Pomodoro Technique 
					</strong></p>
					<p>
						Struggling to stay focused? Try the <strong>Pomodoro Technique</strong>! Study for <strong>25 minutes,</strong> then take a <strong>5-minute break.</strong> Repeat this cycle four times, then enjoy a longer break.
					</p>
					<p>
						This method helps improve concentration and prevents burnout—perfect for tackling assignments and exam prep! 
					</p>
                </div>
				<!-- Fourth Section End -->

			</div>
		</section>

	</main>
</div>
@endsection