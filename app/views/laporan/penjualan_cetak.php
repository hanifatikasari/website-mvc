<!doctype html>
<html>
<head>
  <title>Laporan Penjualan</title>
</head>
<body onload="window.print()">


<h3 align="center">Laporan Penjualan</h3>

<p>
Periode:
<?= $tgl_awal ?: '-' ?> s/d <?= $tgl_akhir ?: '-' ?>
</p>

<table border="1" width="100%" cellpadding="6">
<tr>
  <th>No</th>
  <th>ID</th>
  <th>Tanggal</th>
  <th>Kasir</th>
  <th>Metode</th>
  <th>Total</th>
</tr>

<?php if (!empty($data)): ?>
<?php $no=1; foreach ($data as $d): ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= $d['id_penjualan'] ?></td>
  <td><?= $d['tgl_transaksi'] ?></td>
  <td><?= $d['nama_kasir'] ?></td>
  <td><?= $d['metode_pembayaran'] ?></td>
  <td>Rp <?= number_format($d['total'],0,',','.') ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
  <td colspan="6" align="center">Tidak ada data</td>
</tr>
<?php endif; ?>

<tr>
  <th colspan="5">TOTAL</th>
  <th>Rp <?= number_format($total,0,',','.') ?></th>
</tr>

</table>

</body>
</html>
