<?php
session_start();

// proteksi halaman admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eleora Admin Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:#f5f0fa;
    display:flex;
    height:100vh;
}

/* SIDEBAR */
.sidebar{
    width:260px;
    background:#b99ade;
    padding:30px 25px;
    color:#fff;
    display:flex;
    flex-direction:column;
}

.sidebar .title{
    font-size:1.8rem;
    font-weight:600;
    margin-bottom:35px;
}

.menu a{
    display:block;
    padding:12px 16px;
    margin-bottom:10px;
    color:#fff;
    text-decoration:none;
    font-size:0.95rem;
    border-radius:10px;
    transition:.2s;
}

.menu a:hover{
    background:rgba(255,255,255,0.22);
}

.logout{
    margin-top:auto;
    padding:12px 16px;
    background:#8c6bb7;
    color:#fff;
    border-radius:10px;
    text-align:center;
    text-decoration:none;
}

/* MAIN CONTENT */
.main{
    flex:1;
    padding:35px 45px;
    overflow-y:auto;
}

.header{
    font-size:1.7rem;
    font-weight:600;
    color:#5a3e7a;
}

.subheader{
    margin-top:5px;
    color:#8269a9;
    font-size:0.95rem;
}

/* STAT CARDS */
.stats{
    margin-top:35px;
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:25px;
}

.card{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.07);
    transition:.25s;
}

.card:hover{
    transform:translateY(-4px);
}

.card-title{
    font-size:1rem;
    font-weight:500;
    color:#72549e;
    margin-bottom:10px;
}

.card-number{
    font-size:2.2rem;
    font-weight:700;
    color:#4a2d73;
}

/* RECENT ACTIVITY */
.section-title{
    margin-top:45px;
    font-size:1.2rem;
    font-weight:600;
    color:#5a3e7a;
    margin-bottom:15px;
}

.activity-box{
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 8px 20px rgba(0,0,0,0.06);
}

.activity-item{
    padding:15px 0;
    border-bottom:1px solid #eee;
    color:#6a5c82;
    font-size:0.95rem;
}

.activity-item:last-child{
    border-bottom:none;
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="title">Eleora Admin</div>

    <div class="menu">
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="kelola_user.php">Kelola User</a>
        <a href="kelola_produk.php">Kelola Produk</a>
        <a href="skin_records.php">Skin Analyst Records</a>
        <a href="orders.php">Order Management</a>
    </div>

    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="main">
    <div class="header">Dashboard Admin</div>
    <div class="subheader">Selamat datang, <?php echo $username; ?></div>

    <!-- STATISTIK -->
    <div class="stats">
        <div class="card">
            <div class="card-title">Total User</div>
            <div class="card-number">12</div>
        </div>

        <div class="card">
            <div class="card-title">Total Produk</div>
            <div class="card-number">8</div>
        </div>

        <div class="card">
            <div class="card-title">Skin Analysis</div>
            <div class="card-number">25</div>
        </div>
    </div>

    <!-- RECENT ACTIVITY -->
    <div class="section-title">Aktivitas Terbaru</div>
    <div class="activity-box">
        <div class="activity-item">User baru mendaftar</div>
        <div class="activity-item">Admin menambahkan produk baru</div>
        <div class="activity-item">Pembayaran order #1023 diterima</div>
        <div class="activity-item">Hasil skin analyst terbaru telah tersedia</div>
    </div>
</div>

</body>
</html>
