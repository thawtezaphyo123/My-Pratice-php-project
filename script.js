  document.addEventListener('DOMContentLoaded', () => {

    // Mobile Menu
    const navLinks = document.querySelectorAll(".nav-menu .nav-link");
    const menuOpenButton = document.querySelector("#menu-open-button");
    const menuCloseButton = document.querySelector("#menu-close-button");

    if (menuOpenButton) {
        menuOpenButton.addEventListener("click", () => {
            // body မှာ class သွားထည့်ပေးတာပါ
            document.body.classList.toggle("show-mobile-menu");
        });
    }

    if (menuCloseButton) {
        menuCloseButton.addEventListener("click", () => {
            document.body.classList.remove("show-mobile-menu");
        });
    }

    navLinks.forEach(link => {
        link.addEventListener("click", () => {
            document.body.classList.remove("show-mobile-menu");
        });
    });

    // Modal
    const signupBtn = document.getElementById("signupBtn");
    const modal = document.getElementById("authModal");
    const closeBtn = document.querySelector(".close-btn");

    if (signupBtn) {
        signupBtn.addEventListener("click", (e) => {
            e.preventDefault();
            modal.style.display = "flex";
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener("click", () => {
            modal.style.display = "none";
        });
    }

    window.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.style.display = "none";
        }
    });

    // Swiper
    const swiper = new Swiper('.slider-wrapper', {
        loop: true,
        grabCursor: true,
        spaceBetween: 25,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            0: { slidesPerView: 1 },
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        }
    });

}); // DOMContentLoaded end


// 🔥 IMPORTANT: Global functions (အပြင်မှာထား)
function handleSignup() {
    // Sign Up နှိပ်လိုက်ရင် register.php ဆီကို လွှတ်လိုက်မယ်
    window.location.href = "register.php";
}

function handleLogin() {
    // Login နှိပ်ရင် login.php ကို သွားမယ်
    window.location.href = "login.php";
}