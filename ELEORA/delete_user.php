<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include "config.php";

$id = $_GET['id'];

// hapus user
mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

header("Location: kelola_user.php");
exit;
