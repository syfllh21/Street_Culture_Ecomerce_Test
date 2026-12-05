<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<!-- Tailwind CSS CDN dengan Preflight Nonaktif agar komponen Bootstrap navbar & footer tidak terganggu -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: {
            preflight: false,
        },
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif],
                },
                colors: {
                    neutral: {
                        50: '#fafafa',
                        100: '#f5f5f5',
                        200: '#e5e5e5',
                        300: '#d4d4d4',
                        400: '#a3a3a3',
                        500: '#737373',
                        600: '#525252',
                        700: '#404040',
                        800: '#262626',
                        900: '#171717',
                    }
                }
            }
        }
    }
</script>

<style>
    .sc-success-wrapper {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #171717;
    }
</style>

<div class="sc-success-wrapper min-h-screen bg-white py-12 md:py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">

        <!-- ================= BAGIAN 1: HEADER PESANAN SELESAI ================= -->
        <div class="text-center">
            <!-- Ikon Centang Keberhasilan Monokrom -->
            <div class="w-14 h-14 md:w-16 md:h-16 mx-auto mb-5 rounded-full border-2 border-neutral-900 flex items-center justify-center">
                <svg class="w-7 h-7 text-neutral-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>

            <!-- Judul & Subjudul -->
            <h1 class="text-3xl md:text-4xl font-extrabold text-neutral-900 tracking-tight">
                Pesanan selesai
            </h1>
            <p class="text-neutral-500 text-sm md:text-base mt-2 max-w-xl mx-auto leading-relaxed">
                Terima kasih telah berbelanja. Pesanan telah diterima dan dinyatakan selesai.
            </p>

            <!-- Tautan Lanjut Belanja -->
            <div class="mt-3">
                <a href="<?= base_url('catalog') ?>" class="text-sm font-semibold text-neutral-900 underline hover:text-neutral-600 transition-colors">
                    Lanjut belanja
                </a>
            </div>
        </div>

        <!-- ================= BAGIAN 2: RINGKASAN PESANAN (ORDER SUMMARY CARD) ================= -->
        <div class="w-full bg-white border border-neutral-200 p-6 md:p-8 mt-10">
            <!-- Header Card (Flex Row) -->
            <div class="flex items-center justify-between pb-4 border-b border-neutral-200">
                <h2 class="text-base md:text-lg font-bold text-neutral-900 tracking-tight">
                    Ringkasan pesanan
                </h2>
                <span class="text-xs text-neutral-500 font-mono">
                    No. pesanan: #ORD-<?= str_pad($pesanan['id'] ?? 0, 4, '0', STR_PAD_LEFT) ?>
                </span>
            </div>

            <!-- Isi Card (Flex Row) -->
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 pt-6">
                <!-- Kiri & Tengah: Item yang Dipesan -->
                <div class="flex-1 w-full divide-y divide-neutral-100">
                    <?php if (!empty($items)): ?>
                        <?php foreach ($items as $item): ?>
                            <div class="flex items-center gap-4 py-3 first:pt-0 last:pb-0">
                                <!-- Kiri: Thumbnail Kotak Foto Produk (Background Abu-abu w-24 h-24) -->
                                <div class="w-24 h-24 bg-neutral-100 border border-neutral-200 shrink-0 overflow-hidden flex items-center justify-center">
                                    <img src="<?= base_url('uploads/produk/' . basename($item['gambar'] ?? 'default.png')) ?>" 
                                         alt="<?= esc($item['produk_name']) ?>" 
                                         class="w-full h-full object-cover"
                                         onerror="this.onerror=null; this.src='<?= base_url('uploads/produk/default.png') ?>';">
                                </div>

                                <!-- Tengah: Nama Produk, Jumlah, Harga Satuan -->
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm md:text-base font-bold text-neutral-900 uppercase tracking-tight">
                                        <?= esc($item['produk_name']) ?>
                                    </div>
                                    <div class="text-xs md:text-sm text-neutral-500 mt-1">
                                        Jumlah: <?= (int)$item['qty'] ?><?= !empty($item['size']) ? ' · Ukuran: ' . esc($item['size']) : '' ?>
                                    </div>
                                    <div class="text-xs md:text-sm text-neutral-600 mt-0.5 font-medium">
                                        Harga satuan: Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Fallback jika array items kosong -->
                        <div class="flex items-center gap-4 py-2">
                            <div class="w-24 h-24 bg-neutral-100 border border-neutral-200 shrink-0 flex items-center justify-center">
                                <span class="text-xs text-neutral-400 uppercase tracking-wider">Street Culture</span>
                            </div>
                            <div class="flex-1">
                                <div class="text-sm font-bold text-neutral-900 uppercase">Produk Street Culture</div>
                                <div class="text-xs text-neutral-500 mt-1">Jumlah: 1</div>
                                <div class="text-xs text-neutral-600 mt-0.5 font-medium">Harga satuan: Rp <?= number_format($pesanan['total'] ?? 0, 0, ',', '.') ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Kanan: Total Produk & Harga Total -->
                <div class="w-full lg:w-auto lg:text-right border-t lg:border-t-0 pt-4 lg:pt-0 border-neutral-100 shrink-0">
                    <?php 
                        $totalItemCount = 0;
                        if (!empty($items)) {
                            foreach ($items as $it) {
                                $totalItemCount += (int)($it['qty'] ?? 1);
                            }
                        } else {
                            $totalItemCount = 1;
                        }
                    ?>
                    <div class="text-xs text-neutral-400 font-medium">
                        Total produk · <?= $totalItemCount ?> item
                    </div>
                    <div class="text-3xl font-extrabold text-neutral-900 tracking-tight mt-1 font-mono">
                        Rp <?= number_format($pesanan['total'] ?? 0, 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= BAGIAN 3: REKOMENDASI UPSELLING (GRID 3 KOLOM) ================= -->
        <?php if (!empty($rekomendasiProduk)): ?>
        <div class="mt-14">
            <!-- Header Section Rekomendasi -->
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight uppercase">
                    Rekomendasi Untuk Anda
                </h2>
                <p class="text-xs md:text-sm text-neutral-500 mt-1">
                    Penawaran peningkatan kualitas bahan berdasarkan pesanan Anda yang telah selesai.
                </p>
            </div>

            <!-- Grid Layout (3 Kolom) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                <?php foreach ($rekomendasiProduk as $rek): ?>
                    <div class="bg-white border border-neutral-200 p-5 flex flex-col justify-between hover:border-neutral-900 transition-colors duration-200">
                        <div>
                            <!-- Thumbnail Produk Kotak (Background Abu-abu Terang) -->
                            <div class="aspect-square w-full bg-neutral-100 border border-neutral-200 mb-4 overflow-hidden flex items-center justify-center">
                                <img src="<?= base_url('uploads/produk/' . basename($rek['gambar'] ?? 'default.png')) ?>" 
                                     alt="<?= esc($rek['nama_produk']) ?>" 
                                     class="w-full h-full object-cover"
                                     onerror="this.onerror=null; this.src='<?= base_url('uploads/produk/default.png') ?>';">
                            </div>

                            <!-- Label Bahan & Kategori di Atas Judul -->
                            <span class="text-[10px] md:text-xs font-semibold tracking-widest uppercase text-neutral-500 mb-1.5 block font-mono">
                                BAHAN: <?= esc(strtoupper($rek['kategori_bahan'] ?? 'TEBAL')) ?> · <?= strtoupper(esc($rek['tingkatan'] ?? 'PREMIUM')) ?>
                            </span>

                            <!-- Nama Produk Rekomendasi (Font Tebal) -->
                            <h3 class="text-sm md:text-base font-bold text-neutral-900 uppercase tracking-tight line-clamp-1" title="<?= esc($rek['nama_produk']) ?>">
                                <?= esc($rek['nama_produk']) ?>
                            </h3>

                            <!-- Deskripsi / Info Spesifikasi Bahan -->
                            <p class="text-xs text-neutral-500 mt-2 line-clamp-2 leading-relaxed min-h-[36px]">
                                <?= !empty($rek['deskripsi']) ? esc(strip_tags($rek['deskripsi'])) : 'Kualitas bahan ' . esc($rek['kategori_bahan'] ?? 'Tebal') . ' dengan struktur kuat dan tahan lama.' ?>
                            </p>
                        </div>

                        <!-- Harga & Tombol Aksi -->
                        <div class="mt-4 pt-3 border-t border-neutral-100">
                            <!-- Harga Produk (Font Medium) -->
                            <div class="text-sm md:text-base font-medium text-neutral-900 font-mono">
                                Rp <?= number_format($rek['harga'] ?? 0, 0, ',', '.') ?>
                            </div>

                            <!-- Tombol Aksi "Lihat produk" (Outline Kotak Hitam) -->
                            <a href="<?= base_url('product/' . ($rek['id'] ?? 1)) ?>" 
                               class="mt-3 inline-flex items-center justify-center w-full py-2.5 px-4 text-xs font-bold uppercase tracking-wider text-neutral-900 bg-transparent border border-neutral-900 hover:bg-neutral-900 hover:text-white transition-colors duration-200 text-center">
                                Lihat produk
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        <!-- Tautan Navigasi Tambahan Bawah -->
        <div class="mt-12 pt-6 border-t border-neutral-200 text-center">
            <a href="<?= base_url('dashboard/riwayat') ?>" class="text-xs font-medium uppercase tracking-wider text-neutral-500 hover:text-neutral-900 transition-colors">
                &larr; Lihat Semua Riwayat Pesanan
            </a>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
