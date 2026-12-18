<?php
/**
 * Komponen reusable media kartu produk dengan efek hover tukar foto belakang / foto kedua.
 * Jika produk tidak memiliki foto belakang / foto kedua yang valid di disk, tampilan tidak berubah saat hover.
 *
 * Variabel yang diharapkan:
 * @var array  $product      Row produk (gambar, foto_belakang, foto_detail, gambar2, nama_produk)
 * @var bool   $isSoldOut    Apakah stok habis (opsional, default false)
 * @var string $wrapperClass Kelas tambahan pembungkus gambar (opsional)
 * @var string $wrapperStyle Inline style tambahan pembungkus (opsional)
 */

$isSoldOut    = !empty($isSoldOut);
$wrapperClass = (string) ($wrapperClass ?? 'mb-3');
$wrapperStyle = (string) ($wrapperStyle ?? '');

$frontFile = basename(trim((string) ($product['gambar'] ?? '')));
if ($frontFile === '') {
    $frontFile = 'default.jpg';
}
$frontUrl = base_url('uploads/produk/' . $frontFile);

// Cari foto belakang / foto kedua secara berurutan; hanya aktif jika file fisik benar-benar ada & berbeda
$hoverFile = '';
foreach (['foto_belakang', 'foto_detail', 'gambar2'] as $col) {
    $cand = basename(trim((string) ($product[$col] ?? '')));
    if ($cand !== '' && $cand !== $frontFile && is_file(FCPATH . 'uploads/produk/' . $cand)) {
        $hoverFile = $cand;
        break;
    }
}
$hasHoverSwap = ($hoverFile !== '');
$hoverUrl     = $hasHoverSwap ? base_url('uploads/produk/' . $hoverFile) : '';
$fallbackUrl  = base_url('assets/img/brand-link1.png');
?>
<div class="sc-product-media <?= $hasHoverSwap ? 'has-hover-swap' : '' ?> <?= $isSoldOut ? 'sc-is-soldout' : '' ?> <?= esc($wrapperClass, 'attr') ?>"<?= $wrapperStyle !== '' ? ' style="' . esc($wrapperStyle, 'attr') . '"' : '' ?>>
    <img src="<?= esc($frontUrl, 'attr') ?>"
         alt="<?= esc($product['nama_produk'] ?? 'Produk Street Culture', 'attr') ?>"
         class="sc-product-img sc-img-front"
         onerror="this.onerror=null;this.src='<?= esc($fallbackUrl, 'js') ?>';">
    <?php if ($hasHoverSwap): ?>
        <img src="<?= esc($hoverUrl, 'attr') ?>"
             alt="<?= esc(($product['nama_produk'] ?? 'Produk Street Culture') . ' - Tampak Belakang', 'attr') ?>"
             class="sc-product-img sc-img-back"
             loading="lazy"
             onerror="this.closest('.sc-product-media')?.classList.remove('has-hover-swap');this.remove();">
    <?php endif; ?>
</div>
