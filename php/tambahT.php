<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Transaksi - Kopi Tawa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Tambah Transaksi</h2>
    <a href="lihat_transaksi.php" class="btn">← Kembali</a>
     <form method="POST" action="proses_tambahT.php" class="form-horizontal">
      <div class="form-group">
        <label>ID Pelanggan</label>
        <input type="text" name="id_pelanggan" required>
      </div>
      <div class="form-group">
        <label>ID Karyawan</label>
        <input type="text" name="id_karyawan" required>
      </div>
      <div class="form-group">
        <label>Tanggal Transaksi</label>
        <input type="date" name="tanggal" required>
      </div>
      <div class="form-group">
        <label>Total Harga</label>
        <input type="text" name="total_harga" required>
      </div>
      <div class="form-group">
        <label>Metode Pembayaran</label>
        <select name="metode_bayar" required>
          <option value="Tunai">Tunai</option>
          <option value="Qris">Qris</option>
          <option value="tunai">Tunai</option>
        </select>
      </div>
      <div style="text-align: center; width: 100%;">
        <button type="submit">Simpan Transaksi</button>
        <a href="lihat_transaksi.php" class="btn-cancel">Batal</a>
      </div>
    </form>
  </div>
</body>
</html>
