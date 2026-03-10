<?php
require 'cek_session.php';
include 'koneksi.php';

function bersih($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function halamanFeedback($judul, $tipe, $pesan, $detail, $tombol) {
    // $tombol = array of ['label' => '...', 'href' => '...']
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

// Validasi foto
if (empty($_FILES['foto']['name'])) {
    halamanFeedback(
        'Foto Harus Diisi', 'warning',
        'Upload foto barang wajib diisi.',
        '', [['label' => 'Kembali ke Form', 'href' => 'tambahDataBrg.php']]
    );
}

$allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
$max_size      = 2 * 1024 * 1024; // 2MB

if (!in_array($_FILES['foto']['type'], $allowed_types)) {
    halamanFeedback(
        'Format Foto Tidak Valid', 'warning',
        'Format yang diizinkan: JPG, JPEG, PNG, GIF.',
        '', [['label' => 'Kembali ke Form', 'href' => 'tambahDataBrg.php']]
    );
}

if ($_FILES['foto']['size'] > $max_size) {
    halamanFeedback(
        'Ukuran Foto Terlalu Besar', 'warning',
        'Ukuran foto maksimal adalah <strong>2MB</strong>.',
        '', [['label' => 'Kembali ke Form', 'href' => 'tambahDataBrg.php']]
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
        'Terjadi kesalahan saat menyimpan file foto.',
        '', [['label' => 'Kembali ke Form', 'href' => 'tambahDataBrg.php']]
    );
}

// Validasi email & password (jika diisi)
if (!empty($xemail) || !empty($xraw_password)) {
    if (empty($xemail)) {
        halamanFeedback(
            'Email Harus Diisi', 'warning',
            'Jika ingin membuat akun admin baru, <strong>email dan password harus diisi keduanya</strong>.',
            '', [['label' => 'Kembali ke Form', 'href' => 'tambahDataBrg.php']]
        );
    }
    if (empty($xraw_password) || strlen($xraw_password) < 10) {
        halamanFeedback(
            'Password Tidak Valid', 'warning',
            'Password harus diisi dan minimal <strong>10 karakter</strong>.',
            '', [['label' => 'Kembali ke Form', 'href' => 'tambahDataBrg.php']]
        );
    }
}

$hashed_password = !empty($xraw_password) ? password_hash($xraw_password, PASSWORD_BCRYPT) : null;

$sql  = "INSERT INTO barang (kode_brg, nama_barang, kategori, satuan, harga_beli, harga_jual, jumlah, tanggal_masuk, keterangan, foto, email, password)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ssssddisssss",
    $xkode_brg, $xnama_barang, $xkategori, $xsatuan,
    $xharga_beli, $xharga_jual, $xjumlah, $xtanggal_masuk,
    $xketerangan, $nama_file, $xemail, $hashed_password
);



if ($stmt->execute()) {
    $pesan_tambahan = !empty($xemail)
        ? 'Akun admin baru telah dibuat dan bisa digunakan untuk login.'
        : 'Data barang berhasil disimpan.';
    halamanFeedback(
        'Data Berhasil Disimpan', 'success',
        'Data barang <strong>' . htmlspecialchars($xnama_barang) . '</strong> telah berhasil ditambahkan.<br>' . $pesan_tambahan,
        '',
        [
            ['label' => 'Lihat Data',   'href' => 'tampilDataBrg.php'],
            ['label' => 'Tambah Lagi',  'href' => 'tambahDataBrg.php'],
        ]
    );
} else {
    halamanFeedback(
        'Gagal Menyimpan Data', 'error',
        'Terjadi kesalahan saat menyimpan data barang ke database.',
        'Error: ' . $stmt->error,
        [['label' => 'Kembali ke Form', 'href' => 'tambahDataBrg.php']]
    );
}

$stmt->close();
$koneksi->close();
