<?php
include 'koneksi.php';
/** @var mysqli $conn */

$id = $_GET['id']; // Ambil ID dari URL

$query = mysqli_query($conn, "SELECT * FROM produk WHERE id = '$id'");
$p = mysqli_fetch_assoc($query);

if (!$p) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<form action="update.php" method="POST">
    <!-- Hidden ID agar update.php tahu baris mana yang diubah -->
    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">

    Nama: <input type="text" name="nama" value="<?php echo $p['nama']; ?>"><br>
    Harga: <input type="number" name="harga" value="<?php echo $p['harga']; ?>"><br>
    Stok: <input type="number" name="stok" value="<?php echo $p['stok']; ?>"><br>
    
    <button type="submit" name="simpan">Simpan Perubahan</button>
</form>
