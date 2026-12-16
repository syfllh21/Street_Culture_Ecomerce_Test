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
                $userId = (int) $u['id'];
                $data[] = [
                    'no' => $no++,
                    'id' => $userId,
                    'name' => esc($displayName),
                    'username' => esc($displayName),
                    'email' => esc($u['email'] ?? '-'),
                    'role' => '<span class="badge bg-dark">' . esc($u['role'] ?? 'user') . '</span>',
                    'status' => '<span class="badge bg-secondary">Aktif</span>',
                    'aksi' => '
                    <button class="btn btn-sm btn-outline-dark btnEdit" data-id="' . $userId . '"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-dark btnDelete" data-id="' . $userId . '"><i class="bi bi-trash"></i></button>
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
        $input = [
            'name'     => trim((string) ($this->request->getPost('name') ?: $this->request->getPost('username') ?: '')),
            'email'    => trim((string) ($this->request->getPost('email') ?: '')),
            'role'     => strtolower(trim((string) ($this->request->getPost('role') ?: ''))),
            'password' => (string) ($this->request->getPost('password') ?? ''),
        ];

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'role'     => 'required|in_list[user,admin,owner]',
            'password' => 'required|min_length[6]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
                'max_length' => 'Nama lengkap maksimal 100 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah terdaftar.',
            ],
            'role' => [
                'required' => 'Role wajib dipilih.',
                'in_list'  => 'Role harus salah satu dari: user, admin, atau owner.',
            ],
            'password' => [
                'required'   => 'Password wajib diisi untuk pengguna baru.',
                'min_length' => 'Password minimal 6 karakter.',
            ],
        ];

        if (!$this->validateData($input, $rules, $messages)) {
            $errors = $this->validator->getErrors();
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => reset($errors),
                'errors'  => $errors,
            ])->setStatusCode(422);
        }

        $this->userModel->save([
            'name'     => $input['name'],
            'email'    => $input['email'],
            'password' => password_hash($input['password'], PASSWORD_DEFAULT),
            'role'     => $input['role'],
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Pengguna berhasil ditambahkan.',
        ]);
    }

    // ================= EDIT (AMBIL 1 DATA) =================
    public function edit($id)
    {
        $user = $this->userModel->find((int) $id);
        if (!$user) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Pengguna tidak ditemukan.',
            ])->setStatusCode(404);
        }

        // Jangan pernah kirim hash password ke klien
        return $this->response->setJSON([
            'id'    => (int) $user['id'],
            'name'  => (string) ($user['name'] ?? ''),
            'email' => (string) ($user['email'] ?? ''),
            'role'  => (string) ($user['role'] ?? 'user'),
        ]);
    }

    // ================= UPDATE =================
    public function update()
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'ID pengguna tidak valid.',
            ])->setStatusCode(400);
        }

        $existing = $this->userModel->find($id);
        if (!$existing) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Pengguna tidak ditemukan.',
            ])->setStatusCode(404);
        }

        $input = [
            'name'     => trim((string) ($this->request->getPost('name') ?: $this->request->getPost('username') ?: '')),
            'email'    => trim((string) ($this->request->getPost('email') ?: '')),
            'role'     => strtolower(trim((string) ($this->request->getPost('role') ?: ''))),
            'password' => (string) ($this->request->getPost('password') ?? ''),
        ];

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|max_length[100]|is_unique[users.email,id,' . $id . ']',
            'role'     => 'required|in_list[user,admin,owner]',
            'password' => 'permit_empty|min_length[6]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
                'max_length' => 'Nama lengkap maksimal 100 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah digunakan oleh pengguna lain.',
            ],
            'role' => [
                'required' => 'Role wajib dipilih.',
                'in_list'  => 'Role harus salah satu dari: user, admin, atau owner.',
            ],
            'password' => [
                'min_length' => 'Password minimal 6 karakter.',
            ],
        ];

        if (!$this->validateData($input, $rules, $messages)) {
            $errors = $this->validator->getErrors();
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => reset($errors),
                'errors'  => $errors,
            ])->setStatusCode(422);
        }

        // Lindungi role akun Owner agar tidak bisa diturunkan melalui panel admin
        if (strtolower((string) ($existing['role'] ?? '')) === 'owner' && $input['role'] !== 'owner') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Role akun Owner tidak dapat diubah.',
            ])->setStatusCode(403);
        }

        $data = [
            'name'  => $input['name'],
            'email' => $input['email'],
            'role'  => $input['role'],
        ];

        // kalau password diisi -> update password
        if ($input['password'] !== '') {
            $data['password'] = password_hash($input['password'], PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);

        return $this->response->setJSON([
            'status'  => 'updated',
            'message' => 'Data pengguna berhasil diperbarui.',
        ]);
    }

    // ================= DELETE =================
    public function delete($idParam = null)
    {
        $id = $this->request->getPost('id') ?? $idParam;
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ID pengguna tidak ditemukan'])->setStatusCode(400);
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Pengguna tidak ditemukan atau telah dihapus'])->setStatusCode(404);
        }

        // Mencegah penghapusan akun Owner
        if (strtolower((string) ($user['role'] ?? '')) === 'owner') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Akun Owner tidak dapat dihapus.',
            ])->setStatusCode(403);
        }

        // Mencegah admin menghapus akunnya sendiri yang sedang aktif login
        $currentUserId = (php_sapi_name() !== 'cli' && session()->has('user_id')) ? session()->get('user_id') : null;
        if ($currentUserId && $currentUserId == $id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.'])->setStatusCode(400);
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
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghapus pengguna dari database.'])->setStatusCode(500);
            }

            return $this->response->setJSON(['status' => 'success', 'message' => 'Pengguna berhasil dihapus.']);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setJSON(['status' => 'error', 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()])->setStatusCode(500);
        }
    }
}
