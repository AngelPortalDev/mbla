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
    <section class="breadcrumb bg_img ul_li" data-background="assets/img/bg/breadcrumb_bg.webp" style="background-image: url(&quot;assets/img/bg/breadcrumb_bg.webp&quot;);">
        <div class="container">
            <div class="breadcrumb__content text-center">
                <h1 class="breadcrumb__title">Living in Paris</h1>
            </div>
        </div>
    </section>
    <!-- breadcrumb end -->

    <section class="blog_details_section section_space" data-bg-color="#F1F1E9" style="background-color: rgb(241, 241, 233);">
        <div class="container">

            <div class="details_item_image">
                <img src="assets/img/blog/blog_single.jpg" alt="">
            </div>

            <h2 class="details_item_title">
                Experience Student Life in the Heart of Paris
            </h2>

            <p>
                Paris is more than a study destination. It is a global centre 
                for education, business, culture and innovation. With its 
                historic architecture, international community and vibrant 
                lifestyle, the French capital offers students an inspiring 
                environment to learn, grow and build their future.
            </p>

            <h3>Student Accommodation</h3>

            <p>
                Paris offers a variety of accommodation options, including 
                student residences, shared apartments and private studios. 
                Students can explore different neighbourhoods based on their 
                budget, lifestyle and proximity to campus. Planning your 
                accommodation in advance can help ensure a comfortable 
                transition to life in France.
            </p>

            <h3>Public Transport and Connectivity</h3>

            <p>
                Getting around Paris is convenient, thanks to its extensive 
                public transport network, including the Metro, RER trains, 
                buses and trams. Students can easily access educational 
                institutions, business districts, shopping centres and 
                cultural attractions across the city.
            </p>

            <h3>Culture and Social Life</h3>

            <p>
                From the Eiffel Tower and Louvre Museum to charming cafés, 
                historic neighbourhoods and international food markets, 
                Paris offers countless experiences beyond the classroom. 
                Students can explore museums, attend cultural events, 
                discover French cuisine and connect with people from 
                diverse cultural backgrounds.
            </p>

            <h3>Cost of Living</h3>

            <p>
                The cost of living in Paris varies depending on accommodation, 
                location and personal lifestyle. Students can manage their 
                expenses through shared accommodation, public transport, 
                student discounts and careful monthly budgeting.
            </p>

            <h3>Career and Networking Opportunities</h3>

            <p>
                As an international business centre, Paris provides an 
                excellent environment for professional development. Students 
                can explore industry events, entrepreneurship communities, 
                professional networking opportunities and potential career 
                pathways across various business sectors.
            </p>

            <h3>A Multicultural Student Experience</h3>

            <p>
                Living in Paris allows students to experience different 
                cultures, develop independence and build international 
                friendships. Whether exploring the city, learning French 
                or participating in student activities, every experience 
                contributes to personal, academic and professional growth.
            </p>

            
            <section class="cta">
                <div class="cta-wrapper bg_img pt-115 pb-120" data-background="assets/img/cta/cta-bg.jpg" style="background-image: url(&quot;assets/img/cta/cta-bg.jpg&quot;);">
                    <div class="container">
                        <div class="xb-cta-wrap z-1 pos-rel">

                            <div class="section-title text-center mb-40">
                                <span class="sub-title">
                                    Your Journey Starts Here
                                </span>

                                <h2 class="title mb-35">
                                    Build Your Future in Paris
                                </h2>

                                <p class="cta-content">
                                    Take the next step towards your academic 
                                    and professional ambitions in one of 
                                    Europe's most inspiring cities. Discover 
                                    career-focused education, experience a 
                                    multicultural lifestyle and develop 
                                    the skills and confidence to pursue 
                                    international opportunities.
                                </p>
                            </div>

                            <div class="cta-btn btns justify-content-center ul_li">

                                <a class="thm-btn thm-btn--white" href="courses.html">
                                    Explore Our Programmes
                                    <span>
                                        <img src="assets/img/icon/book.svg" alt="">
                                    </span>
                                </a>

                                <a class="thm-btn thm-btn--white" href="contact.html">
                                    Start Your Application
                                    <span>
                                        <img src="assets/img/icon/learning.png" alt="">
                                    </span>
                                </a>

                                <a class="thm-btn thm-btn--white" href="contact.html">
                                    Request Information
                                    <span>
                                        <img src="assets/img/icon/warning.png" alt="">
                                    </span>
                                </a>

                            </div>

                        </div>
                    </div>
                </div>
            </section>

        </div>
    </section>

</main>
    <!-- main area end  -->




       @endsection
