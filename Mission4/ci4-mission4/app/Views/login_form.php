<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header text-center">
                <h3>Login sebagai <?= ucfirst($role) ?></h3>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                
                <form id="login-form" action="/auth/processLogin" method="post" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="role" value="<?= $role ?>">
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Login</button>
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
    const loginForm = document.querySelector('#login-form');
    loginForm.addEventListener('submit', function(event) {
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

        clearError(username);
        clearError(password);

        if (username.value.trim() === '') {
            showError(username, 'Username wajib diisi.');
        }
        if (password.value.trim() === '') {
            showError(password, 'Password wajib diisi.');
        }

        if (!isValid) {
            event.preventDefault();
        }
    });
</script>
<?= $this->endSection() ?>