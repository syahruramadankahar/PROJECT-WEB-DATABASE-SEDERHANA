<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM pelanggan WHERE id_pelanggan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='lihat_pelanggan.php';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama_pelanggan']);
    $update = $conn->prepare("UPDATE pelanggan SET nama_pelanggan = ? WHERE id_pelanggan = ?");
    $update->bind_param("si", $nama, $id);
    if ($update->execute()) {
        header("Location: lihat_pelanggan.php");
        exit;
    } else {
        echo "Gagal update!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Data Pelanggan</h2>
    <div class="button-group">
        <a href="lihat_pelanggan.php" class="btn">&larr; Kembali</a>
    </div>
    <form method="post" class="form-horizontal">
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control" value="<?= htmlspecialchars($data['nama_pelanggan']) ?>" required>
        </div>
        <div class="form-group" style="justify-content: center;">
            <button type="submit" class="btn">Update</button>
            <a href="lihat_pelanggan.php" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
