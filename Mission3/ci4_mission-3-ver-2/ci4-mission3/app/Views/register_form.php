<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header text-center">
                <h3>Registrasi <?= ucfirst($role) ?></h3>
            </div>
            <div class="card-body">
                <form action="/auth/processRegister" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="role" value="<?= $role ?>">

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>

                    <?php if ($role === 'mahasiswa'): ?>
                    <div class="mb-3">
                        <label for="student_id" class="form-label">NIM (Nomor Induk Mahasiswa)</label>
                        <input type="text" class="form-control" name="student_id" required>
                    </div>
                    <div class="mb-3">
                        <label for="entry_year" class="form-label">Tahun Masuk</label>
                        <input type="number" class="form-control" name="entry_year" min="2000" max="<?= date('Y') ?>" placeholder="Contoh: 2023" required>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">Daftar</button>
                    </div>
                </form>
            </div>
             <div class="card-footer text-center">
                <a href="/">Kembali ke Halaman Utama</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>