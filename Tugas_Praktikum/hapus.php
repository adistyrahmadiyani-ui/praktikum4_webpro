<?php
include 'koneksi.php';
/** @var mysqli $conn */

// 1. Ambil ID dari URL (edit.php?id=...)
$id = $_GET['id'] ?? '';

// 2. Validasi: Jangan jalankan jika ID kosong
if (!empty($id)) {
    
    // 3. Eksekusi perintah hapus
    // Pastikan nama tabel 'produk' dan nama kolom 'id' sudah benar
    $query = "DELETE FROM produk WHERE id = '$id'";
    $hasil = mysqli_query($conn, $query);

    if ($hasil) {
        // Jika berhasil, langsung balik ke beranda
        header("Location: beranda.php");
        exit;
    } else {
        // Jika gagal karena error database, tampilkan pesannya
        die("Gagal menghapus data: " . mysqli_error($conn));
    }

} else {
    // Jika ID tidak ditemukan di URL
    echo "<script>alert('ID tidak ditemukan!'); window.location='beranda.php';</script>";
}
?>
