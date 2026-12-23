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
            <div class="loader-icon"><img src="{{ asset('/assets/img/logo/preloader.png') }}" alt="preloader"></div>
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
       <section class="breadcrumb bg_img ul_li" data-background="/assets/img/bg/breadcrumb_bg.webp">
            <div class="container">
                <div class="breadcrumb__content text-center">
                    <h1 class="breadcrumb__title_h1">Ascencia Malta Celebrates the Class of 2026 at the National Library of Malta</h1>
                    <!-- <p class="breadcrumb__desc">In-Depth Coverage of Our Latest News</p> -->
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->
        <!-- breadcrumb end -->

        <!-- blog single start -->
        <section class="blog_details_section section_space" data-bg-color="#F1F1E9">
          <div class="container">
            <div class="details_item_image">
              <img src="/assets/img/news/ascencia-malta-celebrates-class-of-2026-at-national-library-of-malta.png" alt="Ascencia Malta Celebrates the Class of 2026 at the National Library of Malta">
            </div>
            <div class="post_meta_wrap mb-4">

              <ul class="post_meta unordered_list">
                <li>
                  <!-- <a href="#!"> -->
                    <i class="far fa-clock"></i> 27/11/2026
                  <!-- </a> -->
                </li>
              </ul>
            </div>
           
            <!-- <p>
              This new facility will serve as a hub for cutting-edge research, fostering collaboration between students, faculty, and industry leaders. Equipped with the latest technology and specialized labs, the center is designed to support groundbreaking.
            </p> -->
            <div class="row align-items-center">
              <div class="col-md-6">
                <ul class="post_meta_bottom ul_li">
                  <li><img src="/assets/img/blog/avatar1.png" alt="">Ascencia Malta</li>
                  <!-- <li><i class="far fa-comment"></i>14 Comments</li> -->
                  <li><i class="far fa-eye"></i>1474 Views</li>
                </ul>
              </div>
              <!-- <div class="col-md-6">
                <ul class="post_meta unordered_list justify-content-md-end">
                  <li>
                    <a href="#!">
                      <i class="far fa-link"></i> Copy Link
                    </a>
                  </li>
                  <li>
                    <a href="#!">
                      <img src="/assets/img/icon/icon_bookmark.svg" alt="Bookmark Chat"> Bookmark
                    </a>
                  </li>
                </ul>
              </div> -->
            </div>
            <hr class="mb-0">
            <div class="mt-30">
              <div class="row mt-none-30">
                <div class="col-lg-12 mt-30">
                  <!-- <div class="blog_details_audio"> -->
                    <!-- <button class="audio_play_btn" type="button">
                      <i class="fas fa-play"></i>
                      <span>6:24</span>
                      <span>Listen to this article!</span>
                    </button> -->
                  <!-- </div> -->

                  <p>On 27 November 2026, Ascencia Malta Business School celebrated the graduation of 100 students representing more than 31 nationalities at the National Library of Malta in Valletta.</p>

                  <div class="row align-items-center mb-5">

                    <div class="col-md-12">
                        <p>Graduates, families, friends and faculty came together at the historic Bibliotheca to mark the occasion. As each graduate crossed the stage, the applause recognised the work behind that moment and the people who supported them along the way.</p>
                        <p>Our graduates came to Malta from different countries and brought their own experiences and perspectives to the classroom. Over the course of their studies, they learned from one another, built friendships across cultures and helped shape the international community at Ascencia Malta.</p>

                        <p>We thank our lecturers, staff and everyone who supported our graduates throughout their studies and helped make the ceremony possible.</p>

                        <br>
                        <p>
                            <strong>Congratulations, Class of 2026! We are proud of what you have achieved and look forward to seeing where you go next.</strong>
                        </p>
                     

                    </div>
                  </div>


                  <hr class="mt-0 mb-0">
                  <div class="row align-items-center mt-10">
                      <div class="post_share_link">
                        <ul class="xb-social post_social_icons ul_li_right">
                                <li><a href="https://www.facebook.com/ascenciamalta" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                         <li><a href="https://www.instagram.com/ascenciamalta" target="_blank"><i class="fab fa-instagram"></i></a></li>
                         <li><a href="https://www.linkedin.com/school/ascencia-malta" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                         <li><a href="https://www.youtube.com/@ascenciamalta" target="_blank"><i class="fab fa-youtube"></i></a></li>
                         <li> <a href="https://www.tiktok.com/@ascenciamalta" target="_blank">
                         <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                         <path d="M19.589 6.686a4.793 4.793 0 0 1-3.77-4.21h-3.357v13.458a2.886 2.886 0 1 1-2.886-2.886c.268 0 .526.038.772.104V9.75a6.243 6.243 0 0 0-.772-.048A6.243 6.243 0 1 0 15.82 16.0V8.937a8.143 8.143 0 0 0 4.769 1.548V6.686z"/></svg></a>
                         </li>

                      </ul>
                      </div>

                  </div>


                </div>
               </div>
            </div>
          </div>
        </section>
        <!-- blog single end -->

    </main>
    <!-- main area end  -->




       @endsection
