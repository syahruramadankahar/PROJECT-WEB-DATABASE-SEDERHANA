<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("DELETE FROM karyawan WHERE id_karyawan = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header("Location: lihat_karyawan.php");
    exit;
} else {
    echo "<script>alert('Gagal menghapus data!'); window.location.href='lihat_karyawan.php';</script>";
}
?>
