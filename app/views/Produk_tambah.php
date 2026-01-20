<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Tambah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-4">
    <h3>Tambah Produk</h3>

    <form method="post" action="index.php?action=simpan_produk">

      <div class="mb-3">
        <label>ID Produk</label>
        <input type="text" name="id_produk" class="form-control" required placeholder="Contoh: PD00001">
      </div>

      <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Kategori</label>
        <select name="id_kategori" class="form-select" required>
          <option value="">-- Pilih Kategori --</option>
          <?php foreach($listKategori as $k): ?>
            <option value="<?= $k['id_kategori']; ?>"><?= $k['nama_kategori']; ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Warna</label>
        <select name="id_warna" class="form-select" required>
          <option value="">-- Pilih Warna --</option>
          <?php foreach($listWarna as $w): ?>
            <option value="<?= $w['id_warna']; ?>"><?= $w['nama_warna']; ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Ukuran</label>
        <select name="id_ukuran" class="form-select" required>
          <option value="">-- Pilih Ukuran --</option>
          <?php foreach($listUkuran as $u): ?>
            <option value="<?= $u['id_ukuran']; ?>"><?= $u['nama_ukuran']; ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Harga Satuan</label>
        <input type="number" name="harga_satuan" class="form-control" min="0" step="0.01" required>
      </div>

      <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" min="0" value="0" required>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="index.php?action=produk" class="btn btn-secondary">Kembali</a>
    </form>

  </div>
</body>
</html>
