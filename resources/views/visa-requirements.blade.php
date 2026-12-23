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
                    <h1 class="breadcrumb__title_2">Visa Requirements</h1>
                    <!-- <p class="breadcrumb__desc">All information about Visa to come to Malta and some useful links to help you.</p> -->
                </div>
            </div>
        </section>
        <section class="faq pt-60 pb-90" data-bg-color="#F1F1E9" style="background-color: rgb(241, 241, 233);">
            <div class="container">
                <div class="section-title text-center mb-60">
                    <h2 class="title mb-30">Do You Need a Student Visa for France?</h2>
                      <p>Planning to study at Ascencia International in Paris? Your visa requirements depend on your nationality, where you live, the length of your programme and your current residence status. If you need a visa, a short-stay route usually applies to courses up to 90 days and a long-stay student route generally applies to longer programmes.</p>

                </div>
                <div class="faq-inner">
                    <ul class="accordion_box clearfix">
                        <li class="accordion block">
                            <div class="acc-btn">
                                <!-- <span class="qus"><img src="assets/img/icon/faq_01.svg" alt=""></span> -->
                               1. Check Which Visa You Need
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body current" style="display: none;">
                                <p class="mt-20 mb-20">Use the France-Visas Visa Wizard to check whether you need a visa, which category applies and what documents to prepare. Start early so you have time to gather documents and book any required appointments.</p>
                                <div class="sidebar-btn mt-35" style="width: 355px;">
                                <a class="thm-btn" href="https://france-visas.gouv.fr/en/assistant-visa" style="color:#ffffff" target="_blank">Check Your Visa Requirements
                                 
                                </a>
                            </div>
                            </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn">
                                <!-- <span class="qus"><img src="assets/img/icon/faq_02.svg" alt=""></span> -->
                               2. Confirm Your Admission and Check Études en France
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <p class="mt-20 mb-20">Gather the admission or enrolment documents listed for your visa route. If the <a href="https://www.france-visas.gouv.fr/en/web/france-visas/etudiant" target="_blank">Études en France procedure</a> applies in your country or territory of residence, follow your local Campus France instructions before submitting your visa application.</p>
                            </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn">
                                <!-- <span class="qus"><img src="assets/img/icon/faq_03.svg" alt=""></span> -->
                               3. Prepare Your Supporting Documents
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <p class="mt-20 mb-20">Use your personalised checklist to confirm the evidence, format and translations required for your application. Check that names and dates match your passport and admission documents.</p>

                            </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn">
                                <!-- <span class="qus"><img src="assets/img/icon/faq_04.svg" alt=""></span> -->
                               4. Submit Your Application and Attend Your Appointment
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                                <p class="mt-20 mb-20">Complete the application through France-Visas and follow the instructions for your place of residence. If an appointment is required, take the requested documents to the designated French consulate or visa centre. You may need to provide fingerprints and a photograph and pay the applicable fees.</p>

                            </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn">
                                <!-- <span class="qus"><img src="assets/img/icon/faq_05.svg" alt=""></span> -->
                                5. Track the Decision and Prepare to Travel
                                <span class="arrow"><span></span></span>
                            </div>
                            <div class="acc_body">
                            <p class="mt-20 mb-20">Use the <a href="https://france-visas.gouv.fr/en-US/web/france-visas/suivre-votre-demande" target="_blank">official application tracking guidance</a> to check your status. If approved, check your name, passport number, visa type and validity dates. Keep your passport, visa and supporting documents accessible when you travel. The French authorities decide visa applications.</p>
                            </div>
                        </li>
                       
                           
                    </ul>

                </div>

            </div>

        </section>

        <section class="about pt-120 pb-90">
            <div class="container">
                <div class="row align-items-center mt-none-30">
                    <div class="col-xl-12 col-lg-12 mt-30">
                        <div class="about-content">
                            <div class="section-title mb-20">
                                <h2 class="title">Student Visa Document Checklist</h2>
                                <h4>Your personalised France-Visas checklist sets out what to submit. Common documents include the following.</h4>
                            </div>
                         <div class="tp-apply-requirement-bullet mb-55">
                     <p><span><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="16" height="13" viewBox="0 0 16 13" fill="none">
                        <path d="M1.92006 3.56018H0.64002C0.286729 3.56018 0 3.75123 0 3.98739V10.8142C0 11.0494 0.286729 11.2404 0.64002 11.2404H1.92006C2.27335 11.2404 2.56008 11.0494 2.56008 10.8132V3.98643C2.56008 3.75123 2.27335 3.56018 1.92006 3.56018Z" fill="#161613"></path>
                        <path d="M10.4462 10.19C10.4462 9.95097 10.3866 9.72544 10.2815 9.52751C10.6581 9.27232 10.9057 8.84094 10.9057 8.35196C10.9057 8.11257 10.8464 7.88698 10.7416 7.68911C11.1179 7.43387 11.3652 7.00268 11.3652 6.51396C11.3652 6.36811 11.3432 6.2274 11.3023 6.09495H14.0818C14.8633 6.09495 15.5008 5.45754 15.5008 4.67595C15.5008 3.89435 14.8633 3.25694 14.0818 3.25694H8.70373L8.98679 3.03179C9.61071 2.54701 9.70937 1.65176 9.21681 1.04119C8.73502 0.423294 7.84836 0.320604 7.23789 0.804966L2.76642 3.94416L2.55371 4.09349V4.35338V10.4721V10.6598L2.6772 10.8011C3.10105 11.2862 3.72517 11.609 4.43222 11.609H9.02723C9.80883 11.609 10.4462 10.9716 10.4462 10.19Z" stroke="#161613"></path>
                      </svg></span> A valid passport, the visa application form and recent identity photographs.</p>
                     <p><span><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="16" height="13" viewBox="0 0 16 13" fill="none">
                        <path d="M1.92006 3.56018H0.64002C0.286729 3.56018 0 3.75123 0 3.98739V10.8142C0 11.0494 0.286729 11.2404 0.64002 11.2404H1.92006C2.27335 11.2404 2.56008 11.0494 2.56008 10.8132V3.98643C2.56008 3.75123 2.27335 3.56018 1.92006 3.56018Z" fill="#161613"></path>
                        <path d="M10.4462 10.19C10.4462 9.95097 10.3866 9.72544 10.2815 9.52751C10.6581 9.27232 10.9057 8.84094 10.9057 8.35196C10.9057 8.11257 10.8464 7.88698 10.7416 7.68911C11.1179 7.43387 11.3652 7.00268 11.3652 6.51396C11.3652 6.36811 11.3432 6.2274 11.3023 6.09495H14.0818C14.8633 6.09495 15.5008 5.45754 15.5008 4.67595C15.5008 3.89435 14.8633 3.25694 14.0818 3.25694H8.70373L8.98679 3.03179C9.61071 2.54701 9.70937 1.65176 9.21681 1.04119C8.73502 0.423294 7.84836 0.320604 7.23789 0.804966L2.76642 3.94416L2.55371 4.09349V4.35338V10.4721V10.6598L2.6772 10.8011C3.10105 11.2862 3.72517 11.609 4.43222 11.609H9.02723C9.80883 11.609 10.4462 10.9716 10.4462 10.19Z" stroke="#161613"></path>
                      </svg></span> Proof of admission or enrolment for your programme at Avenia Business School, in the form requested on your checklist.</p>
                     <p><span><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="16" height="13" viewBox="0 0 16 13" fill="none">
                        <path d="M1.92006 3.56018H0.64002C0.286729 3.56018 0 3.75123 0 3.98739V10.8142C0 11.0494 0.286729 11.2404 0.64002 11.2404H1.92006C2.27335 11.2404 2.56008 11.0494 2.56008 10.8132V3.98643C2.56008 3.75123 2.27335 3.56018 1.92006 3.56018Z" fill="#161613"></path>
                        <path d="M10.4462 10.19C10.4462 9.95097 10.3866 9.72544 10.2815 9.52751C10.6581 9.27232 10.9057 8.84094 10.9057 8.35196C10.9057 8.11257 10.8464 7.88698 10.7416 7.68911C11.1179 7.43387 11.3652 7.00268 11.3652 6.51396C11.3652 6.36811 11.3432 6.2274 11.3023 6.09495H14.0818C14.8633 6.09495 15.5008 5.45754 15.5008 4.67595C15.5008 3.89435 14.8633 3.25694 14.0818 3.25694H8.70373L8.98679 3.03179C9.61071 2.54701 9.70937 1.65176 9.21681 1.04119C8.73502 0.423294 7.84836 0.320604 7.23789 0.804966L2.76642 3.94416L2.55371 4.09349V4.35338V10.4721V10.6598L2.6772 10.8011C3.10105 11.2862 3.72517 11.609 4.43222 11.609H9.02723C9.80883 11.609 10.4462 10.9716 10.4462 10.19Z" stroke="#161613"></path>
                      </svg></span> Proof of sufficient financial resources. Campus France lists a minimum of €877.50 per month from 1 August 2026 for student visa applications. Confirm the current threshold and accepted evidence for your situation. <a class="text-decoration-underline" href="https://www.usa.campusfrance.org/guidance-for-student-visa-applicants">See Campus France guidance</a>.</p>
                     <p><span><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="16" height="13" viewBox="0 0 16 13" fill="none">
                        <path d="M1.92006 3.56018H0.64002C0.286729 3.56018 0 3.75123 0 3.98739V10.8142C0 11.0494 0.286729 11.2404 0.64002 11.2404H1.92006C2.27335 11.2404 2.56008 11.0494 2.56008 10.8132V3.98643C2.56008 3.75123 2.27335 3.56018 1.92006 3.56018Z" fill="#161613"></path>
                        <path d="M10.4462 10.19C10.4462 9.95097 10.3866 9.72544 10.2815 9.52751C10.6581 9.27232 10.9057 8.84094 10.9057 8.35196C10.9057 8.11257 10.8464 7.88698 10.7416 7.68911C11.1179 7.43387 11.3652 7.00268 11.3652 6.51396C11.3652 6.36811 11.3432 6.2274 11.3023 6.09495H14.0818C14.8633 6.09495 15.5008 5.45754 15.5008 4.67595C15.5008 3.89435 14.8633 3.25694 14.0818 3.25694H8.70373L8.98679 3.03179C9.61071 2.54701 9.70937 1.65176 9.21681 1.04119C8.73502 0.423294 7.84836 0.320604 7.23789 0.804966L2.76642 3.94416L2.55371 4.09349V4.35338V10.4721V10.6598L2.6772 10.8011C3.10105 11.2862 3.72517 11.609 4.43222 11.609H9.02723C9.80883 11.609 10.4462 10.9716 10.4462 10.19Z" stroke="#161613"></path>
                      </svg></span> Proof of accommodation in France, such as an address and the supporting evidence specified for your application.</p>
                     <p><span><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="16" height="13" viewBox="0 0 16 13" fill="none">
                        <path d="M1.92006 3.56018H0.64002C0.286729 3.56018 0 3.75123 0 3.98739V10.8142C0 11.0494 0.286729 11.2404 0.64002 11.2404H1.92006C2.27335 11.2404 2.56008 11.0494 2.56008 10.8132V3.98643C2.56008 3.75123 2.27335 3.56018 1.92006 3.56018Z" fill="#161613"></path>
                        <path d="M10.4462 10.19C10.4462 9.95097 10.3866 9.72544 10.2815 9.52751C10.6581 9.27232 10.9057 8.84094 10.9057 8.35196C10.9057 8.11257 10.8464 7.88698 10.7416 7.68911C11.1179 7.43387 11.3652 7.00268 11.3652 6.51396C11.3652 6.36811 11.3432 6.2274 11.3023 6.09495H14.0818C14.8633 6.09495 15.5008 5.45754 15.5008 4.67595C15.5008 3.89435 14.8633 3.25694 14.0818 3.25694H8.70373L8.98679 3.03179C9.61071 2.54701 9.70937 1.65176 9.21681 1.04119C8.73502 0.423294 7.84836 0.320604 7.23789 0.804966L2.76642 3.94416L2.55371 4.09349V4.35338V10.4721V10.6598L2.6772 10.8011C3.10105 11.2862 3.72517 11.609 4.43222 11.609H9.02723C9.80883 11.609 10.4462 10.9716 10.4462 10.19Z" stroke="#161613"></path>
                      </svg></span> Any additional documents on your checklist, such as Campus France confirmation, insurance evidence or certified translations, where required.</p>
                  </div>           
                  <div class="sidebar-btn mt-35" style="width: 255px;">
                                <a class="thm-btn" href="https://france-visas.gouv.fr/en/assistant-visa" style="color:#ffffff" target="_blank">Contact Admissions
                                 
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
