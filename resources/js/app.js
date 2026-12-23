import './bootstrap';


document.addEventListener("DOMContentLoaded", function () {
    let lazyBg = document.querySelectorAll(".lazy-bg");

    let observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                let el = entry.target;
                el.style.backgroundImage = `url(${el.dataset.bg})`;
                observer.unobserve(el);
            }
        });
    });

    lazyBg.forEach(el => observer.observe(el));
});


new Swiper('.program-slider', {
    loop: true,
    lazy: {
        loadPrevNext: true,
    },
});

new Swiper('.campus-slider', {
    loop:true,
    slidesPerView:3,
    spaceBetween:30,

    pagination:{
        el:'.swiper-pagination',
        clickable:true
    }
});