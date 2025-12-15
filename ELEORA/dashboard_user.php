<?php
session_start();
include "config.php";

// session aman
$_SESSION['user_name'] = $_SESSION['user_name'] ?? 'Eleora User';

// produk
$recommended = mysqli_query($conn, "SELECT * FROM produk LIMIT 4");
$all_produk   = mysqli_query($conn, "SELECT * FROM produk");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard | Eleora</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}
body{
    background:linear-gradient(180deg,#f6ecff,#fdfbff);
}

/* NAVBAR */
.navbar{
    padding:26px 80px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.logo{
    font-size:24px;
    font-weight:700;
    color:#7a42c4;
}
.nav-menu{
    display:flex;
    align-items:center;
    gap:36px;
}
.nav-menu a{
    text-decoration:none;
    color:#7a42c4;
    font-weight:500;
}
.nav-menu a:hover{
    color:#5a2f9d;
}
.cart-icon{
    font-size:24px;
}
.logout-btn{
    border:2px solid #b88ae6;
    padding:10px 26px;
    border-radius:40px;
    font-weight:600;
    transition:.3s;
}
.logout-btn:hover{
    background:#b88ae6;
    color:white;
}

/* SECTION */
.section{
    padding:70px 80px;
}

/* WELCOME */
.welcome{
    background:white;
    padding:70px;
    text-align:center;
    border-radius:40px;
    box-shadow:0 25px 60px rgba(122,66,196,.18);
}
.welcome h1{
    color:#5a2f9d;
    font-size:36px;
}
.welcome p{
    margin-top:16px;
    color:#7a5ca6;
}
.welcome a{
    display:inline-block;
    margin-top:36px;
    background:#b88ae6;
    padding:16px 48px;
    border-radius:40px;
    color:white;
    text-decoration:none;
    font-weight:600;
}

/* PRODUCTS */
.products h3{
    color:#5a2f9d;
    margin-bottom:28px;
    font-size:22px;
}
.product-list{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:28px;
}
.product{
    background:white;
    padding:28px;
    border-radius:30px;
    box-shadow:0 18px 45px rgba(0,0,0,.08);
    transition:.3s;
}
.product:hover{
    transform:translateY(-8px);
    box-shadow:0 30px 70px rgba(122,66,196,.25);
}
.product h4{
    color:#4f248f;
    font-size:18px;
}
.product p{
    margin:12px 0;
    font-size:14px;
    color:#7a5ca6;
}
.price{
    font-weight:700;
    color:#7a42c4;
    margin-bottom:12px;
}
.product a{
    display:inline-block;
    background:#ede4fb;
    color:#7a42c4;
    padding:10px 26px;
    border-radius:24px;
    text-decoration:none;
    font-weight:600;
}

/* ALL PRODUCT SECTION */
.all-products{
    margin-top:90px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">ELEORA</div>
    <div class="nav-menu">
        <a href="dashboard_user.php">Home</a>
        <a href="skin_analyst.php">Skin Analysis</a>
        <a href="shop.php">Shop</a>

        <a href="cart.php" title="Cart">
<span class="material-icons cart-icon">shopping_cart</span>
    </a>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<!-- WELCOME -->
<div class="section">
    <div class="welcome">
        <h1>Welcome, <?= $_SESSION['user_name']; ?> ✨</h1>
        <p>
            Analisis kondisi kulitmu dan temukan skincare
            terbaik yang paling cocok untukmu bersama Eleora.
        </p>
        <a href="skin_analyst.php">Mulai Skin Analysis</a>
    </div>
</div>

<!-- RECOMMENDED -->
<div class="section products">
    <h3>Recommended For You</h3>
    <div class="product-list">
        <?php while($p = mysqli_fetch_assoc($recommended)): ?>
        <div class="product">
            <h4><?= $p['nama_produk']; ?></h4>
            <p><?= substr($p['deskripsi'],0,90); ?>...</p>
            <div class="price">Rp <?= number_format($p['harga'],0,',','.'); ?></div>
            <a href="product_detail.php?id=<?= $p['id']; ?>">View Details</a>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- ALL PRODUCTS -->
<div class="section products all-products">
    <h3>Explore All Products</h3>
    <div class="product-list">
        <?php while($p = mysqli_fetch_assoc($all_produk)): ?>
        <div class="product">
            <h4><?= $p['nama_produk']; ?></h4>
            <p><?= substr($p['deskripsi'],0,100); ?>...</p>
            <div class="price">Rp <?= number_format($p['harga'],0,',','.'); ?></div>
            <a href="product_detail.php?id=<?= $p['id']; ?>">View Details</a>
        </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
