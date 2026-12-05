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
        $name = trim($this->request->getPost('name'));
        $email = trim($this->request->getPost('email'));
        $password = trim($this->request->getPost('password'));

        if (!$name || !$email || !$password) {
            return redirect()->back()->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        if ($this->userModel->where('email', $email)->first()) {
            return redirect()->back()->withInput()
                ->with('error', 'Email sudah terdaftar.');
        }

        $this->userModel->save([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user'
        ]);

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function attemptLogin()
    {

        // echo password_hash('123456', PASSWORD_DEFAULT);
        // die;

        // $email = trim($this->request->getPost('email'));

        $password = trim($this->request->getPost('password'));
        $email = trim($this->request->getPost('email'));
        $password = trim($this->request->getPost('password'));

        if (!$email || !$password) {
            return redirect()->back()
                ->with('error', 'Email dan Password wajib diisi.');
        }

        $user = $this->userModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()
                ->with('error', 'Email tidak ditemukan.');
        }

        // dd([
        //     'input_password' => $password,
        //     'db_password' => $user['password'],
        //     'verify' => password_verify($password, $user['password'])
        // ]);

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()
                ->with('error', 'Password salah.');
        }

        // Regenerate session (security)
        session()->regenerate();

        session()->set([
            'user_id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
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