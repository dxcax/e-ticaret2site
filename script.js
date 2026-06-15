document.addEventListener("DOMContentLoaded", () => {
    // Fade-in animasyonu
    setTimeout(() => {
        document.querySelectorAll(".fade-in").forEach((el) => {
            el.style.opacity = "1";
            el.style.transform = "translateY(0)";
        });
    }, 500);

    // Navbar kaydırma efekti
    window.addEventListener("scroll", () => {
        let navbar = document.querySelector(".navbar");
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
        
    });

});