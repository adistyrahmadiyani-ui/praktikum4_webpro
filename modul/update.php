<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "modul_webpro";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["ID"];
    $nim = $_POST["NIM"];
    $nama = $_POST["NAMA"];
    $jurusan = $_POST["JURUSAN"];

   
    $sql = "UPDATE datamahasiswa SET NIM=?, Nama=?, Jurusan=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    
    
    $stmt->bind_param("sssi", $nim, $nama, $jurusan, $id);

    if ($stmt->execute()) {
        header("Location: index.php"); 
        exit();
    } else {
        echo "Gagal memperbarui data: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>
