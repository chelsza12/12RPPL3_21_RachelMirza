<?php
include 'config.php';

$query = "SELECT * FROM skin_records ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skin Analyst Records | Eleora Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f7eefe;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #b98cd9;
            height: 100vh;
            padding: 35px 25px;
            box-sizing: border-box;
            position: fixed;
            color: white;
        }

        .sidebar h2 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 45px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            margin: 18px 0;
            font-size: 16px;
        }

        .sidebar a:hover {
            opacity: 0.9;
        }

        .logout {
            position: absolute;
            bottom: 30px;
            left: 25px;
            right: 25px;
            background: #9c6acb;
            padding: 12px 0;
            text-align: center;
            border-radius: 12px;
            font-weight: 500;
        }

        /* CONTENT */
        .content {
            margin-left: 270px;
            padding: 40px 40px;
            width: calc(100% - 270px);
        }

        h1 {
            font-size: 32px;
            margin-bottom: 25px;
            color: #5a3c78;
        }

        /* CARD */
        .card {
            background: white;
            padding: 25px;
            border-radius: 22px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #e2cafa;
            padding: 15px;
            text-align: left;
            font-size: 15px;
            color: #4a2e63;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        /* BUTTON */
        .btn-hapus {
            background: #c77dff;
            color: white;
            padding: 8px 20px;
            border-radius: 14px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-hapus:hover {
            background: #aa66dd;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Eleora Admin</h2>

    <a href="dashboard_admin.php">Dashboard</a>
    <a href="kelola_user.php">Kelola User</a>
    <a href="kelola_produk.php">Kelola Produk</a>
    <a href="skin_records.php"><b>Skin Analyst Records</b></a>
    <a href="orders.php">Order Management</a>

    <a class="logout" href="logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">
    <h1>Skin Analyst Records</h1>

    <div class="card">
        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Skin Type</th>
                <th>Concerns</th>
                <th>Result</th>
                <th>Aksi</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['skin_type'] ?></td>
                <td><?= $row['concerns'] ?></td>
                <td><?= $row['result'] ?></td>

                <td>
                    <a class="btn-hapus" 
                       href="hapus_skin_record.php?id=<?= $row['id'] ?>"
                       onclick="return confirm('Yakin hapus data ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

            <?php } ?>

        </table>
    </div>
</div>

</body>
</html>
