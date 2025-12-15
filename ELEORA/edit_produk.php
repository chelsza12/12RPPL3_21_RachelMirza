<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
include "config.php";

$id = $_GET['id'];
$q  = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$produk = mysqli_fetch_assoc($q);

if (!$produk){ echo "Produk tidak ditemukan"; exit; }

if (isset($_POST['update'])) {
    $name  = $_POST['product_name'];
    $cat   = $_POST['category'];
    $price = $_POST['price'];
    $desc  = $_POST['description'];

    mysqli_query($conn, "UPDATE products SET 
        product_name='$name',
        category='$cat',
        price='$price',
        description='$desc'
    WHERE id='$id'");

    header("Location: kelola_produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Produk</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body{font-family:'Poppins',sans-serif;background:#f2edf8;padding:40px;display:flex;justify-content:center;}
.card{
    width:520px;background:white;padding:35px;border-radius:22px;
    box-shadow:0 15px 40px rgba(165,140,200,0.18);
}
h2{text-align:center;color:#563e78;margin-bottom:20px;font-weight:600;}
label{color:#725b98;font-size:0.9rem;font-weight:500;display:block;margin-bottom:6px;}
input,textarea{
    width:100%;padding:12px;border-radius:12px;border:1px solid #d8c7ef;
    background:#f9f6ff;margin-bottom:18px;font-size:0.95rem;
}
button{
    width:100%;padding:14px;background:#b08cd8;color:#fff;border:none;
    border-radius:12px;font-size:1rem;font-weight:600;cursor:pointer;
}
button:hover{background:#9f79cd;}
a{text-align:center;display:block;margin-top:14px;color:#6b4a98;text-decoration:none;}
</style>
</head>
<body>

<div class="card">
<h2>Edit Produk</h2>

<form method="POST">
    <label>Nama Produk</label>
    <input type="text" name="product_name" value="<?= $produk['product_name']; ?>" required>

    <label>Kategori</label>
    <input type="text" name="category" value="<?= $produk['category']; ?>" required>

    <label>Harga</label>
    <input type="number" name="price" value="<?= $produk['price']; ?>" required>

    <label>Deskripsi</label>
    <textarea name="description" rows="4"><?= $produk['description']; ?></textarea>

    <button type="submit" name="update">Update Produk</button>
</form>

<a href="kelola_produk.php">← Kembali</a>
</div>

</body>
</html>
