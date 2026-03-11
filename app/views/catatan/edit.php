<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Catatan</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>
    <?php include "app/views/components/nav.php"; ?>

    <div class="container">
        <div class="card">
            <div class="d-flex justify-between align-center mb-4">
                <h2>Edit Catatan</h2>
                <a href="index.php?act=catatan" class="btn btn-primary">Kembali</a>
            </div>

            <?php if (isset($_SESSION['error_msg'])): ?>
                <div class="alert alert-danger mb-4">
                    <?= $_SESSION['error_msg']; ?>
                </div>
                <?php unset($_SESSION['error_msg']); ?>
            <?php endif; ?>

            <form action="index.php?act=catatan-edit-proses" method="POST">
                <input type="hidden" name="id" value="<?= htmlspecialchars($catatan['id']) ?>">

                <div class="form-group">
                    <label>Judul Catatan</label>
                    <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($catatan['judul']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Pilih Kategori</label>
                    <select name="kategori_id" class="form-control">
                        <option value="">-- Tanpa Kategori --</option>
                        <?php if (isset($data_kategori) && count($data_kategori) > 0): ?>
                            <?php foreach ($data_kategori as $kat): ?>
                                <option value="<?= htmlspecialchars($kat['id']) ?>" <?= ($catatan['kategori_id'] == $kat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Isi Catatan</label>
                    <textarea name="isi" class="form-control" rows="5" required><?= htmlspecialchars($catatan['isi']) ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Catatan</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>