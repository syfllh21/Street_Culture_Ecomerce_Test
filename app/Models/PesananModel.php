<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    /** Metode pembayaran yang didukung sistem. */
    public const METHOD_QRIS_DANA = 'qris_dana';
    public const METHOD_MIDTRANS  = 'midtrans';
    public const PAYMENT_METHODS  = [self::METHOD_QRIS_DANA, self::METHOD_MIDTRANS];

    /** Status pesanan yang belum dibayar / belum diverifikasi lunas. */
    public const UNPAID_STATUSES = ['pending', 'menunggu_verifikasi', 'ditolak'];

    /** Status pesanan yang sudah dibayar (tidak boleh dibatalkan / di-restock lagi). */
    public const PAID_STATUSES = ['lunas', 'proses', 'dikirim', 'selesai'];

    /** Status yang dihitung sebagai omzet di semua laporan (dashboard admin, laporan admin, owner). */
    public const REVENUE_STATUSES = ['lunas', 'proses', 'dikirim', 'selesai'];

    /** Pesanan pending lebih lama dari ini dibatalkan otomatis (orders:expire) dan tagihan Snap ikut kedaluwarsa. */
    public const PENDING_EXPIRY_HOURS = 24;

    /** Label penanda `payment_flag` yang perlu ditinjau admin. */
    public const FLAG_PAID_AFTER_CANCEL = 'paid_after_cancel';
    public const FLAG_REFUND            = 'refund';
    public const FLAG_CHARGEBACK        = 'chargeback';
    public const FLAG_CHALLENGE         = 'fraud_challenge';
    public const FLAG_VOIDED_AFTER_PAID = 'voided_after_paid';

    protected $table = 'pesanan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'user_id',
        'tanggal',
        'total',
        'metode_pembayaran',
        'status',
        'stock_restored',
        'payment_flag',
        'nama_pelanggan',
        'email_pelanggan',
        'nomor_telepon',
        'alamat_lengkap',
        'kota',
        'nomor_resi',
        'catatan_pembayaran',
        'bukti_pembayaran',
        'catatan_verifikasi',
        'verified_at',
        'midtrans_order_id',
        'midtrans_snap_token'
    ];

    public static function normalizePaymentMethod(?string $method): string
    {
        $m = strtolower(trim((string) $method));
        return $m === self::METHOD_QRIS_DANA ? self::METHOD_QRIS_DANA : self::METHOD_MIDTRANS;
    }

    public static function paymentMethodLabel(?string $method): string
    {
        return self::normalizePaymentMethod($method) === self::METHOD_QRIS_DANA
            ? 'QRIS DANA'
            : 'Midtrans';
    }

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getPesananByUser($userId)
    {
        return $this->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * Omzet per bulan untuk tahun berjalan, hanya dari pesanan berbayar (REVENUE_STATUSES).
     * Memakai rentang tanggal agar index `idx_pesanan_tanggal` terpakai.
     */
    public function getPenjualanPerBulan()
    {
        $year = date('Y');

        return $this->select('MONTH(tanggal) as bulan, SUM(total) as total')
            ->whereIn('status', self::REVENUE_STATUSES)
            ->where('tanggal >=', $year . '-01-01')
            ->where('tanggal <=', $year . '-12-31')
            ->groupBy('MONTH(tanggal)')
            ->orderBy('MONTH(tanggal)', 'ASC')
            ->findAll();
    }

    /**
     * Total omzet (pesanan berbayar) pada rentang tanggal pesanan. Batas boleh null (tanpa batas).
     */
    public function revenueBetween(?string $start = null, ?string $end = null): float
    {
        $builder = $this->db->table($this->table)
            ->selectSum('total', 'omzet')
            ->whereIn('status', self::REVENUE_STATUSES);

        if ($start) {
            $builder->where('tanggal >=', $start);
        }
        if ($end) {
            $builder->where('tanggal <=', $end);
        }

        return (float) ($builder->get()->getRow()->omzet ?? 0);
    }

    /**
     * Terapkan status transaksi resmi dari Midtrans (webhook / sinkronisasi) ke pesanan secara atomik.
     * Dipakai bersama oleh webhook, `payment/finish`, dan sinkronisasi admin supaya aturannya sama:
     *  - pending -> lunas hanya bila pesanan masih pending;
     *  - dana masuk ke pesanan yang sudah dibatalkan TIDAK menghidupkan pesanan (stok sudah dilepas),
     *    melainkan memberi penanda `payment_flag` agar admin melakukan refund;
     *  - refund / chargeback / void setelah lunas diberi penanda, status pesanan tidak diubah otomatis;
     *  - cancel / expire / deny membatalkan pesanan pending dan mengembalikan stok tepat satu kali.
     *
     * @return array{outcome: string, status: string|null, flag: string|null}
     *         outcome: paid | already_paid | pending | cancelled | needs_review | ignored | not_found | error
     */
    public function applyGatewayStatus(int $pesananId, string $transactionStatus, string $fraudStatus = 'accept'): array
    {
        $transactionStatus = strtolower($transactionStatus);
        $fraudStatus       = strtolower($fraudStatus);
        $now               = date('Y-m-d H:i:s');

        $this->db->transBegin();

        try {
            $locked = $this->db->query(
                'SELECT id, status, stock_restored, payment_flag FROM pesanan WHERE id = ? FOR UPDATE',
                [$pesananId]
            )->getRowArray();

            if (!$locked) {
                $this->db->transRollback();

                return ['outcome' => 'not_found', 'status' => null, 'flag' => null];
            }

            $current = strtolower((string) ($locked['status'] ?? 'pending'));
            $isPaid  = in_array($current, self::PAID_STATUSES, true);
            $outcome = 'ignored';
            $status  = $current;
            $flag    = null;

            $settled = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            if ($settled) {
                if ($isPaid) {
                    $outcome = 'already_paid';
                } elseif ($current === 'dibatalkan') {
                    $flag    = self::FLAG_PAID_AFTER_CANCEL;
                    $outcome = 'needs_review';
                } else {
                    $this->db->table('pesanan')->where('id', $pesananId)->update([
                        'status'      => 'lunas',
                        'verified_at' => $now,
                        'updated_at'  => $now,
                    ]);
                    $status  = 'lunas';
                    $outcome = 'paid';
                }
            } elseif (in_array($transactionStatus, ['refund', 'partial_refund'], true)) {
                $flag    = self::FLAG_REFUND;
                $outcome = 'needs_review';
            } elseif (in_array($transactionStatus, ['chargeback', 'partial_chargeback'], true)) {
                $flag    = self::FLAG_CHARGEBACK;
                $outcome = 'needs_review';
            } elseif ($transactionStatus === 'capture' && $fraudStatus === 'challenge') {
                if (!$isPaid && $current !== 'dibatalkan') {
                    $flag    = self::FLAG_CHALLENGE;
                    $outcome = 'needs_review';
                }
            } elseif ($transactionStatus === 'pending') {
                $outcome = 'pending';
            } elseif (in_array($transactionStatus, ['cancel', 'expire', 'deny'], true)) {
                if ($isPaid) {
                    $flag    = self::FLAG_VOIDED_AFTER_PAID;
                    $outcome = 'needs_review';
                } else {
                    $this->cancelAndRestock($pesananId);
                    $status  = 'dibatalkan';
                    $outcome = 'cancelled';
                }
            }

            if ($flag !== null && ($locked['payment_flag'] ?? null) !== $flag) {
                $this->db->table('pesanan')->where('id', $pesananId)->update([
                    'payment_flag' => $flag,
                    'updated_at'   => $now,
                ]);
            }

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();

                return ['outcome' => 'error', 'status' => $current, 'flag' => $flag];
            }

            $this->db->transCommit();

            if ($flag !== null) {
                log_message('critical', "Pembayaran perlu ditinjau: pesanan #{$pesananId} status={$current} transaksi={$transactionStatus} flag={$flag}");
            }

            return ['outcome' => $outcome, 'status' => $status, 'flag' => $flag];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', "applyGatewayStatus gagal untuk pesanan #{$pesananId}: " . $e->getMessage());

            return ['outcome' => 'error', 'status' => null, 'flag' => null];
        }
    }

    /**
     * Batalkan pesanan yang belum dibayar dan kembalikan stok tepat satu kali (klaim atomik lewat stock_restored).
     * Harus dipanggil di dalam transaksi DB. Mengembalikan true bila pesanan benar-benar dibatalkan oleh pemanggilan ini.
     */
    public function cancelAndRestock(int $pesananId, ?string $nomorResi = null): bool
    {
        $sql    = "UPDATE pesanan SET status = 'dibatalkan', stock_restored = 1, updated_at = ?";
        $params = [date('Y-m-d H:i:s')];

        if ($nomorResi !== null) {
            $sql     .= ', nomor_resi = ?';
            $params[] = $nomorResi;
        }

        $sql    .= " WHERE id = ? AND stock_restored = 0 AND status NOT IN ('lunas','proses','dikirim','selesai','dibatalkan')";
        $params[] = $pesananId;

        $this->db->query($sql, $params);

        if ($this->db->affectedRows() > 0) {
            $this->restockByPesananId($pesananId);

            return true;
        }

        return false;
    }

    /**
     * Mengembalikan stok berdasarkan produk_id / bundle_components (dengan fallback nama produk untuk data lama).
     * Harus dipanggil di dalam transaksi DB setelah klaim stock_restored = 1 secara atomik.
     */
    public function restockByPesananId(int $pesananId): void
    {
        $details = $this->db->table('pesanan_detail')
            ->where('pesanan_id', $pesananId)
            ->get()
            ->getResultArray();

        foreach ($details as $dp) {
            $qty = max(0, (int) ($dp['qty'] ?? 0));
            if ($qty <= 0) {
                continue;
            }

            if (!empty($dp['bundle_components'])) {
                $components = json_decode((string) $dp['bundle_components'], true);
                if (is_array($components)) {
                    foreach ($components as $comp) {
                        $cProdId = (int) ($comp['produk_id'] ?? 0);
                        $cQty    = max(0, (int) ($comp['qty'] ?? 0));
                        if ($cProdId > 0 && $cQty > 0) {
                            $this->db->query(
                                'UPDATE produk SET stok = stok + ? WHERE id = ?',
                                [$cQty, $cProdId]
                            );
                        }
                    }
                    continue;
                }
            }

            $produkId = (int) ($dp['produk_id'] ?? 0);
            if ($produkId > 0) {
                $this->db->query(
                    'UPDATE produk SET stok = stok + ? WHERE id = ?',
                    [$qty, $produkId]
                );
                continue;
            }

            // Fallback untuk pesanan lama sebelum kolom produk_id / bundle_components tersedia
            $cleanName = trim((string) preg_replace('/^\[UPGRADE[^\]]*\]\s*/i', '', (string) ($dp['produk_name'] ?? '')));
            if ($cleanName !== '') {
                $produk = $this->db->table('produk')
                    ->select('id')
                    ->where('nama_produk', $cleanName)
                    ->get()
                    ->getRowArray();
                if ($produk) {
                    $this->db->query(
                        'UPDATE produk SET stok = stok + ? WHERE id = ?',
                        [$qty, (int) $produk['id']]
                    );
                }
            }
        }
    }
}
