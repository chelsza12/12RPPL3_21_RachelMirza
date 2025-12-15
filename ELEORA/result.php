<?php
session_start();
include "config.php";

/* ======================
   SIMPLE DUMMY LOGIC
====================== */
$skin_type = "Normal Skin";
$description = "Kulitmu berada dalam kondisi seimbang dan cenderung stabil.";

if(isset($_POST['oil'])){
    if($_POST['oil'] === "Sangat berminyak"){
        $skin_type = "Oily Skin";
        $description = "Kulit cenderung berminyak dan rentan jerawat.";
    }elseif($_POST['oil'] === "Kering"){
        $skin_type = "Dry Skin";
        $description = "Kulit cenderung kering dan membutuhkan hidrasi ekstra.";
    }
}

/* ambil produk rekomendasi */
$produk = mysqli_query($conn,"SELECT * FROM produk LIMIT 3");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Skin Analysis Result | Eleora</title>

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
    color:#7a42c4;
    text-decoration:none;
    font-weight:500;
}
.cart-icon{
    font-size:24px;
}
.logout-btn{
    border:2px solid #b88ae6;
    padding:10px 26px;
    border-radius:40px;
    font-weight:600;
}

/* SECTION */
.section{
    padding:70px 80px;
}

/* RESULT CARD */
.result-card{
    background:white;
    padding:60px;
    border-radius:38px;
    box-shadow:0 25px 60px rgba(122,66,196,.18);
}
.result-card h1{
    color:#5a2f9d;
    font-size:34px;
}
.result-card p{
    margin-top:14px;
    color:#7a5ca6;
    font-size:16px;
}

/* BADGE */
.badge{
    display:inline-block;
    margin-top:24px;
    background:#ede4fb;
    color:#7a42c4;
    padding:10px 26px;
    border-radius:28px;
    font-weight:600;
}

/* PRODUCTS */
.products{
    margin-top:50px;
}
.product-list{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:26px;
}
.product{
    background:#fff;
    padding:28px;
    border-radius:30px;
    box-shadow:0 18px 45px rgba(0,0,0,.08);
}
.product h4{
    color:#4f248f;
}
.product p{
    margin:10px 0;
    font-size:14px;
    color:#7a5ca6;
}
.price{
    font-weight:700;
    color:#7a42c4;
}
.product a{
    display:inline-block;
    margin-top:12px;
    background:#ede4fb;
    color:#7a42c4;
    padding:10px 24px;
    border-radius:26px;
    text-decoration:none;
    font-weight:600;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:40px;
    background:#b88ae6;
    padding:16px 46px;
    border-radius:40px;
    color:white;
    font-weight:600;
    text-decoration:none;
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
        <a href="cart.php"><span class="material-icons cart-icon">shopping_cart</span></a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<!-- RESULT -->
<div class="section">
    <div class="result-card">
        <h1>Skin Analysis Result</h1>
        <p>Berikut adalah hasil analisis berdasarkan jawabanmu:</p>

        <div class="badge"><?= $skin_type; ?></div>

        <p style="margin-top:20px;"><?= $description; ?></p>

        <!-- PRODUCT RECOMMENDATION -->
        <div class="products">
            <h3 style="color:#5a2f9d;margin-bottom:20px;">
                Recommended Products
            </h3>

            <div class="product-list">
                <?php while($p = mysqli_fetch_assoc($produk)): ?>
                <div class="product">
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

        <a href="shop.php" class="btn">Explore More Skincare</a>
    </div>
</div>

</body>
</html>
