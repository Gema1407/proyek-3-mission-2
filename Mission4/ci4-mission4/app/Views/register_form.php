<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header text-center">
                <h3>Registrasi <?= ucfirst($role) ?></h3>
            </div>
            <div class="card-body">
                <form id="register-form" action="/auth/processRegister" method="post" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="role" value="<?= $role ?>">

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="full_name" name="full_name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username">
                        <div class="invalid-feedback"></div>
                    </div>

                    <?php if ($role === 'mahasiswa'): ?>
                    <div class="mb-3">
                        <label for="student_id" class="form-label">NIM (Nomor Induk Mahasiswa)</label>
                        <input type="text" class="form-control" id="student_id" name="student_id">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="entry_year" class="form-label">Tahun Masuk</label>
                        <input type="number" class="form-control" id="entry_year" name="entry_year" min="2000" max="<?= date('Y') ?>" placeholder="Contoh: 2023">
                        <div class="invalid-feedback"></div>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <div class="invalid-feedback"></div>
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

<?= $this->section('scripts') ?>
<script>
    const registerForm = document.querySelector('#register-form');
    registerForm.addEventListener('submit', function(event) {
        const role = '<?= $role ?>';
        const fullName = document.querySelector('#full_name');
        const username = document.querySelector('#username');
        const password = document.querySelector('#password');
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

        clearError(fullName);
        clearError(username);
        clearError(password);

        if (fullName.value.trim() === '') showError(fullName, 'Nama Lengkap wajib diisi.');
        if (username.value.trim() === '') showError(username, 'Username wajib diisi.');
        if (password.value.trim() === '') showError(password, 'Password wajib diisi.');

        if (role === 'mahasiswa') {
            const studentId = document.querySelector('#student_id');
            const entryYear = document.querySelector('#entry_year');
            clearError(studentId);
            clearError(entryYear);
            if (studentId.value.trim() === '') showError(studentId, 'NIM wajib diisi.');
            if (entryYear.value.trim() === '') showError(entryYear, 'Tahun Masuk wajib diisi.');
        }

        if (!isValid) {
            event.preventDefault();
        }
    });
</script>
<?= $this->endSection() ?>