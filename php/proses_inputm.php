<?php
// File: proses_input.php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama_menu']);
    $harga = (int)$_POST['harga'];
    $kategori = htmlspecialchars($_POST['kategori']);
    $status = htmlspecialchars($_POST['status']);

    $stmt = $conn->prepare("INSERT INTO menu (nama_menu, harga, kategori, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $nama, $harga, $kategori, $status);
    $stmt->execute();
    $stmt->close();
}

header("Location: lihat_menu.php");
exit;
?>
