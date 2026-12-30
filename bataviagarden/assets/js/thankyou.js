document.addEventListener("DOMContentLoaded", () => {
    const code = new URLSearchParams(window.location.search).get("kode");
    const codeWrap = document.getElementById("order-code-wrap");
    const codeElement = document.getElementById("order-code");
    if (!code || !codeWrap || !codeElement) return;
    codeElement.textContent = code;
    codeWrap.hidden = false;
});
