<?php

namespace App\Controllers;

use App\Models\UserModel;

class AccountController extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return view('website/account_profile');
        } else {
            return redirect()->to('/login');
        }
    }

    public function login()
    {
        return view('website/login');
    }

    public function loginProcess()
    {
        $model = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $model->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'isLoggedIn' => true
            ]);

            return redirect()->to('/account');
        } else {
            return redirect()->back()->with('error', 'Email atau Password salah');
        }
    }

    public function register()
    {
        return view('website/register');
    }

    public function registerProcess()
    {
        $model = new UserModel();

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ];

        $model->insert($data);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}