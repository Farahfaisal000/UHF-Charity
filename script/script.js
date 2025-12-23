document.addEventListener("DOMContentLoaded", function() {
    const progressBars = document.querySelectorAll('.progress-bar');
    progressBars.forEach(bar => {
        const percentage = bar.getAttribute('data-percentage');
        bar.style.width = percentage + '%';
    });
});



let slideIndex = 0;
const slidesToShow = 3;
const slides = document.querySelectorAll('.custom-block-wrap');
const totalSlides = slides.length;
const carouselInner = document.querySelector('.carousel-inner');

function moveSlide(n) {
    slideIndex += n;
    if (slideIndex < 0) {
        slideIndex = totalSlides - slidesToShow;
    } else if (slideIndex >= totalSlides) {
        slideIndex = 0;
    }
    updateCarousel();
}

function updateCarousel() {
    const offset = -slideIndex * 200; // Width of one card
    carouselInner.style.transform = `translateX(${offset}px)`;
}

document.addEventListener('DOMContentLoaded', (event) => {
    updateCarousel();
});
document.getElementById("buttonDonate").addEventListener("click", function() {
    window.location.href = "donation-form.html";
});




