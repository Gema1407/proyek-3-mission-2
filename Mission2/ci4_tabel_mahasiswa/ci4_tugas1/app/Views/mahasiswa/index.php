<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($title); ?></title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <br>

    <?php if (!empty($mahasiswa)): ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Aksi</th>
            </tr>
            <?php foreach($mahasiswa as $mhs): ?>
            <tr>
                <td><?= htmlspecialchars($mhs['NIM']); ?></td>
                <td><?= htmlspecialchars($mhs['Nama']); ?></td>
                <td><?= htmlspecialchars($mhs['Umur']); ?></td>
                <td>
                    <a href="/mahasiswa/<?= urlencode($mhs['NIM']); ?>">View Detail</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Tidak ada data mahasiswa.</p>
    <?php endif; ?>
</body>
</html>