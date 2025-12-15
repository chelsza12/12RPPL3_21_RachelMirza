<?php
session_start();
include "config.php";

$produk = mysqli_query($conn,"SELECT * FROM produk");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Shop | Eleora</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
*{
    margin:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}
body{
    background:linear-gradient(180deg,#f6ecff,#fdfbff);
}

/* NAVBAR USER */
.navbar{
    padding:28px 80px;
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
.cart-icon{
    font-size:22px;
}
.logout-btn{
    padding:10px 26px;
    border:2px solid #b88ae6;
    border-radius:30px;
    font-weight:600;
}

/* SECTION */
.section{
    padding:70px 80px;
}

/* PRODUCTS */
.products{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
    gap:26px;
}
.card{
    background:#fff;
    padding:28px;
    border-radius:26px;
    box-shadow:0 15px 40px rgba(0,0,0,.12);
}
.card h4{
    color:#5a2f9d;
    margin-bottom:10px;
}
.card p{
    color:#7a5ca6;
    font-size:14px;
    margin-bottom:14px;
}
.price{
    font-weight:700;
    color:#7a42c4;
    margin-bottom:16px;
}
.card a{
    display:inline-block;
    background:#ede4fb;
    color:#7a42c4;
    padding:10px 24px;
    border-radius:24px;
    text-decoration:none;
    font-weight:600;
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
        <a href="cart.php">
        <span class="material-icons cart-icon">shopping_cart</span></a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<!-- PRODUCT LIST -->
<div class="section">
    <div class="products">
        <?php while($p = mysqli_fetch_assoc($produk)): ?>
        <div class="card">
            <h4><?= $p['nama_produk']; ?></h4>
            <p><?= substr($p['deskripsi'],0,90); ?>...</p>
            <div class="price">
                Rp <?= number_format($p['harga'],0,',','.'); ?>
            </div>

            <a href="product_detail.php?id=<?= $p['id']; ?>">
                View Details
            </a>
        </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
