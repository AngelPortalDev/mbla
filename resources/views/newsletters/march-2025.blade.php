@extends('layouts.app')

@section('content')
  <!-- Paste ONLY the page body content here -->

  <style>
    #pdfDisplay {
        height: 90vh;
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

    const pdfUrl = "{{ asset('assets/newsletters_PDFs/March2025_NewsLetter.pdf') }}";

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
           <h2 style="color: #fff;">MARCH 2025</h2>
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
                            <!-- <p><b>Dear Students,</b></p> -->
                            <p><b>Can you believe we’re already cruising through March 2025?</b> It feels like just yesterday we were celebrating the New Year, full of big dreams and resolutions! So, let’s check in-are you still on track with those goals? If not, don’t stress! Every day is a fresh start, and the journey is just as important as the destination.</p>

                            <p>The semester is now in full swing, and the energy on campus is <b>electric!</b> The corridors are buzzing with laughter, students are deep in discussion (or maybe just sharing the latest memes), and the team is working hard behind the scenes to keep everything running smoothly. Whether it’s keeping you motivated, planning for new arrivals, or handling those little bumps along the way, we’re here to make sure you have the best experience possible.</p>

                            <p>We know that studying abroad is no small feat. Many of you have travelled <b>thousands of miles</b>, leaving behind familiar comforts to embrace something entirely new. That takes <b>courage, resilience, and an open mind-all</b> qualities that will shape you far beyond your academic journey.</p>

                            <p>But here’s the thing: <b>education isn’t just about what happens in the classroom.</b> It’s about adapting to new surroundings, learning how people think, and understanding different cultural perspectives. These are the lessons that will open doors for you in ways you can’t yet imagine-personally, professionally, and beyond. So, take in every experience, big or small. Sometimes, the things that seem insignificant today might be the very insights that set you apart in the future.</p>

                            <p>With that in mind, let’s dive into this month’s highlights! We’ve got plenty to celebrate-so keep reading to find out what’s been happening at school and which students and staff have caught our attention! 😊</p>

                            <p>Until next time-keep pushing forward and embracing the journey!</p>
                            <p><b>To memories and milestones!</b> </p>
                            <p><b>Ascencia Team.</b></p>

                        </div>

                    </div>
                </div>

            <div class="hero-btns-news">
            <div class="btns ul_li_center heading">
            <h2 style="color: #fff; ">Student Highlights</h2>
            </div>
            </div>
                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/bg/Gang DI1.webp" alt="Ascencia Malta student Gang Di from China highlighting academic success and English learning journey in Malta" class="newsletter-img">
                    <!-- <h2>Dear Students,</h2> -->
                    <p>This month, we’re giving a huge round of applause to a student who’s been lighting up our classrooms since <b>July 2024-Gang Di!</b> </p>
                    <p>He <b>first joined Ascencia’s General English programme</b> with a quiet demeanour but a bright, unwavering smile. From day one, his dedication was crystal clear. As time passed, his hard work started turning heads, impressing both teachers and classmates alike!</p>
                    <p>Coming all the way from China with a big dream-to earn an Undergraduate degree in Business English-Gang Di took the leap and officially embarked on his course in November. And let us tell you, he’s been on a steady climb ever since! </p>
                    <p>His teacher, Chris, can’t stop singing his praises:</p>
                    <p><i>"GangDi has always demonstrated a serious commitment to learning, consistently arriving on time, actively participating in class discussions, and showing remarkable dedication to both English and Business English studies. On one occasion, he shared fascinating insights about his hometown, delivering a short educational video and thoughtfully answering questions from his captivated and curious classmates" </i></p>
                    <p>Students like Gang Di remind us why we love what we do. We’re beyond proud to be part of his journey and can’t wait to see him cross the finish line. Keep going, Gang Di-we’re cheering you on every step of the way!</p>
                </div>
                <div class="hero-btns-news mt-30">
                <div class="btns ul_li_center heading">
                <h2 style="color: #fff; ">Staff Spotlight</h2>
                </div>
                </div>


                <div class="newsletter-content course-single-content mt-25">
                    
                    <img src="/assets/img/bg/abel1.jpg" alt="Ascencia Malta staff spotlight featuring Abel, highlighting student life, marketing leadership, and campus experience in Malta" class="newsletter-img-left">
                    <p>This month, our spotlight shines on none other than our colleague <b>Abel</b>; the life and soul of the Ascencia family! You already know him: the friendly face that greets you at the door with a smile so warm it practically melts the morning frost! Abel isn’t just our unofficial welcome committee; he’s the mastermind behind all the fun that makes student life unforgettable.</p>
                    <p>From his calming aura to his unwavering loyalty, Abel is the empathetic heartbeat of our community. Need a photo snapped or a video captured at just the right moment? He’s on it faster than you can say “selfie!”And if you ever doubted his origins, just listen to his accent-it’s a playful reminder that he hails from the land of spaghetti, pizza, and vino (yes, Italy!).</p>

                    <p>Not only is Abel the creative genius behind our Student Life programme-designed to let you kick back and enjoy the vibrant social scene in Malta-but his passion for marketing and social media is nothing short of unstoppable. He’s the secret sauce that helps propel Ascencia into both local and international limelight.

                    <p>So here’s an affectionate shout-out: Abel, thank you for making every day at Ascencia a little brighter, a lot more fun, and undeniably memorable. Our students are lucky to have you leading the charge on this incredible journey!</p>
                </div>


                <div class="hero-btns-news mt-30" >
                    <div class="btns ul_li_center heading">
                    <h2 style="color: #fff;">March Magic: Spring, Sunshine & Carnival Cheer! </h2>
                    </div>
                </div>

                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/bg/Carnival 2.jpg" alt="Maltese Carnival parade in Valletta with colourful costumes and masks, showcasing cultural festivals and tourism in Malta" class="newsletter-img">
                    <p>March arrived in full swing, bringing with it an explosion of excitement across the island-from the vibrant energy of Carnival to the much-anticipated arrival of Spring!</p>

                    <p>If you're new to the island, you’ve probably noticed the dramatic shift in weather. In just a matter of days, that bone-chilling cold has made way for the gentle warmth of the sun. The days are getting longer, which can only mean one thing—we're inching closer to beach days and scouting the best seaside hangouts! Winter is melting away, and the fresh, lively spirit of Spring is in the air!</p>

                    <p>But the colours of Spring aren’t the only ones painting the island! 🎭 Carnival (il-Karnival in Maltese), held from February 28th to March 4th, turned Valletta into a dazzling spectacle of creativity and joy. From towering, hand-crafted floats to people of all ages dressed in the most spectacular costumes, the streets were alive with laughter and celebration.</p>
                </div>

                <div class="newsletter-content course-single-content mt-25">
                    
                        <img src="/assets/img/bg/Carnival 1.jpg" alt="Malta Carnival float with vibrant artistic design and performers, highlighting traditional festival celebrations and spring events" class="newsletter-img-left">
                        <p>Carnival has been a cherished Maltese tradition since 1535, dating back to the era of the Knights of St. John. Year after year, dedicated artists and enthusiasts pour their hearts into designing and building the iconic floats, a labour of love that takes nearly a year to perfect. Their passion, creativity, and commitment shine through in every parade, making Carnival an unforgettable experience!</p>

                        <p>For those lucky enough to witness this year’s festivities, we hope you soaked up every moment of the island’s vibrant tradition and culture. And if you missed it—don’t worry! Preparations for Carnival 2026 are already in motion, so next year promises to be just as spectacular!</p>
                        <p>Until then, enjoy the beauty of Spring, and let’s get ready for sunnier days ahead!</p>
                        <p>Don’t forget to subscribe to our WhatsApp channel, where more updates are given regularly!</p>
                </div>
                <div class="col-lg-12 d-flex align-items-center mt-30">
                        <div class="me-3 col-lg-6">
                            <img src="/assets/img/bg/Carnival 3.webp" class="img-fluid w-100"  alt="Colorful carnival parade with dancers in elaborate costumes performing during a traditional street festival in Valletta, Malta">
                        </div>
                        <div class="me-3 col-lg-6">
                            <img src="/assets/img/bg/Carnival 4.webp" class="img-fluid w-100"  alt="Vibrant carnival float featuring a tribal drummer sculpture at the Malta Carnival parade in Valletta">
                        </div>

                </div>
                <div class="hero-btns-news mt-30">
                    <div class="btns ul_li_center heading">
                    <h2 style="color: #fff; ">Students, here is another study tip that can work for some of you: </h2>
                    </div>
                </div>
                <div class="newsletter-content course-single-content mt-25">
                    <img src="/assets/img/bg/Picture1.1.jpg" alt="Students, here is another study tip that can work for some of you:" class="newsletter-img">
                    <p>It is called the Feynman Technique. For those of you who don’t know, Richard Feynman was a well-known American theoretical physicist, whose contributions to quantum mechanics and quantum electrodynamics were recognized when he was awarded a Nobel Prize in Physics in 1965. He was also famous for his engaging teaching style and his ability to break down complex concepts into simple, understandable ideas, making him an inspiration to teachers and students alike. So, have a look at his technique and see if it works for you:</p>
                    <p><b>•Explain Like You're Teaching</b>: Choose a topic you need to learn and write down everything you know about it as if you were teaching someone with no background in the subject.</p>
                    <p><b>•Identify Gaps</b>: When you struggle to explain a concept clearly, that’s a sign you need to review that part further.</p>
                    <p><b>•Simplify and Clarify</b>: Rewrite your explanation in simpler terms, using analogies or examples if possible.</p>
                    <p><b>•Review and Refine</b>: Go back to your study material to fill in any gaps, and repeat the process until you can explain the topic simply and confidently.</p>
                    <p>This method not only helps you identify exactly what you don’t understand but also reinforces your learning by teaching it in your own words. It’s a fun and engaging way to study that makes even complex subjects more manageable.</p>
                </div>
            </div>
        </section>




    </main>
    <!-- main area end  -->




@endsection
