<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Buat Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<div class="container mt-4">
  <?php include 'app/views/layout/navbar.php'; ?>

  <h3>Buat Transaksi Penjualan</h3>
  <hr>

  <form method="POST" action="index.php?action=simpan_penjualan">
    <div class="mb-3">
      <label>ID Penjualan</label>
      <input type="text" name="id_penjualan" class="form-control" placeholder="Contoh: PJ00001" required>
      <small class="text-muted">Boleh manual dulu. (Nanti bisa auto-generate)</small>
    </div>

    <div class="mb-3">
      <label>Metode Pembayaran</label>
      <select name="metode_pembayaran" class="form-select" required>
        <option value="cash">cash</option>
        <option value="qris">qris</option>
        <option value="transfer">transfer</option>
      </select>
    </div>

    <div class="mb-3">
        <label>Tanggal Transaksi</label>
        <input type="date" name="tgl_transaksi" class="form-control"
                value="<?= htmlspecialchars($tanggal_default); ?>" required>
        <small class="text-muted">Default hari ini, tapi boleh diganti.</small>
    </div>


    <div class="alert alert-secondary">
      Kasir otomatis dari login: <strong><?= htmlspecialchars($_SESSION['username'] ?? '-'); ?></strong>
    </div>

    <button class="btn btn-primary">Lanjut ke Detail</button>
    <a href="index.php?action=penjualan" class="btn btn-secondary">Batal</a>
  </form>
</div>
</body>
</html>
