<?php
include 'koneksi.php';

$id = $_POST['id_pelanggan'];
$nama = $_POST['nama_pelanggan'];

mysqli_query($koneksi, "INSERT INTO pelanggan VALUES ('$id', '$nama')");
header("Location: lihat_pelanggan.php");
?>
