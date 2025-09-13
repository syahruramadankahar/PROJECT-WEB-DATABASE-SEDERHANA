<?php
// File: tambah_pelanggan.php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama_pelanggan']);
    $stmt = $conn->prepare("INSERT INTO pelanggan (nama_pelanggan) VALUES (?)");
    $stmt->bind_param("s", $nama);

    if ($stmt->execute()) {
        header("Location: lihat_pelanggan.php");
        exit;
    } else {
        echo "Gagal menyimpan data!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Tambah Data Pelanggan</h2>
    <div class="button-group">
        <a href="lihat_pelanggan.php" class="btn">&larr; Kembali</a>
    </div>
    <form method="post" class="form-horizontal">
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" required>
        </div>
        <div class="form-group" style="justify-content: center;">
            <button type="submit" class="btn">Simpan</button>
            <a href="lihat_pelanggan.php" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
