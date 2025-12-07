<?php
// myprofile.php
// Page profil utilisateur - version nettoyée et CSS corrigé

session_start();

// En développement tu peux changer l'affichage d'erreurs
error_reporting(E_ALL);
ini_set('display_errors', 0);

include "DBconnection.php"; // doit définir $conn (mysqli)

// Si non connecté -> redirection
if (!isset($_SESSION['email'])) {
    header("Location: loginindex.php");
    exit();
}

// Récupérer id & email depuis session
$id = isset($_SESSION['id']) ? $_SESSION['id'] : null;
$email = isset($_SESSION['email']) ? $_SESSION['email'] : '';

// Initialiser variables
$name = $password = $city = $vaccinename = $nic = '';
$FL = $FD = $status1 = '';
$SL = $SD = $status2 = '';

// Sécuriser l'ID et récupérer les données
if ($id && isset($conn)) {
    $id_safe = mysqli_real_escape_string($conn, $id);

    // Patient
    $res = mysqli_query($conn, "SELECT * FROM patients WHERE id='$id_safe' LIMIT 1");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $name = $row['name'] ?? '';
        $password = $row['password'] ?? '';
        $city = $row['city'] ?? '';
        $vaccinename = $row['vaccinename'] ?? '';
        $nic = $row['nic'] ?? '';
    }

    // First vaccine
    $res1 = mysqli_query($conn, "SELECT * FROM first_vaccine_requests WHERE patientID='$id_safe' LIMIT 1");
    if ($res1 && mysqli_num_rows($res1) > 0) {
        $r1 = mysqli_fetch_assoc($res1);
        $FL = $r1['FvaccineLocation'] ?? '';
        $FD = $r1['FvaccineTime'] ?? '';
        $status1 = $r1['status'] ?? '';
    }

    // Second vaccine
    $res2 = mysqli_query($conn, "SELECT * FROM second_vaccine_requests WHERE patientID='$id_safe' LIMIT 1");
    if ($res2 && mysqli_num_rows($res2) > 0) {
        $r2 = mysqli_fetch_assoc($res2);
        $SL = $r2['SvaccineLocation'] ?? '';
        $SD = $r2['SvaccineTime'] ?? '';
        $status2 = $r2['status'] ?? '';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profil Vaccination - Vaccination Tunisienne</title>
<link rel="icon" type="image/png" href="min_sante_2408.png">
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<style>
/* ====== Global & Layout ====== */
html, body {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(rgba(0,0,0,0.28), rgba(0,0,0,0.28)), url('images/ass.jpg') no-repeat center center;
    background-size: cover;
    color: #fff;
}

/* wrapper pour pousser le footer */
.wrapper {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* NAVBAR */
.topnav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 20px;
    background: rgba(0,0,0,0.62);
    box-shadow: 0 4px 12px rgba(0,0,0,0.45);
    position: sticky;
    top: 0;
    z-index: 10;
    gap: 12px;
}
.topnav .brand {
    display:flex;
    align-items:center;
    gap:12px;
}
.topnav img.logo {
    height: 56px;
    width: auto;
    object-fit: cover;
    border-radius: 8px;
}
.topnav nav a {
    color: #fff;
    margin: 0 8px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.16s;
}
.topnav nav a:hover { color:#43e97b; transform: scale(1.03); }

.topnav .title { font-size: 20px; text-transform: uppercase; letter-spacing: 0.5px; }
.topnav .sub { font-size: 12px; color: #ffd; }

/* user icon */
.user {
    display:flex;
    align-items:center;
    gap:10px;
    white-space:nowrap;
    font-size:14px;
}
.user img.user-icon {
    width:34px;
    height:34px;
    border-radius:50%;
    object-fit:cover;
    border: 2px solid rgba(255,255,255,0.08);
}
.user i.fa-user-shield { font-size:16px; color:#fff; }

/* SECTIONS */
.section2, .section1 {
    background: rgba(0,0,0,0.54);
    margin: 36px auto;
    padding: 22px;
    border-radius: 12px;
    width: 92%;
    max-width: 980px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.45);
}

/* Profile table */
.table th { width: 200px; }
.table td, .table th { vertical-align: middle; }

/* Buttons & images */
.section1 .actions { display:flex; flex-wrap:wrap; gap:12px; justify-content:flex-start; align-items:center; }
.section1 .actions .btn { min-width:180px; font-weight:700; }

/* alerts */
.alert-warning, .alert-info, .alert-success, .alert-danger {
    padding:12px 14px;
    margin:10px 0;
    border-radius:8px;
    font-size:15px;
}

/* result image */
.section1 img { display:block; max-width:480px; width:100%; margin-top:12px; border-radius:10px; }

/* FOOTER */
footer {
    background: rgba(0,0,0,0.76);
    padding: 18px 24px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    color:#fff;
    font-size:14px;
    margin-top:auto;
}

/* Responsive */
@media (max-width:768px) {
    .topnav { flex-direction: column; align-items:flex-start; gap:8px; }
    .section2, .section1 { margin:18px auto; padding:16px; }
    .table th { width: 140px; font-size:14px; }
    .user span { display:none; } /* économise l'espace */
}
</style>
</head>
<body>
<div class="wrapper">

<!-- NAVBAR -->
<header class="topnav" role="banner" aria-label="Main header">
    <div class="brand">
        <img class="logo" src="images/vaccin.jpg" alt="logo Vaccination">
        <div>
            <div class="title">Vaccination Tunisienne</div>
            <div class="sub">Unité SLOCV</div>
        </div>
    </div>

    <nav aria-label="Main navigation">
        <a href="VaccineIndex.php">Accueil</a>
        <a href="Vaccinedetails.php">Détails du vaccin</a>
        <a href="myprofile.php" aria-current="page">Mon profil</a>
        <a href="about.php">À propos</a>
        <a href="userLogout.php">Déconnexion</a>
    </nav>

    <div class="user" aria-live="polite">
        <img src="images/man_13486413.png" class="user-icon" alt="user icon">
        <i class="fa fa-user-shield" aria-hidden="true"></i>
        <span><?php echo htmlspecialchars($name ?: $email); ?></span>
    </div>
</header>

<!-- PROFILE DETAILS -->
<section class="section2" aria-labelledby="profile-title">
    <h1 id="profile-title">Détails du profil</h1>
    <div class="table-responsive">
    <table class="table table-borderless text-white">
        <tbody>
            <tr><th scope="row">ID</th><td><?php echo htmlspecialchars($id); ?></td></tr>
            <tr><th scope="row">Nom</th><td><?php echo htmlspecialchars($name); ?></td></tr>
            <tr><th scope="row">Email</th><td><?php echo htmlspecialchars($email); ?></td></tr>
            <tr><th scope="row">Mot de passe</th><td><?php echo htmlspecialchars($password); ?></td></tr>
            <tr><th scope="row">Ville</th><td><?php echo htmlspecialchars($city); ?></td></tr>
            <tr><th scope="row">Numéro de carte nationale</th><td><?php echo htmlspecialchars($nic); ?></td></tr>
            <tr><th scope="row">Nom du vaccin</th><td><?php echo htmlspecialchars($vaccinename); ?></td></tr>
            <tr><th scope="row">Lieu Vaccin 1</th><td><?php echo htmlspecialchars($FL); ?></td></tr>
            <tr><th scope="row">Date Vaccin 1</th><td><?php echo htmlspecialchars($FD); ?></td></tr>
            <tr><th scope="row">Lieu Vaccin 2</th><td><?php echo htmlspecialchars($SL); ?></td></tr>
            <tr><th scope="row">Date Vaccin 2</th><td><?php echo htmlspecialchars($SD); ?></td></tr>
            <tr><th scope="row">Statut Vaccin 1</th><td><?php echo htmlspecialchars($status1); ?></td></tr>
            <tr><th scope="row">Statut Vaccin 2</th><td><?php echo htmlspecialchars($status2); ?></td></tr>
        </tbody>
    </table>
    </div>
</section>

<!-- VACCINE ACTIONS -->
<section class="section1" aria-labelledby="actions-title">
    <h2 id="actions-title">Actions vaccinales</h2>

    <div class="actions" role="group" aria-label="Vaccin actions">
        <a href="one.php" class="btn btn-primary">Premier Vaccin</a>

        <?php if (strtolower($status1) === "compleated" || strtolower($status1) === "completed"): ?>
            <a href="secondVACCINE.php" class="btn btn-primary">Deuxième Vaccin</a>
        <?php endif; ?>
    </div>

    <div style="margin-top:12px;">
    <?php
    // Afficher messages statuts clairement
    if (empty($status1) && (!empty($FL) || !empty($FD))) {
        echo "<div class='alert-warning'>Vaccin 1 en attente</div>";
        if ($FL) echo "<div class='alert-info'>Lieu : " . htmlspecialchars($FL) . "</div>";
        if ($FD) echo "<div class='alert-info'>Date/Heure : " . htmlspecialchars($FD) . "</div>";
    }

    if ((strtolower($status1) === "compleated" || strtolower($status1) === "completed") && (empty($status2))) {
        // propose deuxième rendez-vous (si non enregistré)
        echo "<div class='alert-success'>Le 1er vaccin est complété. Vous pouvez prendre rendez-vous pour le 2ème.</div>";
        echo "<div style='margin-top:8px;'><a href='secondVACCINE.php' class='btn btn-outline-light'>Prendre rendez-vous pour le 2ème</a></div>";
    }

    if (empty($status2) && (!empty($SL) || !empty($SD)) && (strtolower($status1) === "compleated" || strtolower($status1) === "completed")) {
        echo "<div class='alert-warning' style='margin-top:12px;'>Vaccin 2 en attente</div>";
        if ($SL) echo "<div class='alert-info'>Lieu : " . htmlspecialchars($SL) . "</div>";
        if ($SD) echo "<div class='alert-info'>Date/Heure : " . htmlspecialchars($SD) . "</div>";
    }

    if (strtolower($status2) === "compleated" || strtolower($status2) === "completed") {
        echo "<div class='alert-success'>Vous avez complété la vaccination !</div>";
        echo "<div style='margin-top:10px;'><a href='certificate.php' class='btn btn-info'>Obtenir votre certificat</a></div>";
        echo "<div class='alert-danger' style='margin-top:12px;'>Partagez l'image ci-dessous avec vos proches :</div>";
        echo "<img src='images/IGotMyShot_Logo-FINAL.jpg' alt='Certificat Vaccination' />";
    }

    // si aucun rendez-vous
    if (empty($FL) && empty($FD) && empty($SL) && empty($SD) && $status1 === "" && $status2 === "") {
        echo "<div class='alert-info'>Aucun rendez-vous trouvé. Prenez rendez-vous depuis la page d'accueil.</div>";
    }
    ?>
    </div>
</section>

<!-- FOOTER -->
<footer role="contentinfo">
    <div>
        <p><a href="VaccineIndex.php">Accueil</a> | <a href="Vaccinedetails.php">Détails du vaccin</a></p>
        <p>SANTE UNIT © <?php echo date('Y'); ?></p>
    </div>
    <div>
        <p><i class="fa fa-map-marker" aria-hidden="true"></i> Rue 1925, Ministère de la Santé, Sousse</p>
        <p><i class="fa fa-phone" aria-hidden="true"></i> +216 198</p>
        <p><i class="fa fa-envelope" aria-hidden="true"></i> <a href="mailto:santetunisie@gmail.tn">santetunisie@gmail.tn</a></p>
    </div>
    <div>
        <p>Dernière mise à jour : 06 Décembre 2025</p>
    </div>
</footer>

</div> <!-- /.wrapper -->

<script src="js/slider.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
