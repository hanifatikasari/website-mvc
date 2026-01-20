<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
   <!-- Data Tables CSS -->
     <link rel="stylesheet" type="text/css" href="datatables/datatables.css"/>
     <script type="text/javascript" src="datatables/datatables.js"></script>

</head>
  <script type="text/javascript">
      $(document).ready(function(){
          $('#dt').DataTable();
      });
    </script>
<body>
<div class="container mt-4">
  <?php include 'app/views/layout/navbar.php'; ?>

  <h3>Daftar Penjualan</h3>
  <hr>

  <a href="index.php?action=tambah_penjualan" class="btn btn-success mb-3">Buat Transaksi Baru</a>

  <table id="dt" class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>ID Penjualan</th>
        <th>Tanggal</th>
        <th>Kasir</th>
        <th>Metode</th>
        <th>Total</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; foreach($data as $p): ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($p['id_penjualan']); ?></td>
        <td><?= htmlspecialchars($p['tgl_transaksi']); ?></td>
        <td><?= htmlspecialchars($p['nama_kasir']); ?></td>
        <td><?= htmlspecialchars($p['metode_pembayaran']); ?></td>
        <td>Rp <?= number_format($p['total'], 0, ',', '.'); ?></td>
        <td>
          <a class="btn btn-primary btn-sm"
             href="index.php?action=detail_penjualan&id_penjualan=<?= $p['id_penjualan']; ?>">
            Detail
          </a>

          <a class="btn btn-warning btn-sm"
            href="index.php?action=edit_penjualan&id_penjualan=<?= $p['id_penjualan']; ?>">
            Edit
          </a>

          <a class="btn btn-danger btn-sm"
             onclick="return confirm('Hapus transaksi ini? (hanya bisa jika belum ada detail)')"
             href="index.php?action=hapus_penjualan&id_penjualan=<?= $p['id_penjualan']; ?>">
            Hapus
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
