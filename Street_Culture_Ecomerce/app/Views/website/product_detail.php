<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<?php
function rupiah($angka)
{
    return 'Rp ' . number_format($angka ?? 0, 0, ',', '.');
}

$finalDeskripsi = !empty($deskripsi) ? $deskripsi : "- Heavy Weight 18s Indonesia <br> - 100% cotton <br> - Plastisol Ink Printed Front <br> - Free Sticker";

$cleanBundleDeals = [];
if (!empty($bundleDeals)) {
    foreach ($bundleDeals as $item) {
        if ((string) $item['bundle_product_id'] !== (string) $id_produk) {
            $cleanBundleDeals[] = $item;
        }
    }
}
?>

<section class="product-detail py-5 mt-5">
    <div class="container text-center">
        <?php if (!empty($images)): ?>
            <div class="slider-area">
                <div class="image-outer">
                    <div class="image-wrapper" id="imageWrapper">
                        <?php foreach ($images as $img): ?>
                            <img src="<?= base_url('uploads/produk/' . $img) ?>" class="product-detail-img"
                                alt="<?= esc($title) ?>">
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if (count($images) > 1): ?>
                    <div class="arrow-left" id="prevBtn"><i class="bi bi-chevron-left"></i></div>
                    <div class="arrow-right" id="nextBtn"><i class="bi bi-chevron-right"></i></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="mt-4 info-box">
            <h6 class="fw-semibold text-uppercase">
                <?= esc($title) ?>
            </h6>
            <div class="text-muted small mb-3">
                <div class="lh-lg">
                    <?= nl2br($finalDeskripsi) ?>
                </div>
            </div>
            <h5 class="fw-bold mb-3">
                <?= rupiah($mainPrice) ?>
            </h5>

            <form id="productForm">
                <input type="hidden" id="productId" value="<?= $id_produk ?? '' ?>">

                <?php if (!empty($sizes)): ?>
                    <div class="size-group d-flex justify-content-center gap-2 mb-4">
                        <?php foreach ($sizes as $size): ?>
                            <input type="radio" id="size<?= esc($size) ?>" name="size" value="<?= esc($size) ?>"
                                class="btn-check">
                            <label class="btn btn-outline-dark btn-sm rounded-0" for="size<?= esc($size) ?>">
                                <?= esc($size) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-center align-items-center gap-3">
                    <button type="button" onclick="handleTransaction('buy')" class="btn btn-dark rounded-pill px-5">BUY
                        NOW</button>
                    <button type="button" onclick="handleTransaction('cart')"
                        class="btn btn-outline-dark rounded-circle p-2 shadow-sm">
                        <i class="bi bi-cart3"></i>
                    </button>
                </div>

                <?php if (!empty($cleanBundleDeals)): ?>
                    <div class="mt-4">
                        <button type="button" id="triggerBundle"
                            class="btn btn-link text-dark text-decoration-none small fw-bold">
                            <i class="bi bi-plus-circle-fill me-1"></i> ADD BUNDLE DEALS
                        </button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>

<?php if (!empty($cleanBundleDeals)): ?>
    <div class="cross-modal" id="crossModal">
        <div class="cross-modal-content">
            <span class="close-cross" id="manualCloseBtn">&times;</span>
            <div class="modal-slider-viewport">
                <?php if (count($cleanBundleDeals) > 1): ?>
                    <div class="modal-arrow modal-arrow-left" id="modalPrev">&#8249;</div>
                    <div class="modal-arrow modal-arrow-right" id="modalNext">&#8250;</div>
                <?php endif; ?>
                <div class="modal-image-wrapper" id="modalImageWrapper">
                    <?php foreach ($cleanBundleDeals as $bundle): ?>
                        <div class="bundle-image-container">
                            <?php
                            $fileBundle = $bundle['bundle_image'] ?? '';
                            $fileProduk = $bundle['gambar_asli_produk'] ?? '';
                            $urlGambar = (!empty($fileBundle)) ? base_url('uploads/bundle/' . $fileBundle) : base_url('uploads/produk/' . $fileProduk);
                            ?>
                            <img src="<?= $urlGambar ?>" class="modal-slide-img" alt="Bundle Item">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div id="bundleInfoStatic">
                <div class="mini-summary">
                    <div id="bundleBreakdownContainer"></div>
                    <div class="sum-row total">
                        <span>TOTAL BUNDLE</span>
                        <span id="displayTotalPrice">...</span>
                    </div>
                </div>
                <button type="button" id="btnBundleAction" class="btn-bundle-buy">VIEW BUNDLE DETAIL</button>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // ... (Script Modal dan Slider tetap sama) ...
        const modal = document.getElementById('crossModal');
        const triggerBtn = document.getElementById('triggerBundle');
        const closeBtn = document.getElementById('manualCloseBtn');
        const modalWrapper = document.getElementById('modalImageWrapper');
        const bundleData = <?= json_encode($cleanBundleDeals) ?>;
        const mainPrice = <?= (int) ($mainPrice ?? 0) ?>;
        const mainTitle = "<?= esc($title) ?>";
        const baseUrl = "<?= base_url() ?>";

        function formatRupiah(number) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
        }

        function updateBundleInfo(idx) {
            if (!bundleData || bundleData.length < 1) return;
            const breakdownContainer = document.getElementById('bundleBreakdownContainer');
            let listHtml = "";
            let total = 0;
            let bundleRelId = bundleData[0].bundle_rel_id;

            if (idx === 0) {
                bundleData.forEach(item => {
                    listHtml += `<div class="sum-row"><span>${item.nama_produk}</span><span>${formatRupiah(item.harga)}</span></div>`;
                    total += parseInt(item.harga);
                });
            } else {
                listHtml += `<div class="sum-row"><span>${mainTitle}</span><span>${formatRupiah(mainPrice)}</span></div>`;
                total = mainPrice;
                bundleData.forEach(item => {
                    listHtml += `<div class="sum-row"><span>${item.nama_produk}</span><span>${formatRupiah(item.harga)}</span></div>`;
                    total += parseInt(item.harga);
                });
            }
            breakdownContainer.innerHTML = listHtml;
            document.getElementById('displayTotalPrice').textContent = formatRupiah(total);
            document.getElementById('btnBundleAction').onclick = () => {
                window.location.href = `${baseUrl}/home/bundle_detail/${bundleRelId}`;
            };
        }

        let modalIdx = 0;
        if (bundleData.length > 0 && modalWrapper) {
            updateBundleInfo(0);
            document.getElementById('modalNext')?.addEventListener('click', () => {
                modalIdx = (modalIdx + 1) % 2;
                modalWrapper.style.transform = `translateX(-${modalIdx * 100}%)`;
                updateBundleInfo(modalIdx);
            });
            document.getElementById('modalPrev')?.addEventListener('click', () => {
                modalIdx = (modalIdx - 1 + 2) % 2;
                modalWrapper.style.transform = `translateX(-${modalIdx * 100}%)`;
                updateBundleInfo(modalIdx);
            });
        }

        if (triggerBtn) triggerBtn.addEventListener('click', () => { modal.classList.add('active'); document.body.style.overflow = "hidden"; });
        if (closeBtn) closeBtn.addEventListener('click', () => { modal.classList.remove('active'); document.body.style.overflow = "auto"; });
    });

    window.handleTransaction = function (type) {
        const productId = document.getElementById('productId')?.value;
        const baseUrl = "<?= base_url() ?>";
        const sizeInput = document.querySelector('input[name="size"]:checked');

        if (!sizeInput) {
            alert("Pilih ukuran terlebih dahulu!");
            return;
        }

        if (type === 'buy') {
            // Langsung ke Checkout
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `${baseUrl}/dashboard/checkout`; // Arahkan ke Dashboard

            const fields = {
                'product_id': productId, // SINKRON: product_id
                'size': sizeInput.value,
                'package_type': 'standard'
            };

            for (const key in fields) {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = key; input.value = fields[key];
                form.appendChild(input);
            }
            document.body.appendChild(form);
            form.submit();

        } else if (type === 'cart') {
            const formData = new FormData();
            formData.append('product_id', productId); // SINKRON: product_id
            formData.append('size', sizeInput.value);

            fetch(`${baseUrl}/dashboard/addToCart`, { // Arahkan ke Dashboard
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
                },
                body: formData
            })
                .then(response => response.json())
                .then(res => {
                    if (res.status === 'success') {
                        alert(res.message || "Berhasil ditambahkan!");
                        window.location.href = `${baseUrl}/dashboard/cart`;
                    } else {
                        alert(res.message || "Gagal!");
                        if (res.message.includes("login")) window.location.href = `${baseUrl}/login`;
                    }
                })
                .catch(err => {
                    console.error("Error:", err);
                    alert("Gagal memproses. Cek koneksi atau status login.");
                });
        }
    };
</script>

<?= $this->endSection() ?>