document.addEventListener("DOMContentLoaded", async () => {
    const productContainer = document.getElementById("product-list");
    const searchInput = document.getElementById("search");
    let products = [];
    const formatRupiah = value => `Rp ${Number(value).toLocaleString("id-ID")}`;
    const escapeHtml = value => String(value)
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
    const readCart = () => {
        try {
            return JSON.parse(localStorage.getItem("cart")) || [];
        } catch (error) {
            console.warn("Data keranjang tidak valid dan akan direset.", error);
            return [];
        }
    };
    const saveCart = cart => {
        localStorage.setItem("cart", JSON.stringify(cart));
        window.updateCartBadge?.();
    };
    const renderProducts = filter => {
        const normalizedFilter = filter.trim().toLowerCase();
        const filteredProducts = products.filter(product =>
            product.nama.toLowerCase().includes(normalizedFilter)
        );
        productContainer.innerHTML = "";
        if (!filteredProducts.length) {
            productContainer.innerHTML = '<p class="no-results">Produk tidak ditemukan.</p>';
            return;
        }
        filteredProducts.forEach(product => {
            const stock = Number(product.stok || 0);
            const isDisabled = stock <= 0;
            const card = document.createElement("article");
            card.className = "product-card";
            const image = product.gambar
                ? `<img class="product-image" src="${escapeHtml(product.gambar)}" alt="${escapeHtml(product.nama)}">`
                : '<div class="product-visual" aria-hidden="true">🌿</div>';
            card.innerHTML = `
                ${image}
                <span class="product-category">Stok tersedia: ${stock}</span>
                <h2>${escapeHtml(product.nama)}</h2>
                <p class="product-price">${formatRupiah(product.harga)}</p>
                <button class="btn add-to-cart" type="button"
                    data-id="${escapeHtml(product.id)}"
                    data-name="${escapeHtml(product.nama)}"
                    data-price="${Number(product.harga)}"
                    data-image="${escapeHtml(product.gambar || "")}"
                    data-stock="${stock}"
                    ${isDisabled ? "disabled" : ""}>
                    ${isDisabled ? "Stok Habis" : "Tambah ke Keranjang"}
                </button>
            `;
            productContainer.appendChild(card);
        });
    };
    const loadProducts = async () => {
        productContainer.innerHTML = '<p class="no-results">Memuat produk...</p>';
        if (!window.supabaseClient) {
            productContainer.innerHTML = '<p class="no-results">Konfigurasi Supabase belum diisi. Isi SUPABASE_URL dan SUPABASE_ANON_KEY pada assets/js/supabase.js.</p>';
            return;
        }
        const { data, error } = await window.supabaseClient
            .from("produk")
            .select("id,nama,harga,gambar,stok,tersedia")
            .eq("tersedia", true)
            .order("nama", { ascending: true });
        if (error) {
            console.error("Gagal memuat produk dari Supabase.", error);
            productContainer.innerHTML = '<p class="no-results">Produk gagal dimuat. Periksa koneksi dan konfigurasi Supabase, lalu muat ulang halaman.</p>';
            return;
        }
        products = data || [];
        renderProducts(searchInput.value);
    };

    productContainer.addEventListener("click", event => {
        const button = event.target.closest(".add-to-cart");
        if (!button || button.disabled) return;
        const produkId = button.dataset.id;
        const name = button.dataset.name;
        const price = Number(button.dataset.price);
        const image = button.dataset.image;
        const stock = Number(button.dataset.stock);
        const cart = readCart();
        const existing = cart.find(item =>
            String(item.produk_id ?? item.id) === String(produkId)
        );
        const currentQuantity = Number(existing?.jumlah ?? existing?.quantity ?? 0);
        if (existing && currentQuantity >= stock) {
            window.showToast?.(`Stok ${name} tersisa ${stock}.`);
            return;
        }
        if (existing) {
            existing.produk_id = produkId;
            existing.nama = name;
            existing.harga = price;
            existing.gambar = image;
            existing.jumlah = currentQuantity + 1;
            delete existing.id;
            delete existing.name;
            delete existing.quantity;
        } else {
            cart.push({
                produk_id: produkId,
                nama: name,
                harga: price,
                gambar: image,
                jumlah: 1
            });
        }
        saveCart(cart);
        window.showToast?.(`${name} ditambahkan ke keranjang.`);
    });

    searchInput.addEventListener("input", () => renderProducts(searchInput.value));
    await loadProducts();
});
