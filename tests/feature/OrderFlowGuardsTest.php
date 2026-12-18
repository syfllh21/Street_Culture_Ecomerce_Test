<?php

use Tests\Support\StreetCultureTestCase;

/**
 * Hasil review 18 Desember 2026: validasi checkout, keranjang, riwayat, dan ulasan.
 *
 * @internal
 */
final class OrderFlowGuardsTest extends StreetCultureTestCase
{
    private const AJAX = ['X-Requested-With' => 'XMLHttpRequest'];

    /** @param array<int, array<string, mixed>> $items */
    private function checkout(array $items, array $session = [], array $overrides = []): \CodeIgniter\Test\TestResponse
    {
        return $this->postWithCsrf(
            'dashboard/proses_pesanan',
            array_merge([
                'nama_penerima' => 'Budi Santoso',
                'email'         => 'buyer1@test.local',
                'phone'         => '081234567890',
                'city'          => 'Bandung',
                'address'       => 'Jl. Braga No. 10',
                'items_json'    => json_encode($items),
                'is_ajax'       => '1',
            ], $overrides),
            $session ?: $this->buyerSession(),
            self::AJAX
        );
    }

    private function line(string $fixture, string $size = 'M', int $qty = 1): array
    {
        return ['product_id' => $this->fixtures[$fixture], 'size' => $size, 'qty' => $qty, 'type' => 'Single Item'];
    }

    public function testCheckoutRejectsSizeNotOfferedByProductAndDoesNotTouchStock(): void
    {
        $this->checkout([$this->line('regular', 'XXL')])->assertStatus(400);

        $this->assertSame(5, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);
        $this->assertSame(0, $this->db->table('pesanan')->countAllResults());
    }

    public function testAddToCartRejectsUnknownSize(): void
    {
        $this->postWithCsrf('dashboard/addToCart', ['product_id' => $this->fixtures['regular'], 'size' => 'XXL', 'qty' => 1], $this->buyerSession(), self::AJAX)
            ->assertStatus(400);
    }

    public function testCheckoutRejectsInvalidPhoneAndEmail(): void
    {
        $this->checkout([$this->line('regular', 'M')], [], ['phone' => 'abc'])->assertStatus(400);
        $this->checkout([$this->line('regular', 'M')], [], ['email' => 'bukan-email'])->assertStatus(400);
        $this->assertSame(0, $this->db->table('pesanan')->countAllResults());
    }

    public function testCheckoutIgnoresClientSuppliedPaymentNote(): void
    {
        $res  = $this->checkout([$this->line('regular', 'M')], [], ['kode_unik' => '<script>x</script>']);
        $res->assertStatus(200);
        $id = (int) json_decode((string) $res->getJSON(), true)['pesanan_id'];

        $this->assertSame('', (string) $this->db->table('pesanan')->where('id', $id)->get()->getRowArray()['catatan_pembayaran']);
    }

    public function testCheckoutOnlyRemovesOrderedLinesFromCart(): void
    {
        $session         = $this->buyerSession();
        $session['cart'] = [
            ['product_id' => $this->fixtures['regular'], 'name' => 'Regular Tee', 'price' => 130000, 'size' => 'M', 'qty' => 1, 'type' => 'Single Item'],
            ['product_id' => $this->fixtures['premium'], 'name' => 'Premium', 'price' => 160000, 'size' => 'L', 'qty' => 1, 'type' => 'Single Item'],
        ];

        // "Beli Sekarang" untuk satu produk saja
        $this->checkout([$this->line('regular', 'M')], $session)->assertStatus(200);

        $cart = session()->get('cart');
        $this->assertIsArray($cart);
        $this->assertCount(1, $cart);
        $this->assertSame($this->fixtures['premium'], (int) $cart[0]['product_id']);
    }

    public function testUserCannotHoldMoreThanFivePendingOrders(): void
    {
        $now = date('Y-m-d H:i:s');
        for ($i = 0; $i < 5; $i++) {
            $this->db->table('pesanan')->insert([
                'user_id' => $this->fixtures['buyer1'], 'tanggal' => date('Y-m-d'), 'total' => 1000,
                'status' => 'pending', 'stock_restored' => 0, 'nomor_resi' => '-', 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $this->checkout([$this->line('regular', 'M')])->assertStatus(400);
        $this->assertSame(5, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);
    }

    private function completedOrder(string $status = 'selesai'): int
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('pesanan')->insert([
            'user_id' => $this->fixtures['buyer1'], 'tanggal' => date('Y-m-d'), 'total' => 130000,
            'status' => $status, 'stock_restored' => 0, 'nomor_resi' => 'JD123456789', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $id = (int) $this->db->insertID();
        $this->db->table('pesanan_detail')->insert([
            'pesanan_id' => $id, 'produk_id' => $this->fixtures['regular'], 'produk_name' => 'Regular Tee',
            'harga' => 130000, 'qty' => 1, 'size' => 'M',
        ]);

        return $id;
    }

    public function testReviewRejectsProductNotInOrder(): void
    {
        $id = $this->completedOrder();

        $this->postWithCsrf('dashboard/simpan_ulasan', [
            'pesanan_id' => $id, 'produk_id' => $this->fixtures['premium'], 'rating' => 5, 'komentar' => 'bagus',
        ], $this->buyerSession());

        $this->assertSame(0, $this->db->table('ulasan')->countAllResults());
    }

    public function testReviewIsStoredOnceWithoutFakeDefaultComment(): void
    {
        $id   = $this->completedOrder();
        $post = ['pesanan_id' => $id, 'produk_id' => $this->fixtures['regular'], 'rating' => 4, 'komentar' => ''];

        $this->postWithCsrf('dashboard/simpan_ulasan', $post, $this->buyerSession());
        $this->postWithCsrf('dashboard/simpan_ulasan', $post, $this->buyerSession());

        $rows = $this->db->table('ulasan')->get()->getResultArray();
        $this->assertCount(1, $rows);
        $this->assertSame('', (string) $rows[0]['komentar']);
    }

    public function testCustomerCanOnlyConfirmReceiptAfterShipped(): void
    {
        $paid = $this->completedOrder('lunas');
        $this->postWithCsrf('dashboard/pesanan/selesai/' . $paid, [], $this->buyerSession());
        $this->assertSame('lunas', $this->db->table('pesanan')->where('id', $paid)->get()->getRowArray()['status']);

        $shipped = $this->completedOrder('dikirim');
        $this->postWithCsrf('dashboard/pesanan/selesai/' . $shipped, [], $this->buyerSession());
        $this->assertSame('selesai', $this->db->table('pesanan')->where('id', $shipped)->get()->getRowArray()['status']);
    }

    public function testDashboardIndexRedirectsInsteadOfServerError(): void
    {
        $this->withSession($this->buyerSession())->get('dashboard')->assertRedirect();
    }

    public function testRiwayatUsesProductIdForReviewTargets(): void
    {
        $this->completedOrder();

        $res = $this->withSession($this->buyerSession())->get('dashboard/riwayat');
        $res->assertStatus(200);
        $res->assertSee('Regular Tee');
    }
}
