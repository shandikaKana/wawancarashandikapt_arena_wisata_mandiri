document.addEventListener('DOMContentLoaded', () => {
    // ======================================================================
    // 1. HERO SLIDER (AUTOPLAY, PROGRESS BAR, DOTS, PREV/NEXT & SWIPE)
    // ======================================================================
    const heroSlider = document.getElementById('heroSlider');
    if (heroSlider) {
        const slides = heroSlider.querySelectorAll('.slide');
        const dots = heroSlider.querySelectorAll('.dot');
        const prevBtn = heroSlider.querySelector('.prev-btn');
        const nextBtn = heroSlider.querySelector('.next-btn');
        const progressBar = document.getElementById('sliderProgressBar');

        let currentIndex = 0;
        const slideDuration = 4000; // Durasi tiap slide (ms)
        const tickInterval = 50;    // Interval update progress bar (ms)
        let elapsed = 0;
        let isPaused = false;
        let timerId = null;

        function setProgress(percent) {
            if (progressBar) {
                progressBar.style.transition = 'none';
                progressBar.style.width = `${Math.max(0, Math.min(100, percent))}%`;
            }
        }

        function goToSlide(index) {
            if (!slides.length) return;

            if (index >= slides.length) {
                currentIndex = 0;
            } else if (index < 0) {
                currentIndex = slides.length - 1;
            } else {
                currentIndex = index;
            }

            slides.forEach((slide, idx) => {
                slide.classList.toggle('active', idx === currentIndex);
            });

            dots.forEach((dot, idx) => {
                dot.classList.toggle('active', idx === currentIndex);
            });

            elapsed = 0;
            setProgress(0);
        }

        function startTimer() {
            clearInterval(timerId);
            timerId = setInterval(() => {
                if (!isPaused && slides.length > 1) {
                    elapsed += tickInterval;
                    const percent = (elapsed / slideDuration) * 100;
                    setProgress(percent);

                    if (elapsed >= slideDuration) {
                        goToSlide(currentIndex + 1);
                    }
                }
            }, tickInterval);
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                goToSlide(currentIndex - 1);
                startTimer();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                goToSlide(currentIndex + 1);
                startTimer();
            });
        }

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                const targetIndex = dot.dataset.index !== undefined ? Number(dot.dataset.index) : idx;
                goToSlide(targetIndex);
                startTimer();
            });
        });

        heroSlider.addEventListener('mouseenter', () => {
            isPaused = true;
        });

        heroSlider.addEventListener('mouseleave', () => {
            isPaused = false;
        });

        // Touch swipe pada Android / iPhone / Tablet
        let touchStartX = 0;
        let touchEndX = 0;

        heroSlider.addEventListener('touchstart', (e) => {
            isPaused = true;
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        heroSlider.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            const diffX = touchStartX - touchEndX;

            if (Math.abs(diffX) > 45) {
                if (diffX > 0) {
                    goToSlide(currentIndex + 1);
                } else {
                    goToSlide(currentIndex - 1);
                }
            }
            isPaused = false;
            startTimer();
        }, { passive: true });

        goToSlide(0);
        startTimer();
    }

    // ======================================================================
    // 2. RELATED TRAINING SLIDER (DRAG-TO-SCROLL)
    // ======================================================================
    const relatedSlider = document.getElementById('relatedSlider');
    if (relatedSlider) {
        let isDown = false;
        let startX = 0;
        let scrollLeft = 0;

        relatedSlider.addEventListener('mousedown', (e) => {
            isDown = true;
            relatedSlider.style.cursor = 'grabbing';
            startX = e.pageX - relatedSlider.offsetLeft;
            scrollLeft = relatedSlider.scrollLeft;
        });

        relatedSlider.addEventListener('mouseleave', () => {
            isDown = false;
            relatedSlider.style.cursor = 'default';
        });

        relatedSlider.addEventListener('mouseup', () => {
            isDown = false;
            relatedSlider.style.cursor = 'default';
        });

        relatedSlider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - relatedSlider.offsetLeft;
            const walk = (x - startX) * 1.5;
            relatedSlider.scrollLeft = scrollLeft - walk;
        });
    }
});
