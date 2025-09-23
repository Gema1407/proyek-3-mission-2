<?= $this->extend('layout/dashboard_layout') ?>

<?= $this->section('content') ?>
    <div class="card">
        <div class="card-header">
            <h4>Daftar Mata Kuliah yang Anda Ambil</h4>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Tanggal Enroll</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="my-courses-table-body">
                    </tbody>
            </table>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let enrolledCoursesData = <?= isset($enrolled_courses) ? json_encode($enrolled_courses) : '[]' ?>;
    const tableBody = document.querySelector('#my-courses-table-body');
    const csrfTokenName = '<?= csrf_token() ?>';
    const csrfTokenValue = '<?= csrf_hash() ?>';

    function renderMyCoursesTable() {
        tableBody.innerHTML = '';
        if (enrolledCoursesData.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="4" class="text-center">Anda belum mengambil mata kuliah apa pun.</td></tr>';
            return;
        }

        enrolledCoursesData.forEach(course => {
            const row = document.createElement('tr');
            row.id = `course-row-${course.course_id}`;
            row.innerHTML = `
                <td>${course.course_name}</td>
                <td>${course.credits}</td>
                <td>${course.enroll_date}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger cancel-btn" 
                            data-bs-toggle="modal" 
                            data-bs-target="#confirmDeleteModal"
                            data-delete-url="/mahasiswa/cancel-enrollment/${course.course_id}"
                            data-item-name="${course.course_name}"
                            data-item-details="SKS: ${course.credits}">
                        Batalkan
                    </button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    }

    const confirmDeleteBtn = document.querySelector('#confirmDeleteBtn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function(event) {
            const deleteUrl = this.getAttribute('href');
            if (!deleteUrl || !deleteUrl.includes('/mahasiswa/cancel-enrollment')) return;
            
            event.preventDefault();

            fetch(deleteUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    [csrfTokenName]: csrfTokenValue
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const courseId = deleteUrl.split('/').pop();
                    enrolledCoursesData = enrolledCoursesData.filter(course => course.course_id !== courseId);
                    renderMyCoursesTable();
                    showNotification(data.message, 'success');
                } else {
                    showNotification(data.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan koneksi.', 'danger');
            });

            const modal = bootstrap.Modal.getInstance(document.querySelector('#confirmDeleteModal'));
            modal.hide();
        });
    }

    renderMyCoursesTable();
});
</script>
<?= $this->endSection() ?>