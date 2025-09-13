<?php
// File: hapus.php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $stmt = $conn->prepare("DELETE FROM menu WHERE id_menu = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Reset auto_increment ke id terakhir + 1
    $conn->query("SET @max_id = (SELECT MAX(id_menu) FROM menu)");
    $conn->query("SET @next_id = IFNULL(@max_id, 0) + 1");
    $conn->query("SET @sql = CONCAT('ALTER TABLE menu AUTO_INCREMENT = ', @next_id)");
    $conn->query("PREPARE stmt FROM @sql");
    $conn->query("EXECUTE stmt");
    $conn->query("DEALLOCATE PREPARE stmt");
}

header("Location: lihat_menu.php");
exit;
?>

<!DOCTYPE html>
<html>
<head><title>Tambah Menu</title></head>
<body>
<h2>Tambah Menu</h2>
<form method="POST" action="proses_inputm.php">
    Nama: <input type="text" name="nama_menu" required><br>
    Harga: <input type="number" name="harga" required><br>
    Kategori:
    <select name="kategori" required>
        <option value="coffe">coffe</option>
        <option value="non-coffe">Non-Coffe</option>
    </select><br>
    Status:
    <select name="status" required>
        <option value="tersedia">Tersedia</option>
        <option value="tidak tersedia">Tidak Tersedia</option>
    </select><br>
    <input type="submit" value="Simpan">
</form>
</body>
</html>
