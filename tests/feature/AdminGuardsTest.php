<?php

use Tests\Support\StreetCultureTestCase;

/**
 * Hasil review 18 Desember 2026: back office admin (produk, diskon, laporan) dan command kedaluwarsa pesanan.
 *
 * @internal
 */
final class AdminGuardsTest extends StreetCultureTestCase
{
    private const AJAX = ['X-Requested-With' => 'XMLHttpRequest'];

    private function order(string $status, string $createdAt, string $midtransOrderId): int
    {
        $this->db->table('pesanan')->insert([
            'user_id' => $this->fixtures['buyer1'], 'tanggal' => date('Y-m-d', strtotime($createdAt)), 'total' => 130000,
            'status' => $status, 'stock_restored' => 0, 'nomor_resi' => '-', 'midtrans_order_id' => $midtransOrderId,
            'midtrans_snap_token' => 'SECRET-SNAP-TOKEN', 'created_at' => $createdAt, 'updated_at' => $createdAt,
        ]);

        return (int) $this->db->insertID();
    }

    public function testLaporanJsonDoesNotLeakSnapTokenOrPersonalColumns(): void
    {
        $this->order('lunas', date('Y-m-d H:i:s'), 'SC-1-1700000000');

        $res = $this->withSession($this->adminSession())->get('admin/laporan/getData');
        $res->assertStatus(200);

        $json = (string) $res->getJSON();
        $this->assertStringNotContainsString('SECRET-SNAP-TOKEN', $json);
        $this->assertStringNotContainsString('midtrans', strtolower($json));
        $this->assertStringContainsString('Lunas', $json);
    }

    public function testLaporanHasNoWriteRoutes(): void
    {
        // Rute tulis laporan sudah dihapus: framework melempar PageNotFoundException (404)
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->postWithCsrf('admin/laporan/store', ['nama_pelanggan' => 'x', 'tanggal' => date('Y-m-d'), 'total' => 1, 'status' => 'lunas'], $this->adminSession(), self::AJAX);
    }

    public function testProductThatWasOrderedCannotBeDeleted(): void
    {
        $orderId = $this->order('lunas', date('Y-m-d H:i:s'), 'SC-2-1700000000');
        $this->db->table('pesanan_detail')->insert([
            'pesanan_id' => $orderId, 'produk_id' => $this->fixtures['regular'], 'produk_name' => 'Regular Tee', 'harga' => 130000, 'qty' => 1, 'size' => 'M',
        ]);

        $this->postWithCsrf('admin/produk/delete', ['id' => $this->fixtures['regular']], $this->adminSession(), self::AJAX)->assertStatus(409);
        $this->assertNotNull($this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray());

        // Produk yang belum pernah dipesan tetap bisa dihapus
        $this->postWithCsrf('admin/produk/delete', ['id' => $this->fixtures['soldout']], $this->adminSession(), self::AJAX)->assertStatus(200);
    }

    public function testProductEditAppliesStockDeltaSoCheckoutDuringEditIsNotLost(): void
    {
        $id = $this->fixtures['regular']; // stok awal 5

        // Saat admin membuka form (stok 5), pelanggan checkout 2 -> stok 3. Admin lalu menaikkan 5 -> 8 (+3).
        $this->db->table('produk')->where('id', $id)->update(['stok' => 3]);

        $this->postWithCsrf('admin/produk/update', [
            'id' => $id, 'nama_produk' => 'Regular Tee', 'harga' => 130000, 'stok' => 8, 'stok_awal' => 5,
            'id_kategori' => $this->db->table('kategori')->get()->getRowArray()['id'],
            'tingkatan' => 'reguler', 'kategori_bahan' => 'Sedang', 'sizes' => 's, m,,xl',
        ], $this->adminSession(), self::AJAX)->assertStatus(200);

        $row = $this->db->table('produk')->where('id', $id)->get()->getRowArray();
        $this->assertSame(6, (int) $row['stok']);       // 3 + (8 - 5)
        $this->assertSame('S,M,XL', $row['sizes']);      // ukuran dirapikan
    }

    public function testDiscountRejectsNominalAboveProductPriceAndUnknownProducts(): void
    {
        $base = ['nama_promo' => 'Promo Uji', 'tipe_diskon' => 'nominal', 'tanggal_mulai' => date('Y-m-d'), 'tanggal_selesai' => date('Y-m-d', strtotime('+3 days'))];
        $admin = $this->adminSession();

        $this->postWithCsrf('admin/diskon/store', $base + ['nilai_diskon' => 999999, 'produk_ids' => [$this->fixtures['regular']]], $admin, self::AJAX)
            ->assertStatus(422);
        $this->postWithCsrf('admin/diskon/store', $base + ['nilai_diskon' => 10000, 'produk_ids' => [999999]], $admin, self::AJAX)
            ->assertStatus(422);
        $this->postWithCsrf('admin/diskon/store', $base + ['nilai_diskon' => '0.5', 'produk_ids' => [$this->fixtures['regular']]], $admin, self::AJAX)
            ->assertStatus(422);
        $this->assertSame(0, $this->db->table('diskon')->countAllResults());

        $this->postWithCsrf('admin/diskon/store', $base + ['nilai_diskon' => 10000, 'produk_ids' => [$this->fixtures['regular']]], $admin, self::AJAX)
            ->assertStatus(200);
    }

    public function testBundleSaveRejectsUnknownProductIds(): void
    {
        $this->postWithCsrf('admin/produk/saveBundle', [
            'main_product_id' => $this->fixtures['regular'], 'bundle_ids' => [999999],
        ], $this->adminSession(), self::AJAX)->assertStatus(422);
    }

    public function testExpireCommandCancelsOldPendingOrdersAndRestoresStock(): void
    {
        $old = $this->order('pending', date('Y-m-d H:i:s', strtotime('-3 days')), 'SC-3-1700000000');
        $new = $this->order('pending', date('Y-m-d H:i:s'), 'SC-4-1700000000');
        foreach ([$old, $new] as $id) {
            $this->db->table('pesanan_detail')->insert([
                'pesanan_id' => $id, 'produk_id' => $this->fixtures['regular'], 'produk_name' => 'Regular Tee', 'harga' => 130000, 'qty' => 2, 'size' => 'M',
            ]);
        }

        command('orders:expire');
        command('orders:expire'); // idempoten

        $this->assertSame('dibatalkan', $this->db->table('pesanan')->where('id', $old)->get()->getRowArray()['status']);
        $this->assertSame('pending', $this->db->table('pesanan')->where('id', $new)->get()->getRowArray()['status']);
        $this->assertSame(7, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);
    }

    public function testRevenueUsesAllPaidStatuses(): void
    {
        $this->order('lunas', date('Y-m-d H:i:s'), 'SC-5-1700000000');
        $this->order('selesai', date('Y-m-d H:i:s'), 'SC-6-1700000000');
        $this->order('dikirim', date('Y-m-d H:i:s'), 'SC-7-1700000000');
        $this->order('pending', date('Y-m-d H:i:s'), 'SC-8-1700000000');
        $this->order('dibatalkan', date('Y-m-d H:i:s'), 'SC-9-1700000000');

        $this->assertSame(390000.0, (new \App\Models\PesananModel())->revenueBetween());
    }
}
