<?= $this->extend('layout/dashboard_layout') ?>

<?= $this->section('content') ?>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Daftar Semua Mahasiswa</h4>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="fas fa-plus"></i> Tambah Mahasiswa Baru
            </button>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Tahun Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="students-table-body">
                    </tbody>
            </table>
        </div>
    </div>

<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStudentModalLabel">Form Tambah Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/admin/students/create" method="post">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="student_id" class="form-label">NIM</label>
                        <input type="text" class="form-control" name="student_id" required>
                    </div>
                     <div class="mb-3">
                        <label for="entry_year" class="form-label">Tahun Masuk</label>
                        <input type="number" class="form-control" name="entry_year" min="2000" max="<?= date('Y') ?>" required>
                    </div>
                    <hr>
                    <p class="text-muted">Buat Akun Login untuk Mahasiswa:</p>
                     <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let studentsData = <?= isset($students) ? json_encode($students) : '[]' ?>;

    function renderStudentsTable(students) {
        const tableBody = document.querySelector('#students-table-body');
        tableBody.innerHTML = '';
        students.forEach(student => {
            const row = document.createElement('tr');
            row.id = `student-row-${student.user_id}`;
            row.innerHTML = `
                <td>${student.student_id}</td>
                <td>${student.full_name}</td>
                <td>${student.entry_year}</td>
                <td>
                    <a href="/admin/students/edit/${student.student_id}" class="btn btn-sm btn-warning">Edit</a>
                    <button type="button" class="btn btn-sm btn-danger" 
                            data-bs-toggle="modal" 
                            data-bs-target="#confirmDeleteModal"
                            data-delete-url="/admin/students/delete/${student.user_id}"
                            data-item-name="${student.full_name}"
                            data-item-details="NIM: ${student.student_id}">
                        Hapus
                    </button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    }

    renderStudentsTable(studentsData);

});
</script>
<?= $this->endSection() ?>