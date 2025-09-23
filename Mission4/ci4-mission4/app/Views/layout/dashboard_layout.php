<?php $uri = service('uri'); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-graduation-cap"></i> SISTEM AKADEMIK
    </div>
    <ul class="sidebar-nav nav flex-column">
        <?php if (session()->get('role') == 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($uri->getSegment(2) == 'dashboard' || $uri->getSegment(2) == '') ? 'active' : '' ?>" href="/admin/dashboard">
                    <i class="fas fa-book fa-fw me-2"></i> Kelola Mata Kuliah
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($uri->getSegment(2) == 'students') ? 'active' : '' ?>" href="/admin/students">
                    <i class="fas fa-users fa-fw me-2"></i> Kelola Mahasiswa
                </a>
            </li>
        <?php else: // Untuk Mahasiswa ?>
            <li class="nav-item">
                <a class="nav-link <?= ($uri->getSegment(2) == 'dashboard' || $uri->getSegment(2) == '') ? 'active' : '' ?>" href="/mahasiswa/dashboard">
                    <i class="fas fa-plus-circle fa-fw me-2"></i> Ambil Mata Kuliah
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($uri->getSegment(2) == 'my-courses') ? 'active' : '' ?>" href="/mahasiswa/my-courses">
                    <i class="fas fa-tasks fa-fw me-2"></i> Mata Kuliah Saya
                </a>
            </li>
        <?php endif; ?>
    </ul>
    <div class="sidebar-footer">
        <div class="mb-2">Halo, <strong><?= session()->get('full_name') ?>!</strong></div>
        <a class="btn btn-danger btn-sm w-100" href="/logout"><i class="fas fa-sign-out-alt fa-fw me-2"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <div id="notification-container" style="position: fixed; top: 20px; right: 20px; z-index: 1050; width: 350px;"></div>
    
    <?= $this->renderSection('content') ?>

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Konfirmasi Penghapusan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmDeleteModalBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Hapus</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmEnrollModal" tabindex="-1" aria-labelledby="confirmEnrollModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmEnrollModalLabel">Konfirmasi Pendaftaran Mata Kuliah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Anda akan mendaftar untuk mata kuliah berikut:</p>
                    <ul id="enroll-summary-list" class="list-group mb-3"></ul>
                    <h5 class="text-end">Total: <span id="enroll-summary-sks" class="badge bg-primary">0</span> SKS</h5>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="confirm-enroll-btn" class="btn btn-success">Ya, Daftarkan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function showNotification(message, type = 'success') {
        const container = document.getElementById('notification-container');
        if (!container) return;
        const alertClass = (type === 'success') ? 'alert-success' : 'alert-danger';
        const notification = document.createElement('div');
        notification.className = `alert ${alertClass} alert-dismissible fade show`;
        notification.role = 'alert';
        notification.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>`;
        container.appendChild(notification);
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 150);
        }, 5000);
    }

    const confirmDeleteModal = document.getElementById('confirmDeleteModal');
    if (confirmDeleteModal) {
        confirmDeleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const deleteUrl = button.getAttribute('data-delete-url');
            const itemName = button.getAttribute('data-item-name');
            const itemDetails = button.getAttribute('data-item-details');
            const modalBody = confirmDeleteModal.querySelector('#confirmDeleteModalBody');
            const confirmDeleteBtn = confirmDeleteModal.querySelector('#confirmDeleteBtn');
            modalBody.innerHTML = `Apakah Anda yakin ingin menghapus <strong>${itemName}</strong>?<br><small class="text-muted">${itemDetails}</small>`;
            confirmDeleteBtn.setAttribute('href', deleteUrl);
        });
    }
</script>

<?= $this->renderSection('scripts') ?>

</body>
</html>