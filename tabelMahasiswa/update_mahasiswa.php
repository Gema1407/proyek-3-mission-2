<?php
if (!isset($_GET['nim']) || empty($_GET['nim'])) {
    header("Location: display_mahasiswa.php");
    exit();
}

$nim_to_edit = $_GET['nim'];

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_mahasiswa";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$stmt = $conn->prepare("SELECT NIM, Nama, Umur FROM data_mahasiswa WHERE NIM = ?");
$stmt->bind_param("s", $nim_to_edit);
$stmt->execute();
$result = $stmt->get_result();
$mahasiswa = $result->fetch_assoc();

if (!$mahasiswa) {
    echo "Data tidak ditemukan.";
    exit();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Data Mahasiswa</title>
</head>
<body>
    <h2>Update Data Mahasiswa</h2>
    <form action="display_mahasiswa.php" method="post">
        <label>NIM:</label><br>
        <input type="text" name="nim" value="<?= htmlspecialchars($mahasiswa['NIM']); ?>" readonly><br><br>
        
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($mahasiswa['Nama']); ?>" required><br><br>

        <label>Umur:</label><br>
        <input type="number" name="umur" value="<?= htmlspecialchars($mahasiswa['Umur']); ?>" required><br><br>
        
        <button type="submit" name="update">Update Data</button>
        <a href="display_mahasiswa.php">Batal</a>
    </form>
</body>
</html>