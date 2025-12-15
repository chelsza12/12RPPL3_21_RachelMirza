<?php
session_start();
include "config.php";

/* CART DATA */
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

/* CART COUNT (BADGE) */
$cartCount = 0;
if (isset($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Cart | Eleora</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
*{margin:0;box-sizing:border-box;font-family:Poppins}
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

/* CART ICON BADGE */
.cart-wrap{
    position:relative;
    display:inline-block;
}
.cart-badge{
    position:absolute;
    top:-6px;
    right:-10px;
    background:#ff3d3d;
    color:white;
    font-size:11px;
    padding:3px 6px;
    border-radius:50%;
    font-weight:600;
}

/* SECTION */
.section{
    padding:80px;
}
.card{
    background:white;
    padding:55px;
    border-radius:40px;
    box-shadow:0 30px 70px rgba(0,0,0,.15);
}
.card h1{
    color:#5a2f9d;
    margin-bottom:30px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:18px;
    text-align:left;
}
th{
    color:#7a42c4;
    border-bottom:2px solid #eee;
}
td{
    color:#6b4ba3;
}
.total-row td{
    font-weight:700;
}

/* BUTTON */
.btn-row{
    margin-top:35px;
    display:flex;
    justify-content:flex-end;
    gap:18px;
}
.btn{
    padding:14px 34px;
    border-radius:30px;
    font-weight:600;
    text-decoration:none;
}
.checkout{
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

        <a href="cart.php" class="cart-wrap">
            <span class="material-icons">shopping_cart</span>
            <?php if($cartCount > 0): ?>
                <span class="cart-badge"><?= $cartCount ?></span>
            <?php endif; ?>
        </a>

        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<!-- CART -->
<div class="section">
    <div class="card">

        <h1>Your Cart</h1>

        <?php if(empty($cart)): ?>
            <p>Keranjang masih kosong.</p>
        <?php else: ?>

        <table>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>

            <?php
            $total = 0;
            foreach($cart as $id=>$qty):
                $pr = mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'");
                $p = mysqli_fetch_assoc($pr);
                $sub = $p['harga'] * $qty;
                $total += $sub;
            ?>
            <tr>
                <td><?= $p['nama_produk']; ?></td>
                <td>Rp <?= number_format($p['harga'],0,',','.'); ?></td>
                <td><?= $qty; ?></td>
                <td>Rp <?= number_format($sub,0,',','.'); ?></td>
            </tr>
            <?php endforeach; ?>

            <tr class="total-row">
                <td colspan="3">Total</td>
                <td>Rp <?= number_format($total,0,',','.'); ?></td>
            </tr>
        </table>

        <div class="btn-row">
            <a href="shop.php" class="btn back">Continue Shopping</a>
            <a href="checkout.php" class="btn checkout">Checkout</a>
        </div>

        <?php endif; ?>

    </div>
</div>

</body>
</html>
