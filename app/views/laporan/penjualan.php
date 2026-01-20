<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Penjualan</title>
  <!-- Data Tables CSS -->
     <link rel="stylesheet" type="text/css" href="datatables/datatables.css"/>
     <script type="text/javascript" src="datatables/datatables.js"></script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
 <script type="text/javascript">
    $(document).ready(function(){
        $('#dt').DataTable();
    });
  </script>
<body>

<div class="container mt-4">
<?php include 'app/views/layout/navbar.php'; ?>

<h4>Laporan Penjualan</h4>
<hr>

<form method="get" class="row g-2 mb-3">
  <input type="hidden" name="action" value="laporan_penjualan">

  <div class="col-md-3">
    <input type="date" name="tgl_awal" value="<?= $tgl_awal ?>" class="form-control">
  </div>

  <div class="col-md-3">
    <input type="date" name="tgl_akhir" value="<?= $tgl_akhir ?>" class="form-control">
  </div>

  <div class="col-md-6">
    <button class="btn btn-primary">Tampilkan</button>


  </div>
</form>

<table id="dt" class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>No</th>
      <th>ID</th>
      <th>Tanggal</th>
      <th>Kasir</th>
      <th>Metode</th>
      <th>Total</th>
    </tr>
  </thead>
  <tbody>
    <?php $no=1; foreach($data as $d): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $d['id_penjualan'] ?></td>
      <td><?= $d['tgl_transaksi'] ?></td>
      <td><?= $d['nama_kasir'] ?></td>
      <td><?= $d['metode_pembayaran'] ?></td>
      <td>Rp <?= number_format($d['total'],0,',','.') ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
  <tfoot>
    <tr>
      <th colspan="5" class="text-end">TOTAL</th>
      <th>Rp <?= number_format($total,0,',','.') ?></th>
    </tr>
  </tfoot>
</table>
    <a target="_blank"
       href="index.php?action=cetak_laporan_penjualan&tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>" 
       class="btn btn-success">
       Cetak
    </a>
    <a href="index.php?action=unduh_laporan_penjualan
        &tgl_awal=<?= $tgl_awal ?>
        &tgl_akhir=<?= $tgl_akhir ?>"
        class="btn btn-success">
        Unduh PDF
    </a>


</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
