document.addEventListener("DOMContentLoaded", () => {
    const heroText = document.querySelector(".hero-text");
    const contactForm = document.getElementById("contact-form");
    const contactStatus = document.getElementById("contact-status");
    const submitButton = contactForm?.querySelector("button[type='submit']");
    if (heroText) heroText.classList.add("fade-in");

    contactForm?.addEventListener("submit", async event => {
        event.preventDefault();
        contactStatus.textContent = "";
        if (!window.supabaseClient) {
            contactStatus.textContent = "Konfigurasi Supabase belum diisi. Isi SUPABASE_URL dan SUPABASE_ANON_KEY.";
            return;
        }
        submitButton.disabled = true;
        submitButton.textContent = "Mengirim...";
        const formData = new FormData(contactForm);
        const { error } = await window.supabaseClient
            .from("pesan_kontak")
            .insert([{
                nama: String(formData.get("nama")),
                email: String(formData.get("email")),
                pesan: String(formData.get("pesan"))
            }]);
        if (error) {
            console.error("Gagal menyimpan pesan kontak.", error);
            contactStatus.textContent = "Pesan gagal dikirim. Periksa koneksi dan coba lagi.";
        } else {
            contactStatus.textContent = "Pesan berhasil dikirim. Terima kasih!";
            contactForm.reset();
        }
        submitButton.disabled = false;
        submitButton.textContent = "Kirim Pesan";
    });
});
