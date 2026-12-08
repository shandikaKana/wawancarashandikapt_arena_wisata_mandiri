document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll('.slide-item');
    const progressBar = document.getElementById('sliderProgressBar');
    const sliderContainer = document.getElementById('autoSlider');
    
    if (slides.length === 0) return;

    let currentIndex = 0;
    let slideInterval;
    const intervalTime = 3000; // 3 Detik per slide

    function showSlide(index) {
        slides.forEach((slide, i) => {
            if (i === index) {
                slide.classList.add('active', 'opacity-100');
                slide.slideList?.remove('opacity-0');
                slide.style.opacity = '1';
                slide.style.zIndex = '2';
            } else {
                slide.classList.remove('active', 'opacity-100');
                slide.style.opacity = '0';
                slide.style.zIndex = '1';
            }
        });
        resetProgressBar();
    }

    function resetProgressBar() {
        if (!progressBar) return;
        progressBar.style.transition = 'none';
        progressBar.style.width = '0%';
        setTimeout(() => {
            progressBar.style.transition = `width ${intervalTime}ms linear`;
            progressBar.style.width = '100%';
        }, 50);
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % slides.length;
        showSlide(currentIndex);
    }

    function startSlider() {
        resetProgressBar();
        slideInterval = setInterval(nextSlide, intervalTime);
    }

    function pauseSlider() {
        clearInterval(slideInterval);
        if (!progressBar) return;
        progressBar.style.transition = 'none';
        const computedWidth = window.getComputedStyle(progressBar).width;
        progressBar.style.width = computedWidth;
    }

    // Pause on Hover / Touch Events
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', pauseSlider);
        sliderContainer.addEventListener('mouseleave', startSlider);
        sliderContainer.addEventListener('touchstart', pauseSlider);
        sliderContainer.addEventListener('touchend', startSlider);
    }

    // Inisialisasi Pertama
    startSlider();
});