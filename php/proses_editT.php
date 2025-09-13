<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("UPDATE transaksi SET id_pelanggan=?, id_karyawan=?, tgl_transaksi=?, total_harga=?, metode_bayar=? WHERE id_transaksi=?");
    $stmt->bind_param("iisssi", $_POST['id_pelanggan'], $_POST['id_karyawan'], $_POST['tgl_transaksi'], $_POST['total_harga'], $_POST['metode_bayar'], $_POST['id_transaksi']);
    $stmt->execute();
    $stmt->close();

    header("Location: lihat_transaksi.php");
    exit;
}
?>
