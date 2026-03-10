<?php
require 'cek_session.php';
include 'koneksi.php';

function bersih($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function halamanFeedback($judul, $tipe, $pesan, $detail, $tombol) {
    $tombolHtml = '';
    foreach ($tombol as $t) {
        $tombolHtml .= '<a href="' . $t['href'] . '" class="btn">' . $t['label'] . '</a>';
    }
    echo '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . $judul . ' - Sistem Inventaris</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-center">
    <div class="container-xs">
        <div class="identity">Sistem Inventaris Barang</div>
        <p class="status-title ' . $tipe . '">' . $judul . '</p>
        <p class="status-body">' . $pesan . '</p>';
    if ($detail) {
        echo '<div class="error-detail">' . $detail . '</div>';
    }
    echo '<div class="btn-row">' . $tombolHtml . '</div>
    </div>
</body>
</html>';
    exit;
}

$id             = (int) ($_POST['id'] ?? 0);
$foto_lama      = $_POST['foto_lama'] ?? '';
$xkode_brg      = bersih($_POST['kode_brg']      ?? '');
$xnama_barang   = bersih($_POST['nama_barang']   ?? '');
$xkategori      = bersih($_POST['kategori']      ?? '');
$xsatuan        = bersih($_POST['satuan']        ?? '');
$xharga_beli    = bersih($_POST['harga_beli']    ?? 0);
$xharga_jual    = bersih($_POST['harga_jual']    ?? 0);
$xjumlah        = bersih($_POST['jumlah']        ?? 0);
$xtanggal_masuk = bersih($_POST['tanggal_masuk'] ?? '');
$xketerangan    = bersih($_POST['keterangan']    ?? '');
$xemail         = bersih($_POST['email']         ?? '');
$xraw_password  = $_POST['password'] ?? '';

// Validasi password jika diisi
if (!empty($xraw_password) && strlen($xraw_password) < 10) {
    halamanFeedback(
        'Password Tidak Valid', 'warning',
        'Password harus minimal <strong>10 karakter</strong>.',
        '', [['label' => 'Kembali', 'href' => 'koreksiDataBrg.php?id=' . $id]]
    );
}

// Proses foto
$nama_file = $foto_lama; // default: pakai foto lama

if (!empty($_FILES['foto']['name'])) {
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $max_size      = 2 * 1024 * 1024;

    if (!in_array($_FILES['foto']['type'], $allowed_types)) {
        halamanFeedback(
            'Format Foto Tidak Valid', 'warning',
            'Format yang diizinkan: JPG, JPEG, PNG, GIF.',
            '', [['label' => 'Kembali', 'href' => 'koreksiDataBrg.php?id=' . $id]]
        );
    }
    if ($_FILES['foto']['size'] > $max_size) {
        halamanFeedback(
            'Ukuran Foto Terlalu Besar', 'warning',
            'Ukuran foto maksimal adalah <strong>2MB</strong>.',
            '', [['label' => 'Kembali', 'href' => 'koreksiDataBrg.php?id=' . $id]]
        );
    }

    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    $ext       = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $nama_file = uniqid('brg_', true) . '.' . strtolower($ext);
    $tujuan    = $upload_dir . $nama_file;

    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
        halamanFeedback(
            'Gagal Upload Foto', 'error',
            'Terjadi kesalahan saat menyimpan file foto baru.',
            '', [['label' => 'Kembali', 'href' => 'koreksiDataBrg.php?id=' . $id]]
        );
    }

    // Hapus foto lama jika ada dan berbeda
    if (!empty($foto_lama) && $foto_lama !== $nama_file && file_exists('uploads/' . $foto_lama)) {
        unlink('uploads/' . $foto_lama);
    }
}

// Build query UPDATE
// Tipe: s=kode, s=nama, s=kategori, s=satuan, d=hbeli, d=hjual, i=jml, s=tgl, s=ket, s=foto, s=email
if (!empty($xraw_password)) {
    $hashed_password = password_hash($xraw_password, PASSWORD_BCRYPT);
    $sql  = "UPDATE barang SET kode_brg=?, nama_barang=?, kategori=?, satuan=?, harga_beli=?, harga_jual=?, jumlah=?, tanggal_masuk=?, keterangan=?, foto=?, email=?, password=? WHERE id=?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ssssddisssss i",
        $xkode_brg, $xnama_barang, $xkategori, $xsatuan,
        $xharga_beli, $xharga_jual, $xjumlah, $xtanggal_masuk,
        $xketerangan, $nama_file, $xemail, $hashed_password, $id
    );
} else {
    $sql  = "UPDATE barang SET kode_brg=?, nama_barang=?, kategori=?, satuan=?, harga_beli=?, harga_jual=?, jumlah=?, tanggal_masuk=?, keterangan=?, foto=?, email=? WHERE id=?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ssssddissss i",
        $xkode_brg, $xnama_barang, $xkategori, $xsatuan,
        $xharga_beli, $xharga_jual, $xjumlah, $xtanggal_masuk,
        $xketerangan, $nama_file, $xemail, $id
    );
}

if ($stmt->execute()) {
    halamanFeedback(
        'Data Berhasil Diupdate', 'success',
        'Data barang <strong>' . htmlspecialchars($xnama_barang) . '</strong> telah berhasil diperbarui.',
        '',
        [
            ['label' => 'Lihat Data',  'href' => 'tampilDataBrg.php'],
            ['label' => 'Edit Lagi',   'href' => 'koreksiDataBrg.php?id=' . $id],
        ]
    );
} else {
    halamanFeedback(
        'Gagal Mengupdate Data', 'error',
        'Terjadi kesalahan saat memperbarui data ke database.',
        'Error: ' . $stmt->error,
        [['label' => 'Kembali', 'href' => 'koreksiDataBrg.php?id=' . $id]]
    );
}

$stmt->close();
$koneksi->close();
