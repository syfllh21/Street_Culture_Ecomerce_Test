<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .bundle-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 40px 20px 80px;
        background: transparent;
        font-family: 'Inter', sans-serif;
        position: relative;
    }

    .slider-container {
        width: 100%;
        max-width: 550px;
        position: relative;
        margin-bottom: 30px;
    }

    .image-viewport {
        width: 100%;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: none;
    }

    .slider-wrapper {
        display: flex;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .hero-image {
        min-width: 100%;
        height: auto;
        max-height: 550px;
        object-fit: contain;
        background: transparent;
    }

    .nav-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid #eee;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: all 0.3s;
        z-index: 10;
        color: #000;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .nav-arrow:hover {
        background: #000;
        color: #fff;
        transform: translateY(-50%) scale(1.1);
    }

    .prev-arrow {
        left: -60px;
    }

    .next-arrow {
        right: -60px;
    }

    .info-container {
        width: 100%;
        max-width: 850px;
        text-align: center;
        min-height: 400px;
    }

    .product-list {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .item-box {
        width: 150px;
    }

    .item-name {
        font-size: 10px;
        font-weight: 800;
        margin-bottom: 8px;
        min-height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-transform: uppercase;
        line-height: 1.2;
        color: #333;
    }

    .badge-grey {
        background: #fff;
        color: #666;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        display: inline-block;
        border: 1px solid #ddd;
    }

    .plus-sign {
        font-size: 24px;
        font-weight: 300;
        color: #ccc;
        margin-top: 10px;
        align-self: center;
    }

    .price-tag {
        font-size: 42px;
        font-weight: 900;
        margin: 25px 0 10px;
        letter-spacing: -1.5px;
        color: #000;
    }

    .btn-buy-now {
        background: #000;
        color: #fff;
        border: none;
        padding: 18px 100px;
        border-radius: 50px;
        font-weight: 800;
        cursor: pointer;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 1px;
        transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .btn-buy-now:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .dots {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 30px;
    }

    .dot {
        width: 10px;
        height: 10px;
        background: #e0e0e0;
        border-radius: 50%;
        cursor: pointer;
        transition: 0.4s;
    }

    .dot.active {
        background: #000;
        transform: scale(1.5);
    }

    @media (max-width: 768px) {
        .prev-arrow {
            left: 10px;
        }

        .next-arrow {
            right: 10px;
        }

        .item-box {
            width: 45%;
        }

        .btn-buy-now {
            width: 100%;
            padding: 15px 20px;
        }

        .nav-arrow {
            width: 35px;
            height: 35px;
        }
    }
</style>

<div class="bundle-wrapper">
    <div class="slider-container">
        <button type="button" class="nav-arrow prev-arrow" onclick="moveSlide(-1)">&#10094;</button>
        <div class="image-viewport">
            <div class="slider-wrapper" id="mainSlider">
                <?php if (!empty($bundle['slides'])): ?>
                    <?php foreach ($bundle['slides'] as $img):
                        $imgClean = trim($img);
                        $filePath = 'uploads/bundle/' . $imgClean;
                        if (!file_exists(FCPATH . $filePath)) {
                            $filePath = 'uploads/produk/' . $imgClean;
                        }
                        ?>
                        <img src="<?= base_url($filePath) ?>" class="hero-image" alt="Bundle View"
                            onerror="this.src='<?= base_url('uploads/produk/default.png') ?>'">
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <button type="button" class="nav-arrow next-arrow" onclick="moveSlide(1)">&#10095;</button>
    </div>

    <div class="info-container" id="infoContent"></div>

    <div class="dots">
        <?php if (!empty($bundle['slides'])): ?>
            <?php foreach ($bundle['slides'] as $idx => $img): ?>
                <div class="dot" id="dot<?= $idx ?>" onclick="changeSlide(<?= $idx ?>)"></div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    const bData = <?= json_encode($bundle) ?>;
    const isLoggedIn = <?= (session()->has('user_id')) ? 'true' : 'false' ?>;
    const checkoutUrl = "<?= base_url('dashboard/checkout') ?>";
    const loginUrl = "<?= base_url('login') ?>";

    let currentIdx = 0;
    const totalSlides = <?= !empty($bundle['slides']) ? count($bundle['slides']) : 0 ?>;

    // Harga dinamis dari database (Controller)
    const PRICE_ACC = bData.price_acc || 200000;
    const PRICE_FULL = bData.price_full || 330000;

    function formatIDR(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }

    function createBox(obj, defaultLabel) {
        if (!obj || !obj.name) return '';
        const name = obj.name;
        const size = obj.size || 'ALL SIZE';

        return `
            <div class="item-box">
                <div class="item-name">${name}</div>
                <span style="font-size:9px; color:#aaa; display:block; margin-bottom:4px; font-weight:600;">SIZE</span>
                <div class="badge-grey">${size}</div>
            </div>`;
    }

    function renderInfo(idx) {
        const target = document.getElementById('infoContent');
        if (!target || !bData) return;

        let itemsHtml = "";
        let currentPrice = (idx === 0) ? PRICE_ACC : PRICE_FULL;
        const plus = `<div class="plus-sign">+</div>`;

        if (idx === 0) {
            // SLIDE 1: Otomatis mengambil sub_info (Pants) dan extra_info (Gelang/Topi/Dll)
            // Sesuai pilihan Admin di database
            itemsHtml = `
                <div class="product-list">
                    ${createBox(bData.sub_info, "ITEM 1")}
                    ${plus}
                    ${createBox(bData.extra_info, "ITEM 2")}
                </div>`;
        } else {
            // SLIDE 2: Full Pack (Baju + Pants + Aksesoris)
            itemsHtml = `
                <div class="product-list">
                    ${createBox(bData.main_info, "MAIN ITEM")}
                    ${plus}
                    ${createBox(bData.sub_info, "ITEM 1")}
                    ${plus}
                    ${createBox(bData.extra_info, "ITEM 2")}
                </div>`;
        }

        const bonusName = (bData.bonus_info && bData.bonus_info.name) ? bData.bonus_info.name : 'FREE STICKER PACKAGING';

        target.innerHTML = `
            ${itemsHtml}
            <div class="bonus-section">
                <div class="plus-sign" style="margin-top:0">+</div>
                <div class="bonus-label" style="font-size:12px; font-weight:700; color:#333;">${bonusName}</div>
                <div class="badge-grey" style="background:#000; color:#fff; border:none; margin-top:5px;">FREE</div>
            </div>
            <div class="price-tag">${formatIDR(currentPrice)}</div>
            <button type="button" class="btn-buy-now" onclick="handleBuyNow(${currentPrice})">BUY NOW</button>
        `;

        document.querySelectorAll('.dot').forEach(d => d.classList.remove('active'));
        const activeDot = document.getElementById('dot' + idx);
        if (activeDot) activeDot.classList.add('active');
    }

    function changeSlide(idx) {
        currentIdx = idx;
        const slider = document.getElementById('mainSlider');
        if (slider) {
            slider.style.transform = `translateX(-${idx * 100}%)`;
        }
        renderInfo(idx);
    }

    function moveSlide(direction) {
        if (totalSlides === 0) return;
        currentIdx = (currentIdx + direction + totalSlides) % totalSlides;
        changeSlide(currentIdx);
    }

    function handleBuyNow(finalPrice) {
        if (!isLoggedIn) {
            alert("Silakan login terlebih dahulu untuk melakukan pembelian.");
            window.location.href = loginUrl;
            return;
        }

        const packageType = (currentIdx === 0) ? 'accessories_only' : 'full_pack';
        const bundleId = bData.id;

        const finalRedirect = `${checkoutUrl}?bundle_id=${bundleId}&package_type=${packageType}&price=${finalPrice}`;
        window.location.href = finalRedirect;
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (totalSlides > 0) {
            changeSlide(0);
        }
    });
</script>

<?= $this->endSection() ?>