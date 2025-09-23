<?php

$nilai_akhir = 88;
$grade = '';
$keterangan = '';

if ($nilai_akhir >= 85) {
    $grade = 'A';
    $keterangan = 'Sangat Memuaskan';
} elseif ($nilai_akhir >= 75) {
    $grade = 'B';
    $keterangan = 'Memuaskan';
} elseif ($nilai_akhir >= 65) {
    $grade = 'C';
    $keterangan = 'Cukup';
} elseif ($nilai_akhir >= 50) {
    $grade = 'D';
    $keterangan = 'Kurang';
} else {
    $grade = 'E';
    $keterangan = 'Gagal';
}

echo "Nilai Akhir Anda: " . $nilai_akhir . "<br>";
echo "Grade           : " . $grade . "<br>";
echo "Keterangan      : " . $keterangan . "<br><br>";

?>