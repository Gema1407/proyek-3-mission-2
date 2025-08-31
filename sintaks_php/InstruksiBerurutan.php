<?php

$nama_mahasiswa = "Juki";
$program_studi = "Teknik Informatika";
$ips_sem_1 = "3.87";
$ips_sem_2 = "3.56";
$ips_sem_3 = "3.34";
$ips_sem_4 = "3.67";
$ips_sem_5 = "3.90";
$ips_sem_6 = "3.77";

$ipk = ($ips_sem_1 + $ips_sem_2 + $ips_sem_3 + $ips_sem_4 + $ips_sem_5 + $ips_sem_6) / 6;


echo "===============Data Mahasiswa===============<br>";
echo "Nama Mahasiswa: " . $nama_mahasiswa . "<br>";
echo "Program Studi : " . $program_studi . "<br>";
echo "IPK           : " . $ipk . "<br>";
echo "========================================<br>";

?>