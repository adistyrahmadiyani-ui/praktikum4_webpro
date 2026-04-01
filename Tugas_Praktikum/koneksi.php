<?php
$conn = mysqli_connect("localhost", "root", "", "agrilink_db");

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>
