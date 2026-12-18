<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

/**
 * Mereset 2FA (TOTP) akun yang perangkat autentikatornya hilang. Dijalankan oleh pengelola server (akses shell),
 * karena tidak ada kode pemulihan; setelah reset, pengguna menyiapkan 2FA baru saat login berikutnya.
 */
class ResetTwoFactor extends BaseCommand
{
    protected $group       = 'Street Culture';
    protected $name        = 'app:reset-2fa';
    protected $description = 'Reset 2FA (TOTP) sebuah akun berdasarkan email.';
    protected $usage       = 'app:reset-2fa <email>';
    protected $arguments   = ['email' => 'Email akun yang 2FA-nya akan direset'];

    public function run(array $params)
    {
        $email = strtolower(trim((string) ($params[0] ?? CLI::prompt('Email akun'))));
        $db    = Database::connect();
        $user  = $db->table('users')->where('email', $email)->get()->getRowArray();

        if (!$user) {
            CLI::error("Akun {$email} tidak ditemukan.");

            return EXIT_ERROR;
        }

        $db->table('users')->where('id', (int) $user['id'])->update([
            'totp_secret'  => null,
            'totp_enabled' => 0,
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        helper('audit');
        audit_log('user.reset_2fa_cli', 'users', (int) $user['id'], ['totp_enabled' => $user['totp_enabled'] ?? 0], ['totp_enabled' => 0]);

        CLI::write("2FA akun {$email} berhasil direset. Pengguna dapat menyiapkan ulang 2FA saat login.", 'green');

        return EXIT_SUCCESS;
    }
}
