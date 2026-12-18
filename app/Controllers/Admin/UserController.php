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

    /** Apakah kolom users.status sudah tersedia (migration sudah dijalankan)? */
    private function hasStatusColumn(): bool
    {
        static $has = null;
        if ($has === null) {
            $has = $this->db->fieldExists('status', 'users');
        }

        return $has;
    }

    private function callerRole(): string
    {
        return strtolower((string) session()->get('role'));
    }

    private function callerId(): int
    {
        return (int) session()->get('user_id');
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
                $aktif  = strtolower((string) ($u['status'] ?? 'aktif')) === 'aktif';
                $data[] = [
                    'no' => $no++,
                    'id' => $userId,
                    'name' => esc($displayName),
                    'username' => esc($displayName),
                    'email' => esc($u['email'] ?? '-'),
                    'role' => '<span class="badge bg-dark">' . esc($u['role'] ?? 'user') . '</span>',
                    'status' => $aktif
                        ? '<span class="badge bg-success">Aktif</span>'
                        : '<span class="badge bg-danger">Nonaktif</span>',
                    'aksi' => '
                    <button class="btn btn-sm btn-outline-dark btnEdit" data-id="' . $userId . '"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-dark btnDelete" data-id="' . $userId . '"><i class="bi bi-trash"></i></button>
                '
                ];
            }

            return $this->response->setJSON(['data' => $data]);

        } catch (\Exception $e) {
            return json_error(500, 'Gagal memuat data pengguna.', $e);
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
            'status'   => strtolower(trim((string) ($this->request->getPost('status') ?: 'aktif'))),
        ];

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'role'     => 'required|in_list[user,admin,owner]',
            'password' => 'required|max_length[128]|strong_password',
            'status'   => 'permit_empty|in_list[aktif,nonaktif]',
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
                'max_length' => 'Password maksimal 128 karakter.',
            ],
            'status' => [
                'in_list' => 'Status akun harus aktif atau nonaktif.',
            ],
        ];

        if (!$this->validateData($input, $rules, $messages)) {
            return json_validation_error($this->validator->getErrors());
        }

        // Hanya Owner yang boleh membuat akun dengan role admin/owner.
        if ($input['role'] !== 'user' && $this->callerRole() !== 'owner') {
            return json_error(403, 'Hanya Owner yang dapat memberi role Admin/Owner. Admin hanya boleh membuat akun pelanggan (user).');
        }

        $data = [
            'name'     => $input['name'],
            'email'    => $input['email'],
            'password' => password_hash($input['password'], PASSWORD_DEFAULT),
            'role'     => $input['role'],
        ];
        if ($this->hasStatusColumn()) {
            $data['status'] = $input['status'] ?: 'aktif';
        }

        $newId = $this->userModel->insert($data);

        audit_log('user.tambah', 'users', $newId, null, [
            'name'  => $input['name'],
            'email' => $input['email'],
            'role'  => $input['role'],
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
            return json_error(404, 'Pengguna tidak ditemukan.');
        }

        // Jangan pernah kirim hash password ke klien
        return $this->response->setJSON([
            'id'     => (int) $user['id'],
            'name'   => (string) ($user['name'] ?? ''),
            'email'  => (string) ($user['email'] ?? ''),
            'role'   => (string) ($user['role'] ?? 'user'),
            'status' => (string) ($user['status'] ?? 'aktif'),
        ]);
    }

    // ================= UPDATE =================
    public function update()
    {
        $id = (int) $this->request->getPost('id');
        if ($id <= 0) {
            return json_error(400, 'ID pengguna tidak valid.');
        }

        $existing = $this->userModel->find($id);
        if (!$existing) {
            return json_error(404, 'Pengguna tidak ditemukan.');
        }

        $input = [
            'name'     => trim((string) ($this->request->getPost('name') ?: $this->request->getPost('username') ?: '')),
            'email'    => trim((string) ($this->request->getPost('email') ?: '')),
            'role'     => strtolower(trim((string) ($this->request->getPost('role') ?: ''))),
            'password' => (string) ($this->request->getPost('password') ?? ''),
            'status'   => strtolower(trim((string) ($this->request->getPost('status') ?: ($existing['status'] ?? 'aktif')))),
        ];

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|max_length[100]|is_unique[users.email,id,' . $id . ']',
            'role'     => 'required|in_list[user,admin,owner]',
            'password' => 'permit_empty|max_length[128]|strong_password',
            'status'   => 'permit_empty|in_list[aktif,nonaktif]',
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
                'max_length' => 'Password maksimal 128 karakter.',
            ],
            'status' => [
                'in_list' => 'Status akun harus aktif atau nonaktif.',
            ],
        ];

        // Validasi password hanya bila diisi
        if ($input['password'] === '') {
            unset($rules['password'], $messages['password']);
        }

        if (!$this->validateData($input, $rules, $messages)) {
            return json_validation_error($this->validator->getErrors());
        }

        $existingRole = strtolower((string) ($existing['role'] ?? 'user'));
        $isOwnerCaller = $this->callerRole() === 'owner';
        $isSelf        = $id === $this->callerId();

        // Akun Admin/Owner lain hanya boleh diubah oleh Owner.
        if (in_array($existingRole, ['admin', 'owner'], true) && !$isSelf && !$isOwnerCaller) {
            return json_error(403, 'Hanya Owner yang dapat mengubah akun Admin/Owner lain.');
        }

        // Perubahan role hanya oleh Owner.
        if ($input['role'] !== $existingRole && !$isOwnerCaller) {
            return json_error(403, 'Hanya Owner yang dapat mengubah role akun.');
        }

        // Lindungi role akun Owner agar tidak bisa diturunkan melalui panel admin
        if ($existingRole === 'owner' && $input['role'] !== 'owner') {
            return json_error(403, 'Role akun Owner tidak dapat diubah.');
        }

        // Akun sendiri & akun Owner tidak boleh dinonaktifkan
        if ($input['status'] === 'nonaktif' && ($isSelf || $existingRole === 'owner')) {
            return json_error(403, 'Akun sendiri atau akun Owner tidak dapat dinonaktifkan.');
        }

        $data = [
            'name'  => $input['name'],
            'email' => $input['email'],
            'role'  => $input['role'],
        ];
        if ($this->hasStatusColumn()) {
            $data['status'] = $input['status'] ?: 'aktif';
        }

        // kalau password diisi -> update password
        if ($input['password'] !== '') {
            $data['password']            = password_hash($input['password'], PASSWORD_DEFAULT);
            $data['password_changed_at'] = date('Y-m-d H:i:s');
        }

        $this->userModel->update($id, $data);

        // Mengganti password akun sendiri tidak boleh memutus sesi yang sedang dipakai
        if (isset($data['password_changed_at']) && $isSelf) {
            session()->set('auth_at', time());
        }

        audit_log('user.ubah', 'users', $id, [
            'name'   => $existing['name'] ?? null,
            'email'  => $existing['email'] ?? null,
            'role'   => $existing['role'] ?? null,
            'status' => $existing['status'] ?? null,
        ], [
            'name'            => $data['name'],
            'email'           => $data['email'],
            'role'            => $data['role'],
            'status'          => $data['status'] ?? null,
            'password_diubah' => isset($data['password']),
        ]);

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
            return json_error(400, 'ID pengguna tidak ditemukan');
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return json_error(404, 'Pengguna tidak ditemukan atau telah dihapus');
        }

        $targetRole = strtolower((string) ($user['role'] ?? ''));

        // Mencegah penghapusan akun Owner (minimal satu Owner harus tersisa)
        if ($targetRole === 'owner') {
            return json_error(403, 'Akun Owner tidak dapat dihapus.');
        }

        // Akun Admin hanya boleh dihapus oleh Owner
        if ($targetRole === 'admin' && $this->callerRole() !== 'owner') {
            return json_error(403, 'Hanya Owner yang dapat menghapus akun Admin.');
        }

        // Mencegah admin menghapus akunnya sendiri yang sedang aktif login
        $currentUserId = (php_sapi_name() !== 'cli' && session()->has('user_id')) ? session()->get('user_id') : null;
        if ($currentUserId && $currentUserId == $id) {
            return json_error(400, 'Tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.');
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
                return json_error(500, 'Gagal menghapus pengguna dari database.');
            }

            audit_log('user.hapus', 'users', $id, [
                'name'  => $user['name'] ?? null,
                'email' => $user['email'] ?? null,
                'role'  => $user['role'] ?? null,
            ], null);

            return $this->response->setJSON(['status' => 'success', 'message' => 'Pengguna berhasil dihapus.']);
        } catch (\Throwable $e) {
            $db->transRollback();
            return json_error(500, 'Terjadi kesalahan sistem saat menghapus pengguna.', $e);
        }
    }
}
