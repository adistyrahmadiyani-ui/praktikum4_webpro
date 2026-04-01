<?php
include 'koneksi.php';

if (isset($_POST['daftar'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $whatsapp = $_POST['whatsapp'];
    
   
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    
    $query = "INSERT INTO users (username, email, whatsapp, password) 
              VALUES ('$username', '$email', '$whatsapp', '$password')";
/** @var mysqli $conn */
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registrasi Berhasil!'); window.location='login.php';</script>";
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <title>Daftar - Agrilink ID</title>

    <link rel="stylesheet" href="style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

</head>

<body>

<nav>
    <div class="navbar">

        <h2 class="logo">
            <a href="#">
                <i class='bx bxs-leaf'></i> Agrilink ID
            </a>
        </h2>

        <ul class="menu">
            <li><a href="#">Marketplace</a></li>
            <li><a href="#">Edukasi</a></li>
            <li><a href="login.php">Masuk</a></li>
            <li><a href="#" class="active">Daftar</a></li>
        </ul>

    </div>
</nav>

<div class="wrapper">

    <form method="POST">

        <h1>Daftar Akun</h1>

        <div class="input-box">
            <input type="text" name="username" placeholder="Username" required>
            <i class='bx bxs-user'></i>
        </div>

        <div class="input-box">
            <input type="email" name="email" placeholder="Alamat Email" required>
            <i class='bx bxs-envelope'></i>
        </div>

        <div class="input-box">
            <input type="text" name="whatsapp" placeholder="Nomor WhatsApp" required>
            <i class='bx bxs-phone'></i>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Password" required>
            <i class='bx bxs-lock-alt'></i>
        </div>

        <button type="submit" name="daftar" class="btn">Daftar</button>

        <div class="register-link">
            <p>Sudah punya akun? <a href="login.php">Login disini</a></p>
        </div>

    </form>

</div>

</body>
</html>