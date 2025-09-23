<!DOCTYPE html>
<html>
<head>
    <title><?= esc($title); ?> | Website SMA XYZ</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; }
        .container { width: 800px; margin: 0 auto; border: 1px solid #000; }
        .header, .footer { padding: 15px; border-bottom: 1px solid #000; }
        .footer { border-top: 1px solid #000; border-bottom: none; }
        .menu { border-bottom: 1px solid #000; padding: 10px; text-align: left; }
        .menu a { margin-right: 20px; text-decoration: none; }
        .content { padding: 30px; min-height: 200px; }
        table { margin: 0 auto; border-collapse: collapse; }
        table, th, td { border: 1px solid black; padding: 8px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>WEBSITE SMA XYZ</h2>
    </div>

    <div class="menu">
    <a href="<?= site_url('/'); ?>">Home</a>
    <?php if(session()->get('isLoggedIn')): ?>
        <a href="<?= site_url('mahasiswa/daftar'); ?>">Data Mahasiswa</a>
        <a href="<?= site_url('logout'); ?>" style="float: right;">Logout</a>
    <?php endif; ?>
</div>

    <div class="content">
        <?php
        // Memuat view konten yang dikirim dari controller
        if (isset($content_view)) {
            echo view($content_view);
        }
        ?>
    </div>

    <div class="footer">
        <b>Bandung - Jawa Barat</b>
    </div>
</div>
</body>
</html>