<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Skin Analysis | Eleora</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}
body{
    background:linear-gradient(180deg,#f6ecff,#fdfbff);
}

/* NAVBAR */
.navbar{
    padding:26px 80px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.logo{
    font-size:24px;
    font-weight:700;
    color:#7a42c4;
}
.nav-menu{
    display:flex;
    align-items:center;
    gap:36px;
}
.nav-menu a{
    text-decoration:none;
    color:#7a42c4;
    font-weight:500;
}
.cart-icon{
    font-size:24px;
}
.logout-btn{
    border:2px solid #b88ae6;
    padding:10px 26px;
    border-radius:40px;
    font-weight:600;
    text-decoration:none;
}

/* SECTION */
.section{
    padding:70px 80px;
}

/* CARD */
.card{
    background:white;
    padding:60px;
    border-radius:38px;
    box-shadow:0 25px 60px rgba(122,66,196,.18);
}
.card h1{
    color:#5a2f9d;
    font-size:34px;
}
.card p{
    margin-top:10px;
    color:#7a5ca6;
}

/* QUESTIONS */
.form-group{
    margin-top:40px;
}
.form-group h3{
    color:#5a2f9d;
    margin-bottom:18px;
    font-size:18px;
}
.options{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:18px;
}
.option{
    background:#f3eaff;
    padding:18px 22px;
    border-radius:20px;
}
.option input{
    margin-right:10px;
}

/* SUBMIT */
.btn{
    margin-top:60px;
    background:#b88ae6;
    padding:18px 54px;
    border-radius:40px;
    border:none;
    color:white;
    cursor:pointer;
    font-weight:600;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">ELEORA</div>
    <div class="nav-menu">
        <a href="dashboard_user.php">Home</a>
        <a href="skin_analyst.php">Skin Analysis</a>
        <a href="shop.php">Shop</a>
        <a href="cart.php"><span class="material-icons cart-icon">shopping_cart</span></a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<!-- CONTENT -->
<div class="section">
    <div class="card">
        <h1>Skin Analysis</h1>
        <p>Jawab pertanyaan berikut untuk mengetahui kondisi kulitmu.</p>

        <form action="result.php" method="post">

            <!-- Q1 -->
            <div class="form-group">
                <h3>1. Seberapa berminyak wajahmu di siang hari?</h3>
                <div class="options">
                    <label class="option"><input type="radio" name="oil" required> Sangat berminyak</label>
                    <label class="option"><input type="radio" name="oil"> Normal</label>
                    <label class="option"><input type="radio" name="oil"> Kering</label>
                </div>
            </div>

            <!-- Q2 -->
            <div class="form-group">
                <h3>2. Kondisi pori-pori wajahmu?</h3>
                <div class="options">
                    <label class="option"><input type="radio" name="pore" required> Besar</label>
                    <label class="option"><input type="radio" name="pore"> Normal</label>
                    <label class="option"><input type="radio" name="pore"> Kecil</label>
                </div>
            </div>

            <!-- Q3 -->
            <div class="form-group">
                <h3>3. Masalah kulit yang sering muncul?</h3>
                <div class="options">
                    <label class="option"><input type="checkbox"> Jerawat</label>
                    <label class="option"><input type="checkbox"> Komedo</label>
                    <label class="option"><input type="checkbox"> Flek hitam</label>
                    <label class="option"><input type="checkbox"> Kusam</label>
                </div>
            </div>

            <!-- Q4 -->
            <div class="form-group">
                <h3>4. Reaksi kulit setelah cuci muka?</h3>
                <div class="options">
                    <label class="option"><input type="radio" name="afterwash" required> Ketarik</label>
                    <label class="option"><input type="radio" name="afterwash"> Nyaman</label>
                    <label class="option"><input type="radio" name="afterwash"> Berminyak</label>
                </div>
            </div>

            <!-- Q5 -->
            <div class="form-group">
                <h3>5. Apakah kulit mudah kemerahan?</h3>
                <div class="options">
                    <label class="option"><input type="radio" name="sensitive" required> Ya</label>
                    <label class="option"><input type="radio" name="sensitive"> Tidak</label>
                </div>
            </div>

            <!-- Q6 -->
            <div class="form-group">
                <h3>6. Seberapa sering jerawat muncul?</h3>
                <div class="options">
                    <label class="option"><input type="radio" name="acne" required> Sering</label>
                    <label class="option"><input type="radio" name="acne"> Kadang-kadang</label>
                    <label class="option"><input type="radio" name="acne"> Jarang</label>
                </div>
            </div>

            <!-- Q7 -->
            <div class="form-group">
                <h3>7. Kondisi kulit setelah pakai skincare baru?</h3>
                <div class="options">
                    <label class="option"><input type="radio" name="reaction" required> Iritasi</label>
                    <label class="option"><input type="radio" name="reaction"> Aman</label>
                    <label class="option"><input type="radio" name="reaction"> Belum pernah coba</label>
                </div>
            </div>

            <!-- Q8 -->
            <div class="form-group">
                <h3>8. Tujuan utama perawatan kulitmu?</h3>
                <div class="options">
                    <label class="option"><input type="radio" name="goal" required> Mengatasi jerawat</label>
                    <label class="option"><input type="radio" name="goal"> Mencerahkan</label>
                    <label class="option"><input type="radio" name="goal"> Melembapkan</label>
                </div>
            </div>

            <button type="submit" class="btn">Lihat Hasil Analisis</button>

        </form>

    </div>
</div>

</body>
</html>
