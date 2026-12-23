@extends('layouts.app')

@section('content')
  <!-- Paste ONLY the page body content here -->

  <style>
    #pdfDisplay {
        height: 100vh;
        overflow-y: auto;
        /* background: #f3f3f3; */
        /* padding: 20px 0; */
        height:90vh;
        overflow-y: scroll;
        scrollbar-width: none;
    }

    canvas {
        display: block;
        margin: 20px auto;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        background: #fff;
        border-radius: 6px;
        max-width: 100%;
        height: auto;
    }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.9.359/pdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.9.359/pdf.worker.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // wait until pdf.js is available
    if (!window.pdfjsLib) {
        console.error("PDF.js not loaded");
        return;
    }

    pdfjsLib.GlobalWorkerOptions.workerSrc =
        "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.9.359/pdf.worker.min.js";

    const pdfUrl = "{{ asset('assets/newsletters_PDFs/October2025_NewsLetter.pdf') }}";

    const container = document.getElementById("pdfDisplay");

    function loadPDF() {

        container.innerHTML = `
            <div style="text-align:center; padding:20px;">
                <div class="spinner-border text-primary"></div>
                <p>Loading PDF...</p>
            </div>
        `;

        pdfjsLib.getDocument(pdfUrl).promise.then(async function (pdfDoc) {

            container.innerHTML = "";

            const totalPages = pdfDoc.numPages;

            for (let pageNo = 1; pageNo <= totalPages; pageNo++) {

                const page = await pdfDoc.getPage(pageNo);

                const viewport = page.getViewport({ scale: 1 });

                // reduce zoom slightly
                const containerWidth = container.clientWidth;

                // add 0.8 factor to "zoom out"
                let scale = (containerWidth / viewport.width) * 0.8;

                // optional safety limits
                scale = Math.min(scale, 1.5);   // never zoom in too much
                scale = Math.max(scale, 0.8); // never too small

                const scaledViewport = page.getViewport({ scale });

                const canvas = document.createElement("canvas");
                const ctx = canvas.getContext("2d");

                canvas.width = scaledViewport.width;
                canvas.height = scaledViewport.height;

                container.appendChild(canvas);

                await page.render({
                    canvasContext: ctx,
                    viewport: scaledViewport
                }).promise;
            }

        }).catch(function (error) {
            console.error(error);
            container.innerHTML = "<p style='color:red'>Failed to load PDF</p>";
        });
    }

    loadPDF();
});
</script>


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
        <section class="breadcrumb bg_img ul_li" data-background="/assets/img/bg/breadcrumb_bg_newsletter.png">
            <div class="container">
                <div class="breadcrumb__content text-center">
                    <h3 class="breadcrumb__title_sub"style="color: #fff;" >MONTHLY</h3>
                    <h2 class="breadcrumb__title">NEWSLETTER</h2>
                    <!-- <p class="breadcrumb__desc">We are eager to give you the best education</p> -->
                </div>
            </div>

        </section>
        <div class="hero-btns">
            <div class="btns ul_li_center">
           <h2 style="color: #fff; padding: 0 20px;">✨ SPECIAL EDITION - 2025 ✨</h2>
            </div>
        </div>
        <!-- breadcrumb end -->

        <section class="tution-fees pt-20 pb-120">
            <div class="container">
                <div class="row align-items-center mb-25">
                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/bg/1.1.jpg" alt="Ascencia Malta annex campus in Swieqi" class="newsletter-img-left">
                        <p>October is here, and with it comes a wave of exciting developments across our schools!</p>
                        <p>
                            The new semester has officially kicked off at our Business School, and with it, a renewed sense of purpose and momentum. We are thrilled to welcome our new students—each one arriving with enthusiasm, ambition, and unique aspirations.
                        </p>
                        <p>
                            Our lecturers, too, have returned with fresh perspectives and innovative teaching strategies, ready to empower and guide our learners toward their personal and professional goals. May this semester bring growth, curiosity, collaboration, and the kind of learning that sparks lasting inspiration.
                        </p>
                        <p>
                            Meanwhile, over at our English School, the energy is equally electrifying! After weeks of careful preparation throughout September, we are proud to announce the opening of our new annex in Swieqi. As of Monday, 13th October, our English students began a new chapter in this new school environment designed to elevate their learning experience. We recognize that transitions bring both excitement and adjustment, but rest assured—our team has been, and will continue to be, here to guide and support every step of the way.
                        </p>
                        <p class="mt-10"><b >Therefore, Ascencia Malta is now proud to have two addresses:</b></p>
                        <p><b>Main Campus:</b> 50 avenue des Champs-Élysées, 75008 Paris, France. </p>
                        <p><b>Annex:</b> 88/90 Triq It-Tiben, Swieqi SWQ 3034, Malta</p>
                    </div>               
                    <p>As we embrace this new season, let’s remember that every new space, every new face, and every new challenge presents an opportunity for growth. Together, let’s make this semester one of connection, creativity, and continuous learning.</p>
                    <p>Welcome to a semester of possibilities!</p>
                    <p><b>To memories and milestones</b> </p>
                    <p><b>Ascencia Team.</b></p>
                </div>
            <div class="hero-btns-news">
                <div class="btns ul_li_center heading">
                    <h2 style="color: #fff;">Student Spotlight</h2>
                </div>
            </div>

            <div class="col-lg-12 mt-30">
                <p>We are delighted to use this special edition to celebrate the hard work and accomplishments of our English students who have recently completed their courses:</p>
            </div>
                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/bg/2.1.jpg" alt="Students from Angola receiving certificates at Ascencia Malta English course completion" class="newsletter-img">
                        <!-- <h2>Dear Students,</h2> -->
                        <p><b>1. Group from Angola:</b></p>
                        <p>Our group from Angola has successfully completed a three-month course in General English, and we couldn’t be prouder of their achievement! Arriving in July with determination and positivity, they approached every lesson with genuine eagerness to learn. Through both challenges and triumphs, they persevered together under the guidance of their dedicated teacher, Noah.</p>

                        <p><b>Vanessa, Karina, António, Francisco, and Carlos</b> – it has truly been a pleasure getting to know each of you and witnessing your progress throughout your English journey. Your hard work, team spirit, and infectious energy have left a lasting impression on all of us. We wish you every success as you continue pursue your goals beyond the classroom.</p>
                    </div>

                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/bg/3.1.jpg" alt="Student receiving Business English certificate at Ascencia Malta" class="newsletter-img-left">
                        <p><b>2. Luis Angel Gomez Ruiz:</b></p>
                        <p>Luis, who joined us from Mexico in July, enrolled in our Business English class, bringing with him a wealth of legal expertise and professional insight. Throughout his time with us, Luis not only strengthened his communication skills but also broadened his academic horizons, successfully earning his Certificate of Completion in Business English. In addition, he proudly achieved two MQF Level 5 awards – <b>an Award in English for the Energy Sector and an Award in English for Project Management.</b></p>

                        <p>It has been an absolute pleasure having you with us, Luis. Your dedication, curiosity, and positive attitude have been truly inspiring. We wish you every success as you embark on the next exciting chapter of your journey!</p>
                    </div>

                <div class="row align-items-center">

                    <div class="col-lg-12 mt-30">
                        <div class="course-single-content mt-25">
                            <p><b>3. Business English Students </b></p>
                            <p>We also bid farewell to a wonderful group of students who dedicated their time to improving their English before beginning their Higher Education journey. Mohamed Amine Chamroukhi and Sofien Bouchhima from Tunisia, together with Akram Morhodi from Morocco, spent the past months at our English School refining their linguistic skills and building a strong foundation for the studies that officially commenced on 1st October. We have no doubt that this preparation will serve you well in your academic pursuits. </p>

                            <p>Best of luck, gentlemen, in this exciting new chapter — we look forward to celebrating your graduation soon! 😊  </p>

                        </div>

                    </div>
                   <div class="col-lg-12 d-flex align-items-center mt-30">
                        <div class="me-3  col-lg-4">
                            <img src="/assets/img/bg/4.jpg" class="img-fluid"  alt="Business English student receiving certificate at Ascencia Malta English school Malta">
                        </div>
                        <div class="me-3 col-lg-4">
                            <img src="/assets/img/bg/4.1.jpg" class="img-fluid"  alt="International student awarded English certificate at Ascencia Malta study abroad Malta">
                        </div>
                        <div class="me-3 col-lg-4">
                            <img src="/assets/img/bg/4.2.jpg" class="img-fluid"  alt="Student completing Business English course at Ascencia Malta Malta education institute">
                        </div>
                    </div>


                </div>
                <div class="newsletter-content course-single-content mt-25 heading-flexibility">
                    <p class="heading-mob1"><b>4. Maria Joana di Nascimento </b></p>
                    <img src="/assets/img/bg/5.webp" alt="Student Maria Joana receiving English course certificate at Ascencia Malta study in Malta program" class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <!-- <p class="heading-web1"><b>4. Maria Joana di Nascimento </b></p> -->
                    <p>Maria Joana joined us for the month of September, and while four weeks may seem like a short time, she proved that meaningful progress can happen when determination and effort come together.</p>
                    <p>Her positive attitude and commitment to learning were truly commendable. Well done, Maria Joana, on all that you achieved in such a short time — your success is a reminder that growth knows no time limits!</p>
                    <p>As we conclude this month’s student highlights, we want to take a moment to express our heartfelt appreciation to all our departing students. We will miss you all very much — your laughter and energy, have left a void in our classrooms. Yet, no matter where life takes you, you will always remain part of the Ascencia family. Until our paths meet again, dear students — keep striving, keep growing, and keep shining! </p>
                </div>


            <div class="hero-btns-news mt-30">
                <div class="btns ul_li_center heading">
                    <h2 style="color: #fff; ">Staff Spotlight</h2>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-8 mt-30">
                    <div class="course-single-content mt-25">
                        <div class="course-meta mt-none-30 ul_li mb-10">

                        </div>
                        <p><b>Simon Borg Barker </b>- <i>Student Welfare Officer</i></p>
                        <p>
                        If you’ve ever walked through the doors of our Main Campus, chances are the first friendly face you’ve seen is Simon’s! You might spot him deep in his emails, but don’t be fooled — Simon sees and notices everyone. As our Student Welfare Officer, he plays one of the most important roles in our school community. While he may occasionally check in with students about attendance, his work goes far beyond that.</p>
                        <p>At Ascencia, we believe that true success comes from feeling supported both inside and outside the classroom, and Simon is at the heart of that support. Whether it’s helping you sort out important documents, lending a listening ear, or connecting you with extra resources, Simon is always ready to help — calmly, kindly, and with wisdom that instantly puts you at ease.</p>

                        <p>To us, his colleagues, Simon is simply a joy to have around. His cheerful nature brightens even the busiest of days, and his legendary sweet tooth means there’s often something delicious in the office — sometimes for a reason, and sometimes just because! Thoughtful, generous, and endlessly dependable, Simon truly embodies the spirit of the Ascencia family.</p>
                        <p>Thank you, Simon, for being you — and for all the sweetness (both literal and figurative) you bring to our days! </p>

                    </div>
                </div>
                <div class="me-0 col-lg-4 mt-30">
                    <div class="tution-fees-image text-center">
                        <img src="/assets/img/bg/6.webp" class="w-75" alt="Simon Borg Barker Student Welfare Officer at Ascencia Malta staff portrait">
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-12 mt-30">
                <img src="/assets/img/bg/Picture1.jpg" class="w-100" alt="Ascencia Malta upcoming events calendar October 2025 to January 2026 student activities">
                </div>
                <p><b><i>Don’t forget to subscribe to our WhatsApp channel, where more updates are given regularly!</i></b></p>
            </div>

            <div class="hero-btns-news mt-30">
                <div class="btns ul_li_center heading">
                <h2 style="color: #fff;">English Tip of the Month</h2>
                </div>
            </div>
                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/bg/Picture2.jpg" class="newsletter-img" alt="English Tip of the Month
">
                    <p>Mind Your Modal Verbs!</p>
                    <p>When asking for help or making requests, using modal verbs makes your English polite and professional.</p>
                    <p >
                        <ul class="ps-3">
                        <li>  Could you help me with this? ✅</li>
                        <li>  Would you mind explaining this again? ✅</li>
                        <li> Can you help me with this?(informal, friendly) ✅</li>
                        <li> Avoid sounding too direct: “Help me with this.” ❌</li>
                        </ul>
                    </p>
                    <p>Tip: Modal verbs like could, would, and might are your best friends when you want to sound polite, confident, and clear — whether in emails, in class, or at work!</p>
                
                </div>


            </div>
        </section>




    </main>
    <!-- main area end  -->




@endsection
