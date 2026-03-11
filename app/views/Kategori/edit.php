<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>
    <?php include "app/views/components/nav.php"; ?>

    <div class="container">
        <div class="card">
            <div class="d-flex justify-between align-center mb-4">
                <h2>Edit Kategori</h2>
                <a href="index.php?act=kategori" class="btn btn-primary">Kembali</a>
            </div>

            <?php if (isset($_SESSION['error_msg'])): ?>
                <div class="alert alert-danger mt-4 mb-4">
                    <?= $_SESSION['error_msg']; ?>
                </div>
                <?php unset($_SESSION['error_msg']); ?>
            <?php endif; ?>

            <form action="index.php?act=kategori-edit-proses" method="POST">
                <input type="hidden" name="id" value="<?= htmlspecialchars($kategori['id']) ?>">

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($kategori['nama_kategori']) ?>" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Kategori</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>