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
        <section class="breadcrumb bg_img ul_li" data-background="assets/img/bg/breadcrumb_bg-scholarship.png">
            <div class="container">
                <div class="breadcrumb__content text-center">
                    <h1 class="breadcrumb__title">Scholarships</h1>
                    <!-- <p class="breadcrumb__desc">Latest Announcements and Updates</p> -->
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

     <section class="admission pt-120 pb-120">
            <div class="container">
                <div class="row align-items-center mt-none-30">
                    <div class="col-xl-5 mt-30">
                        <div class="section-title section-title--md">
                            <span class="sub-title">Our Dedicated instructor</span>
                            <h2 class="title mb-20">experience eedford with excellent academics and endless opportunities</h2>
                            <p>As a public institution, EduFord University is  to fostering positive change through education. We are committed</p>
                        </div>
                        <div class="admission-btn mt-65">
                            <a class="thm-btn" href="contact.html">apply now
                                <span class="icon"><svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.4795 21C9.10959 21 7.81507 20.7539 6.59589 20.2617C5.37671 19.7695 4.30137 19.0962 3.36986 18.2417C2.43836 17.3872 1.67808 16.3857 1.08904 15.2373C0.486301 14.0752 0.123288 12.8311 0 11.5049V11.4639H8.56849V14.3145C8.56849 14.5742 8.66096 14.7998 8.84589 14.9912C9.03082 15.1826 9.25342 15.2783 9.5137 15.2783C9.65068 15.2783 9.7774 15.251 9.89384 15.1963C10.0103 15.1416 10.1096 15.0732 10.1918 14.9912L14.0137 11.1768C14.0959 11.0947 14.1644 10.9956 14.2192 10.8794C14.274 10.7632 14.3014 10.6367 14.3014 10.5C14.3014 10.3633 14.274 10.2368 14.2192 10.1206C14.1644 10.0044 14.0959 9.90527 14.0137 9.82324L10.1918 6.00879C10.1096 5.92676 10.0103 5.8584 9.89384 5.80371C9.7774 5.74902 9.65068 5.72168 9.5137 5.72168C9.25342 5.72168 9.0274 5.81738 8.83562 6.00879C8.64384 6.2002 8.54794 6.42578 8.54794 6.68555V9.53613H0C0.123288 8.19629 0.486301 6.94531 1.08904 5.7832C1.67808 4.62109 2.44178 3.61279 3.38014 2.7583C4.31849 1.90381 5.39041 1.23047 6.59589 0.738281C7.81507 0.246094 9.10959 0 10.4795 0C11.9315 0 13.2945 0.273439 14.5685 0.820312C15.8425 1.38086 16.9555 2.13623 17.9075 3.08643C18.8596 4.03662 19.6096 5.14746 20.1575 6.41895C20.7192 7.69043 21 9.05078 21 10.5C21 11.9492 20.7192 13.3096 20.1575 14.5811C19.6096 15.8662 18.8596 16.9839 17.9075 17.9341C16.9555 18.8843 15.8425 19.6328 14.5685 20.1797C13.2945 20.7266 11.9315 21 10.4795 21Z" fill="#170006"></path>
                                  </svg></span>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-6 offset-xl-1 mt-30">
                        <div class="admission-iconbox">
                            <div class="admission-iconbox-item ul_li">
                                <div class="xb-item--icon">
                                    <img src="assets/img/icon/am_01.svg" alt="">
                                </div>
                                <div class="xb-item--holder">
                                    <h3 class="xb-item--title">Choose from hundreds of programs.</h3>
                                    <p class="xb-item--content">Choose from hundreds of programs" highlights the diverse range of academic options available.</p>
                                </div>
                            </div>
                            <div class="admission-iconbox-item ul_li">
                                <div class="xb-item--icon">
                                    <img src="assets/img/icon/am_02.svg" alt="">
                                </div>
                                <div class="xb-item--holder">
                                    <h3 class="xb-item--title">Customize your University experience.</h3>
                                    <p class="xb-item--content">Customize your university experience available to tailor your education  your individual needs.</p>
                                </div>
                            </div>
                            <div class="admission-iconbox-item ul_li">
                                <div class="xb-item--icon">
                                    <img src="assets/img/icon/am_03.svg" alt="">
                                </div>
                                <div class="xb-item--holder">
                                    <h3 class="xb-item--title">Choose from hundreds of programs.</h3>
                                    <p class="xb-item--content">Choose from hundreds of programs" highlights the diverse range of academic options available.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="funfact" data-bg-color="#F1F1E9" style="background-color: rgb(241, 241, 233);">
            <div class="funfact-image">
                <img src="assets/img/bg/fanfact_bg.webp" alt="">
            </div>
            <div class="container">
                <div class="funfact-inner ul_li_between">
                    <div class="funfact-item mt-30">
                        <h3 class="xb-item--title">3.97<span>cGPA</span></h3>
                        <p class="xb-item--contact">Edubost Arizona first-year <br> cohort has a record 3.97 GPA.</p>
                    </div>
                    <div class="funfact-item mt-30">
                        <h3 class="xb-item--title">82%<span>aid</span></h3>
                        <p class="xb-item--contact">Of undergraduate students <br> receive financial aid.</p>
                    </div>
                    <div class="funfact-item mt-30">
                        <h3 class="xb-item--title">157<span>country</span></h3>
                        <p class="xb-item--contact">157 countries and all 50 states <br> represented at edubost.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta pt-120 pb-120" data-bg-color="#F1F1E9" style="background-color: rgb(241, 241, 233);">
            <div class="container">
                <div class="row mt-none-30">
                    <div class="col-lg-6 mt-30">
                        <div class="cta-item pos-rel" data-background="assets/img/cta/cta_img1.jpg" style="background-image: url(&quot;assets/img/cta/cta_img1.jpg&quot;);">
                            <div class="cta-inner">
                                <div class="xb-item--icon">
                                    <img src="assets/img/icon/cta_icon_01.svg" alt="">
                                </div>
                                <h3 class="xb-item--title">Cost and financial aid</h3>
                                <p class="xb-item--content">Understanding the cost and financial aid options for higher education is crucial for effective budgeting and planning.</p>
                                <a class="thm-btn thm-btn--gray" href="contact.html">apply now
                                    <span><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.25 19.4919V20.7499C16.25 21.1639 15.914 21.4999 15.5 21.4999C15.086 21.4999 14.75 21.1639 14.75 20.7499V19.4999H16C16.084 19.4999 16.167 19.4969 16.25 19.4919Z" fill="#170006"></path>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M14.75 19.5H8C5.929 19.5 4.25 17.821 4.25 15.75V12.668L9.964 15.825C11.202 16.509 12.798 16.509 14.036 15.825L14.75 15.431V19.5ZM16.25 14.602L19.75 12.668V15.75C19.75 17.737 18.205 19.363 16.25 19.492V14.602Z" fill="#170006"></path>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M14.75 14.2879L13.552 14.9499C12.608 15.4719 11.392 15.4719 10.448 14.9499L2.134 10.3559C1.568 10.0429 1.25 9.49495 1.25 8.92195C1.25 8.34795 1.568 7.79995 2.134 7.48795L10.448 2.89295C11.392 2.37195 12.608 2.37195 13.552 2.89295L21.866 7.48795C22.432 7.79995 22.75 8.34795 22.75 8.92195C22.75 9.49495 22.432 10.0429 21.866 10.3559L16.25 13.4589V12.7499C16.25 12.5509 16.171 12.3599 16.03 12.2199L12.53 8.71995C12.238 8.42695 11.762 8.42695 11.47 8.71995C11.177 9.01195 11.177 9.48795 11.47 9.77995L14.75 13.0609V14.2879Z" fill="#170006"></path>
                                      </svg></span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mt-30">
                        <div class="cta-item pos-rel" data-background="assets/img/cta/cta_img2.jpg" style="background-image: url(&quot;assets/img/cta/cta_img2.jpg&quot;);">
                            <div class="cta-inner">
                                <div class="xb-item--icon">
                                    <img src="assets/img/icon/cta_icon_02.svg" alt="">
                                </div>
                                <h3 class="xb-item--title">Visit our campus</h3>
                                <p class="xb-item--content">Visit Our Campus" invites prospective and their families to experience our academic environment firsthand. During your visit.</p>
                                <a class="thm-btn thm-btn--gray" href="contact.html">apply now
                                    <span><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.25 19.4919V20.7499C16.25 21.1639 15.914 21.4999 15.5 21.4999C15.086 21.4999 14.75 21.1639 14.75 20.7499V19.4999H16C16.084 19.4999 16.167 19.4969 16.25 19.4919Z" fill="#170006"></path>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M14.75 19.5H8C5.929 19.5 4.25 17.821 4.25 15.75V12.668L9.964 15.825C11.202 16.509 12.798 16.509 14.036 15.825L14.75 15.431V19.5ZM16.25 14.602L19.75 12.668V15.75C19.75 17.737 18.205 19.363 16.25 19.492V14.602Z" fill="#170006"></path>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M14.75 14.2879L13.552 14.9499C12.608 15.4719 11.392 15.4719 10.448 14.9499L2.134 10.3559C1.568 10.0429 1.25 9.49495 1.25 8.92195C1.25 8.34795 1.568 7.79995 2.134 7.48795L10.448 2.89295C11.392 2.37195 12.608 2.37195 13.552 2.89295L21.866 7.48795C22.432 7.79995 22.75 8.34795 22.75 8.92195C22.75 9.49495 22.432 10.0429 21.866 10.3559L16.25 13.4589V12.7499C16.25 12.5509 16.171 12.3599 16.03 12.2199L12.53 8.71995C12.238 8.42695 11.762 8.42695 11.47 8.71995C11.177 9.01195 11.177 9.48795 11.47 9.77995L14.75 13.0609V14.2879Z" fill="#170006"></path>
                                      </svg></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <!-- main area end  -->




       @endsection
