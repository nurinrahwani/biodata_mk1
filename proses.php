
<?php

session_start();

//Membaca data daripada borang
$nama = $_POST['nama'];
$matriks = $_POST['matriks'];
$kelas = $_POST['kelas'];
$ic = $_POST['ic'];
$alamat = $_POST['alamat'];

//Menyimpan data dalam Session
$_SESSION['nama'] = $nama;
$_SESSION['matriks'] = $matriks;
$_SESSION['kelas'] = $kelas;
$_SESSION['ic'] = $ic;
$_SESSION['alamat'] = $alamat;

//Pergi ke halaman papar.php
header("Location: papar.php");
exit();

?>