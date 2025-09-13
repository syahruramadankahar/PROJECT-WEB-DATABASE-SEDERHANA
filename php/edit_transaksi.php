<?php
include 'koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID transaksi tidak valid.";
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM transaksi WHERE id_transaksi = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    echo "Data transaksi tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #fff3e6;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            margin: 40px auto;
            background-color: #ffeede;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            color: #5c2e00;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #5c2e00;
            font-weight: 600;
        }

        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .form-button-group {
            margin-top: 20px;
        }

        button {
            background-color: #ff9900;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-cancel {
            margin-left: 10px;
            background-color: #999;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: bold;
        }

        .back-button {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            background-color: #a0522d;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="lihat_transaksi.php" class="back-button">← Kembali</a>
        <h2>Edit Transaksi</h2>
        <form method="POST" action="update_transaksi.php">
            <input type="hidden" name="id_transaksi" value="<?= htmlspecialchars($data['id_transaksi']) ?>">

            <div class="form-group">
                <label>ID Pelanggan:</label>
                <input type="number" name="id_pelanggan" value="<?= htmlspecialchars($data['id_pelanggan']) ?>" required>
            </div>

            <div class="form-group">
                <label>ID Karyawan:</label>
                <input type="number" name="id_karyawan" value="<?= htmlspecialchars($data['id_karyawan']) ?>" required>
            </div>

            <div class="form-group">
                <label>Tanggal Transaksi:</label>
                <input type="date" name="tgl_transaksi" value="<?= htmlspecialchars($data['tgl_transaksi']) ?>" required>
            </div>

            <div class="form-group">
                <label>Total Harga:</label>
                <input type="number" name="total_harga" value="<?= htmlspecialchars($data['total_harga']) ?>" required>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran:</label>
                <select name="metode_bayar" required>
                    <option value="tunai" <?= $data['metode_bayar'] == 'tunai' ? 'selected' : '' ?>>Tunai</option>
                    <option value="qris" <?= $data['metode_bayar'] == 'qris' ? 'selected' : '' ?>>QRIS</option>
                </select>
            </div>

            <div class="form-button-group">
                <button type="submit">Update</button>
                <a href="lihat_transaksi.php" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
