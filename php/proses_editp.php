<?php
include 'koneksi.php';

$id = $_POST['id_pelanggan'];
$nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);

mysqli_query($koneksi, "UPDATE pelanggan SET nama_pelanggan='$nama' WHERE id_pelanggan='$id'");
header("Location: lihat_pelanggan.php");
?>
