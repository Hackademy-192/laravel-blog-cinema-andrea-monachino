const navbar = document.querySelector(".navbar");

window.addEventListener("scroll", () => {
    if (window.scrollY > 0) {
        navbar.classList.remove('bg-homepage');
        navbar.classList.add('bg-homepageD');
    } else {
        navbar.classList.remove('bg-homepageD');
        navbar.classList.add('bg-homepage');
    }
});
