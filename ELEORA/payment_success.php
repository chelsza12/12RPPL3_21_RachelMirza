<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Payment Success | Eleora</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
*{
    box-sizing:border-box;
    font-family:Poppins,sans-serif;
}
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(180deg,#f6ecff,#fdfbff);
}

/* CARD */
.card{
    background:#fff;
    padding:50px 60px;
    border-radius:36px;
    text-align:center;
    box-shadow:0 30px 70px rgba(122,66,196,.25);
    animation:fadeUp .7s ease forwards;
    opacity:0;
}

/* SVG CHECK */
.checkmark{
    width:90px;
    height:90px;
    margin:0 auto 25px;
}
.checkmark circle{
    stroke:#7a42c4;
    stroke-width:6;
    fill:none;
    stroke-dasharray:283;
    stroke-dashoffset:283;
    animation:circle 0.6s ease-out forwards;
}
.checkmark path{
    stroke:#7a42c4;
    stroke-width:6;
    fill:none;
    stroke-dasharray:70;
    stroke-dashoffset:70;
    animation:check 0.4s ease-out .6s forwards;
}

@keyframes circle{
    to{stroke-dashoffset:0}
}
@keyframes check{
    to{stroke-dashoffset:0}
}

/* TEXT */
h1{
    margin:0;
    color:#5a2f9d;
    font-size:28px;
}
p{
    margin-top:10px;
    color:#7a5ca6;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:30px;
    padding:14px 38px;
    border-radius:30px;
    background:linear-gradient(135deg,#7a42c4,#b88ae6);
    color:white;
    text-decoration:none;
    font-weight:600;
}

/* FADE */
@keyframes fadeUp{
    from{opacity:0;transform:translateY(20px)}
    to{opacity:1;transform:translateY(0)}
}
</style>
</head>

<body>

<div class="card">

    <!-- SVG CHECK -->
    <svg class="checkmark" viewBox="0 0 100 100">
        <circle cx="50" cy="50" r="45"></circle>
        <path d="M28 52 L45 68 L72 36"></path>
    </svg>

    <h1>Payment Successful</h1>
    <p>Your skincare order has been placed successfully</p>

    <a href="dashboard_user.php" class="btn">
        Back to Dashboard
    </a>

</div>

</body>
</html>
