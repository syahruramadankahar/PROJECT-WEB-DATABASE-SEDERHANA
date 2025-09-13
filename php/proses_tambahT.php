<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_karyawan = $_POST['id_karyawan'];
    $tanggal = $_POST['tanggal']; // GANTI dari tgl_transaksi ke tanggal
    $total_harga = $_POST['total_harga'];
    $metode_bayar = $_POST['metode_bayar'];

    // Pastikan nama kolom di bawah sesuai dengan struktur tabel di database
    $sql = "INSERT INTO transaksi (id_pelanggan, id_karyawan, tgl_transaksi, total_harga, metode_bayar)
            VALUES ('$id_pelanggan', '$id_karyawan', '$tanggal', '$total_harga', '$metode_bayar')";

    if (mysqli_query($conn, $sql)) {
        header("Location: lihat_transaksi.php?status=sukses");
        exit(); // tambahkan exit setelah header
    } else {
        echo "Gagal menambahkan transaksi: " . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    echo "Akses langsung tidak diperbolehkan.";
}
?>
