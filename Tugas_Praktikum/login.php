<?php
include 'koneksi.php';
session_start();

$error = "";

if (isset($_POST['login'])) {
/** @var mysqli $conn */
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];

            header("Location: beranda.php");
            exit;
        }
    }

    $error = "Username atau Password salah!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk - Agrilink ID</title>

    <link rel="stylesheet" href="style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>

<body class="bg-login">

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
            <li><a href="#" class="active">Masuk</a></li>
            <li><a href="Registrasi.php">Daftar</a></li>
        </ul>
    </div>
</nav>

<div class="wrapper">
    <form method="POST">

        <h1>Login</h1>

        <?php if ($error != ""): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="input-box">
            <input type="text" name="username" placeholder="Username" required>
            <i class='bx bxs-user'></i>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Password" required>
            <i class='bx bxs-lock-alt'></i>
        </div>

        <div class="remember-forgot">
            <label><input type="checkbox"> Ingat Saya</label>
        </div>

        <button type="submit" name="login" class="btn">Masuk</button>

        <div class="register-link">
            <p>Belum punya akun? <a href="Registrasi.php">Daftar Sekarang</a></p>
        </div>

    </form>
</div>

</body>
</html>
