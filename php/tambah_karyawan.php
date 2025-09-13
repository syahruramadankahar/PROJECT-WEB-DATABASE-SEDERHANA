<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars($_POST['nama']);
    $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin']);
    $jabatan = htmlspecialchars($_POST['jabatan']);

    $stmt = $conn->prepare("INSERT INTO karyawan (nama, jenis_kelamin, jabatan) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $jenis_kelamin, $jabatan);
    $stmt->execute();

    header("Location: lihat_karyawan.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Karyawan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Tambah Karyawan</h2>
        <div class="button-group">
            <a href="lihat_karyawan.php" class="btn">&larr; Kembali</a>
        </div>
        <form method="POST" class="form-horizontal">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" required>
            </div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="jabatan" required>
            </div>
            <div class="form-group" style="justify-content: center;">
                <button type="submit" class="btn">Simpan</button>
                <a href="lihat_karyawan.php" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>