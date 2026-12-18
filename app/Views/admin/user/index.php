<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" integrity="sha384-5oFfLntNy8kuC2TaebWZbaHTqdh3Q+7PwYbB490gupK0YtTAB7mBJGv4bQl9g9rK" crossorigin="anonymous">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous">

<div class="d-flex justify-content-between mb-3">
    <button class="btn btn-dark" id="btnTambah">
        <i class="bi bi-plus-circle"></i> Tambah Pengguna
    </button>
</div>

<table id="tableUser" class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th width="120">Aksi</th>
        </tr>
    </thead>
</table>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="modalUser">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Form Pengguna</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="formUser">
                <?= csrf_field() ?>
                <div class="modal-body">

                    <div id="userErrorBox" class="alert alert-danger d-none py-2 px-3 small"></div>
                    <input type="hidden" name="id" id="idUser">
                    <div class="mb-2">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Nama Lengkap" required>
                    </div>

                    <div class="mb-2">
                        <label>Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Password</label>
                        <input type="password" name="password" id="password" class="form-control" minlength="8" autocomplete="new-password">
                        <small id="passwordHelp" class="text-muted">Minimal 8 karakter</small>
                    </div>

                    <div class="mb-2">
                        <label>Role</label>
                        <select name="role" id="role" class="form-control">
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                            <option value="owner">Owner</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label>Status Akun</label>
                        <select name="status" id="status" class="form-control">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif (tidak dapat login)</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-dark" type="submit">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>
<script>
    let table = $('#tableUser').DataTable({
        ajax: "<?= base_url('admin/user/getData') ?>",
        columns: [{
            data: 'no'
        },
        {
            data: 'name'
        },
        {
            data: 'email'
        },
        {
            data: 'role'
        },
        {
            data: 'status'
        },
        {
            data: 'aksi'
        }
        ]
    });

    // ================= TAMBAH =================
    $('#btnTambah').click(function () {

        $('#formUser')[0].reset();
        $('#idUser').val('');
        $('#userErrorBox').addClass('d-none').text('');
        $('#password').prop('required', true);
        $('#passwordHelp').text('Wajib diisi (minimal 8 karakter, bukan password umum)');
        $('#modalUser').modal('show');

    });

    // ================= SIMPAN =================
    $('#formUser').submit(function (e) {
        e.preventDefault();
        $('#userErrorBox').addClass('d-none').text('');

        let id = $('#idUser').val();
        let url = id == '' ?
            "<?= base_url('admin/user/store') ?>" :
            "<?= base_url('admin/user/update') ?>";

        $.ajax({
            url: url,
            type: "POST",
            dataType: "json",
            data: $(this).serialize(),
            success: function (res) {
                if (res && res.status === 'error') {
                    $('#userErrorBox').removeClass('d-none').text(res.message || 'Gagal menyimpan data pengguna.');
                    return;
                }
                $('#modalUser').modal('hide');
                table.ajax.reload();
            },
            error: function (xhr) {
                let errMsg = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Gagal menyimpan data pengguna (' + xhr.status + ')';
                $('#userErrorBox').removeClass('d-none').text(errMsg);
            }
        });
    });

    // ================= EDIT =================
    $('#tableUser').on('click', '.btnEdit', function () {

        let id = $(this).data('id');
        $('#userErrorBox').addClass('d-none').text('');

        $.get("<?= base_url('admin/user/edit') ?>/" + id, function (data) {

            $('#idUser').val(data.id);
            $('#name').val(data.name || '');
            $('#email').val(data.email || '');
            $('#role').val(data.role || 'user');
            $('#status').val(data.status || 'aktif');
            $('#password').val('').prop('required', false);
            $('#passwordHelp').text('Kosongkan jika tidak diubah (minimal 8 karakter)');

            $('#modalUser').modal('show');

        }).fail(function (xhr) {
            let errMsg = xhr.responseJSON && xhr.responseJSON.message
                ? xhr.responseJSON.message
                : 'Gagal mengambil data pengguna.';
            alert(errMsg);
        });
    });

    // ================= DELETE =================
    $('#tableUser').on('click', '.btnDelete', function () {
        let btn = $(this);
        let id = btn.data('id');
        if (!id) return;

        if (confirm('Yakin ingin menghapus user ini?')) {
            btn.prop('disabled', true);
            $.ajax({
                url: "<?= base_url('admin/user/delete') ?>",
                type: "POST",
                data: {
                    id: id,
                    '<?= csrf_token() ?>': $('meta[name="csrf-token"]').attr('content') || getCsrfCookie()
                },
                success: function (res) {
                    if (res.status === 'success' || res.status === 'deleted') {
                        alert(res.message || 'User berhasil dihapus.');
                        table.ajax.reload();
                    } else {
                        alert(res.message || 'Gagal menghapus user.');
                    }
                },
                error: function (xhr) {
                    let errMsg = xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message
                        : 'Gagal menghapus user (' + xhr.status + ': ' + xhr.statusText + ')';
                    alert(errMsg);
                },
                complete: function () {
                    btn.prop('disabled', false);
                }
            });
        }
    });
</script>

<?= $this->endSection() ?>