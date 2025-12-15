<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include "config.php";

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($q);

if (!$user) {
    echo "User tidak ditemukan.";
    exit;
}

if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    mysqli_query($conn, "UPDATE users SET 
        username='$username',
        email='$email',
        password='$password',
        role='$role'
    WHERE id='$id'");

    header("Location: kelola_user.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit User - Eleora Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:#f2edf8;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px;
}

/* CARD */
.card{
    width:500px;
    background:white;
    padding:35px;
    border-radius:22px;
    box-shadow:0 15px 40px rgba(165,140,200,0.22);
    animation:fade .4s ease;
}

@keyframes fade{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

/* TITLE */
.title{
    font-size:1.6rem;
    font-weight:600;
    text-align:center;
    color:#5b3f7a;
    margin-bottom:25px;
}

/* INPUT GROUP */
label{
    font-size:0.9rem;
    font-weight:500;
    color:#79629f;
    margin-bottom:4px;
    display:block;
}

input, select{
    width:100%;
    padding:13px;
    border:1px solid #d8c7ef;
    border-radius:12px;
    font-size:0.95rem;
    margin-bottom:18px;
    background:#faf7ff;
    transition:.2s;
}

input:focus, select:focus{
    border-color:#b08cd8;
    box-shadow:0 0 0 3px rgba(187,157,230,0.25);
    outline:none;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    background:#b08cd8;
    color:white;
    border:none;
    font-weight:600;
    border-radius:12px;
    font-size:1rem;
    cursor:pointer;
    transition:.2s;
}

button:hover{
    background:#9d77cc;
}

/* Back */
.back{
    display:block;
    text-align:center;
    margin-top:18px;
    color:#6d4b99;
    text-decoration:none;
    font-size:0.95rem;
}
.back:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<div class="card">
    <div class="title">Edit User</div>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" value="<?= $user['username']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= $user['email']; ?>" required>

        <label>Password</label>
        <input type="text" name="password" value="<?= $user['password']; ?>" required>

        <label>Role</label>
        <select name="role">
            <option value="user" <?= $user['role']=='user'?'selected':''; ?>>User</option>
            <option value="admin" <?= $user['role']=='admin'?'selected':''; ?>>Admin</option>
        </select>

        <button type="submit" name="update">Update User</button>
    </form>

    <a href="kelola_user.php" class="back">← Kembali ke Kelola User</a>
</div>

</body>
</html>
