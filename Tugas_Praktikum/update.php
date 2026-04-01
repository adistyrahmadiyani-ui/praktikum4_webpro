<?php
include 'koneksi.php';
/** @var mysqli $conn */

if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    // Update data berdasarkan ID
    $sql = "UPDATE produk SET 
            nama  = '$nama', 
            harga = '$harga', 
            stok  = '$stok' 
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: beranda.php");
        exit;
    } else {
        die("Gagal Update: " . mysqli_error($conn));
    }
}
?>
