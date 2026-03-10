<?php
require 'cek_session.php';
include 'koneksi.php';

$data = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - Sistem Inventaris</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="identity">
            Sistem Inventaris Barang oleh Robert Ang | A12.2024.07160
        </div>

        <div class="page-header">
            <h2>Daftar Data Barang</h2>
            <div class="btn-group">
                <a href="tambahDataBrg.php" class="btn">Tambah Data</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Jumlah</th>
                        <th>Tgl Masuk</th>
                        <th>Keterangan</th>
                        <th colspan="2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($data) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($data)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td>
                                <?php if (!empty($row['foto']) && file_exists('uploads/' . $row['foto'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($row['foto']) ?>" alt="Foto" class="foto-thumb">
                                <?php else: ?>
                                    <span class="foto-placeholder">No Foto</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($row['kode_brg']) ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                            <td><?= htmlspecialchars($row['kategori']) ?></td>
                            <td><?= htmlspecialchars($row['satuan']) ?></td>
                            <td>Rp <?= number_format($row['harga_beli'], 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.') ?></td>
                            <td><?= $row['jumlah'] ?></td>
                            <td><?= $row['tanggal_masuk'] ?></td>
                            <td><?= htmlspecialchars($row['keterangan']) ?></td>
                            <td><a href="koreksiDataBrg.php?id=<?= $row['id'] ?>" class="action-link">Edit</a></td>
                            <td><a href="hapusDataBrg.php?kode=<?= $row['id'] ?>" class="action-link delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="13" class="no-data">Tidak ada data barang tersedia.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
