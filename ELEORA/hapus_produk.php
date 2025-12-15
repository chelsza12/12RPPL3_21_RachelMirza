<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include "config.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM products WHERE id='$id'");

header("Location: kelola_produk.php");
exit;
?>
