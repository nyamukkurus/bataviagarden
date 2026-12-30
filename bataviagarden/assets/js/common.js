document.addEventListener("DOMContentLoaded", () => {
    const cartBadgeElements = document.querySelectorAll(".cart-badge");
    const menuToggle = document.querySelector(".menu-toggle");
    const navLinks = document.querySelector(".nav-links");

    window.updateCartBadge = () => {
        let cart = [];
        try {
            cart = JSON.parse(localStorage.getItem("cart")) || [];
        } catch (error) {
            console.warn("Data keranjang tidak valid dan akan direset.", error);
            cart = [];
        }
        const count = cart.reduce((sum, item) => sum + Number(item.jumlah ?? item.quantity ?? 0), 0);
        cartBadgeElements.forEach(badge => {
            badge.textContent = String(count);
        });
    };

    window.showToast = message => {
        const toast = document.getElementById("toast");
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add("show");
        window.clearTimeout(window.toastTimer);
        window.toastTimer = window.setTimeout(() => toast.classList.remove("show"), 2600);
    };

    menuToggle?.addEventListener("click", () => {
        const isOpen = navLinks?.classList.toggle("open");
        menuToggle.setAttribute("aria-expanded", String(Boolean(isOpen)));
    });

    window.updateCartBadge();
});
