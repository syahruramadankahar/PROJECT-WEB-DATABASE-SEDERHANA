<!DOCTYPE html>
<html>
<head>
    <title>Tambah Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Tambah Menu</h2>
    <form method="POST" action="proses_input.php">
        Nama: <input type="text" name="nama_menu" required><br>
        Harga: <input type="number" name="harga" required><br>
        Kategori:
        <select name="kategori" required>
            <option value="coffe">Coffe</option>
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
