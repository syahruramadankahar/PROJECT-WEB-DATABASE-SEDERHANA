<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $nama = htmlspecialchars($_POST['nama_menu']);
    $harga = (int)$_POST['harga'];
    $kategori = htmlspecialchars($_POST['kategori']);
    $status = htmlspecialchars($_POST['status']);

    $stmt = $conn->prepare("UPDATE menu SET nama_menu = ?, harga = ?, kategori = ?, status = ? WHERE id_menu = ?");
    $stmt->bind_param("sissi", $nama, $harga, $kategori, $status, $id);

    if ($stmt->execute()) {
        header("Location: lihat_menu.php");
        exit;
    } else {
        echo "Gagal memperbarui data.";
    }
} else {
    echo "Akses tidak diizinkan.";
}
?>
