<?= $this->extend('layout/dashboard_layout') ?>

<?= $this->section('content') ?>
    <div class="card">
        <div class="card-header">
            <h4>Daftar Mata Kuliah Tersedia</h4>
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
                            <a href="#" class="btn btn-sm btn-primary">Enroll</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?= $this->endSection() ?>