<?php
include 'koneksi.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM transaksi WHERE id_transaksi = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: lihat_transaksi.php");
exit;
?>
