<?= $this->extend('layout/dashboard_layout') ?>

<?= $this->section('content') ?>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Tambah Mata Kuliah Baru</h4>
                </div>
                <div class="card-body">
                    <form id="add-course-form" action="/admin/courses/create" method="post" novalidate>
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="course_id" class="form-label">Kode MK</label>
                            <input type="text" class="form-control" id="course_id" name="course_id">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="course_name" class="form-label">Nama Mata Kuliah</label>
                            <input type="text" class="form-control" id="course_name" name="course_name">
                             <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="credits" class="form-label">SKS</label>
                            <input type="number" class="form-control" id="credits" name="credits">
                             <div class="invalid-feedback"></div>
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
                 <div class="card-header"><h4>Daftar Semua Mata Kuliah</h4></div>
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
                        <tbody id="courses-table-body">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let coursesData = <?= isset($courses) ? json_encode($courses) : '[]' ?>;
    const csrfTokenName = '<?= csrf_token() ?>';
    const csrfTokenValue = '<?= csrf_hash() ?>';

    function renderCoursesTable(courses) {
        const tableBody = document.querySelector('#courses-table-body');
        tableBody.innerHTML = '';
        courses.forEach(course => {
            const row = document.createElement('tr');
            row.id = `course-row-${course.course_id}`;
            row.innerHTML = `
                <td>${course.course_id}</td>
                <td>${course.course_name}</td>
                <td>${course.credits}</td>
                <td>
                    <a href="/admin/courses/edit/${course.course_id}" class="btn btn-sm btn-warning">Edit</a>
                    <button type="button" class="btn btn-sm btn-danger" 
                            data-bs-toggle="modal" 
                            data-bs-target="#confirmDeleteModal"
                            data-delete-url="/admin/courses/delete/${course.course_id}"
                            data-item-name="${course.course_name}"
                            data-item-details="SKS: ${course.credits}">
                        Hapus
                    </button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    }
    renderCoursesTable(coursesData);

    const addCourseForm = document.querySelector('#add-course-form');
    addCourseForm.addEventListener('submit', function(event) {
        event.preventDefault();
        
        const courseId = document.querySelector('#course_id');
        const courseName = document.querySelector('#course_name');
        const credits = document.querySelector('#credits');
        let isValid = true;

        function showError(input, message) {
            input.classList.add('is-invalid');
            input.nextElementSibling.textContent = message;
            isValid = false;
        }
        function clearError(input) {
            input.classList.remove('is-invalid');
            input.nextElementSibling.textContent = '';
        }

        clearError(courseId);
        clearError(courseName);
        clearError(credits);

        if (courseId.value.trim() === '') showError(courseId, 'Kode MK wajib diisi.');
        if (courseName.value.trim() === '') showError(courseName, 'Nama Mata Kuliah wajib diisi.');
        if (credits.value.trim() === '' || parseInt(credits.value) <= 0) showError(credits, 'SKS harus diisi dan lebih dari 0.');

        if (isValid) {
            const formData = new FormData(addCourseForm);
            fetch('/admin/courses/create', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    showNotification(data.message, 'success');
                    coursesData.push(data.new_course);
                    renderCoursesTable(coursesData);
                    addCourseForm.reset();
                    clearError(courseId);
                    clearError(courseName);
                    clearError(credits);
                } else {
                    showNotification(data.message, 'danger');
                }
            }).catch(error => {
                showNotification('Terjadi kesalahan koneksi.', 'danger');
            });
        }
    });

    const confirmDeleteBtn = document.querySelector('#confirmDeleteBtn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function(event) {
            const deleteUrl = this.getAttribute('href');
            if (!deleteUrl || !deleteUrl.includes('/admin/courses/delete')) return;
            
            event.preventDefault();

            fetch(deleteUrl, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest', [csrfTokenName]: csrfTokenValue }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const courseId = deleteUrl.split('/').pop();
                    coursesData = coursesData.filter(course => course.course_id !== courseId);
                    renderCoursesTable(coursesData);
                    showNotification(data.message, 'success');
                } else {
                    showNotification(data.message, 'danger');
                }
            });
            
            const modal = bootstrap.Modal.getInstance(document.querySelector('#confirmDeleteModal'));
            modal.hide();
        });
    }
});
</script>
<?= $this->endSection() ?>