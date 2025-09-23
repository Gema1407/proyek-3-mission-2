<table>
    <tr>
        <th>Nim</th>
        <th>Nama</th>
        <th>Umur</th>
        <th>Aksi</th>
    </tr>
    <?php if (!empty($mahasiswa)): ?>
        <?php foreach($mahasiswa as $m): ?>
            <tr>
                <td><?= esc($m['NIM']); ?></td>
                <td><?= esc($m['Nama']); ?></td>
                <td><?= esc($m['Umur']); ?></td>
                <td><a href="<?= site_url('mahasiswa/detail/' . $m['NIM']); ?>">Detail</a></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">Data tidak ditemukan</td>
        </tr>
    <?php endif; ?>
</table>