<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\KategoriModel;

class ProdukController extends BaseController
{
    protected $produk;
    protected $kategori;
    protected $db;

    public function __construct()
    {
        $this->produk = new ProdukModel();
        $this->kategori = new KategoriModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        return view('admin/produk/index', [
            'title'       => 'Data Produk dan Crosselling',
            'kategori'    => $this->kategori->orderBy('id', 'ASC')->findAll(),
            'semuaProduk' => $this->produk->select('id, nama_produk, tingkatan, harga')->orderBy('nama_produk', 'ASC')->findAll()
        ]);
    }

    public function getData()
    {
        try {
            $kategoriFilter = trim((string) ($this->request->getGet('kategori') ?? ''));
            $sortFilter     = strtolower(trim((string) ($this->request->getGet('sort') ?? 'newest')));

            $builder = $this->produk
                ->select('produk.id as prod_id, produk.id_kategori, produk.nama_produk, produk.harga, produk.stok, produk.tingkatan, produk.kategori_bahan, produk.bahan, produk.sizes, produk.gambar, kategori.nama_kategori')
                ->join('kategori', 'kategori.id = produk.id_kategori', 'left');

            if ($kategoriFilter !== '' && strtolower($kategoriFilter) !== 'all') {
                if (ctype_digit($kategoriFilter)) {
                    $builder->where('produk.id_kategori', (int) $kategoriFilter);
                } else {
                    $builder->where('LOWER(kategori.nama_kategori)', strtolower($kategoriFilter));
                }
            }

            if ($sortFilter === 'price_desc') {
                $builder->orderBy('produk.harga', 'DESC')->orderBy('produk.id', 'DESC');
            } elseif ($sortFilter === 'price_asc') {
                $builder->orderBy('produk.harga', 'ASC')->orderBy('produk.id', 'DESC');
            } else {
                $builder->orderBy('produk.id', 'DESC');
            }

            $dataProduk = $builder->findAll();

            $data = [];
            foreach ($dataProduk as $no => $p) {
                // Badge Tingkatan dengan warna pembeda tegas (Reguler, Premium, Eksklusif)
                $tingkatan = strtolower($p['tingkatan'] ?? 'reguler');
                if ($tingkatan === 'eksklusif') {
                    $badgeTingkatan = '<span class="badge rounded-0 px-2 py-1 text-uppercase sc-badge-tier-eksklusif">Eksklusif</span>';
                } elseif ($tingkatan === 'premium') {
                    $badgeTingkatan = '<span class="badge rounded-0 px-2 py-1 text-uppercase sc-badge-tier-premium">Premium</span>';
                } else {
                    $badgeTingkatan = '<span class="badge rounded-0 px-2 py-1 text-uppercase sc-badge-tier-reguler">Reguler</span>';
                }

                $imgFile = !empty($p['gambar']) ? basename((string) $p['gambar']) : '';
                $imgUrl = !empty($imgFile) && is_file(FCPATH . 'uploads/produk/' . $imgFile)
                    ? base_url('uploads/produk/' . $imgFile)
                    : base_url('assets/img/default.jpg');

                $foto = '<div style="width:48px;height:48px;background:#f0f0f0;overflow:hidden;border:1px solid #111;" class="d-flex align-items-center justify-content-center">
                    <img src="' . esc($imgUrl) . '" alt="' . esc($p['nama_produk']) . '" style="width:100%;height:100%;object-fit:cover;">
                </div>';

                // Badge Kualitas Bahan (Tipis, Sedang, Tebal, Eksklusif)
                $kualitas    = (string) ($p['kategori_bahan'] ?? 'Sedang');
                $kualitasKey = strtolower($kualitas);
                $matClassMap = [
                    'tipis'     => 'sc-badge-mat-tipis',
                    'sedang'    => 'sc-badge-mat-sedang',
                    'tebal'     => 'sc-badge-mat-tebal',
                    'eksklusif' => 'sc-badge-mat-eksklusif',
                ];
                $matClass      = $matClassMap[$kualitasKey] ?? 'sc-badge-mat-sedang';
                $badgeKualitas = '<span class="badge rounded-0 px-2 py-1 me-1 text-uppercase ' . $matClass . '">' . esc($kualitas) . '</span>';

                // Badge Kategori dengan warna berbeda tiap kategori
                $kategoriHtml = '<span class="text-muted small">Tanpa Kategori</span>';
                if (!empty($p['nama_kategori'])) {
                    $katLower = strtolower(trim((string) $p['nama_kategori']));
                    if (str_contains($katLower, 'tshirt') || str_contains($katLower, 't-shirt') || str_contains($katLower, 'kaos')) {
                        $catClass = 'sc-badge-cat-tshirt';
                    } elseif (str_contains($katLower, 'pant') || str_contains($katLower, 'celana') || str_contains($katLower, 'short')) {
                        $catClass = 'sc-badge-cat-pants';
                    } elseif (str_contains($katLower, 'accessor') || str_contains($katLower, 'aksesoris')) {
                        $catClass = 'sc-badge-cat-accessories';
                    } elseif (str_contains($katLower, 'hoodie') || str_contains($katLower, 'jacket') || str_contains($katLower, 'outer')) {
                        $catClass = 'sc-badge-cat-outer';
                    } else {
                        $fallbackPalette = ['sc-badge-cat-extra-1', 'sc-badge-cat-extra-2', 'sc-badge-cat-extra-3'];
                        $catClass = $fallbackPalette[abs(crc32($katLower)) % count($fallbackPalette)];
                    }
                    $kategoriHtml = '<span class="badge rounded-0 px-2 py-1 ' . $catClass . '">' . esc($p['nama_kategori']) . '</span>';
                }

                $prodId = (int) $p['prod_id'];
                $stokInt = (int) $p['stok'];

                $data[] = [
                    'no' => $no + 1,
                    'foto' => $foto,
                    'nama' => '<span class="fw-bold text-dark">' . esc($p['nama_produk']) . '</span>',
                    'kategori' => $kategoriHtml,
                    'tingkatan' => $badgeTingkatan,
                    'bahan' => $badgeKualitas . (!empty($p['bahan']) ? '<span class="small font-monospace">' . esc($p['bahan']) . '</span>' : '<span class="text-muted small">-</span>'),
                    'harga' => '<span class="fw-bold">Rp ' . number_format($p['harga'], 0, ',', '.') . '</span>',
                    'stok' => $stokInt > 0 
                        ? '<span class="badge bg-light text-dark border rounded-0">' . $stokInt . '</span>' 
                        : '<span class="badge bg-danger rounded-0">Habis</span>',
                    'aksi' => '
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-dark btnBundle" data-id="' . $prodId . '" title="Atur Bundle">
                                <i class="bi bi-box-seam"></i>
                            </button>
                            <button class="btn btn-dark btnEdit" data-id="' . $prodId . '" title="Edit Produk">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-outline-danger btnDelete" data-id="' . $prodId . '" title="Hapus Produk">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    ',
                    'raw_tingkatan'   => strtolower($p['tingkatan'] ?? 'reguler'),
                    'raw_harga'       => (int) $p['harga'],
                    'raw_kategori_id' => (int) ($p['id_kategori'] ?? 0),
                    'raw_kategori'    => (string) ($p['nama_kategori'] ?? ''),
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 500, 'msg' => safe_error_message($e)])->setStatusCode(500);
        }
    }

    /**
     * Rapikan daftar ukuran ("s, m,,XL" -> "S,M,XL"): huruf besar, tanpa duplikat, hanya karakter wajar.
     */
    private function normalizeSizes(string $raw): string
    {
        $sizes = [];
        foreach (explode(',', $raw) as $size) {
            $size = strtoupper(trim($size));
            if ($size !== '' && preg_match('/^[A-Z0-9][A-Z0-9 \-\/]{0,11}$/', $size) === 1) {
                $sizes[$size] = true;
            }
        }

        return $sizes === [] ? 'S,M,L,XL' : implode(',', array_keys($sizes));
    }

    public function getAllList()
    {
        $data = $this->produk->select('id, nama_produk, harga, gambar')->findAll();
        return $this->response->setJSON($data);
    }

    public function saveBundle()
    {
        $mainProductId = $this->request->getPost('main_product_id');
        $bundleIds = $this->request->getPost('bundle_ids'); // Array ID produk pasangan

        $mainProductId = (int) $mainProductId;
        if ($mainProductId <= 0 || !$this->produk->find($mainProductId)) {
            return json_error(422, 'Pilih produk utama terlebih dahulu.');
        }

        // Hanya ID produk yang benar-benar ada, unik, dan bukan produk utama itu sendiri
        $bundleIds = array_values(array_unique(array_filter(
            array_map('intval', is_array($bundleIds) ? $bundleIds : []),
            static fn (int $id) => $id > 0
        )));
        $bundleIds = array_values(array_filter($bundleIds, fn (int $id) => $id !== $mainProductId));
        if ($bundleIds !== []) {
            $existingIds = array_map('intval', array_column(
                $this->db->table('produk')->select('id')->whereIn('id', $bundleIds)->get()->getResultArray(),
                'id'
            ));
            if (count($existingIds) !== count($bundleIds)) {
                return json_error(422, 'Salah satu produk pendamping tidak ditemukan.');
            }
        }

        // Validasi seluruh file gambar bundle sebelum menghapus relasi lama
        if (!empty($bundleIds) && is_array($bundleIds)) {
            $bundleUploadRules = [];
            foreach ($bundleIds as $bId) {
                if ($bId == $mainProductId) {
                    continue;
                }
                $field = "bundle_image_$bId";
                $uploadedFile = $this->request->getFile($field);
                if ($uploadedFile && $uploadedFile->getError() !== UPLOAD_ERR_NO_FILE) {
                    $bundleUploadRules[$field] = [
                        'rules'  => "is_image[$field]|mime_in[$field,image/jpg,image/jpeg,image/png,image/webp]|ext_in[$field,jpg,jpeg,png,webp]|max_size[$field,2048]",
                        'errors' => [
                            'is_image' => 'File gambar bundle harus berupa gambar.',
                            'mime_in'  => 'Format gambar bundle harus JPG, JPEG, PNG, atau WEBP.',
                            'ext_in'   => 'Ekstensi file gambar bundle harus jpg, jpeg, png, atau webp.',
                            'max_size' => 'Ukuran gambar bundle maksimal 2MB.',
                        ],
                    ];
                }
            }

            if (!empty($bundleUploadRules) && !$this->validate($bundleUploadRules)) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => implode(' ', $this->validator->getErrors()),
                ])->setStatusCode(400);
            }
        }

        $this->db->transStart();
        $obsoleteFiles = []; // berkas lama dihapus SETELAH transaksi berhasil (rollback tidak boleh meninggalkan DB yang menunjuk berkas hilang)
        $newFiles      = [];

        // 1. Mapping gambar lama agar tidak hilang jika tidak diganti
        $oldBundles = $this->db->table('produk_bundle')
            ->where('main_product_id', $mainProductId)
            ->get()->getResultArray();

        $oldImagesMap = [];
        foreach ($oldBundles as $ob) {
            $oldImagesMap[$ob['bundle_product_id']] = $ob['bundle_image'];
        }

        // 2. Hapus relasi lama untuk produk utama ini
        $this->db->table('produk_bundle')->where('main_product_id', $mainProductId)->delete();

        // 3. Insert Relasi Baru dengan Harga Dinamis
        if (!empty($bundleIds) && is_array($bundleIds)) {
            foreach ($bundleIds as $bId) {
                if ($bId == $mainProductId)
                    continue;

                // Harga bundle selalu dihitung dari harga produk (+ diskon aktif); hanya keterangan & gambar yang disimpan
                $keterangan = mb_substr(trim((string) $this->request->getPost("keterangan_bundle_$bId")), 0, 500);

                $dataInsert = [
                    'main_product_id' => $mainProductId,
                    'bundle_product_id' => $bId,
                    'keterangan_bundle' => $keterangan,
                    'bundle_image' => $oldImagesMap[$bId] ?? null
                ];

                // Proses Upload Gambar Bundle Khusus
                $file = $this->request->getFile("bundle_image_$bId");
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $path = FCPATH . 'uploads/bundle/';

                    try {
                        $newName = secure_store_image($file, $path);
                    } catch (\RuntimeException $e) {
                        $this->db->transRollback();
                        foreach ($newFiles as $nf) {
                            safe_delete_upload($path, $nf);
                        }
                        return json_error(422, 'Gambar bundle tidak valid atau gagal diproses. Pastikan format JPG/PNG/WEBP yang benar.', $e);
                    }

                    $newFiles[] = $newName;
                    if (!empty($oldImagesMap[$bId])) {
                        $obsoleteFiles[] = (string) $oldImagesMap[$bId];
                    }
                    $dataInsert['bundle_image'] = $newName;
                }

                $this->db->table('produk_bundle')->insert($dataInsert);
            }
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            foreach ($newFiles as $nf) {
                safe_delete_upload(FCPATH . 'uploads/bundle/', $nf);
            }
            return json_error(500, 'Gagal memperbarui bundle.');
        }

        foreach (array_unique($obsoleteFiles) as $oldBundleImg) {
            $this->deleteBundleImageIfUnused(FCPATH . 'uploads/bundle/', $oldBundleImg);
        }

        audit_log('produk.bundle_simpan', 'produk_bundle', $mainProductId, null, [
            'bundle_ids' => $bundleIds,
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Konfigurasi Bundle & Harga berhasil disimpan!']);
    }

    public function getExistingBundles($id)
    {
        $data = $this->db->table('produk_bundle')
            ->select('produk_bundle.*, produk.nama_produk, produk.harga as harga_asli')
            ->join('produk', 'produk.id = produk_bundle.bundle_product_id')
            ->where('main_product_id', $id)
            ->get()->getResultArray();

        return $this->response->setJSON($data);
    }

    // ================= CRUD PRODUK UTAMA =================

    public function store()
    {
        if (!$this->validate($this->produkRules(false))) {
            return json_validation_error($this->validator->getErrors());
        }

        $path = FCPATH . 'uploads/produk/';
        $saved = [];

        try {
            // 1. Gambar Utama, 2. Foto Tampak Belakang, 3. Foto Detail/Bahan (re-encode & nama acak)
            $namaGambar  = $this->storeProdukImage('gambar', $path, $saved);
            $namaBelakang = $this->storeProdukImage('foto_belakang', $path, $saved);
            $namaDetail  = $this->storeProdukImage('foto_detail', $path, $saved);
        } catch (\RuntimeException $e) {
            foreach ($saved as $savedName) {
                safe_delete_upload($path, $savedName);
            }
            return json_error(422, 'Gambar produk tidak valid atau gagal diproses. Pastikan format JPG/PNG/WEBP yang benar.', $e);
        }

        // Otomatisasi ukuran: jika kategori Accessories, set mutlak ke 'ALL SIZE'
        $idKategori = (int) $this->request->getPost('id_kategori');
        $kategoriRow = $this->db->table('kategori')->where('id', $idKategori)->get()->getRowArray();
        $isAccessories = ($kategoriRow && stripos($kategoriRow['nama_kategori'], 'accessories') !== false);
        $finalSizes = $isAccessories ? 'ALL SIZE' : $this->normalizeSizes((string) $this->request->getPost('sizes'));

        $newId = $this->produk->insert([
            'nama_produk'   => trim($this->request->getPost('nama_produk')),
            'harga'         => (int) $this->request->getPost('harga'),
            'stok'          => (int) $this->request->getPost('stok'),
            'id_kategori'   => $idKategori,
            'kategori_bahan' => $this->request->getPost('kategori_bahan') ?: 'Sedang',
            'tingkatan'      => $this->request->getPost('tingkatan') ?: 'reguler',
            'bahan'          => trim($this->request->getPost('bahan') ?? ''),
            'sizes'          => $finalSizes,
            'gambar'         => $namaGambar,
            'foto_belakang'  => $namaBelakang,
            'foto_detail'    => $namaDetail,
            'deskripsi'      => trim($this->request->getPost('deskripsi') ?? '')
        ]);

        audit_log('produk.tambah', 'produk', $newId, null, [
            'nama_produk' => trim($this->request->getPost('nama_produk')),
            'harga'       => (int) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Produk baru berhasil ditambahkan']);
    }

    public function edit($id)
    {
        $data = $this->produk->find($id);
        if (!$data) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Produk tidak ditemukan'])->setStatusCode(404);
        }
        return $this->response->setJSON($data);
    }

    public function update()
    {
        if (!$this->validate($this->produkRules(true))) {
            return json_validation_error($this->validator->getErrors());
        }

        $id = $this->request->getPost('id');
        $produkLama = $this->produk->find($id);
        if (!$produkLama) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Produk tidak ditemukan'])->setStatusCode(404);
        }

        $idKategori = (int) $this->request->getPost('id_kategori');
        $kategoriRow = $this->db->table('kategori')->where('id', $idKategori)->get()->getRowArray();
        $isAccessories = ($kategoriRow && stripos($kategoriRow['nama_kategori'], 'accessories') !== false);
        $finalSizes = $isAccessories ? 'ALL SIZE' : $this->normalizeSizes((string) $this->request->getPost('sizes'));

        $data = [
            'nama_produk' => trim($this->request->getPost('nama_produk')),
            'harga'       => (int) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
            'id_kategori' => $idKategori,
            'kategori_bahan' => $this->request->getPost('kategori_bahan') ?: 'Sedang',
            'tingkatan'      => $this->request->getPost('tingkatan') ?: 'reguler',
            'bahan'          => trim($this->request->getPost('bahan') ?? ''),
            'sizes'          => $finalSizes,
            'deskripsi'      => trim($this->request->getPost('deskripsi') ?? '')
        ];

        $path = FCPATH . 'uploads/produk/';
        $saved = [];
        $obsolete = [];

        try {
            foreach (['gambar', 'foto_belakang', 'foto_detail'] as $imgField) {
                $newName = $this->storeProdukImage($imgField, $path, $saved);
                if ($newName !== null) {
                    if (!empty($produkLama[$imgField])) {
                        $obsolete[] = (string) $produkLama[$imgField];
                    }
                    $data[$imgField] = $newName;
                }
            }
        } catch (\RuntimeException $e) {
            foreach ($saved as $savedName) {
                safe_delete_upload($path, $savedName);
            }
            return json_error(422, 'Gambar produk tidak valid atau gagal diproses. Pastikan format JPG/PNG/WEBP yang benar.', $e);
        }

        // Stok diubah sebagai SELISIH terhadap stok saat form dibuka, bukan ditimpa: checkout yang terjadi
        // saat admin mengedit tidak ikut terhapus (lost update). Tanpa `stok_awal`, perilaku lama (nilai mutlak).
        $stokBaru = $data['stok'];
        $stokAwalInput = $this->request->getPost('stok_awal');
        unset($data['stok']);

        $this->db->transStart();
        $this->produk->update($id, $data);
        if ($stokAwalInput !== null && $stokAwalInput !== '' && ctype_digit((string) $stokAwalInput)) {
            $this->db->query('UPDATE produk SET stok = GREATEST(0, stok + ?) WHERE id = ?', [$stokBaru - (int) $stokAwalInput, $id]);
        } else {
            $this->db->query('UPDATE produk SET stok = ? WHERE id = ?', [$stokBaru, $id]);
        }
        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            foreach ($saved as $savedName) {
                safe_delete_upload($path, $savedName);
            }
            return json_error(500, 'Gagal memperbarui produk.');
        }

        // Berkas lama dihapus HANYA setelah DB terupdate dan dipastikan tidak dipakai produk/kolom lain
        foreach (array_unique($obsolete) as $oldFile) {
            $this->deleteProdukImageIfUnused($path, $oldFile);
        }
        $data['stok'] = $stokBaru;

        audit_log('produk.ubah', 'produk', $id, [
            'nama_produk' => $produkLama['nama_produk'] ?? null,
            'harga'       => $produkLama['harga'] ?? null,
            'stok'        => $produkLama['stok'] ?? null,
        ], [
            'nama_produk' => $data['nama_produk'],
            'harga'       => $data['harga'],
            'stok'        => $data['stok'],
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Data produk berhasil diperbarui']);
    }

    public function delete($idParam = null)
    {
        $id = $this->request->getPost('id') ?? $idParam;
        if (empty($id)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ID produk tidak disertakan'])->setStatusCode(400);
        }

        $produk = $this->produk->find($id);
        if (!$produk) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Produk tidak ditemukan atau telah dihapus'])->setStatusCode(404);
        }

        // Produk yang sudah pernah dipesan adalah bagian dari riwayat pesanan/keuangan: tidak boleh dihapus (F-15).
        $pernahDipesan = $this->db->table('pesanan_detail')
            ->groupStart()
                ->where('produk_id', (int) $id)
                ->orLike('bundle_components', '"produk_id":' . (int) $id . ',', 'both', null, false)
                ->orLike('bundle_components', '"produk_id":' . (int) $id . '}', 'both', null, false)
            ->groupEnd()
            ->countAllResults() > 0;
        if ($pernahDipesan) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Produk ini sudah pernah dipesan sehingga tidak dapat dihapus. Ubah stoknya menjadi 0 agar tidak lagi dijual.'
            ])->setStatusCode(409);
        }

        try {
            $this->db->transStart();

            // 1. Kumpulkan daftar gambar produk untuk dibersihkan SETELAH transaksi berhasil
            $produkImagesToCleanup = [];
            foreach (['gambar', 'foto_belakang', 'foto_detail', 'gambar2', 'gambar3', 'gambar4', 'gambar5'] as $imgCol) {
                if (!empty($produk[$imgCol])) {
                    $produkImagesToCleanup[] = (string) $produk[$imgCol];
                }
            }

            // 2. Gambar bundle terkait
            $relatedBundles = $this->db->table('produk_bundle')
                ->groupStart()
                    ->where('main_product_id', $id)
                    ->orWhere('bundle_product_id', $id)
                ->groupEnd()
                ->get()->getResultArray();

            $bundleImagesToCleanup = [];
            foreach ($relatedBundles as $rb) {
                if (!empty($rb['bundle_image'])) {
                    $bundleImagesToCleanup[] = (string) $rb['bundle_image'];
                }
            }

            // 3. Bersihkan record relasi foreign key dari tabel-tabel anak
            // a. Relasi Bundle
            $this->db->table('produk_bundle')
                ->groupStart()
                    ->where('main_product_id', $id)
                    ->orWhere('bundle_product_id', $id)
                ->groupEnd()
                ->delete();

            // b. Relasi Diskon Promo (foreign key: fk_dp_produk)
            if ($this->db->tableExists('diskon_produk')) {
                $this->db->table('diskon_produk')->where('produk_id', $id)->delete();
            }

            // c. Relasi Ulasan Produk (foreign key: ulasan_ibfk_2)
            if ($this->db->tableExists('ulasan')) {
                $this->db->table('ulasan')->where('produk_id', $id)->delete();
            }

            // d. Relasi Upselling Produk
            if ($this->db->tableExists('produk_upsell')) {
                $this->db->table('produk_upsell')
                    ->groupStart()
                        ->where('produk_id_asal', $id)
                        ->orWhere('produk_id_tujuan', $id)
                    ->groupEnd()
                    ->delete();
            }

            // e. Relasi Keranjang / Keranjang Item (jika ada)
            if ($this->db->tableExists('item_keranjang')) {
                $this->db->table('item_keranjang')->where('produk_id', $id)->delete();
            }

            // f. Relasi Produk Terkait
            if ($this->db->tableExists('produk_terkait')) {
                $this->db->table('produk_terkait')
                    ->groupStart()
                        ->where('produk_id', $id)
                        ->orWhere('produk_terkait_id', $id)
                    ->groupEnd()
                    ->delete();
            }

            // g. Relasi Stok Produk
            if ($this->db->tableExists('stok_produk')) {
                $this->db->table('stok_produk')->where('produk_id', $id)->delete();
            }

            // 4. Hapus Record Utama Produk
            $this->produk->delete($id);

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Gagal menghapus produk karena kendala integritas database.'
                ])->setStatusCode(500);
            }

            // Hapus file fisik setelah transaksi DB sukses dan dipastikan tidak dipakai record lain
            foreach (array_unique($produkImagesToCleanup) as $imgFile) {
                $this->deleteProdukImageIfUnused(FCPATH . 'uploads/produk/', $imgFile);
            }
            foreach (array_unique($bundleImagesToCleanup) as $bundleImg) {
                $this->deleteBundleImageIfUnused(FCPATH . 'uploads/bundle/', $bundleImg);
            }

            audit_log('produk.hapus', 'produk', $id, [
                'nama_produk' => $produk['nama_produk'] ?? null,
                'harga'       => $produk['harga'] ?? null,
                'stok'        => $produk['stok'] ?? null,
            ], null);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Produk dan seluruh data terkait berhasil dihapus.'
            ]);
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return $this->response->setJSON([
                'status' => 'error',
                'message' => safe_error_message($e)
            ])->setStatusCode(500);
        }
    }

    /**
     * Menyimpan satu field gambar produk secara aman (re-encode + nama acak).
     *
     * @param list<string> $saved daftar nama file baru (untuk rollback bila field berikutnya gagal)
     * @throws \RuntimeException
     */
    private function storeProdukImage(string $field, string $path, array &$saved): ?string
    {
        $file = $this->request->getFile($field);
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $name    = secure_store_image($file, $path);
        $saved[] = $name;

        return $name;
    }

    /**
     * Hapus gambar produk lama hanya bila bukan placeholder default dan tidak lagi
     * direferensikan oleh produk atau kolom foto lain di database.
     */
    private function deleteProdukImageIfUnused(string $path, ?string $filename): void
    {
        $clean = basename(trim((string) $filename));
        if ($clean === '' || in_array(strtolower($clean), ['default.png', 'default.jpg', 'default.webp'], true)) {
            return;
        }

        $fields = array_intersect(
            ['gambar', 'foto_belakang', 'foto_detail', 'gambar2', 'gambar3', 'gambar4', 'gambar5'],
            $this->db->getFieldNames('produk')
        );

        if (!empty($fields)) {
            $builder = $this->db->table('produk')->groupStart();
            foreach ($fields as $i => $col) {
                if ($i === 0) {
                    $builder->where($col, $clean);
                } else {
                    $builder->orWhere($col, $clean);
                }
            }
            $builder->groupEnd();

            if ($builder->countAllResults() > 0) {
                return;
            }
        }

        safe_delete_upload($path, $clean);
    }

    /**
     * Hapus gambar bundle lama hanya bila tidak lagi dipakai oleh relasi bundle lain.
     */
    private function deleteBundleImageIfUnused(string $path, ?string $filename, ?int $excludeMainProductId = null): void
    {
        $clean = basename(trim((string) $filename));
        if ($clean === '' || in_array(strtolower($clean), ['default.png', 'default.jpg', 'default.webp'], true)) {
            return;
        }

        if ($this->db->tableExists('produk_bundle')) {
            $builder = $this->db->table('produk_bundle')->where('bundle_image', $clean);
            if ($excludeMainProductId !== null) {
                $builder->where('main_product_id !=', $excludeMainProductId);
            }
            if ($builder->countAllResults() > 0) {
                return;
            }
        }

        safe_delete_upload($path, $clean);
    }

    private function produkRules($isUpdate = false)
    {
        $rules = [
            'nama_produk' => [
                'rules' => 'required|min_length[3]|max_length[150]',
                'errors' => [
                    'required' => 'Nama produk wajib diisi.',
                    'min_length' => 'Nama produk minimal 3 karakter.',
                    'max_length' => 'Nama produk maksimal 150 karakter.'
                ]
            ],
            'harga' => [
                'rules' => 'required|is_natural_no_zero|less_than_equal_to[100000000]',
                'errors' => [
                    'required' => 'Harga produk wajib diisi.',
                    'is_natural_no_zero' => 'Harga harus berupa bilangan bulat lebih besar dari 0.',
                    'less_than_equal_to' => 'Harga maksimal Rp100.000.000.'
                ]
            ],
            'stok' => [
                'rules' => 'required|is_natural|less_than_equal_to[100000]',
                'errors' => [
                    'required' => 'Stok produk wajib diisi.',
                    'is_natural' => 'Stok harus berupa bilangan bulat 0 atau lebih.',
                    'less_than_equal_to' => 'Stok maksimal 100.000.'
                ]
            ],
            'id_kategori' => [
                'rules' => 'required|is_natural_no_zero|is_not_unique[kategori.id]',
                'errors' => [
                    'required' => 'Kategori produk wajib dipilih.',
                    'is_natural_no_zero' => 'Pilihan kategori tidak valid.',
                    'is_not_unique' => 'Kategori tidak ditemukan.'
                ]
            ],
            'tingkatan' => [
                'rules' => 'required|in_list[reguler,premium,eksklusif]',
                'errors' => [
                    'required' => 'Tingkatan produk wajib dipilih.',
                    'in_list' => 'Tingkatan produk harus Reguler, Premium, atau Eksklusif.'
                ]
            ],
            'kategori_bahan' => [
                'rules' => 'required|in_list[Tipis,Sedang,Tebal,Eksklusif]',
                'errors' => [
                    'required' => 'Kualitas bahan wajib dipilih.',
                    'in_list' => 'Kualitas bahan harus Tipis, Sedang, Tebal, atau Eksklusif.'
                ]
            ],
            'bahan' => [
                'rules' => 'permit_empty|string|max_length[150]',
                'errors' => [
                    'max_length' => 'Keterangan bahan maksimal 150 karakter.'
                ]
            ],
            'sizes' => [
                'rules' => 'permit_empty|string|max_length[50]',
            ],
        ];

        if (!$isUpdate) {
            $rules['gambar'] = [
                'rules' => 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]|ext_in[gambar,jpg,jpeg,png,webp]|max_size[gambar,2048]',
                'errors' => [
                    'uploaded' => 'Gambar utama produk wajib diunggah.',
                    'is_image' => 'File yang diunggah harus berupa gambar.',
                    'mime_in' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                    'max_size' => 'Ukuran gambar maksimal 2MB.'
                ]
            ];
        } else {
            $rules['gambar'] = [
                'rules' => 'permit_empty|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]|ext_in[gambar,jpg,jpeg,png,webp]|max_size[gambar,2048]',
                'errors' => [
                    'is_image' => 'File yang diunggah harus berupa gambar.',
                    'mime_in' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                    'max_size' => 'Ukuran gambar maksimal 2MB.'
                ]
            ];
        }

        $rules['foto_belakang'] = [
            'rules' => 'permit_empty|is_image[foto_belakang]|mime_in[foto_belakang,image/jpg,image/jpeg,image/png,image/webp]|ext_in[foto_belakang,jpg,jpeg,png,webp]|max_size[foto_belakang,2048]',
            'errors' => [
                'is_image' => 'File foto tampak belakang harus berupa gambar.',
                'mime_in' => 'Format foto tampak belakang harus JPG, JPEG, PNG, atau WEBP.',
                'max_size' => 'Ukuran foto tampak belakang maksimal 2MB.'
            ]
        ];

        $rules['foto_detail'] = [
            'rules' => 'permit_empty|is_image[foto_detail]|mime_in[foto_detail,image/jpg,image/jpeg,image/png,image/webp]|ext_in[foto_detail,jpg,jpeg,png,webp]|max_size[foto_detail,2048]',
            'errors' => [
                'is_image' => 'File foto detail harus berupa gambar.',
                'mime_in' => 'Format foto detail harus JPG, JPEG, PNG, atau WEBP.',
                'max_size' => 'Ukuran foto detail maksimal 2MB.'
            ]
        ];

        return $rules;
    }
}