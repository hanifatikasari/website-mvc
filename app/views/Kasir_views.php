<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Daftar Kasir</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Data Tables CSS -->
      <link rel="stylesheet" type="text/css" href="datatables/datatables.css"/>
      <script type="text/javascript" src="datatables/datatables.js"></script>
</head>
  <script type="text/javascript">
        $(document).ready(function(){
            $('table').DataTable();
        });
      </script>
<body>
<div class="container mt-4">
  <?php 

    if (isset($_SESSION['username'])) {
        include 'app/views/layout/navbar.php';
    }
  ?>

  <h3>Daftar Kasir</h3>
  <a href="index.php?action=tambah_kasir" class="btn btn-success mb-3">Tambah Kasir</a>

  <table id="dt" class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Username</th>
        <th>Role</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no=1; foreach($data as $k): ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($k['nama_kasir']); ?></td>
        <td><?= htmlspecialchars($k['username']); ?></td>
        <td><?= htmlspecialchars($k['role']); ?></td>
        <td>
          <a class="btn btn-warning btn-sm" href="index.php?action=edit_kasir&id_kasir=<?= $k['id_kasir']; ?>">Edit</a>
          <a class="btn btn-danger btn-sm"
             onclick="return confirm('Hapus kasir ini?')"
             href="index.php?action=hapus_kasir&id_kasir=<?= $k['id_kasir']; ?>">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
