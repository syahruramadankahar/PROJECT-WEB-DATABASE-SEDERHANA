<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("DELETE FROM pelanggan WHERE id_pelanggan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: lihat_pelanggan.php");
exit;
?>
