<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Karyawan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Data Karyawan</h2>
    <div class="button-group">
        <a href="index.php" class="btn">&larr; Kembali</a>
        <a href="tambah_karyawan.php" class="btn">+ Tambah Karyawan</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $data = $conn->query("SELECT * FROM karyawan");
            while ($row = $data->fetch_assoc()):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['id_karyawan']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                <td><?= htmlspecialchars($row['jabatan']) ?></td>
                <td>
                    <a href="edit_karyawan.php?id=<?= $row['id_karyawan'] ?>" class="btn-edit">Edit</a>
                    <a href="hapus_karyawan.php?id=<?= $row['id_karyawan'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
