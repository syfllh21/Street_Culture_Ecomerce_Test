<?php

namespace App\Controllers;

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
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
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
                'is_unique'   => 'Email sudah terdaftar.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'min_length' => 'Kata sandi minimal 6 karakter.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            $errors = $this->validator->getErrors();
            $firstError = reset($errors);
            return redirect()->back()->withInput()->with('error', $firstError);
        }

        $name     = trim($this->request->getPost('name'));
        $email    = trim($this->request->getPost('email'));
        $password = trim($this->request->getPost('password'));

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
        // Rate limiting brute force: batas per IP (10/menit) dan per akun email (5/menit)
        $throttler = \Config\Services::throttler();
        $ip = $this->request->getIPAddress();
        $ipThrottleKey = 'auth_login_ip_' . md5($ip);

        if ($throttler->check($ipThrottleKey, 10, 60) === false) {
            $secondsRemaining = $throttler->getTokenTime();
            return redirect()->back()->withInput()
                ->with('error', 'Terlalu banyak percobaan login. Coba lagi dalam ' . $secondsRemaining . ' detik.');
        }

        $email    = trim((string) ($this->request->getPost('email') ?? ''));
        $password = trim((string) ($this->request->getPost('password') ?? ''));

        if ($email === '' || $password === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Email dan Password wajib diisi.');
        }

        $acctThrottleKey = 'auth_login_acct_' . md5(strtolower($email));
        if ($throttler->check($acctThrottleKey, 5, 60) === false) {
            $secondsRemaining = $throttler->getTokenTime();
            return redirect()->back()->withInput()
                ->with('error', 'Terlalu banyak percobaan login. Coba lagi dalam ' . $secondsRemaining . ' detik.');
        }

        $user = $this->userModel->where('email', $email)->first();

        // Dummy hash agar waktu verifikasi tetap konsisten dan pesan tidak membocorkan status email
        $dummyHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        $hashToVerify = $user ? (string) ($user['password'] ?? $dummyHash) : $dummyHash;
        $passwordValid = password_verify($password, $hashToVerify);

        if (!$user || !$passwordValid) {
            return redirect()->back()->withInput()
                ->with('error', 'Email atau password salah.');
        }

        // Regenerate session (security)
        session()->regenerate();

        session()->set([
            'user_id'    => $user['id'],
            'name'       => $user['name'] ?? explode('@', $user['email'])[0],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'isLoggedIn' => true
        ]);

        if (session()->get('redirect_url')) {
            $redirect = session()->get('redirect_url');
            session()->remove('redirect_url');
            return redirect()->to($redirect);
        }

        return $this->redirectByRole($user['role']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    private function redirectByRole($role)
    {
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard');
            case 'owner':
                return redirect()->to('/owner/dashboard');
            case 'user':
                // Jika user biasa login, biarkan ke halaman utama atau dashboard khusus
                return redirect()->to('/');
            default:
                return redirect()->to('/');
        }
    }
}