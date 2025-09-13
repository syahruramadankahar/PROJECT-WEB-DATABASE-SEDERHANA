<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Daftar Menu</h2>
    <a href="index.php" class="btn">&larr; Kembali</a>
    <a href="tambahm.php" class="btn">+ Tambah Menu</a>
    <table>
        <tr>
            <th>ID</th><th>Nama</th><th>Harga</th><th>Kategori</th><th>Status</th><th>Aksi</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM menu");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= htmlspecialchars($row['id_menu']) ?></td>
            <td><?= htmlspecialchars($row['nama_menu']) ?></td>
            <td><?= htmlspecialchars($row['harga']) ?></td>
            <td><?= htmlspecialchars($row['kategori']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td>
                <a href="editm.php?id=<?= $row['id_menu'] ?>" class="btn">Edit</a>
                <a href="hapusm.php?id=<?= $row['id_menu'] ?>" class="btn btn-cancel" onclick="return confirm('Yakin?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>