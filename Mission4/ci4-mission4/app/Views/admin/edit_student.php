<?= $this->extend('layout/dashboard_layout') ?>

<?= $this->section('content') ?>
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Data Mahasiswa: <?= esc($student->full_name) ?></h4>
                </div>
                <div class="card-body">
                    <form action="/admin/students/update/<?= esc($student->student_id) ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="user_id" value="<?= esc($student->user_id) ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="full_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="full_name" value="<?= esc($student->full_name) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" value="<?= esc($student->username) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="student_id" class="form-label">NIM</label>
                                <input type="text" class="form-control" name="student_id" value="<?= esc($student->student_id) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="entry_year" class="form-label">Tahun Masuk</label>
                                <input type="number" class="form-control" name="entry_year" value="<?= esc($student->entry_year) ?>" required>
                            </div>
                        </div>
                        
                        <hr>
                        <p class="text-muted">Reset Password</p>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" name="password" placeholder="Isi hanya jika ingin mengubah password">
                            <small class="form-text text-muted">Kosongkan field ini jika Anda tidak ingin mengubah password mahasiswa.</small>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="/admin/students" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>