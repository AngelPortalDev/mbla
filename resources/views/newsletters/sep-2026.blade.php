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
                         <img src="/assets/img/news-letters/sep-2026/Pic1.21.png"alt="Tess Giordmaina" class="newsletter-img-sep">
                        <h3 class="breadcrumb__title_sub"style="color: #fff;" >MONTHLY</h3>
                        <h2 class="breadcrumb__title">NEWSLETTER</h2>   
                            
                        <!-- <p class="breadcrumb__desc">We are eager to give you the best education</p> -->
                    </div>
                </div>

            </section>
            <div class="hero-btns">
                <div class="btns ul_li_center">
            <h2 style="color: #fff;">SEPTEMBER 2026</h2>
                </div>
            </div>
            <!-- breadcrumb end -->

            <section class="tution-fees pt-20 pb-60">
                <div class="container">
                    <div class="row align-items-center">
                      <div class="newsletter-content course-single-content mt-25">
                            <h3>Think Outside the Box and Be the Donkey!</h3>
                                <p>In what felt like the blink of an eye, September has arrived, bringing with it the promise of slightly cooler days and, fingers crossed, a little less humidity!</p>
                                <p>Last month at Ascencia Malta, our newest team member certainly created quite a buzz. Cenia the Donkey sparked plenty of conversations, and while many loved our new mascot, others questioned why we had chosen a donkey to represent everything Ascencia Malta stands for. The answer is simple: because we believe in challenging stereotypes.</p>
                                <p>For far too long, donkeys have been unfairly labelled as stubborn, unintelligent, or slow. In reality, nothing could be further from the truth. Donkeys are remarkably intelligent animals, capable of solving problems at levels comparable to dogs and even dolphins. They possess exceptional memories, remembering people and places years after encountering them. They are resilient, patient, observant, and incredibly dependable. Rather than reacting impulsively, donkeys carefully assess situations before making decisions, a quality that reflects wisdom rather than stubbornness.</p>  
                            </div>

                     <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/sep-2026/Pic1.1.png" alt="Cenia the Donkey" class="newsletter-img-left-sep">
                        <!-- <h2>Dear Students,</h2> -->
                            <p>Studies have shown that donkeys show signs of intelligence through cognitive traits such as memory, problem-solving, learning from their environment, and adapting to new challenges.  Consequently, the more we learnt about these extraordinary animals, the more convinced we became that the donkey perfectly represents what Ascencia Malta believes in.</p>
                            <p>At Ascencia Malta, we are passionate about breaking down barriers and challenging misconceptions. We believe that intelligence cannot be measured by labels, that talent flourishes when given the right opportunities, and that every individual has the potential to succeed when supported with the right guidance, encouragement, and environment.</p>
                            <p>Sadly, many people grow up being told they are ‘not good enough,’ ‘not clever enough,’ or that higher education simply isn't for them. We reject those assumptions entirely. We believe that determination, perseverance, and the willingness to learn are far more important than the labels others place upon us.</p>
                            <p>Our mission is not simply to teach. It is to build confidence, unlock potential, and empower every student to believe in themselves and achieve the qualifications they have worked so hard to earn.</p>
                            <p>So, if you've ever been told you couldn't succeed, remember Cenia. Be the donkey. Challenge the stereotype. Believe in yourself. And prove that determination will always overcome doubt. </p>
                            <p>After all, sometimes the greatest strength lies in quietly proving everyone wrong.</p>
                     </div>
                    <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff;">September in Malta</h2>
                        </div>
                    </div>
                
                    <div class="newsletter-content course-single-content mt-25">
                         <h3>Maria Bambina – A Celebration of Faith, History, and Victory</h3>
                        <p>Every year on the 08th September, Malta celebrates the very cherished feast of Maria Bambina, also known as Il-Bambina or Il-Vitorja, which marks the Nativity of the Blessed Virgin Mary. However, it also holds profound historical significance, making it one of the few occasions where faith and national identity become intertwined.</p>
                         <p>The feast is celebrated in the localities of Senglea (L-Isla), Naxxar, Mellieħa, and Xagħra in Gozo, where churches are beautifully decorated, solemn processions take place, bands fill the streets with music, and spectacular fireworks light up the Maltese sky. Like many Maltese festi, it brings together families, neighbours, and visitors in a joyful celebration of community, tradition, and faith.</p>
                          <p>Beyond its religious significance, the 08th September is also celebrated nationally as Victory Day (Il-Vitorja). The date commemorates some of the most significant moments in Malta's history. It marks the lifting of the Great Siege of 1565, when the Knights of St John and the Maltese people successfully resisted the Ottoman invasion. It also recalls the end of the French occupation in 1800 and Italy's surrender in 1943, which brought an end to the relentless attacks on Malta during the Second World War. These events have made the 08th September a powerful symbol of courage, resilience, and hope for the Maltese people.</p>
                         <p>One of the day's most eagerly awaited traditions is the Victory Day Regatta, held in the spectacular setting of the Grand Harbour. This prestigious rowing competition sees crews representing the harbour cities compete in traditional Maltese boats. More than a sporting event, the Regatta is a celebration of teamwork, determination, and the enduring spirit of the Maltese people. Fierce rivalries, colourful celebrations, and enthusiastic supporters make it one of the highlights of the national calendar.</p>
                         <p>Maria Bambina/Il-Vitorja remains much more than a traditional village feast as it reminds us of Malta's rich heritage, its enduring faith, and the determination of a nation that has overcome great challenges throughout its history. Whether celebrated through prayer, colourful festivities, or historical remembrance, this special day continues to unite communities and inspire pride in Malta's remarkable past.</p>
                          
                         <img src="/assets/img/news-letters/sep-2026/Pic2.png" alt="" style="width: 45%;" class="newsletter-img-left">
                        
                         <img src="/assets/img/news-letters/sep-2026/Pic3.png" alt="" style="width: 45%;" class="newsletter-img">     
                      
                         </div>
                                 
                    <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">Let’s hear what our students have to say!</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/sep-2026/Pic4.1.png" alt="Waque U Rehman" class="newsletter-img-left">
                        <h3>My Student Journey from Pakistan to Malta and My Experience at Ascencia Malta - Waque U Rehman</h3>
                        <p>Moving from Pakistan to Malta has been one of the most significant and rewarding experiences of my life. As an international student, I decided to pursue higher education abroad to enhance my academic knowledge, develop professional skills, and gain exposure to a multicultural environment. Leaving my home country was not an easy decision, as it meant being away from my family, friends, and familiar surroundings. However, I viewed this journey as an opportunity for personal growth and career development.</p>
                        <p>When I arrived in Malta, I was impressed by its rich history, beautiful landscapes, and welcoming atmosphere. Although adapting to a new country initially presented challenges, such as adjusting to a different culture and educational system, these experiences helped me become more independent, confident, and resilient. Living in Malta has allowed me to meet people from diverse backgrounds and broaden my understanding of different cultures and perspectives.</p>
                        <p>My experience at Ascencia Malta has been highly valuable and enriching. The institution provides a supportive learning environment that encourages both academic and professional development. Through my studies, I have gained knowledge in leadership, business management, communication, and strategic thinking. </p>
                        <p>The lecturers are experienced professionals who combine theoretical concepts with practical examples, making learning engaging and relevant to real-world situations. One of the most beneficial aspects of studying at Ascencia Malta is the opportunity to collaborate with classmates from various countries. Group projects, presentations, and discussions have improved my teamwork, communication, and problem-solving skills. These experiences have prepared me for future professional challenges and strengthened my confidence as a leader. In conclusion, my journey from Pakistan to Malta has been a transformative experience that has contributed significantly to my personal, academic, and professional growth. My time at Ascencia Malta has equipped me with valuable knowledge and skills that will support my future career aspirations and help me achieve my long-term goals.</p>
                                        
                    </div>
                </div>
                <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">20 Questions to get to know the person behind the role:</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                            <img src="/assets/img/news-letters/sep-2026/Pic5.1.png"alt="Tess Giordmaina" class="newsletter-img">
                            <h3>Tess Giordmaina, School Director</h3>
                            <p>1. What is your idea of perfect happiness?<br><b>Being surrounded by the people I love, with great food, good wine, and meaningful conversations.</b></p>
                            <p>2. Which living person do you most admire?<br><b>My mum</b></p>
                            <p>3. What is your greatest extravagance? <br><b>Books, travel, and shopping—preferably all in the same city. </b></p>
                            <p>4. What is your current state of mind?<br><b>Excited about the future.</b></p>
                            <p>5. What do you consider the most overrated virtue? <br><b>Blind loyalty.</b></p>
                            <p>6. On what occasion would you lie?<br><b>Never... unless chocolate is involved!</b></p>
                            <p>7. What is the quality you most like in a man and a woman?<br><b>Humility in a man and Kindness in a woman</b></p>
                            <p>8. Which words or phrases do you most overuse?<br><b>"Amazing!" (Apparently, I say it a lot.)</b></p>
                            <p>9. What or who is the greatest love of your life?<br><b>My 13-year-old beagle</b></p>
                        </div>
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="course-single-content mt-25">
                            <p>10. When and where were you happiest?<br><b>Every time I discover a new corner of the world.</b></p>
                            <p>11. Which talent would you most like to have?<br><b>To speak every language fluently.</b></p>
                            <p>12. If you could change one thing about yourself, what would it be?<br><b>I'd stop overthinking the things I can't control.</b></p>
                            <p>13. What do you consider your greatest achievement?<br><b>Building educational institutions that create opportunities and change lives.</b></p>
                            <p>14. If you were to die and come back as a person or a thing, what would it be?<br><b>An eagle</b></p>
                            </div>
                        </div>

                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content">
                                 <p>15. What is your favourite occupation?<br><b>Reading</b></p>
                                 <p>16. What is your most marked characteristic?<br><b>Curiosity.</b></p>
                                 <p>17. What do you most value in your friends?<br><b>Genuineness</b></p>
                                 <p>18. Which historical figure do you most identify with?<br><b>Coco Chanel.</b></p>
                                 <p>19. What is your greatest regret?<br><b>Not taking some opportunities sooner.</b></p>
                                 <p>20. What is your motto?<br><b>Work hard, stay humble, never stop learning, and always be kind.</b></p>



                            </div>
                        </div>
      <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">What’s On:</h2>
                            
                        </div>
                    </div>

                   <div class="newsletter-content course-single-content">
                      <img src="/assets/img/news-letters/sep-2026/Pic6.1.png"alt="Tess Giordmaina" class="newsletter-img-sep">
                         <h3 class="mt-20">In Malta: For detailed information, click on the link below</h3>
                         <p class="mt-25"><a href="https://whatson.com.mt/en/home" target="_blank" rel="noopener noreferrer">https://whatson.com.mt/en/home</a></p>
                         <h3 class="mt-20">At Ascencia Malta</h3>
                        <p><b>10th September</b>: Student Council Meeting</p>
                        <p><b>24th September</b>: Maltese Quiz Night</p>
                        <p><b>26thSeptember</b>: European Day of Languages 2026 - Video reel with various students</p>

               
                       
                        </div>
                    </div>
                 </div>
                </div>
            </section>




    </main>
    <!-- main area end  -->




@endsection
