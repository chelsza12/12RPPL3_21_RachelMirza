<?php
include 'config.php';

// Ambil semua data order
$query = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Management</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f2e9ff;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #c8a2ff;
            height: 100vh;
            padding: 30px;
            box-sizing: border-box;
            color: white;
            position: fixed;
        }

        .sidebar h2 {
            margin: 0 0 40px 0;
            font-size: 26px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px 0;
            text-decoration: none;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .sidebar a:hover {
            opacity: 0.7;
        }

        .logout-btn {
            margin-top: 40px;
            background: #9f6cff;
            padding: 12px;
            text-align: center;
            border-radius: 10px;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            padding: 40px;
            width: 100%;
        }

        h1 {
            color: #5a3d8f;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #e3ccff;
            padding: 12px;
            text-align: left;
            color: #5a3d8f;
            font-weight: bold;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .btn-delete {
            background: #d68bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            cursor: pointer;
        }

        .btn-delete:hover {
            background: #c472ff;
        }

        .status-box {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 13px;
            color: white;
        }

        .paid { background: #7cc27c; }
        .shipped { background: #6bb4ff; }
        .done { background: #b28cff; }
        .pending { background: #ffb26b; }

    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Eleora Admin</h2>

    <a href="dashboard_admin.php">Dashboard</a>
    <a href="kelola_user.php">Kelola User</a>
    <a href="kelola_produk.php">Kelola Produk</a>
    <a href="skin_records.php">Skin Analyst Records</a>
    <a href="order_management.php"><b>Order Management</b></a>

    <a class="logout-btn" href="logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <h1>Order Management</h1>

    <div class="card">

        <table>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Produk ID</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Metode</th>
                <th>Alamat</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($query)) { ?>

            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['user_id']; ?></td>
                <td><?= $row['produk_id']; ?></td>
                <td><?= $row['jumlah']; ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                <td><?= $row['metode_pembayaran']; ?></td>
                <td><?= $row['alamat_pengiriman']; ?></td>

                <td>
                    <?php
                        $status = $row['status'];
                        $class = "";

                        if ($status == "dibayar") $class = "paid";
                        else if ($status == "dikirim") $class = "shipped";
                        else if ($status == "selesai") $class = "done";
                        else $class = "pending";
                    ?>
                    <span class="status-box <?= $class ?>"><?= $status ?></span>
                </td>

                <td><?= $row['tanggal_pesan']; ?></td>

                <td>
                    <a href="hapus_order.php?id=<?= $row['id']; ?>">
                    </a>
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>
</div>

</body>
</html>
