// ==========================
// CART LOGIC
// ==========================

const cartBadge = document.querySelector('.cart-badge');

let cartItems = JSON.parse(localStorage.getItem('cart')) || [];

function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cartItems));
}

function updateCart(count) {
    if (!cartBadge) return;

    cartBadge.textContent = count > 0 ? count : '';
    cartBadge.classList.add('bump');

    setTimeout(() => cartBadge.classList.remove('bump'), 300);
}

function renderCartBadge() {
    const totalQty = cartItems.reduce((acc, item) => acc + item.qty, 0);
    updateCart(totalQty);
}

function addToCart(product) {
    const existing = cartItems.find(item => item.id === product.id);

    if (existing) {
        existing.qty++;
    } else {
        cartItems.push({ ...product, qty: 1 });
    }

    saveCart();
    renderCartBadge();
}

function removeFromCart(productId) {
    cartItems = cartItems.filter(item => item.id !== productId);
    saveCart();
    renderCartBadge();
}

function updateItemQty(productId, newQty) {
    const item = cartItems.find(i => i.id === productId);
    if (!item) return;

    item.qty = newQty > 0 ? newQty : 0;

    saveCart();
    renderCartBadge();
}

// first render
renderCartBadge();


// ==========================
// DOM READY
// ==========================

document.addEventListener("DOMContentLoaded", () => {

    // ================= SLIDER =================

    const wrapper = document.getElementById('imageWrapper');
    const slides = document.querySelectorAll('.product-detail-img');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    if (wrapper && slides.length) {

        let currentIndex = 0;
        const totalSlides = slides.length;

        function updateSlider() {
            wrapper.style.transform = `translateX(-${currentIndex * 100}%)`;

            prevBtn?.classList.toggle('d-none', currentIndex === 0);
            nextBtn?.classList.toggle('d-none', currentIndex === totalSlides - 1);
        }

        nextBtn?.addEventListener('click', () => {
            if (currentIndex < totalSlides - 1) {
                currentIndex++;
                updateSlider();
            }
        });

        prevBtn?.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                updateSlider();
            }
        });

        // swipe mobile
        let startX = 0;

        wrapper.addEventListener('touchstart', e => {
            startX = e.touches[0].clientX;
        });

        wrapper.addEventListener('touchend', e => {
            const diff = startX - e.changedTouches[0].clientX;

            if (diff > 50 && currentIndex < totalSlides - 1) currentIndex++;
            if (diff < -50 && currentIndex > 0) currentIndex--;

            updateSlider();
        });

        updateSlider();
    }


    // ================= CROSS SELL MODAL =================

    const modal = document.getElementById("crossModal");
    const closeBtn = document.getElementById("closeCross");

    if (!modal) return;

    function openModal(withValidation = true) {

        // validasi size hanya kalau dari tombol BUY
        if (withValidation) {
            const size = document.querySelector('input[name="size"]:checked');

            if (!size) {
                alert("Pilih size dulu");
                return;
            }
        }

        modal.classList.add("active");
        document.body.classList.add("modal-open");
    }

    function closeModal() {
        modal.classList.remove("active");
        document.body.classList.remove("modal-open");
    }

    // expose ke HTML onclick
    window.openCrossSell = () => openModal(true);

    closeBtn?.addEventListener("click", closeModal);

    modal.addEventListener("click", (e) => {
        if (e.target === modal) closeModal();
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeModal();
    });

    setTimeout(() => openModal(false), 800);

});