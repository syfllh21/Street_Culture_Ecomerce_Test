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
            // Simpan URL asal agar setelah login bisa kembali ke sini
            session()->set('redirect_url', current_url());

            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cek Hak Akses (Role)
        if ($arguments) {
            $role = session()->get('role');

            // Memastikan role user ada di dalam list arguments filter (misal: auth:user,admin)
            if (!in_array($role, $arguments)) {
                return redirect()->to('/')
                    ->with('error', 'Akses ditolak. Role ' . $role . ' tidak diizinkan di sini.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak digunakan
    }
}