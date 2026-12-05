<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<style>
    /* Styling Daftar Produk */
    .product-img-circle {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 15px;
    }

    .card-ulasan {
        border-radius: 20px;
        transition: transform 0.2s;
    }

    .card-ulasan:hover {
        transform: translateY(-5px);
    }

    /* Styling MODAL (Disesuaikan dengan Gambar) */
    .modal-content-custom {
        border-radius: 30px !important;
        /* Membuat sudut sangat bulat sesuai gambar */
        border: none !important;
        padding: 20px;
    }

    .modal-header-custom {
        border-bottom: none;
        padding-top: 30px;
    }

    .rating-stars-wrapper {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin: 25px 0;
    }

    .rating-stars-wrapper i {
        font-size: 32px;
        cursor: pointer;
        color: #d1d1d1;
        /* Abu-abu muda default */
        transition: color 0.2s;
    }

    .rating-stars-wrapper i.active {
        color: #c4c4c4;
        /* Warna abu-abu gelap saat aktif sesuai gambar referensi */
    }

    /* Jika ingin bintang berwarna emas seperti standar, ganti warna di bawah ini */
    .rating-stars-wrapper i.selected {
        color: #f39c12;
    }

    .ulasan-textarea {
        background-color: #f1f1f1 !important;
        /* Warna background input abu-abu sangat muda */
        border: none !important;
        border-radius: 20px !important;
        padding: 20px !important;
        font-size: 14px;
        color: #888;
        resize: none;
    }

    .btn-kirim-ulasan {
        background-color: #000 !important;
        color: #fff !important;
        border-radius: 50px !important;
        padding: 12px 0 !important;
        font-weight: bold;
        width: 100%;
        margin-top: 20px;
        border: none;
    }
</style>

<div class="container" style="margin-top: 150px; margin-bottom: 100px;">
    <h2 class="text-center mb-5 fw-bold">Beri Ulasan</h2>

    <div class="row justify-content-center">
        <div class="col-md-9">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $p): ?>
                    <?php
                    // Cek folder berdasarkan nama atau tipe
                    $folder = (strpos(strtolower($p['produk_name']), 'bundle') !== false) ? 'bundle' : 'produk';
                    $imagePath = base_url('uploads/' . $folder . '/' . $p['gambar']);
                    ?>
                    <div class="card card-ulasan mb-4 border-0 shadow-sm p-3">
                        <div class="row align-items-center">
                            <div class="col-md-2 col-4 text-center">
                                <img src="<?= $imagePath ?>" class="product-img-circle"
                                    onerror="this.src='<?= base_url('assets/img/default.jpg') ?>'">
                            </div>
                            <div class="col-md-7 col-8">
                                <h5 class="fw-bold mb-1">
                                    <?= $p['produk_name'] ?>
                                </h5>
                                <p class="text-muted mb-0">Rp
                                    <?= number_format($p['harga'], 0, ',', '.') ?>
                                </p>
                                <p class="text-muted small mb-0">Color : Black | Size :
                                    <?= $p['size'] ?>
                                </p>
                            </div>
                            <div class="col-md-3 text-end mt-3 mt-md-0">
                                <button class="btn btn-dark rounded-pill px-4 btn-review" data-bs-toggle="modal"
                                    data-bs-target="#modalUlasan" data-id="<?= $p['id'] ?>"
                                    data-name="<?= $p['produk_name'] ?>">
                                    Beri Ulasan
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center p-5 card border-0 shadow-sm" style="border-radius: 20px;">
                    <p class="text-muted">Tidak ada produk untuk diulas.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUlasan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-body p-4">
                <h5 class="fw-bold mb-4">Berikan Penilaian</h5>

                <h6 class="fw-bold mb-1" id="display_product_name">T_shirt Street Culture</h6>
                <p class="text-muted small mb-4">Bagaimana kualitas produk ini menurut anda?</p>

                <form action="<?= base_url('dashboard/simpan_ulasan') ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_produk" id="input_product_id">
                    <input type="hidden" name="rating" id="input_rating" required>

                    <div class="rating-stars-wrapper">
                        <i class="fas fa-star" data-value="1"></i>
                        <i class="fas fa-star" data-value="2"></i>
                        <i class="fas fa-star" data-value="3"></i>
                        <i class="fas fa-star" data-value="4"></i>
                        <i class="fas fa-star" data-value="5"></i>
                    </div>

                    <div class="mb-3">
                        <textarea name="komentar" class="form-control ulasan-textarea" rows="5"
                            placeholder="Tulis ulasan Anda di sini (Opsional)"></textarea>
                    </div>

                    <button type="submit" class="btn btn-kirim-ulasan">Kirim Ulasan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const stars = document.querySelectorAll('.rating-stars-wrapper i');
        const ratingInput = document.getElementById('input_rating');
        const modalIdInput = document.getElementById('input_product_id');
        const modalNameDisplay = document.getElementById('display_product_name');

        // Logic Modal Data
        const reviewButtons = document.querySelectorAll('.btn-review');
        reviewButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                modalIdInput.value = this.getAttribute('data-id');
                modalNameDisplay.innerText = this.getAttribute('data-name');

                // Reset Form
                ratingInput.value = "";
                stars.forEach(s => s.classList.remove('active'));
            });
        });

        // Logic Bintang
        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                const val = star.getAttribute('data-value');
                ratingInput.value = val;

                stars.forEach((s, i) => {
                    if (i <= index) {
                        s.classList.add('active');
                    } else {
                        s.classList.remove('active');
                    }
                });
            });
        });
    });
</script>

<?= $this->endSection() ?>