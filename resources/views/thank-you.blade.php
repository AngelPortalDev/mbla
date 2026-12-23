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
                    <h1 class="breadcrumb__title">Thank you!</h1>
                    <p class="breadcrumb__desc">Your response has been submitted.</p>
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- contact start -->
        <section class="contact_section section_space" data-bg-color="#F1F1E9">
          <div class="container">

            <div class="contact_info_box_inner">
              <h2 class="text-center">Let us know how we can help</h2>
            </div>
            <div class="contact_info_box row mt-none-30">
              <div class="col-lg-3 col-md-6 col-sm-6 mt-30">
                <div class="contact_iconbox">
                  <div class="iconbox_icon">
                    <img src="assets/img/icon/call-calling.svg" alt="Calling SVG Icon">
                  </div>
                  <div class="iconbox_content">
                    <h2 class="iconbox_title">Call Us On</h2>
                    <p>
                      Mon-Fri from 8:00 to 17:00
                    </p>
                    <h3>+356 7965 0480</h3>
                  </div>
                </div>
              </div>

              <div class="col-lg-3 col-md-6 col-sm-6 mt-30">
                <div class="contact_iconbox">
                  <div class="iconbox_icon">
                    <img src="assets/img/icon/sms-edit.svg" alt="SMS SVG Icon">
                  </div>
                  <div class="iconbox_content">
                    <h2 class="iconbox_title">Email Us</h2>
                    <p>
                      Speak to our Friendly team.
                    </p>
                    <h3><a href="mailto:info@ascenciamalta.mt" style="color: #161a2c;">info@ascenciamalta.mt</a></h3>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 mt-30">
                <div class="contact_iconbox">
                  <div class="iconbox_icon">
                    <img src="assets/img/icon/location-add.svg" alt="Location SVG Icon">
                  </div>
                  <div class="iconbox_content">
                    <h2 class="iconbox_title">Our Location</h2>
                    <p>
                      Visit our Ascencia Malta.
                    </p>
                    <h3>50 avenue des Champs-Élysées, 75008 Paris, France.</h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- contact end -->

    </main>
    @endsection
