<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "modul_webpro";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Pastikan nama tabel 'Data_Mahasiswa' sama dengan yang ada di phpMyAdmin kamu
$sql = "SELECT * FROM datamahasiwa";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['id'] . "</td>
                <td>" . $row['NIM'] . "</td>
                <td>" . $row['Nama'] . "</td>
                <td>" . $row['Jurusan'] . "</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>Tidak ada data</td></tr>";
}

$conn->close();
?>
