<!doctype html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Produk</title>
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
<?php 

if (isset($_SESSION['username'])) {
    include 'app/views/layout/navbar.php';
}
?>
<hr>
    <h3>Daftar Produk</h3>
    <hr>
    <a href="index.php?action=tambah_produk" class="btn btn-success mb-3">Tambah Produk</a>

    <table id="dt" class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th scope="col">No</th>
                <th scope="col">Nama Produk</th>
                <th scope="col">Kategori</th>
                <th scope="col">Warna</th>
                <th scope="col">Ukuran</th>
                <th scope="col">Harga Satuan</th>
                <th scope="col">Stok</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php $nomor = 1; ?>
        <?php foreach ($data as $produk): ?>
        <tr>
            <th scope="row"><?php echo $nomor++;?></th>
            <td><?= htmlspecialchars($produk['nama_produk']); ?></td>
            <td><?= htmlspecialchars($produk['nama_kategori']); ?></td>
            <td><?= htmlspecialchars($produk['nama_warna']); ?></td>
            <td><?= htmlspecialchars($produk['nama_ukuran']); ?></td>
            <td><?= number_format($produk['harga_satuan'], 0, ',', '.'); ?></td>
            <td><?= $produk['stok']; ?></td>

            <td>
                <a href="index.php?action=edit_produk&id_produk=<?= $produk['id_produk']; ?>" 
                class="btn btn-warning btn-sm">Edit</a>

                <a href="index.php?action=hapus_produk&id_produk=<?= $produk['id_produk']; ?>" 
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin mau hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>


    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
