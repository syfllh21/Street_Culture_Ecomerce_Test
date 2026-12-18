<?php

namespace App\Controllers;

use App\Libraries\TotpService;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        return view('website/login', ['title' => 'Login']);
    }

    public function register()
    {
        return view('website/register', ['title' => 'Register']);
    }

    public function attemptRegister()
    {
        // Batasi pendaftaran massal per IP (maks 5 pendaftaran / 10 menit)
        $throttler = \Config\Services::throttler();
        $ip        = $this->request->getIPAddress();
        if ($throttler->check('auth_register_' . md5($ip), 5, 600) === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Terlalu banyak percobaan pendaftaran. Coba lagi beberapa menit lagi.');
        }

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password' => 'required|max_length[128]|strong_password',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
                'max_length' => 'Nama lengkap maksimal 100 karakter.',
            ],
            'email' => [
                'required'    => 'Alamat email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                // Pesan generik agar tidak membocorkan apakah email sudah terdaftar (anti enumerasi)
                'is_unique'   => 'Pendaftaran tidak dapat diproses. Periksa kembali data Anda atau silakan login.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'max_length' => 'Kata sandi maksimal 128 karakter.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            $errors = $this->validator->getErrors();
            $firstError = reset($errors);
            return redirect()->back()->withInput()->with('error', $firstError);
        }

        $name     = trim($this->request->getPost('name'));
        $email    = trim($this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $this->userModel->save([
            'name'       => $name,
            'email'      => $email,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'role'       => 'user',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function attemptLogin()
    {
        $throttler = \Config\Services::throttler();
        $ip        = $this->request->getIPAddress();

        // Lapis 1: batas per IP (maks 10 percobaan / menit)
        if ($throttler->check('auth_login_ip_' . md5($ip), 10, 60) === false) {
            $secondsRemaining = $throttler->getTokenTime();
            return redirect()->back()->withInput()
                ->with('error', 'Terlalu banyak percobaan login. Coba lagi dalam ' . $secondsRemaining . ' detik.');
        }

        $email    = trim((string) ($this->request->getPost('email') ?? ''));
        $password = (string) ($this->request->getPost('password') ?? '');

        if ($email === '' || $password === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Email dan Password wajib diisi.');
        }

        // Lapis 2: batas per kombinasi IP + email (maks 5 percobaan / menit).
        // Kunci memakai IP sehingga penyerang dari IP lain TIDAK bisa mengunci akun korban.
        $acctKey = 'auth_login_acct_' . md5($ip . '|' . strtolower($email));
        if ($throttler->check($acctKey, 5, 60) === false) {
            $secondsRemaining = $throttler->getTokenTime();
            return redirect()->back()->withInput()
                ->with('error', 'Terlalu banyak percobaan login. Coba lagi dalam ' . $secondsRemaining . ' detik.');
        }

        $user = $this->userModel->where('email', $email)->first();

        // Hash dummy agar waktu verifikasi konsisten & pesan tidak membocorkan status email
        $dummyHash     = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        $hashToVerify  = $user ? (string) ($user['password'] ?? $dummyHash) : $dummyHash;
        $passwordValid = password_verify($password, $hashToVerify);

        if (!$user || !$passwordValid) {
            return redirect()->back()->withInput()
                ->with('error', 'Email atau password salah.');
        }

        // Akun yang dinonaktifkan tidak boleh login (dicek setelah kredensial terbukti benar)
        if (strtolower((string) ($user['status'] ?? 'aktif')) !== 'aktif') {
            return redirect()->back()->withInput()
                ->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi administrator.');
        }

        // Jika akun mengaktifkan 2FA (TOTP), lanjutkan ke langkah verifikasi 6 digit
        if (!empty($user['totp_enabled']) && !empty($user['totp_secret'])) {
            session()->regenerate(true);
            session()->set('pending_2fa', [
                'user_id'    => (int) $user['id'],
                'expires_at' => time() + 300,
            ]);

            return redirect()->to('/login/2fa');
        }

        return $this->completeLogin($user);
    }

    /**
     * Halaman input kode 6 digit TOTP saat 2FA aktif (S-12).
     */
    public function verify2faForm()
    {
        $pending = session()->get('pending_2fa');
        if (!is_array($pending) || empty($pending['user_id']) || (int) ($pending['expires_at'] ?? 0) < time()) {
            session()->remove('pending_2fa');
            return redirect()->to('/login')->with('error', 'Sesi verifikasi 2FA telah kedaluwarsa. Silakan login kembali.');
        }

        return view('website/verify_2fa', ['title' => 'Verifikasi 2FA']);
    }

    /**
     * Proses verifikasi kode 6 digit TOTP saat login (S-12).
     */
    public function attemptVerify2fa()
    {
        $pending = session()->get('pending_2fa');
        if (!is_array($pending) || empty($pending['user_id']) || (int) ($pending['expires_at'] ?? 0) < time()) {
            session()->remove('pending_2fa');
            return redirect()->to('/login')->with('error', 'Sesi verifikasi 2FA telah kedaluwarsa. Silakan login kembali.');
        }

        $userId    = (int) $pending['user_id'];
        $throttler = \Config\Services::throttler();
        // Dibatasi per akun (bukan per IP) agar tebakan kode dari banyak IP tetap terhitung
        if ($throttler->check('auth_2fa_user_' . $userId, 5, 60) === false) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan kode 2FA. Coba lagi 1 menit lagi.');
        }

        $code = trim((string) ($this->request->getPost('code') ?? ''));
        $user = $this->userModel->find($userId);

        if (!$user || strtolower((string) ($user['status'] ?? 'aktif')) !== 'aktif' || empty($user['totp_secret'])) {
            session()->remove('pending_2fa');
            return redirect()->to('/login')->with('error', 'Akun tidak valid. Silakan login ulang.');
        }

        $totp = new TotpService();
        if (!$totp->verifyCode($totp->reveal((string) $user['totp_secret']), $code)) {
            return redirect()->back()->with('error', 'Kode autentikator tidak valid atau sudah kedaluwarsa.');
        }

        session()->remove('pending_2fa');

        return $this->completeLogin($user);
    }

    /**
     * Form lupa password (S-05b).
     */
    public function forgotPassword()
    {
        return view('website/forgot_password', ['title' => 'Lupa Password']);
    }

    /**
     * Generate token reset password sekali pakai (hash SHA-256, berlaku 1 jam) & kirim email jika SMTP aktif (S-05b).
     */
    public function sendResetLink()
    {
        $throttler = \Config\Services::throttler();
        $ip        = $this->request->getIPAddress();
        if ($throttler->check('auth_forgot_' . md5($ip), 5, 900) === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Terlalu banyak permintaan reset password. Coba lagi beberapa menit lagi.');
        }

        $email = trim((string) ($this->request->getPost('email') ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()
                ->with('error', 'Masukkan alamat email yang valid.');
        }

        $genericMsg = 'Jika email terdaftar dan aktif, tautan reset password telah dikirim dan berlaku selama 1 jam.';

        $user = $this->userModel->where('email', $email)->first();
        if (!$user || strtolower((string) ($user['status'] ?? 'aktif')) !== 'aktif') {
            return redirect()->to('/forgot-password')->with('success', $genericMsg);
        }

        $db = \Config\Database::connect();
        if (!$db->tableExists('password_resets')) {
            log_message('error', 'Tabel password_resets belum tersedia. Jalankan php spark migrate.');
            return redirect()->to('/forgot-password')->with('success', $genericMsg);
        }

        $now       = date('Y-m-d H:i:s');
        $expiresAt = date('Y-m-d H:i:s', time() + 3600);
        $rawToken  = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);

        // Bersihkan token yang sudah kedaluwarsa lebih dari sehari agar tabel tidak membengkak
        $db->table('password_resets')->where('expires_at <', date('Y-m-d H:i:s', time() - 86400))->delete();

        // Hanguskan token lama milik email yang sama agar hanya token terbaru yang berlaku
        $db->table('password_resets')
            ->where('email', $user['email'])
            ->where('used_at IS NULL', null, false)
            ->update(['used_at' => $now]);

        $db->table('password_resets')->insert([
            'email'      => $user['email'],
            'token_hash' => $tokenHash,
            'expires_at' => $expiresAt,
            'used_at'    => null,
            'created_at' => $now,
        ]);

        $resetUrl = base_url('reset-password/' . $rawToken);
        $emailCfg = config('Email');

        if (!empty($emailCfg->SMTPHost) && !empty($emailCfg->fromEmail)) {
            try {
                $mailer = \Config\Services::email();
                $mailer->setFrom($emailCfg->fromEmail, $emailCfg->fromName ?: 'Street Culture');
                $mailer->setTo($user['email']);
                $mailer->setSubject('Reset Password Akun Street Culture');
                $mailer->setMessage(
                    "Halo " . ($user['name'] ?? 'Pelanggan') . ",\n\n"
                    . "Kami menerima permintaan reset password untuk akun Anda.\n"
                    . "Buka tautan berikut (berlaku 1 jam, sekali pakai):\n"
                    . $resetUrl . "\n\n"
                    . "Jika Anda tidak merasa meminta reset password, abaikan email ini."
                );
                if (!$mailer->send(false)) {
                    log_message('error', 'Gagal mengirim email reset password untuk user_id=' . $user['id']);
                }
            } catch (\Throwable $e) {
                log_message('error', 'Exception pengiriman email reset password: ' . $e->getMessage());
            }
        } else {
            log_message('warning', 'SMTP belum dikonfigurasi; token reset password dibuat untuk user_id=' . $user['id'] . ' tetapi email belum dikirim.');
        }

        return redirect()->to('/forgot-password')->with('success', $genericMsg);
    }

    /**
     * Halaman form ubah password dengan token reset (S-05b).
     */
    public function resetPasswordForm(string $token = '')
    {
        $row = $this->findValidResetRow($token);
        if (!$row) {
            return redirect()->to('/forgot-password')
                ->with('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa.');
        }

        return view('website/reset_password', [
            'title' => 'Atur Ulang Password',
            'token' => $token,
        ]);
    }

    /**
     * Proses simpan password baru dari token reset sekali pakai (S-05b).
     */
    public function attemptResetPassword()
    {
        $throttler = \Config\Services::throttler();
        $ip        = $this->request->getIPAddress();
        if ($throttler->check('auth_reset_' . md5($ip), 5, 900) === false) {
            return redirect()->back()
                ->with('error', 'Terlalu banyak percobaan reset password. Coba lagi beberapa menit lagi.');
        }

        $token = trim((string) ($this->request->getPost('token') ?? ''));
        $row   = $this->findValidResetRow($token);
        if (!$row) {
            return redirect()->to('/forgot-password')
                ->with('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa.');
        }

        $rules = [
            'password'         => 'required|max_length[128]|strong_password',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = [
            'password' => [
                'required'   => 'Password baru wajib diisi.',
                'max_length' => 'Password maksimal 128 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak cocok dengan password baru.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            $errors = $this->validator->getErrors();
            return redirect()->to('/reset-password/' . urlencode($token))
                ->with('error', reset($errors));
        }

        $user = $this->userModel->where('email', $row['email'])->first();
        if (!$user) {
            return redirect()->to('/forgot-password')
                ->with('error', 'Akun tidak ditemukan.');
        }

        $now = date('Y-m-d H:i:s');
        $db  = \Config\Database::connect();
        $db->transStart();

        $this->userModel->update((int) $user['id'], [
            'password'            => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'password_changed_at' => $now,
            'updated_at'          => $now,
        ]);

        // Tandai token terpakai (sekali pakai)
        $db->table('password_resets')
            ->where('id', (int) $row['id'])
            ->update(['used_at' => $now]);

        $db->transComplete();

        return redirect()->to('/login')
            ->with('success', 'Password berhasil diperbarui. Silakan login dengan password baru Anda.');
    }

    /**
     * Logout hanya lewat POST (+ CSRF) agar tidak bisa dipicu dari halaman lain / prefetch.
     */
    public function logout()
    {
        session()->remove([
            'user_id',
            'name',
            'email',
            'role',
            'isLoggedIn',
            'cart',
            'redirect_url',
            'pending_2fa',
            'setup_totp_secret',
            'auth_at',
        ]);
        session()->destroy();
        return redirect()->to('/');
    }

    /**
     * @param array<string, mixed> $user
     */
    private function completeLogin(array $user)
    {
        // Regenerate session & hancurkan sesi lama (anti session fixation)
        session()->regenerate(true);

        session()->set([
            'user_id'    => $user['id'],
            'name'       => $user['name'] ?? explode('@', $user['email'])[0],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
            'auth_at'    => time(),
        ]);

        if (session()->get('redirect_url')) {
            $redirect = session()->get('redirect_url');
            session()->remove('redirect_url');
            return redirect()->to($redirect);
        }

        return $this->redirectByRole($user['role']);
    }

    /**
     * Cari record reset password yang valid (format 64 hex, belum dipakai, belum kadaluarsa).
     *
     * @return array<string, mixed>|null
     */
    private function findValidResetRow(string $token): ?array
    {
        if (!preg_match('/^[0-9a-f]{64}$/i', $token)) {
            return null;
        }

        $db = \Config\Database::connect();
        if (!$db->tableExists('password_resets')) {
            return null;
        }

        $row = $db->table('password_resets')
            ->where('token_hash', hash('sha256', strtolower($token)))
            ->where('used_at IS NULL', null, false)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    private function redirectByRole($role)
    {
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard');
            case 'owner':
                return redirect()->to('/owner/dashboard');
            case 'user':
                return redirect()->to('/');
            default:
                return redirect()->to('/');
        }
    }
}
