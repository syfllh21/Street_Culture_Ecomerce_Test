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

        // 2. Akun yang dinonaktifkan (suspend) langsung dikeluarkan dari sesi aktif
        $userId = (int) session()->get('user_id');
        $userRow = null;
        if ($userId > 0) {
            try {
                $db     = \Config\Database::connect();
                $fields = array_map('strtolower', $db->getFieldNames('users'));
                $select = ['status'];
                if (in_array('totp_enabled', $fields, true)) {
                    $select[] = 'totp_enabled';
                }

                $userRow = $db->table('users')
                    ->select(implode(', ', $select))
                    ->where('id', $userId)
                    ->get()
                    ->getRowArray();

                if ($userRow && strtolower((string) ($userRow['status'] ?? 'aktif')) !== 'aktif') {
                    session()->remove(['user_id', 'name', 'email', 'role', 'isLoggedIn', 'cart', 'redirect_url']);

                    return redirect()->to('/login')
                        ->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi administrator.');
                }
            } catch (\Throwable $e) {
                // Kolom `status` belum ada (migration belum dijalankan): lewati pengecekan.
                log_message('warning', 'Pengecekan status akun dilewati: ' . $e->getMessage());
            }
        }

        // 3. Cek Hak Akses (Role)
        if ($arguments) {
            $role = session()->get('role');

            // Memastikan role user ada di dalam list arguments filter (misal: auth:user,admin)
            if (!in_array($role, $arguments)) {
                return redirect()->to('/')
                    ->with('error', 'Akses ditolak. Role ' . $role . ' tidak diizinkan di sini.');
            }
        }

        // 4. Wajib 2FA TOTP untuk admin/owner bila diaktifkan via env `security.enforceAdmin2FA=true` (S-12)
        $role = strtolower((string) session()->get('role'));
        if ((bool) env('security.enforceAdmin2FA', false) && in_array($role, ['admin', 'owner'], true)) {
            $totpEnabled = !empty($userRow['totp_enabled']);
            $currentPath = ltrim(uri_string(), '/');
            $setupPath   = $role . '/security/2fa';

            if (!$totpEnabled && !str_starts_with($currentPath, $setupPath) && $currentPath !== 'logout') {
                return redirect()->to('/' . $setupPath)
                    ->with('error', 'Akun Admin/Owner wajib mengaktifkan 2FA (TOTP) sebelum mengakses panel.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak digunakan
    }
}
