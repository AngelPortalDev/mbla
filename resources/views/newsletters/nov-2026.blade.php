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
                         <img src="/assets/img/news-letters/nov-2026/1.png"alt="" style="width: 152px;" class="newsletter-img-left">
                        <h3 class="breadcrumb__title_sub"style="color: #fff;" >MONTHLY</h3>
                        <h2 class="breadcrumb__title">NEWSLETTER</h2>                               
                        <!-- <p class="breadcrumb__desc">We are eager to give you the best education</p> -->
                    </div>
                </div>

            </section>
            <div class="hero-btns">
                <div class="btns ul_li_center">
             <h2 style="color: #fff;">NOVEMBER 2026</h2>
                </div>
            </div>
            <!-- breadcrumb end -->
            <section class="tution-fees pt-20 pb-60">
                <div class="container">
                    <div class="row align-items-center">
                      <div class="newsletter-content course-single-content mt-25">
                             <h3>From One Graduation to the Next :</h3>
                             <h3>Celebrating Dreams, Determination and New Beginnings</h3>
                                <p>As Ascencia Malta prepares for its next graduation ceremony on the 27th November 2026, we look back at the inspiring words of our May valedictorian and the significance of this milestone in every graduate's journey.</p>
                                <p>On the 8th May 2026, Ascencia Malta celebrated the achievements of another group of graduates who had completed an important chapter in their academic and personal lives. Among the memorable moments of the evening was the heartfelt speech delivered by valedictorian Yasmine Belhedi, whose words captured not only the pride of academic achievement but also the courage, resilience and determination that lie behind every success story.</p>
                                <p>Standing before her fellow graduates, Yasmine reminded everyone that earning a Master's degree represents far more than academic accomplishment.</p>  
                                <p>"We didn't just finish a Master's degree; we finished a journey that tested us in ways we never expected."</p>
                                <p>Her words resonated particularly strongly with our international students, many of whom had travelled thousands of kilometres, leaving behind their families, familiar surroundings and cultures to pursue their ambitions in Malta.</p>
                                <p>Yasmine spoke movingly about the challenges of adapting to a new country, embracing unfamiliar experiences and finding a sense of belonging far from home. Yet, what began as an individual pursuit of academic success gradually became a shared journey of friendship, mutual support and personal growth.</p>
                                <p>"Malta became our second home," she reflected, reminding us that education extends far beyond lecture rooms, assignments and examinations. It is also about the people we meet, the relationships we build and the experiences that shape who we become.</p>
                                <p>Perhaps one of the most touching aspects of her speech was her recognition of those who had made the journey possible: lecturers who guided and encouraged, friends who offered support during difficult moments, and families whose sacrifices and unwavering belief made distant dreams achievable.</p>
                                <p>Her message was ultimately one of gratitude, perseverance and hope. A reminder that every graduate carries a story of challenges overcome, sacrifices made and ambitions pursued.</p>
                            </div>
                    <img src="/assets/img/news-letters/nov-2026/2.png" alt="Ascencia Malta" style="padding-bottom:20px">
                  
                    
                    <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">The Countdown Begins: 27th November 2026</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/nov-2026/Picture3.jpg" alt="Gianluca Abela" class="newsletter-img">
                    <p>As we now look forward to our next graduation ceremony on the 27th November 2026, Yasmine's words take on renewed significance.</p>

                    <p>Soon, another group of over 90 Ascencia Malta students will step forward to celebrate their achievements. Another group will experience that extraordinary moment when months, and sometimes years, of hard work are recognised. Behind every graduation gown will be a personal story: late nights spent studying, deadlines met against the odds, moments of uncertainty, unexpected friendships and the quiet determination to keep going.</p>

                    <p>For those preparing to graduate, the coming weeks are an opportunity to reflect on just how far they have travelled, not only academically but personally.</p>

                    <p>For those still working towards their qualifications, the upcoming ceremony offers something equally valuable: a glimpse of what perseverance can achieve and a reminder that their own moment of celebration is waiting.</p>

                    <p>Graduation is not simply about receiving a certificate. It is about recognising the person you have become along the way. It is about celebrating courage, commitment and the willingness to pursue something greater, even when the path is unfamiliar or challenging.</p>

                    <p>At Ascencia Malta, every graduation is also a celebration of our international community, of the different cultures, experiences and aspirations that come together through education. Our students may arrive from different corners of the world, but they share a common ambition: to learn, to grow and to build a better future.</p>

                    <p>As Yasmine so beautifully reminded her fellow graduates:</p>

                    <p>"Today is not only the end of one chapter, but the beginning of a new one."</p>

                    <p>On the 27th November, those words will find new meaning as another graduating class prepares to turn the page.</p>

                    <p>To our future graduates: your moment is almost here. Be proud of your journey, celebrate your achievements and look towards the future with confidence.</p>

                    <p>The stage is being prepared, the celebrations are drawing closer, and soon it will be your turn to shine.</p>

                    <p>We look forward to celebrating with you on the 27th November 2026!</p>             
                    </div>
                </div>

                    <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">November in Malta</h2>
                        </div>
                    </div>
                        <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/nov-2026/Picture4.jpg" alt="Tradition and Culture" class="newsletter-img">
                        <h3>A Month of Remembrance, Tradition and Culture</h3>
                        <p>November in Malta is a month of reflection, remembrance and cultural celebration. As the autumn days grow shorter and the temperatures begin to fall, the Maltese islands embrace traditions that connect the past with the present, reminding us of the importance of family, faith, heritage and community.</p>

                        <p>Traditionally known as <i>ix-Xahar tal-Mejtin</i> (the Month of the Dead), November holds a special place in Maltese culture. On 1st November, All Saints' Day, we honour the saints, while 2nd November, All Souls' Day (<i>L-Ghid tal-Erwieh</i>), is dedicated to remembering those who have passed away. Throughout the month, families visit cemeteries, lay flowers on the graves of loved ones, light candles and offer prayers in their memory.</p>        
                        <p>One of Malta's most distinctive November traditions is the preparation of <i>għadam tal-mejtin</i>, literally meaning "bones of the dead". These delicious bone-shaped pastries, made with sweet pastry and an almond filling, are often covered in white icing to resemble bones. Despite their rather unusual appearance and name, they are a much-loved seasonal treat, found in bakeries and confectioneries across the islands.</p>
                        <p>But November is not only about remembrance. It is also a time to celebrate literature and creativity. The Malta Book Festival, from the 4th to the 8th November, is one of the island's most anticipated cultural events and brings together authors, publishers, educators and book lovers. With book displays, discussions, readings and activities for different age groups, the festival celebrates the joy of reading and the power of storytelling.</p>                      
                        <img src="/assets/img/news-letters/nov-2026/Picture6.jpg" alt="" class="newsletter-img">
                        <img src="/assets/img/news-letters/nov-2026/5.png" alt="" class="newsletter-img-left">
                       
                    </div>
                     <div class="newsletter-content course-single-content mt-25">
                     <p>November therefore offers a fascinating glimpse into Malta's identity, where solemn traditions sit comfortably alongside cultural festivities. Whether you are discovering a Maltese custom, tasting a traditional sweet or exploring the world of books, there is something special to experience.</p>
                     <p>This November, take the opportunity to discover Malta beyond the classroom, embrace its traditions and become part of its cultural story.</p>
                     </div>

                     <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">Let's hear what our students have to say!</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/nov-2026/Picture7.jpg" alt="Miniar Mediouni" class="newsletter-img">
                        <p>My name is Miniar Mediouni, and I am happy to share a little about my journey and experience at Ascencia Malta, which has been a chapter of my life filled with learning, challenges, new opportunities, meaningful connections, and personal growth.</p>
                        
                        <p>I can honestly say that it has been much more than an academic journey. It has been a journey of self-discovery, personal growth, challenges, unforgettable memories, and lessons I will carry with me long after this chapter comes to an end. When I first started, I knew I was beginning something new, but I could not have imagined just how much this experience would teach me, not only about my studies, but also about myself, my abilities, and the person I want to become.</p>

                        <p>Like every meaningful journey, this one came with its own challenges. One of the biggest lessons I have learned is that growth often begins outside our comfort zone. There were moments when I had to face situations that felt unfamiliar, push myself beyond what I thought I could do, and find the courage to try even when I was unsure of myself. Whether it was adapting to new situations, expressing my ideas, working with different people, or taking on responsibilities, I gradually learned that sometimes we have to take that first step, even when we feel nervous or afraid of making mistakes. Looking back, I realise that some of the moments that challenged me the most were also the moments that helped me grow the most.</p>

                        <p>Of course, the academic side of the journey brought its own challenges. Exams, assignments, presentations, deadlines, and the pressure to perform well sometimes made things difficult. There were moments when I had to manage several responsibilities at once, stay focused under pressure, and find the motivation to keep going, even when I felt tired or overwhelmed. Preparing for exams was not always easy, and there were times when self-doubt made me question whether I was doing enough. However, these experiences taught me the importance of discipline, organisation, perseverance, and believing in myself. I learned that success is not always about getting everything right the first time; it is about putting in the effort, learning from mistakes, and having the determination to try again. Every challenge became an opportunity to discover that I was capable of more than I sometimes believed.</p>

                        <p>Beyond the classroom, my experience in Malta has also been an important part of my personal development. Being in a different environment, meeting new people, discovering different perspectives, and learning to adapt have all contributed to making me more independent and open-minded. Every person I have met and every experience I have had has added something to my journey. I have learned that stepping into a new environment can be challenging, but it can also open doors to new friendships, new opportunities, and a better understanding of the world around us. Sometimes, the most valuable lessons come from the simplest moments: a conversation, a shared laugh, a word of encouragement, or the realisation that you are slowly becoming more comfortable in situations that once felt unfamiliar.</p>

                        <p>One of the things I appreciate most about my time at Ascencia Malta is the opportunity to learn from my lecturers. I am truly thankful for the knowledge, guidance, patience, and support they have offered throughout this journey. Their role goes beyond teaching subjects or preparing us for exams. Lecturers also help us develop our confidence, think critically, see things from different perspectives, and recognise our potential. Sometimes, a piece of advice, a word of encouragement, or the way someone takes the time to explain something can make a real difference. I am grateful for the lessons they have shared, both inside and outside the classroom, and for the role they have played in making this experience valuable. Their guidance has reminded me that education is not only about acquiring knowledge, but also about learning how to apply it, how to grow from it, and how to carry it forward into the future.</p>

                        <p>These experiences have helped me develop not only academically, but also as a person. They have shown me the value of empathy, cooperation, and the connections we build along the way.</p>

                        <p>Of course, not every day has been perfect, and I think that is what makes this experience real. There have been moments of pressure, uncertainty, tiredness, and frustration, but there have also been moments of happiness, achievement, laughter, and pride. I have learned that personal growth is not always something we notice while it is happening. Sometimes, we only realise how much we have changed when we look back and recognise that things that once frightened us no longer feel so difficult, or that situations we once doubted ourselves in have helped us become more confident. I have learned to be more patient with myself, to accept that making mistakes is part of the process, and to understand that asking for help is a sign of strength rather than weakness.</p>

                        <p>Perhaps one of the most valuable things this journey has taught me is that growth is not about becoming a perfect person or having everything figured out. It is about being willing to learn, having the courage to try, accepting that some days will be harder than others, and continuing to move forward even when the path is not always clear. It is about celebrating the small victories just as much as the big achievements, recognising the effort behind every step, and understanding that every challenge can teach us something if we are willing to learn from it.</p>

                        <p>If there is one message I would share with someone beginning their own journey, it would be this: do not be afraid to step outside your comfort zone. You may not always feel ready, you may experience moments of doubt, and things may not always go according to plan, but that does not mean you are not making progress. Sometimes, the experiences that challenge us the most are the ones that help us discover our true potential. Give yourself the chance to learn, make mistakes, meet new people, embrace opportunities, and grow at your own pace.</p>

                        <p>My journey at Ascencia Malta has reminded me that education is about so much more than qualifications and results. It is about the people we meet, the challenges we overcome, the confidence we build, and the person we become along the way. I will carry these lessons, memories, and experiences with me into the next chapter of my life, knowing that every step, even the difficult ones, has helped shape me. I may not have had all the answers when I began this journey, but I am leaving it with a deeper understanding of myself, a greater appreciation for the people who have supported me, and the confidence to face whatever comes next.</p>

                        <p>Above all, I am proud of the growth that has taken place along the way. Not because everything was easy, but because I kept learning, kept trying, and allowed myself to grow through every experience. For that, I will always be grateful to Ascencia Malta for being part of my journey.</p>

                    </div>

                <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff;">20 Questions to get to know the person behind the role:</h2>
                        </div>
                    </div>

                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/nov-2026/Picture8.jpg" alt="" class="newsletter-img">

                        <p>1. What is your idea of perfect happiness?<br>
                            <b>Travelling to unfamiliar places, getting to know new things and new cultures.</b>
                        </p>

                        <p>2. Which living person do you most admire?<br>
                            <b>My father.</b>
                        </p>

                        <p>3. What do you consider the most overrated virtue?<br>
                            <b>Humility.</b>
                        </p>

                        <p>4. On what occasion would you lie?<br>
                            <b>If I accidentally travel to a dangerous place, I will tell everyone that it is safe for me.</b>
                        </p>

                        <p>5. What is the quality you most like in men and women?<br>
                            <b>Morality.</b>
                        </p>

                        <p>6. Which words or phrases do you most overuse?<br>
                            <b>Q.E.D. (quod erat demonstrandum).</b>
                        </p>

                        <p>7. What or who is the greatest love of your life?<br>
                            <b>My freedom.</b>
                        </p>

                        <p>8. Which talent would you most like to have?<br>
                            <b>Magician skills.</b>
                        </p>

                    </div>

                    <div class="row align-items-center">

                        <div class="col-lg-6">
                            <div class="course-single-content mt-25">
                                
                        <p>9. If you could change one thing about yourself, what would it be?<br>
                            <b>Nothing; I am perfect.</b>
                        </p>

                                <p>10. What do you consider your greatest achievement?<br>
                                    <b>The fact that I have been to 135 countries.</b>
                                </p>

                                <p>11. If you were to die and come back as a person or a thing, what would it be?<br>
                                    <b>A pretty cat.</b>
                                </p>

                                <p>12. Where would you most like to live?<br>
                                    <b>Anywhere with food.</b>
                                </p>

                                <p>13. What is your most treasured possession?<br>
                                    <b>My happiness.</b>
                                </p>

                                <p>14. What is your favourite occupation?<br>
                                    <b>Unemployed rich person.</b>
                                </p>

                            </div>
                        </div>

                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content">

                                <p>15. What is your most marked characteristic?<br>
                                    <b>My smile.</b>
                                </p>

                                <p>16. Who are your favourite writers?<br>
                                    <b>Dan Brown.</b>
                                </p>

                                <p>17. Who is your hero of fiction?<br>
                                    <b>Doraemon.</b>
                                </p>

                                <p>18. Which historical figure do you most identify with?<br>
                                    <b>Buddha.</b>
                                </p>

                                <p>19. What is it that you most dislike?<br>
                                    <b>Insincerity.</b>
                                </p>

                                <p>20. What is your greatest regret?<br>
                                    <b>Not buying Bitcoin 20 years ago.</b>
                                </p>

                            </div>
                        </div>

                    </div>
                  <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">What’s On:</h2>
                            
                        </div>
                    </div>

                   <div class="newsletter-content course-single-content">
                         <h3 class="mt-20">In Malta: For detailed information, click on the link below</h3>
                         <p class="mt-25"><a href="https://www.maltainfoguide.com/activities-in-malta-november.html" target="_blank" rel="noopener noreferrer">https://www.maltainfoguide.com/activities-in-malta-november.html</a></p>
                         <h3 class="mt-20">At Ascencia Malta</h3>
                        <p><b>8th November, 2026</b>: Diwali Celebration</p>
                        <p><b>09th November, 2026</b>: Orientation Day</p>
                        <p><b>27th November,2026</b>: Graduation Day</p>

               
                       
                        </div>
                    </div>
                 </div>
                </div>
            </section>




    </main>
    <!-- main area end  -->




@endsection
