<?= $this->extend('layout/dashboard_layout') ?>

<?= $this->section('content') ?>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Tambah Mata Kuliah Baru</h4>
                </div>
                <div class="card-body">
                    <form action="/admin/courses/create" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="course_id" class="form-label">Kode MK</label>
                            <input type="text" class="form-control" name="course_id" required>
                        </div>
                        <div class="mb-3">
                            <label for="course_name" class="form-label">Nama Mata Kuliah</label>
                            <input type="text" class="form-control" name="course_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="credits" class="form-label">SKS</label>
                            <input type="number" class="form-control" name="credits" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                 <div class="card-header">
                    <h4>Daftar Semua Mata Kuliah</h4>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?= esc($course->course_id) ?></td>
                                <td><?= esc($course->course_name) ?></td>
                                <td><?= esc($course->credits) ?></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="#" class="btn btn-sm btn-danger">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>