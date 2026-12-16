<?php

use Tests\Support\StreetCultureTestCase;

/**
 * @internal
 */
final class UpsellAndSecurityRoutesTest extends StreetCultureTestCase
{
    private function seedOrderWithUpsellOffer(int $userId): int
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('pesanan')->insert([
            'user_id'           => $userId,
            'tanggal'           => date('Y-m-d'),
            'nama_pelanggan'    => 'Buyer Satu',
            'email_pelanggan'   => 'buyer1@test.local',
            'nomor_telepon'     => '081234567890',
            'alamat_lengkap'    => 'Jl. Dago No. 5',
            'kota'              => 'Bandung',
            'total'             => 130000,
            'midtrans_order_id' => 'SC-200-1700000200',
            'status'            => 'lunas',
            'stock_restored'    => 0,
            'nomor_resi'        => '-',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);
        $pesananId = (int) $this->db->insertID();

        $this->db->table('upsell_log')->insert([
            'pesanan_asal_id'  => $pesananId,
            'user_id'          => $userId,
            'produk_upsell_id' => $this->fixtures['upsell'],
            'status'           => 'offered',
            'created_at'       => $now,
        ]);

        return $pesananId;
    }

    public function testUpsellRespondRequiresLoginAndOwnership(): void
    {
        $pesananId = $this->seedOrderWithUpsellOffer($this->fixtures['buyer1']);

        // 1. Guest ditolak oleh filter auth:user
        $guestRes = $this->postWithCsrf('upsell/respond', [
            'pesanan_id' => $pesananId,
            'action'     => 'accept',
            'size'       => 'L',
        ]);
        $guestRes->assertRedirectTo('/login');

        // 2. Buyer2 tidak boleh merespon upsell pesanan milik Buyer1
        $otherRes = $this->postWithCsrf(
            'upsell/respond',
            [
                'pesanan_id' => $pesananId,
                'action'     => 'accept',
                'size'       => 'L',
            ],
            $this->buyerSession('buyer2'),
            ['X-Requested-With' => 'XMLHttpRequest']
        );
        $otherRes->assertStatus(403);

        // Stok premium tidak berubah
        $prem = $this->db->table('produk')->where('id', $this->fixtures['premium'])->get()->getRowArray();
        $this->assertSame(3, (int) $prem['stok']);
    }

    public function testUpsellAcceptDecrementsStockSavesProdukIdAndBlocksDuplicate(): void
    {
        $pesananId = $this->seedOrderWithUpsellOffer($this->fixtures['buyer1']);

        // Panggilan pertama: accept berhasil
        $res1 = $this->postWithCsrf(
            'upsell/respond',
            [
                'pesanan_id' => $pesananId,
                'action'     => 'accept',
                'size'       => 'XL',
            ],
            $this->buyerSession('buyer1'),
            ['X-Requested-With' => 'XMLHttpRequest']
        );
        $res1->assertStatus(200);

        $json1        = json_decode((string) $res1->getJSON(), true);
        $newPesananId = (int) ($json1['new_pesanan_id'] ?? 0);
        $this->assertGreaterThan(0, $newPesananId);

        // Stok premium berkurang 3 -> 2
        $prem = $this->db->table('produk')->where('id', $this->fixtures['premium'])->get()->getRowArray();
        $this->assertSame(2, (int) $prem['stok']);

        // pesanan_detail menyimpan produk_id produk tujuan
        $detail = $this->db->table('pesanan_detail')->where('pesanan_id', $newPesananId)->get()->getRowArray();
        $this->assertSame($this->fixtures['premium'], (int) $detail['produk_id']);

        // Panggilan kedua (duplikat): harus ditolak 409 Conflict dan tidak mengurangi stok lagi
        $res2 = $this->postWithCsrf(
            'upsell/respond',
            [
                'pesanan_id' => $pesananId,
                'action'     => 'accept',
                'size'       => 'XL',
            ],
            $this->buyerSession('buyer1'),
            ['X-Requested-With' => 'XMLHttpRequest']
        );
        $res2->assertStatus(409);

        $premAfter = $this->db->table('produk')->where('id', $this->fixtures['premium'])->get()->getRowArray();
        $this->assertSame(2, (int) $premAfter['stok']);
        $this->assertSame(2, $this->db->table('pesanan')->countAllResults());
    }

    public function testUpsellRejectPreventsSubsequentAccept(): void
    {
        $pesananId = $this->seedOrderWithUpsellOffer($this->fixtures['buyer1']);

        $resReject = $this->postWithCsrf(
            'upsell/respond',
            [
                'pesanan_id' => $pesananId,
                'action'     => 'reject',
            ],
            $this->buyerSession('buyer1'),
            ['X-Requested-With' => 'XMLHttpRequest']
        );
        $resReject->assertStatus(200);

        $resAccept = $this->postWithCsrf(
            'upsell/respond',
            [
                'pesanan_id' => $pesananId,
                'action'     => 'accept',
                'size'       => 'L',
            ],
            $this->buyerSession('buyer1'),
            ['X-Requested-With' => 'XMLHttpRequest']
        );
        $resAccept->assertStatus(409);
    }

    public function testAdminGetDeleteRoutesAreBlocked(): void
    {
        $adminSession = $this->adminSession();
        $getDeleteUrls = [
            'admin/user/delete/' . $this->fixtures['buyer2'],
            'admin/produk/delete/' . $this->fixtures['regular'],
            'admin/kategori/delete/' . $this->fixtures['kat_tshirt'],
            'admin/diskon/delete/1',
            'admin/pesanan/delete/1',
            'admin/ulasan/delete/1',
        ];

        foreach ($getDeleteUrls as $url) {
            try {
                $res = $this->withSession($adminSession)->get($url);
                $statusCode = $res->response()->getStatusCode();
                $this->assertTrue(
                    in_array($statusCode, [404, 405], true),
                    "Rute GET {$url} seharusnya ditolak (404/405), tetapi mengembalikan {$statusCode}."
                );
            } catch (\CodeIgniter\Exceptions\PageNotFoundException $e) {
                $this->assertStringContainsString($url, $e->getMessage());
            }
        }

        // Pastikan user & produk tidak terhapus
        $this->assertNotNull($this->db->table('users')->where('id', $this->fixtures['buyer2'])->get()->getRowArray());
        $this->assertNotNull($this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray());
    }

    public function testAdminUserEditHidesPasswordHashAndBlocksDeletingOwner(): void
    {
        $adminSession = $this->adminSession();

        // edit($id) tidak boleh mengembalikan kolom password hash
        $editRes = $this->withSession($adminSession)->get('admin/user/edit/' . $this->fixtures['buyer1']);
        $editRes->assertStatus(200);
        $userJson = json_decode((string) $editRes->getJSON(), true);
        $this->assertArrayNotHasKey('password', $userJson);
        $this->assertSame('buyer1@test.local', $userJson['email'] ?? null);

        // delete akun owner harus ditolak 403
        $delOwnerRes = $this->postWithCsrf(
            'admin/user/delete',
            ['id' => $this->fixtures['owner']],
            $adminSession,
            ['X-Requested-With' => 'XMLHttpRequest']
        );
        $delOwnerRes->assertStatus(403);
        $this->assertNotNull($this->db->table('users')->where('id', $this->fixtures['owner'])->get()->getRowArray());
    }

    public function testAdminOrderStatusTransitionAndIdempotentRestockOnCancel(): void
    {
        $adminSession = $this->adminSession();
        $now          = date('Y-m-d H:i:s');

        // Buat pesanan pending dengan 1 item (regular qty 2)
        $this->db->table('pesanan')->insert([
            'user_id'        => $this->fixtures['buyer1'],
            'tanggal'        => date('Y-m-d'),
            'nama_pelanggan' => 'Buyer Satu',
            'total'          => 260000,
            'status'         => 'pending',
            'stock_restored' => 0,
            'nomor_resi'     => '-',
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);
        $pendingId = (int) $this->db->insertID();
        $this->db->table('pesanan_detail')->insert([
            'pesanan_id'  => $pendingId,
            'produk_id'   => $this->fixtures['regular'],
            'produk_name' => 'Regular Tee',
            'gambar'      => 'regular.png',
            'harga'       => 130000,
            'qty'         => 2,
            'size'        => 'L',
        ]);

        // Batalkan pesanan pending lewat updateStatus -> restock 5 -> 7
        $cancelRes1 = $this->postWithCsrf(
            'admin/pesanan/updateStatus',
            ['id' => $pendingId, 'status' => 'dibatalkan'],
            $adminSession,
            ['X-Requested-With' => 'XMLHttpRequest']
        );
        $cancelRes1->assertStatus(200);
        $this->assertSame(7, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);

        // Panggil batalkan lagi -> idempoten, stok tetap 7
        $cancelRes2 = $this->postWithCsrf(
            'admin/pesanan/updateStatus',
            ['id' => $pendingId, 'status' => 'dibatalkan'],
            $adminSession,
            ['X-Requested-With' => 'XMLHttpRequest']
        );
        $cancelRes2->assertStatus(200);
        $this->assertSame(7, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);

        // Buat pesanan lunas -> tidak boleh dibatalkan lewat updateStatus
        $this->db->table('pesanan')->insert([
            'user_id'        => $this->fixtures['buyer1'],
            'tanggal'        => date('Y-m-d'),
            'nama_pelanggan' => 'Buyer Satu',
            'total'          => 130000,
            'status'         => 'lunas',
            'stock_restored' => 0,
            'nomor_resi'     => '-',
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);
        $paidId = (int) $this->db->insertID();

        $blockCancelPaid = $this->postWithCsrf(
            'admin/pesanan/updateStatus',
            ['id' => $paidId, 'status' => 'dibatalkan'],
            $adminSession,
            ['X-Requested-With' => 'XMLHttpRequest']
        );
        $blockCancelPaid->assertStatus(400);
        $this->assertSame('lunas', $this->db->table('pesanan')->where('id', $paidId)->get()->getRowArray()['status']);
    }
}

