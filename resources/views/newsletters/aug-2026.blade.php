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
            <h2 style="color: #fff;">AUGUST 2026</h2>
                </div>
            </div>
            <!-- breadcrumb end -->

            <section class="tution-fees pt-20 pb-60">
                <div class="container">
                    <div class="row align-items-center">
                      <div class="newsletter-content course-single-content mt-25">
                                 <h2>Meet Cenia the Donkey: learning with patience, perseverance, and purpose</h2>
                                    </div>

                     <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/aug-2026/Picture2.jpg" alt="Cenia the Donkey" class="newsletter-img">
                        <!-- <h2>Dear Students,</h2> -->
                              <p>Ascencia Malta is proud to introduce its mascot, Cenia the donkey, chosen intentionally to challenge a common stereotype. In popular culture, the donkey is often seen as a symbol of slowness or lack of intelligence. In reality, donkeys are thoughtful, resilient, observant, and highly intelligent animals.</p>
                     
                            <p>With this mascot, Ascencia Malta communicates a simple but powerful message: we are breaking stereotypes, because we believe that everyone can learn when given the right opportunity.</p>
                                <p>Our donkey represents all the people who do not believe in themselves, because that is what they were told, or because they were never given the opportunity to learn. Ascencia Malta is here to break the barriers that hinder growth and learning and to prove that, with the right method, patience, and the right tools, learning is achievable.</p>
                        
                        <p><b>Cenia</b>, the mascot, embodies the spirit behind our bold statement:</p>
                        <h3 class="mt-30">We empower everyone to learn.</h3>
                        <p>This is the Ascencia Malta promise: making learning clear, accessible, and achievable for everyone</p>
                        <p>The donkey therefore becomes a symbol of:</p>
                          <ul class="xb-list list-unstyled mb-0">
                                    <li>
                                        <span>
                                            <img src="/assets/img/icon/check-2.svg" alt="" style="filter: brightness(0) invert(1); width: 15px; height: 15px">
                                        </span>
                                        <a href="/english-school/general-english" target="_blank" class="course-link" style="color: var(--color-primary);" onmouseover="this.style.color='var(--color-secondary)'" onmouseout="this.style.color='var(--color-primary)'">
                                         Perseverance
                                        </a>
                                    </li>
                                    <li><span>
                                            <img src="/assets/img/icon/check-2.svg" alt="" style="filter: brightness(0) invert(1); width: 15px; height: 15px;">
                                        </span><a href="/english-school/business-english-course" target="_blank" class="course-link" style="color: var(--color-primary);" onmouseover="this.style.color='var(--color-secondary)'" onmouseout="this.style.color='var(--color-primary)'">Accessible learning</a></li>
                                    <li>
                                        <span>
                                            <img src="/assets/img/icon/check-2.svg" alt="" style="filter: brightness(0) invert(1); width: 15px; height: 15px">
                                        </span>
                                        <a href="/english-school/general-english" target="_blank" class="course-link" style="color: var(--color-primary);" onmouseover="this.style.color='var(--color-secondary)'" onmouseout="this.style.color='var(--color-primary)'">
                                          Practical intelligence</a>
                                    </li>
                                      <li>
                                        <span>
                                            <img src="/assets/img/icon/check-2.svg" alt="" style="filter: brightness(0) invert(1); width: 15px; height: 15px">
                                        </span>
                                        <a href="/english-school/general-english" target="_blank" class="course-link" style="color: var(--color-primary);" onmouseover="this.style.color='var(--color-secondary)'" onmouseout="this.style.color='var(--color-primary)'">
                                         Hands‑on experience</a>
                                    </li>
                                      </ul> 
                                        <p class="mt-30">Friendly, curious, and determined, <b>Cenia</b> accompanies students on their learning journey, showing that learning is not about innate talent, it’s about the right method, the right support, and the determination to keep going.</p>
                                       
                     </div>
                    <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff;">August in Malta</h2>
                        </div>
                    </div>
                
                    <div class="newsletter-content course-single-content mt-25">
                        <p>August is one of the most vibrant and eagerly anticipated months of the year in Malta. With long, sunny days and warm Mediterranean evenings, it is a time when families and friends make the most of the summer by visiting the beach, enjoying outdoor activities, staying out till late, and spending quality time together.</p>
                         <p>The month is also synonymous with the traditional Maltese festi, when towns and villages are beautifully decorated with colourful lights, banners, and flowers to celebrate the town’s patron saint. The celebrations include marching bands, religious processions, local delicacies, and spectacular fireworks, bringing communities together in a unique celebration of Maltese culture and heritage.</p>
                          <p>One of the highlights of the month is the Feast of Santa Marija on the <b>15th August</b>, a public holiday celebrated in seven localities across the Maltese Islands. The real charm of Santa Marija is that it is not one feast, but seven, celebrated simultaneously by Mqabba, Qrendi, Mosta, Attard, Gudja, Ghaxaq, and Victoria in Gozo, and every one of them believes with total confidence that theirs is the best. Moreover, Dingli and Mgarr celebrate it a week later to allow people from neighbouring towns and villages to come to their festa.  Beyond its religious significance, this date also marks one of the most important moments in Malta's history.</p>
                          <h3 class="mt-30">The Santa Marija Festa in Mosta</h3>
                         <img src="/assets/img/news-letters/aug-2026/Picture4.jpg" alt="" style="width: 45%;" class="newsletter-img-left">
                          <img src="/assets/img/news-letters/aug-2026/Picture3.jpg" alt="" style="width: 45%;" class="newsletter-img">     
                        
                         </div>
                            <div class="newsletter-content course-single-content mt-25">
                            <p>On 15th August 1942, during the Second World War, the <b>Santa Marija Convoy</b> reached Malta after a perilous journey through enemy attacks. At a time when the islands were facing severe shortages of food, fuel, and essential supplies, the arrival of the convoy, particularly the tanker Ohio, brought renewed hope and helped Malta survive one of the darkest periods in its history. Today, the Santa Marija Convoy is remembered as a symbol of courage, resilience, and the determination of the Maltese people.</p>
                            <p>Whether enjoying a traditional village feast, relaxing by the sea, or reflecting on Malta's rich history, August beautifully captures the spirit, culture, and resilience of the Maltese Islands.</p>
                              <h3 class="mt-30">The 1942 Santa Marija Convoy</h3>
                               <img src="/assets/img/news-letters/aug-2026/wmremove-transformed.png" alt="The 1942 Santa Marija Convoy" >   
                         </div>

                    <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">August at Ascencia Malta</h2>
                        </div>
                    </div>

                   <div class="newsletter-content course-single-content">
                          <p class="mt-25">August is always an exciting month at Ascencia Malta! While Malta comes alive with the vibrant colours, music, and celebrations of the summer festi, our campus is equally busy preparing to welcome the newest members of the Ascencia Malta family.</p>
                          <p>This month, we are delighted to welcome more than <b>40 new students</b> from around the world, all embarking on exciting new academic journeys. Whether they are joining us to improve their Business English, pursue a <b>Bachelor's in Business Administration</b>, or begin a <b>Master's in Computer Science</b>, each student brings with them new experiences, cultures, and aspirations that enrich our learning community.</p>
                          <p>Behind the scenes, our Academic and Administrative teams have been working tirelessly to ensure everything is ready for a smooth start to the semester. From preparing classrooms and timetables to organising student support services and welcoming activities, every detail has been carefully planned to make our new students feel at home from their very first day.</p>  
                          <p>Classes officially begin on <b>3rd August</b>, and we look forward to seeing all students attend their scheduled lectures, meet their lecturers, and begin the next chapter of their educational journey.</p>
                          <p>To help our new arrivals settle into life at Ascencia Malta and in Malta itself, an <b>Orientation Meeting</b> will be held on <b>11th August</b>. Attendance is compulsory for all new students, as the session will provide essential information about academic life, student support services, and everything they need to make the most of their time with us.</p>
                          <p>Of course, at Ascencia Malta, we believe that students’ lives are about much more than lectures and assignments. Building friendships, experiencing new cultures, and creating lasting memories are just as important. That's why we are excited to host our <b>Welcome Party on 26th August.</b> This will be a fantastic opportunity for students to meet classmates, make new friends, and enjoy an evening of fun in a relaxed and welcoming atmosphere.</p>
                          <p>To all our new students, welcome to Ascencia Malta! We look forward to supporting you throughout your academic journey and helping you make the most of every opportunity that lies ahead. Here's to a successful semester, new friendships, and an unforgettable experience in Malta!</p>
                          <img src="/assets/img/news-letters/aug-2026/Picture6.jpg" alt="" style="width: 45%;" class="newsletter-img-left">
                          <img src="/assets/img/news-letters/aug-2026/Picture7.jpg" alt="" style="width: 45%;" class="newsletter-img">     
      
                         </div>
                   
                    <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">Let's hear what our students have to say!</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/aug-2026/Picture8.jpg" alt="Yvonne Appiah-Adjei" class="newsletter-img-left">
                        <h3>MY EXPERIENCE IN MALTA AS A STUDENT OF ASCENCIA MALTA- Yvonne Appiah-Adjei</h3>
                        <p>“A journey of a thousand miles begins with a single step." This ancient proverb truly hits home for me as I think back on my move from the lively streets of Accra, Ghana, to the shores of Malta. I have always dreamt of studying abroad. After a lot of careful thought, I chose Malta, a decision I have absolutely no regrets about.</p>
                        <p>Moving from West Africa to Malta was a huge step, but the welcoming locals and rich culture, coupled with the fact that Malta is an English-speaking country, made me feel right at home. This move has completely reshaped both my personal life and my career goals.</p>
                        <p>I moved to Malta mainly to study for a Postgraduate Diploma in Human Resource Management at Ascencia Malta. Before this, I spent years managing executive offices and corporate communications in Ghana. That experience made me realise that to continue to grow my career, I needed a solid, modern foundation in organisational development. Ascencia has given me exactly that, from Strategic talent acquisition and Labour law to Public Speaking and Professional Development. This program has not only improved my HR skills but has also given me a completely new perspective on human resource development.</p>
                        <p>Living and studying here has shown me that personal growth happens when you push through challenges. It isn’t easy to balance schoolwork with exploring a completely new country, but it is incredibly rewarding. I have loved combining my Ghanaian work ethic with the fresh, creative ideas I am learning in Malta.</p>
                        <p>As my time here continues, I am so grateful for the chance to add my voice to the community and share my background. A huge thank you to the Ascencia Malta team for giving me this space to share my story. Every single step of this long journey has been completely worth it.</p>
                     
                    </div>
                </div>
                <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">20 Questions to get to know the person behind the role:</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                            <img src="/assets/img/news-letters/aug-2026/Picture9.1.jpg" style ="width: 60%;"alt="Reuben Esposito" class="newsletter-img">
                            <h2>Reuben Esposito</h2>
                            <h3>Ascencia Malta’s New HR Administrator </h3>
                            <p>1. What is your idea of perfect happiness?<br><b>Being healthy, in peace and surrounded by loved ones</b></p>
                            <p>2. What is your greatest extravagance?<br><b>Good food and travelling experiences</b></p>
                             <p>3. What is your current state of mind? <br><b>Anxious but Hopeful</b></p>
                            <p>4. What do you consider the most overrated virtue?<br><b>Being always right</b></p>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="course-single-content mt-25">
                            <p>5. On what occasion would you lie?<br><b>To avoid hurting someone unnecessarily</b></p>
                            <p>6. What is the quality you most like in a man or woman?<br><b>Kindness and honesty</b></p>
                            <p>7. Which words or phrases do you most overuse?<br><b>To be honest</b></p>
                            <p>8. What or who is the greatest love of your life?<br><b>My husband</b></p>
                            <p>9. When and where were you happiest?<br><b>On my honeymoon in Bali</b></p>
                            <p>10. If you could change one thing about yourself, what would it be?<br><b>Being more confident</b></p>
                            <p>11. What do you consider your greatest achievement?<br><b>Graduating from University</b></p>
                            <p>12. If you were to die and come back as a person or a thing, what would it be?<br><b>A bird, to experience freedom</b></p>
                            </div>
                        </div>

                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content">
                                 <p>13. What is your most treasured possession?<br><b>My dogs</b></p>
                                 <p>14. What is your favourite occupation?<br><b>Teaching</b></p>
                                 <p>15. What is your most marked characteristic?<br><b>Cooperative</b></p>
                                 <p>16. What do you most value in your friends?<br><b>Trust</b></p>
                                 <p>17. Who is your hero of fiction?<br><b>Sherlock Holmes</b></p>
                                 <p>18.Where would you most like to live?<br><b>Somewhere warm near the ocean</b></p>
                                 <p>19. What is it that you most dislike?<br><b>Rudeness</b></p>
                                 <p>20. What is your greatest regret?<br><b>Not taking more risks earlier</b></p>


                            </div>
                        </div>
      <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">What’s On:</h2>
                        </div>
                    </div>

                   <div class="newsletter-content course-single-content">
                         <h3 class="mt-20">In Malta: For detailed information, click on the link below</h3>
                         <p class="mt-25"><a href="https://www.visitmalta.com/en/events-in-malta-and-gozo/" target="_blank" rel="noopener noreferrer">https://www.visitmalta.com/en/events-in-malta-and-gozo/</a></p>
                         <h3 class="mt-20">At Ascencia Malta</h3>
                        <p>3/08/2026: - New Semester</p>
                        <p>11/08/2026: - Orientation meeting</p>
                        <p>21/08/2026: - Students’ Meeting: - Your Voice Matters</p>
                        <p>26/08/2026: - Welcome Party</p>
                        <p>30/08/2026: - Football Match</p>
                        <p>Let’s meet again in September with more news from Ascencia Malta!</p>

                        </div>
                    </div>
                 </div>
                </div>
            </section>




    </main>
    <!-- main area end  -->




@endsection
