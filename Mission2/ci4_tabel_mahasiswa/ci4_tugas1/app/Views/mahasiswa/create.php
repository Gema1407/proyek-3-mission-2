<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($title); ?></title>
</head>
<body>
    <h2>Masukkan Data Mahasiswa</h2>
    <form action="/mahasiswa/save" method="post">
        <?= csrf_field(); ?>
        <label>NIM:</label><br>
        <input type="text" name="nim" required><br><br>
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>
        <label>Umur:</label><br>
        <input type="number" name="umur" required><br><br>
        <button type="submit">Kirim</button>
    </form>
</body>
</html>