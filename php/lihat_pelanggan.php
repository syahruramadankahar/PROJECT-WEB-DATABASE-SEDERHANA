<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Data Pelanggan</h2>
    <a href="index.php" class="btn">&larr; Kembali</a>
    <a href="tambahp.php" class="btn">+ Tambah Pelanggan</a>
    <table>
        <tr><th>No</th><th>ID</th><th>Nama</th><th>Aksi</th></tr>
        <?php
        $no = 1;
        $result = $conn->query("SELECT * FROM pelanggan");
        while ($data = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $data['id_pelanggan'] ?></td>
            <td><?= htmlspecialchars($data['nama_pelanggan']) ?></td>
            <td>
                <a href="editp.php?id=<?= $data['id_pelanggan'] ?>" class="btn">Edit</a>
                <a href="hapusp.php?id=<?= $data['id_pelanggan'] ?>" class="btn btn-cancel" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>