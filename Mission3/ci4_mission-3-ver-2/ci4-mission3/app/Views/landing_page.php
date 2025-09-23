<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header text-center bg-primary text-white">
                <h3>Selamat Datang di Sistem Akademik</h3>
            </div>
            <div class="card-body text-center">
                <p>Silakan pilih aksi yang ingin Anda lakukan:</p>
                <div class="d-grid gap-2">
                    <a href="/login/admin" class="btn btn-primary">Login sebagai Admin</a>
                    <a href="/login/mahasiswa" class="btn btn-info text-white">Login sebagai Mahasiswa</a>
                    <hr>
                    <a href="/register/admin" class="btn btn-outline-success">Tambah Admin Baru</a>
                    <a href="/register/mahasiswa" class="btn btn-outline-warning">Daftar sebagai Mahasiswa</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>