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
                    <h1 class="breadcrumb__title_h1">Job Dating – Work-Study 2026 at Ascencia Malta</h1>
                    <!-- <p class="breadcrumb__desc">In-Depth Coverage of Our Latest News</p> -->
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- blog single start -->
        <section class="blog_details_section section_space" data-bg-color="#F1F1E9">
          <div class="container">
            <div class="details_item_image">
              <img src="/assets/img/news/job-dating-work-study-2026-ascencia-malta.webp" alt="Job Dating – Work-Study 2026 at Ascencia Malta">
            </div>
            <div class="post_meta_wrap mb-4">

              <ul class="post_meta unordered_list">
                <li>
                  <!-- <a href="#!"> -->
                    <i class="far fa-clock"></i> 17/04/2026
                  <!-- </a> -->
                </li>
              </ul>
            </div>
            
            <!-- <p>
              This new facility will serve as a hub for cutting-edge research, fostering collaboration between students, faculty, and industry leaders. Equipped with the latest technology and specialized labs, the center is designed to support groundbreaking.
            </p> -->
            <div class="row align-items-center">
              <!-- <div class="col-md-6">
                <ul class="post_meta_bottom ul_li">
                  <li><img src="/assets/img/blog/avatar1.png" alt="">Ascencia Malta</li>
                  <li><i class="far fa-comment"></i>14 Comments</li>
                  <li><i class="far fa-eye"></i>1454 Views</li>
                </ul>
              </div>
              <div class="col-md-6">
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

                  <p>Ascencia Malta will host Job Dating – Work-Study 2026 on 30 April in Paris. This event gives students and job seekers the chance to meet recruiters and explore career opportunities in a direct and practical way.</p>
                  <p>Participants can speak with companies, learn about different roles, and understand what employers expect. The event creates a space where conversations can lead to real opportunities.</p>

                  <div class="row align-items-center mb-5">

                    <div class="col-md-12">
                        <h3 class="details_item_info_title mb-4">Build Your Career While You Study</h3>
                        <p>This event focuses on helping students find work-study positions. These roles allow students to gain experience while continuing their education.</p>
                        <p>By joining this event, participants can discover positions that match their skills and interests. They can also learn how to balance work and study while building a strong foundation for their future careers.</p>

                           <h3 class="details_item_info_title mb-4">Meet Professionals and Grow Your Network</h3>
                        <p>Job Dating – Work-Study 2026 brings together students, graduates, and professionals in one place. Attendees can build connections, ask questions, and gain insights from people working in different industries.</p>
                        <p>Networking plays an important role in career growth. This event helps participants expand their contacts and open doors to future opportunities.</p>
                           <h3 class="details_item_info_title mb-4">Opportunity for Employers</h3>
                        <p>Ascencia Malta invites companies to take part in this event. Employers can meet motivated students, present their organisation, and identify potential candidates for current or future roles.</p>
                        <p>This event offers a simple and effective way for companies to connect with emerging talent.</p>

                         <h3 class="details_item_info_title mb-4">Event Details</h3>
                        <p><strong>Date:</strong> 30 April 2026</p>
                        <p><strong>Time:</strong> 9:00 AM – 4:00 PM</p>
                        <p><strong>Location:</strong> Ascencia Malta Campus, Paris</p>
                        <p><strong>Entry:</strong> Open to the public</p>
                         <h3 class="details_item_info_title mb-4">Take the Next Step</h3>
                        <p>Job Dating – Work-Study 2026 offers a valuable opportunity to move closer to your career goals. Whether you want to gain experience, meet recruiters, or explore new paths, this event helps you take the next step with confidence.</p>
                        <p>Ascencia Malta looks forward to welcoming you.</p>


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

<!--

                  <div class="other_posts_nav pt-30">
                    <a href="blog-single.html">
                      <i class="fal fa-long-arrow-left"></i>
                      <span>
                        <strong>EduFord University Opens New High-Tech Library</strong>
                        <small>Dec 24, 2024</small>
                      </span>
                    </a>
                    <a href="blog.html">
                      <i class="fas fa-th-large"></i>
                    </a>
                    <a href="blog-single.html">
                      <span>
                        <strong>EduFord University Opens New High-Tech Library..</strong>
                        <small>Dec 24, 2024</small>
                      </span>
                      <i class="fal fa-long-arrow-right"></i>
                    </a>
                  </div> -->

                  <!-- <hr class="m-0"> -->

                  <!-- <div class="comment_area">
                    <h3 class="details_item_info_title mb-5">Comments (3)</h3>
                    <ul class="comments_list unordered_list_block">
                      <li>
                        <div class="comment_item">
                          <div class="comment_author_thumbnail">
                            <img src="/assets/img/blog/avatar3.png" alt="">
                          </div>
                          <div class="comment_author_content">
                            <h4 class="comment_author_name">John Smith</h4>
                            <div class="comment_time">Dec 24, 2024 at 10:21am</div>
                            <p class="mb-0">
                              "EduFord University transformed my academic experience with its supportive faculty and cutting-edge resources. It’s been the perfect place for my education."
                            </p>
                            <a class="comment_reply_btn" href="#!">Reply</a>
                          </div>
                        </div>
                        <ul class="comments_list unordered_list_block">
                          <li>
                            <div class="comment_item">
                              <div class="comment_author_thumbnail">
                                <img src="/assets/img/blog/avatar4.png" alt="">
                              </div>
                              <div class="comment_author_content">
                                <h4 class="comment_author_name">Daniel Garcia</h4>
                                <div class="comment_time">Dec 24, 2024 at 10:21am</div>
                                <p class="mb-0">
                                  "My time at EduFord University has been invaluable. The diverse and excellent have equipped me for a successful career."
                                </p>
                                <a class="comment_reply_btn" href="#!">Reply</a>
                              </div>
                            </div>
                          </li>
                        </ul>
                      </li>
                      <li>
                        <div class="comment_item">
                          <div class="comment_author_thumbnail">
                            <img src="/assets/img/blog/avatar5.png" alt="">
                          </div>
                          <div class="comment_author_content">
                            <h4 class="comment_author_name">John Smith</h4>
                            <div class="comment_time">Dec 24, 2024 at 10:21am</div>
                            <p class="mb-0">
                              "EduFord University blends rigorous academics with practical experience. The hands-on learning and faculty support have set me up for success."
                            </p>
                            <a class="comment_reply_btn" href="#!">Reply</a>
                          </div>
                        </div>
                      </li>
                    </ul>
                  </div> -->

                  <!-- <div class="comment_area comment_form mb-0">
                    <h3 class="details_item_info_title mb-1">Leave a Comment</h3>
                    <p class="mb-5">
                      Your email address will not be published. Required fields are marked <sup class="text-primary">*</sup>
                    </p>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="input_title" for="input_name">Full Name <sup class="text-primary">*</sup></label>
                          <input id="input_name" class="form-control" type="text" name="name" placeholder="Goladra Gomaz" required>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="input_title" for="input_email">Your Email <sup class="text-primary">*</sup></label>
                          <input id="input_email" class="form-control" type="email" name="email" placeholder="edubost@example.com" required>
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="form-group">
                          <label class="input_title" for="input_textarea">Comments / Questions <sup class="text-primary">*</sup></label>
                          <textarea id="input_textarea" class="form-control" name="message" placeholder="How can we help you?"></textarea>
                        </div>
                        <div class="form-check mb-5">
                          <input class="form-check-input" type="checkbox" id="flexCheckDefault">
                          <label class="form-check-label" for="flexCheckDefault">
                            Save my name, email, and website in this browser for the next time I comment.
                          </label>
                        </div>
                        <button type="submit" class="thm-btn">submit comment
                          <span><svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.0364 2.63798C11.6702 1.79536 10.0512 1.33203 8.37891 1.33203C3.82654 1.33203 0 4.72368 0 9.06641C0 10.589 0.473 12.0486 1.37148 13.3092L0.116359 17.2497C-0.0162422 17.6659 0.295539 18.0898 0.730598 18.0898C0.83007 18.0898 0.930188 18.0669 1.02257 18.0198L4.83957 16.0791C4.99413 16.1456 5.15062 16.2076 5.3087 16.265C4.42496 14.8857 3.95312 13.3023 3.95312 11.6445C3.95312 6.70755 8.10726 2.91208 13.0364 2.63798Z" fill="#170006" />
                            <path d="M20.6285 15.8873C21.527 14.6267 22 13.1671 22 11.6445C22 7.30022 18.1718 3.91016 13.6211 3.91016C9.06873 3.91016 5.24219 7.30181 5.24219 11.6445C5.24219 15.9888 9.07036 19.3789 13.6211 19.3789C14.8421 19.3789 16.0588 19.1301 17.1602 18.6571L20.9774 20.598C21.2091 20.7157 21.4889 20.6829 21.6869 20.5146C21.885 20.3463 21.9626 20.0755 21.8837 19.8278L20.6285 15.8873ZM11 12.2891C10.644 12.2891 10.3555 12.0005 10.3555 11.6445C10.3555 11.2886 10.644 11 11 11C11.356 11 11.6445 11.2886 11.6445 11.6445C11.6445 12.0005 11.356 12.2891 11 12.2891ZM13.5781 12.2891C13.2222 12.2891 12.9336 12.0005 12.9336 11.6445C12.9336 11.2886 13.2222 11 13.5781 11C13.9341 11 14.2227 11.2886 14.2227 11.6445C14.2227 12.0005 13.9341 12.2891 13.5781 12.2891ZM16.1562 12.2891C15.8003 12.2891 15.5117 12.0005 15.5117 11.6445C15.5117 11.2886 15.8003 11 16.1562 11C16.5122 11 16.8008 11.2886 16.8008 11.6445C16.8008 12.0005 16.5122 12.2891 16.1562 12.2891Z" fill="#170006" />
                          </svg></span>
                      </button>
                      </div>
                    </div>
                  </div> -->
                </div>
                <!-- <div class="col-lg-4 mt-30">
                  <aside class="sidebar ps-xl-5">
                    <div class="search_form">
                      <h3 class="sidebar_widget_title">Search</h3>
                      <div class="form-group">
                        <input class="form-control" type="search" name="search" placeholder="Search your keyword">
                        <button type="submit">
                          <img src="/assets/img/icon/icon_search.svg" alt="Search Icon">
                        </button>
                      </div>
                    </div>

                    <div class="post_category_wrap">
                      <h3 class="sidebar_widget_title">Categories</h3>
                      <ul class="post_category_list unordered_list_block">
                        <li>
                          <a href="#!">
                            <i class="far fa-arrow-right"></i>
                            <span>Child Development</span>
                            <span>(05)</span>
                          </a>
                        </li>
                        <li>
                          <a href="#!">
                            <i class="far fa-arrow-right"></i>
                            <span>Computer Engineering</span>
                            <span>(02)</span>
                          </a>
                        </li>
                        <li>
                          <a href="#!">
                            <i class="far fa-arrow-right"></i>
                            <span>Learning</span>
                            <span>(02)</span>
                          </a>
                        </li>
                        <li>
                          <a href="#!">
                            <i class="far fa-arrow-right"></i>
                            <span>Science</span>
                            <span>(04)</span>
                          </a>
                        </li>
                        <li>
                          <a href="#!">
                            <i class="far fa-arrow-right"></i>
                            <span>Technology</span>
                            <span>(03)</span>
                          </a>
                        </li>
                        <li>
                          <a href="#!">
                            <i class="far fa-arrow-right"></i>
                            <span>Web Development</span>
                            <span>(07)</span>
                          </a>
                        </li>
                      </ul>
                    </div>
                    <div class="popular_tags">
                      <h3 class="sidebar_widget_title">Popular Tags</h3>
                      <ul class="tags_list unordered_list">
                        <li><a href="#!">School</a></li>
                        <li><a href="#!">College</a></li>
                        <li><a href="#!">university</a></li>
                        <li><a href="#!">Scholarships</a></li>
                        <li><a href="#!">GlobalEducation</a></li>
                        <li><a href="#!">HigherEducation</a></li>
                        <li><a href="#!">OnlineLearning</a></li>
                        <li><a href="#!">Learning</a></li>
                        <li><a href="#!">Faculty</a></li>
                        <li><a href="#!">Global</a></li>
                      </ul>
                    </div>
                  </aside>
                </div> -->
              </div>
            </div>
          </div>
        </section>
        <!-- blog single end -->

    </main>
    <!-- main area end  -->




       @endsection
