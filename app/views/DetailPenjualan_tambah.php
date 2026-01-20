<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Tambah Detail</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <?php include 'app/views/layout/navbar.php'; ?>

  <h3>Tambah Item (Detail Penjualan)</h3>
  <hr>

  <div class="alert alert-secondary">
    ID Penjualan: <strong><?= htmlspecialchars($id_penjualan); ?></strong>
  </div>

  <form method="POST" action="index.php?action=simpan_detail">
    <div class="mb-3">
      <label>ID Detail</label>
      <input type="text" name="id_detail" class="form-control" placeholder="Contoh: DT00001" required>
    </div>

    <input type="hidden" name="id_penjualan" value="<?= htmlspecialchars($id_penjualan); ?>">

    <div class="mb-3">
      <label>Pilih Produk</label>
      <select name="id_produk" class="form-select" required>
        <option value="">-- Pilih Produk --</option>
        <?php foreach($listProduk as $p): ?>
          <option value="<?= $p['id_produk']; ?>">
            <?= htmlspecialchars($p['nama_produk']); ?>
            - <?= htmlspecialchars($p['nama_warna']); ?>
            - <?= htmlspecialchars($p['nama_ukuran']); ?>
            (Stok: <?= (int)$p['stok']; ?>)
          </option>
        <?php endforeach; ?>
      </select>
      <small class="text-muted">Harga otomatis dari tabel produk.</small>
    </div>

    <div class="mb-3">
      <label>Qty</label>
      <input type="number" name="qty" class="form-control" min="1" required>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="index.php?action=detail_penjualan&id_penjualan=<?= $id_penjualan; ?>" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
