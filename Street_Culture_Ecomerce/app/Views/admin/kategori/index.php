<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<h3>Data Kategori</h3>

<a href="<?= base_url('admin/kategori/create') ?>" class="btn btn-dark mb-3">Tambah Kategori</a>

<table id="tableKategori" class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
</table>

<?= $this->endSection() ?>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    $('#tableKategori').DataTable({
        processing: true,
        serverSide: false, // bisa true kalau data besar
        ajax: "<?= base_url('admin/kategori/getData') ?>",
        columns: [{
                data: 'no'
            },
            {
                data: 'nama_kategori'
            },
            {
                data: 'deskripsi'
            },
            {
                data: 'aksi'
            }
        ]
    });
});
</script>