<?php
session_start();

// proteksi admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include "config.php";

// ambil data user
$query = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola User | Eleora Admin</title>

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

/* CONTENT */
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

.table-box{
    margin-top:25px;
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.07);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    text-align:left;
    padding:14px;
    background:#e8d9fa;
    color:#4a2d73;
    font-weight:600;
    font-size:0.95rem;
}

td{
    padding:14px;
    border-bottom:1px solid #eee;
    color:#6a5c82;
    font-size:0.92rem;
}

.action-btn{
    padding:6px 12px;
    border-radius:7px;
    text-decoration:none;
    font-size:0.85rem;
    margin-right:5px;
}

.edit{
    background:#c9a8f0;
    color:#fff;
}

.delete{
    background:#b57edc;
    color:#fff;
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

<!-- MAIN CONTENT -->
<div class="main">

    <div class="header">Kelola User</div>

    <div class="table-box">
        <table>
            <tr>
                <th>ID</th>
                <th>Nama Pengguna</th>
                <th>Email</th>
                <th>Password</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['username']; ?></td>
                <td><?= $row['email']; ?></td>
                <td><?= $row['password']; ?></td>
                <td><?= $row['role']; ?></td>

                <td>
                    <a href="edit_user.php?id=<?= $row['id']; ?>" class="action-btn edit">Edit</a>
                    <a href="delete_user.php?id=<?= $row['id']; ?>" class="action-btn delete">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>
