<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Sistem Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">SISFO AKADEMIK</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if (session()->get('role') == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link active" href="/admin/dashboard">Kelola Mata Kuliah</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Kelola Mahasiswa</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link active" href="/mahasiswa/dashboard">Daftar Mata Kuliah</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" href="#">Mata Kuliah Saya</a>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                 <li class="nav-item">
                    <span class="navbar-text me-3">
                        Halo, <?= session()->get('full_name') ?>!
                    </span>
                </li>
                <li class="nav-item">
                    <a class="btn btn-danger btn-sm" href="/logout">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container mt-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" role="alert">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>