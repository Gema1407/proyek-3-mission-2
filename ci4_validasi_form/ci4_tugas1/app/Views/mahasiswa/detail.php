<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($title); ?></title>
</head>
<body>
    <h2>Detail Mahasiswa</h2>
    <strong>NIM:</strong> <?= htmlspecialchars($mahasiswa['NIM']); ?><br>
    <strong>Nama:</strong> <?= htmlspecialchars($mahasiswa['Nama']); ?><br>
    <strong>Umur:</strong> <?= htmlspecialchars($mahasiswa['Umur']); ?><br>
    <br>
    <a href="/mahasiswa">Kembali ke Daftar Mahasiswa</a>
</body>
</html>