<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>XIRUS MODZ • KEY GENERATOR</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box}
body{
    margin:0;
    min-height:100vh;
    background:radial-gradient(circle at top,#12002a,#040008);
    font-family:Orbitron,sans-serif;
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:15px;
}

/* MAIN CARD */
.card{
    width:100%;
    max-width:420px;
    background:#0b0018;
    border-radius:18px;
    padding:22px;
    box-shadow:0 0 30px rgba(161,0,255,.45);
    text-align:center;
}

/* LOGO IMAGE */
.logo-img{
    width:120px;
    max-width:70%;
    margin:0 auto 12px;
    display:block;
    filter:drop-shadow(0 0 12px #a100ff);
}

/* TITLE */
.logo-text{
    font-size:22px;
    font-weight:700;
    margin-bottom:18px;
    text-shadow:0 0 12px #a100ff;
}

/* INPUT */
input{
    width:100%;
    padding:14px;
    margin-bottom:14px;
    border-radius:10px;
    border:1px solid #333;
    background:#060010;
    color:#fff;
    font-size:14px;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    background:linear-gradient(90deg,#a100ff,#ff004c);
    color:#fff;
}

button:hover{
    box-shadow:0 0 20px #ff004c;
}

/* RESULT BOX */
.key-box{
    margin-top:15px;
    padding:12px;
    background:#060010;
    border:1px dashed #a100ff;
    border-radius:10px;
    font-size:14px;
    word-break:break-all;
}

/* INFO */
.info{
    margin-top:15px;
    font-size:12px;
    color:#aaa;
}

/* SMALL MOBILES */
@media(max-width:360px){
    .logo-text{font-size:18px}
    .logo-img{width:100px}
}
</style>
</head>

<body>

<div class="card">

    <!-- LOGO IMAGE -->
    <img src="logo.png" class="logo-img" alt="XIRUS MODZ Logo">

    <!-- TITLE -->
    <div class="logo-text">XIRUS MODZ</div>

    <!-- FORM -->
    <form method="post">
        <input type="text" name="key" placeholder="Enter VIP / FREE Key">
        <button name="verify">VERIFY KEY</button>
    </form>

    <!-- EXAMPLE RESULT -->
    <?php if(isset($_GET['success'])): ?>
        <div class="key-box">
            ✅ KEY VERIFIED<br>
            Premium Access Granted
        </div>
    <?php endif; ?>

    <div class="info">
        Powered by XIRUS MODZ • Secure System
    </div>

</div>

</body>
</html>
