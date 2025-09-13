<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $stmt = $conn->prepare("SELECT * FROM menu WHERE id_menu = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        throw new Exception("Data tidak ditemukan!");
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Menu</h2>
        <div class="button-group">
            <a href="lihat_menu.php" class="btn">&larr; Kembali</a>
        </div>

        <form method="POST" action="proses_editm.php" class="form-horizontal">
            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id_menu']) ?>">

            <div class="form-group">
                <label for="nama_menu">Nama Menu</label>
                <input type="text" id="nama_menu" name="nama_menu" value="<?= htmlspecialchars($row['nama_menu']) ?>" required>
            </div>

            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="number" id="harga" name="harga" value="<?= htmlspecialchars($row['harga']) ?>" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="">-- Pilih --</option>
                    <option value="coffe" <?= $row['kategori'] == 'coffe' ? 'selected' : '' ?>>Coffe</option>
                    <option value="non-coffe" <?= $row['kategori'] == 'non-coffe' ? 'selected' : '' ?>>Non-Coffe</option>
                </select>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="">-- Pilih --</option>
                    <option value="tersedia" <?= $row['status'] == 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                    <option value="tidak tersedia" <?= $row['status'] == 'tidak tersedia' ? 'selected' : '' ?>>Tidak Tersedia</option>
                </select>
            </div>

            <div class="form-group" style="justify-content: center; text-align: center;">
                <button type="submit" class="btn">Update</button>
                <a href="lihat_menu.php" class="btn-cancel" style="margin-left: 15px;">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>