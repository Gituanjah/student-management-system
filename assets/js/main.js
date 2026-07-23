document.addEventListener("DOMContentLoaded", function () {
    // 1. Dark Mode Theme Switching Feature Logic
    const themeToggleBtn = document.getElementById("theme-toggle");
    const darkModeStyle = document.getElementById("dark-mode-stylesheet");

    themeToggleBtn.addEventListener("click", function () {
        if (darkModeStyle.hasAttribute("disabled")) {
            darkModeStyle.removeAttribute("disabled");
            document.body.classList.remove("bg-light");
            document.body.classList.add("bg-dark", "text-white");
            localStorage.setItem("theme", "dark");
        } else {
            darkModeStyle.setAttribute("disabled", "true");
            document.body.classList.remove("bg-dark", "text-white");
            document.body.classList.add("bg-light");
            localStorage.setItem("theme", "light");
        }
    });

    // 2. Active Class Nav Link Assignment Engine Logic
    const currentUrl = window.location.href;
    const navLinks = document.querySelectorAll(".sidebar-container .nav-link");
    navLinks.forEach(link => {
        if (currentUrl.includes(link.getAttribute("href").replace("../", ""))) {
            link.classList.add("active");
        }
    });

    // 3. Simple Timeout to Auto-fade System Alert Notices
    const alertBox = document.getElementById("flash-alert");
    if (alertBox) {
        setTimeout(() => {
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            setTimeout(() => alertBox.remove(), 500);
        }, 400);
    }
});