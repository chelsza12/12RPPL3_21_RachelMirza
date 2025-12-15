<?php
session_start();
include "config.php";

$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){
    header("Location: cart.php");
    exit;
}

$total = 0;
$items = [];

foreach($cart as $id => $qty){
    $id = (int)$id;
    $q = mysqli_query($conn,"SELECT * FROM produk WHERE id=$id");
    if(mysqli_num_rows($q)){
        $p = mysqli_fetch_assoc($q);
        $p['qty'] = $qty;
        $p['subtotal'] = $p['harga'] * $qty;
        $total += $p['subtotal'];
        $items[] = $p;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Payment | Eleora</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;box-sizing:border-box;font-family:Poppins}
body{background:#f7f0ff}

.container{
    max-width:520px;
    margin:60px auto;
    background:white;
    padding:40px;
    border-radius:28px;
    box-shadow:0 20px 40px rgba(0,0,0,.1);
}

h1{color:#5a2f9d;margin-bottom:24px}

.item{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
    color:#5a2f9d;
}
.total{
    font-weight:700;
    font-size:18px;
    margin:20px 0;
    color:#7a42c4;
}

/* FORM */
label{
    display:block;
    margin-top:14px;
    color:#6a4fb3;
    font-weight:500;
}
input,select{
    width:100%;
    padding:12px 16px;
    margin-top:6px;
    border-radius:14px;
    border:1.8px solid #e0d4fa;
}
input[type=file]{padding:10px}

button{
    margin-top:26px;
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:#7a42c4;
    color:white;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="container">
    <h1>Payment</h1>

    <?php foreach($items as $i): ?>
        <div class="item">
            <span><?= htmlspecialchars($i['nama_produk']) ?> x<?= $i['qty'] ?></span>
            <span>Rp <?= number_format($i['subtotal'],0,',','.') ?></span>
        </div>
    <?php endforeach; ?>

    <div class="total">
        Total: Rp <?= number_format($total,0,',','.') ?>
    </div>

    <form action="payment_process.php" method="post" enctype="multipart/form-data">

        <label>Metode Pembayaran</label>
        <select name="method" required>
            <option value="">-- Pilih Metode --</option>
            <option value="Transfer Bank">Transfer Bank</option>
            <option value="E-Wallet">E-Wallet</option>
        </select>

        <label>Nama Bank / E-Wallet</label>
        <input type="text" name="bank" required placeholder="BCA / BRI / DANA / OVO">

        <label>No Rekening / No Tujuan</label>
        <input type="text" name="rekening" required placeholder="08xxxx / 1234567890">

        <label>Upload Bukti Transfer</label>
        <input type="file" name="bukti" accept="image/*" required>

        <button type="submit">Kirim Pembayaran</button>
    </form>
</div>

</body>
</html>
      
""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""""