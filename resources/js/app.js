document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.querySelector('.menu-toggle');
    const mobileNav = document.querySelector('.mobile-nav');
    const toast = document.getElementById('toast');
    const showToast = message => {
        if (!toast || !message) return;
        toast.textContent = message;
        toast.classList.add('show');
        window.clearTimeout(window.toastTimer);
        window.toastTimer = window.setTimeout(() => toast.classList.remove('show'), 2800);
    };
    menuToggle?.addEventListener('click', () => {
        const open = mobileNav?.classList.toggle('open');
        menuToggle.setAttribute('aria-expanded', String(Boolean(open)));
    });
    const success = document.getElementById('flash-success');
    const error = document.getElementById('flash-error');
    if (success) showToast(success.dataset.message);
    if (error) showToast(error.dataset.message);
    const search = document.getElementById('search');
    const products = document.querySelectorAll('.product-card[data-name]');
    search?.addEventListener('input', () => {
        const term = search.value.trim().toLowerCase();
        products.forEach(card => {
            card.hidden = !card.dataset.name.includes(term);
        });
    });
});
