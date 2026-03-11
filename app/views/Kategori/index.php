<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>
    <?php include "app/views/components/nav.php"; ?>

    <div class="container">
        <div class="card">
            <div class="d-flex justify-between align-center mb-4">
                <h2>Daftar Kategori</h2>
                <a href="index.php?act=kategori-tambah" class="btn btn-primary">Tambah</a>
            </div>

            <?php if (isset($_SESSION['success_msg'])): ?>
                <div class="alert alert-success mt-4 mb-4">
                    <?= $_SESSION['success_msg']; ?>
                </div>
                <?php unset($_SESSION['success_msg']); ?>
            <?php endif; ?>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th class="text-center w-50">No.</th>
                            <th>Nama Kategori</th>
                            <th>Dibuat Oleh</th>
                            <th class="text-center w-200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (count($data_kategori) > 0):
                            foreach ($data_kategori as $row): ?>
                                <tr>
                                    <td class="text-center w-50">
                                        <?= $no ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['nama_kategori']) ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['nama_admin']) ?>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="index.php?act=kategori-edit&id=<?= $row['id'] ?>" class="btn btn-primary">Edit</a>
                                            <a href="index.php?act=kategori-hapus&id=<?= $row['id'] ?>" class="btn btn-red" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                $no++;
                            endforeach;
                        else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada kategori.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>