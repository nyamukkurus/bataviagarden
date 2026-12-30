document.addEventListener("DOMContentLoaded", () => {
    const cartItems = document.getElementById("cart-items");
    const totalPrice = document.getElementById("total-price");
    const cartEmpty = document.getElementById("cart-empty");
    const cartContent = document.getElementById("cart-content");
    const checkoutLink = document.getElementById("checkout-link");
    const formatRupiah = value => `Rp ${Number(value).toLocaleString("id-ID")}`;
    let cart = [];

    try {
        cart = JSON.parse(localStorage.getItem("cart")) || [];
    } catch (error) {
        console.warn("Data keranjang tidak valid dan akan direset.", error);
        localStorage.removeItem("cart");
    }

    const saveCart = () => {
        localStorage.setItem("cart", JSON.stringify(cart));
        window.updateCartBadge?.();
    };
    const renderCart = () => {
        cartItems.innerHTML = "";
        let total = 0;
        cart.forEach((item, index) => {
            const name = item.nama ?? item.name;
            const quantity = Number(item.jumlah ?? item.quantity ?? 1);
            const price = Number(item.harga ?? item.price ?? 0);
            const subtotal = price * quantity;
            total += subtotal;
            const row = document.createElement("tr");
            row.innerHTML = `
                <td data-label="Produk"><strong>${name}</strong></td>
                <td data-label="Harga">${formatRupiah(price)}</td>
                <td data-label="Jumlah">
                    <div class="quantity-control">
                        <button type="button" class="quantity-btn decrease" data-index="${index}" aria-label="Kurangi ${name}">−</button>
                        <span>${quantity}</span>
                        <button type="button" class="quantity-btn increase" data-index="${index}" aria-label="Tambah ${name}">+</button>
                    </div>
                </td>
                <td data-label="Subtotal">${formatRupiah(subtotal)}</td>
                <td data-label="Aksi"><button type="button" class="remove-btn" data-index="${index}">Hapus</button></td>
            `;
            cartItems.appendChild(row);
        });
        totalPrice.textContent = formatRupiah(total);
        const isEmpty = cart.length === 0;
        cartEmpty.hidden = !isEmpty;
        cartContent.hidden = isEmpty;
        checkoutLink?.toggleAttribute("aria-disabled", isEmpty);
        saveCart();
    };

    cartItems.addEventListener("click", event => {
        const button = event.target.closest("button[data-index]");
        if (!button) return;
        const index = Number(button.dataset.index);
        const item = cart[index];
        const quantity = Number(item.jumlah ?? item.quantity ?? 1);
        if (button.classList.contains("increase")) {
            item.jumlah = quantity + 1;
        } else if (button.classList.contains("decrease")) {
            item.jumlah = quantity - 1;
            if (item.jumlah <= 0) cart.splice(index, 1);
        } else if (button.classList.contains("remove-btn")) {
            cart.splice(index, 1);
        }
        if (item && item.jumlah !== undefined) {
            item.produk_id = item.produk_id ?? item.id;
            item.nama = item.nama ?? item.name;
            item.harga = item.harga ?? item.price;
            item.gambar = item.gambar ?? "";
            delete item.id;
            delete item.name;
            delete item.price;
            delete item.quantity;
        }
        renderCart();
    });

    checkoutLink.addEventListener("click", event => {
        if (cart.length === 0) {
            event.preventDefault();
            window.showToast?.("Keranjang kosong. Pilih produk terlebih dahulu.");
        }
    });
    renderCart();
});
