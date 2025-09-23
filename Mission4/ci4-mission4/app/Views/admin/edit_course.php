<?= $this->extend('layout/dashboard_layout') ?>

<?= $this->section('content') ?>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Mata Kuliah: <?= esc($course->course_name) ?></h4>
                </div>
                <div class="card-body">
                    <form action="/admin/courses/update/<?= esc($course->course_id) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="course_id" class="form-label">Kode MK</label>
                            <input type="text" class="form-control" id="course_id" name="course_id" value="<?= esc($course->course_id) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="course_name" class="form-label">Nama Mata Kuliah</label>
                            <input type="text" class="form-control" name="course_name" value="<?= esc($course->course_name) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="credits" class="form-label">SKS</label>
                            <input type="number" class="form-control" name="credits" value="<?= esc($course->credits) ?>" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="/admin/dashboard" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const editCourseForm = document.querySelector('#edit-course-form');
    editCourseForm.addEventListener('submit', function(event) {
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

        clearError(courseName);
        clearError(credits);

        if (courseName.value.trim() === '') showError(courseName, 'Nama Mata Kuliah wajib diisi.');
        if (credits.value.trim() === '' || parseInt(credits.value) <= 0) showError(credits, 'SKS harus diisi dan lebih dari 0.');

        if(!isValid) {
            event.preventDefault();
        }
    });
</script>
<?= $this->endSection() ?>