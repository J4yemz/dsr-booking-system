document.querySelectorAll("[data-app-menu-toggle]").forEach((toggle) => {
    const menu = document.getElementById(toggle.getAttribute("aria-controls"));
    const openIcon = toggle.querySelector("[data-app-menu-open-icon]");
    const closeIcon = toggle.querySelector("[data-app-menu-close-icon]");

    const setMenuOpen = (isOpen) => {
        menu?.classList.toggle("hidden", !isOpen);
        toggle.setAttribute("aria-expanded", String(isOpen));
        toggle.setAttribute(
            "aria-label",
            isOpen ? "Close navigation menu" : "Open navigation menu",
        );
        openIcon?.classList.toggle("hidden", isOpen);
        closeIcon?.classList.toggle("hidden", !isOpen);
    };

    toggle.addEventListener("click", () => {
        setMenuOpen(toggle.getAttribute("aria-expanded") !== "true");
    });

    menu?.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => setMenuOpen(false));
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            setMenuOpen(false);
        }
    });
});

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
