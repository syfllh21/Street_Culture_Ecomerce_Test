<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        return view('admin/user/index', [
            'title' => 'Data Pengguna'
        ]);
    }

    // ================= DATA UNTUK DATATABLE =================
    public function getData()
    {
        try {
            $users = $this->userModel->findAll();

            $data = [];
            $no = 1;

            foreach ($users as $u) {
                $data[] = [
                    'no' => $no++,
                    'id' => $u['id'],
                    'username' => $u['username'] ?? '-',
                    'email' => $u['email'] ?? '-',
                    'role' => '<span class="badge bg-info">' . ($u['role'] ?? 'user') . '</span>',
                    'status' => '<span class="badge bg-success">Aktif</span>',
                    'aksi' => '
                    <button class="btn btn-sm btn-warning btnEdit" data-id="' . $u['id'] . '"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-danger btnDelete" data-id="' . $u['id'] . '"><i class="bi bi-trash"></i></button>
                '
                ];
            }

            return $this->response->setJSON(['data' => $data]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 500,
                'error' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    // ================= SIMPAN =================
    public function store()
    {
        $this->userModel->save([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => $this->request->getPost('role'),
        ]);

        return $this->response->setJSON(['status' => 'success']);
    }

    // ================= EDIT (AMBIL 1 DATA) =================
    public function edit($id)
    {
        $user = $this->userModel->find($id);

        return $this->response->setJSON($user);
    }

    // ================= UPDATE =================
    public function update()
    {
        $id = $this->request->getPost('id');

        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
        ];

        // kalau password diisi → update password
        if ($this->request->getPost('password') != '') {
            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );
        }

        $this->userModel->update($id, $data);

        return $this->response->setJSON(['status' => 'updated']);
    }

    // ================= DELETE =================
    public function delete()
    {
        $id = $this->request->getPost('id');

        $this->userModel->delete($id);

        return $this->response->setJSON(['status' => 'deleted']);
    }
}