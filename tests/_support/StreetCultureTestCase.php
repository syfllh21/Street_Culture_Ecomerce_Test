<?php

namespace Tests\Support;

use CodeIgniter\Config\Factories;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;
use Config\Midtrans;

/**
 * Base class untuk feature & integration test Street Culture.
 * Selalu berjalan di database testing terisolasi (street_culture_phpunit)
 * dan tidak pernah menyentuh database utama.
 */
abstract class StreetCultureTestCase extends CIUnitTestCase
{
    use FeatureTestTrait;

    /** @var BaseConnection */
    protected $db;
    protected static bool $schemaChecked = false;

    /** @var array<string, int> */
    protected array $fixtures = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->db = Database::connect('tests');
        $dbName   = $this->db->getDatabase();

        if ($dbName === 'street_culture_test' || $dbName === '') {
            $this->fail('PENGAMAN: Tes tidak boleh berjalan di database utama (' . $dbName . ').');
        }

        if (!self::$schemaChecked) {
            $this->ensureSchemaImported();
            self::$schemaChecked = true;
        }

        // Bersihkan bucket throttler (login/register/payment) dan ikat ulang ke cache segar agar antar tes terisolasi
        cache()->clean();
        \Config\Services::injectMock('throttler', new \CodeIgniter\Throttle\Throttler(cache()));

        $this->resetTables();
        $this->injectMidtransConfig('', '');
        $this->seedBaseFixtures();
    }

    protected function tearDown(): void
    {
        Factories::reset('config');
        unset($_COOKIE[config('Security')->cookieName]);
        parent::tearDown();
    }

    protected function injectMidtransConfig(string $serverKey = '', string $clientKey = ''): void
    {
        $cfg               = new Midtrans();
        $cfg->serverKey    = $serverKey;
        $cfg->clientKey    = $clientKey;
        $cfg->isProduction = false;
        $cfg->isSanitized  = true;
        $cfg->is3ds        = true;

        Factories::injectMock('config', 'Midtrans', $cfg);
    }

    /**
     * Kirim request POST dengan cookie + token CSRF yang valid.
     *
     * @param array<string, mixed> $params
     * @param array<string, mixed> $session
     * @param array<string, string> $headers
     */
    protected function postWithCsrf(string $uri, array $params = [], array $session = [], array $headers = [])
    {
        $csrfToken  = csrf_hash();
        $secConfig  = config('Security');
        $cookieName = $secConfig->cookieName;

        // Cookie CSRF selalu menyimpan raw hash (tanpa randomisasi), sedangkan form/header
        // mengirim token teracak bila $tokenRandomize = true.
        $cookieHash = $csrfToken;
        if ($secConfig->tokenRandomize && strlen($csrfToken) === 64 && ctype_xdigit($csrfToken)) {
            $key        = substr($csrfToken, -32);
            $value      = substr($csrfToken, 0, 32);
            $cookieHash = bin2hex((string) hex2bin($value) ^ (string) hex2bin($key));
        }

        $_COOKIE[$cookieName] = $cookieHash;

        $params[csrf_token()] = $csrfToken;
        $headers['X-CSRF-TOKEN'] = $csrfToken;

        $test = $this;
        if (!empty($session)) {
            $test = $test->withSession($session);
        }

        return $test->withHeaders($headers)->post($uri, $params);
    }

    /**
     * Session login user biasa (pembeli).
     *
     * @return array<string, mixed>
     */
    protected function buyerSession(string $key = 'buyer1'): array
    {
        $id = $this->fixtures[$key];
        $row = $this->db->table('users')->where('id', $id)->get()->getRowArray();

        return [
            'user_id'    => (int) $row['id'],
            'name'       => (string) $row['name'],
            'email'      => (string) $row['email'],
            'role'       => (string) $row['role'],
            'isLoggedIn' => true,
        ];
    }

    /**
     * Session login admin.
     *
     * @return array<string, mixed>
     */
    protected function adminSession(): array
    {
        return $this->buyerSession('admin');
    }

    /**
     * Sisipkan akun admin tambahan langsung ke DB dan kembalikan ID-nya.
     */
    protected function createExtraUser(string $email, string $role = 'admin', string $status = 'aktif'): int
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('users')->insert([
            'name'       => 'Extra ' . $role,
            'email'      => $email,
            'password'   => password_hash('password123', PASSWORD_DEFAULT),
            'role'       => $role,
            'status'     => $status,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (int) $this->db->insertID();
    }

    protected function ensureSchemaImported(): void
    {
        $this->dropOutdatedTestSchema();

        if ($this->db->tableExists('pesanan') && $this->db->tableExists('pesanan_detail') && $this->db->tableExists('upsell_log')) {
            // Pastikan kolom size pada DB testing sudah varchar(255) mengikuti migration terbaru
            $this->db->query('ALTER TABLE `pesanan_detail` MODIFY `size` VARCHAR(255) DEFAULT NULL');
            $this->ensureAuditAndStatusSchema();
            return;
        }

        $sqlFile = ROOTPATH . 'street_culture_test.sql';
        if (!is_file($sqlFile)) {
            $this->fail('File skema street_culture_test.sql tidak ditemukan.');
        }

        $conn = $this->db->connID;
        if (!$conn instanceof \mysqli) {
            $this->fail('Koneksi testing bukan MySQLi.');
        }

        $sql = (string) file_get_contents($sqlFile);
        if (!$conn->multi_query($sql)) {
            $this->fail('Gagal impor skema testing: ' . $conn->error);
        }

        do {
            if ($res = $conn->store_result()) {
                $res->free();
            }
        } while ($conn->more_results() && $conn->next_result());

        if ($conn->errno) {
            $this->fail('Error impor skema testing: ' . $conn->error);
        }
    }

    /**
     * DB testing dari versi skema lama (tanpa payment_flag / unique key terbaru) dibuang lalu diimpor ulang
     * dari street_culture_test.sql supaya tes selalu berjalan di atas skema yang sama dengan aplikasi.
     */
    protected function dropOutdatedTestSchema(): void
    {
        if (!$this->db->tableExists('pesanan')) {
            return;
        }

        $cols = array_map('strtolower', $this->db->getFieldNames('pesanan'));
        if (in_array('payment_flag', $cols, true)) {
            return;
        }

        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($this->db->listTables() as $table) {
            $this->db->query("DROP TABLE IF EXISTS `{$table}`");
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
        $this->db->resetDataCache();
    }

    /**
     * Mirror migration AddAuditLogAndUserStatus untuk DB testing yang sudah ada (idempoten).
     */
    protected function ensureAuditAndStatusSchema(): void
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS `audit_log` (
                `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
                `user_id` int(11) DEFAULT NULL,
                `role` varchar(20) DEFAULT NULL,
                `aksi` varchar(60) NOT NULL,
                `entitas` varchar(60) NOT NULL,
                `entitas_id` varchar(64) DEFAULT NULL,
                `sebelum` mediumtext DEFAULT NULL,
                `sesudah` mediumtext DEFAULT NULL,
                `ip` varchar(45) DEFAULT NULL,
                `waktu` datetime NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
        );

        $cols = array_map('strtolower', $this->db->getFieldNames('users'));
        if (!in_array('status', $cols, true)) {
            $this->db->query("ALTER TABLE `users` ADD COLUMN `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif' AFTER `role`");
        }
        if (!in_array('totp_secret', $cols, true)) {
            $this->db->query("ALTER TABLE `users` ADD COLUMN `totp_secret` VARCHAR(64) DEFAULT NULL AFTER `status`");
        }
        if (!in_array('totp_enabled', $cols, true)) {
            $this->db->query("ALTER TABLE `users` ADD COLUMN `totp_enabled` TINYINT(1) NOT NULL DEFAULT 0 AFTER `totp_secret`");
        }

        $this->db->query(
            "CREATE TABLE IF NOT EXISTS `password_resets` (
                `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
                `email` varchar(100) NOT NULL,
                `token_hash` varchar(64) NOT NULL,
                `expires_at` datetime NOT NULL,
                `used_at` datetime DEFAULT NULL,
                `created_at` datetime NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_reset_token_hash` (`token_hash`),
                KEY `idx_reset_email` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
        );

        // Mirror migration AddQrisDanaPaymentSupport untuk DB testing (idempoten)
        if ($this->db->tableExists('pesanan')) {
            $pCols = array_map('strtolower', $this->db->getFieldNames('pesanan'));
            if (!in_array('metode_pembayaran', $pCols, true)) {
                $this->db->query("ALTER TABLE `pesanan` ADD COLUMN `metode_pembayaran` VARCHAR(30) NOT NULL DEFAULT 'midtrans' AFTER `total`");
            }
            if (!in_array('catatan_verifikasi', $pCols, true)) {
                $this->db->query("ALTER TABLE `pesanan` ADD COLUMN `catatan_verifikasi` TEXT DEFAULT NULL AFTER `bukti_pembayaran`");
            }
            if (!in_array('verified_at', $pCols, true)) {
                $this->db->query("ALTER TABLE `pesanan` ADD COLUMN `verified_at` DATETIME DEFAULT NULL AFTER `catatan_verifikasi`");
            }
            $this->db->query(
                "ALTER TABLE `pesanan` MODIFY `status` "
                . "ENUM('pending','menunggu_verifikasi','ditolak','lunas','proses','dikirim','selesai','dibatalkan') "
                . "NOT NULL DEFAULT 'pending'"
            );
        }
    }

    protected function resetTables(): void
    {
        $tables = [
            'password_resets',
            'audit_log',
            'upsell_log',
            'produk_upsell',
            'transaksi_pembayaran',
            'ulasan',
            'pesanan_detail',
            'pesanan',
            'diskon_produk',
            'diskon',
            'produk_bundle',
            'produk',
            'kategori',
            'users',
            'pengaturan_upselling',
            'settings',
        ];

        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($tables as $table) {
            if ($this->db->tableExists($table)) {
                $this->db->query("TRUNCATE TABLE `{$table}`");
            }
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }

    protected function seedBaseFixtures(): void
    {
        $now  = date('Y-m-d H:i:s');
        $hash = password_hash('password123', PASSWORD_DEFAULT);

        $this->db->table('users')->insert([
            'name'       => 'Buyer Satu',
            'email'      => 'buyer1@test.local',
            'password'   => $hash,
            'role'       => 'user',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $buyer1Id = (int) $this->db->insertID();

        $this->db->table('users')->insert([
            'name'       => 'Buyer Dua',
            'email'      => 'buyer2@test.local',
            'password'   => $hash,
            'role'       => 'user',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $buyer2Id = (int) $this->db->insertID();

        $this->db->table('users')->insert([
            'name'       => 'Admin Test',
            'email'      => 'admin@test.local',
            'password'   => $hash,
            'role'       => 'admin',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $adminId = (int) $this->db->insertID();

        $this->db->table('users')->insert([
            'name'       => 'Owner Test',
            'email'      => 'owner@test.local',
            'password'   => $hash,
            'role'       => 'owner',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $ownerId = (int) $this->db->insertID();

        $this->db->table('kategori')->insert(['nama_kategori' => 'T-Shirt']);
        $katTshirtId = (int) $this->db->insertID();

        $this->db->table('kategori')->insert(['nama_kategori' => 'Accessories']);
        $katAccId = (int) $this->db->insertID();

        // Produk reguler (stok 5, harga 130.000)
        $this->db->table('produk')->insert([
            'nama_produk'    => 'Regular Tee',
            'harga'          => 130000,
            'stok'           => 5,
            'id_kategori'    => $katTshirtId,
            'gambar'         => 'regular.png',
            'deskripsi'      => 'Kaos reguler test',
            'bahan'          => 'Cotton Combed 30s',
            'kategori_bahan' => 'Tipis',
            'tingkatan'      => 'reguler',
            'sizes'          => 'S,M,L,XL',
        ]);
        $regularId = (int) $this->db->insertID();

        // Produk premium untuk target upsell (stok 3, harga 160.000)
        $this->db->table('produk')->insert([
            'nama_produk'    => 'Premium Heavyweight Tee',
            'harga'          => 160000,
            'stok'           => 3,
            'id_kategori'    => $katTshirtId,
            'gambar'         => 'premium.png',
            'deskripsi'      => 'Kaos premium test',
            'bahan'          => 'Heavyweight 16s',
            'kategori_bahan' => 'Tebal',
            'tingkatan'      => 'premium',
            'sizes'          => 'S,M,L,XL',
        ]);
        $premiumId = (int) $this->db->insertID();

        // Produk pendamping bundle (stok 2, harga 90.000)
        $this->db->table('produk')->insert([
            'nama_produk'    => 'Street Cap',
            'harga'          => 90000,
            'stok'           => 2,
            'id_kategori'    => $katAccId,
            'gambar'         => 'cap.png',
            'deskripsi'      => 'Topi bundle test',
            'bahan'          => 'Canvas',
            'kategori_bahan' => 'Sedang',
            'tingkatan'      => 'reguler',
            'sizes'          => 'ALL SIZE',
        ]);
        $companionId = (int) $this->db->insertID();

        // Produk habis (stok 0, harga 100.000)
        $this->db->table('produk')->insert([
            'nama_produk'    => 'Sold Out Tee',
            'harga'          => 100000,
            'stok'           => 0,
            'id_kategori'    => $katTshirtId,
            'gambar'         => 'soldout.png',
            'deskripsi'      => 'Produk habis test',
            'bahan'          => 'Cotton Combed 24s',
            'kategori_bahan' => 'Sedang',
            'tingkatan'      => 'reguler',
            'sizes'          => 'M,L',
        ]);
        $soldOutId = (int) $this->db->insertID();

        // Relasi bundle: main = regularId, companion = companionId
        $this->db->table('produk_bundle')->insert([
            'main_product_id'   => $regularId,
            'bundle_product_id' => $companionId,
            'keterangan_bundle' => 'PAKET STREET',
            'bundle_image'      => 'bundle.png',
        ]);
        $bundleId = (int) $this->db->insertID();

        // Aturan upsell aktif: regularId -> premiumId (selisih 30.000)
        $this->db->table('produk_upsell')->insert([
            'produk_id_asal'   => $regularId,
            'produk_id_tujuan' => $premiumId,
            'tingkatan_asal'   => 'reguler',
            'tingkatan_tujuan' => 'premium',
            'keunggulan_bahan' => 'Bahan heavyweight lebih tebal',
            'selisih_harga'    => 30000,
            'is_active'        => 1,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);
        $upsellId = (int) $this->db->insertID();

        $this->db->table('pengaturan_upselling')->insert([
            'persentase_kenaikan' => 30,
            'upgrade_tipis'       => 'Sedang',
            'upgrade_sedang'      => 'Tebal',
            'updated_at'          => $now,
        ]);

        $this->fixtures = [
            'buyer1'      => $buyer1Id,
            'buyer2'      => $buyer2Id,
            'admin'       => $adminId,
            'owner'       => $ownerId,
            'kat_tshirt'  => $katTshirtId,
            'kat_acc'     => $katAccId,
            'regular'     => $regularId,
            'premium'     => $premiumId,
            'companion'   => $companionId,
            'soldout'     => $soldOutId,
            'bundle'      => $bundleId,
            'upsell'      => $upsellId,
        ];
    }
}
