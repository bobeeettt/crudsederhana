<?php
require 'cek_session.php';
require 'koneksi.php';

$id = isset($_GET['kode']) ? (int) $_GET['kode'] : 0;

// Ambil nama foto dulu sebelum dihapus
$result = mysqli_query($koneksi, "SELECT foto FROM barang WHERE id = $id");
if ($result && $row = mysqli_fetch_assoc($result)) {
    $foto = $row['foto'];
}

$sql = "DELETE FROM barang WHERE id = $id";

if (mysqli_query($koneksi, $sql)) {
    // Hapus file foto jika ada
    if (!empty($foto) && file_exists('uploads/' . $foto)) {
        unlink('uploads/' . $foto);
    }
    header("Location: tampilDataBrg.php");
} else {
    echo "Error: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
