<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>
    <?php include "app/views/components/nav.php"; ?>

    <div class="container-dashboard">
        <div class="card">
            <h3>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>
            <p class="mt-4 text-muted">Ini adalah halaman dashboard admin. Anda dapat mengelola kategori dan catatan melalui menu di atas.</p>
        </div>
    </div>
</body>

</html>