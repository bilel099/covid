<?php
session_start();
include "DBconnection.php";

if (!isset($_SESSION['email'])) {
    header("location:loginindex.php");
    exit;
}

$pid = $_SESSION['id']; 
$email = $_SESSION['email'];

// Récupérer infos patient
$result = mysqli_query($conn,"SELECT * FROM patients WHERE id='" . $pid."'");
$patient = mysqli_fetch_array($result);

if ($patient) {
    $name = $patient['name'];
    $password = $patient['password'];
}

// Traitement du formulaire
if (isset($_POST['submit'])) {
    $vaccinename = $_POST['questions'];
    $query = "UPDATE patients SET vaccinename='$vaccinename' WHERE id= $pid";
    $query_run = mysqli_query($conn, $query);

    if ($query_run) {
        header('location:firstVACCINE.php');
        exit;
    } else {
        $errorMessage = "Form not submitted. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SLOCV Unit - Choose Vaccine</title>
<link rel="icon"  type="image/png" href="228-2285847_emblem-of-sri-lanka-national-emblem-of-sri.png">
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

<style>
/* === BODY & BACKGROUND === */
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('images/vaccin.jpg') no-repeat center center;
    background-size: cover;
    color: #fff;
    display: flex;
    flex-direction: column;
}

/* === TOPNAV === */
.topnav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 20px;
    background: rgba(0,0,0,0.6);
    box-shadow: 0 4px 8px rgba(0,0,0,0.4);
    position: sticky;
    top: 0;
    z-index: 10;
}
.topnav a {
    color: #fff;
    margin: 0 10px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}
.topnav a:hover {
    color: #43e97b;
    transform: scale(1.1);
}
.topnav h2 {
    margin: 0 20px;
    font-size: 28px;
    text-transform: uppercase;
}
.topnav h3 {
    font-size: 16px;
    font-weight: normal;
    color: #ffeb3b;
}

/* === SECTION === */
.section1 {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin: 50px auto;
    animation: fadeInUp 1.2s ease;
}
.section1 form {
    margin-top: 20px;
}
.section1 select {
    width: 400px;
    padding: 10px;
    font-size: 22px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.section1 input[type="submit"] {
    width: 400px;
    font-size: 28px;
    padding: 10px;
    border-radius: 12px;
    font-weight: bold;
    transition: all 0.3s ease;
}
.section1 input[type="submit"]:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
}

/* === ALERTS === */
.alert-danger {
    padding: 15px;
    margin: 15px 0;
    width: 80%;
    border-radius: 10px;
    font-size: 18px;
    text-align: center;
    background-color: #f44336;
}

/* === ANIMATIONS === */
@keyframes fadeInUp {
    from {opacity:0; transform: translateY(30px);}
    to {opacity:1; transform: translateY(0);}
}

/* === FOOTER === */
footer {
    background: rgba(0,0,0,0.7);
    padding: 20px 50px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    color: #fff;
    font-size: 14px;
}
footer a {
    color: #43e97b;
    text-decoration: none;
}
footer a:hover {
    text-decoration: underline;
}

@media (max-width:768px){
    .topnav {
        flex-direction: column;
        align-items: flex-start;
    }
    .topnav h2 {
        margin: 10px 0;
    }
    .section1 select, .section1 input[type="submit"] {
        width: 300px;
        font-size: 22px;
    }
}
</style>
</head>
<body>

<div class="topnav">
    <div>
        <img height="60px" src="image/vaccin.jpg" alt="Logo">
        <h2> COVID VACCINATION</h2>
    </div>
    <div>
        <a href="VaccineIndex.php">Acceuil</a>
        <a href="Vaccinedetails.php">Vaccine Details</a>
        <a href="myprofile.php">Mon Profile</a>	
        <a href="about.php">A Props</a>	
        <a href="userLogout.php">Au revoir</a>	
    </div>
    <h3>User - <?php echo htmlspecialchars($name); ?></h3>
</div>

<div class="section1">
    <h1 class="alert-danger">Choisir  Vaccine</h1>

    <?php if(isset($errorMessage)): ?>
        <div class="alert alert-danger"><?php echo $errorMessage; ?></div>
    <?php endif; ?>

    <form action="" method="post">
        <select name="questions">
            <option>---Vaccines Valables---</option>
            <?php
            $result = mysqli_query($conn,"SELECT * FROM vaccine");
            while ($row = mysqli_fetch_array($result)) {
                echo "<option value='" . $row['vaccinename'] . "'>" . $row['vaccinename'] . "</option>";
            }
            ?>
        </select>
        <input type="submit" class="btn btn-danger btn-lg" value="Select this Vaccine" name="submit"/>
    </form>
</div>

<footer class="footer-distributed">
    <div class="footer-left">
        <p class="footer-links">
            <a href="index.html">Home</a> | <a href="index.html">Vaccine Details</a>
        </p>
        <p class="footer-company-name">SLOCV UNIT © 2021</p>
    </div>
    <div class="footer-center">
        <div><i class="fa fa-map-marker"></i>
            <p>Epidemiology Unit, Ministry of Health,<br> De Saram Place, Colombo 10</p>
        </div>
        <div><i class="fa fa-phone"></i>
            <p>+94-11-2681548 Fax : +94-11-2696583</p>
        </div>
        <div><i class="fa fa-envelope"></i>
            <p><a href="#">chepid@sltnet.lk, epidunit@sltnet.lk</a></p>
        </div>
    </div>
    <div class="footer-right">
        <p class="footer-company-about">
            <span>Copyright © Epidemiology Unit - 2019</span>
            Last Updated on Thursday, 26 August 2021
        </p>
    </div>
</footer>

<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="js/slider.js"></script>
</body>
</html>
