<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <?php include 'app/views/layout/navbar.php'; ?>

  <h3>Edit Penjualan</h3>
  <hr>

  <form method="POST" action="index.php?action=update_penjualan">
    <input type="hidden" name="id_penjualan" value="<?= htmlspecialchars($data['id_penjualan']); ?>">

    <div class="mb-3">
      <label>ID Penjualan</label>
      <input type="text" class="form-control" value="<?= htmlspecialchars($data['id_penjualan']); ?>" disabled>
      <small class="text-muted">ID tidak bisa diubah.</small>
    </div>

    <div class="mb-3">
      <label>Tanggal Transaksi</label>
      <input type="date" name="tgl_transaksi" class="form-control"
             value="<?= htmlspecialchars($data['tgl_transaksi']); ?>" required>
    </div>

    <div class="mb-3">
      <label>Metode Pembayaran</label>
      <select name="metode_pembayaran" class="form-select" required>
        <option value="cash"     <?= ($data['metode_pembayaran']=='cash') ? 'selected' : ''; ?>>cash</option>
        <option value="qris"     <?= ($data['metode_pembayaran']=='qris') ? 'selected' : ''; ?>>qris</option>
        <option value="transfer" <?= ($data['metode_pembayaran']=='transfer') ? 'selected' : ''; ?>>transfer</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Total</label>
      <input type="text" class="form-control"
             value="Rp <?= number_format($data['total'], 0, ',', '.'); ?>" disabled>
      <small class="text-muted">Total otomatis dari detail penjualan.</small>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="index.php?action=penjualan" class="btn btn-secondary">Kembali</a>
  </form>

</div>
</body>
</html>
