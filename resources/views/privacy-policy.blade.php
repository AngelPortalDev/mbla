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
                    <h1 class="breadcrumb__title">Privacy Policy</h1>
                    <!-- <p class="breadcrumb__desc">We are eager to give you the best education</p> -->
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->

        <!-- about start -->
        <section class="about pt-80 pb-120">
            <div class="container">
               <div class="about-info-inner ul_li_between mt-none-30">


                    <div class="about-info mt-30">

                        <h2>Terms</h2>
                   <div class="about-content mt-30">By accessing this web site, you are agreeing to be bound by these web site Terms and Conditions of Use, applicable laws and regulations and their compliance. If you disagree with any of the stated terms and conditions, you are prohibited from using or accessing this site. The materials contained in this site are secured by relevant copyright and trade mark law.</div>
             <div class="about-info mt-30">
                <h3>Use License</h3>
                <div class="about-content mt-30">Permission is allowed to temporarily download one duplicate of the materials (data or programming) on Ascencia Malta site for individual and non-business use only. This is the just a permit of license and not an exchange of title, and under this permit you may not:</div>
                <br>
                <ul class="icon_list unordered_list_block">
                        <li>
                          <span class="icon_list_icon">
                            <i class="fas fa-circle"></i>
                          </span>
                          <span class="icon_list_text">
                       Modify or copy the materials
                          </span>
                        </li>
                        <li>
                          <span class="icon_list_icon">
                            <i class="fas fa-circle"></i>
                          </span>
                          <span class="icon_list_text">
                       Use the materials for any commercial use, or for any public presentation (business or non-business)
                          </span>
                        </li>
                        <li>
                          <span class="icon_list_icon">
                            <i class="fas fa-circle"></i>
                          </span>
                          <span class="icon_list_text">
                          Attempt to decompile or rebuild any product or material contained on Ascencia Malta site
                        </span>
                        </li>
                        <li>
                          <span class="icon_list_icon">
                            <i class="fas fa-circle"></i>
                          </span>
                          <span class="icon_list_text">
                         Remove any copyright or other restrictive documentations from the materials; or
                        </span>
                        </li>
                         <li>
                          <span class="icon_list_icon">
                            <i class="fas fa-circle"></i>
                          </span>
                          <span class="icon_list_text">
                        Transfer the materials to someone else or even “mirror” the materials on another server.
                        </span>
                        </li>

                    </ul>
                        <div class="about-content mt-30">This permit might consequently be terminated if you disregard any of these confinements and may be ended by Ascencia Malta Group whenever deemed. After permit termination or when your viewing permit is terminated, you must destroy any downloaded materials in your ownership whether in electronic or printed form.</div>

               </div>
                <div class="about-info mt-30">
                <h3>Disclaimer</h3>
                <div class="about-content mt-30">The materials on Ascencia Malta site are given “as is”. Ascencia Malta Group makes no guarantees, communicated or suggested, and thus renounces and nullifies every single other warranties, including without impediment, inferred guarantees or states of merchantability, fitness for a specific reason, or non-encroachment of licensed property or other infringement of rights. Further, Ascencia Malta Group does not warrant or make any representations concerning the precision, likely results, or unwavering quality of the utilization of the materials on its Internet site or generally identifying with such materials or on any destinations connected to this website.</div>
                </div>
                <div class="about-info mt-30">
                <h3>Constraints</h3>
                <div class="about-content mt-30">In no occasion should Ascencia Malta Group or its suppliers subject for any harms (counting, without constraint, harms for loss of information or benefit, or because of business interference,) emerging out of the utilization or powerlessness to utilize the materials on Ascencia Malta Internet webpage, regardless of the possibility that Ascencia Malta Group or a Ascencia Malta Group approved agent has been told orally or in written of the likelihood of such harm. Since a few purviews don’t permit constraints on inferred guarantees, or impediments of obligation for weighty or coincidental harms, these confinements may not make a difference to you.</div>
                </div>
               <div class="about-info mt-30">
                <h3>Amendments and Errata</h3>
                <div class="about-content mt-30">The materials showing up on Ascencia Malta site could incorporate typographical, or photographic mistakes. Ascencia Malta Group does not warrant that any of the materials on its site are exact, finished, or current. Ascencia Malta Group may roll out improvements to the materials contained on its site whenever without notification. Ascencia Malta Group does not, then again, make any dedication to update the materials.</div>
                </div>
                  <div class="about-info mt-30">
                <h3>Links</h3>
                <div class="about-content mt-30">Ascencia Malta Group has not checked on the majority of the websites or links connected to its website and is not in charge of the substance of any such connected webpage. The incorporation of any connection does not infer support by Ascencia Malta Group of the site. Utilization of any such connected site is at the user’s own risk.</div>
                </div>
                  <div class="about-info mt-30">
                <h3>Governing Law</h3>
                <div class="about-content mt-30">The laws of Malta should administer any case identifying with the Ascencia Malta site without respect to its contention of law provisions.
General Terms and Conditions applicable to Use of a Web Site.</div>
                </div>


                 <div class="about-info mt-30">
                <h3>Privacy Policy</h3>
                <div class="about-content mt-30">Your privacy is critical to us. Likewise, we have built up this Policy with the end goal you should see how we gather, utilize, impart and reveal and make utilization of individual data. The following blueprints our privacy policy.</div>
                <div class="about-content mt-30">Before or at the time of collecting personal information, we will identify the purposes for which information is being collected.</div>
                 <div class="about-content mt-30">We will gather and utilization of individual data singularly with the target of satisfying those reasons indicated by us and for other good purposes, unless we get the assent of the individual concerned or as required by law.</div>
                  <div class="about-content mt-30">We will just hold individual data the length of essential for the satisfaction of those reasons.</div>
                   <div class="about-content mt-30">We will gather individual data by legal and reasonable means and, where fitting, with the information or assent of the individual concerned.</div>
                    <div class="about-content mt-30">Personal information ought to be important to the reasons for which it is to be utilized, and, to the degree essential for those reasons, ought to be exact, finished, and updated.</div>
                     <div class="about-content mt-30">We will protect individual data by security shields against misfortune or burglary, and also unapproved access, divulgence, duplicating, use or alteration.</div>
                      <div class="about-content mt-30">We will promptly provide customers with access to our policies and procedures for the administration of individual data.</div>
                       <div class="about-content mt-30">We are focused on leading our business as per these standards with a specific end goal to guarantee that the privacy of individual data is secure and maintained.</div>

            </div>

            </div>
        </section>
        <!-- about end -->



    </main>
    @endsection
