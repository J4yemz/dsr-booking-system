document.querySelectorAll("[data-cottage-slideshow]").forEach((slideshow) => {
    const slides = [...slideshow.querySelectorAll("[data-cottage-slide]")];
    const counter = slideshow.querySelector("[data-cottage-slide-counter]");
    let activeIndex = 0;

    if (slides.length < 2) {
        return;
    }

    const showSlide = (nextIndex) => {
        activeIndex = (nextIndex + slides.length) % slides.length;

        slides.forEach((slide, index) => {
            slide.hidden = index !== activeIndex;
        });

        if (counter) {
            counter.textContent = `${activeIndex + 1} / ${slides.length}`;
        }
    };

    slideshow
        .querySelector("[data-cottage-slide-previous]")
        ?.addEventListener("click", () => {
            showSlide(activeIndex - 1);
        });

    slideshow
        .querySelector("[data-cottage-slide-next]")
        ?.addEventListener("click", () => {
            showSlide(activeIndex + 1);
        });

    showSlide(activeIndex);
});
