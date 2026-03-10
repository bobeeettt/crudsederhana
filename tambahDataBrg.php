<?php require 'cek_session.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Barang - Sistem Inventaris</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-center">
    <div class="container-sm">
        <div class="identity">
            Sistem Informasi Inventaris Barang oleh Robert Ang | A12.2024.07160
        </div>

        <h2 class="page-title">Input Data Barang</h2>

        <form action="simpanDataBrg.php" method="POST" enctype="multipart/form-data" id="formTambah">
            <div class="form-group">
                <label>Kode Barang *</label>
                <input type="text" name="kode_brg" required>
            </div>

            <div class="form-group">
                <label>Nama Barang *</label>
                <input type="text" name="nama_barang" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori">
            </div>

            <div class="form-group">
                <label>Satuan</label>
                <input type="text" name="satuan" placeholder="pcs, kg, liter, dll">
            </div>

            <div class="form-group">
                <label>Harga Beli</label>
                <input type="number" name="harga_beli" min="0" value="0">
            </div>

            <div class="form-group">
                <label>Harga Jual</label>
                <input type="number" name="harga_jual" min="0" value="0">
            </div>

            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" name="jumlah" min="0" value="1">
            </div>

            <div class="form-group">
                <label>Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk">
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan"></textarea>
            </div>

            <div class="form-group">
                <label>Foto Barang *</label>
                <input type="file" name="foto" id="inputFoto" accept="image/*" required>
                <div class="field-note">Format: JPG, JPEG, PNG, GIF. Maks 2MB.</div>
                <img id="foto-preview" src="#" alt="Preview Foto">
            </div>

            <div class="section-divider">
                <h3>Buat Akun Admin Baru (Opsional)</h3>
                <p>Isi bagian ini HANYA jika ingin membuat akun admin baru yang bisa login ke sistem.
                Untuk input barang biasa, <strong>kosongkan saja</strong> bagian email dan password.</p>
            </div>

            <div class="form-group">
                <label>Email (Opsional)</label>
                <input type="email" name="email" placeholder="email@example.com">
                <div class="field-note">Kosongkan jika hanya input barang biasa.</div>
            </div>

            <div class="form-group">
                <label>Password (Opsional - minimal 10 karakter)</label>
                <input type="password" name="password" minlength="10" placeholder="Minimal 10 karakter">
                <div class="field-note">Isi jika ingin barang ini bisa digunakan untuk login sebagai admin.</div>
            </div>

            <div class="btn-group-form">
                <button type="submit" class="btn">Simpan Data</button>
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

        document.getElementById('formTambah').addEventListener('submit', function (e) {
            e.preventDefault();
            const kode  = document.querySelector('[name="kode_brg"]').value;
            const nama  = document.querySelector('[name="nama_barang"]').value;
            const email = document.querySelector('[name="email"]').value;
            const password  = document.querySelector('[name="password"]').value;

            let pesan = `Simpan data barang?\n\nKode : ${kode}\nNama : ${nama}`;
            if (email && password) {
                pesan += `\n\nPerhatian: Akun admin baru akan dibuat.\nEmail: ${email}`;
            }
            if (confirm(pesan)) this.submit();
        });
    </script>
</body>
</html>
