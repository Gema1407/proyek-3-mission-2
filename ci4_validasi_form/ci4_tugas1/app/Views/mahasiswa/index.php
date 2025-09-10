<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($title); ?></title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <a href="/mahasiswa/create">Tambah Mahasiswa Baru</a><br><br>
    <form action="/mahasiswa" method="get">
        <label>Cari Mahasiswa (by NIM/Nama):</label>
        <input type="text" name="search">
        <button type="submit">Cari</button>
    </form>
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
                    <a href="/mahasiswa/<?= urlencode($mhs['NIM']); ?>">View Detail</a> |
                    <a href="/mahasiswa/edit/<?= urlencode($mhs['NIM']); ?>">Update</a> |
                    <form action="/mahasiswa/<?= urlencode($mhs['NIM']); ?>" method="post" style="display:inline;">
                         <input type="hidden" name="_method" value="DELETE">
                         <button type="submit" onclick="return confirm('Apakah Anda yakin?');">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Tidak ada data mahasiswa.</p>
    <?php endif; ?>
</body>
</html>