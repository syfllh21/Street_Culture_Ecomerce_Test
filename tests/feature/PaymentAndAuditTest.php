<?php

use Tests\Support\StreetCultureTestCase;

/**
 * Tes: bayar ulang lewat POST (S-08), audit log (S-09), rate limit payment/finish (S-05c).
 *
 * @internal
 */
final class PaymentAndAuditTest extends StreetCultureTestCase
{
    private function createPendingOrder(int $userId, string $snapToken, string $midtransOrderId, string $updatedAt): int
    {
        $this->db->table('pesanan')->insert([
            'user_id'             => $userId,
            'tanggal'             => date('Y-m-d'),
            'nama_pelanggan'      => 'Buyer Satu',
            'email_pelanggan'     => 'buyer1@test.local',
            'nomor_telepon'       => '081234567890',
            'alamat_lengkap'      => 'Jl. Merdeka No. 1',
            'kota'                => 'Bandung',
            'total'               => 130000,
            'midtrans_order_id'   => $midtransOrderId,
            'midtrans_snap_token' => $snapToken,
            'status'              => 'pending',
            'stock_restored'      => 0,
            'nomor_resi'          => '-',
            'created_at'          => $updatedAt,
            'updated_at'          => $updatedAt,
        ]);

        return (int) $this->db->insertID();
    }

    // ------------------------------------------------------------------ S-08

    public function testGetBayarOnlyReadsAndNeverCreatesTransaction(): void
    {
        $id = $this->createPendingOrder(
            $this->fixtures['buyer1'],
            'OLD-TOKEN',
            'SC-77-1',
            date('Y-m-d H:i:s', strtotime('-2 days'))
        );

        $res = $this->withSession($this->buyerSession())->get('dashboard/bayar/' . $id);

        $res->assertStatus(200);
        $res->assertSee('BUAT TOKEN PEMBAYARAN BARU');

        // GET tidak boleh menulis apa pun
        $order = $this->db->table('pesanan')->where('id', $id)->get()->getRowArray();
        $this->assertSame('SC-77-1', $order['midtrans_order_id']);
        $this->assertSame('OLD-TOKEN', $order['midtrans_snap_token']);
    }

    public function testGetBayarShowsPayButtonWhenTokenStillValid(): void
    {
        $id = $this->createPendingOrder($this->fixtures['buyer1'], 'FRESH-TOKEN', 'SC-78-1', date('Y-m-d H:i:s'));

        $res = $this->withSession($this->buyerSession())->get('dashboard/bayar/' . $id);

        $res->assertStatus(200);
        $res->assertSee('BAYAR SEKARANG');
        $res->assertDontSee('BUAT TOKEN PEMBAYARAN BARU');
    }

    public function testPostBayarFailureDoesNotCorruptOrderAndRedirectsBack(): void
    {
        $id = $this->createPendingOrder(
            $this->fixtures['buyer1'],
            'OLD-TOKEN',
            'SC-79-1',
            date('Y-m-d H:i:s', strtotime('-2 days'))
        );

        // Server key kosong di testing -> pembuatan token gagal dengan aman (tanpa mengubah pesanan)
        $res = $this->postWithCsrf('dashboard/bayar/' . $id, [], $this->buyerSession());

        $res->assertRedirectTo(base_url('dashboard/bayar/' . $id));
        $order = $this->db->table('pesanan')->where('id', $id)->get()->getRowArray();
        $this->assertSame('SC-79-1', $order['midtrans_order_id']);
        $this->assertSame('OLD-TOKEN', $order['midtrans_snap_token']);
        $this->assertStringContainsString('Gagal membuat token', (string) session()->getFlashdata('error'));
    }

    public function testBayarRejectsOrdersOwnedByOtherUsers(): void
    {
        $id = $this->createPendingOrder($this->fixtures['buyer1'], 'T', 'SC-80-1', date('Y-m-d H:i:s'));

        $get = $this->withSession($this->buyerSession('buyer2'))->get('dashboard/bayar/' . $id);
        $get->assertRedirectTo(base_url('dashboard/riwayat'));

        $post = $this->postWithCsrf('dashboard/bayar/' . $id, [], $this->buyerSession('buyer2'));
        $post->assertRedirectTo(base_url('dashboard/riwayat'));
    }

    public function testBayarPostRequiresCsrfToken(): void
    {
        $id = $this->createPendingOrder($this->fixtures['buyer1'], 'T', 'SC-81-1', date('Y-m-d H:i:s'));

        $this->expectException(\CodeIgniter\Security\Exceptions\SecurityException::class);
        $this->withSession($this->buyerSession())->post('dashboard/bayar/' . $id, []);
    }

    // ------------------------------------------------------------------ S-05c

    public function testPaymentFinishIsRateLimitedPerUser(): void
    {
        $id      = $this->createPendingOrder($this->fixtures['buyer1'], 'T', 'SC-82-1', date('Y-m-d H:i:s'));
        $session = $this->buyerSession();
        $ajax    = ['X-Requested-With' => 'XMLHttpRequest'];

        $last = null;
        for ($i = 0; $i < 21; $i++) {
            $last = $this->postWithCsrf('payment/finish', ['pesanan_id' => $id, 'order_id' => 'SC-82-1'], $session, $ajax);
        }

        $last->assertStatus(429);
    }

    // ------------------------------------------------------------------ S-09

    public function testAdminMutationsWriteAuditLogRows(): void
    {
        $admin = $this->adminSession();
        $ajax  = ['X-Requested-With' => 'XMLHttpRequest'];

        $this->postWithCsrf('admin/kategori/store', ['nama_kategori' => 'Hoodie Premium'], $admin, $ajax)->assertStatus(200);

        $row = $this->db->table('audit_log')->where('aksi', 'kategori.tambah')->get()->getRowArray();
        $this->assertNotNull($row, 'Audit log kategori.tambah tidak tercatat.');
        $this->assertSame($this->fixtures['admin'], (int) $row['user_id']);
        $this->assertSame('admin', $row['role']);
        $this->assertSame('kategori', $row['entitas']);
        $this->assertStringContainsString('Hoodie Premium', (string) $row['sesudah']);
        $this->assertNotEmpty($row['waktu']);
    }

    public function testAuditLogNeverStoresPasswords(): void
    {
        $this->postWithCsrf('admin/user/store', [
            'name' => 'Pelanggan Baru', 'email' => 'baru@test.local', 'role' => 'user', 'password' => 'Kata-Sandi-Kuat-123',
        ], $this->adminSession(), ['X-Requested-With' => 'XMLHttpRequest'])->assertStatus(200);

        $row = $this->db->table('audit_log')->where('aksi', 'user.tambah')->get()->getRowArray();
        $this->assertNotNull($row);
        $this->assertStringNotContainsString('Kata-Sandi-Kuat-123', (string) $row['sesudah']);
        $this->assertStringNotContainsString('$2y$', (string) $row['sesudah']);
    }

    public function testOrderStatusChangeAndDeleteAreAudited(): void
    {
        $id    = $this->createPendingOrder($this->fixtures['buyer1'], 'T', 'SC-83-1', date('Y-m-d H:i:s'));
        $admin = $this->adminSession();
        $ajax  = ['X-Requested-With' => 'XMLHttpRequest'];

        $this->postWithCsrf('admin/pesanan/updateStatus', ['id' => $id, 'status' => 'lunas'], $admin, $ajax)->assertStatus(200);

        $row = $this->db->table('audit_log')->where('aksi', 'pesanan.ubah_status')->get()->getRowArray();
        $this->assertNotNull($row);
        $this->assertSame((string) $id, $row['entitas_id']);
        $this->assertStringContainsString('pending', (string) $row['sebelum']);
        $this->assertStringContainsString('lunas', (string) $row['sesudah']);

        // Pesanan yang sudah dibayar adalah catatan keuangan: tidak boleh dihapus
        $this->postWithCsrf('admin/pesanan/delete', ['id' => $id], $admin, $ajax)->assertStatus(400);
        $this->assertNotNull($this->db->table('pesanan')->where('id', $id)->get()->getRowArray());

        $pendingId = $this->createPendingOrder($this->fixtures['buyer1'], 'T2', 'SC-83-2', date('Y-m-d H:i:s'));
        $this->postWithCsrf('admin/pesanan/delete', ['id' => $pendingId], $admin, $ajax)->assertStatus(200);
        $this->assertNotNull($this->db->table('audit_log')->where('aksi', 'pesanan.hapus')->get()->getRowArray());
    }

    public function testFailedValidationDoesNotWriteAuditLog(): void
    {
        $this->postWithCsrf('admin/kategori/store', ['nama_kategori' => 'a'], $this->adminSession(), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(422);

        $this->assertSame(0, $this->db->table('audit_log')->countAllResults());
    }
}

