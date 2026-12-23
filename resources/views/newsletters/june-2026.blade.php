@extends('layouts.app')

@section('content')
  <!-- Paste ONLY the page body content here -->

  <style>
    #pdfDisplay {
        height: 130vh;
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

    const pdfUrl = "{{ asset('assets/newsletters_PDFs/January2026_NewsLetter.pdf') }}";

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
                scale = Math.min(scale, 1);   // never zoom in too much
                scale = Math.max(scale, 0.5); // never too small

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
            <h2 style="color: #fff;">JUNE 2026</h2>
                </div>
            </div>
            <!-- breadcrumb end -->

            <section class="tution-fees pt-20 pb-60">
                <div class="container">
                    <div class="row align-items-center">
                      <div class="newsletter-content course-single-content mt-25">
                            <img src="/assets/img/news-letters/june-2026/tess-graduation-day.jpeg" alt="A Moment with the School Director By Dr Tess Giordmaina, School Director" class="newsletter-img">
                           <h2 style="margin-bottom: 0px;">A Moment with the School Director</h2>
                                <strong><span class="course-meta__date">By Dr Tess Giordmaina, School Director</span></strong>
                                <p class="mt-20">There are moments in the academic year that remind us why we chose to work in education, and for me, graduation is always one of them.</p>
                                <p>As I watched our graduates walk across the stage in May, I couldn&#39;t help but reflect on the incredible journeys that brought them there. Behind every certificate is a story that deserves to be celebrated. Stories of students who left their families and home countries, navigated unfamiliar environments, balanced studies with work, overcame challenges, and refused to give up on their goals.</p>

                                <p>What makes me most proud is not the qualification itself, but the growth that happens along the way. The confidence gained, the friendships formed, the resilience developed, and the courage shown when stepping outside one&#39;s comfort zone.</p>

                                <p>Moments like these remind me that Ascencia is much more than a place of learning. It is a community made up of people from different cultures, backgrounds, and experiences, all supporting one another as they work towards a brighter future.</p>

                                <p>As we move into another exciting month, I encourage you to make the most of every opportunity that comes your way. Study hard, stay focused on your goals, but also take time to enjoy the experience, build friendships, and create memories along the way. Some of the most valuable lessons happen outside the classroom.</p>

                                <p>Thank you for being part of the Ascencia Malta family. It is a privilege to watch so many talented individuals grow, succeed, and shape their futures, and I look forward to seeing what the months ahead will bring.</p>
                                <p><b>To more memories and Milestones </b></p>
                                                </div>
                        
                    </div>

                    <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff;">Student Spotlight – Sara Catalina Sanchez Rodriguez</h2>
                        </div>
                    </div>

                    <div class="newsletter-content course-single-content mt-25">
                            <img src="/assets/img/news-letters/june-2026/sara-student-of-the-month.jpg" alt="Student Spotlight – Sara Catalina Sanchez Rodriguez" class="newsletter-img">
                            <!-- <h2>Dear Students,</h2> -->
                            <p>Sara Catalina Sanchez Rodriguez is the kind of student who quietly but unmistakably renews a teacher’s sense of purpose. From the moment she enters the classroom, she brings with her a focused attentiveness that is both rare and inspiring. She listens actively, takes thoughtful notes, and follows each idea with genuine intellectual curiosity—it is almost possible to imagine her mind at work in real time, processing, connecting, and reflecting.</p>
                            <p>What truly distinguishes Sara is not only her evident thirst for knowledge, but the manner in which she approaches learning. Her participation is consistently meaningful, grounded in both professionalism and a deep sense of respect for others. She engages with her peers and instructors with sensitivity and empathy, contributing to a classroom environment that feels collaborative and enriching for everyone involved.</p>
                            <p>Academically, her work is a pleasure to read. Her writing is not only clear and well-structured, but also carries a sense of presence—an authenticity that reflects the care and energy she invests in every task. There is a noticeable integrity in her work, a commitment not just to completing assignments, but to fully understanding and expressing ideas with purpose.</p>
                            <p>Sara leaves a lasting impression as a student who does more than simply absorb information. She immerses herself in the learning process, approaching each lesson with intention and openness. It is this combination of intellectual engagement, emotional intelligence, and dedication that makes her a truly deserving Student of the Month.</p>    
                    </div>
                    <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">Employee of the Month – Cerise Galea</h2>
                        </div>
                    </div>

                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/june-2026/cerise-galea-emp-of-the-month.jpg" alt="Employee of the Month – Cerise Galea" class="newsletter-img-left">
                        <!-- <h2>Dear Students,</h2> -->
                        <p>Every month, we eagerly await the release of the newsletter to read the latest articles and discover who has been recognised as Student of the Month and Employee of the Month. This task has always been entrusted to our one and only Cerise Galea, Assistant Director of Studies, who, month after month, gathers information, coordinates contributions, and carefully crafts each article.</p>
                        <p>This June, however, we decided to take matters into our own hands. We believe that this month, Cerise herself deserves to be recognised as Employee of the Month.</p>
                        <p>Cerise is one of the early birds at Ascencia Malta. Day after day, she is the first to arrive, ensuring that everything is organised, prepared, and ready so that our students can enjoy the best possible learning experience. While her official responsibility is overseeing the English School at Ascencia Malta, anyone who knows Cerise is aware that her dedication extends far beyond the boundaries of her role.</p>
                        <p>Always willing to lend a hand, offer guidance, or step in wherever needed, Cerise plays an active part in many areas of the Institute, helping to ensure that daily operations run smoothly and efficiently. Her ability to combine long-term vision with practical problem-solving makes her an invaluable asset to Ascencia Malta.</p>
                        <p>More importantly, Cerise's commitment, professionalism, and genuine care for both colleagues and students make her a pleasure to work with and a source of support for everyone around her. For all these reasons and many more, we believe that this month the title of Employee of the Month belongs to Cerise Galea.</p>
                        <strong><p>Congratulations, Cerise, and thank you for everything you do at Ascencia Malta.</p></strong>
                    </div>
                   
                    <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">Student Tip: - Using AI Tools Fairly and Honestly at Ascencia Malta</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                        <p>At Ascencia Malta, AI tools can be useful, but they must never replace your own work. You may use AI to help you understand difficult ideas, prepare before or after class, support your research, check grammar and spelling, and organise your notes.</p>
                        <p>However, you must not use AI to write your essays, reports, projects, reflective tasks, or exam answers, and you cannot use AI during tests, quizzes, or any timed assessments.</p>
                        <p>You also cannot use AI instead of attending classes or taking your own notes. All assignments must be written by you, and if you use AI in an allowed way, you must clearly mention this in your work. If you use AI in the wrong way, it is considered academic misconduct.</p>
                    </div>
                         <img src="/assets/img/news-letters/june-2026/academic-Integrity.png" alt="Student Tip: - Using AI Tools Fairly and Honestly at Ascencia Malta" >                       
                        </div>
                    </div>
                </div>
            </section>




    </main>
    <!-- main area end  -->




@endsection
