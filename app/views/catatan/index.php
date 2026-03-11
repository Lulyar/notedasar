<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Catatan</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>
    <?php include "app/views/components/nav.php"; ?>

    <div class="container">
        <div class="card">
            <div class="d-flex justify-between align-center mb-4">
                <h2>Daftar Catatan</h2>
                <a href="index.php?act=catatan-tambah" class="btn btn-primary">Tambah Catatan Baru</a>
            </div>

            <?php if (isset($_SESSION['success_msg'])): ?>
                <div class="alert alert-success mb-4">
                    <?= $_SESSION['success_msg']; ?>
                </div>
                <?php unset($_SESSION['success_msg']); ?>
            <?php endif; ?>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th class="text-center w-50">No.</th>
                            <th>Judul Catatan</th>
                            <th>Isi Catatan</th>
                            <th>Kategori</th>
                            <th>Dibuat Oleh</th>
                            <th class="text-center w-200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (count($data_catatan) > 0):
                            foreach ($data_catatan as $row): ?>
                                <tr>
                                    <td class="text-center w-50">
                                        <?= $no ?>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($row['judul']) ?></strong>
                                    </td>
                                    <td>
                                        <!-- Menampilkan sebagian isi agar tabel tidak terlalu panjang -->
                                        <?= nl2br(htmlspecialchars(substr($row['isi'], 0, 50) . (strlen($row['isi']) > 50 ? '...' : ''))) ?>
                                    </td>
                                    <td>
                                        <?= $row['nama_kategori'] ? htmlspecialchars($row['nama_kategori']) : '<span class="text-muted">Tidak ada</span>' ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['nama_admin']) ?>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="index.php?act=catatan-edit&id=<?= $row['id'] ?>" class="btn btn-primary">Edit</a>
                                            <a href="index.php?act=catatan-hapus&id=<?= $row['id'] ?>" class="btn btn-red" onclick="return confirm('Yakin ingin menghapus catatan ini?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                $no++;
                            endforeach;
                        else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada catatan.<br>Silakan tambah catatan baru!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>