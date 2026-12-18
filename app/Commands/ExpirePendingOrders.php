<?php

namespace App\Commands;

use App\Libraries\MidtransService;
use App\Models\PesananModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

/**
 * Membatalkan pesanan `pending` yang melewati batas waktu pembayaran dan mengembalikan stok yang ditahannya (F-03).
 * Batas waktu = PesananModel::PENDING_EXPIRY_HOURS (sama dengan masa berlaku tagihan Snap).
 *
 * Jadwalkan lewat cron, misalnya setiap 15 menit:
 *   *\/15 * * * * cd /path/ke/proyek && php spark orders:expire >> writable/logs/expire.log 2>&1
 */
class ExpirePendingOrders extends BaseCommand
{
    protected $group       = 'Street Culture';
    protected $name        = 'orders:expire';
    protected $description = 'Batalkan pesanan pending yang kedaluwarsa dan kembalikan stoknya.';
    protected $usage       = 'orders:expire [--hours=24] [--dry-run]';
    protected $options     = [
        '--hours'   => 'Batas umur pesanan pending dalam jam (default: ' . PesananModel::PENDING_EXPIRY_HOURS . ').',
        '--dry-run' => 'Hanya tampilkan pesanan yang akan dibatalkan, tanpa mengubah apa pun.',
    ];

    public function run(array $params)
    {
        $hours  = max(1, (int) (CLI::getOption('hours') ?: PesananModel::PENDING_EXPIRY_HOURS));
        $dryRun = CLI::getOption('dry-run') !== null || in_array('--dry-run', $params, true);

        $db      = Database::connect();
        $model   = new PesananModel();
        $cutoff  = date('Y-m-d H:i:s', time() - $hours * 3600);

        $rows = $db->table('pesanan')
            ->select('id, midtrans_order_id, created_at')
            ->where('status', 'pending')
            ->where('stock_restored', 0)
            ->where('created_at <', $cutoff)
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        if ($rows === []) {
            CLI::write('Tidak ada pesanan pending yang kedaluwarsa.', 'green');

            return EXIT_SUCCESS;
        }

        $midtrans = new MidtransService();
        $expired  = 0;

        foreach ($rows as $row) {
            $id = (int) $row['id'];

            if ($dryRun) {
                CLI::write("  [DRY-RUN] pesanan #{$id} dibuat {$row['created_at']}", 'white');
                continue;
            }

            $db->transBegin();
            $cancelled = $model->cancelAndRestock($id);

            if ($db->transStatus() === false) {
                $db->transRollback();
                CLI::error("  [GAGAL] pesanan #{$id}");
                continue;
            }
            $db->transCommit();

            if ($cancelled) {
                $expired++;
                if (!empty($row['midtrans_order_id'])) {
                    $midtrans->cancel((string) $row['midtrans_order_id']);
                }
                CLI::write("  [BATAL] pesanan #{$id} (dibuat {$row['created_at']})", 'yellow');
            }
        }

        if ($dryRun) {
            CLI::write(count($rows) . ' pesanan akan dibatalkan (dry-run).', 'green');
        } else {
            CLI::write("{$expired} pesanan kedaluwarsa dibatalkan dan stoknya dikembalikan.", 'green');
        }

        return EXIT_SUCCESS;
    }
}
