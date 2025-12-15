<?php
session_start();
include "config.php";

if(!isset($_GET['id'])){
    header("Location: shop.php");
    exit;
}

$id = (int)$_GET['id'];
$query = mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'");
$p = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?= $p['nama_produk']; ?> | Eleora</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
body{background:linear-gradient(180deg,#f6ecff,#fdfbff)}

/* NAVBAR */
.navbar{
    padding:30px 80px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.navbar h2{color:#7a42c4}
.navbar a{
    margin-left:34px;
    color:#7a42c4;
    text-decoration:none;
    font-weight:500;
}
.logout{
    border:2px solid #b88ae6;
    padding:10px 26px;
    border-radius:28px;
    font-weight:600;
}

/* DETAIL */
.section{
    padding:80px;
    display:flex;
    justify-content:center;
}
.card{
    background:white;
    width:900px;
    padding:65px;
    border-radius:40px;
    box-shadow:0 30px 70px rgba(0,0,0,.15);
}
.card h1{
    color:#5a2f9d;
    font-size:34px;
}
.price{
    font-size:24px;
    font-weight:700;
    color:#7a42c4;
    margin:18px 0;
}
.desc{
    margin-top:20px;
    color:#6b4ba3;
    line-height:1.9;
    font-size:15px;
}

/* INFO BLOCK */
.box{
    background:#f4eeff;
    padding:26px;
    border-radius:26px;
    margin-top:38px;
}
.box h3{
    color:#5a2f9d;
    margin-bottom:14px;
}
.box p{
    color:#6b4ba3;
    margin:8px 0;
}

/* BUTTON */
.action{
    margin-top:42px;
    display:flex;
    gap:20px;
}
.action a{
    text-decoration:none;
    padding:16px 36px;
    border-radius:28px;
    font-weight:600;
}
.cart{
    background:#7a42c4;
    color:white;
}
.back{
    background:#ede4fb;
    color:#7a42c4;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>Eleora</h2>
    <div>
        <a href="dashboard_user.php">Home</a>
        <a href="skin_analyst.php">Skin Analysis</a>
        <a href="shop.php">Shop</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<!-- PRODUCT DETAIL -->
<div class="section">
    <div class="card">

        <h1><?= $p['nama_produk']; ?></h1>
        <div class="price">
            Rp <?= number_format($p['harga'],0,',','.'); ?>
        </div>

        <!-- DESKRIPSI PANJANG -->
        <div class="desc">
            <?= nl2br($p['deskripsi']); ?>
        </div>

        <!-- MANFAAT -->
        <div class="box">
            <h3>Manfaat Produk</h3>
            <p>✔ Membantu merawat kesehatan kulit wajah</p>
            <p>✔ Menjaga kelembapan kulit sepanjang hari</p>
            <p>✔ Cocok untuk semua jenis kulit</p>
            <p>✔ Aman digunakan untuk pemakaian harian</p>
        </div>

        <!-- CARA PAKAI -->
        <div class="box">
            <h3>Cara Penggunaan</h3>
            <p>1. Bersihkan wajah terlebih dahulu</p>
            <p>2. Ambil produk secukupnya</p>
            <p>3. Aplikasikan secara merata ke wajah</p>
            <p>4. Gunakan pagi dan malam hari</p>
        </div>

        <!-- INFO TAMBAHAN -->
        <div class="box">
            <h3>Informasi Tambahan</h3>
            <p>✔ Telah teruji secara dermatologis</p>
            <p>✔ Cocok dikombinasikan dengan hasil Skin Analysis</p>
            <p>✔ Disarankan untuk pemakaian rutin</p>
        </div>

        <!-- BUTTON -->
        <div class="action">
            <a href="add_to_cart.php?id=<?= $p['id']; ?>" class="cart">
                Add to Cart
            </a>
            <a href="shop.php" class="back">
                Kembali ke Shop
            </a>
        </div>

    </div>
</div>

</body>
</html>
