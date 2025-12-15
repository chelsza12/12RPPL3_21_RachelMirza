<?php
session_start();
include "config.php";

if(!isset($_SESSION['cart'])){
    header("Location: cart.php");
    exit;
}

$method = $_POST['method'];
$bank   = $_POST['bank'];
$rek    = $_POST['rekening'];
$total  = 0;

/* HITUNG TOTAL */
foreach($_SESSION['cart'] as $id=>$qty){
    $q = mysqli_query($conn,"SELECT harga FROM produk WHERE id=".(int)$id);
    if(mysqli_num_rows($q)){
        $p = mysqli_fetch_assoc($q);
        $total += $p['harga'] * $qty;
    }
}

/* UPLOAD BUKTI */
$buktiName = "";
if(isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0){
    $ext = pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION);
    $buktiName = "bukti_" . time() . "." . $ext;
    move_uploaded_file($_FILES['bukti']['tmp_name'], "uploads/" . $buktiName);
}

/* SIMPAN KE DB */
mysqli_query($conn,"INSERT INTO pembayaran VALUES(
    NULL,
    '$method',
    '$bank',
    '$rek',
    '$total',
    '$buktiName',
    NOW()
)");

/* CLEAR CART */
unset($_SESSION['cart']);

header("Location: payment_success.php");
exit;
