<?php
include 'koneksi.php';
$result = $conn->query("SELECT * FROM transaksi ORDER BY tgl_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi - Kopi Tawa Cafe</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table th, table td {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🌟 Data Transaksi</h2>
        <div class="button-group">
            <a href="index.php" class="btn">← Kembali</a>
            <a href="tambahT.php" class="btn">+ Tambah Transaksi</a>
        </div>

        <div id="formContainer" style="display:none;">
            <form action="simpan_transaksi.php" method="POST">
                <div class="form-group">
                    <label for="id_pelanggan">ID Pelanggan</label>
                    <input type="number" name="id_pelanggan" required>
                </div>
                <div class="form-group">
                    <label for="id_karyawan">ID Karyawan</label>
                    <input type="number" name="id_karyawan" required>
                </div>
                <div class="form-group">
                    <label for="tgl_transaksi">Tanggal Transaksi</label>
                    <input type="date" name="tgl_transaksi" required>
                </div>
                <div class="form-group">
                    <label for="total_harga">Total Harga</label>
                    <input type="number" name="total_harga" required>
                </div>
                <div class="form-group">
                    <label for="metode_bayar">Metode Pembayaran</label>
                    <select name="metode_bayar" required>
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS</option>
                        <option value="kartu">Kartu Kredit</option>
                        <option value="transfer">Transfer Bank</option>
                    </select>
                </div>
                <input type="submit" value="Simpan Transaksi" class="btn">
                <a href="#" id="cancelBtn" class="btn-cancel">Batal</a>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>ID Pelanggan</th>
                    <th>ID Karyawan</th>
                    <th>Tanggal</th>
                    <th>Total Harga</th>
                    <th>Metode Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['id_transaksi'] ?></td>
                        <td><?= $row['id_pelanggan'] ?></td>
                        <td><?= $row['id_karyawan'] ?></td>
                        <td><?= $row['tgl_transaksi'] ?></td>
                        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                        <td><?= ucfirst($row['metode_bayar']) ?></td>
                        <td>
                            <a href="edit_transaksi.php?id=<?= $row['id_transaksi'] ?>" class="btn-edit">Edit</a>
                            <a href="hapus_transaksi.php?id=<?= $row['id_transaksi'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script>
        const addTransactionBtn = document.getElementById('addTransactionBtn');
        const formContainer = document.getElementById('formContainer');
        const cancelBtn = document.getElementById('cancelBtn');

        addTransactionBtn.addEventListener('click', () => {
            formContainer.style.display = 'block';
            addTransactionBtn.style.display = 'none';
        });

        cancelBtn.addEventListener('click', (e) => {
            e.preventDefault();
            formContainer.style.display = 'none';
            addTransactionBtn.style.display = 'inline-block';
        });
    </script>
</body>
</html>