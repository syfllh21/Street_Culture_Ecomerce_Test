<?php

use Tests\Support\StreetCultureTestCase;

/**
 * @internal
 */
final class CheckoutAndStockTest extends StreetCultureTestCase
{
    public function testAddToCartRejectsOutOfStockProduct(): void
    {
        $result = $this->postWithCsrf(
            'dashboard/addToCart',
            [
                'product_id' => $this->fixtures['soldout'],
                'size'       => 'M',
                'qty'        => 1,
            ],
            $this->buyerSession(),
            ['X-Requested-With' => 'XMLHttpRequest']
        );

        $result->assertStatus(400);
        $json = json_decode((string) $result->getJSON(), true);
        $this->assertSame('error', $json['status'] ?? null);
    }

    public function testAddToCartRejectsCombinedQuantityExceedingStockAcrossSizes(): void
    {
        $session = $this->buyerSession();
        // Sudah ada 3 pcs ukuran M di keranjang (stok total produk = 5)
        $session['cart'] = [[
            'product_id' => $this->fixtures['regular'],
            'name'       => 'Regular Tee',
            'price'      => 130000,
            'size'       => 'M',
            'qty'        => 3,
            'type'       => 'Single Item',
        ]];

        // Tambah 3 pcs ukuran L -> total 6 > stok 5, harus ditolak
        $result = $this->postWithCsrf(
            'dashboard/addToCart',
            [
                'product_id' => $this->fixtures['regular'],
                'size'       => 'L',
                'qty'        => 3,
            ],
            $session,
            ['X-Requested-With' => 'XMLHttpRequest']
        );

        $result->assertStatus(400);
        $json = json_decode((string) $result->getJSON(), true);
        $this->assertSame('error', $json['status'] ?? null);
    }

    public function testUpdateQtyRejectsZeroStockProduct(): void
    {
        $session = $this->buyerSession();
        $session['cart'] = [[
            'product_id' => $this->fixtures['soldout'],
            'name'       => 'Sold Out Tee',
            'price'      => 100000,
            'size'       => 'M',
            'qty'        => 1,
            'type'       => 'Single Item',
        ]];

        $result = $this->postWithCsrf(
            'dashboard/cart/updateQty',
            [
                'index'  => 0,
                'action' => 'increase',
            ],
            $session,
            ['X-Requested-With' => 'XMLHttpRequest']
        );

        $result->assertStatus(400);
        $json = json_decode((string) $result->getJSON(), true);
        $this->assertSame('error', $json['status'] ?? null);
    }

    public function testCheckoutSingleItemUsesServerPriceAndDecrementsStock(): void
    {
        $itemsJson = json_encode([[
            'product_id' => $this->fixtures['regular'],
            'name'       => 'Regular Tee',
            'price'      => 1, // Harga dimanipulasi klien -> harus diabaikan
            'qty'        => 2,
            'size'       => 'M & L',
            'type'       => 'Single Item',
        ]]);

        $result = $this->postWithCsrf(
            'dashboard/proses_pesanan',
            [
                'nama_penerima' => 'Budi Santoso',
                'email'         => 'buyer1@test.local',
                'phone'         => '081234567890',
                'city'          => 'Bandung',
                'address'       => 'Jl. Braga No. 10',
                'items_json'    => $itemsJson,
                'is_ajax'       => '1',
            ],
            $this->buyerSession(),
            ['X-Requested-With' => 'XMLHttpRequest']
        );

        $result->assertStatus(200);
        $json = json_decode((string) $result->getJSON(), true);
        $this->assertSame('success', $json['status'] ?? null);

        $pesananId = (int) ($json['pesanan_id'] ?? 0);
        $this->assertGreaterThan(0, $pesananId);

        // Total di DB harus 2 x 130.000 = 260.000 (bukan 2 x 1)
        $order = $this->db->table('pesanan')->where('id', $pesananId)->get()->getRowArray();
        $this->assertSame(260000.0, (float) $order['total']);
        $this->assertSame('pending', $order['status']);
        $this->assertSame(0, (int) $order['stock_restored']);

        // Stok berkurang 5 -> 3
        $prod = $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray();
        $this->assertSame(3, (int) $prod['stok']);

        // pesanan_detail menyimpan produk_id dan size mentah (tanpa double-encode &amp;)
        $detail = $this->db->table('pesanan_detail')->where('pesanan_id', $pesananId)->get()->getRowArray();
        $this->assertSame($this->fixtures['regular'], (int) $detail['produk_id']);
        $this->assertSame('M & L', $detail['size']);
    }

    public function testCheckoutSingleItemAppliesActiveServerDiscount(): void
    {
        $today = date('Y-m-d');
        $this->db->table('diskon')->insert([
            'nama_promo'      => 'Promo 10%',
            'tipe_diskon'     => 'persen',
            'nilai_diskon'    => 10,
            'tanggal_mulai'   => $today,
            'tanggal_selesai' => $today,
            'is_active'       => 1,
        ]);
        $diskonId = (int) $this->db->insertID();
        $this->db->table('diskon_produk')->insert([
            'diskon_id' => $diskonId,
            'produk_id' => $this->fixtures['regular'],
        ]);

        $itemsJson = json_encode([[
            'product_id' => $this->fixtures['regular'],
            'price'      => 500,
            'qty'        => 1,
            'size'       => 'L',
            'type'       => 'Single Item',
        ]]);

        $result = $this->postWithCsrf(
            'dashboard/proses_pesanan',
            [
                'nama_penerima' => 'Budi Santoso',
                'email'         => 'buyer1@test.local',
                'phone'         => '081234567890',
                'city'          => 'Bandung',
                'address'       => 'Jl. Braga No. 10',
                'items_json'    => $itemsJson,
                'is_ajax'       => '1',
            ],
            $this->buyerSession(),
            ['X-Requested-With' => 'XMLHttpRequest']
        );

        $result->assertStatus(200);
        $json  = json_decode((string) $result->getJSON(), true);
        $order = $this->db->table('pesanan')->where('id', (int) $json['pesanan_id'])->get()->getRowArray();

        // 130.000 - 10% = 117.000
        $this->assertSame(117000.0, (float) $order['total']);
    }

    public function testCheckoutRejectsInsufficientStockAndRollsBack(): void
    {
        $itemsJson = json_encode([[
            'product_id' => $this->fixtures['regular'],
            'qty'        => 6, // Stok hanya 5
            'size'       => 'L',
            'type'       => 'Single Item',
        ]]);

        $result = $this->postWithCsrf(
            'dashboard/proses_pesanan',
            [
                'nama_penerima' => 'Budi Santoso',
                'email'         => 'buyer1@test.local',
                'phone'         => '081234567890',
                'city'          => 'Bandung',
                'address'       => 'Jl. Braga No. 10',
                'items_json'    => $itemsJson,
                'is_ajax'       => '1',
            ],
            $this->buyerSession(),
            ['X-Requested-With' => 'XMLHttpRequest']
        );

        $result->assertStatus(400);
        $this->assertSame(0, $this->db->table('pesanan')->countAllResults());

        $prod = $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray();
        $this->assertSame(5, (int) $prod['stok']);
    }

    public function testCheckoutBundleChecksAndDecrementsComponentStock(): void
    {
        $itemsJson = json_encode([[
            'product_id' => $this->fixtures['bundle'],
            'bundle_id'  => $this->fixtures['bundle'],
            'name'       => 'PAKET STREET',
            'price'      => 1, // Harga manipulatif harus diabaikan
            'qty'        => 1,
            'size'       => 'M',
            'type'       => 'Bundle Item',
        ]]);

        $result = $this->postWithCsrf(
            'dashboard/proses_pesanan',
            [
                'nama_penerima' => 'Budi Santoso',
                'email'         => 'buyer1@test.local',
                'phone'         => '081234567890',
                'city'          => 'Bandung',
                'address'       => 'Jl. Braga No. 10',
                'items_json'    => $itemsJson,
                'is_ajax'       => '1',
            ],
            $this->buyerSession(),
            ['X-Requested-With' => 'XMLHttpRequest']
        );

        $result->assertStatus(200);
        $json      = json_decode((string) $result->getJSON(), true);
        $pesananId = (int) $json['pesanan_id'];

        $order = $this->db->table('pesanan')->where('id', $pesananId)->get()->getRowArray();
        // Harga resmi komponen companion = 90.000
        $this->assertSame(90000.0, (float) $order['total']);

        // Stok companion berkurang 2 -> 1
        $comp = $this->db->table('produk')->where('id', $this->fixtures['companion'])->get()->getRowArray();
        $this->assertSame(1, (int) $comp['stok']);

        // bundle_components JSON tersimpan di pesanan_detail
        $detail = $this->db->table('pesanan_detail')->where('pesanan_id', $pesananId)->get()->getRowArray();
        $components = json_decode((string) $detail['bundle_components'], true);
        $this->assertIsArray($components);
        $this->assertSame($this->fixtures['companion'], (int) $components[0]['produk_id']);
        $this->assertSame(1, (int) $components[0]['qty']);
    }

    public function testCheckoutBundleRejectsOutOfStockComponentWithoutClientFallback(): void
    {
        // Habiskan stok komponen bundle
        $this->db->table('produk')->where('id', $this->fixtures['companion'])->update(['stok' => 0]);

        $itemsJson = json_encode([[
            'product_id' => $this->fixtures['bundle'],
            'bundle_id'  => $this->fixtures['bundle'],
            'name'       => 'PAKET STREET',
            'price'      => 200000,
            'qty'        => 1,
            'size'       => 'M',
            'type'       => 'Bundle Item',
        ]]);

        $result = $this->postWithCsrf(
            'dashboard/proses_pesanan',
            [
                'nama_penerima' => 'Budi Santoso',
                'email'         => 'buyer1@test.local',
                'phone'         => '081234567890',
                'city'          => 'Bandung',
                'address'       => 'Jl. Braga No. 10',
                'items_json'    => $itemsJson,
                'is_ajax'       => '1',
            ],
            $this->buyerSession(),
            ['X-Requested-With' => 'XMLHttpRequest']
        );

        $result->assertStatus(400);
        $this->assertSame(0, $this->db->table('pesanan')->countAllResults());
    }
}

