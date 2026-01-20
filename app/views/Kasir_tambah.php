<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Tambah Kasir</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <?php include 'app/views/layout/navbar.php'; ?>

  <h3>Tambah Kasir</h3>

  <form method="POST" action="index.php?action=simpan_kasir">
    <div class="mb-3">
      <label>Nama Kasir</label>
      <input type="text" name="nama_kasir" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Role</label>
      <select name="role" class="form-select" required>
        <option value="kasir">kasir</option>
        <option value="admin">admin</option>
      </select>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="index.php?action=kasir" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
