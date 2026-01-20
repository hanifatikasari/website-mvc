<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Kasir</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <?php include 'app/views/layout/navbar.php'; ?>

  <h3>Edit Kasir</h3>

  <form method="POST" action="index.php?action=update_kasir">
    <input type="hidden" name="id_kasir" value="<?= $data['id_kasir']; ?>">

    <div class="mb-3">
      <label>Nama Kasir</label>
      <input type="text" name="nama_kasir" class="form-control" required
             value="<?= htmlspecialchars($data['nama_kasir']); ?>">
    </div>

    <div class="mb-3">
      <label>Username</label>
      <input type="text" name="username" class="form-control" required
             value="<?= htmlspecialchars($data['username']); ?>">
    </div>

    <div class="mb-3">
      <label>Role</label>
      <select name="role" class="form-select" required>
        <option value="kasir" <?= ($data['role']=='kasir')?'selected':''; ?>>kasir</option>
        <option value="admin" <?= ($data['role']=='admin')?'selected':''; ?>>admin</option>
      </select>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="index.php?action=kasir" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
