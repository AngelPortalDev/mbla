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
                    <h1 class="breadcrumb__title">Our Team</h1>
                    <p class="breadcrumb__desc">Meet Our Expert Faculty</p>
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->


        <!-- director welcome start -->
        <!-- <section class="about pt-90 pb-90" style="background-color: #000;">
            <div class="container">
                <div class="row align-items-center mt-none-30">
                    <div class="col-xl-6 col-lg-7 mt-30">
                        <div class="about-content">
                            <div class="section-title mb-60">
                                <h2 class="title" style="color: #fff;">Welcome to Ascencia Malta Business School!</h2>
                                <br>
                                <p style="color: #fff;">As the Director of Ascencia Malta Business and English Language School, it is an honour and a pleasure to welcome you dear students and faculty to our beautiful campus in Paris, Malta. I am honoured to spearhead a school that is built on a solid foundation of academic integrity and excellence paired with an inherent commitment to learn, teach, innovate and champion knowledge and business success. Our academic teams have been tasked with the responsibility of mentoring some of the brightest minds of this generation. Watching our students evolve into trailblazers with achievements in both professional and personal spheres fuels our commitment to offering practical, and business-relevant education. Our mission is to ensure that after completing their studies with us, our students are able to step right into the world of work and excel. We understand that education is a vital tool in helping us discover our paths, and so I invite you all to join us at the heart of the Mediterranean to start your journey of self-discovery. Your career starts here!</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-5 mt-30">
                        <div class="about-image">
                            <img src="assets/img/about/Tess-Giordmaina-Ascencia-Malta-1024x768.jpg.webp" alt="">
                        </div>
                        <br>
                        <h3 style="color: #fff;">Dr. Tess Giordmaina</h3>
                        <p style="color: #fff;">Director of Ascencia Malta</p>
                    </div>
                </div>
            </div>
        </section> -->

        <section class="leadership-section" style="background-image: url(assets/img/bg/vm_bg.jpg); padding: 60px 0;">
            <div class="container">
                <div class="row align-items-stretch" style="margin-bottom: 30px;">
                    <!-- <div class="col-lg-4 col-md-5 mb-4 mb-md-0">
                        <img src="{{ asset('assets/img/team/Tess_giordmaina.png') }}" alt="Tess Giordmaina, School Director at Ascencia Malta, smiling with folded arms in professional business attire"  style="width: 100%; border-radius: 4px;">
                    </div> -->

                    <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Tess_giordmaina.png" alt="Tess Giordmaina, School Director at Ascencia Malta, smiling with folded arms in professional business attire">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Tess Giordmaina</h3>
                                <span class="xb-item--desig">School Director</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-7 d-flex align-items-center">
                        <div style="padding: 20px 30px;" class="course-single-content">
                            <h3 style="color: #263475; font-weight: 800; text-transform: uppercase; margin-bottom: 20px; font-size: 22px;">Welcome to Ascencia Malta</h3>
                            <p style="color: #000000; font-size: 14px; line-height: 1.7;">
                               As School Director, it is both an honour and a pleasure to welcome you to our dynamic institution, offering Higher Education, English Language programmes, and a Digital Campus in the heart of the Mediterranean.</p>
                            <p style="color: #000000; font-size: 14px; line-height: 1.7;">
                             Ascencia Malta is built on a strong foundation of academic integrity, excellence, and a genuine commitment to learning, teaching, and innovation. Each of our departments is fully accredited by its respective regulatory body. Our Business School programmes are accredited by the Malta Further and Higher Education Authority (MQF/EQF Levels 5–8), our English School is accredited by the ELT Council, and as a recognised ATHE centre, our Digital Campus delivers programmes accredited by Ofqual (RQF Levels 6–7).</p>
                            <p style="color: #000000; font-size: 14px; line-height: 1.7;">What truly defines us, however, is our people.</p>
                            <p style="color: #000000; font-size: 14px; line-height: 1.7;">Our dedicated academic teams mentor some of the brightest minds of this generation. Watching our students grow into trailblazers—achieving success both professionally and personally—continues to inspire our commitment to delivering practical, business-relevant education. Our goal is simple: to ensure that every student who studies with us is fully prepared to step confidently into the world of work and excel.</p>
                               <p style="color: #000000; font-size: 14px; line-height: 1.7;">We believe that education is a powerful tool for discovering one’s path. Whether you are looking to improve your English, embark on a higher education programme, or study through our digital platform, I warmly invite you to join us and begin your journey of growth and self-discovery with Ascencia Malta.</p>
                            <p style="color: #000000; font-size: 14px; line-height: 1.7;">Your career starts here.</p>
                           </div>
                    </div>
                </div>
                <!-- <div class="row">
                    <div class="col-lg-4 col-md-4 mb-4 mb-md-0">
                        <img src="{{ asset('assets/img/team/card-img2.webp') }}" alt="Gianluca Abela - Head of Academics - Higher Education" style="width: 100%; border-radius: 4px;">
                    </div>
                    <div class="col-lg-4 col-md-4 mb-4 mb-md-0">
                        <img src="{{ asset('assets/img/team/card-img3.webp') }}" alt="Pauline Fenech - Director of Studies - English Language School" style="width: 100%; border-radius: 4px;">
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <img src="{{ asset('assets/img/team/card-img4.webp') }}" alt="Dariush Rahiminia - Academic Manager - Digital Campus" style="width: 100%; border-radius: 4px;">
                    </div>
                </div> -->
            </div>
        </section>
        <!-- director welcome end -->

        <!-- team start -->
        <section class="team pb-60" data-bg-color="#F1F1E9">
            <div class="container">
                <div class="section-title text-center mb-60">
                    <!-- <span class="sub-title">our honorable teacher </span> -->
                    <h2 class="title">Sales and Admissions Department</h2>
                </div>
                <div class="row mt-none-30">
                           <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Elena_zammit.png" alt="Elena Zammit, Visa Officer at Ascencia Malta, smiling outdoors in professional business attire">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Elena Zammit</h3>
                                <span class="xb-item--desig">Visa Officer</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Ivan_padron.png" alt="Portrait of Ivan Padron, Admissions Manager at Ascencia Malta, smiling in a navy suit, white shirt, and red tie">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Ivan Padron</h3>
                                <span class="xb-item--desig">Admissions Manager</span>
                            </div>
                        </div>
                    </div>
                         <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Akil_sayed.png" alt="">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Akil Sayyed</h3>
                                <span class="xb-item--desig">Head of Sales</span>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/profile-photo-girl.png" alt="">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Diana Sanchez</h3>
                                <span class="xb-item--desig">Junior Student Manager</span>
                            </div>
                        </div>
                    </div> -->
                    <!-- <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/profile-photo-girl.png" alt="">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Keziah Mburu</h3>
                                <span class="xb-item--desig">Junior Student Manager</span>
                            </div>
                        </div>
                    </div> -->
                        <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Tanya_thammarak.png" alt="">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Tanya Thammarak</h3>
                                <span class="xb-item--desig">TRP Coordinator</span>
                            </div>
                        </div>
                    </div>

                     <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Manpreet_kaur.png" alt="">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Manpreet Kaur</h3>
                                <span class="xb-item--desig">Front Office & Compliance Assistant</span>
                            </div>
                        </div>
                    </div>

                     <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Revathi.png" alt="">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Revathi Parlikkad</h3>
                                <span class="xb-item--desig">Front Desk</span>
                            </div>
                        </div>
                    </div>


                    <!-- <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Dr-Gianluca-Abela.png" alt="">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Dr. Gianluca Abela</h3>
                                <span class="xb-item--desig">Academic Manager</span>
                            </div>
                        </div>
                    </div> -->




                </div>
            </div>
        </section>

             <section class="team pt-60 pb-60" data-bg-color="#F1F1E9">
            <div class="container">
                <div class="section-title text-center mb-60">
                    <!-- <span class="sub-title">our honorable teacher </span> -->
                    <h2 class="title">Academic Department</h2>
                </div>
                <div class="row mt-none-30">

                    <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Gianluca_abela.png" alt="Gianluca Abela, Head of Academics at Ascencia Malta, in a professional portrait with folded arms.">
                 
                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Gianluca Abela</h3>
                                <span class="xb-item--desig">Head of Academics</span>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Dariush1.png" alt="Dariush Rahiminia, Academic Manager at Ascencia Malta, in a professional portrait with folded arms.">
                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Dariush Rahiminia</h3>
                                <span class="xb-item--desig">Academic Manager</span>
                            </div>
                        </div>
                    </div> -->

                    <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Cerise_galea.png" alt="Cerise Galea, Assistant Director of Studies at Ascencia Malta, in a professional portrait with folded arms">
                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Cerise Galea</h3>
                                <span class="xb-item--desig">Assistant Director of Studies</span>
                            </div>
                        </div>
                    </div>

                     <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Emilija.png" alt="Emilija Andovska Dina, Academic Manager at Ascencia Malta, in a professional portrait with folded arms">
                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Emilija Andovska Dina</h3>
                                <span class="xb-item--desig">Academic Manager</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Simon_borg_barker.png" alt="Simon Borg Barker, Student Welfare Officer at Ascencia Malta">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Simon Borg Barker</h3>
                                <span class="xb-item--desig">Student Welfare Officer</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Vincenzina_molezzi.png" alt="">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Vincenzina Molezzi</h3>
                                <span class="xb-item--desig">Student Welfare Officer</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Laura_Rojas.png" alt="">
                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Laura Rojas</h3>
                                <span class="xb-item--desig">Academic Coordinator & Registrar</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/John_micheal_nieras.png" alt="">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">John Micheal Nieras</h3>
                                <span class="xb-item--desig">Under Grad. Programmes Coordinator</span>
                            </div>
                        </div>
                    </div>
                           <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Robert_moura.png" alt="">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Robert Moura</h3>
                                <span class="xb-item--desig">Grad. Programmes Coordinator</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


                 <section class="team pt-60 pb-120" data-bg-color="#F1F1E9">
            <div class="container">
                <div class="section-title text-center mb-60">
                    <!-- <span class="sub-title">our honorable teacher </span> -->
                    <h2 class="title">Quality Assurance Department</h2>
                </div>
                <div class="row mt-none-30">

                    <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Pauline_fenech.png" alt="Pauline Fenech, Head of Quality Assurance at Ascencia Malta, smiling in a professional portrait">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Pauline Fenech</h3>
                                <span class="xb-item--desig">Head of Quality Assurance</span>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Daniela-Grixti.webp" alt="Daniela Grixti, HR & Administration at Ascencia Malta, in a professional portrait">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Daniela Grixti</h3>
                                <span class="xb-item--desig">HR & Administration</span>
                            </div>
                        </div>
                    </div> -->


                    <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Abel_petre.png" alt="Abel Petre, Marketing Manager at Ascencia Malta.">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Abel Petre</h3>
                                <span class="xb-item--desig">Marketing Manager</span>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                            <img src="assets/img/team/profile-photo-girl.png" alt="">
                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Eszter Balassa</h3>
                                <span class="xb-item--desig">Front Desk</span>
                            </div>
                        </div>
                    </div> -->

                           <div class="col-lg-4 col-md-6 mt-30">
                        <div class="team-item">
                            <div class="xb-item--img pos-rel">
                                <img src="assets/img/team/Reuben_esposito.png" alt="Reuben Esposito, HR Administrator at Ascencia Malta">

                            </div>
                            <div class="xb-item--info pt-25">
                                <h3 class="xb-item--name">Reuben Esposito</h3>
                                <span class="xb-item--desig">HR Administrator</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- team end -->

    </main>
    <!-- main area end  -->

    @endsection
