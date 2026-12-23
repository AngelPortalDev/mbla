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
    .newsletter-image-text {
    display: flex;
    align-items: center; /* vertically centres the text */
    gap: 20px;
}

.newsletter-img-left-sep {
    width: 280px;
    height: auto;
    flex-shrink: 0;
}

.newsletter-text {
    flex: 1;
}

.newsletter-text p {
    margin: 0 0 15px;
    font-size: 16px;
    line-height: 26px;
}

.newsletter-text p:last-child {
    margin-bottom: 0;
}

.newsletter-three-images {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    width: 100%;
    margin: 20px 0;
    clear: both;
    flex-wrap: nowrap;
}

.newsletter-three-images img {
    display: block;
    float: none !important;
    width: calc((100% - 32px) / 3);
    max-width: calc((100% - 32px) / 3);
    height: auto;
    margin: 0 !important;
    object-fit: contain;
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
            <h2 style="color: #fff;">OCTOBER 2026</h2>
                </div>
            </div>
            <!-- breadcrumb end -->

            <section class="tution-fees pt-20 pb-60">
                <div class="container">
                    <div class="row align-items-center">
                  <div class="newsletter-content course-single-content mt-25">

                            <h3>Building A Sense of Community, One Event at a Time</h3>

                            <div class="newsletter-image-text">

                                  <img src="/assets/img/news-letters/oct-2026/pink-october.png" alt="Pink October" style="max-width:230px" class="newsletter-img-left">


                                <div class="newsletter-text">
                                    <p>
                                        While October may seem like just another month on the calendar,
                                        at Ascencia Malta we like to spice things up and create a busy,
                                        vibrant month for our students and staff. Alongside our regular
                                        lectures and academic activities, the month is filled with
                                        meaningful events that bring our community together and celebrate
                                        the values we hold dear.
                                    </p>

                                    <p>
                                        We kick off the month with Pink October, when students, lecturers,
                                        and staff are encouraged to wear pink and donate to raise awareness
                                        of the many forms of cancer while supporting this important cause.
                                    </p>
                                </div>

                            </div>

                        </div>
        
                
                    <div class="newsletter-content course-single-content mt-25">
                      
                        <p>On <strong>10th October</strong>, we mark <strong>World Mental Health Day</strong>, joining people around the world in promoting mental health awareness, encouraging open conversations, and challenging the stigma surrounding mental wellbeing.</p>
                        <p>We also acknowledge <strong>World Teachers' Day</strong> on <strong>5th October</strong>, taking the opportunity to recognise and thank our dedicated educators for the passion, commitment, and inspiration they bring to the classroom every day.</p>             
                         <img src="/assets/img/news-letters/oct-2026/world-mental-health-day.jpg" alt="" style="width: 45%;" class="newsletter-img-left">
                        
                         <img src="/assets/img/news-letters/oct-2026/teacher-day.jpg" alt="" style="width: 45%;" class="newsletter-img">     
                      
                         </div>

                         <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff;">October in Malta</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                         <h3>From Festas to Festivals</h3>
                            <div class="newsletter-image-text">

                                  <img src="/assets/img/news-letters/oct-2026/natte-bianca.png" alt="Natte Bianca" style="max-width:230px" class="newsletter-img-left">


                                <div class="newsletter-text">
                                    <p>Although the traditional festa season draws to a close by the end of September, with only a handful of smaller village feasts still taking place, October remains a lively month in Malta's cultural calendar. As the weather becomes cooler and more comfortable, the island hosts a number of events that have become annual favourites among both locals and visitors. Among the most notable are Notte Bianca, Birgufest and the Ħamrun Chocolate Festival, each offering a different perspective on Malta's cultural life.</p>

                                </div>

                            </div>
                     <img src="/assets/img/news-letters/oct-2026/birgufest.png" alt="Birgu Fest" class="newsletter-img">
                        <p>The month begins with Notte Bianca, on the 3rd of October, one of Malta's most anticipated cultural events. Organised by Festivals Malta, it transforms Valletta into an open-air stage for a single evening, with museums, churches, historic buildings and public spaces opening their doors to a diverse programme of artistic performances. Music, dance, theatre and visual arts can be experienced throughout the city, while cafés and restaurants remain open later than usual, adding to the vibrant atmosphere. The event reflects Valletta's unique character, where history and contemporary creativity meet in the heart of the capital.</p>
                        <p>A week later, attention shifts to the historic city of Birgu for Birgufest. Held on the 9th and 10th of October, the festival celebrates the heritage of one of Malta's oldest fortified cities. Throughout the weekend, Birgu's streets become the setting for exhibitions, cultural performances, traditional music and local cuisine, inviting visitors to explore the city's rich architectural and historical legacy.</p>
                        <p>The highlight of the festival is undoubtedly Birgu by Candlelight. As evening falls, thousands of candles illuminate the city's narrow streets, squares and historic buildings, creating a calm and atmospheric setting that allows visitors to appreciate Birgu from a different perspective. The soft glow of candlelight against the centuries-old limestone buildings has become one of the most recognisable images of the Maltese cultural calendar. Many museums and heritage sites also take the opportunity to extend their opening hours or organise special activities during the festival.</p>
                       <div class="newsletter-three-images">
                        <img src="/assets/img/news-letters/oct-2026/birgufest-1.jpg" alt="" >                    
                        <img src="/assets/img/news-letters/oct-2026/birgufest-2.png" alt="" >
                        <img src="/assets/img/news-letters/oct-2026/birgufest-3.jpg" alt="" >       
                       </div>

                        <div class="newsletter-image-text">
                        <img src="/assets/img/news-letters/oct-2026/hamrun-chocolate.png" alt="Hamrun Chocolate Festival" class="newsletter-img-left">
                              <div class="newsletter-text">
                                <p>Later in the month, on 17th October, the focus turns from history to gastronomy with the Ħamrun Chocolate Festival. The town centre is transformed into a celebration of chocolate, where local artisans and businesses showcase an impressive variety of chocolate creations, desserts and confectionery. Alongside the culinary displays, the festival includes live entertainment, artistic performances and activities designed for families and children, creating a relaxed and welcoming atmosphere for visitors of all ages.</p>
                               <p>Together, these events demonstrate that October in Malta offers far more than the quieter pace that follows the summer months. Whether through art, history or food, they provide opportunities to experience different aspects of Maltese culture and community life.</p>
                        
                                </div>

                            </div>
                       
                    </div>
                                 
                    <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">Let’s hear what our students have to say!</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                        <img src="/assets/img/news-letters/oct-2026/lokesh.jpg" alt="Lokesh Bisht" class="newsletter-img">
                        <h3>My Journey in Malta: Learning, Leadership and New Experiences</h3>
                        <p>By Lokesh Bisht </p>
                        <p>Coming to Malta from India has been an incredible experience. As I approach one year in Malta, I can say that this journey has been much more than academics; it has been about learning, leadership, travel, friendships and experiencing different cultures.</p>
                        <p>Studying at Ascencia Business School Malta has allowed me to learn in a diverse and international environment. The lectures, classroom interactions and support from the school staff have made my academic journey enjoyable and meaningful. The staff have always been supportive and approachable, which has made my experience even more positive.</p>
                        <p>One of the highlights of my time in Malta has been travelling and exploring different countries during weekends and breaks. I also had the opportunity to attend IVF 2026 in Budapest, Hungary, which added another valuable international experience to my journey.</p>              
                        <p>Being selected by fellow students for the Student Council has been another important part of my Malta experience. I take this responsibility seriously and always try to approach my role with commitment, punctuality and dedication. I have already organised one student party and am currently preparing for another, giving me the opportunity to contribute to student life and bring people together.</p>
                        <p>Beyond academics and responsibilities, Malta has also given me wonderful friendships. I have met people from many different backgrounds and have also made great Maltese friends. Spending time together, attending social events and exploring Malta has given me a truly enriching cross-cultural experience.</p>
                        <p>Looking back at my first year, I feel grateful for everything Malta has given me. I came here to study, but I have gained much more, including international exposure, leadership experience, friendships, cultural understanding and memories, which I will carry with me for years to come.</p>
                        <p>For me, Malta and Ascencia have not simply been a place to study, but also a place to learn, lead, explore, connect and grow.</p>

                    </div>
                </div>
                <div class="hero-btns-news pe-2">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">20 Questions to get to know the person behind the role:</h2>
                        </div>
                    </div>
                    <div class="newsletter-content course-single-content mt-25">
                            <img src="/assets/img/news-letters/oct-2026/gianluca.jpg" alt="Gianluca Abela," class="newsletter-img">
                            <h3>Gianluca Abela, Head of Academics</h3>
                            <p>1. What is your idea of perfect happiness?<br><b>My idea of perfect happiness is a calm home, meaningful work, and time with my family.</b></p>
                            <p>2. Which living person do you most admire?<br><b>I most admire people who lead with integrity, humility, and consistent action.</b></p>
                            <p>3. What is your greatest extravagance? <br><b>My greatest extravagance is probably investing time and energy into ideas, projects, and people I believe in.</b></p>
                            <p>4. What is your current state of mind?<br><b>My current state of mind is focused, curious, and steadily optimistic.</b></p>
                            <p>5. What do you consider the most overrated virtue? <br><b>The most overrated virtue is probably perfection, because it can get in the way of progress.</b></p>
                            <p>6. On what occasion would you lie?<br><b>On occasion, I would lie to protect someone’s dignity or spare unnecessary hurt.</b></p>
                            <p>7. What is the quality you most like in a man?<br><b>The quality I most like in a man is reliability.</b></p>
                                                   </div>
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="course-single-content mt-25">
                            <p>8. What is the quality you most like in a woman?<br><b>The quality I most like in a woman is warmth combined with strength.</b></p>
                            <p>9. Which words or phrases do you most overuse?<br><b>I overuse phrases like “let’s be practical” and “to be fair.”</b></p>
                            <p>10. What or who is the greatest love of your life?<br><b>The greatest love of my life is my family.</b></p>
                            <p>11. When and where were you happiest?<br><b>I was happiest in moments where life felt simple, connected, and unhurried, especially with the people closest to me.</b></p>
                            <p>12. Which talent would you most like to have?<br><b>The talent I would most like to have is the ability to make complex ideas instantly simple for others.</b></p>
                            <p>13. If you could change one thing about yourself, what would it be?<br><b>If I could change one thing about myself, I would become even better at slowing down mentally.</b></p>
                            <p>14. What do you consider your greatest achievement?<br><b>My greatest achievement is building a life and career where I can lead, teach, and contribute meaningfully.</b></p>
                            </div>
                        </div>

                        <div class="col-lg-6 mt-30">
                            <div class="course-single-content">
                                 <p>15. If you were to die and come back as a person or a thing, what would it be?<br><b>If I were to come back as a person or a thing, I would come back as a teacher or mentor.</b></p>
                                 <p>16. Where would you most like to live?<br><b>I would most like to live somewhere that offers both stability and culture, with a good quality of life.</b></p>
                                 <p>17. What is your most treasured possession?<br><b>My most treasured possession is the trust of the people closest to me.</b></p>
                                 <p>18. What is your favourite occupation?<br><b>My favourite occupation is anything that combines leadership, learning, and helping others grow.</b></p>
                                 <p>19. What is your most marked characteristic?<br><b>My most marked characteristic is probably calm determination.</b></p>
                                 <p>20. What do you most value in your friends?<br><b>What I value most in my friends is honesty, loyalty, and the ability to speak plainly with kindness.</b></p>



                            </div>
                        </div>
      <div class="hero-btns-news pe-2 mt-30">
                        <div class="btns ul_li_center heading">
                            <h2 style="color: #fff; ">What’s On:</h2>
                            
                        </div>
                    </div>

                   <div class="newsletter-content course-single-content">
                         <h3 class="mt-20">In Malta: For detailed information, click on the link below</h3>
                         <p class="mt-25"><a href="https://www.maltainfoguide.com/activities-in-malta-october.html#TOPEVENTSOCT" target="_blank" rel="noopener noreferrer">https://www.maltainfoguide.com/activities-in-malta-october.html#TOPEVENTSOCT</a></p>
                         <h3 class="mt-20">At Ascencia Malta</h3>
                        <p><b>05th October, 2026</b>: World Teachers' Day</p>
                        <p><b>16th October,2026</b>: Celebrating World Mental Health Day</p>
                        <p><b>19th October,2026</b>: Pink October Day (wear pink)</p>
                        <p><b>28th October, 2026</b>: Halloween Party</p>

               
                       
                        </div>
                    </div>
                 </div>
                </div>
            </section>




    </main>
    <!-- main area end  -->




@endsection
