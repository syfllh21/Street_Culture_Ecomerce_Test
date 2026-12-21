<?php

use App\Models\PesananModel;
use Tests\Support\StreetCultureTestCase;

/**
 * Verifikasi menyeluruh alur pembayaran QRIS (QRIS DANA) berdampingan dengan Midtrans:
 * checkout, upload bukti positif/negatif, anti-IDOR, tolak & unggah ulang, setujui lunas,
 * guard resi J&T, upselling pesanan selesai, pengaturan gambar QRIS, dan laporan gabungan.
 *
 * @internal
 */
final class QrisDanaPaymentTest extends StreetCultureTestCase
{
    private const AJAX = ['X-Requested-With' => 'XMLHttpRequest'];

    /** @var array<int, string> File sementara & hasil upload yang dibersihkan saat tearDown */
    private array $cleanupPaths = [];

    protected function tearDown(): void
    {
        $_FILES = [];
        service('superglobals')->setFilesArray([]);
        foreach ($this->cleanupPaths as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $this->cleanupPaths = [];
        parent::tearDown();
    }

    private function makeTempPng(string $prefix = 'qris_png_'): string
    {
        $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $prefix . bin2hex(random_bytes(6)) . '.png';
        // 1x1 PNG valid (tidak tergantung ekstensi GD)
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==', true);
        file_put_contents($tmp, $png);
        $this->cleanupPaths[] = $tmp;
        return $tmp;
    }

    private function makeTempJpg(string $prefix = 'qris_jpg_'): string
    {
        $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $prefix . bin2hex(random_bytes(6)) . '.jpg';
        if (function_exists('imagecreatetruecolor') && function_exists('imagejpeg')) {
            $img = imagecreatetruecolor(10, 10);
            imagejpeg($img, $tmp, 90);
            imagedestroy($img);
        } else {
            // Salin gambar QRIS JPG valid milik proyek
            copy(FCPATH . 'assets/img/qris-dana-default.jpg', $tmp);
        }
        $this->cleanupPaths[] = $tmp;
        return $tmp;
    }

    private function makeTempFile(string $ext, string $content): string
    {
        $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'qris_bad_' . bin2hex(random_bytes(6)) . '.' . $ext;
        file_put_contents($tmp, $content);
        $this->cleanupPaths[] = $tmp;
        return $tmp;
    }

    /**
     * Simulasikan upload multipart file pada $_FILES lalu panggil postWithCsrf.
     *
     * @param array<string, mixed> $session
     */
    private function uploadWithCsrf(string $uri, string $field, ?string $tmpPath, string $clientName, string $mime, array $session, int $error = UPLOAD_ERR_OK)
    {
        $files = [];
        if ($tmpPath !== null) {
            $files[$field] = [
                'name'     => $clientName,
                'type'     => $mime,
                'tmp_name' => $tmpPath,
                'error'    => $error,
                'size'     => is_file($tmpPath) ? (int) filesize($tmpPath) : 0,
            ];
        } else {
            $files[$field] = [
                'name'     => '',
                'type'     => '',
                'tmp_name' => '',
                'error'    => UPLOAD_ERR_NO_FILE,
                'size'     => 0,
            ];
        }

        $_FILES = $files;
        service('superglobals')->setFilesArray($files);

        $response = $this->postWithCsrf($uri, [], $session);

        $_FILES = [];
        service('superglobals')->setFilesArray([]);

        return $response;
    }

    /** @param array<string, mixed> $overrides */
    private function checkoutSingle(string $metode, array $overrides = [], array $session = []): \CodeIgniter\Test\TestResponse
    {
        $items = [
            ['product_id' => $this->fixtures['regular'], 'size' => 'M', 'qty' => 1, 'type' => 'Single Item'],
        ];

        return $this->postWithCsrf(
            'dashboard/proses_pesanan',
            array_merge([
                'metode_pembayaran' => $metode,
                'nama_penerima'     => 'Buyer Satu',
                'email'             => 'buyer1@test.local',
                'phone'             => '081234567890',
                'city'              => 'Bandung',
                'address'           => 'Jl. Braga No. 10',
                'items_json'        => json_encode($items),
                'is_ajax'           => '1',
            ], $overrides),
            $session ?: $this->buyerSession(),
            self::AJAX
        );
    }

    public function testCheckoutPageShowsBothQrisDanaAndMidtransOptions(): void
    {
        $session = $this->buyerSession();
        $session['cart'] = [
            [
                'product_id' => $this->fixtures['regular'],
                'name'       => 'Regular Tee',
                'price'      => 130000,
                'img'        => 'regular.png',
                'size'       => 'M',
                'qty'        => 1,
                'type'       => 'Single Item',
            ],
        ];

        $res = $this->withSession($session)->get('dashboard/checkout');
        $res->assertStatus(200);
        $res->assertSee('QRIS (QRIS DANA)');
        $res->assertSee('Payment Gateway Midtrans (Otomatis)');
        $body = (string) $res->getBody();
        $this->assertStringContainsString('value="qris_dana"', $body);
        $this->assertStringContainsString('value="midtrans"', $body);
    }

    public function testCheckoutRejectsInvalidPaymentMethodWithoutDeductingStock(): void
    {
        $res = $this->checkoutSingle('crypto_invalid');
        $res->assertStatus(422);

        $this->assertSame(0, $this->db->table('pesanan')->countAllResults());
        $this->assertSame(5, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);
    }

    public function testCheckoutWithQrisDanaSkipsMidtransAndRendersQrisPayPage(): void
    {
        $res = $this->checkoutSingle('qris_dana');
        $res->assertStatus(200);

        $json = json_decode((string) $res->getJSON(), true);
        $this->assertSame('success', $json['status'] ?? null);
        $this->assertSame('qris_dana', $json['metode_pembayaran'] ?? null);
        $this->assertArrayHasKey('snap_token', $json);
        $this->assertNull($json['snap_token']);
        $this->assertArrayHasKey('midtrans_order_id', $json);
        $this->assertNull($json['midtrans_order_id']);
        $orderId = (int) ($json['pesanan_id'] ?? 0);
        $this->assertGreaterThan(0, $orderId);
        $this->assertStringContainsString('dashboard/bayar/' . $orderId, (string) ($json['redirect_url'] ?? ''));

        $row = $this->db->table('pesanan')->where('id', $orderId)->get()->getRowArray();
        $this->assertSame('qris_dana', $row['metode_pembayaran']);
        $this->assertSame('pending', $row['status']);
        $this->assertNull($row['midtrans_order_id']);
        $this->assertSame(4, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);

        // Halaman bayar QRIS tampil lengkap
        $payPage = $this->withSession($this->buyerSession())->get('dashboard/bayar/' . $orderId);
        $payPage->assertStatus(200);
        $payPage->assertSee('QRIS DANA');
        $payPage->assertSee('130.000');
        $payPage->assertSee('KIRIM BUKTI PEMBAYARAN');

        // Riwayat pesanan menampilkan badge QRIS DANA & tombol Unggah Bukti Pembayaran
        $riwayat = $this->withSession($this->buyerSession())->get('dashboard/riwayat');
        $riwayat->assertStatus(200);
        $riwayat->assertSee('QRIS DANA');
        $riwayat->assertSee('Unggah Bukti Pembayaran');
    }

    public function testUploadBuktiNegativeEmptyPdfAndFakeJpgAreRejected(): void
    {
        $res     = $this->checkoutSingle('qris_dana');
        $orderId = (int) (json_decode((string) $res->getJSON(), true)['pesanan_id'] ?? 0);
        $buyer   = $this->buyerSession();

        // 1. File kosong
        $rEmpty = $this->uploadWithCsrf('dashboard/bayar/' . $orderId . '/upload-bukti', 'bukti_pembayaran', null, '', '', $buyer, UPLOAD_ERR_NO_FILE);
        $rEmpty->assertRedirect();
        $this->assertNotEmpty(session()->getFlashdata('error'));
        $row = $this->db->table('pesanan')->where('id', $orderId)->get()->getRowArray();
        $this->assertSame('pending', $row['status']);
        $this->assertEmpty($row['bukti_pembayaran']);

        // 2. File PDF ditolak
        $pdfPath = $this->makeTempFile('pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n%%EOF");
        $rPdf    = $this->uploadWithCsrf('dashboard/bayar/' . $orderId . '/upload-bukti', 'bukti_pembayaran', $pdfPath, 'nota.pdf', 'application/pdf', $buyer);
        $rPdf->assertRedirect();
        $this->assertNotEmpty(session()->getFlashdata('error'));
        $row = $this->db->table('pesanan')->where('id', $orderId)->get()->getRowArray();
        $this->assertSame('pending', $row['status']);
        $this->assertEmpty($row['bukti_pembayaran']);

        // 3. File teks yang menyamar sebagai .jpg ditolak
        $fakeJpg = $this->makeTempFile('jpg', '<?php echo "hacked"; ?>');
        $rFake   = $this->uploadWithCsrf('dashboard/bayar/' . $orderId . '/upload-bukti', 'bukti_pembayaran', $fakeJpg, 'evil.jpg', 'image/jpeg', $buyer);
        $rFake->assertRedirect();
        $this->assertNotEmpty(session()->getFlashdata('error'));
        $row = $this->db->table('pesanan')->where('id', $orderId)->get()->getRowArray();
        $this->assertSame('pending', $row['status']);
        $this->assertEmpty($row['bukti_pembayaran']);
    }

    public function testEndToEndQrisLifecycleUploadIdorRejectReuploadApproveResiAndUpsell(): void
    {
        $buyer1 = $this->buyerSession('buyer1');
        $buyer2 = $this->buyerSession('buyer2');
        $admin  = $this->adminSession();

        // 1. Checkout QRIS DANA (stok 5 -> 4)
        $res     = $this->checkoutSingle('qris_dana', [], $buyer1);
        $res->assertStatus(200);
        $orderId = (int) (json_decode((string) $res->getJSON(), true)['pesanan_id'] ?? 0);
        $this->assertSame(4, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);

        // 2. Upload bukti PNG valid -> status menjadi menunggu_verifikasi, stok tidak berkurang lagi
        $pngTmp = $this->makeTempPng();
        $up1    = $this->uploadWithCsrf('dashboard/bayar/' . $orderId . '/upload-bukti', 'bukti_pembayaran', $pngTmp, 'bukti1.png', 'image/png', $buyer1);
        $up1->assertRedirectTo(base_url('dashboard/bayar/' . $orderId));

        $row = $this->db->table('pesanan')->where('id', $orderId)->get()->getRowArray();
        $this->assertSame(
            'menunggu_verifikasi',
            $row['status'],
            'Flash error: ' . (string) session()->getFlashdata('error')
        );
        $firstFile = (string) ($row['bukti_pembayaran'] ?? '');
        $this->assertNotEmpty($firstFile);
        $firstPath = FCPATH . 'uploads/bukti_pembayaran/' . basename($firstFile);
        $this->cleanupPaths[] = $firstPath;
        $this->assertFileExists($firstPath);
        $this->assertSame(4, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);

        // Halaman bayar menampilkan info sedang diverifikasi
        $waitPage = $this->withSession($buyer1)->get('dashboard/bayar/' . $orderId);
        $waitPage->assertStatus(200);
        $waitPage->assertSee('Bukti Pembayaran Sedang Diverifikasi oleh Admin');

        // 3. Anti-IDOR: buyer1 boleh lihat bukti, buyer2 dapat 404; non-admin tidak bisa akses endpoint admin
        $this->withSession($buyer1)->get('dashboard/bukti-pembayaran/' . $orderId)->assertStatus(200);
        $this->withSession($buyer2)->get('dashboard/bukti-pembayaran/' . $orderId)->assertStatus(404);
        $this->withSession($buyer1)->get('admin/pesanan/bukti/' . $orderId)->assertRedirect();
        $this->postWithCsrf('admin/pesanan/verifikasi-qris/' . $orderId, ['aksi' => 'setujui'], $buyer1, self::AJAX)->assertRedirect();

        // 4. Admin melihat badge QRIS DANA, tombol verifikasi QRIS (bukan tombol sync Midtrans), & bisa lihat gambar bukti
        $tableRes = $this->withSession($admin)->get('admin/pesanan/getData');
        $tableRes->assertStatus(200);
        $tableData = json_decode((string) $tableRes->getJSON(), true)['data'] ?? [];
        $this->assertCount(1, $tableData);
        $this->assertSame('qris_dana', $tableData[0]['raw_metode']);
        $this->assertStringContainsString('QRIS DANA', $tableData[0]['metode_pembayaran']);
        $this->assertStringContainsString('Menunggu Verifikasi', $tableData[0]['status']);
        $this->assertStringContainsString('btnVerifikasiQris', $tableData[0]['aksi']);
        $this->assertStringNotContainsString('btnQuickSync', $tableData[0]['aksi']);
        $this->withSession($admin)->get('admin/pesanan/bukti/' . $orderId)->assertStatus(200);

        // 5. Admin tidak boleh sync Midtrans untuk pesanan QRIS, dan tidak boleh proses/input resi sebelum Lunas
        $this->postWithCsrf('admin/pesanan/syncPayment/' . $orderId, [], $admin, self::AJAX)->assertStatus(400);
        $this->postWithCsrf('admin/pesanan/updateStatus', ['id' => $orderId, 'status' => 'proses'], $admin, self::AJAX)->assertStatus(400);
        $this->postWithCsrf('admin/pesanan/updateStatus', ['id' => $orderId, 'status' => 'dikirim', 'nomor_resi' => 'JD0123456789'], $admin, self::AJAX)->assertStatus(400);
        $this->postWithCsrf('admin/pesanan/updateStatus', ['id' => $orderId, 'status' => 'menunggu_verifikasi', 'nomor_resi' => 'JD0123456789'], $admin, self::AJAX)->assertStatus(400);

        // 6. Admin menolak bukti: catatan wajib diisi (kosong -> 422), dengan catatan -> ditolak
        $this->postWithCsrf('admin/pesanan/verifikasi-qris/' . $orderId, ['aksi' => 'tolak', 'catatan_verifikasi' => ''], $admin, self::AJAX)
            ->assertStatus(422);

        $rejectRes = $this->postWithCsrf(
            'admin/pesanan/verifikasi-qris/' . $orderId,
            ['aksi' => 'tolak', 'catatan_verifikasi' => 'Nominal transfer kurang Rp 10.000'],
            $admin,
            self::AJAX
        );
        $rejectRes->assertStatus(200);

        $row = $this->db->table('pesanan')->where('id', $orderId)->get()->getRowArray();
        $this->assertSame('ditolak', $row['status']);
        $this->assertSame('Nominal transfer kurang Rp 10.000', $row['catatan_verifikasi']);
        $this->assertSame(4, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);

        // Pelanggan melihat alasan penolakan & form unggah ulang
        $rejPage = $this->withSession($buyer1)->get('dashboard/bayar/' . $orderId);
        $rejPage->assertStatus(200);
        $rejPage->assertSee('Nominal transfer kurang Rp 10.000');
        $rejPage->assertSee('KIRIM ULANG BUKTI PEMBAYARAN');

        $riwayatRej = $this->withSession($buyer1)->get('dashboard/riwayat');
        $riwayatRej->assertStatus(200);
        $riwayatRej->assertSee('BUKTI DITOLAK');
        $riwayatRej->assertSee('Unggah Ulang Bukti');

        // 7. Pelanggan unggah ulang bukti JPG valid -> file lama dihapus, status menunggu_verifikasi, stok tetap 4
        $jpgTmp = $this->makeTempJpg();
        $up2    = $this->uploadWithCsrf('dashboard/bayar/' . $orderId . '/upload-bukti', 'bukti_pembayaran', $jpgTmp, 'bukti2.jpg', 'image/jpeg', $buyer1);
        $up2->assertRedirectTo(base_url('dashboard/bayar/' . $orderId));

        $row = $this->db->table('pesanan')->where('id', $orderId)->get()->getRowArray();
        $this->assertSame(
            'menunggu_verifikasi',
            $row['status'],
            'Flash error: ' . (string) session()->getFlashdata('error')
        );
        $this->assertNull($row['catatan_verifikasi']);
        $secondFile = (string) ($row['bukti_pembayaran'] ?? '');
        $this->assertNotSame($firstFile, $secondFile);
        $secondPath = FCPATH . 'uploads/bukti_pembayaran/' . basename($secondFile);
        $this->cleanupPaths[] = $secondPath;
        $this->assertFileExists($secondPath);
        $this->assertFileDoesNotExist($firstPath);
        $this->assertSame(4, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);

        // 8. Admin menyetujui pembayaran -> status lunas, verified_at terisi, stok tetap 4, approve ganda ditolak 409
        $approveRes = $this->postWithCsrf('admin/pesanan/verifikasi-qris/' . $orderId, ['aksi' => 'setujui'], $admin, self::AJAX);
        $approveRes->assertStatus(200);

        $row = $this->db->table('pesanan')->where('id', $orderId)->get()->getRowArray();
        $this->assertSame('lunas', $row['status']);
        $this->assertNotEmpty($row['verified_at']);
        $this->assertSame(4, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);

        // Tidak boleh setujui ulang jika sudah lunas
        $this->postWithCsrf('admin/pesanan/verifikasi-qris/' . $orderId, ['aksi' => 'setujui'], $admin, self::AJAX)->assertStatus(409);

        // Audit log mencatat tolak & setujui
        $auditActions = array_column(
            $this->db->table('audit_log')->where('entitas', 'pesanan')->where('entitas_id', (string) $orderId)->get()->getResultArray(),
            'aksi'
        );
        $this->assertContains('pesanan.verifikasi_qris_tolak', $auditActions);
        $this->assertContains('pesanan.verifikasi_qris_setujui', $auditActions);

        // 9. Setelah Lunas, Admin bisa input Resi J&T -> status menjadi dikirim -> Pelanggan Selesai -> Upselling tampil
        $resiRes = $this->postWithCsrf(
            'admin/pesanan/updateStatus',
            ['id' => $orderId, 'status' => 'lunas', 'nomor_resi' => 'JD9876543210'],
            $admin,
            self::AJAX
        );
        $resiRes->assertStatus(200);

        $row = $this->db->table('pesanan')->where('id', $orderId)->get()->getRowArray();
        $this->assertSame('dikirim', $row['status']);
        $this->assertSame('JD9876543210', $row['nomor_resi']);

        $this->postWithCsrf('dashboard/pesanan/selesai/' . $orderId, [], $buyer1)->assertRedirect();
        $this->assertSame('selesai', $this->db->table('pesanan')->where('id', $orderId)->get()->getRowArray()['status']);

        $successPage = $this->withSession($buyer1)->get('order/success/' . $orderId);
        $successPage->assertStatus(200);
        $successPage->assertSee('Pesanan selesai');
        $successPage->assertSee('Rekomendasi Untuk Anda');
        $successPage->assertSee('Premium Heavyweight Tee');
    }

    public function testReportsAndRevenueCountBothQrisDanaAndMidtransWithoutDoubleCounting(): void
    {
        $now   = date('Y-m-d H:i:s');
        $today = date('Y-m-d');

        // 1. Pesanan QRIS DANA lunas (masuk omzet: 130.000)
        $this->db->table('pesanan')->insert([
            'user_id'           => $this->fixtures['buyer1'],
            'tanggal'           => $today,
            'nama_pelanggan'    => 'Pelanggan QRIS',
            'total'             => 130000,
            'metode_pembayaran' => PesananModel::METHOD_QRIS_DANA,
            'status'            => 'lunas',
            'verified_at'       => $now,
            'stock_restored'    => 0,
            'nomor_resi'        => '-',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        // 2. Pesanan Midtrans selesai (masuk omzet: 160.000)
        $this->db->table('pesanan')->insert([
            'user_id'           => $this->fixtures['buyer2'],
            'tanggal'           => $today,
            'nama_pelanggan'    => 'Pelanggan Midtrans',
            'total'             => 160000,
            'metode_pembayaran' => PesananModel::METHOD_MIDTRANS,
            'midtrans_order_id' => 'SC-999-1700000001',
            'status'            => 'selesai',
            'verified_at'       => $now,
            'stock_restored'    => 0,
            'nomor_resi'        => 'JD111222333',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        // 3. Pesanan QRIS menunggu_verifikasi & ditolak (TIDAK boleh masuk omzet)
        foreach (['menunggu_verifikasi', 'ditolak'] as $unpaidStatus) {
            $this->db->table('pesanan')->insert([
                'user_id'           => $this->fixtures['buyer1'],
                'tanggal'           => $today,
                'nama_pelanggan'    => 'Belum Lunas',
                'total'             => 130000,
                'metode_pembayaran' => PesananModel::METHOD_QRIS_DANA,
                'status'            => $unpaidStatus,
                'stock_restored'    => 0,
                'nomor_resi'        => '-',
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);
        }

        // Total omzet tepat 290.000 (130.000 QRIS + 160.000 Midtrans) tanpa double-count
        $this->assertSame(290000.0, (new PesananModel())->revenueBetween());

        // Laporan Admin menampilkan kedua metode & total omzet gabungan
        $admin = $this->adminSession();
        $adminLap = $this->withSession($admin)->get('admin/laporan');
        $adminLap->assertStatus(200);
        $adminLap->assertSee('290.000');

        $adminJson = (string) $this->withSession($admin)->get('admin/laporan/getData')->getJSON();
        $this->assertStringContainsString('QRIS DANA', $adminJson);
        $this->assertStringContainsString('Midtrans', $adminJson);
        $this->assertStringContainsString('Menunggu Verifikasi', $adminJson);

        // Laporan Owner & Cetak Laporan Owner menampilkan total omzet gabungan + kolom metode
        $owner = $this->buyerSession('owner');
        $ownerLap = $this->withSession($owner)->get('owner/laporan');
        $ownerLap->assertStatus(200);
        $ownerLap->assertSee('290.000');
        $ownerLap->assertSee('QRIS DANA');
        $ownerLap->assertSee('Midtrans');

        $ownerPrint = $this->withSession($owner)->get('owner/laporan/print');
        $ownerPrint->assertStatus(200);
        $ownerPrint->assertSee('290.000');
        $ownerPrint->assertSee('QRIS DANA');
        $ownerPrint->assertSee('Midtrans');
    }

    public function testAdminSettingsUploadsQrisImageAndRejectsInvalidFile(): void
    {
        $admin = $this->adminSession();

        // Halaman pengaturan menampilkan kartu Ganti Gambar QRIS DANA
        $page = $this->withSession($admin)->get('admin/settings');
        $page->assertStatus(200);
        $page->assertSee('Ganti Gambar QRIS DANA');

        // Upload PDF ditolak
        $badPdf = $this->makeTempFile('pdf', "%PDF-1.4\n%%EOF");
        $rBad   = $this->uploadWithCsrf('admin/settings/updateQris', 'qris_image', $badPdf, 'qris.pdf', 'application/pdf', $admin);
        $rBad->assertRedirectTo(base_url('admin/settings'));
        $this->assertNotEmpty(session()->getFlashdata('error_qris'));

        // Upload PNG valid berhasil & memperbarui settings.qris_dana_image
        $pngTmp = $this->makeTempPng('admin_qris_');
        $rOk    = $this->uploadWithCsrf('admin/settings/updateQris', 'qris_image', $pngTmp, 'qris-baru.png', 'image/png', $admin);
        $rOk->assertRedirectTo(base_url('admin/settings'));
        $this->assertNotEmpty(
            session()->getFlashdata('success_qris'),
            'Flash error_qris: ' . (string) session()->getFlashdata('error_qris')
        );

        $row = $this->db->table('settings')->where('parameter', 'qris_dana_image')->get()->getRowArray();
        $this->assertNotNull($row);
        $savedName = (string) ($row['nilai'] ?? '');
        $this->assertNotEmpty($savedName);

        $savedPath = FCPATH . 'uploads/qris/' . basename($savedName);
        $this->cleanupPaths[] = $savedPath;
        $this->assertFileExists($savedPath);

        helper('setting');
        $this->assertStringContainsString('uploads/qris/' . basename($savedName), get_qris_image_url());
    }
}
