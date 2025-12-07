<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SLOCV Unit - Welcome</title>
<link rel="icon" type="image/png" href="images/min_sante_2408.jpg">
<link href="css/bootstrap.min.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<style>
/* ===== BODY & BACKGROUND ===== */
body {
    margin: 0;
    padding: 0;
    font-family: 'Gill Sans', sans-serif;
    height: 180vh;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.background-overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: linear-gradient(45deg, rgba(38, 115, 252,0.4), rgba(106,17,203,0.4), rgba(67,233,123,0.4), rgba(56,249,215,0.4)), 
                url('images/min_sante_2408.jpg') no-repeat center center;
    background-size: contain;
    filter: blur(2px);
    animation: moveBG 20s ease infinite;
    z-index: -1;
}

@keyframes moveBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* ===== CENTRAL CARD ===== */
.overlay {
    position: relative;
    z-index: 1;
    width: 90%;
    max-width: 800px;
    background: rgba(0,0,0,0.7);
    border-radius: 20px;
    padding: 60px 40px;
    text-align: center;
    color: white;
    box-shadow: 0 15px 50px rgba(0,0,0,0.5);
}

/* ===== ANIMATION LETTRE ===== */
h1 span {
    opacity: 0;
    display: inline-block;
    transform: translateY(-20px);
    animation: letterFade 0.5s forwards;
}

@keyframes letterFade {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.overlay p {
    font-size: 22px;
    margin-bottom: 40px;
    line-height: 1.6;
}

/* ===== BUTTONS ===== */
.btn-custom {
    width: 220px;
    font-size: 22px;
    margin: 10px;
    border-radius: 12px;
    font-weight: bold;
    transition: all 0.3s ease;
}

.btn-custom:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 12px 25px rgba(0,0,0,0.5);
}

.btn-primary {
    background-color: #2575fc;
    border: none;
    color: white;
}

.btn-primary:hover {
    background-color: #6a11cb;
}

.btn-warning {
    background-color: #ff9f43;
    border: none;
    color: white;
}

.btn-warning:hover {
    background-color: #ff6f00;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .overlay {
        padding: 40px 20px;
    }
    .overlay h1 {
        font-size: 36px;
    }
    .overlay p {
        font-size: 18px;
    }
    .btn-custom {
        width: 180px;
        font-size: 18px;
    }
}
</style>
</head>
<body>

<div class="background-overlay"></div>

<div class="d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="overlay">
        <h1 id="animated-title"><i class="fas fa-syringe"></i> Time to Vaccine</h1>
        <p>If you are already registered, use Login.<br>
           If you are new, please Register first to the SLOCV Unit.</p>
        <div>
            <a href="loginindex.php" class="btn btn-primary btn-custom">Login</a>
            <a href="register.php" class="btn btn-primary btn-custom">Register</a>
            <a href="adminlogin.php" class="btn btn-warning btn-custom">Admin Login</a>
        </div>
    </div>
</div>

<script>
// Séparer chaque lettre pour animation
const title = document.getElementById('animated-title');
const text = title.textContent;
title.textContent = '';
text.split('').forEach((char, i) => {
    const span = document.createElement('span');
    span.textContent = char;
    span.style.animationDelay = `${i * 0.1}s`;
    title.appendChild(span);
});
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
