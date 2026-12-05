<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<div class="d-flex justify-content-between mb-3">
    <button class="btn btn-dark" id="btnTambah">
        <i class="bi bi-plus-circle"></i> Tambah Pengguna
    </button>
</div>

<table id="tableUser" class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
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
                <div class="modal-body">

                    <input type="hidden" name="id" id="idUser">
                    <div class="mb-2">
                        <label>Email</label>
                        <input type="email" name="email" id="email" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Password</label>
                        <input type="password" name="password" id="password" class="form-control">
                        <small class="text-muted">Kosongkan jika tidak diubah</small>
                    </div>

                    <div class="mb-2">
                        <label>Role</label>
                        <select name="role" id="role" class="form-control">
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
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
        $('#modalUser').modal('show');

    });

    // ================= SIMPAN =================
    $('#formUser').submit(function (e) {
        e.preventDefault();

        let id = $('#idUser').val();
        let url = id == '' ?
            "<?= base_url('admin/user/store') ?>" :
            "<?= base_url('admin/user/update') ?>";

        $.ajax({
            url: url,
            type: "POST",
            data: $(this).serialize(),
            success: function () {

                $('#modalUser').modal('hide');
                table.ajax.reload();

            }
        });
    });

    // ================= EDIT =================
    $('#tableUser').on('click', '.btnEdit', function () {

        let id = $(this).data('id');

        $.get("<?= base_url('admin/user/edit') ?>/" + id, function (data) {

            $('#idUser').val(data.id);
            $('#username').val(data.username);
            $('#email').val(data.email);
            $('#role').val(data.role);
            $('#password').val('');

            $('#modalUser').modal('show');

        });
    });

    // ================= DELETE =================
    $('#tableUser').on('click', '.btnDelete', function () {

        let id = $(this).data('id');

        if (confirm('Yakin hapus user?')) {

            $.post("<?= base_url('admin/user/delete') ?>", {
                id: id
            }, function () {
                table.ajax.reload();
            });

        }

    });
</script>

<?= $this->endSection() ?>