document.addEventListener('DOMContentLoaded', () => {
    const slidesContainer = document.querySelector('.slides');
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.manual-btn');
    const arrows = document.querySelectorAll('.navigation-arrows label');

    const realSlideCount = slides.length - 1; // exclude duplicate
    let index = 0;
    let interval;

    // Go to a specific slide
    function goToSlide(i) {
        slidesContainer.style.transition = "margin-left 0.8s ease-in-out";
        slidesContainer.style.marginLeft = `-${i * 100}%`;
        index = i;

        // update dots
        dots.forEach(dot => dot.classList.remove('active'));
        if (dots.length > 0) {
            dots[index % realSlideCount].classList.add('active');
        }
    }

    // Next slide
    function nextSlide() {
        index++;
        goToSlide(index);

        if (index === realSlideCount) {
            // reached duplicate → snap back to first real slide
            setTimeout(() => {
                slidesContainer.style.transition = "none";
                slidesContainer.style.marginLeft = "0";
                index = 0;
            }, 800); // match transition duration
        }
    }

    // Previous slide
    function prevSlide() {
        index--;
        if (index < 0) {
            // jump instantly to duplicate (visually last slide)
            slidesContainer.style.transition = "none";
            slidesContainer.style.marginLeft = `-${realSlideCount * 100}%`;
            index = realSlideCount - 1;

            // animate back one step
            setTimeout(() => {
                slidesContainer.style.transition = "margin-left 0.8s ease-in-out";
                goToSlide(index);
            }, 50);
        } else {
            goToSlide(index);
        }
    }

    // autoplay
    function startAutoPlay() {
        interval = setInterval(nextSlide, 5000);
    }

    function resetAutoPlay() {
        clearInterval(interval);
        startAutoPlay();
    }

    // dot click
    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            goToSlide(i);
            resetAutoPlay();
        });
    });

    // arrow click
    arrows.forEach(arrow => {
        arrow.addEventListener('click', () => {
            if (arrow.classList.contains('next')) {
                nextSlide();
            } else if (arrow.classList.contains('prev')) {
                prevSlide();
            }
            resetAutoPlay();
        });
    });

    // init
    goToSlide(index);
    startAutoPlay();
});
