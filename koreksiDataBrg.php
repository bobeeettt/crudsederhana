<?php
require 'cek_session.php';
include 'koneksi.php';

$id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$query  = "SELECT * FROM barang WHERE id = $id";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Error query: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan dengan ID: " . $id);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Barang - Sistem Inventaris</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-center">
    <div class="container-sm">
        <div class="identity">
            Sistem Inventaris Barang oleh Robert Ang | A12.2024.07160
        </div>

        <h2 class="page-title">Edit Data Barang</h2>

        <form action="simpanKoreksiDataBrg.php" method="POST" enctype="multipart/form-data" id="formEdit">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">
            <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($data['foto']) ?>">

            <div class="form-group">
                <label>Kode Barang *</label>
                <input type="text" name="kode_brg" value="<?= htmlspecialchars($data['kode_brg']) ?>" required>
            </div>

            <div class="form-group">
                <label>Nama Barang *</label>
                <input type="text" name="nama_barang" value="<?= htmlspecialchars($data['nama_barang']) ?>" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" value="<?= htmlspecialchars($data['kategori']) ?>">
            </div>

            <div class="form-group">
                <label>Satuan</label>
                <input type="text" name="satuan" value="<?= htmlspecialchars($data['satuan']) ?>">
            </div>

            <div class="form-group">
                <label>Harga Beli</label>
                <input type="number" name="harga_beli" min="0" value="<?= htmlspecialchars($data['harga_beli']) ?>">
            </div>

            <div class="form-group">
                <label>Harga Jual</label>
                <input type="number" name="harga_jual" min="0" value="<?= htmlspecialchars($data['harga_jual']) ?>">
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" min="0" value="<?= htmlspecialchars($data['jumlah']) ?>">
            </div>

            <div class="form-group">
                <label>Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" value="<?= htmlspecialchars($data['tanggal_masuk']) ?>">
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan"><?= htmlspecialchars($data['keterangan']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Foto Barang</label>
                <?php if (!empty($data['foto']) && file_exists('uploads/' . $data['foto'])): ?>
                    <div style="margin-bottom:10px;">
                        <img src="uploads/<?= htmlspecialchars($data['foto']) ?>" alt="Foto saat ini" style="max-width:150px; border-radius:8px; border:2px solid #D4C4B0;">
                        <p class="field-note">Foto saat ini. Upload baru untuk mengganti.</p>
                    </div>
                <?php endif; ?>
                <input type="file" name="foto" id="inputFoto" accept="image/*">
                <div class="field-note">Kosongkan jika tidak ingin mengganti foto. Format: JPG, JPEG, PNG, GIF. Maks 2MB.</div>
                <img id="foto-preview" src="#" alt="Preview Foto">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>">
            </div>

            <div class="form-group">
                <label>Password Baru (Opsional)</label>
                <input type="password" name="password" minlength="10" placeholder="Kosongkan jika tidak ingin mengubah password">
                <div class="field-note">Isi hanya jika ingin mengubah password (minimal 10 karakter).</div>
            </div>

            <div class="btn-group-form">
                <button type="submit" class="btn">Update Data</button>
                <a href="tampilDataBrg.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('inputFoto').addEventListener('change', function () {
            const preview = document.getElementById('foto-preview');
            const file = this.files[0];
            if (file) {
                preview.style.display = 'block';
                preview.src = URL.createObjectURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
    </script>
</body>
</html>
