<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($title); ?></title>
</head>
<body>
    <h2>Update Data Mahasiswa</h2>
    <form action="/mahasiswa/update/<?= htmlspecialchars($mahasiswa['NIM']); ?>" method="post">
        <?= csrf_field(); ?>
        <input type="hidden" name="nim" value="<?= htmlspecialchars($mahasiswa['NIM']); ?>">
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($mahasiswa['Nama']); ?>" required><br><br>
        <label>Umur:</label><br>
        <input type="number" name="umur" value="<?= htmlspecialchars($mahasiswa['Umur']); ?>" required><br><br>
        <button type="submit">Update Data</button>
        <a href="/mahasiswa">Batal</a>
    </form>
</body>
</html>