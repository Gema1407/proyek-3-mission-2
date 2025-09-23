<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Mahasiswa</title>
</head>
<body>
    <h2>Masukkan Data Mahasiswa</h2>
    <form action="display_mahasiswa.php" method="post">
        <label>NIM:</label><br>
        <input type="text" name="nim" required><br><br>
        
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Umur:</label><br>
        <input type="number" name="umur" required><br><br>
        
        <button type="submit" name="submit">Kirim</button>
    </form>
</body>
</html>