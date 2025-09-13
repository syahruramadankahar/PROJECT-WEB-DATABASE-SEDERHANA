<?php
include 'koneksi.php'; // koneksi ke database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_karyawan = $_POST['id_karyawan'];
    $tgl_transaksi = $_POST['tgl_transaksi'];
    $total_harga = $_POST['total_harga'];
    $metode_bayar = $_POST['metode_bayar'];

    // Validasi sederhana (optional tapi baik)
    if (!empty($id_pelanggan) && !empty($id_karyawan) && !empty($tgl_transaksi) && !empty($total_harga) && !empty($metode_bayar)) {
        // Siapkan query
        $stmt = $conn->prepare("INSERT INTO transaksi (id_pelanggan, id_karyawan, tgl_transaksi, total_harga, metode_bayar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisis", $id_pelanggan, $id_karyawan, $tgl_transaksi, $total_harga, $metode_bayar);
        $stmt->execute();
        $stmt->close();

        // Arahkan ke halaman transaksi
        header("Location: lihat_transaksi.php");
        exit;
    } else {
        echo "Semua field harus diisi!";
    }
}
?>
