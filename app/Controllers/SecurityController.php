<?php

namespace App\Controllers;

use App\Libraries\TotpService;
use App\Models\UserModel;

/**
 * Pengaturan autentikasi dua faktor (2FA TOTP) untuk akun Admin dan Owner (S-12).
 */
class SecurityController extends BaseController
{
    private function resolveContext(): array
    {
        $role = strtolower((string) session()->get('role'));
        if ($role === 'owner') {
            return [
                'role'   => 'owner',
                'prefix' => 'owner',
                'layout' => 'owner/layouts/owner_layout',
            ];
        }

        return [
            'role'   => 'admin',
            'prefix' => 'admin',
            'layout' => 'admin/layouts/main',
        ];
    }

    public function index()
    {
        $ctx    = $this->resolveContext();
        $userId = (int) session()->get('user_id');
        $user   = (new UserModel())->find($userId);

        if (!$user) {
            return redirect()->to('/login');
        }

        $totp        = new TotpService();
        $totpEnabled = !empty($user['totp_enabled']) && !empty($user['totp_secret']);
        $pendingSecret = '';
        $otpAuthUri    = '';

        if (!$totpEnabled) {
            $pendingSecret = (string) session()->get('setup_totp_secret');
            if ($pendingSecret === '') {
                $pendingSecret = $totp->generateSecret();
                session()->set('setup_totp_secret', $pendingSecret);
            }
            $otpAuthUri = $totp->getOtpAuthUri($pendingSecret, (string) ($user['email'] ?? 'admin'));
        }

        return view('security/totp_setup', [
            'title'         => 'Keamanan 2FA (TOTP)',
            'layout'        => $ctx['layout'],
            'prefix'        => $ctx['prefix'],
            'totpEnabled'   => $totpEnabled,
            'pendingSecret' => $pendingSecret,
            'otpAuthUri'    => $otpAuthUri,
            'enforced'      => TotpService::enforcedForAdmins(),
        ]);
    }

    public function enable()
    {
        $ctx           = $this->resolveContext();
        $userId        = (int) session()->get('user_id');
        $pendingSecret = (string) session()->get('setup_totp_secret');
        $code          = trim((string) ($this->request->getPost('code') ?? ''));

        if ($pendingSecret === '') {
            return redirect()->to($ctx['prefix'] . '/security/2fa')
                ->with('error', 'Sesi penyiapan 2FA tidak ditemukan. Silakan muat ulang halaman.');
        }

        if (\Config\Services::throttler()->check('security_2fa_enable_' . $userId, 10, 300) === false) {
            return redirect()->to($ctx['prefix'] . '/security/2fa')
                ->with('error', 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.');
        }

        $totp = new TotpService();
        if (!$totp->verifyCode($pendingSecret, $code)) {
            return redirect()->to($ctx['prefix'] . '/security/2fa')
                ->with('error', 'Kode 6 digit tidak valid. Pastikan waktu perangkat Anda sinkron.');
        }

        $userModel = new UserModel();
        $userModel->update($userId, [
            'totp_secret'  => $totp->protect($pendingSecret),
            'totp_enabled' => 1,
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        session()->remove('setup_totp_secret');
        audit_log('security.2fa_aktif', 'users', $userId, ['totp_enabled' => 0], ['totp_enabled' => 1]);

        return redirect()->to($ctx['prefix'] . '/security/2fa')
            ->with('success', 'Autentikasi dua faktor (2FA TOTP) berhasil diaktifkan.');
    }

    public function disable()
    {
        $ctx    = $this->resolveContext();
        $userId = (int) session()->get('user_id');

        if (TotpService::enforcedForAdmins()) {
            return redirect()->to($ctx['prefix'] . '/security/2fa')
                ->with('error', 'Kebijakan sistem mewajibkan 2FA aktif untuk akun Admin/Owner.');
        }

        if (\Config\Services::throttler()->check('security_2fa_disable_' . $userId, 5, 300) === false) {
            return redirect()->to($ctx['prefix'] . '/security/2fa')
                ->with('error', 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($userId);
        if (!$user || empty($user['totp_enabled']) || empty($user['totp_secret'])) {
            return redirect()->to($ctx['prefix'] . '/security/2fa');
        }

        $password = (string) ($this->request->getPost('password') ?? '');
        $code     = trim((string) ($this->request->getPost('code') ?? ''));

        if (!password_verify($password, (string) $user['password'])) {
            return redirect()->to($ctx['prefix'] . '/security/2fa')
                ->with('error', 'Password saat ini salah.');
        }

        $totp = new TotpService();
        if (!$totp->verifyCode($totp->reveal((string) $user['totp_secret']), $code)) {
            return redirect()->to($ctx['prefix'] . '/security/2fa')
                ->with('error', 'Kode 6 digit tidak valid.');
        }

        $userModel->update($userId, [
            'totp_secret'  => null,
            'totp_enabled' => 0,
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        audit_log('security.2fa_nonaktif', 'users', $userId, ['totp_enabled' => 1], ['totp_enabled' => 0]);

        return redirect()->to($ctx['prefix'] . '/security/2fa')
            ->with('success', 'Autentikasi dua faktor (2FA) telah dinonaktifkan.');
    }
}

