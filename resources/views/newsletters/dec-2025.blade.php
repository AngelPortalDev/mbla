@extends('layouts.app')

@section('content')
    <!-- Paste ONLY the page body content here -->

    <style>
        #pdfDisplay {
            height: 90vh;
            overflow-y: auto;
            /* background: #f3f3f3; */
            /* padding: 20px 0; */
            height: 90vh;
            overflow-y: scroll;
            scrollbar-width: none;
        }

        canvas {
            display: block;
            margin: 20px auto;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            background: #fff;
            border-radius: 6px;
            max-width: 100%;
            height: auto;
        }
        .banner {

            margin: 50px auto;
            padding: 30px 20px;

            text-align: center;
            position: relative;
        }

        .banner::before,
        .banner::after {
            content: "";
            position: absolute;
            left: 0;
            width: 100%;
            border-top: 2px dashed #999;
        }

        .banner::before {
            top: 10px;
        }

  .banner::after {
    bottom: 10px;
  }

  .banner p {
    color: #8b0000;
    font-size: 20px;
    font-style: italic;
    margin: 0;
    line-height: 1.5;
  }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.9.359/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.9.359/pdf.worker.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // wait until pdf.js is available
            if (!window.pdfjsLib) {
                console.error("PDF.js not loaded");
                return;
            }

            pdfjsLib.GlobalWorkerOptions.workerSrc =
                "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.9.359/pdf.worker.min.js";

            const pdfUrl = "{{ asset('assets/newsletters_PDFs/Dec2025_NewsLetter.pdf') }}";

            const container = document.getElementById("pdfDisplay");

            function loadPDF() {

                container.innerHTML = `
            <div style="text-align:center; padding:20px;">
                <div class="spinner-border text-primary"></div>
                <p>Loading PDF...</p>
            </div>
        `;

                pdfjsLib.getDocument(pdfUrl).promise.then(async function(pdfDoc) {

                    container.innerHTML = "";

                    const totalPages = pdfDoc.numPages;

                    for (let pageNo = 1; pageNo <= totalPages; pageNo++) {

                        const page = await pdfDoc.getPage(pageNo);

                        const viewport = page.getViewport({
                            scale: 1
                        });

                        // reduce zoom slightly
                        const containerWidth = container.clientWidth;

                        // add 0.8 factor to "zoom out"
                        let scale = (containerWidth / viewport.width) * 0.8;

                        // optional safety limits
                        scale = Math.min(scale, 1); // never zoom in too much
                        scale = Math.max(scale, 0.5); // never too small

                        const scaledViewport = page.getViewport({
                            scale
                        });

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

                }).catch(function(error) {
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
                        <h3 class="breadcrumb__title_sub"style="color: #fff;">MONTHLY</h3>
                        <h2 class="breadcrumb__title">NEWSLETTER</h2>
                        <!-- <p class="breadcrumb__desc">We are eager to give you the best education</p> -->
                    </div>
                </div>

            </section>
            <div class="hero-btns">
                <div class="btns ul_li_center">
                    <h2 style="color: #fff;">DECEMBER 2025</h2>
                </div>
            </div>
            <!-- breadcrumb end -->

            <section class="tution-fees pt-20 pb-120">
                <div class="container">
                    <div class="row align-items-center">
                        <!-- <div class="col-md-12">
                            <img src="{{ asset('/assets/img/news-letters/dec-2025/christmas-banner.webp') }}" class="w-100">

                        </div> -->

                        <div class="col-lg-12 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <!-- <h2>Dear Students,</h2> -->
                                <p>We have reached the final stretch of the year—the closing weeks of 2025. Some of you are
                                    still finding your rhythm in Malta after recently arriving, while others are now settled
                                    and beginning to see this island as a home away from home. Wherever you are, this moment
                                    invites us to pause, take stock of the months behind us, and prepare for the new chapter
                                    that 2026 will bring. </p>



                                <p>December naturally ushers in a festive atmosphere defined by family gatherings, abundant
                                    food, chocolates, and the excitement of gift-giving. Regardless of the faith you follow,
                                    the season carries an unmistakable sense of warmth, laughter, and connection. As staff,
                                    this is also a time to recognise the courage each of you demonstrated when choosing to
                                    leave your loved ones and step into a new academic and personal journey with us here at
                                    Ascencia. We commend your resilience, and we appreciate the trust you continue to place
                                    in us as partners in your growth. Even when perspectives differ, our intention remains
                                    unwavering: to provide the guidance, support, and safe space you deserve.</p>



                                <p>Beyond our school community, the festive spirit is palpable across Malta. Village streets
                                    and the capital city come alive with lights—transforming the island into something that
                                    feels remarkably close to the North Pole . As a predominantly Catholic nation, December
                                    is closely tied to the celebration of the birth of Jesus Christ, and Malta’s churches
                                    prepare diligently for this season. You may wish to visit the live crib in the town of
                                    Għajnsielem on the island of Gozo—now a staple attraction during the holidays .</p>

                            </div>

                        </div>
                        <div class="col-xl-6 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/2.1.webp') }}" alt="Christmas market in Malta with Ferris wheel and festive lights at night" class="w-100">
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/2.webp') }}" alt="Bethlehem f’Għajnsielem 2025 nativity scene with Mary, Joseph, and baby Jesus" class="w-100">
                            </div>
                        </div>
                        <div class="course-single-content mt-25">
                            <p>Christmas in Malta is not only rooted in faith but is also fundamentally about sharing
                                meaningful moments with family and friends. Naturally, these gatherings often unfold around
                                tables filled with festive dishes—whether lunches, dinners, or office celebrations. For
                                those with curious palates, here are some signature Maltese culinary highlights that define
                                the season:</p>
                        </div>
                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <h2>1. Roast Meats Lunches </h2>
                                <p>Families often anchor the meal with roast turkey, pork, or sometimes rabbit. These are
                                    usually positioned as the centrepiece, supported by rich gravies and winter vegetables.
                                </p>

                            </div>

                        </div>
                        <div class="col-xl-6 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/3.webp') }}" alt="Roast Meats Lunches" class="w-100">
                            </div>
                        </div>
                        <h2 class="heading-mob">2. Imbuljuta tal-Qastan </h2>
                        <div class="col-xl-6 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/4.jpg') }}" alt="Imbuljuta tal-Qastan" class="w-100">
                            </div>
                        </div>
                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <h2 class="heading-web">2. Imbuljuta tal-Qastan </h2>
                                <p>A classic Maltese chestnut-and-cocoa drink served hot after Midnight Mass. It’s thick,
                                    comforting, and treated almost as a “signature warm-down beverage” for the season.</p>

                            </div>

                        </div>
                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <h2>3. Qagħqa tal-Għasel </h2>
                                <p>A treacle ring pastry with spiced, dark honey-like filling. It’s a heritage dessert that
                                    tends to be deployed early in December and remains in rotation through the holidays.</p>

                            </div>

                        </div>
                        <div class="col-xl-6 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/5.jpg') }}" alt="Qagħqa tal-Għasel" class="w-100">
                            </div>
                        </div>
                        <h2 class="heading-mob">4. Timpana </h2>
                        <div class="col-xl-6 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/6.jpg') }}" alt="Timpana" class="w-100">
                            </div>
                        </div>
                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <h2 class="heading-web">4. Timpana </h2>
                                <p>A hearty baked macaroni pie—crowd-pleasing, uplifting, and often central to large family gatherings.
                                </p>

                            </div>

                        </div>
                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <h2>5. Pudina tal-Ħobż <br>

                                    (Bread Pudding) </h2>
                                <p>A resourceful dessert combining stale bread, cocoa, spices, and citrus zest. It’s seen as
                                    a sustainability-driven classic—zero waste before it was trendy.
                                </p>

                            </div>

                        </div>
                        <div class="col-xl-6 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/7.jpg') }}" alt="Pudina tal-Ħobż (Bread Pudding)" class="w-100">
                            </div>
                        </div>
                        <h2 class="heading-mob">6. Christmas Log <br>

                                    (Maltese Style) </h2>
                        <div class="col-xl-6 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/8.jpg') }}" alt="Christmas Log (Maltese Style)" class="w-100">
                            </div>
                        </div>
                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <h2 class="heading-web">6. Christmas Log <br>

                                    (Maltese Style) </h2>
                                <p>A no-bake chocolate-biscuit log with almonds or cherries. This is an import-turned-local
                                    staple, and it often plays the role of a flexible dessert you can showcase in any
                                    setting.</p>

                            </div>

                        </div>
                        <div class="course-single-content mt-25">
                            <p> There’s something for every taste, and we hope you’ll be on the lookout for these delicious
                                treats—just to make sure they find their way into your tummies!</p>



                            <p>On that sweet note, as the holidays draw near, take a moment to look back on everything
                                you’ve achieved this year—your milestones, your growth, and all the lessons along the way.
                                Whether you’re spending the break with family, friends, or your new community here in Malta,
                                we hope you enjoy all the little moments of joy that make this season so special. </p>



                            <p> From the bottom of our hearts, we wish you all a relaxing and joyful holiday! Have fun, take
                                care of yourselves, and we look forward to welcoming you back refreshed and full of energy
                                in 2026!</p>
                        </div>
                        <h4>To more memories and milestones</h4>
                        <h3 class="pt-4">Ascencia Team</h3>
                        <div class="col-md-12 mt-30 mb-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/9.webp') }}" alt="Ascencia team Christmas greeting with festive photo tree" class="w-100">
                            </div>
                        </div>
                    </div>

                    <div class="hero-btns-news">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff;">✨ STUDENT HIGHLIGHT ✨</h2>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        {{-- <div class="col-lg-12 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <!-- <h2>Dear Students,</h2> -->
                                <p>As we wrap up the year, we also celebrate the achievements of several students who are completing their academic journey with us. It’s time for us to say goodbye — and a warm “see you soon” — to Sofia, Abiude and Sergio.</p>

                            </div>
                        </div> --}}
                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content mt-25">
                                <div class="course-meta mt-none-30 ul_li mb-10">

                                </div>
                                <p>As we wrap up the year, we also celebrate the achievements of several students who are
                                    completing their academic journey with us. It’s time for us to say goodbye — and a warm
                                    “see you soon” — to Sofia, Abiude and Sergio.</p>
                                <p>Sofia, who joined us from Thailand over a year and a half ago, has been a constant source
                                    of positivity. Her friendly smile and gentle nature brightened everyone’s day. Through
                                    steady hard work and real dedication, she successfully completed the Undergraduate
                                    Certificate in Business English. We’re incredibly proud of how far she’s come and
                                    excited to see what she accomplishes next .</p>
                                <p>Abiude and Sergio, who travelled from Angola, set out to improve their English in just
                                    three months — and they absolutely rose to the challenge.</p>
                                <ul class="mx-3">
                                    <li>Abiude’s laugh could fill a room, and her energy brought so much life to

                                        her classes and to the whole team .</li>
                                </ul>
                            </div>

                        </div>
                        <div class="col-xl-6 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/10.webp') }}" alt="Students posing together in a classroom at Ascencia Malta during student highlight session" class="w-100">
                            </div>
                        </div>
                        <div class="mt-25">
                            <ul class="mx-3">
                                <li> Sergio, who started off a bit shy, quickly found his confidence and added

                                    his own charm and sense of humour to the group .</li>
                            </ul>

                        </div>
                        <div class="col-xl-6 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/11.webp') }}" alt="Student receiving certificate at Ascencia Malta with Christmas decorations" class="w-100">
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 mt-30">
                            <div class="tution-fees-image text-center">
                                <img src="{{ asset('/assets/img/news-letters/dec-2025/12.webp') }}" alt="Student proudly holding certificate at Ascencia Malta with festive background" class="w-100">
                            </div>
                        </div>
                        <div class="course-single-content mt-25">

                            <p>Together, they created such a positive and motivating atmosphere. We’re sure they’ll continue
                                to support and inspire their colleagues back home. We wish them both a safe trip back.</p>
                            <p>To all three of you: Remember that you will always be part of the Ascencia family. Thank you
                                for the energy, commitment, and heart you brought to our community. You will be truly
                                missed.</p>
                        </div>
                    </div>
                    <div class="hero-btns-news">
                        <div class="btns text-center">
                            <h2 class="text-white">✨ STAFF SPOTLIGHT ✨</h2>
                            <h4 class="text-white">Dr. Gianluca Abela</h4>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">

                        <img src="{{ asset('/assets/img/news-letters/dec-2025/13.jpg') }}" alt="STAFF SPOTLIGHT Dr. Gianluca Abela" class="newsletter-img">

                        <p>This month’s spotlight is shining bright on one of the true stars of our school – our
                            Academic Manager, Gianluca. As the mastermind behind all the planning for our Higher
                            Education students, his job is anything but easy, yet he handles it like a pro. With the
                            help of his fantastic team, he makes sure every single student gets the best possible
                            learning experience at our school. And yes, sometimes that means stepping in as the
                            “strict
                            one,” keeping everyone on track, reminding students of the rules and code of conduct. It
                            may
                            not always win him a popularity contest but remember – he’s doing it because he
                            genuinely
                            wants to see you cross that final finish line: Graduation!</p>


                        <p>Among colleagues, Gianluca is famous for his lightning-fast wit, great sense of humour,
                            and
                            his legendary stickers – no one is truly safe from those! No matter how urgent the
                            situation, you’ll never catch him panicking; his style is to stay cool, think clearly,
                            and
                            offer a smart, practical solution to any “crisis” that pops up. That calm approach rubs
                            off
                            on everyone and helps steady the ship. He’s also a fountain of wisdom, the kind of
                            colleague
                            you go to when you need to bounce around ideas, see things from a new angle, and walk
                            away
                            having learned something.</p>



                        <p>So, let’s raise a big Christmas cheer for our brilliant Academic Manager – a
                            quick-witted,
                            level-headed Head of Department, colleague, and friend. We’re all proud to work
                            alongside
                            you!</p>

                    </div>
                    <div class="hero-btns-news">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff;">✨ HOLIDAY TIP ! ✨</h2>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="newsletter-content course-single-content mt-25">
                            <img src="{{ asset('/assets/img/news-letters/dec-2025/14.jpg') }}" alt="Holiday Reset Tips" class="newsletter-img" >
                            <p>The holidays are the perfect time to hit the pause button, recharge, and come back in
                            January feeling refreshed and ready.</p>

                            <p>Here is a simple “Holiday Reset” you can try during your break.</p>

                            <h4 class="pb-1">Pause</h4>
                            <p>Each day of the holidays, choose just 5–10 minutes to fully switch off from school, social media, and obligations. Use this time to do something genuinely calming: enjoy a hot drink, listen to relaxing music, or simply sit quietly and notice what’s around you</p>
                            <h4 class="pb-1">Ground</h4>
                            <p>During your pause, take a moment to notice three things you can see, three things you can hear, and three things you can feel (like the warmth of a blanket or the chair under you). Then take 5 slow, deep breaths, and with </p>
                        </div>
                        <div class="col-xl-12 col-lg-12">
                            <div class="course-single-content">
                                <p>every exhale imagine letting go of one piece of school stress you’ve been carrying.</p>
                                <h4>Intend</h4>
                                <p>Before you go back to your day, choose one small action that will help you recharge: a short walk, a nap, reading for fun, drawing, or spending time with someone who makes you feel good. Think of it as an investment in your energy, so you return after the holidays more rested, focused, and ready to learn.</p>
                            </div>
                        </div>
                    </div>
                    <div class="banner">
                        <p>May the magic of the holidays fill your heart and home with happiness.</p>
                    </div>
                </div>

            </section>




        </main>
    @endsection
