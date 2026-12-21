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
        $this->assertStringNotContainsString('SC-1-1700000000', $json);
        $this->assertStringNotContainsString('midtrans_order_id', strtolower($json));
        $this->assertStringNotContainsString('midtrans_snap_token', strtolower($json));
        $this->assertStringContainsString('Midtrans', $json);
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

    public function testAdminProdukFilterByCategoryAndPriceSort(): void
    {
        $this->db->table('kategori')->insert(['nama_kategori' => 'Pants']);
        $pantsCatId = (int) $this->db->insertID();
        $accCatRow  = $this->db->table('kategori')->where('LOWER(nama_kategori)', 'accessories')->get()->getRowArray();
        $accCatId   = $accCatRow ? (int) $accCatRow['id'] : 0;
        if ($accCatId <= 0) {
            $this->db->table('kategori')->insert(['nama_kategori' => 'Accessories']);
            $accCatId = (int) $this->db->insertID();
        }
        $existingAccCount = $this->db->table('produk')->where('id_kategori', $accCatId)->countAllResults();

        $this->db->table('produk')->insertBatch([
            [
                'nama_produk' => 'Baggy Denim Pants', 'harga' => 240000, 'stok' => 10, 'id_kategori' => $pantsCatId,
                'tingkatan' => 'eksklusif', 'kategori_bahan' => 'Tebal', 'bahan' => 'Denim 14oz', 'sizes' => 'M,L',
                'gambar' => 'default.jpg',
            ],
            [
                'nama_produk' => 'Sweatshorts', 'harga' => 150000, 'stok' => 10, 'id_kategori' => $pantsCatId,
                'tingkatan' => 'reguler', 'kategori_bahan' => 'Tipis', 'bahan' => 'Terry', 'sizes' => 'M,L',
                'gambar' => 'default.jpg',
            ],
            [
                'nama_produk' => 'Street Cap', 'harga' => 125000, 'stok' => 10, 'id_kategori' => $accCatId,
                'tingkatan' => 'premium', 'kategori_bahan' => 'Tebal', 'bahan' => 'Twill', 'sizes' => 'ALL SIZE',
                'gambar' => 'default.jpg',
            ],
        ]);

        $admin = $this->adminSession();

        // 1. Halaman index menampilkan tombol filter kategori dan dropdown urutan harga
        $page = $this->withSession($admin)->get('admin/produk');
        $page->assertStatus(200);
        $page->assertSee('Harga Termahal');
        $page->assertSee('Harga Termurah');
        $page->assertSee('Pants');
        $page->assertSee('Accessories');

        // 2. Filter kategori Pants + harga termahal
        $resPantsDesc = $this->withSession($admin)->get('admin/produk/getData?kategori=' . $pantsCatId . '&sort=price_desc');
        $resPantsDesc->assertStatus(200);
        $pantsRows = json_decode((string) $resPantsDesc->getJSON(), true)['data'] ?? [];
        $this->assertCount(2, $pantsRows);
        $this->assertSame([240000, 150000], array_column($pantsRows, 'raw_harga'));

        // 3. Filter kategori Pants + harga termurah
        $resPantsAsc = $this->withSession($admin)->get('admin/produk/getData?kategori=' . $pantsCatId . '&sort=price_asc');
        $resPantsAsc->assertStatus(200);
        $pantsAscRows = json_decode((string) $resPantsAsc->getJSON(), true)['data'] ?? [];
        $this->assertSame([150000, 240000], array_column($pantsAscRows, 'raw_harga'));

        // 4. Filter kategori Accessories lewat nama kategori
        $resAcc = $this->withSession($admin)->get('admin/produk/getData?kategori=accessories&sort=price_desc');
        $resAcc->assertStatus(200);
        $accRows = json_decode((string) $resAcc->getJSON(), true)['data'] ?? [];
        $this->assertCount($existingAccCount + 1, $accRows);
        $this->assertContains(125000, array_column($accRows, 'raw_harga'));

        // 5. Semua kategori diurutkan dari harga termurah ke termahal
        $resAllAsc = $this->withSession($admin)->get('admin/produk/getData?sort=price_asc');
        $resAllAsc->assertStatus(200);
        $allPrices = array_column(json_decode((string) $resAllAsc->getJSON(), true)['data'] ?? [], 'raw_harga');
        $sortedAsc = $allPrices;
        sort($sortedAsc);
        $this->assertSame($sortedAsc, $allPrices);
    }
}
