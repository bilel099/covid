<?php
session_start();
include "DBconnection.php";

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['email'])) {
    header("location:loginindex.php");
    exit;
}

$id = $_SESSION['id']; 
$email = $_SESSION['email'];

// Récupérer les informations du patient
$stmt = mysqli_prepare($conn, "SELECT * FROM patients WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$patient = mysqli_fetch_assoc($result);

if (!$patient) {
    die("Patient introuvable !");
}

$name = $patient['name'];
$password = $patient['password'];
$city = $patient['city'];
$vaccinename = $patient['vaccinename'];
$patientEmail = $patient['patientEmail'];

// Traitement du formulaire
$successMessage = "";
$errorMessage = "";
if (isset($_POST['submit'])) {
    // Vérifier si une demande de 2e vaccin existe déjà
    $stmtCheck = mysqli_prepare($conn, "SELECT * FROM second_vaccine_requests WHERE patientID = ?");
    mysqli_stmt_bind_param($stmtCheck, "i", $id);
    mysqli_stmt_execute($stmtCheck);
    $resCheck = mysqli_stmt_get_result($stmtCheck);
    $existingRequest = mysqli_fetch_assoc($resCheck);
    mysqli_stmt_close($stmtCheck);

    if ($existingRequest) {
        $errorMessage = "Vous avez déjà demandé le deuxième vaccin.";
    } else {
        // Insertion sécurisée
        $stmtInsert = mysqli_prepare($conn, "INSERT INTO second_vaccine_requests (name, email, city, vaccinename, patientID) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmtInsert, "ssssi", $name, $patientEmail, $city, $vaccinename, $id);

        if (mysqli_stmt_execute($stmtInsert)) {
            $successMessage = "Votre demande pour le deuxième vaccin a été enregistrée avec succès !";
            header("refresh:2;url=myprofile.php"); // Redirection après 2 sec
        } else {
            $errorMessage = "Erreur lors de l'enregistrement de votre demande : " . mysqli_stmt_error($stmtInsert);
        }

        mysqli_stmt_close($stmtInsert);
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SLOCV Unit - Second Vaccine</title>
<link rel="icon"  type="image/png" href="228-2285847_emblem-of-sri-lanka-national-emblem-of-sri.png">
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js"></script>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('images/vaccin.jpg') no-repeat center center;
    background-size: cover;
    color: #fff;
    min-height: 100vh;
}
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
.topnav a { color: #fff; margin: 0 10px; text-decoration: none; font-weight: bold; transition: 0.3s; }
.topnav a:hover { color: #43e97b; transform: scale(1.1); }
.topnav h2 { margin: 0 20px; font-size: 28px; text-transform: uppercase; }
.section1 { display: flex; flex-direction: column; align-items: center; margin: 50px auto; }
.section1 button { width: 400px; font-size: 28px; margin: 15px; border-radius: 12px; transition: all 0.3s ease; }
.section1 button:hover { transform: translateY(-5px) scale(1.05); box-shadow: 0 12px 25px rgba(0,0,0,0.5); }
.alert { padding: 15px; margin: 15px; width: 80%; border-radius: 10px; font-size: 18px; text-align: center; }
.alert-success { background-color: #4caf50; color: #fff; }
.alert-danger { background-color: #f44336; color: #fff; }
.alert-info { background-color: #2196f3; color: #fff; }
.alert-warning { background-color: #ff9800; color: #fff; }
footer { background: rgba(0,0,0,0.7); padding: 20px 50px; display: flex; justify-content: space-between; flex-wrap: wrap; color: #fff; font-size: 14px; }
footer a { color: #43e97b; text-decoration: none; }
footer a:hover { text-decoration: underline; }
@media (max-width:768px){
    .topnav { flex-direction: column; align-items: flex-start; }
    .topnav h2 { margin: 10px 0; }
    .section1 button { width: 300px; font-size: 22px; }
}
</style>
</head>
<body>

<div class="topnav">
    <div>
        <img height="80px" src="images/vaccin.jpg" alt="Logo">
        <h2> COVID VACCINATION</h2>
    </div>
    <div>
        <a href="VaccineIndex.php">Acceuil</a>
        <a href="Vaccinedetails.php">Vaccine Details</a>
        <a href="myprofile.php">Mon Profile</a>	
        <a href="about.php">A Propos</a>	
        <a href="userLogout.php">Au Revoir</a>	
    </div>
    <h3>User - <?php echo htmlspecialchars($name); ?></h3>
</div>

<div class="section1">
    <h1 class="alert-info">Le noms de votre vaccine est  <?php echo htmlspecialchars($vaccinename); ?></h1>

    <?php if($successMessage): ?>
        <div class="alert alert-success"><?php echo $successMessage; ?></div>
    <?php endif; ?>
    <?php if($errorMessage): ?>
        <div class="alert alert-danger"><?php echo $errorMessage; ?></div>
    <?php endif; ?>

    <form action="" method="post">
        <input type="submit" class="btn btn-primary" value="Request for your second Vaccine" name="submit"/>
    </form>	
</div>

<footer>
    <div>
        <p><a href="index.html">Acceuil</a> | <a href="index.html">Vaccine Details</a></p>
        <p>Anté © 2025</p>
    </div>
    <div>
        <p><i class="fa fa-map-marker"></i> Rue 1925, Ministère de la Santé, Sousse </p>
        <p><i class="fa fa-phone"></i> +216 198</p>
        <p><i class="fa fa-envelope"></i> <a href="#">santetunisie@gmail.tn, Ministéresanté@gmail.com</a></p>
    </div>
    <div>
        <p>Dernière mise à jour : 06 Décembre 2025</p>
    </div>
</footer>

<script src="js/slider.js"></script>
</body>
</html>
