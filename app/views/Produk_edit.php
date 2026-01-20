<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
  <h3>Edit Produk</h3>

  <form method="POST" action="index.php?action=update_produk">

      <div class="mb-3">
          <label>ID Produk</label>
          <input type="text" name="id_produk" class="form-control" value="<?= $data['id_produk']; ?>" required>
      </div>

      <input type="hidden" name="id_lama" value="<?= $data['id_produk']; ?>">

      <div class="mb-3">
          <label>Nama Produk</label>
          <input type="text" name="nama_produk" class="form-control" value="<?= $data['nama_produk']; ?>" required>
      </div>

      <div class="mb-3">
        <label>Kategori</label>
        <select name="id_kategori" class="form-select" required>
          <?php foreach($listKategori as $k): ?>
            <option value="<?= $k['id_kategori']; ?>"
              <?= ($k['id_kategori'] == $data['id_kategori']) ? 'selected' : ''; ?>>
              <?= $k['nama_kategori']; ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Warna</label>
        <select name="id_warna" class="form-select" required>
          <?php foreach($listWarna as $w): ?>
            <option value="<?= $w['id_warna']; ?>"
              <?= ($w['id_warna'] == $data['id_warna']) ? 'selected' : ''; ?>>
              <?= $w['nama_warna']; ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Ukuran</label>
        <select name="id_ukuran" class="form-select" required>
          <?php foreach($listUkuran as $u): ?>
            <option value="<?= $u['id_ukuran']; ?>"
              <?= ($u['id_ukuran'] == $data['id_ukuran']) ? 'selected' : ''; ?>>
              <?= $u['nama_ukuran']; ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
          <label>Harga Satuan</label>
          <input type="number" name="harga_satuan" class="form-control" min="0" step="0.01"
                 value="<?= $data['harga_satuan']; ?>" required>
      </div>

      <div class="mb-3">
          <label>Stok</label>
          <input type="number" name="stok" class="form-control" min="0"
                 value="<?= $data['stok']; ?>" required>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="index.php?action=produk" class="btn btn-secondary">Kembali</a>

  </form>

</div>
</body>
</html>
