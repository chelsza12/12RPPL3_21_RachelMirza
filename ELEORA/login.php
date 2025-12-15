<?php
session_start();
require 'config.php';

$error = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // TANPA MD5 SESUAI DB

    // cek username / email
    $query = mysqli_query($conn,
        "SELECT * FROM users 
         WHERE username='$username' OR email='$username'"
    );

    if (mysqli_num_rows($query) === 1) {

        $data = mysqli_fetch_assoc($query);

        // Bandingkan password langsung
        if ($password === $data['password']) {

            $_SESSION['user_id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];

            if ($data['role'] == 'admin') {
                header("Location: dashboard_admin.php");
                exit;
            } else {
                header("Location: dashboard_user.php");
                exit;
            }

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Username atau email tidak ditemukan!";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Eleora — Login</title>

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#f3e9ff,#dbc5f7);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.card{
    background:#fff;
    width:380px;
    padding:40px 32px;
    border-radius:20px;
    box-shadow:0 10px 40px rgba(75,40,130,0.15);
    animation:fadeIn .6s ease;
}

@keyframes fadeIn{
    from{opacity:0;transform:translateY(20px)}
    to{opacity:1;transform:translateY(0)}
}

.brand{
    font-size:2rem;
    font-weight:600;
    text-align:center;
    color:#5b357f;
    margin-bottom:6px;
    letter-spacing:.5px;
}

.sub{
    text-align:center;
    color:#8868b4;
    margin-bottom:26px;
    font-size:0.95rem;
}

.input{
    width:100%;
    padding:13px 15px;
    border-radius:12px;
    border:1px solid #e4d3f9;
    margin-bottom:15px;
    font-size:0.95rem;
    outline:none;
    transition:.2s;
}

.input:focus{
    border-color:#b491dd;
    box-shadow:0 0 0 3px rgba(180,145,221,0.2);
}

.btn{
    width:100%;
    background:#b491dd;
    color:#fff;
    border:none;
    padding:13px;
    font-size:1rem;
    font-weight:600;
    border-radius:12px;
    cursor:pointer;
    transition:.2s;
}

.btn:hover{
    background:#a177d4;
}

.error{
    margin-top:12px;
    color:#b83b3b;
    text-align:center;
    font-size:0.9rem;
    background:#ffe3e3;
    padding:8px;
    border-radius:8px;
}

.footer{
    margin-top:20px;
    text-align:center;
    font-size:0.85rem;
    color:#775c9c;
}

.footer a{
    color:#6a10c5;
    text-decoration:none;
    font-weight:500;
}
</style>

</head>
<body>

<div class="card">

    <div class="brand">Eleora</div>
    <div class="sub">Masuk untuk mulai perawatan kulitmu 💜</div>

    <form action="" method="post">

        <input type="text" name="username" class="input" placeholder="Email atau Username" required>

        <input type="password" name="password" class="input" placeholder="Kata Sandi" required>

        <button type="submit" name="login" class="btn">Masuk</button>

        <?php if($error != "") { ?>
            <div class="error"><?php echo $error; ?></div>
        <?php } ?>

    </form>


</div>

</body>
</html>
