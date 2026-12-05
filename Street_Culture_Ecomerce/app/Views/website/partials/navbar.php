<nav class="navbar fixed-top bg-light shadow-sm">
    <div class="container position-relative d-flex justify-content-center">

        <div class="cart-wrapper">
            <a href="<?= session()->get('isLoggedIn') ? base_url('dashboard/cart') : base_url('login') ?>">
                <img src="<?= base_url('assets/img/cart.png') ?>" class="cart-icon" alt="cart">
                <?php
                $cart = session()->get('cart') ?? [];
                $totalQty = count($cart);
                ?>
                <span class="cart-badge">
                    <?= $totalQty ?>
                </span>
            </a>
        </div>

        <ul class="navbar-nav align-items-center flex-row">

            <li class="nav-item px-3">
                <a class="nav-link <?= uri_string() == 'about' ? 'active' : '' ?>"
                    href="<?= base_url('about') ?>">ABOUT</a>
            </li>

            <li class="nav-item px-3">
                <a class="nav-link <?= uri_string() == 'contact' ? 'active' : '' ?>"
                    href="<?= base_url('contact') ?>">CONTACT</a>
            </li>

            <li class="nav-item px-4">
                <a href="<?= base_url('/') ?>" class="nav-logo">
                    <img src="<?= base_url('assets/img/logo.png') ?>" alt="Street Culture">
                </a>
            </li>

            <li class="nav-item px-3">
                <a class="nav-link <?= uri_string() == 'design' ? 'active' : '' ?>"
                    href="<?= base_url('design') ?>">DESIGN</a>
            </li>

            <li class="nav-item px-3 dropdown">

                <?php if (session()->get('isLoggedIn')): ?>

                    <a class="nav-link dropdown-toggle <?= strpos(uri_string(), 'dashboard') !== false ? 'active' : '' ?>"
                        data-bs-toggle="dropdown" href="#">
                        👋
                        <?= session()->get('name') ?>
                    </a>

                    <ul class="dropdown-menu text-center">

                        <?php if (session()->get('role') == 'user'): ?>
                            <li>
                                <a class="dropdown-item" href="<?= base_url('dashboard/account') ?>">My Account</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= base_url('dashboard/riwayat') ?>">Riwayat Pembelian</a>
                            </li>
                        <?php endif; ?>

                        <?php if (session()->get('role') == 'admin'): ?>
                            <li>
                                <a class="dropdown-item" href="<?= base_url('admin/dashboard') ?>">Dashboard Admin</a>
                            </li>
                        <?php endif; ?>

                        <?php if (session()->get('role') == 'owner'): ?>
                            <li>
                                <a class="dropdown-item" href="<?= base_url('owner/dashboard') ?>">Dashboard Owner</a>
                            </li>
                        <?php endif; ?>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item text-danger" href="<?= base_url('logout') ?>">Logout</a>
                        </li>
                    </ul>

                <?php else: ?>

                    <a class="nav-link <?= uri_string() == 'login' ? 'active' : '' ?>" href="<?= base_url('login') ?>">
                        ACCOUNT
                    </a>

                <?php endif; ?>

            </li>

        </ul>

    </div>
</nav>