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
            <section class="breadcrumb bg_img ul_li" data-background="/assets/img/bg/breadcrumb_bg_newsletter-dec.png">
                <div class="container">
                    <div class="breadcrumb__content text-center">
                         <img src="/assets/img/news-letters/dec-2026/Picture1.png"alt="" style="width: 200px;" class="newsletter-img-left">
                        <h3 class="breadcrumb__title_sub"style="color: #fff;" >MONTHLY</h3>
                        <h2 class="breadcrumb__title">NEWSLETTER</h2>                               
                    </div>
                </div>

            </section>
            <div class="hero-btns">
                <div class="btns ul_li_center">
             <h2 style="color: #fff;">DECEMBER 2026</h2>
                </div>
            </div>
            <!-- breadcrumb end -->
            <section class="tution-fees pt-20 pb-60">
                <div class="container">
                    <div class="row align-items-center">
                      <div class="newsletter-content course-single-content mt-25">
                             <h3>The Gift That Lasts a Lifetime</h3>
                             <p>December is a particularly meaningful month for Ascencia Malta. With Graduation Day now behind us, we approach the end of another calendar year, though not necessarily the end of the journey for those who continue to work towards their academic and personal goals. For many of our international students, December may also be a time when the distance from home and loved ones is felt most acutely. At Ascencia Malta, we recognise and acknowledge how difficult this separation can be, particularly during the festive season.</p>

                            <p>December has a curious way of making us conscious of the passage of time. As the streets of Malta become illuminated with festive lights and the familiar sounds of Christmas fill the air, we find ourselves standing at the threshold between what has been and what is yet to come. It is perhaps the one month of the year that encourages us to look in two directions simultaneously. We look backwards with reflection and gratitude, acknowledging the experiences, achievements and challenges that have shaped us into the people we are today. Yet December, perhaps more than any other month, also encourages us to look forward with hope and anticipation, embracing the possibilities that a new year has in store for us.</p>

                            <p>For an institution as culturally diverse as Ascencia Malta, the festive season provides an opportunity to reflect on how individuals from different countries, cultures, faiths and traditions can come together to create a community in which everyone feels valued, respected and included. Although we may not all share the same beliefs or celebrate the same festivities, the values of generosity, compassion, kindness and human connection transcend cultural and religious boundaries.</p>

                            <p>Perhaps, then, the true significance of this season lies not so much in how we celebrate it, but in how we make others feel. A kind word, a thoughtful gesture, a moment taken to listen, or an invitation extended to someone who may be feeling lonely can make a world of difference. After all, some of the most meaningful gifts we can offer one another are those that cannot be wrapped.</p>

                            <p>As we prepare to bid farewell to 2026 and welcome 2027, let us remember that the most precious gifts are not necessarily those that come beautifully wrapped. They are the knowledge we acquire, the friendships we forge, the kindness we extend and the sense of belonging we create. These are the gifts that transcend the festive season, enrich our lives and remain with us long after the Christmas lights have been extinguished. These are the gifts that last a lifetime.</p>

                            <p>On behalf of Ascencia Malta, I wish our entire community a peaceful festive season and a new year filled with hope, opportunity and personal fulfilment.</p>
                    </div>  
                    <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">December in Malta</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                     <h3>Christmas in Malta: Then and Now</h3>   
    
                        <p>Christmas in Malta has always been a special occasion, deeply rooted in religious traditions, family gatherings and a strong sense of community. However, while many cherished customs have survived the passage of time, the way the Maltese celebrate Christmas has changed considerably over the years.</p>

                        <p>In days gone by, Christmas was a much simpler affair, with religious celebrations at the heart of the festive season. Families would dedicate considerable time to preparing the traditional Nativity crib, known as the presepju. Often handmade using papier-mâché, wood and other readily available materials, these cribs were decorated with small figurines called pasturi. Children would also grow ġulbiena, a plant grown from seeds in darkness, whose delicate white shoots were placed around the crib or the statue of Baby Jesus.</p>          
                                    <div style="display: flex; align-items: flex-start; gap: 24px;">
                                <figure style="flex: 1; min-width: 0; margin: 0; text-align: center;">
                                    <img src="/assets/img/news-letters/dec-2026/Picture4.jpg"
                                        alt="Traditional Maltese Nativity crib"
                                        style="display: block; width: 100%; height: auto;">
                                    <figcaption style="margin-top: 8px;">Il-presepju</figcaption>
                                </figure>

                                <figure style="flex: 1; min-width: 0; margin: 0; text-align: center;">
                                    <img src="/assets/img/news-letters/dec-2026/Picture5.jpg"
                                        alt="White ġulbiena shoots used as a Christmas decoration"
                                        style="display: block; width: 100%; height: auto;">
                                    <figcaption style="margin-top: 8px;">Ġulbiena</figcaption>
                                </figure>
                                </div>
                                <p class="pt-20">One of Malta's most distinctive Christmas traditions is the procession with Baby Jesus, introduced by Saint George Preca in 1921. Children would walk through village streets carrying lanterns, singing Christmas carols and celebrating the birth of Christ. Midnight Mass was another highlight, particularly the traditional Priedka tat-Tifel, during which a young boy delivered a sermon recounting the story of the Nativity. Both traditions continue to this day; however, nowadays, the sermon at midnight can be delivered by either a boy or a girl.</p>
                                
                                   <div style="display: flex; align-items: flex-start; gap: 24px;">
                                <figure style="flex: 1; min-width: 0; margin: 0; text-align: center;">
                                    <img src="/assets/img/news-letters/dec-2026/Picture6.jpg"
                                        alt="Traditional Maltese Nativity crib"
                                        style="display: block; width: 100%; height: auto;">
                                    <figcaption style="margin-top: 8px;">Il-Priedka Tat-Tifel</figcaption>
                                    <p>(given by our own School Director Tess Giordmaina age 12)</p>

                                </figure>

                                <figure style="flex: 1; min-width: 0; margin: 0; text-align: center;">
                                    <img src="/assets/img/news-letters/dec-2026/Picture7.jpg"
                                        alt="White ġulbiena shoots used as a Christmas decoration"
                                        style="display: block; width: 100%; height: auto;">
                                    <figcaption style="margin-top: 8px;">Il-Purċissjoni tal-Bambin</figcaption>
                                </figure>
                                </div>
                            
                            <p class="pt-20">Christmas food was also considerably simpler. Traditional delicacies included qagħaq tal-għasel (treacle rings) and imbuljuta tal-qastan, a hot drink made with chestnuts, cocoa, citrus peel and spices. Presents were generally modest, and the excitement of receiving a small toy, some sweets or even an orange was enough to delight many children.</p>
                                
                            <div style="display: flex; align-items: flex-start; gap: 24px;">
                                <figure style="flex: 1; min-width: 0; margin: 0; text-align: center;">
                                    <img src="/assets/img/news-letters/dec-2026/Picture2.jpg"
                                        alt="Traditional Maltese Nativity crib"
                                        style="display: block; width: 100%; height: auto;">
                                    <figcaption style="margin-top: 8px;">Qagħaq tal-għasel</figcaption>

                                </figure>

                                <figure style="flex: 1; min-width: 0; margin: 0; text-align: center;">
                                    <img src="/assets/img/news-letters/dec-2026/Picture3.jpg"
                                        alt="White ġulbiena shoots used as a Christmas decoration"
                                        style="display: block; width: 100%; height: auto;">
                                    <figcaption style="margin-top: 8px;">Imbuljuta</figcaption>
                                </figure>
                                </div>
                            <p class="pt-20">Today, Christmas in Malta presents a somewhat different picture. Streets are illuminated with elaborate decorations, shopping centres are bustling, and Christmas markets, festive concerts and entertainment have become increasingly popular. Father Christmas, elaborate gift exchanges and lavish Christmas lunches reflect the growing influence of international customs and consumer culture.</p>

                            <p>Technology has also transformed the festive experience. Christmas greetings that were once handwritten cards, delivered by the postman, are now exchanged through social media and instant messaging.</p>

                            <p>Nevertheless, many Maltese families continue to preserve their traditional customs. Nativity cribs are still proudly displayed, churches are beautifully decorated, and families gather around the table to share a festive meal.</p>

                            <p>Perhaps the greatest difference between Christmas past and present lies not in the traditions themselves, but in the pace of life. In an increasingly commercialised and fast-moving world, Christmas offers us an opportunity to rediscover the simplicity of earlier generations.</p>

                            <p>Ultimately, whether celebrated in a modest village home decades ago or amid today's spectacular festive displays, the enduring spirit of Christmas remains the same. Love, generosity, togetherness, kindness and the joy of sharing meaningful moments with others remain etched in our memory.</p>
                                </div>
                            </div>

        
                   

                     <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">Let's hear what our students have to say!</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/dec-2026/Picture8.jpg" alt="Swetaben Dalbahadur Kavar" class="newsletter-img">
                        <h3>Swetaben Dalbahadur Kavar - India</h3>
                        <p>I would like to express my heartfelt gratitude to Ascencia Malta for being such an important and memorable part of my life. Pursuing my postgraduate studies in International Management and Global Business was a wonderful journey, and I feel truly blessed to have been a part of this institution.</p>

                        <p>As an international student, starting a new journey in a different country was not always easy. However, from the very beginning, I felt supported and encouraged. The guidance I received helped me understand the language, course content, examinations, and practical activities in the classroom. Little by little, I gained knowledge, confidence, and the courage to face new challenges.</p>

                        <p>I would especially like to thank all my professors for their patience, kindness, and continuous support. Their guidance played a significant role in helping us complete our studies successfully and graduate with pride. I will always remember their contribution to my journey.</p>

                        <p>Today, after graduation, I am working as an Office Clerk in a very good Company. My role requires attention to detail, responsibility, organisation, and dedication, and I am happy to say that the skills and confidence I developed at Ascencia Malta help me in my daily professional life.</p>

                        <p>Thank you, Ascencia Malta, for giving me more than an education. You have given me confidence, valuable life lessons, and beautiful memories. Choosing Ascencia Malta was truly one of the best decisions of my life, and I will always be grateful.</p>    
                    </div>

                <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff;">20 Questions to get to know the person behind the role:</h2>
                        </div>
                    </div>

                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/dec-2026/Picture9.png" alt="" class="newsletter-img">

                        <h3>Robert Moura, Programme Coordinator and Lecturer</h3>
                            
                        <p>1. What is your idea of perfect happiness?<br>
                            <b>Perfect happiness is having my own house, being with my lover, and having a pet.</b>
                        </p>

                        <p>2. Which living person do you most admire?<br>
                            <b>My twin brother. He taught me how to be myself, no matter what.</b>
                        </p>

                        <p>3. What is your greatest extravagance?<br>
                            <b>My perfume collection.</b>
                        </p>

                        <p>4. What is your current state of mind?<br>
                            <b>I just want to live my life.</b>
                        </p>

                        <p>5. What do you consider the most overrated virtue?<br>
                            <b>Unconditional love and subservience.</b>
                        </p>

                        <p>6. On what occasion would you lie?<br>
                            <b>If my life or someone else’s life were in danger.</b>
                        </p>

                        <p>7. What is the quality you most like in a man and in a woman?<br>
                            <b>The ability to truly respect differences.</b>
                        </p>

                      
                    </div>

                    <div class="row align-items-center">

                        <div class="col-lg-6">
                            <div class="course-single-content mt-25">
                                  <p>8. Which words or phrases do you most overuse?<br>
                            <b>It’s an expression in Portuguese: “Juro” (“I swear”). In slang, it depends on the tone you give it, but it can function as a dramatic confirmation, or you can use it ironically, as if you were questioning whether something you’ve been told is actually true.</b>
                        </p>

                            <p>9. What or who is the greatest love of your life?<br>
                                <b>My dear husband, Tulio.</b>
                            </p>

                            <p>10. When and where were you happiest?<br>
                                <b>I would say during my time at university in Brazil. I completely changed my mind, my beliefs, and every single aspect of my perception of the world. Not only did my academic background become richer, but so did my experience as a human being.</b>
                            </p>

                            <p>11. Which talent would you most like to have?<br>
                                <b>I would like to be able to sing like a pop star.</b>
                            </p>

                            <p>12. If you could change one thing about yourself, what would it be?<br>
                                <b>I wish I could be less shy. I would like to be more extroverted.</b>
                            </p>

                            <p>13. If you were to die and come back as a person or a thing, what would it be?<br>
                                <b>I would be a hyacinth macaw. It is a beautiful animal; they have one partner for their entire lives and live in nature.</b>
                            </p>

                            <p>14. What is your most treasured possession?<br>
                                <b>My academic knowledge.</b>
                            </p>

                            </div>
                        </div>

                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content">

                               <p>15. What is your most marked characteristic?<br>
                                <b>My ability to read the atmosphere and understand it in a short amount of time.</b>
                            </p>

                                <p>16. What do you most value in your friends?<br>
                                    <b>Their ability to make me feel free to be myself and loved for who I am.</b>
                                </p>

                                <p>17. Who are your favourite writers?<br>
                                    <b>A Brazilian writer, Graciliano Ramos, especially his book Barren Lives.</b>
                                </p>

                                <p>18. Who is your hero of fiction?<br>
                                    <b>For sure, Curupira. He is one of the most iconic and powerful figures in Brazilian folklore and fiction, acting as a mythological protector of the forest, its flora, and its fauna. While deeply rooted in Indigenous Tupi-Guarani mythology, the character has been widely adapted across modern Brazilian literature, comic books, and television.</b>
                                </p>

                                <p>19. Which historical figure do you most identify with?<br>
                                    <b>Actually, I’ll name a historical figure I most admire: Dandara dos Palmares, a fearless 17th-century Afro-Brazilian warrior, strategist, and freedom fighter in colonial Brazil.</b>
                                </p>

                                <p>20. What is your greatest regret?<br>
                                    <b>I wish I had started caring less about people’s opinions earlier.</b>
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
                        <img src="/assets/img/news-letters/dec-2026/Picture10.png" alt="" class="newsletter-img-sep">    
                         <h3 class="mt-20">In Malta: For detailed information, click on the link below</h3>
                         <p class="mt-25"><a href="https://www.maltainfoguide.com/activities-in-malta-december.html#TOPEVENTSDEC" target="_blank" rel="noopener noreferrer">https://www.maltainfoguide.com/activities-in-malta-december.html#TOPEVENTSDEC</a></p>
                         <h3 class="mt-20">At Ascencia Malta</h3>
                        <p><b>18th December, 2026</b>: Students’ Christmas Party</p>
                        <p><b>21st December, 2026</b>: Christmas Break</p>
                        <p><b>11th January, 2027</b>: 1st Day back after break</p>

               
                       
                        </div>
                    </div>
                 </div>
                </div>
            </section>




    </main>
    <!-- main area end  -->




@endsection
