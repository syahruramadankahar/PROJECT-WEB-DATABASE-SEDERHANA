<?php
include 'koneksi.php';

$id_pelanggan = $_POST['id_pelanggan'];
$id_karyawan = $_POST['id_karyawan'];
$tanggal = $_POST['tgl_transaksi'];
$total = $_POST['total_harga'];
$metode = $_POST['metode_bayar'];

$conn->query("INSERT INTO transaksi (id_pelanggan, id_karyawan, tgl_transaksi, total_harga, metode_bayar) 
VALUES ('$id_pelanggan', '$id_karyawan', '$tanggal', '$total', '$metode')");

header("Location: lihat_transaksi.php");
?>
