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
				<h2 style="color: #fff;">JULY 2025</h2>
			</div>
		</div>
		<!-- breadcrumb end -->

		<section class="tution-fees pt-20 pb-120">
			<div class="container">

				<!-- First Section -->
				<div class="newsletter-content course-single-content mt-25">
					<img src="/assets/img/news-letters/jul-2025/village festa 2.2.webp" alt="Malta village festa celebration with illuminated church, fireworks display, large crowd, and traditional summer festival atmosphere in Mediterranean Europe" class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <p>
                        For those who have just arrived - Welcome to Malta — a country where the sun shines generously, the sea beckons year-round, and the air carries the scent of history and possibility. We are thrilled that you’ve chosen to embark on this life-changing academic journey with us.
                    </p>
                    <p>
                        The Maltese summer is in full swing, so if you’re wondering whether it’s just you or if the island really does feel like a giant, sun-baked stone in the Mediterranean... it's not just you! You have experienced your first Maltese heatwave — and yes, hydration is your best friend! Consider this your unofficial rite of passage!! ⛱️
                    </p>
                    <p>
                        To those completing the Spring semester — congratulations on reaching this important milestone. In the span of just a few months, you’ve adapted to a new academic environment, engaged with a different culture, and steadily built the foundations for your next academic step. Your effort and perseverance have not gone unnoticed, and we commend you for the progress you've made.
                    </p>
                    <p>
                        As you settle into your routine, we encourage you to explore the vibrant cultural rhythms that make island life in Malta truly unique. One of the most beloved traditions during the summer months is the village festa — a lively celebration held in honour of each locality’s patron saint. These festas are an essential part of Maltese culture, complete with colourful street decorations, fireworks displays, marching bands, and community spirit in full force 🥳. Whether you're attending your first festa or simply observing from afar, it's a wonderful  opportunity to witness local culture in action and appreciate the strong sense of identity and tradition that defines the Maltese islands. 🏖️
                    </p>
                    <p><strong>
                        To new milestones & memories ✨
                    </strong></p>
                    <p><strong>
                        Ascencia Team
                    </strong></p>
				</div>

				<div class="row align-items-center">

					<div class="col-xl-6 col-lg-6">
						<div class="tution-fees-image">
							<img src="/assets/img/news-letters/jul-2025/Maltese-Village-Feast1.jpg" alt="Traditional Malta religious procession with saint statue, colourful street decorations, confetti, and vibrant festa celebration in historic Maltese streets" class="hello-newslet-img">
						</div>
					</div>

					<div class="col-xl-6  col-lg-6 ">
						<div class="tution-fees-image">
							<img src="/assets/img/news-letters/jul-2025/Local marching band.webp" alt="Maltese village festa live band performance with audience, cultural music event, decorated square, and community gathering during summer festival in Malta" class="hello-newslet-img">
						</div>
					</div>

				</div>
				<!-- First Section End -->

				<!-- Second Section -->
				<div class="hero-btns-news mt-20">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Farewell & Congratulations, Marlene!</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/news-letters/jul-2025/Marlene.webp" alt="Farewell & Congratulations, Marlene!" class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <p>
                        This month, we say goodbye to one of our <strong>English students, Marlene.</strong> She has been studying with us for the last three months.
                    </p>
                    <p>
                        Marlene came to Malta from Brazil more than a year ago. Her goal was to improve her English, and she has worked very hard to do that. In fact, her teacher even told her she needs  a little break! 😊
                    </p>
                    <p>
                        Marlene has shown great dedication, and even though she is very hard on herself, her English has improved a lot. We are all very proud of her progress—and we hope she is proud too!
                    </p>
                    <p>
                        Well done, Marlene! We are sad to say goodbye, but we know you will continue to move onwards and upwards.👍
                    </p>
                </div>
				<!-- Second Section End -->

                <!-- Third Section -->
				<div class="hero-btns-news mt-20">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Staff Spotlight - Maria Cachia</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
					
                    <img src="/assets/img/news-letters/jul-2025/Maria 2.jpg" alt="Ascencia Malta staff and students group photo with Maria Cachia, MBA lecturer in ESG and Change Management, showcasing international academic community and business education environment in Malta" class="newsletter-img-left">
                    <!-- <h2>Dear Students,</h2> -->
                    <p>
                        In today’s evolving business education landscape, <strong>Maria Cachia</strong> stands out as a committed MBA lecturer specialising in Environmental, Social, and Governance (ESG) principles and Change Management.
                    </p>
                    <p>
                        Her teaching blends theory with real-world application, equipping future leaders to navigate global challenges like climate resilience and ethical governance .
                    </p>
                </div>
                <div class="row align-items-center">
                    <div class="col-xl-7 col-lg-7">
                        <div class="course-single-content mt-25">
                            <div class="course-meta mt-none-30 ul_li mb-10">

                            </div>
                            <!-- <h2>Dear Students,</h2> -->
                            <p>
                                Maria’s pragmatic, case-based approach encourages students to critically explore the links between <strong>environmental responsibility, social impact, and strong governance.</strong> Her commitment to experiential learning is reflected in the site visits she organises to institutions such as the Mizzi Group, Malta Business Registry, and the National Audit Office. These visits offer students a first-hand look at how ESG and change initiatives are implemented in diverse sectors.
                            </p>
                            <p>
                                Beyond the classroom, Maria plays a pivotal role in building bridges between academia and industry, creating valuable opportunities for collaboration and career development. Her work ensures that graduates are not only knowledgeable, but also prepared to lead with integrity, insight, and purpose.
                            </p>
                            <p>
                                We thank Maria for her dedication to academic excellence and her impact on shaping responsible, forward-thinking business professionals. 🌟
                            </p>

                        </div>
                    </div>
					<div class="col-xl-5 col-lg-5">
                        <div class="tution-fees-image text-end">
                            <img src="/assets/img/news-letters/jul-2025/Maria 1.1.jpg" alt="Ascencia Malta students with Maria Cachia during educational industry visit, exploring ESG principles, business learning, and real-world professional experience in Malta">
                        </div>
                    </div>
                    
                </div>
				<!-- Third Section End -->

                <!-- Fourth Section -->
				<div class="hero-btns-news mt-20">
                    <div class="btns ul_li_center heading">
                        <h2 style="color: #fff;">Quick English Tip: British vs. American English</h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/news-letters/jul-2025/Flags of speech.webp" alt="Quick English Tip: British vs. American English" class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <p>
                        <strong>In Malta, we use British English,</strong> especially in education and formal writing. But you'll often see or hear <strong>American English</strong>, particularly in films, TV shows, and online content.
                    </p>
                    <p>
                        Here are some common differences to keep in mind:
                    </p>

                </div>
                            
                <div class="row mt-30">
                    <div class="col-xl-12 col-lg-12">
                        <p class="mb-10"><strong>
                            <img src="/assets/img/news-letters/jul-2025/Britain-Flag.png" alt="British"> British Spelling vs. <img src="/assets/img/news-letters/jul-2025/American-Flag.png" alt="American"> American Spelling
                        </strong></p>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="background-color:#4a4a2d !important; color:white !important;">British English</th>
                                        <th class="text-center" style="background-color:#4a4a2d !important; color:white !important;">American English</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Colour</td>
                                        <td>Color</td>
                                    </tr>
                                    <tr>
                                        <td>Organise</td>
                                        <td>Organize</td>
                                    </tr>
                                    <tr>
                                        <td>Centre</td>
                                        <td>Center</td>
                                    </tr>
                                    <tr>
                                        <td>Travelling</td>
                                        <td>Traveling</td>
                                    </tr>
                                    <tr>
                                        <td>Cheque</td>
                                        <td>Check</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row mt-30">
                    <div class="col-xl-12 col-lg-12">
                        <p class="mb-10"><strong>
                            <img src="/assets/img/news-letters/jul-2025/Speaking-Icon.png" alt="British"> Vocabulary Differences
                        </strong></p>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="background-color:#4a4a2d !important; color:white !important;">British English</th>
                                        <th class="text-center" style="background-color:#4a4a2d !important; color:white !important;">American English</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Flat</td>
                                        <td>Apartment</td>
                                    </tr>
                                    <tr>
                                        <td>Holiday</td>
                                        <td>Vacation</td>
                                    </tr>
                                    <tr>
                                        <td>Lift</td>
                                        <td>Elevator</td>
                                    </tr>
                                    <tr>
                                        <td>Biscuit</td>
                                        <td>Cookie</td>
                                    </tr>
                                    <tr>
                                        <td>Lorry</td>
                                        <td>Truck</td>
                                    </tr>
                                    <tr>
                                        <td>Wardrobe</td>
                                        <td>Closet</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row align-items-center mt-30">
                    <div class="col-xl-12 col-lg-12">
                        <div class="course-single-content">
                            <p><strong>
                                Pro Tip:
                            </strong></p>
                            <p>
                                Both forms are correct—but it’s important to <strong>be consistent.</strong> In Malta, British English is the standard, so use it for school, work, and exams.
                            </p>

                        </div>
                    </div>
                </div>
				<!-- Fourth Section End -->

			</div>
		</section>

	</main>
</div>
@endsection