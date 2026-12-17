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
        $csrfHash = csrf_hash();
        $cookieName = config('Security')->cookieName;
        $_COOKIE[$cookieName] = $csrfHash;

        $params[csrf_token()] = $csrfHash;
        $headers['X-CSRF-TOKEN'] = $csrfHash;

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

    protected function ensureSchemaImported(): void
    {
        if ($this->db->tableExists('pesanan') && $this->db->tableExists('pesanan_detail') && $this->db->tableExists('upsell_log')) {
            // Pastikan kolom size pada DB testing sudah varchar(255) mengikuti migration terbaru
            $this->db->query('ALTER TABLE `pesanan_detail` MODIFY `size` VARCHAR(255) DEFAULT NULL');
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

    protected function resetTables(): void
    {
        $tables = [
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
