@extends('layouts.app')

@section('content')
  <!-- Paste ONLY the page body content here -->
<style>
      table{
      width:100%;
      border-collapse:collapse;
      overflow:hidden;
      border-radius:10px;
    }

    th{
    background:#f9fafb;
    color:#374151;
    border-bottom:1px solid #e5e7eb;
    border-right:1px solid #e5e7eb;
    padding:16px;
    text-align:left;
    width:30%;
    font-size:16px;
    }

    td{
      padding:16px;
      background:#f9fafb;
      color:#374151;
      font-size:16px;
      border-bottom:1px solid #e5e7eb;
    }

    tr:last-child td{
      border-bottom:none;
    }

    .badge{
      display:inline-block;
      background:#dcfce7;
      color:#166534;
      padding:8px 14px;
      border-radius:20px;
      font-weight:bold;
      font-size:14px;
    }

    @media(max-width:600px){
      th, td{
        display:block;
        width:100%;
      }

      th{
        border-bottom:none;
      }

      tr{
        margin-bottom:15px;
        display:block;
      }
    }
    .social-post{
    background:#f8fafc;
    padding:25px;
    border-radius:12px;
    border:1px solid #e5e7eb;
    color:#374151;
    line-height:1.8;
    font-size:16px;
}

.social-post p{
    margin-bottom:15px;
}

.social-post ul{
    padding-left:20px;
    margin-bottom:15px;
}

.social-post li{
    margin-bottom:8px;
}

.social-post a{
    color:#2563eb;
    text-decoration:none;
    font-weight:600;
}

.social-post a:hover{
    text-decoration:underline;
}
</style>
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
                    <h1 class="breadcrumb__title_h1">Open Day at Ascencia Malta</h1>
                    <!-- <p class="breadcrumb__desc">In-Depth Coverage of Our Latest News</p> -->
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- blog single start -->
        <section class="blog_details_section section_space" data-bg-color="#F1F1E9">
          <div class="container">
            <div class="details_item_image">
              <img src="/assets/img/news/ascencia-malta-open-day-10-june-spot-admissions-open.jpeg" alt="Ascencia Malta Open Day banner with students.">
            </div>
            <div class="post_meta_wrap mb-4">

              <ul class="post_meta unordered_list">
                <li>
                  <!-- <a href="#!"> -->
                    <i class="far fa-clock"></i> 26/05/2026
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
                  <li><i class="far fa-eye"></i>1454 Views</li>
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

                  <p>Tuesday, 10th June | 12:00 PM – 8:00 PM Paris Campus | 50 avenue des Champs-Élysées, 75008, Paris, Malta</p>

                  <div class="row align-items-center mb-5">

                    <div class="col-md-12">
                        <h2 class="details_item_info_title mb-4">Are you ready to take the next step in your academic journey?</h2>
                        <p>We warmly invite you to Ascencia Malta's <strong>Open Day</strong> — your chance to step inside one of Malta's most dynamic, internationally accredited business schools and experience everything we have to offer, firsthand.</p>
                        <p>Whether you're exploring higher education for the first time, looking to level up your career with an MBA or Master's degree, or simply curious about studying in the heart of the Mediterranean, <strong>this is the event for you.</strong></p>
                        <h2 class="details_item_info_title mb-4">🔑 What to Expect on the Day</h2 >
                        <p>🏫 Campus Tours Walk through our Paris Campus and get a real feel for the environment where learning, innovation, and ambition come together every day.</p>
                        <p><strong>📚 Explore Our Programmes</strong> From Diplomas to Doctorates, discover our full range of MFHEA-accredited programmes including:</p>

                        <ul style="padding: 0 0 0 1.5rem">
                            <li>Doctorate of Business Administration (DBA) — MQF Level 8</li>
                            <li>MBA Degrees — MQF Level 7</li>
                            <li>Master Degrees — MQF Level 7</li>
                            <li>Bachelor Degrees — MQF Level 6</li>
                            <li>Diploma Programmes — MQF Level 5</li>
                            <li>English Language Courses (General, Business, IELTS & more)</li>
                        </ul>
                        <br>
                        <p>
                            <strong>🎓 Spot Admissions — Apply on the Spot!</strong> That's right — you can <strong>secure your place on the same day.</strong> No waiting, no delays. Walk in as a visitor, walk out as an Ascencia Malta student.
                        </p>
                        <br>
                        <p>
                            <strong>🤝 Meet the Academic Team </strong>Our academic experts will be on hand throughout the day to answer all your programme-related questions — from entry requirements and course structure to career outcomes and scholarship options.
                        </p><br>
                        <p>
                            <strong>💬 Hear Real Student Stories</strong> Connect with current students and alumni who have transformed their lives through education at Ascencia Malta. From India to Tunisia to Europe — our community spans the globe.
                        </p>
                        <h2 class="details_item_info_title mb-4"> Why Ascencia Malta?</h2>
                        <ul class="icon_list unordered_list_block">
                            <li> ✅Fully accredited by MFHEA (MQF/EQF Levels 5–8) </li>
                            <li> ✅Multicultural campus with students from 30+ nationalities  </li>
                            <li> ✅Globally recognised qualifications  </li>
                            <li> ✅Strong employment record — majority of graduates find work in Malta </li>
                            <li> ✅Erasmus+ mobility opportunities </li>
                            <li> ✅Affordable tuition with Get Qualified funding support available  </li>
                            <li> ✅English-taught programmes in an EU country </li>

                        </ul>
                        <br>
                         <h3 class="details_item_info_title mb-4">📅 Event Details at a Glance</h2>

                        <table>
                        <tr>
                            <th>Date</th>
                            <td>Tuesday, 10th June 2026</td>
                        </tr>

                        <tr>
                            <th>Time</th>
                            <td>12:00 PM – 8:00 PM</td>
                        </tr>

                        <tr>
                            <th>Location</th>
                            <td>
                            Paris Campus,<br>
                            50 avenue des Champs-Élysées, 75008,<br>
                            Paris, FRN 1502, Malta
                            </td>
                        </tr>

                        <tr>
                            <th>Admission</th>
                            <td>Open to All</td>
                        </tr>

                        <tr>
                            <th>Spot Admissions</th>
                            <td><span class="badge">✅ Available on the Day</span></td>
                        </tr>
                        </table>
                        <br>
                        <h3 class="details_item_info_title mb-4">📲 Register Your Interest</h3>
                        <p>Don't miss your chance to be part of a school that believes <strong>your career starts here.</strong></p>
                        <p>👉 <a href="{{ url('enrol-form') }}">Enrol Now</a> | 📞 <a href="tel:+356 7965 0480"></a>+356 7965 0480 | ✉️ <a href="mailto:info@ascenciamalta.mt"></a>info@ascenciamalta.mt</p>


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
