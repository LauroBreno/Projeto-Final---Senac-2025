import "./bootstrap";

// Botão WhatsApp
const btn = document.querySelector(".whatsapp-btn");
function startShakeCycle() {
    btn.classList.add("shake");
    setTimeout(() => {
        btn.classList.remove("shake");
    }, 1000);
}
window.addEventListener("load", () => {
    setTimeout(() => {
        startShakeCycle();
        setInterval(startShakeCycle, 10000);
    }, 10000);
});

// Menu hamburguer
const hamburger = document.querySelector(".hamburger");
const navMenu = document.querySelector(".nav-container");
hamburger.addEventListener("click", () => {
    const isOpen = navMenu.classList.toggle("active");
    hamburger.setAttribute("aria-expanded", isOpen);
});
