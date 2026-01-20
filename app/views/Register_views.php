<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5" style="max-width:500px;">
    <h3 class="text-center">Register Kasir</h3>

    <form method="POST" action="index.php?action=register_process">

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
            <select name="role" class="form-select">
                <option value="kasir">Kasir</option>
                <option value="admin">Admin</option>
            </select>
        </div>


        <button class="btn btn-success w-100">Register</button>

        <p class="text-center mt-3">
            Sudah punya akun? <a href="index.php?action=login">Login</a>
        </p>

    </form>
</div>

</body>
</html>
