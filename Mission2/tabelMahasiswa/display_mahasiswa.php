<?php
// Konfigurasi dan Koneksi Database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_mahasiswa";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

//  hapus data
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['nim'])) {
    $nim_to_delete = $_GET['nim'];
    
    $stmt = $conn->prepare("DELETE FROM data_mahasiswa WHERE NIM = ?");
    $stmt->bind_param("s", $nim_to_delete);
    
    if ($stmt->execute()) {
        header("Location: display_mahasiswa.php");
        exit();
    } else {
        echo "<p style='color:red;'>Error saat menghapus data: " . $stmt->error . "</p>";
    }
}

// update data
if (isset($_POST['update'])) {
    $nim  = $_POST['NIM'];
    $nama = $_POST['Nama'];
    $umur = $_POST['Umur'];

    $stmt = $conn->prepare("UPDATE data_mahasiswa SET Nama = ?, Umur = ? WHERE NIM = ?");
    $stmt->bind_param("sis", $nama, $umur, $nim);

    if ($stmt->execute()) {
        header("Location: display_mahasiswa.php?status=updatesuccess");
        exit();
    } else {
        echo "Error saat mengupdate data: " . $stmt->error;
    }
}

// input data
if (isset($_POST['submit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];

    $stmt = $conn->prepare("INSERT INTO data_mahasiswa (NIM, Nama, Umur) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nim, $nama, $umur);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Data berhasil ditambahkan!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }
}

// pencarian mahasiswa
$search_nim = isset($_GET['search']) ? $_GET['search'] : '';
if (!empty($search_nim)) {
    $stmt = $conn->prepare("SELECT NIM, Nama, Umur FROM data_mahasiswa WHERE NIM LIKE ? ORDER BY NIM ASC");
    $search_param = "%" . $search_nim . "%";
    $stmt->bind_param("s", $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT NIM, Nama, Umur FROM data_mahasiswa ORDER BY NIM ASC";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>

    <a href="input_mahasiswa.php">Tambah Mahasiswa Baru</a><br><br>

    <form action="display_mahasiswa.php" method="get">
        <label>Cari Mahasiswa (by NIM):</label>
        <input type="text" name="search" value="<?= htmlspecialchars($search_nim); ?>">
        <button type="submit">Cari</button>
    </form>
    <br>

    <?php if ($result->num_rows > 0): ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Aksi</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['NIM']); ?></td>
                <td><?= htmlspecialchars($row['Nama']); ?></td>
                <td><?= htmlspecialchars($row['Umur']); ?></td>
                <td>
                    <a href="detail_mahasiswa.php?nim=<?= urlencode($row['NIM']); ?>">View Detail</a> |

                    <a href="update_mahasiswa.php?nim=<?= urlencode($row['NIM']); ?>">Update</a> |
                    
                    <a href="display_mahasiswa.php?action=delete&nim=<?= urlencode($row['NIM']); ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Tidak ada data mahasiswa.</p>
    <?php endif; ?>

</body>
</html>

<?php
if (isset($stmt) && $stmt instanceof mysqli_stmt) {
    $stmt->close();
}
$conn->close();
?>