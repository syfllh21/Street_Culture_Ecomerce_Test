<?php

function buildDrawioXml() {
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<mxfile host="app.diagrams.net" modified="' . date('c') . '" agent="Antigravity System Analyst" version="24.0.0">' . "\n";

    // -------------------------------------------------------------------------
    // DEFINISI DATA UTAMA
    // -------------------------------------------------------------------------
    $boundaries = [
        'V_Login' => ['label' => 'V_Login', 'sub' => 'website/login.php', 'modul' => 'auth'],
        'V_Register' => ['label' => 'V_Register', 'sub' => 'website/register.php', 'modul' => 'auth'],
        'V_Beranda' => ['label' => 'V_Beranda', 'sub' => 'website/index.php', 'modul' => 'home'],
        'V_Katalog' => ['label' => 'V_Katalog', 'sub' => 'website/catalog.php', 'modul' => 'home'],
        'V_Detail_Produk' => ['label' => 'V_Detail_Produk', 'sub' => 'website/product_detail.php', 'modul' => 'home'],
        'V_Detail_Bundle' => ['label' => 'V_Detail_Bundle', 'sub' => 'bundle/detail.php', 'modul' => 'home'],
        'V_About' => ['label' => 'V_About', 'sub' => 'website/about.php', 'modul' => 'home'],
        'V_Contact' => ['label' => 'V_Contact', 'sub' => 'website/contact.php', 'modul' => 'home'],
        'V_Design' => ['label' => 'V_Design', 'sub' => 'website/design.php', 'modul' => 'home'],
        'V_Keranjang' => ['label' => 'V_Keranjang', 'sub' => 'website/cart.php', 'modul' => 'cust'],
        'V_Checkout' => ['label' => 'V_Checkout', 'sub' => 'website/checkout.php', 'modul' => 'cust'],
        'V_Bayar_Pesanan' => ['label' => 'V_Bayar_Pesanan', 'sub' => 'website/order_pay.php', 'modul' => 'cust'],
        'V_Pesanan_Sukses' => ['label' => 'V_Pesanan_Sukses', 'sub' => 'website/order_success.php', 'modul' => 'cust'],
        'V_Riwayat_Pesanan' => ['label' => 'V_Riwayat_Pesanan', 'sub' => 'website/riwayat_pesanan.php', 'modul' => 'cust'],
        'V_Lacak_Pesanan' => ['label' => 'V_Lacak_Pesanan', 'sub' => 'website/lacak_pesanan.php', 'modul' => 'cust'],
        'V_Lihat_Resi' => ['label' => 'V_Lihat_Resi', 'sub' => 'website/lihat_resi.php', 'modul' => 'cust'],
        'V_Akun_Pelanggan' => ['label' => 'V_Akun_Pelanggan', 'sub' => 'website/account.php', 'modul' => 'cust'],
        'V_Dashboard_Admin' => ['label' => 'V_Dashboard_Admin', 'sub' => 'admin/dashboard.php', 'modul' => 'admin'],
        'V_Kelola_Produk' => ['label' => 'V_Kelola_Produk', 'sub' => 'admin/produk/index.php', 'modul' => 'admin'],
        'V_Kelola_Kategori' => ['label' => 'V_Kelola_Kategori', 'sub' => 'admin/kategori/index.php', 'modul' => 'admin'],
        'V_Kelola_Diskon' => ['label' => 'V_Kelola_Diskon', 'sub' => 'admin/diskon/index.php', 'modul' => 'admin'],
        'V_Kelola_Pesanan' => ['label' => 'V_Kelola_Pesanan', 'sub' => 'admin/pesanan/index.php', 'modul' => 'admin'],
        'V_Kelola_Upselling' => ['label' => 'V_Kelola_Upselling', 'sub' => 'admin/upselling/index.php', 'modul' => 'admin'],
        'V_Kelola_Ulasan' => ['label' => 'V_Kelola_Ulasan', 'sub' => 'admin/ulasan/index.php', 'modul' => 'admin'],
        'V_Kelola_User' => ['label' => 'V_Kelola_User', 'sub' => 'admin/user/index.php', 'modul' => 'admin'],
        'V_Laporan_Admin' => ['label' => 'V_Laporan_Admin', 'sub' => 'admin/laporan/index.php', 'modul' => 'admin'],
        'V_Pengaturan_Website' => ['label' => 'V_Pengaturan_Website', 'sub' => 'admin/settings/index.php', 'modul' => 'admin'],
        'V_Dashboard_Owner' => ['label' => 'V_Dashboard_Owner', 'sub' => 'owner/dashboard.php', 'modul' => 'owner'],
        'V_Laporan_Owner' => ['label' => 'V_Laporan_Owner', 'sub' => 'owner/laporan.php', 'modul' => 'owner'],
        'V_Cetak_Laporan_Owner' => ['label' => 'V_Cetak_Laporan_Owner', 'sub' => 'owner/laporan_print.php', 'modul' => 'owner'],
    ];

    $controls = [
        'C_Auth' => ['label' => 'C_Auth', 'sub' => 'AuthController.php', 'modul' => 'auth'],
        'C_Home' => ['label' => 'C_Home', 'sub' => 'Home.php', 'modul' => 'home'],
        'C_Dashboard_Pelanggan' => ['label' => 'C_Dashboard_Pelanggan', 'sub' => 'Website\\DashboardController.php', 'modul' => 'cust'],
        'C_Payment_Callback' => ['label' => 'C_Payment_Callback', 'sub' => 'PaymentCallbackController.php', 'modul' => 'pay'],
        'C_Admin_Dashboard' => ['label' => 'C_Admin_Dashboard', 'sub' => 'admin\\DashboardController.php', 'modul' => 'admin'],
        'C_Admin_Produk' => ['label' => 'C_Admin_Produk', 'sub' => 'admin\\ProdukController.php', 'modul' => 'admin'],
        'C_Admin_Kategori' => ['label' => 'C_Admin_Kategori', 'sub' => 'admin\\KategoriController.php', 'modul' => 'admin'],
        'C_Admin_Diskon' => ['label' => 'C_Admin_Diskon', 'sub' => 'admin\\DiskonController.php', 'modul' => 'admin'],
        'C_Admin_Pesanan' => ['label' => 'C_Admin_Pesanan', 'sub' => 'admin\\PesananController.php', 'modul' => 'admin'],
        'C_Admin_Upselling' => ['label' => 'C_Admin_Upselling', 'sub' => 'admin\\UpsellingController.php', 'modul' => 'admin'],
        'C_Admin_Ulasan' => ['label' => 'C_Admin_Ulasan', 'sub' => 'admin\\UlasanController.php', 'modul' => 'admin'],
        'C_Admin_User' => ['label' => 'C_Admin_User', 'sub' => 'admin\\UserController.php', 'modul' => 'admin'],
        'C_Admin_Laporan' => ['label' => 'C_Admin_Laporan', 'sub' => 'admin\\LaporanController.php', 'modul' => 'admin'],
        'C_Admin_Setting' => ['label' => 'C_Admin_Setting', 'sub' => 'admin\\SettingController.php', 'modul' => 'admin'],
        'C_Owner_Dashboard' => ['label' => 'C_Owner_Dashboard', 'sub' => 'owner\\DashboardController.php', 'modul' => 'owner'],
        'C_Owner_Laporan' => ['label' => 'C_Owner_Laporan', 'sub' => 'owner\\LaporanController.php', 'modul' => 'owner'],
    ];

    $entities = [
        'M_User' => ['label' => 'M_User', 'sub' => 'UserModel (users)'],
        'M_Produk' => ['label' => 'M_Produk', 'sub' => 'ProdukModel (produk)'],
        'M_Kategori' => ['label' => 'M_Kategori', 'sub' => 'KategoriModel (kategori)'],
        'M_Bundle' => ['label' => 'M_Bundle', 'sub' => 'BundleModel (produk_bundle)'],
        'M_Diskon' => ['label' => 'M_Diskon', 'sub' => 'DiskonModel (diskon)'],
        'M_Pesanan' => ['label' => 'M_Pesanan', 'sub' => 'PesananModel (pesanan)'],
        'M_Pesanan_Detail' => ['label' => 'M_Pesanan_Detail', 'sub' => 'PesananDetailModel (pesanan_detail)'],
        'M_Pengaturan_Upselling' => ['label' => 'M_Pengaturan_Upselling', 'sub' => 'PengaturanUpsellingModel (pengaturan_upselling)'],
        'M_Produk_Upsell' => ['label' => 'M_Produk_Upsell', 'sub' => 'ProdukUpsellModel (produk_upsell)'],
        'M_Upsell_Log' => ['label' => 'M_Upsell_Log', 'sub' => 'UpsellLogModel (upsell_log)'],
        'M_Transaksi_Pembayaran' => ['label' => 'M_Transaksi_Pembayaran', 'sub' => 'TransaksiPembayaranModel (transaksi_pembayaran)'],
        'M_Ulasan' => ['label' => 'M_Ulasan', 'sub' => 'UlasanModel (ulasan)'],
        'M_Setting' => ['label' => 'M_Setting', 'sub' => 'SettingModel (settings)'],
    ];

    $relationsVC = [
        ['V_Login', 'C_Auth'],
        ['V_Register', 'C_Auth'],
        ['V_Beranda', 'C_Home'],
        ['V_Katalog', 'C_Home'],
        ['V_Detail_Produk', 'C_Home'],
        ['V_Detail_Bundle', 'C_Home'],
        ['V_About', 'C_Home'],
        ['V_Contact', 'C_Home'],
        ['V_Design', 'C_Home'],
        ['V_Keranjang', 'C_Dashboard_Pelanggan'],
        ['V_Checkout', 'C_Dashboard_Pelanggan'],
        ['V_Bayar_Pesanan', 'C_Dashboard_Pelanggan'],
        ['V_Pesanan_Sukses', 'C_Dashboard_Pelanggan'],
        ['V_Riwayat_Pesanan', 'C_Dashboard_Pelanggan'],
        ['V_Lacak_Pesanan', 'C_Dashboard_Pelanggan'],
        ['V_Lihat_Resi', 'C_Dashboard_Pelanggan'],
        ['V_Akun_Pelanggan', 'C_Dashboard_Pelanggan'],
        ['V_Dashboard_Admin', 'C_Admin_Dashboard'],
        ['V_Kelola_Produk', 'C_Admin_Produk'],
        ['V_Kelola_Kategori', 'C_Admin_Kategori'],
        ['V_Kelola_Diskon', 'C_Admin_Diskon'],
        ['V_Kelola_Pesanan', 'C_Admin_Pesanan'],
        ['V_Kelola_Upselling', 'C_Admin_Upselling'],
        ['V_Kelola_Ulasan', 'C_Admin_Ulasan'],
        ['V_Kelola_User', 'C_Admin_User'],
        ['V_Laporan_Admin', 'C_Admin_Laporan'],
        ['V_Pengaturan_Website', 'C_Admin_Setting'],
        ['V_Dashboard_Owner', 'C_Owner_Dashboard'],
        ['V_Laporan_Owner', 'C_Owner_Laporan'],
        ['V_Cetak_Laporan_Owner', 'C_Owner_Laporan'],
    ];

    $relationsCM = [
        ['C_Auth', 'M_User'],
        ['C_Home', 'M_Produk'],
        ['C_Home', 'M_Kategori'],
        ['C_Home', 'M_Bundle'],
        ['C_Home', 'M_Ulasan'],
        ['C_Dashboard_Pelanggan', 'M_User'],
        ['C_Dashboard_Pelanggan', 'M_Produk'],
        ['C_Dashboard_Pelanggan', 'M_Bundle'],
        ['C_Dashboard_Pelanggan', 'M_Pesanan'],
        ['C_Dashboard_Pelanggan', 'M_Pesanan_Detail'],
        ['C_Dashboard_Pelanggan', 'M_Pengaturan_Upselling'],
        ['C_Dashboard_Pelanggan', 'M_Produk_Upsell'],
        ['C_Dashboard_Pelanggan', 'M_Upsell_Log'],
        ['C_Dashboard_Pelanggan', 'M_Ulasan'],
        ['C_Payment_Callback', 'M_Pesanan'],
        ['C_Payment_Callback', 'M_Produk'],
        ['C_Payment_Callback', 'M_Transaksi_Pembayaran'],
        ['C_Admin_Dashboard', 'M_User'],
        ['C_Admin_Dashboard', 'M_Produk'],
        ['C_Admin_Dashboard', 'M_Pesanan'],
        ['C_Admin_Produk', 'M_Produk'],
        ['C_Admin_Produk', 'M_Kategori'],
        ['C_Admin_Produk', 'M_Bundle'],
        ['C_Admin_Kategori', 'M_Kategori'],
        ['C_Admin_Kategori', 'M_Produk'],
        ['C_Admin_Diskon', 'M_Diskon'],
        ['C_Admin_Diskon', 'M_Produk'],
        ['C_Admin_Pesanan', 'M_Pesanan'],
        ['C_Admin_Pesanan', 'M_Pesanan_Detail'],
        ['C_Admin_Pesanan', 'M_Produk'],
        ['C_Admin_Pesanan', 'M_Transaksi_Pembayaran'],
        ['C_Admin_Upselling', 'M_Pengaturan_Upselling'],
        ['C_Admin_Ulasan', 'M_Ulasan'],
        ['C_Admin_Ulasan', 'M_Produk'],
        ['C_Admin_Ulasan', 'M_User'],
        ['C_Admin_User', 'M_User'],
        ['C_Admin_Laporan', 'M_Pesanan'],
        ['C_Admin_Setting', 'M_Setting'],
        ['C_Owner_Dashboard', 'M_Pesanan'],
        ['C_Owner_Dashboard', 'M_Produk'],
        ['C_Owner_Dashboard', 'M_User'],
        ['C_Owner_Laporan', 'M_Pesanan'],
    ];

    // Helper Styles
    $styleBoundary = 'shape=umlBoundary;whiteSpace=wrap;html=1;verticalLabelPosition=bottom;verticalAlign=top;align=center;strokeColor=#111111;strokeWidth=2;fillColor=#FFFFFF;fontFamily=Segoe UI, Arial, sans-serif;fontColor=#111111;';
    $styleControl = 'shape=umlControl;whiteSpace=wrap;html=1;verticalLabelPosition=bottom;verticalAlign=top;align=center;strokeColor=#111111;strokeWidth=2;fillColor=#F8F9FA;fontFamily=Segoe UI, Arial, sans-serif;fontColor=#111111;';
    $styleEntity = 'shape=umlEntity;whiteSpace=wrap;html=1;verticalLabelPosition=bottom;verticalAlign=top;align=center;strokeColor=#111111;strokeWidth=2;fillColor=#FFFFFF;fontFamily=Segoe UI, Arial, sans-serif;fontColor=#111111;';
    $styleEdge = 'edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;endArrow=none;endFill=0;strokeColor=#222222;strokeWidth=1.5;';

    // =========================================================================
    // 1. TAB 1: FULL SYSTEM ROBUSTNESS DIAGRAM (3 KOLOM LENGKAP)
    // =========================================================================
    $xml .= '  <diagram id="full_system" name="1. Full System (MVC Overview)">' . "\n";
    $xml .= '    <mxGraphModel dx="1600" dy="1200" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="2400" pageHeight="4200" math="0" shadow="0">' . "\n";
    $xml .= '      <root>' . "\n";
    $xml .= '        <mxCell id="0" />' . "\n";
    $xml .= '        <mxCell id="1" parent="0" />' . "\n";

    // Header Title
    $xml .= '        <mxCell id="title_header" value="&lt;b style=&quot;font-size:24px;&quot;&gt;ROBUSTNESS DIAGRAM MVC — STREET CULTURE E-COMMERCE&lt;/b&gt;&lt;br&gt;&lt;span style=&quot;font-size:13px; color:#555;&quot;&gt;3-Tier Architectural Robustness Model: Presentation (Boundary) — Application Logic (Control) — Data Persistence (Entity)&lt;/span&gt;" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;whiteSpace=wrap;rounded=0;" vertex="1" parent="1">' . "\n";
    $xml .= '          <mxGeometry x="100" y="30" width="2200" height="60" as="geometry" />' . "\n";
    $xml .= '        </mxCell>' . "\n";

    // 3 Swimlanes / Columns
    $col1X = 100; $col1W = 600;
    $col2X = 850; $col2W = 600;
    $col3X = 1600; $col3W = 600;
    $colH = 4000;
    $colY = 110;

    $xml .= '        <mxCell id="col_b" value="KOLOM 1: BOUNDARY (V_) — PRESENTATION LAYER" style="swimlane;whiteSpace=wrap;html=1;startSize=40;fillColor=#FAFAFA;strokeColor=#333333;strokeWidth=2;fontStyle=1;fontSize=14;fontFamily=Segoe UI, Arial, sans-serif;fontColor=#111111;collapsible=0;" vertex="1" parent="1">' . "\n";
    $xml .= '          <mxGeometry x="' . $col1X . '" y="' . $colY . '" width="' . $col1W . '" height="' . $colH . '" as="geometry" />' . "\n";
    $xml .= '        </mxCell>' . "\n";

    $xml .= '        <mxCell id="col_c" value="KOLOM 2: CONTROL (C_) — APPLICATION LOGIC LAYER" style="swimlane;whiteSpace=wrap;html=1;startSize=40;fillColor=#F4F6F8;strokeColor=#333333;strokeWidth=2;fontStyle=1;fontSize=14;fontFamily=Segoe UI, Arial, sans-serif;fontColor=#111111;collapsible=0;" vertex="1" parent="1">' . "\n";
    $xml .= '          <mxGeometry x="' . $col2X . '" y="' . $colY . '" width="' . $col2W . '" height="' . $colH . '" as="geometry" />' . "\n";
    $xml .= '        </mxCell>' . "\n";

    $xml .= '        <mxCell id="col_e" value="KOLOM 3: ENTITY (M_) — DATA PERSISTENCE LAYER" style="swimlane;whiteSpace=wrap;html=1;startSize=40;fillColor=#FAFAFA;strokeColor=#333333;strokeWidth=2;fontStyle=1;fontSize=14;fontFamily=Segoe UI, Arial, sans-serif;fontColor=#111111;collapsible=0;" vertex="1" parent="1">' . "\n";
    $xml .= '          <mxGeometry x="' . $col3X . '" y="' . $colY . '" width="' . $col3W . '" height="' . $colH . '" as="geometry" />' . "\n";
    $xml .= '        </mxCell>' . "\n";

    // Place 30 Boundaries vertically
    $bY = 180;
    $bSpacing = 125;
    $bCoords = [];
    foreach ($boundaries as $id => $info) {
        $val = '&lt;b style=&quot;font-size:12px;&quot;&gt;' . $info['label'] . '&lt;/b&gt;&lt;br&gt;&lt;span style=&quot;font-size:10px; color:#555;&quot;&gt;' . htmlspecialchars($info['sub']) . '&lt;/span&gt;';
        $x = $col1X + 260; // centered in col 1
        $y = $bY;
        $bCoords[$id] = ['x' => $x, 'y' => $y];
        $xml .= '        <mxCell id="' . $id . '" value="' . $val . '" style="' . $styleBoundary . '" vertex="1" parent="1">' . "\n";
        $xml .= '          <mxGeometry x="' . $x . '" y="' . $y . '" width="70" height="50" as="geometry" />' . "\n";
        $xml .= '        </mxCell>' . "\n";
        $bY += $bSpacing;
    }

    // Place 16 Controls vertically (spaced across height)
    $cY = 220;
    $cSpacing = 240;
    $cCoords = [];
    foreach ($controls as $id => $info) {
        $val = '&lt;b style=&quot;font-size:12px;&quot;&gt;' . $info['label'] . '&lt;/b&gt;&lt;br&gt;&lt;span style=&quot;font-size:10px; color:#555;&quot;&gt;' . htmlspecialchars($info['sub']) . '&lt;/span&gt;';
        $x = $col2X + 260;
        $y = $cY;
        $cCoords[$id] = ['x' => $x, 'y' => $y];
        $xml .= '        <mxCell id="' . $id . '" value="' . $val . '" style="' . $styleControl . '" vertex="1" parent="1">' . "\n";
        $xml .= '          <mxGeometry x="' . $x . '" y="' . $y . '" width="60" height="60" as="geometry" />' . "\n";
        $xml .= '        </mxCell>' . "\n";
        $cY += $cSpacing;
    }

    // Place 13 Entities vertically (spaced across height)
    $eY = 240;
    $eSpacing = 290;
    $eCoords = [];
    foreach ($entities as $id => $info) {
        $val = '&lt;b style=&quot;font-size:12px;&quot;&gt;' . $info['label'] . '&lt;/b&gt;&lt;br&gt;&lt;span style=&quot;font-size:10px; color:#555;&quot;&gt;' . htmlspecialchars($info['sub']) . '&lt;/span&gt;';
        $x = $col3X + 260;
        $y = $eY;
        $eCoords[$id] = ['x' => $x, 'y' => $y];
        $xml .= '        <mxCell id="' . $id . '" value="' . $val . '" style="' . $styleEntity . '" vertex="1" parent="1">' . "\n";
        $xml .= '          <mxGeometry x="' . $x . '" y="' . $y . '" width="60" height="60" as="geometry" />' . "\n";
        $xml .= '        </mxCell>' . "\n";
        $eY += $eSpacing;
    }

    // Edges V_ -- C_
    $edgeIdx = 1;
    foreach ($relationsVC as $rel) {
        $src = $rel[0];
        $tgt = $rel[1];
        $xml .= '        <mxCell id="e_' . $edgeIdx++ . '" style="' . $styleEdge . '" edge="1" parent="1" source="' . $src . '" target="' . $tgt . '">' . "\n";
        $xml .= '          <mxGeometry relative="1" as="geometry" />' . "\n";
        $xml .= '        </mxCell>' . "\n";
    }

    // Edges C_ -- M_
    foreach ($relationsCM as $rel) {
        $src = $rel[0];
        $tgt = $rel[1];
        $xml .= '        <mxCell id="e_' . $edgeIdx++ . '" style="' . $styleEdge . '" edge="1" parent="1" source="' . $src . '" target="' . $tgt . '">' . "\n";
        $xml .= '          <mxGeometry relative="1" as="geometry" />' . "\n";
        $xml .= '        </mxCell>' . "\n";
    }

    $xml .= '      </root>' . "\n";
    $xml .= '    </mxGraphModel>' . "\n";
    $xml .= '  </diagram>' . "\n";

    // -------------------------------------------------------------------------
    // FUNGSI GENERATOR SUB-DIAGRAM (PER MODUL)
    // -------------------------------------------------------------------------
    $modules = [
        'auth' => [
            'id' => 'mod_auth',
            'name' => '2. Modul Autentikasi',
            'title' => 'ROBUSTNESS DIAGRAM — MODUL AUTENTIKASI PENGGUNA',
            'boundaries' => ['V_Login', 'V_Register'],
            'controls' => ['C_Auth'],
            'entities' => ['M_User'],
            'height' => 700
        ],
        'home' => [
            'id' => 'mod_home',
            'name' => '3. Modul Katalog &amp; Publik',
            'title' => 'ROBUSTNESS DIAGRAM — MODUL KATALOG, DETAIL &amp; BERANDA PUBLIK',
            'boundaries' => ['V_Beranda', 'V_Katalog', 'V_Detail_Produk', 'V_Detail_Bundle', 'V_About', 'V_Contact', 'V_Design'],
            'controls' => ['C_Home'],
            'entities' => ['M_Produk', 'M_Kategori', 'M_Bundle', 'M_Ulasan'],
            'height' => 1100
        ],
        'cust' => [
            'id' => 'mod_cust',
            'name' => '4. Modul Keranjang &amp; Transaksi',
            'title' => 'ROBUSTNESS DIAGRAM — MODUL KERANJANG, CHECKOUT &amp; PESANAN PELANGGAN',
            'boundaries' => ['V_Keranjang', 'V_Checkout', 'V_Bayar_Pesanan', 'V_Pesanan_Sukses', 'V_Riwayat_Pesanan', 'V_Lacak_Pesanan', 'V_Lihat_Resi', 'V_Akun_Pelanggan'],
            'controls' => ['C_Dashboard_Pelanggan'],
            'entities' => ['M_User', 'M_Produk', 'M_Bundle', 'M_Pesanan', 'M_Pesanan_Detail', 'M_Pengaturan_Upselling', 'M_Produk_Upsell', 'M_Upsell_Log', 'M_Ulasan'],
            'height' => 1300
        ],
        'pay' => [
            'id' => 'mod_pay',
            'name' => '5. Modul Payment Midtrans',
            'title' => 'ROBUSTNESS DIAGRAM — MODUL CALLBACK &amp; FINISH PAYMENT GATEWAY (MIDTRANS)',
            'boundaries' => ['V_Bayar_Pesanan', 'V_Pesanan_Sukses'],
            'controls' => ['C_Payment_Callback'],
            'entities' => ['M_Pesanan', 'M_Produk', 'M_Transaksi_Pembayaran'],
            'height' => 700
        ],
        'admin' => [
            'id' => 'mod_admin',
            'name' => '6. Modul Operasional Admin',
            'title' => 'ROBUSTNESS DIAGRAM — MODUL MANAJEMEN OPERASIONAL ADMIN',
            'boundaries' => ['V_Dashboard_Admin', 'V_Kelola_Produk', 'V_Kelola_Kategori', 'V_Kelola_Diskon', 'V_Kelola_Pesanan', 'V_Kelola_Upselling', 'V_Kelola_Ulasan', 'V_Kelola_User', 'V_Laporan_Admin', 'V_Pengaturan_Website'],
            'controls' => ['C_Admin_Dashboard', 'C_Admin_Produk', 'C_Admin_Kategori', 'C_Admin_Diskon', 'C_Admin_Pesanan', 'C_Admin_Upselling', 'C_Admin_Ulasan', 'C_Admin_User', 'C_Admin_Laporan', 'C_Admin_Setting'],
            'entities' => ['M_User', 'M_Produk', 'M_Kategori', 'M_Bundle', 'M_Diskon', 'M_Pesanan', 'M_Pesanan_Detail', 'M_Pengaturan_Upselling', 'M_Ulasan', 'M_Setting', 'M_Transaksi_Pembayaran'],
            'height' => 1600
        ],
        'owner' => [
            'id' => 'mod_owner',
            'name' => '7. Modul Eksekutif Owner',
            'title' => 'ROBUSTNESS DIAGRAM — MODUL EKSEKUTIF OWNER &amp; LAPORAN SAH',
            'boundaries' => ['V_Dashboard_Owner', 'V_Laporan_Owner', 'V_Cetak_Laporan_Owner'],
            'controls' => ['C_Owner_Dashboard', 'C_Owner_Laporan'],
            'entities' => ['M_Pesanan', 'M_Produk', 'M_User'],
            'height' => 800
        ]
    ];

    foreach ($modules as $mKey => $mod) {
        $xml .= '  <diagram id="' . $mod['id'] . '" name="' . $mod['name'] . '">' . "\n";
        $xml .= '    <mxGraphModel dx="1200" dy="800" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1800" pageHeight="' . $mod['height'] . '" math="0" shadow="0">' . "\n";
        $xml .= '      <root>' . "\n";
        $xml .= '        <mxCell id="0" />' . "\n";
        $xml .= '        <mxCell id="1" parent="0" />' . "\n";

        // Title
        $xml .= '        <mxCell id="' . $mod['id'] . '_title" value="&lt;b style=&quot;font-size:18px;&quot;&gt;' . $mod['title'] . '&lt;/b&gt;&lt;br&gt;&lt;span style=&quot;font-size:12px; color:#555;&quot;&gt;Arsitektur 3 Kolom MVC: Boundary (V_) — Control (C_) — Entity (M_)&lt;/span&gt;" style="text;html=1;strokeColor=none;fillColor=none;align=center;verticalAlign=middle;whiteSpace=wrap;rounded=0;" vertex="1" parent="1">' . "\n";
        $xml .= '          <mxGeometry x="80" y="20" width="1640" height="50" as="geometry" />' . "\n";
        $xml .= '        </mxCell>' . "\n";

        // Columns
        $sY = 90;
        $sH = $mod['height'] - 120;
        $xml .= '        <mxCell id="' . $mod['id'] . '_col_b" value="KOLOM 1: BOUNDARY (V_)" style="swimlane;whiteSpace=wrap;html=1;startSize=36;fillColor=#FAFAFA;strokeColor=#444444;strokeWidth=1.5;fontStyle=1;fontSize=13;fontFamily=Segoe UI, Arial, sans-serif;fontColor=#111111;collapsible=0;" vertex="1" parent="1">' . "\n";
        $xml .= '          <mxGeometry x="80" y="' . $sY . '" width="480" height="' . $sH . '" as="geometry" />' . "\n";
        $xml .= '        </mxCell>' . "\n";

        $xml .= '        <mxCell id="' . $mod['id'] . '_col_c" value="KOLOM 2: CONTROL (C_)" style="swimlane;whiteSpace=wrap;html=1;startSize=36;fillColor=#F4F6F8;strokeColor=#444444;strokeWidth=1.5;fontStyle=1;fontSize=13;fontFamily=Segoe UI, Arial, sans-serif;fontColor=#111111;collapsible=0;" vertex="1" parent="1">' . "\n";
        $xml .= '          <mxGeometry x="660" y="' . $sY . '" width="480" height="' . $sH . '" as="geometry" />' . "\n";
        $xml .= '        </mxCell>' . "\n";

        $xml .= '        <mxCell id="' . $mod['id'] . '_col_e" value="KOLOM 3: ENTITY (M_)" style="swimlane;whiteSpace=wrap;html=1;startSize=36;fillColor=#FAFAFA;strokeColor=#444444;strokeWidth=1.5;fontStyle=1;fontSize=13;fontFamily=Segoe UI, Arial, sans-serif;fontColor=#111111;collapsible=0;" vertex="1" parent="1">' . "\n";
        $xml .= '          <mxGeometry x="1240" y="' . $sY . '" width="480" height="' . $sH . '" as="geometry" />' . "\n";
        $xml .= '        </mxCell>' . "\n";

        // Place Boundaries
        $bCount = count($mod['boundaries']);
        $bGap = ($sH - 80) / max($bCount, 1);
        $currY = $sY + 60;
        foreach ($mod['boundaries'] as $bId) {
            $info = $boundaries[$bId];
            $val = '&lt;b style=&quot;font-size:12px;&quot;&gt;' . $info['label'] . '&lt;/b&gt;&lt;br&gt;&lt;span style=&quot;font-size:10px; color:#555;&quot;&gt;' . htmlspecialchars($info['sub']) . '&lt;/span&gt;';
            $xml .= '        <mxCell id="' . $mod['id'] . '_' . $bId . '" value="' . $val . '" style="' . $styleBoundary . '" vertex="1" parent="1">' . "\n";
            $xml .= '          <mxGeometry x="285" y="' . (int)$currY . '" width="70" height="50" as="geometry" />' . "\n";
            $xml .= '        </mxCell>' . "\n";
            $currY += $bGap;
        }

        // Place Controls
        $cCount = count($mod['controls']);
        $cGap = ($sH - 80) / max($cCount, 1);
        $currY = $sY + 60 + ($cCount == 1 ? ($sH / 3) : 0);
        foreach ($mod['controls'] as $cId) {
            $info = $controls[$cId];
            $val = '&lt;b style=&quot;font-size:12px;&quot;&gt;' . $info['label'] . '&lt;/b&gt;&lt;br&gt;&lt;span style=&quot;font-size:10px; color:#555;&quot;&gt;' . htmlspecialchars($info['sub']) . '&lt;/span&gt;';
            $xml .= '        <mxCell id="' . $mod['id'] . '_' . $cId . '" value="' . $val . '" style="' . $styleControl . '" vertex="1" parent="1">' . "\n";
            $xml .= '          <mxGeometry x="870" y="' . (int)$currY . '" width="60" height="60" as="geometry" />' . "\n";
            $xml .= '        </mxCell>' . "\n";
            $currY += $cGap;
        }

        // Place Entities
        $eCount = count($mod['entities']);
        $eGap = ($sH - 80) / max($eCount, 1);
        $currY = $sY + 60;
        foreach ($mod['entities'] as $eId) {
            $info = $entities[$eId];
            $val = '&lt;b style=&quot;font-size:12px;&quot;&gt;' . $info['label'] . '&lt;/b&gt;&lt;br&gt;&lt;span style=&quot;font-size:10px; color:#555;&quot;&gt;' . htmlspecialchars($info['sub']) . '&lt;/span&gt;';
            $xml .= '        <mxCell id="' . $mod['id'] . '_' . $eId . '" value="' . $val . '" style="' . $styleEntity . '" vertex="1" parent="1">' . "\n";
            $xml .= '          <mxGeometry x="1450" y="' . (int)$currY . '" width="60" height="60" as="geometry" />' . "\n";
            $xml .= '        </mxCell>' . "\n";
            $currY += $eGap;
        }

        // Module Edges
        $mEdgeIdx = 1;
        foreach ($relationsVC as $rel) {
            if (in_array($rel[0], $mod['boundaries']) && in_array($rel[1], $mod['controls'])) {
                $src = $mod['id'] . '_' . $rel[0];
                $tgt = $mod['id'] . '_' . $rel[1];
                $xml .= '        <mxCell id="' . $mod['id'] . '_e_' . $mEdgeIdx++ . '" style="' . $styleEdge . '" edge="1" parent="1" source="' . $src . '" target="' . $tgt . '">' . "\n";
                $xml .= '          <mxGeometry relative="1" as="geometry" />' . "\n";
                $xml .= '        </mxCell>' . "\n";
            }
        }
        foreach ($relationsCM as $rel) {
            if (in_array($rel[0], $mod['controls']) && in_array($rel[1], $mod['entities'])) {
                $src = $mod['id'] . '_' . $rel[0];
                $tgt = $mod['id'] . '_' . $rel[1];
                $xml .= '        <mxCell id="' . $mod['id'] . '_e_' . $mEdgeIdx++ . '" style="' . $styleEdge . '" edge="1" parent="1" source="' . $src . '" target="' . $tgt . '">' . "\n";
                $xml .= '          <mxGeometry relative="1" as="geometry" />' . "\n";
                $xml .= '        </mxCell>' . "\n";
            }
        }

        $xml .= '      </root>' . "\n";
        $xml .= '    </mxGraphModel>' . "\n";
        $xml .= '  </diagram>' . "\n";
    }

    $xml .= '</mxfile>' . "\n";

    return $xml;
}

$outputFile = __DIR__ . '/../docs/robustness_diagram.drawio';
$xmlContent = buildDrawioXml();
file_put_contents($outputFile, $xmlContent);
echo "SUCCESS: Saved to " . realpath($outputFile) . " (Bytes: " . strlen($xmlContent) . ")\n";
