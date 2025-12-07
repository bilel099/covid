<?php
session_start();
include "DBconnection.php";

if(!isset($_SESSION['email'])) {
    header("location:loginindex.php");
    exit();
}

$id = $_SESSION['id'];
$email = $_SESSION['email'];

// Infos patient
$result = mysqli_query($conn,"SELECT * FROM patients WHERE id='$id'");
$row  = mysqli_fetch_array($result);

if($row > 0){
    $name = $row['name'];
    $password = $row['password'];
    $city = $row['city'];
    $vaccinename = $row['vaccinename'];
    $email = $row['patientEmail'];
    $nic = $row['nic'];
}

// First vaccine
$first_vac = mysqli_query($conn,"SELECT * FROM first_vaccine_requests WHERE patientID='$id'");
$first_row = mysqli_fetch_array($first_vac);
if($first_row > 0){
    $FL = $first_row['FvaccineLocation'];
    $FD = $first_row['FvaccineTime'];
    $status1 = $first_row['status'];
}

// Second vaccine
$second_vac = mysqli_query($conn,"SELECT * FROM second_vaccine_requests WHERE patientID='$id'");
$second_row = mysqli_fetch_array($second_vac);
if($second_row > 0){
    $SL = $second_row['SvaccineLocation'];
    $SD = $second_row['SvaccineTime'];
    $status2 = $second_row['status'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profil - SLOCV Unit</title>
<link rel="icon" type="image/png" href="images/ass.jpg">
<link href="css/bootstrap.min.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

<style>
/* === BODY & BACKGROUND === */
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('images/ass.jpg') no-repeat center center;
    background-size: cover;
    color: #fff;
    display: flex;
    flex-direction: column;
}

/* === NAVBAR === */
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
    animation: fadeInDown 1s ease;
}

.topnav h3 {
    font-size: 16px;
    font-weight: normal;
    color: #ffeb3b;
}
.container-main { max-width:1200px; margin:28px auto; padding:0 18px; }
.cards { display:flex; gap:16px; margin-bottom:18px; flex-wrap:wrap; align-items:stretch; }
.card-stat {
    background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
    padding:16px;
    border-radius:10px;
    flex:1;
    min-width:180px;
    color:#f8fbff;
    box-shadow:0 8px 30px rgba(2,8,23,0.45);
    border: 1px solid rgba(255,255,255,0.03);
}
.card-stat h3 { margin:0; font-size:16px; color:#cfeaff; }
.card-stat p { margin:6px 0 0; color:rgba(255,255,255,0.9); font-size:20px; font-weight:700; }
/* === ICONE USER PLUS PETITE === */
.user {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
}

.user img.doctor {
    width: 40px;      
    height: 28px;
    border-radius: 50%;
    object-fit: cover;
}

.user i.fa-user-shield {
    font-size: 16px;  /* taille de l’icône FontAwesome */
}

/* === SECTION PROFILE === */
.section1 {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin: 50px auto;
    background: rgba(0,0,0,0.6);
    padding: 30px;
    border-radius: 15px;
    max-width: 900px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    animation: fadeInUp 1.2s ease;
}

.section1 h1 {
    margin-bottom: 30px;
}

/* === TABLE === */
table {
    width: 100%;
    border-collapse: collapse;
    color: #fff;
}

table th, table td {
    padding: 12px 15px;
    border-bottom: 1px solid rgba(255,255,255,0.3);
    text-align: left;
}

table thead th {
    background-color: rgba(52,58,64,0.8);
    text-transform: uppercase;
}

table tbody tr:nth-child(even) {
    background-color: rgba(255,255,255,0.1);
}

table tbody tr:hover {
    background-color: rgba(67,233,123,0.3);
}

/* === ANIMATIONS === */
@keyframes fadeIn {
    from {opacity: 0;}
    to {opacity: 1;}
}
@keyframes fadeInUp {
    from {opacity:0; transform: translateY(30px);}
    to {opacity:1; transform: translateY(0);}
}
@keyframes fadeInDown {
    from {opacity:0; transform: translateY(-20px);}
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
}
</style>
</head>
<body>

<div class="topnav">
    <div>
        <img height="60px" src="images/vaccin.jpg">
        <h3>Mon Profil</h3>
    </div>
    <div>
        <a href="VaccineIndex.php">Accueil</a>
        <a href="Vaccinedetails.php">Détails Vaccin</a>
        <a href="myprofile.php">Mon Profil</a>	
        <a href="about.php">À propos</a>	
        <a href="userLogout.php">Déconnexion</a>
    </div>
    <div class="user" aria-live="polite">
    <img src="images/man_13486413.png" class="doctor" alt="user Icon">
    <i class="fa fa-user-shield"></i> <?php echo htmlspecialchars($name); ?>
    </div>
</div>




<!-- SECTION PROFILE -->
<div class="section1">
    <h1>Détails du Profil</h1>
    <table>
        <tbody>
            <tr><th>ID</th><td><?php echo $id; ?></td></tr>
            <tr><th>Nom</th><td><?php echo htmlspecialchars($name); ?></td></tr>
            <tr><th>Email</th><td><?php echo htmlspecialchars($email); ?></td></tr>
            <tr><th>Mot de Passe</th><td><?php echo htmlspecialchars($password); ?></td></tr>
            <tr><th>Ville</th><td><?php echo htmlspecialchars($city); ?></td></tr>
            <tr><th>Numéro NIC</th><td><?php echo htmlspecialchars($nic); ?></td></tr>
            <tr><th>Vaccin</th><td><?php echo htmlspecialchars($vaccinename); ?></td></tr>
            <tr><th>1er Vaccin - Lieu</th><td><?php echo htmlspecialchars($FL); ?></td></tr>
            <tr><th>1er Vaccin - Date</th><td><?php echo htmlspecialchars($FD); ?></td></tr>
            <tr><th>2e Vaccin - Lieu</th><td><?php echo htmlspecialchars($SL); ?></td></tr>
            <tr><th>2e Vaccin - Date</th><td><?php echo htmlspecialchars($SD); ?></td></tr>
            <tr><th>Status 1er Vaccin</th><td><?php echo htmlspecialchars($status1); ?></td></tr>
            <tr><th>Status 2e Vaccin</th><td><?php echo htmlspecialchars($status2); ?></td></tr>
        </tbody>
    </table>
</div>

<!-- FOOTER -->
<footer>
    <div>
        <p><a href="index.html">Accueil</a> | <a href="index.html">Détails Vaccin</a></p>
        <p>SANTE UNIT © 2025</p>
    </div>
    <div>
        <p><i class="fa fa-map-marker"></i> Rue 1925, Ministère de la Santé, Sousse </p>
        <p><i class="fa fa-phone"></i> +216 198</p>
        <p><i class="fa fa-envelope"></i> <a href="#">santetunisie@gmail.tn</a></p>
    </div>
    <div>
        <p>Dernière mise à jour : 06 Décembre 2025</p>
    </div>
</footer>

<script src="js/slider.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
