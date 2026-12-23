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
        <section class="breadcrumb bg_img ul_li" data-background="assets/img/bg/breadcrumb_bg.webp">
            <div class="container">
                <div class="breadcrumb__content text-center">
                    <h1 class="breadcrumb__title">Study in France</h1>
                    <!-- <p class="breadcrumb__desc">Latest Announcements and Updates</p> -->
                </div>
            </div>
        </section>
    <section class="admission pt-120 pb-120">
    <div class="container">
        <div class="row align-items-center mt-none-30">

            <div class="col-xl-5 mt-30">
                <div class="section-title section-title--md">
                    <span class="sub-title">Your Future Starts in France</span>

                    <h2 class="title mb-20">
                        Experience Quality Education and Global Opportunities in France
                    </h2>

                    <p>
                        Take the next step towards your academic and professional 
                        goals in France. Develop industry-relevant skills, broaden 
                        your international perspective and build your future in 
                        a dynamic and culturally diverse learning environment.
                    </p>
                </div>

                <div class="admission-btn mt-65">
                    <a class="thm-btn" href="contact.html">
                        Apply Now
                        <span class="icon">
                            <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10.4795 21C9.10959 21 7.81507 20.7539 6.59589 20.2617C5.37671 19.7695 4.30137 19.0962 3.36986 18.2417C2.43836 17.3872 1.67808 16.3857 1.08904 15.2373C0.486301 14.0752 0.123288 12.8311 0 11.5049V11.4639H8.56849V14.3145C8.56849 14.5742 8.66096 14.7998 8.84589 14.9912C9.03082 15.1826 9.25342 15.2783 9.5137 15.2783C9.65068 15.2783 9.7774 15.251 9.89384 15.1963C10.0103 15.1416 10.1096 15.0732 10.1918 14.9912L14.0137 11.1768C14.0959 11.0947 14.1644 10.9956 14.2192 10.8794C14.274 10.7632 14.3014 10.6367 14.3014 10.5C14.3014 10.3633 14.274 10.2368 14.2192 10.1206C14.1644 10.0044 14.0959 9.90527 14.0137 9.82324L10.1918 6.00879C10.1096 5.92676 10.0103 5.8584 9.89384 5.80371C9.7774 5.74902 9.65068 5.72168 9.5137 5.72168C9.25342 5.72168 9.0274 5.81738 8.83562 6.00879C8.64384 6.2002 8.54794 6.42578 8.54794 6.68555V9.53613H0C0.123288 8.19629 0.486301 6.94531 1.08904 5.7832C1.67808 4.62109 2.44178 3.61279 3.38014 2.7583C4.31849 1.90381 5.39041 1.23047 6.59589 0.738281C7.81507 0.246094 9.10959 0 10.4795 0C11.9315 0 13.2945 0.273439 14.5685 0.820312C15.8425 1.38086 16.9555 2.13623 17.9075 3.08643C18.8596 4.03662 19.6096 5.14746 20.1575 6.41895C20.7192 7.69043 21 9.05078 21 10.5C21 11.9492 20.7192 13.3096 20.1575 14.5811C19.6096 15.8662 18.8596 16.9839 17.9075 17.9341C16.9555 18.8843 15.8425 19.6328 14.5685 20.1797C13.2945 20.7266 11.9315 21 10.4795 21Z" fill="#170006"></path>
                            </svg>
                        </span>
                    </a>
                </div>
            </div>

            <div class="col-xl-6 offset-xl-1 mt-30">
                <div class="admission-iconbox">

                    <!-- Career-Focused Education -->
                    <div class="admission-iconbox-item ul_li">
                        <div class="xb-item--icon">
                            <img src="assets/img/icon/am_01.svg" alt="">
                        </div>
                        <div class="xb-item--holder">
                            <h3 class="xb-item--title">
                                Career-Focused Education
                            </h3>
                            <p class="xb-item--content">
                                Develop practical knowledge, business expertise 
                                and professional skills aligned with the 
                                demands of today's global economy.
                            </p>
                        </div>
                    </div>

                    <!-- International Student Experience -->
                    <div class="admission-iconbox-item ul_li">
                        <div class="xb-item--icon">
                            <img src="assets/img/icon/am_02.svg" alt="">
                        </div>
                        <div class="xb-item--holder">
                            <h3 class="xb-item--title">
                                International Student Experience
                            </h3>
                            <p class="xb-item--content">
                                Immerse yourself in a multicultural environment, 
                                build international connections and experience 
                                France's rich cultural heritage.
                            </p>
                        </div>
                    </div>

                    <!-- Global Career Opportunities -->
                    <div class="admission-iconbox-item ul_li">
                        <div class="xb-item--icon">
                            <img src="assets/img/icon/am_03.svg" alt="">
                        </div>
                        <div class="xb-item--holder">
                            <h3 class="xb-item--title">
                                Global Career Opportunities
                            </h3>
                            <p class="xb-item--content">
                                Explore diverse career pathways, expand your 
                                professional network and prepare for opportunities 
                                in European and international markets.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
        <!-- breadcrumb end -->
      <section class="department pt-20 pb-20 pos-rel">
    <div class="container">
        <div class="dep-inner dep-inner-two pos-rel">
            <div class="row g-0">

                <!-- Capital City and Population -->
                <div class="col-lg-3 col-md-6 mt-30 mb-30 dp-col">
                    <div class="xb-dep-wrapper">

                        <div class="xb-department text-center pos-rel">
                            <div class="xb-item--icon">
                                <i aria-hidden="true" style="color: #fff;" class="fas fa-city"></i>
                            </div>
                            <h3 class="xb-item--title">Capital City</h3>
                            <span style="font-size: 16px">
                                Paris, a global centre for culture, education, fashion and business
                            </span>
                        </div>

                        <div class="xb-department text-center pos-rel">
                            <div class="xb-item--icon">
                                <i aria-hidden="true" style="color: #fff;" class="fas fa-user-friends"></i>
                            </div>
                            <h3 class="xb-item--title">Population</h3>
                            <span style="font-size: 16px">
                                Approximately 69.1 million (2026)
                            </span>
                        </div>

                    </div>
                </div>

                <!-- Climate and Currency -->
                <div class="col-lg-3 col-md-6 mt-30 mb-30 dp-col">
                    <div class="xb-dep-wrapper">

                        <div class="xb-department text-center pos-rel">
                            <div class="xb-item--icon">
                                <i aria-hidden="true" style="color: #fff;" class="fas fa-cloud-sun"></i>
                            </div>
                            <h3 class="xb-item--title">Climate</h3>
                            <span style="font-size: 16px">
                                Temperate climate with warm summers and cool winters, varying by region
                            </span>
                        </div>

                        <div class="xb-department text-center pos-rel">
                            <div class="xb-item--icon">
                                <i aria-hidden="true" style="color: #fff;" class="fas fa-euro-sign"></i>
                            </div>
                            <h3 class="xb-item--title">Currency</h3>
                            <span style="font-size: 16px">
                                Euro (€) – Eurozone member since 1999
                            </span>
                        </div>

                    </div>
                </div>

                <!-- Location and Religion -->
                <div class="col-lg-3 col-md-6 mt-30 mb-30 dp-col">
                    <div class="xb-dep-wrapper">

                        <div class="xb-department text-center pos-rel">
                            <div class="xb-item--icon">
                                <i aria-hidden="true" style="color: #fff;" class="fas fa-location-arrow"></i>
                            </div>
                            <h3 class="xb-item--title">Location</h3>
                            <span style="font-size: 16px">
                                Located in Western Europe, bordering the Atlantic Ocean and Mediterranean Sea
                            </span>
                        </div>

                        <div class="xb-department text-center pos-rel">
                            <div class="xb-item--icon">
                                <i aria-hidden="true" style="color: #fff;" class="fas fa-church"></i>
                            </div>
                            <h3 class="xb-item--title">Religion</h3>
                            <span style="font-size: 16px">
                                A secular nation with diverse religious beliefs and freedom of religion
                            </span>
                        </div>

                    </div>
                </div>

                <!-- Terrain and Official Language -->
                <div class="col-lg-3 col-md-6 mt-30 mb-30 dp-col">
                    <div class="xb-dep-wrapper">

                        <div class="xb-department text-center pos-rel">
                            <div class="xb-item--icon">
                                <i aria-hidden="true" style="color: #fff;" class="far fa-map"></i>
                            </div>
                            <h3 class="xb-item--title">Terrain</h3>
                            <span style="font-size: 16px">
                                Diverse landscapes featuring mountains, plains, forests and scenic coastlines
                            </span>
                        </div>

                        <div class="xb-department text-center pos-rel">
                            <div class="xb-item--icon">
                                <i aria-hidden="true" style="color: #fff;" class="fas fa-language"></i>
                            </div>
                            <h3 class="xb-item--title">Official Language</h3>
                            <span style="font-size: 16px">
                                French
                            </span>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <!-- Decorative Shapes -->
        <div class="xb-feature-shape">
            <span class="shape shape--one">
                <img data-parallax="{&quot;x&quot;:-50,&quot;y&quot;:-80}" 
                     src="assets/img/shape/stamp.png" 
                     alt="">
            </span>

            <span class="shape shape--two">
                <img data-parallax="{&quot;x&quot;:50,&quot;y&quot;:80}" 
                     src="assets/img/shape/cap.png" 
                     alt="">
            </span>
        </div>

    </div>
</section>
    
        <section class="courses pt-60 pb-120">
    <div class="container">
        <div class="section-title mb-60">
            <span class="sub-title">Discover France</span>
            <h2 class="title">Fun Things to Do in France</h2>
            <p>
                Studying in France offers exciting opportunities to explore 
                world-famous landmarks, rich cultural heritage, beautiful 
                landscapes and vibrant city life. From historic attractions 
                in Paris to picturesque destinations across the country, 
                there is always something new to discover.
            </p>
        </div>

        <div class="row grid mt-none-30">

            <!-- Eiffel Tower -->
            <div class="col-lg-3 col-md-6 col-sm-6 grid-item cat1 cat4">
                <div class="xb-program__wrapper mt-30">
                    <div class="xb-item--img text-center">
                        <a href="#">
                            <img src="assets/img/program/eiffel-tower.webp" 
                                 alt="The iconic Eiffel Tower overlooking the city of Paris, France.">
                        </a>
                    </div>
                    <div class="xb-item--holder">
                        <div class="xb-item--deprt ul_li_between"></div>
                        <h2 class="xb-item--title border-effect-2 text-center" style="font-size: 20px;">
                            <a href="#!">EIFFEL TOWER</a>
                        </h2>
                        <ul class="xb-item--meta ul_li" style="padding: 5px"></ul>
                        <p class="text-center">
                            Visit France's most iconic landmark and enjoy breathtaking panoramic views of Paris.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Louvre Museum -->
            <div class="col-lg-3 col-md-6 col-sm-6 grid-item cat3 cat5 cat4">
                <div class="xb-program__wrapper mt-30">
                    <div class="xb-item--img text-center">
                        <a href="#">
                            <img src="assets/img/program/louvre-museum.webp" 
                                 alt="The famous glass pyramid and historic architecture of the Louvre Museum in Paris.">
                        </a>
                    </div>
                    <div class="xb-item--holder">
                        <div class="xb-item--deprt ul_li_between"></div>
                        <h2 class="xb-item--title border-effect-2 text-center" style="font-size: 20px;">
                            <a href="#!">LOUVRE MUSEUM</a>
                        </h2>
                        <ul class="xb-item--meta ul_li" style="padding: 5px"></ul>
                        <p class="text-center">
                            Explore an extraordinary collection of art and history, including the world-famous Mona Lisa.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Palace of Versailles -->
            <div class="col-lg-3 col-md-6 col-sm-6 grid-item cat3 cat5 cat4">
                <div class="xb-program__wrapper mt-30">
                    <div class="xb-item--img text-center">
                        <a href="#">
                            <img src="assets/img/program/palace-of-versailles.webp" 
                                 alt="The magnificent Palace of Versailles surrounded by its beautifully landscaped gardens.">
                        </a>
                    </div>
                    <div class="xb-item--holder">
                        <div class="xb-item--deprt ul_li_between"></div>
                        <h2 class="xb-item--title border-effect-2 text-center" style="font-size: 20px;">
                            <a href="#!">PALACE OF VERSAILLES</a>
                        </h2>
                        <ul class="xb-item--meta ul_li" style="padding: 5px"></ul>
                        <p class="text-center">
                            Discover France's royal heritage through magnificent architecture, grand halls and elegant gardens.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Montmartre -->
            <div class="col-lg-3 col-md-6 col-sm-6 grid-item cat1 cat2">
                <div class="xb-program__wrapper mt-30">
                    <div class="xb-item--img text-center">
                        <a href="#">
                            <img src="assets/img/program/montmartre.webp" 
                                 alt="The Sacré-Cœur Basilica overlooking the artistic neighbourhood of Montmartre in Paris.">
                        </a>
                    </div>
                    <div class="xb-item--holder">
                        <div class="xb-item--deprt ul_li_between"></div>
                        <h2 class="xb-item--title border-effect-2 text-center" style="font-size: 20px;">
                            <a href="#!">MONTMARTRE</a>
                        </h2>
                        <ul class="xb-item--meta ul_li" style="padding: 5px"></ul>
                        <p class="text-center">
                            Wander through charming streets, artistic cafés and the iconic Sacré-Cœur Basilica.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Seine River Cruise -->
            <div class="col-lg-3 col-md-6 col-sm-6 grid-item cat1 cat4">
                <div class="xb-program__wrapper mt-30">
                    <div class="xb-item--img text-center">
                        <a href="#">
                            <img src="assets/img/program/seine-river.webp" 
                                 alt="A sightseeing cruise along the Seine River with historic Parisian landmarks.">
                        </a>
                    </div>
                    <div class="xb-item--holder">
                        <div class="xb-item--deprt ul_li_between"></div>
                        <h2 class="xb-item--title border-effect-2 text-center" style="font-size: 20px;">
                            <a href="#!">SEINE RIVER CRUISE</a>
                        </h2>
                        <ul class="xb-item--meta ul_li" style="padding: 5px"></ul>
                        <p class="text-center">
                            Experience Paris from the water and admire its historic bridges, architecture and famous landmarks.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Mont Saint-Michel -->
            <div class="col-lg-3 col-md-6 col-sm-6 grid-item cat3 cat5 cat4">
                <div class="xb-program__wrapper mt-30">
                    <div class="xb-item--img text-center">
                        <a href="#">
                            <img src="assets/img/program/mont-saint-michel.webp" 
                                 alt="The historic island abbey of Mont Saint-Michel in Normandy, France.">
                        </a>
                    </div>
                    <div class="xb-item--holder">
                        <div class="xb-item--deprt ul_li_between"></div>
                        <h2 class="xb-item--title border-effect-2 text-center" style="font-size: 20px;">
                            <a href="#!">MONT SAINT-MICHEL</a>
                        </h2>
                        <ul class="xb-item--meta ul_li" style="padding: 5px"></ul>
                        <p class="text-center">
                            Explore a remarkable medieval island, historic abbey and spectacular coastal surroundings.
                        </p>
                    </div>
                </div>
            </div>

            <!-- French Riviera -->
            <div class="col-lg-3 col-md-6 col-sm-6 grid-item cat2 cat5 cat3">
                <div class="xb-program__wrapper mt-30">
                    <div class="xb-item--img text-center">
                        <a href="#">
                            <img src="assets/img/program/french-riviera.webp" 
                                 alt="Turquoise Mediterranean waters and scenic coastal towns along the French Riviera.">
                        </a>
                    </div>
                    <div class="xb-item--holder">
                        <div class="xb-item--deprt ul_li_between"></div>
                        <h2 class="xb-item--title border-effect-2 text-center" style="font-size: 20px;">
                            <a href="#!">FRENCH RIVIERA</a>
                        </h2>
                        <ul class="xb-item--meta ul_li" style="padding: 5px"></ul>
                        <p class="text-center">
                            Enjoy Mediterranean beaches, picturesque coastal towns and the vibrant atmosphere of southern France.
                        </p>
                    </div>
                </div>
            </div>

            <!-- French Alps -->
            <div class="col-lg-3 col-md-6 col-sm-6 grid-item cat1 cat2">
                <div class="xb-program__wrapper mt-30">
                    <div class="xb-item--img text-center">
                        <a href="#">
                            <img src="assets/img/program/french-alps.webp" 
                                 alt="Snow-covered mountains and breathtaking alpine landscapes in the French Alps.">
                        </a>
                    </div>
                    <div class="xb-item--holder">
                        <div class="xb-item--deprt ul_li_between"></div>
                        <h2 class="xb-item--title border-effect-2 text-center" style="font-size: 20px;">
                            <a href="#!">FRENCH ALPS</a>
                        </h2>
                        <ul class="xb-item--meta ul_li" style="padding: 5px"></ul>
                        <p class="text-center">
                            Experience outdoor adventures, skiing, hiking and spectacular mountain scenery throughout the year.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


    </main>
    <!-- main area end  -->




       @endsection
