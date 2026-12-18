<?php
$cart = session()->get('cart') ?? [];
$totalQty = 0;
foreach ($cart as $item) {
    $totalQty += isset($item['qty']) ? (int)$item['qty'] : (isset($item['jumlah']) ? (int)$item['jumlah'] : 1);
}
$isLoggedIn = session()->get('isLoggedIn');
$userName   = session()->get('name');
$userRole   = session()->get('role');
$currentUri = uri_string();
?>

<!-- NAVBAR UTAMA (WIREFRAME 3-COLUMN MONOCHROME) -->
<nav class="sc-navbar">
    <div class="sc-navbar-container">

        <!-- MOBILE TOGGLE BUTTON (Hanya tampil di mobile/tablet < 992px) -->
        <div class="d-lg-none">
            <button class="sc-mobile-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#scMobileMenu" aria-controls="scMobileMenu" aria-label="Toggle navigation">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>

        <!-- KOLOM KIRI (DESKTOP: ABOUT & CONTACT) -->
        <div class="sc-nav-col-left d-none d-lg-flex">
            <a class="sc-nav-link <?= $currentUri == 'about' ? 'active' : '' ?>" href="<?= base_url('about') ?>">ABOUT</a>
            <a class="sc-nav-link <?= $currentUri == 'contact' ? 'active' : '' ?>" href="<?= base_url('contact') ?>">CONTACT</a>
        </div>

        <!-- KOLOM TENGAH (LOGO BRAND: STREET CULTURE) -->
        <div class="sc-nav-col-center">
            <a href="<?= base_url('/') ?>" class="sc-nav-logo">
                <span class="sc-nav-logo-text">STREET CULTURE</span>
            </a>
        </div>

        <!-- KOLOM KANAN (DESKTOP: DESIGN, ACCOUNT, CART) -->
        <div class="sc-nav-col-right d-none d-lg-flex">
            <a class="sc-nav-link <?= $currentUri == 'design' ? 'active' : '' ?>" href="<?= base_url('design') ?>">DESIGN</a>

            <?php if ($isLoggedIn): ?>
                <div class="dropdown">
                    <a class="sc-nav-link dropdown-toggle <?= strpos($currentUri, 'dashboard') !== false ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= esc($userName ?? 'ACCOUNT') ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end sc-dropdown-menu">
                        <?php if ($userRole != 'admin' && $userRole != 'owner'): ?>
                            <li><a class="dropdown-item" href="<?= base_url('dashboard/account') ?>">MY ACCOUNT</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('dashboard/riwayat') ?>">RIWAYAT PEMBELIAN</a></li>
                        <?php endif; ?>

                        <?php if ($userRole == 'admin'): ?>
                            <li><a class="dropdown-item" href="<?= base_url('admin/dashboard') ?>">DASHBOARD ADMIN</a></li>
                        <?php endif; ?>

                        <?php if ($userRole == 'owner'): ?>
                            <li><a class="dropdown-item" href="<?= base_url('owner/dashboard') ?>">DASHBOARD OWNER</a></li>
                        <?php endif; ?>

                        <li><hr class="dropdown-divider"></li>
                        <li><form method="post" action="<?= base_url('logout') ?>" class="m-0"><?= csrf_field() ?><button type="submit" class="dropdown-item text-danger">LOGOUT</button></form></li>
                    </ul>
                </div>
            <?php else: ?>
                <a class="sc-nav-link <?= $currentUri == 'login' ? 'active' : '' ?>" href="<?= base_url('login') ?>">ACCOUNT</a>
            <?php endif; ?>

            <!-- CART LINK (DESKTOP) -->
            <a href="<?= $isLoggedIn ? base_url('dashboard/cart') : base_url('login') ?>" class="sc-cart-btn" aria-label="Keranjang Belanja">
                <svg class="cart-icon-svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <?php if ($totalQty > 0): ?>
                    <span class="sc-cart-badge"><?= $totalQty ?></span>
                <?php endif; ?>
            </a>
        </div>

        <!-- CART ICON MOBILE (Tampil di kanan atas layar kecil) -->
        <div class="d-lg-none">
            <a href="<?= $isLoggedIn ? base_url('dashboard/cart') : base_url('login') ?>" class="sc-cart-btn" aria-label="Keranjang Belanja">
                <svg class="cart-icon-svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <?php if ($totalQty > 0): ?>
                    <span class="sc-cart-badge"><?= $totalQty ?></span>
                <?php endif; ?>
            </a>
        </div>

    </div>
</nav>

<!-- OFFCANVAS / MOBILE DRAWER MENU -->
<div class="offcanvas offcanvas-start sc-offcanvas" tabindex="-1" id="scMobileMenu" aria-labelledby="scMobileMenuLabel">
    <div class="sc-offcanvas-header">
        <h5 class="sc-nav-logo-text mb-0" id="scMobileMenuLabel">STREET CULTURE</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="sc-offcanvas-body">
        <a class="sc-mobile-nav-link" href="<?= base_url('/') ?>">BERANDA</a>
        <a class="sc-mobile-nav-link" href="<?= base_url('about') ?>">ABOUT</a>
        <a class="sc-mobile-nav-link" href="<?= base_url('contact') ?>">CONTACT</a>
        <a class="sc-mobile-nav-link" href="<?= base_url('design') ?>">DESIGN</a>
        
        <div class="pt-3 border-top">
            <?php if ($isLoggedIn): ?>
                <div class="text-xs text-muted mb-2 text-uppercase tracking-wider">Akun: <strong><?= esc($userName) ?></strong></div>
                <?php if ($userRole != 'admin' && $userRole != 'owner'): ?>
                    <a class="sc-mobile-nav-link" href="<?= base_url('dashboard/account') ?>">MY ACCOUNT</a>
                    <a class="sc-mobile-nav-link" href="<?= base_url('dashboard/riwayat') ?>">RIWAYAT PEMBELIAN</a>
                    <a class="sc-mobile-nav-link" href="<?= base_url('dashboard/cart') ?>">KERANJANG BELANJA (<?= $totalQty ?>)</a>
                <?php endif; ?>

                <?php if ($userRole == 'admin'): ?>
                    <a class="sc-mobile-nav-link" href="<?= base_url('admin/dashboard') ?>">DASHBOARD ADMIN</a>
                <?php endif; ?>

                <?php if ($userRole == 'owner'): ?>
                    <a class="sc-mobile-nav-link" href="<?= base_url('owner/dashboard') ?>">DASHBOARD OWNER</a>
                <?php endif; ?>

                <form method="post" action="<?= base_url('logout') ?>" class="m-0"><?= csrf_field() ?><button type="submit" class="sc-mobile-nav-link text-danger mt-2 border-0 bg-transparent p-0 text-start w-100">LOGOUT</button></form>
            <?php else: ?>
                <a class="sc-mobile-nav-link" href="<?= base_url('login') ?>">LOGIN / DAFTAR</a>
            <?php endif; ?>
        </div>
    </div>
</div>