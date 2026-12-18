<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

/**
 * Membuat akun admin/owner dengan password acak (menggantikan akun demo di seed SQL).
 * Password hanya ditampilkan sekali di terminal.
 */
class CreateAdmin extends BaseCommand
{
    protected $group       = 'Street Culture';
    protected $name        = 'app:create-admin';
    protected $description = 'Membuat akun admin/owner dengan password acak yang kuat (ditampilkan sekali).';
    protected $usage       = 'app:create-admin [nama] [email] [role]  atau  app:create-admin --name="..." --email=... --role=owner';
    protected $arguments   = [
        'nama'  => 'Nama lengkap akun',
        'email' => 'Email akun (unik)',
        'role'  => 'admin atau owner (default: admin)',
    ];
    protected $options     = [
        '--name'  => 'Nama lengkap akun (alternatif argumen pertama)',
        '--email' => 'Email akun (alternatif argumen kedua)',
        '--role'  => 'admin atau owner (alternatif argumen ketiga)',
    ];

    public function run(array $params)
    {
        // Opsi bernama (--role=owner) diutamakan; argumen posisi tetap didukung
        $name  = CLI::getOption('name') ?: ($params[0] ?? CLI::prompt('Nama lengkap'));
        $email = strtolower(trim((string) (CLI::getOption('email') ?: ($params[1] ?? CLI::prompt('Email')))));
        $role  = strtolower(trim((string) (CLI::getOption('role') ?: ($params[2] ?? 'admin'))));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            CLI::error('Format email tidak valid.');
            return EXIT_ERROR;
        }

        if (!in_array($role, ['admin', 'owner'], true)) {
            CLI::error('Role harus "admin" atau "owner".');
            return EXIT_ERROR;
        }

        $db = Database::connect();

        if ($db->table('users')->where('email', $email)->countAllResults() > 0) {
            CLI::error("Email {$email} sudah terdaftar.");
            return EXIT_ERROR;
        }

        // 16 karakter acak (huruf besar/kecil, angka, simbol aman)
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#%';
        $password = '';
        for ($i = 0; $i < 16; $i++) {
            $password .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        $now  = date('Y-m-d H:i:s');
        $data = [
            'name'       => trim($name),
            'email'      => $email,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'role'       => $role,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        if (in_array('status', $db->getFieldNames('users'), true)) {
            $data['status'] = 'aktif';
        }

        $db->table('users')->insert($data);

        CLI::write("Akun {$role} berhasil dibuat.", 'green');
        CLI::write("Email    : {$email}");
        CLI::write("Password : {$password}", 'yellow');
        CLI::write('Simpan password ini sekarang (tidak ditampilkan lagi) dan segera ganti setelah login pertama.', 'red');

        return EXIT_SUCCESS;
    }
}

