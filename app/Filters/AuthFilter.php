<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Cek session login
        if (!session()->get('isLoggedIn')) {
            // Simpan URL asal hanya untuk request GET non-AJAX agar setelah login
            // pengguna tidak di-GET ke URL yang sebenarnya endpoint POST (menghasilkan 404).
            if (strtolower($request->getMethod()) === 'get' && !$request->isAJAX()) {
                session()->set('redirect_url', current_url());
            }

            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Validasi ulang akun di DB pada setiap request: dihapus / dinonaktifkan / role berubah / password diganti
        $userId  = (int) session()->get('user_id');
        $userRow = null;
        if ($userId > 0) {
            try {
                $db      = \Config\Database::connect();
                $columns = cache('users_columns');
                if (!is_array($columns)) {
                    $columns = array_map('strtolower', $db->getFieldNames('users'));
                    cache()->save('users_columns', $columns, 300);
                }

                $select = array_values(array_intersect(['status', 'role', 'totp_enabled', 'password_changed_at'], $columns));
                $userRow = $db->table('users')
                    ->select(implode(', ', $select))
                    ->where('id', $userId)
                    ->get()
                    ->getRowArray();

                if (!$userRow) {
                    return $this->forceLogout('Akun tidak ditemukan. Silakan login kembali.');
                }

                if (strtolower((string) ($userRow['status'] ?? 'aktif')) !== 'aktif') {
                    return $this->forceLogout('Akun Anda sedang dinonaktifkan. Hubungi administrator.');
                }

                // Role selalu mengikuti database: admin yang diturunkan langsung kehilangan akses
                $dbRole = strtolower((string) ($userRow['role'] ?? ''));
                if ($dbRole !== '' && $dbRole !== strtolower((string) session()->get('role'))) {
                    session()->set('role', $dbRole);
                }

                // Password diganti / direset setelah sesi ini dibuat: sesi lama tidak lagi berlaku
                if (!empty($userRow['password_changed_at'])
                    && strtotime((string) $userRow['password_changed_at']) > (int) session()->get('auth_at')) {
                    return $this->forceLogout('Password akun telah diubah. Silakan login kembali.');
                }
            } catch (\Throwable $e) {
                // Kolom baru belum ada (migration belum dijalankan): lewati pengecekan.
                log_message('warning', 'Pengecekan akun dilewati: ' . $e->getMessage());
            }
        }

        // 3. Cek Hak Akses (Role)
        if ($arguments) {
            $role = session()->get('role');

            // Memastikan role user ada di dalam list arguments filter (misal: auth:user,admin)
            if (!in_array($role, $arguments)) {
                return redirect()->to('/')
                    ->with('error', 'Akses ditolak. Anda tidak diizinkan membuka halaman ini.');
            }
        }

        // 4. Wajib 2FA TOTP untuk admin/owner: default aktif di production, atau paksa lewat env `security.enforceAdmin2FA` (S-12)
        $role    = strtolower((string) session()->get('role'));
        $enforce = \App\Libraries\TotpService::enforcedForAdmins();
        if ($enforce && in_array($role, ['admin', 'owner'], true)) {
            $totpEnabled = !empty($userRow['totp_enabled']);
            $currentPath = ltrim(uri_string(), '/');
            $setupPath   = $role . '/security/2fa';

            if (!$totpEnabled && !str_starts_with($currentPath, $setupPath) && $currentPath !== 'logout') {
                return redirect()->to('/' . $setupPath)
                    ->with('error', 'Akun Admin/Owner wajib mengaktifkan 2FA (TOTP) sebelum mengakses panel.');
            }
        }
    }

    private function forceLogout(string $message)
    {
        session()->remove(['user_id', 'name', 'email', 'role', 'isLoggedIn', 'cart', 'redirect_url', 'auth_at']);

        return redirect()->to('/login')->with('error', $message);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak digunakan
    }
}
