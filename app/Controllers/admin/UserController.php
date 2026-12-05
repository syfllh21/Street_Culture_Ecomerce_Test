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
                $displayName = !empty($u['name']) ? $u['name'] : (!empty($u['email']) ? explode('@', $u['email'])[0] : '-');
                $data[] = [
                    'no' => $no++,
                    'id' => $u['id'],
                    'name' => $displayName,
                    'username' => $displayName,
                    'email' => $u['email'] ?? '-',
                    'role' => '<span class="badge bg-dark">' . ($u['role'] ?? 'user') . '</span>',
                    'status' => '<span class="badge bg-secondary">Aktif</span>',
                    'aksi' => '
                    <button class="btn btn-sm btn-outline-dark btnEdit" data-id="' . $u['id'] . '"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-dark btnDelete" data-id="' . $u['id'] . '"><i class="bi bi-trash"></i></button>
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
        $name = trim($this->request->getPost('name') ?: $this->request->getPost('username') ?: '');
        $email = trim($this->request->getPost('email') ?: '');
        $role = $this->request->getPost('role') ?: 'user';
        $password = $this->request->getPost('password') ?: '123456';

        $this->userModel->save([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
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
        $name = trim($this->request->getPost('name') ?: $this->request->getPost('username') ?: '');

        $data = [
            'name' => $name,
            'email' => trim($this->request->getPost('email') ?: ''),
            'role' => $this->request->getPost('role') ?: 'user',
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
    public function delete($idParam = null)
    {
        $id = $this->request->getPost('id') ?? $idParam;
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ID pengguna tidak ditemukan'], 400);
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Pengguna tidak ditemukan atau telah dihapus'], 404);
        }

        // Mencegah admin menghapus akunnya sendiri yang sedang aktif login
        $currentUserId = (php_sapi_name() !== 'cli' && session()->has('user_id')) ? session()->get('user_id') : null;
        if ($currentUserId && $currentUserId == $id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.'], 400);
        }

        $db = \Config\Database::connect();
        try {
            $db->transStart();

            // 1. Bersihkan ulasan dari user ini jika ada
            if ($db->tableExists('ulasan')) {
                $db->table('ulasan')->where('user_id', $id)->delete();
            }

            // 2. Set user_id menjadi null pada pesanan agar riwayat transaksi tetap terjaga
            if ($db->tableExists('pesanan')) {
                $db->table('pesanan')->where('user_id', $id)->set(['user_id' => null])->update();
            }

            // 3. Hapus user
            $this->userModel->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghapus pengguna dari database.'], 500);
            }

            return $this->response->setJSON(['status' => 'success', 'message' => 'Pengguna berhasil dihapus.']);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setJSON(['status' => 'error', 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()], 500);
        }
    }
}