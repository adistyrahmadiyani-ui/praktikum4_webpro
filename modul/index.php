<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM datamahasiswa";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row['ID']."</td>
                            <td>".$row['NIM']."</td>
                            <td>".$row['NAMA']."</td>
                            <td>".$row['JURUSAN']."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Tidak ada data</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <br>
    <button onclick="location.href='form_input.html'">Tambah Data</button>
    <button onclick="location.href='update.html'">Update Data</button>
    <button onclick="location.href='delete.html'">Hapus Data</button>
</body>
</html>
