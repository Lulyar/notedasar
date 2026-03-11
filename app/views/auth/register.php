<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>
    <div class="container-auth">
        <div class="card card-auth">
            <h2 class="card-header">Register Admin Baru</h2>

            <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form action="index.php?act=register-process" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
            </form>
            <hr>
            <div class="text-center">
                <a href="index.php">Sudah punya akun? Login</a>
            </div>
        </div>
    </div>
</body>

</html>