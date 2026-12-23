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
					<h3 class="breadcrumb__title_sub" style="color: #fff;">MONTHLY</h3>
					<h2 class="breadcrumb__title">NEWSLETTER</h2>
					<!-- <p class="breadcrumb__desc">We are eager to give you the best education</p> -->
				</div>
			</div>

		</section>

		<div class="hero-btns">
			<div class="btns ul_li_center">
				<h2 style="color: #fff;">FEBRUARY 2026</h2>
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
								Just as we were winding down from the Christmas and New Year celebrations, February came along and brought with it more festivities.
							</p>
							<p>
								We had our first bridge holiday on the 9th February as we celebrated the Feast of St. Paul’s shipwreck on Tuesday 10th February. Why do the Maltese celebrate this day? Scholars say that Paul, the Apostle was shipwrecked on the island around AD 60, while he was being transported to Rome as a prisoner. Paul’s ship was caught in a violent storm in the Mediterranean and after approximately two weeks adrift, the vessel ran aground on Malta, where Paul and other survivors remained for about three months. During this time, Paul converted the pagan Maltese to Catholicism. Today, St Paul is recognised as the Patron Saint of Malta. In addition to the national feast celebrated in his honour, both the village of St Paul’s Bay and St Paul’s Islands are named after him, reflecting his enduring significance in Maltese history and tradition.
							</p>
							<p>
								February is also synonymous with love. The lead up to the 14th February is characterised by hearts, chocolates, imagery of Cupid and his arrow – all symbols of love. While the traditional idea of Valentine’s Day is to celebrate couples, we have seen a modern twist to this day – Galentine’s – where friends celebrate their love for each other. For, if we think about it, love is not just for couples – it comes in many forms and should be celebrated equally. However, you don’t have to be in love to celebrate the 14th February because St Valentine is also the patron saint of those who experience mental health challenges. The day can therefore also serve as a meaningful reminder to extend care and compassion not only to others, but to yourself as well.
							</p>

						</div>
					</div>
				</div>

				<div class="row align-items-center">

					<div class="col-xl-6 col-lg-6">
						<div class="tution-fees-image text-center">
							<img src="/assets/img/news-letters/feb-2026/1.2.webp" alt="St. Paul's Islands">
						</div>
					</div>

					<div class="col-xl-6  col-lg-6 ">
						<div class="tution-fees-image text-start">
							<img src="/assets/img/news-letters/feb-2026/2.1.webp" alt="St. Paul's Shipwreck">
						</div>
					</div>

				</div>

				<div class="newsletter-content course-single-content mt-25">
					<img src="/assets/img/news-letters/feb-2026/3-artguru.webp" alt=" Valentine’s Day" class="newsletter-img">
					<!-- <h2>Dear Students,</h2> -->
					<p>
						Carnival also came with a bang and kicked off on Valentine’s Day, until Tuesday 17th February. The capital city was adorned in the brightest colours one can imagine. Carnival-goers braved the windy weather (which has been a permanent presence this month) and enjoyed the dancing and vibrancy that this weekend brings with it. We hope that those of you who are in Malta took some time to join the fun! There might have been some more adventurous students who took to the Nadur carnival which is a more daring take on Carnival - featuring lots of political satire in the costumes chosen! Either way, we hope that the island has managed to transmit its fantastically - bright vibes!
					</p>
					<p>
						Throughout these celebrations, our January cohort has been busy settling into their lectures and into their new life as students in Malta. Their curiosity and thirst for knowledge have been palpable throughout the school.
					</p>
					<p>
						We are excited to see them shine in the coming months!
					</p>
					<p><strong>
						To more memories and milestones! 
					</strong></p>
					<p><strong>
						Ascencia Team
					</strong></p>
				</div>
				

				{{--
				<div class="row align-items-center">
					<div class="col-12 mt-30">
						<div class="course-single-content mt-25">
							<div class="course-meta mt-none-30 ul_li mb-10">

							</div>
							<!-- <h2>Dear Students,</h2> -->
							<p>
								Carnival also came with a bang and kicked off on Valentine’s Day, until Tuesday 17th February. The capital city was adorned in the brightest colours one can imagine. Carnival-goers braved the windy weather (which has been a permanent presence this month) and enjoyed the dancing and vibrancy that this weekend brings with it. We hope that those of you who are in Malta took some time to join the fun! There might have been some more adventurous students who took to the Nadur carnival which is a more daring take on Carnival - featuring lots of political satire in the costumes chosen! Either way, we hope that the island has managed to transmit its fantastically - bright vibes!
							</p>
							<p>
								Throughout these celebrations, our January cohort has been busy settling into their lectures and into their new life as students in Malta. Their curiosity and thirst for knowledge have been palpable throughout the school.
							</p>
							<p>
								We are excited to see them shine in the coming months!
							</p>
							<p><strong>
								To more memories and milestones! 
							</strong></p>
							<p><strong>
								Ascencia Team
							</strong></p>

						</div>

					</div>

				</div>
				--}}
				
				{{--
				<div class="row ">
					<div class="col-lg-7 ">
						<div class="course-single-content mt-25">
							<div class="course-meta mt-none-30 ul_li mb-10">

							</div>
							<!-- <h2>Dear Students,</h2> -->
							<p>
								Carnival also came with a bang and kicked off on Valentine’s Day, until Tuesday 17th February. The capital city was adorned in the brightest colours one can imagine. Carnival-goers braved the windy weather (which has been a permanent presence this month) and enjoyed the dancing and vibrancy that this weekend brings with it. We hope that those of you who are in Malta took some time to join the fun! There might have been some more adventurous students who took to the Nadur carnival which is a more daring take on Carnival - featuring lots of political satire in the costumes chosen! Either way, we hope that the island has managed to transmit its fantastically - bright vibes!
							</p>
							<p>
								Throughout these celebrations, our January cohort has been busy settling into their lectures and into their new life as students in Malta. Their curiosity and thirst for knowledge have been palpable throughout the school.
							</p>
							<p>
								We are excited to see them shine in the coming months!
							</p>

							<p><strong>
								To more memories and milestones! 
							</strong></p>
							<p><strong>
								Ascencia Team
							</strong></p>

						</div>

					</div>

					<div class="col-xl-5 col-lg-6 ">
						<div class=" text-center">
							<img src="/assets/img/news-letters/feb-2026/3-artguru.webp" alt="">
						</div>
					</div>

				</div>
				--}}
				<!-- First Section End -->

				<!-- Second Section -->
				<div class="hero-btns-news mt-30">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Student Spotlight - Joaquim Baptista</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
					<!-- <h2>Dear Students,</h2> -->
					<img src="/assets/img/news-letters/feb-2026/4.webp" alt="Student Spotlight - Joaquim Baptista" class="newsletter-img">
					<p>
						This month we are shining the spotlight on one of our students who has travelled all the way from Angola to improve his English – Joaquim.
					</p>
					<p>
						Joaquim is here with two of his colleagues, following a three-month General English course. His teacher Francesca had nothing but words of praise for him as a student, describing him as ‘punctual, highly attentive throughout the whole lesson and consistently motivated’. These are top-of-the-range ingredients for the ideal student recipe. Joaquim actively participates in the class discussions but above all, he is also very supportive of his classmates, always ready to step in to help.
					</p>
					<p>
						So, let’s all take example from Joaquim – a supportive class environment is a joint effort between the teachers and the students. This makes learning more collaborative and fun!
					</p>
					<p>
						Well done, Joaquim, for setting the right example – we wish you all the best in this academic journey!
					</p>
					
                </div>
				<!-- Second Section End -->

				<!-- Third Section -->
				<div class="hero-btns-news mt-20 mb-30">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Staff Spotlight - Thanya Tammarak</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
					<!-- <h2>Dear Students,</h2> -->
					<img src="/assets/img/news-letters/feb-2026/5.webp" alt="Staff Spotlight - Thanya Tammarak" class="newsletter-img">
					<p>
						One of the first smiles to greet you when you walk into school is that of Thanya. Hailing all the way from Thailand, Thanya’s calm demeanour guides students through one of the most gruelling processes they have to face – obtaining or renewing their Temporary Residence Permit. Thanya has been in Malta for quite some time, and having braved the visa system herself, she now uses the knowledge she gained, to help the students navigate the documents set by Identita’.
					</p>
					<p>
						She is also pretty tech-savvy, so when she is not busy answering student at the front desk, you will find her coming up with a new format in which to present information students are required to know, or preparing the timetable projections, making life easier for the students.
					</p>
					<p>
						Among colleagues, Thanya is known to be steadfast and tenacious. She is linguistically – gifted: speaking English, Chinese, Spanish, Tagalog as well as her mother-tongue, Thai. Her quirky food choices of boiled vegetables at 9am also make her all that extra special😊
					</p>
					<p>
						We are so happy to call you a teammate, dear Thanya! Thank you for your sterling work and the passion you bring to Ascencia Malta!
					</p>
                </div>
				<!-- Third Section End -->

				<!-- Fourth Section -->
				<div class="hero-btns-news mt-20 mb-25">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Exciting News!</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
                            <!-- <h2>Dear Students,</h2> -->
					<img src="/assets/img/news-letters/feb-2026/6.webp" alt="Exciting News!" class="newsletter-img">
					<p>
						It is with great pleasure that Ascencia Malta would like to introduce the first Student Council. Joseph Akintola, Gabriel Okoronkwo, Miniar Mediouni and Lokesh Bisht were elected by the students, to be their representatives. Their aim is to bridge the gap between the student body and the institution, while building and strengthening the student community and culture. We look forward to working with the Student Council in the coming year.
					</p>      
                </div>
				<!-- Fourth Section End -->

				<!-- Fifth Section -->
				<div class="hero-btns-news mt-20 mb-20">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">World Day of Social Justice, 20th February</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
		
					<img src="/assets/img/news-letters/feb-2026/7.webp" alt="World Day of Social Justice, 20th February" class="newsletter-img-left">
                
					<!-- <h2>Dear Students,</h2> -->
					<p>
						On 20th February, Ascencia Malta proudly hosted a special event to mark the World Day of Social Justice, featuring Jason Deguara – General Workers’ Union President. It was an inspiring and impactful occasion, where our students engaged in meaningful discussions on equality, inclusion, dignity, and equal opportunities for all. We sincerely thank Jason Deguara for his availability, leadership, and valuable insights, which made this event truly memorable for everyone involved. The event reinforced our commitment to social justice and student empowerment, reminding us that awareness grows through dialogue and becomes action through engagement. 
					</p>

					<p><strong>
						📍 Ascencia Malta – Paris 
					</strong></p>
					<p class="text-grey">
						#SocialJustice #StudentImpact #AscenciaMalta #Leadership #Community
					</p>
                </div>
				<!-- Fifth Section End -->

				<!-- Sixth Section -->
				<div class="hero-btns-news mt-20 mb-20">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Learning Tip!</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
					<img src="/assets/img/news-letters/feb-2026/8.webp" alt="Learning Tip!" class="newsletter-img">
					<!-- <h2>Dear Students,</h2> -->
					<p>
						Effective learning is not about how long students study, but how strategically they use their time. Developing strong study habits early builds confidence, reduces stress, and leads to deeper understanding. Small, consistent actions often have the greatest impact on long-term success. This month, we are sharing a simple yet powerful strategy that students can implement immediately to strengthen retention and make their learning more sustainable.
					</p>

					<h4>
						The “2-Day Review Rule ”
					</h4>
					<p>
						One of the most powerful ways to strengthen understanding is simple: review new learning within 48 hours.
					</p>
					<p>
						After a lesson, take 10–15 minutes within the next two days to:
					</p>
						<ul class="xb-list list-unstyled mb-0">
						<li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Summarise key ideas in your own words </li>
						<li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Write three questions you could be asked about the topic </li>
						<li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Complete two practice problems without notes </li>
						<li><span><img src="/assets/img/icon/check-2.svg" alt=""></span>Teach the concept aloud as if explaining it to someone else</li>
					</ul>
					<p>
						This small habit significantly improves long-term retention and reduces last-minute revision stress. Learning isn’t about re-reading — it’s about retrieving.
					</p>
					<p>
						Consistency beats cramming. A short review today saves hours later!
					</p>
                            
                </div>
				<!-- Sixth Section End -->
			</div>
		</section>

	</main>
</div>
@endsection