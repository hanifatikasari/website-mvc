<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Bukti Penjualan</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
    .title { font-size: 18px; font-weight: bold; margin-bottom: 6px; }
    .muted { color: #666; font-size: 11px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #333; padding: 6px; }
    th { background: #f2f2f2; }
    .right { text-align: right; }
  </style>
</head>
<body>
  <div class="title">Bukti Penjualan</div>
  <div class="muted">ID: <?= htmlspecialchars($penjualan['id_penjualan']); ?></div>
  <p>
    <strong>Tanggal:</strong> <?= htmlspecialchars($penjualan['tgl_transaksi']); ?><br>
    <strong>Metode:</strong> <?= htmlspecialchars($penjualan['metode_pembayaran']); ?> <br>
    <strong>Kasir:</strong> <?= htmlspecialchars($namaKasir); ?>
  <?php if (!empty($usernameKasir)) : ?>
    <span class="muted">(<?= htmlspecialchars($usernameKasir); ?>)</span>
  <?php endif; ?>
  </p>

  <table>
    <thead>
      <tr>
        <th style="width:30px;">No</th>
        <th>Produk</th>
        <th>Warna</th>
        <th>Ukuran</th>
        <th class="right" style="width:50px;">Qty</th>
        <th class="right" style="width:90px;">Harga</th>
        <th class="right" style="width:100px;">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; foreach($dataDetail as $d): ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($d['nama_produk']); ?></td>
        <td><?= htmlspecialchars($d['nama_warna']); ?></td>
        <td><?= htmlspecialchars($d['nama_ukuran']); ?></td>
        <td class="right"><?= (int)$d['qty']; ?></td>
        <td class="right">Rp <?= number_format($d['harga_satuan'],0,',','.'); ?></td>
        <td class="right">Rp <?= number_format($d['subtotal'],0,',','.'); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <th colspan="6" class="right">TOTAL</th>
        <th class="right">Rp <?= number_format($total,0,',','.'); ?></th>
      </tr>
    </tfoot>
  </table>

  <p class="muted" style="margin-top:10px;">Dibuat Oleh Web Resmi Kami -Zilva Fashion.</p>
</body>
</html>
