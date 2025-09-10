<?php if (!empty($mahasiswa)): ?>
    <h3>Detail Mahasiswa</h3>
    <p><b>NIM:</b> <?= esc($mahasiswa['NIM']); ?></p>
    <p><b>Nama:</b> <?= esc($mahasiswa['Nama']); ?></p>
    <p><b>Umur:</b> <?= esc($mahasiswa['Umur']); ?></p>
<?php else: ?>
    <p>Data tidak ditemukan.</p>
<?php endif; ?>
<br>
<a href="<?= site_url('mahasiswa/daftar'); ?>">Kembali</a>