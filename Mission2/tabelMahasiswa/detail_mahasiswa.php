<?php
// Cek apakah parameter nim ada di URL
if (!isset($_GET['nim']) || empty($_GET['nim'])) {
    header("Location: display_mahasiswa.php"); // Redirect jika tidak ada nim
    exit();
}

$nim = $_GET['nim'];

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_mahasiswa";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$stmt = $conn->prepare("SELECT NIM, Nama, Umur FROM data_mahasiswa WHERE NIM = ?");
$stmt->bind_param("s", $nim);
$stmt->execute();
$result = $stmt->get_result();

// Ambil data
$mahasiswa = $result->fetch_assoc();

$stmt->close();
$conn->close();

// Jika data tidak ditemukan
if (!$mahasiswa) {
    echo "Data mahasiswa dengan NIM tersebut tidak ditemukan.";
    echo '<br><a href="display_mahasiswa.php">Kembali ke Daftar</a>';
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa: <?= htmlspecialchars($mahasiswa['Nama']); ?></title>
</head>
<body>
    <h2>Detail Mahasiswa</h2>

    <strong>NIM:</strong> <?= htmlspecialchars($mahasiswa['NIM']); ?><br>
    <strong>Nama:</strong> <?= htmlspecialchars($mahasiswa['Nama']); ?><br>
    <strong>Umur:</strong> <?= htmlspecialchars($mahasiswa['Umur']); ?><br>

    <br>
    <a href="display_mahasiswa.php">Kembali ke Daftar Mahasiswa</a>
</body>
</html>