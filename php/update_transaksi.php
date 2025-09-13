<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_transaksi   = $_POST['id_transaksi'];
    $id_pelanggan   = $_POST['id_pelanggan'];
    $id_karyawan    = $_POST['id_karyawan'];
    $tgl_transaksi  = $_POST['tgl_transaksi'];
    $total_harga    = $_POST['total_harga'];
    $metode_bayar   = $_POST['metode_bayar'];

    // Validasi dasar
    if (!is_numeric($id_transaksi) || !is_numeric($id_pelanggan) || !is_numeric($id_karyawan) || !is_numeric($total_harga)) {
        echo "Data tidak valid.";
        exit;
    }

    $stmt = $conn->prepare("UPDATE transaksi SET id_pelanggan=?, id_karyawan=?, tgl_transaksi=?, total_harga=?, metode_bayar=? WHERE id_transaksi=?");
    $stmt->bind_param("iisdsi", $id_pelanggan, $id_karyawan, $tgl_transaksi, $total_harga, $metode_bayar, $id_transaksi);

    if ($stmt->execute()) {
        header("Location: lihat_transaksi.php?status=success");
        exit;
    } else {
        echo "Gagal mengupdate transaksi: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Akses tidak diperbolehkan.";
}
