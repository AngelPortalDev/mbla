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
            <h2 style="color: #fff;">JULY 2026</h2>
                </div>
            </div>
            <!-- breadcrumb end -->

            <section class="tution-fees pt-20 pb-60">
                <div class="container">
                    <div class="row align-items-center">
                      <div class="newsletter-content course-single-content mt-25">

                                <p class="mt-20">Another month, another newsletter — but this time, we're mixing things up! Instead of us doing all the talking about cohorts arriving, exam season, or graduation celebrations, we're handing the mic over to the people who matter most: our students.</p>
                                <p>We caught up with a few of them and asked:</p>
                               <ul class="xb-list list-unstyled mb-0">
                                    <li>
                                        <span>
                                            <img src="/assets/img/icon/check-2.svg" alt="" style="filter: brightness(0) invert(1); width: 15px; height: 15px">
                                        </span>
                                        <a href="/english-school/general-english" target="_blank" class="course-link" style="color: var(--color-primary);" onmouseover="this.style.color='var(--color-secondary)'" onmouseout="this.style.color='var(--color-primary)'">
                                           What's the best thing about studying in Malta?
                                        </a>
                                    </li>
                                    <li><span>
                                            <img src="/assets/img/icon/check-2.svg" alt="" style="filter: brightness(0) invert(1); width: 15px; height: 15px;">
                                        </span><a href="/english-school/business-english-course" target="_blank" class="course-link" style="color: var(--color-primary);" onmouseover="this.style.color='var(--color-secondary)'" onmouseout="this.style.color='var(--color-primary)'">What advice would you give a new international student?</a></li>
                                    <li>
                                        <span>
                                            <img src="/assets/img/icon/check-2.svg" alt="" style="filter: brightness(0) invert(1); width: 15px; height: 15px">
                                        </span>
                                        <a href="/english-school/general-english" target="_blank" class="course-link" style="color: var(--color-primary);" onmouseover="this.style.color='var(--color-secondary)'" onmouseout="this.style.color='var(--color-primary)'">
                                          What has surprised you the most about Malta?</a>
                                    </li>
                                      </ul>  
                                         <p class="mt-10">Keep reading to hear what they had to say!</p>     
                                </div>
                                <img src="/assets/img/news-letters/july-2026/1.jpg" alt="Student Tip: - Using AI Tools Fairly and Honestly at Ascencia Malta">

                                <h3 class="mt-30">Lina Chentouf, Morocco</h3>
                                <i><span class="course-meta__date">Bachelor in Computer Science</span></i>
                                <p class="mt-10">The best thing about studying in Malta is the welcoming and supportive environment. As an international student, I never felt alone. I had the opportunity to meet people from different cultures while receiving a quality education that helped me grow both academically and personally. And also you will be a good English speaker.</p>
                                <p class="mt-10">My advice is to stay open-minded, work hard, and never be afraid to ask for help. Studying abroad can be challenging at first, but it is also one of the most rewarding experiences. Take every opportunity to learn, make friends, and enjoy the journey.</p>
                                <p class="mt-10">What surprised me the most was the kindness and generosity of the people. During one of the most difficult periods of my life, Ascencia supported me with understanding, compassion, and encouragement. Your support meant so much to me, and I will always be grateful for the way you stood by me and helped me continue my studies despite the challenges I was facing.</p>
                                <h3 class="mt-30">Athira Ponthamara, India</h3>
                                <i><span class="course-meta__date">Undergraduate Certificate in Business English</span></i>
                                <p class="mt-10">The best thing is the multicultural environment. Learn and speak English Language easily.</p>
                                <p class="mt-10">Get your Tallinja bus card sorted out as soon as you arrive to save on travel. Be open minded and talk to everyone.</p>
                                <p class="mt-10">I was most surprised by how much is packed into such a small Island! There are festivals, historic sites and a beach around almost every corner.</p>
                                <h3 class="mt-30">Aashika Silwal, Nepal</h3>
                                <i><span class="course-meta__date">BBA</span></i>
                                <p class="mt-10">The best thing about studying in Malta is the opportunity to experience different cultures while receiving an international education. I also enjoy meeting students from many countries and improving my communication skills. I would advise new international students to be open to new experiences, manage their time well between studies and work, and not be afraid to ask for help when they need it. Making friends and exploring Malta also makes the experience more enjoyable. What surprised me the most is how safe and welcoming Malta is. I was also impressed by its beautiful coastline, rich history, and the fact that people from many different cultures live and study here together.</p>
                                <h3 class="mt-30">Penelope Fatima E. Abdoulaye, Ghana</h3>
                                <i><span class="course-meta__date">MBA in Leadership Excellence</span></i>
                                <p class="mt-10">One of the best things about studying in Malta is how practical and convenient it is for international students. The island’s size makes it easy to get around, with key locations being accessible and well connected through public transport and other logistics.</p>
                                <p class="mt-10">Another highlight has been studying at Ascencia. The teaching style encourages students to step outside their comfort zones, develop confidence, and actively participate in class discussions. I have seen classmates who were initially very shy grow into confident speakers, thanks to the supportive learning environment and the encouragement to contribute alongside students from diverse cultural backgrounds. It has been inspiring to witness and experience this personal growth.</p>
                                <p class="mt-10">My advice would be to embrace your Malta journey by creating your own experience. Try not to base your expectations solely on what you read online or hear from others. People often tend to share their challenges more than their positive experiences, but every student’s journey is unique.</p>
                                <p class="mt-10">Be open-minded, make the most of every opportunity, and explore beyond the classroom. Malta has so much to offer, and some of the most valuable experiences come from immersing yourself in the local culture, meeting new people, and discovering the island for yourself.</p>
                                <p class="mt-10">What surprised me the most is that Malta truly feels like a year-round holiday destination. The constant flow of tourists is remarkable and often makes the island feel much larger and more vibrant than its actual size.</p>
                                <p class="mt-10">Another thing that stood out to me is how common shared accommodation is. At first, it was surprising, but I came to understand that, given Malta’s size and growing population, it is a practical and efficient housing solution for many students and residents.</p>
                                
                                <h3 class="mt-30">Fatim Mansaray, Sierra Leone</h3>
                                <i><span class="course-meta__date">MBA in Leadership Excellence</span></i>
                                 <p class="mt-10">The best thing about studying in Malta is meeting people from different countries and cultures. It has helped me improve my communication skills and broaden my perspective.</p>
                                 <p class="mt-10">Be open to making new friends, manage your time well, and don’t be afraid to ask for help when you need it. Also, take time to explore Malta and enjoy the experience.</p>
                                 <p class="mt-10">I was surprised by how safe and welcoming Malta is. I also love its beautiful beaches, rich history, and the mix of different cultures.</p>

                                <h3 class="mt-30">Mohd Tariq, India</h3>
                                <i><span class="course-meta__date">Postgraduate Diploma in Leadership Excellence and Business Development</span></i>
                                <p class="mt-10">The best thing is the friendly environment and the opportunity to meet people from different countries.</p>
                                <p class="mt-10">Be confident, make new friends, and manage your time well. Explore Malta and enjoy your experience.</p>
                                <p class="mt-10">I was surprised by how safe, peaceful, and beautiful Malta is, especially the beaches and historic places.</p>

                                <h3 class="mt-30">Abdullah Yousuf Chowdhury, Bangladesh</h3>
                                <i><span class="course-meta__date">BBA</span></i>
                                <p class="mt-10">Quality of education is very good. Its top notch. There are more opportunities.</p>
                                <p class="mt-10">Bring enough money with you, at least for 3 months. Book house in advance. Make the bus card before you come.</p>
                                <p class="mt-10">It has some many places to visit. Must visit Malta during the festivals and roam around like a free soul.</p>

                                <p><b>To more memories and Milestones </b></p>

                            </div>

                    <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff;">Student Spotlights of the Month</h2>
                        </div>
                    </div>
                
                    <div class="newsletter-content course-single-content mt-25">
                          <h3 class="mt-30">Celebrating Success: Four students, One Achievement!</h3>
                          <p>Big congratulations are in order! Four of our students have successfully completed the Undergraduate Certificate in Business English at MQF Level 5 — a programme unique to Ascencia Malta that's quickly becoming a firm favourite among prospective students. Throughout the course, these students worked hard to build strong, professional-level English skills tailored to business settings.</p>
                            <p>Coming from different corners of the world, all four shared one thing in common: pure determination — and it clearly paid off!</p>
                           <h3 class="mt-30">Wahab Damilare Olayokun and Deborah Agbenu Abah</h3>
                           <p>Familiar faces from a previous newsletter, Wahab and Deborah have shown consistency and dedication throughout their journey. Both travelled all the way from Nigeria to study in Malta, each bringing their own personality to the classroom.</p>
                           <p>Wahab's natural way with words made him a standout communicator, both in class and beyond, while Deborah's quieter nature never stopped her from sharing her ideas and reaching her full potential.</p>
                          <img src="/assets/img/news-letters/july-2026/2.jpg" alt="" style="width: 45%;" class="newsletter-img-left">
                          <img src="/assets/img/news-letters/july-2026/3.jpg" alt="" style="width: 45%;" class="newsletter-img">     
      
                         </div>
                            <div class="newsletter-content course-single-content mt-25">
                                <h3 class="mt-30">Arisa Loata and Al. Amin Mattabor</h3>
                                <p>All the way from Thailand, Arisa began her journey with General English before moving on to the Business English certificate, powering through with hard work and motivation every step of the way. Joining her in celebration is Al. Amin Mattabor from Bangladesh, proof that determination — and the occasional sleepless night — really does pay off!</p>
                                <p>Their tutor, Chris Fenech, couldn't be prouder of all four — and honestly, neither could we!</p>
                                <p>A huge well done to each of you. We can't wait to see where your next chapter takes you, and remember: you'll always be part of the Ascencia family.</p>
                                <img src="/assets/img/news-letters/july-2026/4.jpg" alt="" style="width: 45%;" class="newsletter-img-left">
                                <img src="/assets/img/news-letters/july-2026/5.jpg" alt="" style="width: 45%;" class="newsletter-img">     
                            
                         </div>

                    <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">Staff Spotlight of the Month – Elena Zammit</h2>
                        </div>
                    </div>

                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/july-2026/ELENA-ZAMMIT.jpg" alt="Employee of the Month – Elena Zammit" class="newsletter-img">
                        <!-- <h2>Dear Students,</h2> -->
                        <p>Have you ever wondered what happens before an international student arrives in Malta and begins their journey at Ascencia Malta? Behind every successful student arrival lies months of careful planning, meticulous preparation, and unwavering dedication.</p>
                        <p>This month, we are delighted to shine the spotlight on <b>Elena Zammit</b>, our Visa Officer, whose hard work and commitment make all of this possible.</p>
                        <p>Elena plays a pivotal role in ensuring that prospective students successfully navigate the complex visa application process. She works closely with our international agents, providing them with the training and guidance they need on visa procedures, required documentation, and the correct use of the Identità portal for visa applications.</p>
                        <p>For many of our students, Elena is also the very first member of the Ascencia Malta team they meet—albeit virtually. From the moment they begin their application, she offers reassurance, guidance, and practical support, helping them prepare for appointments at the VFS Centre in their home country and for interviews conducted by Malta's Central Visa Unit. Her expertise, patience, and attention to detail play a vital role in helping students take the first step towards achieving their educational dreams.</p>
                        <p>Much of Elena's work takes place quietly behind the scenes, away from the day-to-day activity of the Institute. It is work that often goes unnoticed, yet it is fundamental to the success of our international admissions process. Without her dedication, many of the students who enrich our classrooms and community today would never have made it to Ascencia Malta.</p>
                        <p>Elena is also one of the very first employees to have joined Ascencia Malta, and throughout the years she has remained a constant source of professionalism, reliability, and commitment. Her loyalty to the Institute and her willingness to go the extra mile for both students and colleagues are qualities we deeply value and sincerely appreciate.</p>
                        <p>Elena, thank you for everything you do. Your hard work may often happen behind the scenes, but its impact is felt throughout the entire Institute. Today, we want you to know that your contribution is recognised, appreciated, and celebrated. We are proud to have you as part of the Ascencia Malta family.</p>
                        <strong><p>Congratulations on being our <b>Employee of the Month</b>—this recognition is truly well deserved.</p></strong>
                    </div>
                   
                    <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">Student Reminder!</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                        <p>With the new semester kicking off on 3 August, it's the perfect time to give current students a nudge — and give our incoming cohort a heads-up — about one of the most important parts of student life: attendance!</p>
                        <p>Showing up to lectures is one of your core responsibilities as a student. We keep detailed attendance records, and you'll need to request these when applying for your Temporary Residence Permit, so it really does matter. There are only two valid reasons for missing a lecture — being unwell or having an appointment with Identità — and in both cases, proof needs to be submitted to the school promptly so your absence can be marked as excused.</p>
                        <p>Running late counts too! Being punctual might seem small, but it adds up, so it's well worth building the habit of arriving on time. Think of it as practice — discipline and time management are skills that will serve you well long after your studies, especially in the professional world.</p>
                        <p>One last thing: your overall attendance is always taken into account, so staying on top of it is essential. Let's all do our part to meet the standards set by both the school and Identità!</p>
                    </div>
                         <img src="/assets/img/news-letters/july-2026/students.png" alt="Student Reminder!" >                       
                        </div>
                    </div>
                </div>
            </section>




    </main>
    <!-- main area end  -->




@endsection
