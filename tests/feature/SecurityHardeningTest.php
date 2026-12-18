<?php

use Tests\Support\StreetCultureTestCase;

/**
 * Tes keamanan: XSS (S-01, V-01), header (S-04), logout/GET (S-05c, S-08), status JSON (S-02).
 *
 * @internal
 */
final class SecurityHardeningTest extends StreetCultureTestCase
{
    private const XSS_DATE = '"><svg onload=alert(1)>';

    // ------------------------------------------------------------------ S-01

    public function testOwnerLaporanIgnoresMaliciousDatesAndEscapesOutput(): void
    {
        $owner = $this->buyerSession('owner');

        $res = $this->withSession($owner)->get('owner/laporan?' . http_build_query([
            'start_date' => self::XSS_DATE,
            'end_date'   => '2026-01-31',
        ]));

        $res->assertStatus(200);
        $body = (string) $res->getBody();
        $this->assertStringNotContainsString('<svg onload', $body);
        $this->assertStringNotContainsString('onload=alert(1)', $body);
        // Tanggal valid tetap dipakai
        $this->assertStringContainsString('2026-01-31', $body);
    }

    public function testOwnerLaporanPrintIgnoresMaliciousDates(): void
    {
        $res = $this->withSession($this->buyerSession('owner'))->get('owner/laporan/print?' . http_build_query([
            'start_date' => self::XSS_DATE,
            'end_date'   => self::XSS_DATE,
        ]));

        $res->assertStatus(200);
        $this->assertStringNotContainsString('<svg onload', (string) $res->getBody());
    }

    public function testOwnerLaporanRejectsImpossibleCalendarDates(): void
    {
        $res = $this->withSession($this->buyerSession('owner'))
            ->get('owner/laporan?start_date=2026-02-31&end_date=2026-13-01');

        $res->assertStatus(200);
        $res->assertDontSee('2026-02-31');
        $res->assertDontSee('2026-13-01');
    }

    // ------------------------------------------------------------------ V-01

    public function testProductTitleIsEscapedInLayout(): void
    {
        $payload = '</title><script>alert(1)</script>';
        $this->db->table('produk')->where('id', $this->fixtures['regular'])->update(['nama_produk' => $payload]);

        $res = $this->get('detail/' . $this->fixtures['regular']);

        $res->assertStatus(200);
        $body = (string) $res->getBody();
        $this->assertStringNotContainsString('</title><script>alert(1)</script>', $body);
        $this->assertStringContainsString('&lt;/title&gt;&lt;script&gt;alert(1)&lt;/script&gt;', $body);
    }

    // ------------------------------------------------------------------ S-04

    public function testSecurityHeadersArePresent(): void
    {
        $res = $this->get('/');

        $res->assertStatus(200);
        $res->assertHeader('X-Frame-Options');
        $res->assertHeader('X-Content-Type-Options', 'nosniff');
        $res->assertHeader('Referrer-Policy');
        $res->assertHeader('Permissions-Policy');
        // CSP aktif dalam mode report-only (finalize dipanggil saat Response::send())
        $csp = $res->response()->getCSP();
        $this->assertTrue($csp->enabled());
        $csp->finalize($res->response());
        $res->assertHeader('Content-Security-Policy-Report-Only');
    }

    // ------------------------------------------------------------------ S-05c

    public function testLogoutViaGetIsNoLongerAvailable(): void
    {
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);

        $this->withSession($this->buyerSession())->get('logout');
    }

    public function testDashboardLogoutViaGetIsRemoved(): void
    {
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);

        $this->withSession($this->buyerSession())->get('dashboard/logout');
    }

    public function testLogoutViaPostWithCsrfEndsSession(): void
    {
        $res = $this->postWithCsrf('logout', [], $this->buyerSession());

        $res->assertRedirectTo('/');
        $this->assertEmpty(session()->get('isLoggedIn'));
    }

    public function testLogoutPostWithoutCsrfIsRejected(): void
    {
        $this->expectException(\CodeIgniter\Security\Exceptions\SecurityException::class);

        $this->withSession($this->buyerSession())->post('logout', []);
    }

    // ------------------------------------------------------------------ S-02

    public function testAdminJsonErrorsUseRealHttpStatusCodes(): void
    {
        $admin = $this->adminSession();
        $ajax  = ['X-Requested-With' => 'XMLHttpRequest'];

        // 404: kategori tidak ada
        $notFound = $this->postWithCsrf('admin/kategori/delete', ['id' => 999999], $admin, $ajax);
        $notFound->assertStatus(404);
        $this->assertSame('error', json_decode((string) $notFound->getJSON(), true)['status'] ?? null);

        // 400: tanpa id
        $badReq = $this->postWithCsrf('admin/kategori/delete', [], $admin, $ajax);
        $badReq->assertStatus(400);

        // 404: produk tidak ada
        $this->postWithCsrf('admin/produk/delete', ['id' => 999999], $admin, $ajax)->assertStatus(404);

        // 404: ulasan/pesanan/diskon tidak ada
        $this->postWithCsrf('admin/pesanan/delete', ['id' => 999999], $admin, $ajax)->assertStatus(404);
        $this->postWithCsrf('admin/diskon/delete', ['id' => 999999], $admin, $ajax)->assertStatus(404);
    }

    public function testAdminValidationErrorsReturn422WithMessages(): void
    {
        $admin = $this->adminSession();
        $ajax  = ['X-Requested-With' => 'XMLHttpRequest'];

        $res = $this->postWithCsrf('admin/kategori/store', ['nama_kategori' => 'a'], $admin, $ajax);
        $res->assertStatus(422);

        $json = json_decode((string) $res->getJSON(), true);
        $this->assertSame('error', $json['status']);
        $this->assertIsArray($json['msg']);
        $this->assertNotEmpty($json['message']);

        // Produk tanpa data wajib
        $this->postWithCsrf('admin/produk/store', ['nama_produk' => ''], $admin, $ajax)->assertStatus(422);
    }

    public function testProductUpdatePreservesExistingImageAndDeleteKeepsSharedImage(): void
    {
        $admin = $this->adminSession();
        $ajax  = ['X-Requested-With' => 'XMLHttpRequest'];

        $uploadDir  = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'produk' . DIRECTORY_SEPARATOR;
        $sharedFile = 'test_shared_' . bin2hex(random_bytes(4)) . '.png';
        file_put_contents($uploadDir . $sharedFile, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=='));

        try {
            // Pasang nama file gambar yang sama ke dua produk berbeda
            $this->db->table('produk')->where('id', $this->fixtures['regular'])->update(['gambar' => $sharedFile]);
            $this->db->table('produk')->where('id', $this->fixtures['premium'])->update(['gambar' => $sharedFile]);

            // 1. Update produk tanpa mengirim file baru -> gambar lama tetap terjaga
            $upd = $this->postWithCsrf('admin/produk/update', [
                'id'             => $this->fixtures['regular'],
                'nama_produk'    => 'Regular Tee Edited',
                'harga'          => 135000,
                'stok'           => 8,
                'id_kategori'    => $this->fixtures['kat_tshirt'],
                'tingkatan'      => 'reguler',
                'kategori_bahan' => 'Sedang',
                'bahan'          => 'Cotton 24s',
                'sizes'          => 'S,M,L,XL',
                'deskripsi'      => 'Updated tanpa ganti gambar',
            ], $admin, $ajax);
            $upd->assertStatus(200);

            $regularRow = $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray();
            $this->assertSame($sharedFile, $regularRow['gambar']);

            // 2. Hapus produk regular -> file fisik TIDAK boleh terhapus karena masih dipakai produk premium
            $del = $this->postWithCsrf('admin/produk/delete', ['id' => $this->fixtures['regular']], $admin, $ajax);
            $del->assertStatus(200);
            $this->assertFileExists($uploadDir . $sharedFile);
        } finally {
            @unlink($uploadDir . $sharedFile);
        }
    }
}

