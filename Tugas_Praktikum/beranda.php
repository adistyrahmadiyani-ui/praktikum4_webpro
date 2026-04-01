<?php
include 'koneksi.php';
/** @var mysqli $conn */

// Biar error gak nongol di tampilan (optional tapi disaranin)
error_reporting(0);

// CREATE
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($conn, "INSERT INTO produk 
    (nama, kategori, harga, stok, deskripsi)
    VALUES 
    ('$nama','$kategori','$harga','$stok','$deskripsi')");

    header("Location: beranda.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Agrilink Marketplace</title>
    <link rel="stylesheet" href="beranda.css">

    <style>
        .modal:target {
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>

<body>

<nav>
    <div class="navbar">
        <h2 class="logo"><a href="#">🌿 Agrilink ID</a></h2>
        <ul>
            <li><a class="active">Marketplace</a></li>
            <li><a href="#">Edukasi</a></li>
            <li><a href="#uploadModal" class="btn-sell">+ Jual Panen</a></li>
        </ul>
    </div>
</nav>

<div class="container">

    <!-- MODAL -->
    <div id="uploadModal" class="modal">
        <div class="modal-content">
            <a href="#" class="close-btn">&times;</a>

            <h2>Upload Hasil Panen</h2>

            <form method="POST">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option>Bijian</option>
                        <option>Sayuran</option>
                        <option>Buah</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi"></textarea>
                </div>

                <button type="submit" name="tambah" class="submit-btn">
                    Posting
                </button>
            </form>
        </div>
    </div>

    <!-- PRODUK -->
    <div class="product-grid">

    <?php
    $data = mysqli_query($conn, "SELECT * FROM produk");

    if ($data && mysqli_num_rows($data) > 0) {
        while ($p = mysqli_fetch_assoc($data)) {
    ?>

        <div class="card">
            <img src="https://source.unsplash.com/300x200/?farm" class="card-img">

            <div class="card-body">
                <span class="category-tag">
                    <?php echo $p['kategori'] ?? ''; ?>
                </span>

                <h3 class="card-title">
                    <?php echo $p['nama'] ?? ''; ?>
                </h3>

                <p class="card-price">
                    Rp <?php echo number_format($p['harga'] ?? 0); ?>/kg
                </p>

                <p class="card-stock">
                    Stok: <?php echo $p['stok'] ?? 0; ?> kg
                </p>

                <p style="font-size:13px; color:#555;">
                    <?php echo $p['deskripsi'] ?? ''; ?>
                </p>

                <br>

                <!-- FIX LINK -->
                <a href="edit.php?id=<?php echo $p['id'] ?? 0; ?>">Edit</a> |
                <a href="hapus.php?id=<?php echo $p['id'] ?? 0; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </div>
        </div>

    <?php
        }
    } else {
        echo "<p style='color:white;'>Belum ada produk</p>";
    }
    ?>

    </div>

</div>
    <link rel="stylesheet" href="style1.css">

</body>
</html>