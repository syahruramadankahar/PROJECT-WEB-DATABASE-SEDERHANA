<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM karyawan WHERE id_karyawan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='lihat_karyawan.php';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $jk = htmlspecialchars($_POST['jenis_kelamin']);
    $jabatan = htmlspecialchars($_POST['jabatan']);
    $update = $conn->prepare("UPDATE karyawan SET nama=?, jenis_kelamin=?, jabatan=? WHERE id_karyawan=?");
    $update->bind_param("sssi", $nama, $jk, $jabatan, $id);
    if ($update->execute()) {
        header("Location: lihat_karyawan.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Karyawan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Data Karyawan</h2>
    <div class="button-group">
        <a href="lihat_karyawan.php" class="btn">&larr; Kembali</a>
    </div>
    <form method="post" class="form-horizontal">
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">-- Pilih --</option>
                <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" value="<?= htmlspecialchars($data['jabatan']) ?>" required>
        </div>
        <div class="form-group" style="justify-content: center;">
            <button type="submit" class="btn">Simpan</button>
            <a href="lihat_karyawan.php" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
