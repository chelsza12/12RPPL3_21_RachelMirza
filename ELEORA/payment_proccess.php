<?php
session_start();

if(!isset($_POST['payment'])){
    header("Location: checkout.php");
    exit;
}

$method = $_POST['payment'];
$total  = $_POST['total'] ?? 0;

/* DUMMY PROCESS */
$_SESSION['last_payment'] = [
    'method' => $method,
    'total'  => $total,
    'status' => 'Paid'
];

/* CLEAR CART */
unset($_SESSION['cart']);

/* REDIRECT */
header("Location: payment_success.php");
exit;
