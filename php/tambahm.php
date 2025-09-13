<?php
// File: tambah_menu.php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars($_POST['nama_menu']);
    $harga = htmlspecialchars($_POST['harga']);
    $kategori = htmlspecialchars($_POST['kategori']);
    $status = htmlspecialchars($_POST['status']);

    $stmt = $conn->prepare("INSERT INTO menu (nama_menu, harga, kategori, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $nama, $harga, $kategori, $status);
    $stmt->execute();

    header("Location: lihat_menu.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Tambah Menu</h2>
    <div class="button-group">
        <a href="lihat_menu.php" class="btn">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-horizontal">
        <div class="form-group">
            <label for="nama_menu">Nama Menu</label>
            <input type="text" id="nama_menu" name="nama_menu" required>
        </div>
        <div class="form-group">
            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" required>
        </div>
        <div class="form-group">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih --</option>
                <option value="coffe">Coffe</option>
                <option value="non-coffe">Non-coffe</option>
            </select>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="">-- Pilih --</option>
                <option value="tersedia">Tersedia</option>
                <option value="tidak tersedia">Tidak Tersedia</option>
            </select>
        </div>
        <div class="form-group" style="justify-content: center;">
            <button type="submit" class="btn">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>