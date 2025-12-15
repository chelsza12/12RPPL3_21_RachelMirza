<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include "config.php";
$query = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Produk | Eleora Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0; padding:0; box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:#f5f0fa;
    display:flex;
    min-height:100vh;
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

/* MAIN */
.main{
    flex:1;
    padding:40px 50px;
}

.header{
    font-size:1.7rem;
    font-weight:600;
    color:#5a3e7a;
    margin-bottom:15px;
}

/* ADD BUTTON */
.add-btn{
    display:inline-block;
    padding:13px 20px;
    background:#b08cd8;
    color:white;
    border-radius:12px;
    text-decoration:none;
    font-weight:500;
    font-size:0.95rem;
    margin-top:10px;
    transition:.2s;
}

.add-btn:hover{
    background:#9d77c6;
}

/* TABLE BOX */
.table-box{
    margin-top:25px;
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.07);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    text-align:left;
    padding:16px;
    background:#e8d9fa;
    color:#4a2d73;
    font-weight:600;
    font-size:0.95rem;
}

td{
    padding:16px;
    border-bottom:1px solid #eee;
    color:#6a5c82;
    font-size:0.92rem;
}

/* ACTION BUTTONS */
.action-btn{
    padding:10px 18px;
    border-radius:12px;
    text-decoration:none;
    font-size:0.88rem;
    margin-right:14px;    /* lebih lega */
    display:inline-block;
}

.edit{
    background:#c9a8f0;
    color:#fff;
}

.delete{
    background:#b57edc;
    color:#fff;
}

.action-btn:hover{
    opacity:0.85;
}
</style>

</head>
<body>

<!-- SIDEBAR -->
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

<!-- MAIN -->
<div class="main">

    <div class="header">Kelola Produk</div>

    <a href="tambah_produk.php" class="add-btn">+ Tambah Produk</a>

    <div class="table-box">
        <table>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['product_name']; ?></td>
                <td><?= $row['category']; ?></td>
                <td>Rp <?= number_format($row['price'],0,",","."); ?></td>
                <td><?= strlen($row['description']) > 40 ? substr($row['description'],0,40)."..." : $row['description']; ?></td>

                <td>
                    <a href="edit_produk.php?id=<?= $row['id']; ?>" class="action-btn edit">Edit</a>
                    <a href="hapus_produk.php?id=<?= $row['id']; ?>" class="action-btn delete">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>
