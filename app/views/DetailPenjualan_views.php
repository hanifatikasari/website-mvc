<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Detail Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <?php include 'app/views/layout/navbar.php'; ?>

  <h3>Detail Penjualan</h3>
  <hr>

  <div class="card mb-3">
    <div class="card-body">
      <p><strong>ID Penjualan:</strong> <?= htmlspecialchars($penjualan['id_penjualan']); ?></p>
      <p><strong>Tanggal:</strong> <?= htmlspecialchars($penjualan['tgl_transaksi']); ?></p>
      <p><strong>Metode:</strong> <?= htmlspecialchars($penjualan['metode_pembayaran']); ?></p>
    </div>
  </div>

  <a href="index.php?action=tambah_detail&id_penjualan=<?= $penjualan['id_penjualan']; ?>"
     class="btn btn-success mb-3">
    Tambah Item
  </a>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>No</th>
        <th>Produk</th>
        <th>Warna</th>
        <th>Ukuran</th>
        <th>Qty</th>
        <th>Harga</th>
        <th>Subtotal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; foreach($dataDetail as $d): ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($d['nama_produk']); ?></td>
        <td><?= htmlspecialchars($d['nama_warna']); ?></td>
        <td><?= htmlspecialchars($d['nama_ukuran']); ?></td>

        <td>
          <form action="index.php?action=update_qty_detail" method="POST" class="d-flex">
            <input type="hidden" name="id_detail" value="<?= $d['id_detail']; ?>">
            <input type="hidden" name="id_penjualan" value="<?= $penjualan['id_penjualan']; ?>">

            <input type="number" name="qty" value="<?= (int)$d['qty']; ?>" min="1"
                   class="form-control form-control-sm" style="width:90px;">
            <button class="btn btn-primary btn-sm ms-2">OK</button>
          </form>
        </td>

        <td>Rp <?= number_format($d['harga_satuan'], 0, ',', '.'); ?></td>
        <td>Rp <?= number_format($d['subtotal'], 0, ',', '.'); ?></td>

        <td>
          <a class="btn btn-danger btn-sm"
             onclick="return confirm('Hapus item ini?')"
             href="index.php?action=hapus_detail&id_detail=<?= $d['id_detail']; ?>&id_penjualan=<?= $penjualan['id_penjualan']; ?>">
            Hapus
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="alert alert-info">
    <strong>Total:</strong> Rp <?= number_format($total, 0, ',', '.'); ?>
  </div>

  <a href="index.php?action=penjualan" class="btn btn-secondary">Kembali</a>
  <hr>

  <form action="index.php?action=detail_kirim_bukti_email" method="POST" class="d-flex gap-2 mt-3">
    <input type="hidden" name="id_penjualan" value="<?= $penjualan['id_penjualan']; ?>">
    <input type="email" name="email" class="form-control" placeholder="email tujuan..." required>
    <button class="btn btn-primary">Kirim Bukti (PDF)</button>
  </form>


</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</div>
</body>
</html>
