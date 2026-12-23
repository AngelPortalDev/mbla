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
            <h2 style="color: #fff;">JANUARY 2026</h2>
                </div>
            </div>
            <!-- breadcrumb end -->

            <section class="tution-fees pt-20 pb-120">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-12 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <h2>Welcome to 2026!</h2>
                                <p>After all the festivities and a well-deserved rest, many of the students are back in class, while others are busy preparing for their upcoming exams. We hope that the new year has brought with it a boost of much-needed energy and motivation which will see them through these exams. Wishing all our students the very best of luck – we’re always here on the sidelines, cheering them on as they shine and succeed!</p>

                                <p>In the meantime, we would also like to welcome the new students who have just arrived in Malta and are ready to start their Higher Education journey at the end of January. As they have started settling down to their new life, navigating their way around the island, they also joined the ASCEND Pathway Programme, in preparation for their academic studies. This programme is a stepping stone for them in all aspects and eases their transition into the Higher Education journey.</p>

                                <p>Our English students also returned to class on the 5th of January. Although we bid farewell to some students in December, which is always bittersweet, this month brought the arrival of new students, who have embarked on their English journey, and we couldn’t be more excited to welcome them!</p>

                                <p>January always brings with it a sense of a new beginning. New Year’s resolutions are in full force and a sense of hope to make changes for the better move us forward.</p>

                                <p>Here at Ascencia Malta, we are all geared up and looking forward to welcoming new students who will be joining us from all over the world, ready to continue supporting our current students who have already started their educational journey with us and also building more partnerships across the globe!</p>

                                <p>So, stay tuned in the coming months to keep abreast with all that is happening here at Ascencia Malta!</p>
                                <p><b>To memories and milestones </b></p>
                                <p><b>Ascencia Team</b></p>

                            </div>
                        </div>
                        {{-- <div class="col-xl-5 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="/assets/img/bg/hell-spring.png" alt="">
                            </div>
                        </div> --}}
                    </div>

                    <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff;">STAFF SPOTLIGHT - Christopher Fenech – English Teacher</h2>
                        </div>
                    </div>

                    <div class="newsletter-content course-single-content mt-25">
                            <img src="/assets/img/bg/1.webp" alt="STAFF SPOTLIGHT - Christopher Fenech – English Teacher" class="newsletter-img">
                            <!-- <h2>Dear Students,</h2> -->
                            <p>We are shining our January spotlight on one of our colleagues in the English Department – Chris.</p>
                            <p>Chris is one of the most dedicated teachers we have had the pleasure to work with. He is meticulous in everything he does and is always ready for a challenge. He has a quiet demeanour and will often be observed in his classroom preparing for his lesson with unwavering concentration. Chris leads by example and gains the respect of all his students. However, don’t be fooled by his apparent shyness; deep down Chris has a hidden prankster, who is always waiting for the right moment to emerge😊</p>
                            <p> He also has one of the most interesting hobbies – studying. This thirst for knowledge pushes Chris forward</p>
                            <p>and you will find that he is always taking a course or exam on varied subjects – just because!</p>
                            <p>January is also his birthday month, and this is where we witnessed the students’ admiration and respect for him – they came together to surprise him with a cake and well wishes! The energy in the room felt familial and in such environments our students can only thrive.</p>
                            <p>Thank you Chris, for always putting our students first. We appreciate your hard work and are honoured to work side by side with you!</p>
                    </div>
                    <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">STUDENT SPOTLIGHT - Aashika Tamang</h2>
                        </div>
                    </div>

                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/bg/2.webp" alt="STUDENT SPOTLIGHT - Aashika Tamang" class="newsletter-img-left">
                        <!-- <h2>Dear Students,</h2> -->
                        <p>Sometimes, a student arrives and immediately leaves an impact!</p>

                        <p>This is the case with Aashika Tamang. Fresh on the island, Aashika has been here just 2 months, yet she has already left a positive impact on her lecturer and classmates alike. While many people travel to her country to visit Mount Everest, Aashika journeyed our way, from her homeland Nepal, to pursue a Bachelor’s in Business Administration.</p>

                        <p>She has been attending the ASCEND Pathway Programme and diligently preparing for the January intake since she arrived.  Her lecturer mentioned that despite being only 20 years old, Aashika has already demonstrated a professional approach that is inspiring</p>

                        <p>to those around her. Her intelligence was also exemplified by a presentation she delivered to the class.</p>

                        <p>Well done Aashika for being so committed to your studies. We look forward to seeing you achieve great things and are behind you every step of the way!</p>
                    </div>
                    <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">UPCOMING EVENTS!</h2>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-lg-12 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <!-- <h2>Dear Students,</h2> -->
                                <p>There are many informative and fun events lined up for the month of February:</p>
                                <p><b>4 February – World Cancer Day</b></p>

                                <p>Martina Fenech, a member of Puttinu Cares, will be visiting Ascencia Malta in Paris for a Cancer Awareness session.</p>

                                <p><b>Date and Time: Monday, 2nd February at 9:00 AM</b></p>

                                <p>All students are urged to come and participate in this session</p>
                                <hr>
                                <p><b>9–10 February – School Holidays</b></p>

                                <p>Public Holiday: Feast of St. Paul’s Shipwreck</p>
                                <hr>
                                <p><b>12–14 February – Valentine’s Day</b></p>

                                <p>Activity: Leave a message for your ''secret love''.</p>
                                <hr>
                                <p><b>13–17 February – Carnival</b></p>

                                <p>Start thinking about your costume!</p>

                                <hr>
                                <p><b>17 February – Ramadan</b></p>
                                <p>Ramadan is expected to begin on the evening of Wednesday 18th February so we will be celebrating with you all the day before. Activity: Pizza and Pastizzi in the cafeteria in Paris.</p>
                                <hr>
                                <p><b>20 February</b></p>

                                <p>World Day of Social Justice</p>
                                <hr>
                                <p text-align="center"><b>Stay tuned to our Whatsapp Channel, emails and noticeboards for more information on the above events. We hope to see you all participate!</b></p>
                            </div>
                        </div>
                    </div>
                    <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">STUDY TIP! - Discover your learning style: Unlock Smarter studying</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/bg/3.webp" class="w-30 newsletter-img study-tip-img" alt="STUDY TIP! - Discover your learning style: Unlock Smarter studying">
                                    <!-- <h2>Dear Students,</h2> -->
                        <p>Ever feel like you're studying hard, but the information just isn't sticking? For busy adult learners, pinpointing your unique learning style can transform frustrating study sessions into efficient, effective ones.</p>
                        <p>This quick guide helps you identify whether you're a visual, auditory, kinesthetic, or reading/writing learner—and how to leverage it for better results.</p>
                    </div>
                    <div class="hero-btns-news pe-2 mt-30" >
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">Take the Quick Quiz</h2>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <!-- <h2>Dear Students,</h2> -->
                                <p>Answer these five questions to reveal your style. Tally your choices (A, B, C, or D) for the dominant letter.</p>
                                <p>
                                <b>During a lecture, you:</b>
                                <ol type="A">
                                    <li> Sketch diagrams or watch demos.</li>
                                        <li>Listen closely and discuss aloud.</li>
                                        <li>  Take detailed notes or fidget with objects.</li>
                                        <li> Read handouts and underline key phrases.</li>
                                </ol>
                                </p>
                                <b>To remember a phone number, you:</b>
                                <ol type="A">
                                    <li> Picture it in your mind.</li>
                                        <li>Repeat it out loud.</li>
                                        <li>   Write it down multiple times.</li>
                                        <li> Jot it in lists or associate with words.</li>
                                </ol>
                                </p>
                                <b>In a group project, your strength is:</b>
                                <ol type="A">
                                    <li> Creating charts or visuals.</li>
                                    <li>Brainstorming through talk.</li>
                                    <li>  Building models or prototypes.</li>
                                    <li> Researching and summarizing text.</li>
                                </ol>
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <!-- <h2>Dear Students,</h2> -->
                                <p>
                                <b>You solve problems best by:</b>
                                <ol type="A">
                                    <li> Visualizing scenarios.</li>
                                        <li>Talking through options.</li>
                                        <li> Hands-on trial and error.</li>
                                        <li>  Listing pros and cons.</li>
                                </ol>
                                </p>
                                <b>Free time studying means:</b>
                                <ol type="A">
                                    <li>  Watching videos or mind mapping.</li>
                                        <li>Podcasts or study buddies.</li>
                                        <li>   Flashcards you flip or walk-and-talk.</li>
                                        <li> Quiet reading with highlighters.</li>
                                </ol>
                                </p>
                            </div>
                        </div>

                        <div class="hero-btns-news pe-2">
                            <div class="btns ul_li_center heading">
                                <h2 style="color: #fff;">UPCOMING EVENTS!</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-lg-12 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <!-- <h2>Dear Students,</h2> -->
                                <p><b>Mostly A's: Visual Learner</b></p>

                                <p>Use colours, diagrams, and apps like mind maps during commutes or breaks. Pair textbooks with infographics for twice the retention without extra time.</p>

                                <p><b>Mostly B's: Auditory Learner</b></p>

                                <p>Record lectures for playback on drives or explain concepts to a voice memo. Join online forums to discuss—perfect for fitting study into your workday.</p>

                                <p><b>Mostly C's: Kinesthetic Learner</b></p>

                                <p>Study while walking, use fidget tools, or teach via role-play. Turn notes into physical flashcards for tactile review amid other duties.</p>

                                <p><b>Mostly D's: Reading/Writing Learner</b></p>

                                <p>Rewrite summaries in your words, create bullet lists, or blog key points. Excel at translating audio lectures into personal journals.</p>


                                <p>No learning style is inherently good or bad. We are all different and so are our preferred ways to learn. Mixing styles creates a more balanced approach to studying. Prioritise your top style to minimise wasted effort—adults retain 75% more when methods match.</p>


                                <p>So, experiment with your learning styles this week and track your progress. You never know! You might discover that your past habits were holding you from reaching your full potential. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>




    </main>
    <!-- main area end  -->




@endsection
