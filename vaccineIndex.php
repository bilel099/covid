<?php
session_start();
include "DBconnection.php";

// Si pas connecté — redirection
if(!isset($_SESSION['email'])) {
    header("Location: loginindex.php");
    exit();
}

$id = $_SESSION['id'];
$email = $_SESSION['email'];

// Récupération des infos patient (sécurisation simple)
$id_safe = mysqli_real_escape_string($conn, $id);
$result = mysqli_query($conn, "SELECT * FROM patients WHERE id='$id_safe' LIMIT 1");

$name = '';
$password = '';
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $name = $row['name'] ?? '';
    $password = $row['password'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Unité SLOCV - Vaccination</title>
<link rel="icon" type="image/png" href="min_sante_2408.png">
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<style>
/* === STRUCTURE GLOBALE === */
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('images/vaccin.jpg') no-repeat center center;
    background-size: cover;
    color: #fff;
}

/* container principal pour pousser le footer en bas */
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
    background: rgba(0,0,0,0.6);
    box-shadow: 0 4px 8px rgba(0,0,0,0.4);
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
    height: 60px;
    width: auto;
    border-radius: 8px;
    object-fit: cover;
}

.topnav nav a {
    color: #fff;
    margin: 0 10px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.18s;
}

.topnav nav a:hover {
    color: #43e97b;
    transform: scale(1.05);
}

.topnav h2 {
    margin: 0;
    font-size: 22px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}

.topnav h3 {
    font-size: 14px;
    font-weight: normal;
    color: #ffeb3b;
}

/* USER ICON / INFO */
.user {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    white-space: nowrap;
}

.user img.user-icon {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(255,255,255,0.08);
    box-shadow: 0 4px 10px rgba(0,0,0,0.4);
}

.user i.fa-user-shield {
    font-size: 16px;
    color: #fff;
    margin-right: 2px;
}

/* MAIN CONTENT */
.content {
    flex: 1;               /* pousse le footer en bas si peu de contenu */
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    padding: 30px 20px;
}

.section1 {
    width: 100%;
    max-width: 1000px;
    background: rgba(0,0,0,0.55);
    padding: 28px;
    border-radius: 12px;
    margin: 40px 0;
    box-shadow: 0 10px 30px rgba(0,0,0,0.45);
    animation: fadeInUp 1s ease;
    color: #fff;
}

/* Boutons */
.section1 .actions {
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    justify-content:center;
    margin-bottom: 16px;
}

.section1 button.btn {
    min-width: 200px;
    font-size: 18px;
    font-weight: 700;
    padding: 10px 18px;
    border-radius: 10px;
}

/* Alerts */
.alert-warning, .alert-info, .alert-success, .alert-danger {
    padding: 12px 16px;
    margin: 12px auto;
    width: 100%;
    border-radius: 8px;
    font-size: 16px;
    text-align: center;
}

/* Image de partage */
.section1 img.result-image {
    width: 100%;
    max-width: 480px;
    display: block;
    margin: 14px auto 0;
    border-radius: 10px;
    box-shadow: 0 8px 28px rgba(0,0,0,0.5);
}

/* ANIMATIONS */
@keyframes fadeIn {
    from {opacity: 0;}
    to {opacity: 1;}
}
@keyframes fadeInUp {
    from {opacity:0; transform: translateY(20px);}
    to {opacity:1; transform: translateY(0);}
}

/* FOOTER */
footer {
    background: rgba(0,0,0,0.75);
    padding: 18px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    color: #fff;
    font-size: 14px;
    gap: 12px;
}

/* petits écrans */
@media (max-width:768px){
    .topnav {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    .topnav nav {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .section1 {
        margin: 20px 0;
        padding: 18px;
    }
    .section1 button.btn {
        min-width: 160px;
        font-size: 16px;
    }
    footer {
        font-size: 13px;
    }
}
</style>

</head>
<body>
<div class="wrapper">

<!-- NAVBAR -->
<div class="topnav" role="navigation" aria-label="Main navigation">
    <div class="brand">
        <img class="logo" src="images/vaccin.jpg" alt="logo Vaccination">
        <div>
            <h2>Temps de Vaccination</h2>
            <h3>Unité SLOCV</h3>
        </div>
    </div>

    <nav>
        <a href="VaccineIndex.php">Accueil</a>
        <a href="Vaccinedetails.php">Détails Vaccin</a>
        <a href="myprofile.php">Mon Profil</a>
        <a href="about.php">À propos</a>
        <a href="userLogout.php">Déconnexion</a>
    </nav>

    <div class="user" aria-live="polite">
        <img src="images/man_13486413.png" class="user-icon" alt="User icon">
        <i class="fa fa-user-shield" aria-hidden="true"></i>
        <span><?php echo htmlspecialchars($name); ?></span>
    </div>
</div>

<!-- MAIN CONTENT -->
<main class="content" role="main">
    <section class="section1" aria-labelledby="vaccination-title">
        <h1 id="vaccination-title" style="text-align:center; margin-top:0;">Gérer vos vaccins</h1>

        <div class="actions" role="group" aria-label="Actions vaccins">
            <?php
            // boutons
            $f1 = "<a href='one.php'><button class='btn btn-primary'>Premier Vaccin</button></a>";
            $f2 = "<a href='secondVACCINE.php'><button class='btn btn-primary'>Deuxième Vaccin</button></a>";
            echo $f1;
            ?>
        </div>

        <?php
        // PREMIER VACCIN : affichage si existe
        $res1 = mysqli_query($conn, "SELECT * FROM first_vaccine_requests WHERE patientID='$id_safe' LIMIT 1");
        if ($res1 && mysqli_num_rows($res1) > 0) {
            $row1 = mysqli_fetch_assoc($res1);
            $FvaccineLocation = $row1['FvaccineLocation'] ?? '';
            $FvaccineTime = $row1['FvaccineTime'] ?? '';
            $status1 = $row1['status'] ?? '';

            if ($status1 === "" || is_null($status1)) {
                echo "<div class='alert-warning' role='status'>Vaccin 1 en attente</div>";
                echo "<div class='alert-info'>Lieu : " . htmlspecialchars($FvaccineLocation) . "</div>";
                echo "<div class='alert-info'>Date/Heure : " . htmlspecialchars($FvaccineTime) . "</div>";
            } elseif (strtolower($status1) === 'compleated' || strtolower($status1) === 'completed') {
                // Si complété, afficher bouton pour deuxième
                echo "<div style='text-align:center; margin-top:12px;'>$f2</div>";
            } else {
                // autre état
                echo "<div class='alert-info'>Statut vaccin 1 : " . htmlspecialchars($status1) . "</div>";
            }
        }

        // SECOND VACCIN : affichage si existe
        $res2 = mysqli_query($conn, "SELECT * FROM second_vaccine_requests WHERE patientID='$id_safe' LIMIT 1");
        if ($res2 && mysqli_num_rows($res2) > 0) {
            $row2 = mysqli_fetch_assoc($res2);
            $SvaccineLocation = $row2['SvaccineLocation'] ?? '';
            $SvaccineTime = $row2['SvaccineTime'] ?? '';
            $status2 = $row2['status'] ?? '';

            if ($status2 === "" || is_null($status2)) {
                echo "<div class='alert-warning' role='status'>Vaccin 2 en attente</div>";
                echo "<div class='alert-info'>Lieu : " . htmlspecialchars($SvaccineLocation) . "</div>";
                echo "<div class='alert-info'>Date/Heure : " . htmlspecialchars($SvaccineTime) . "</div>";
            } elseif (strtolower($status2) === 'compleated' || strtolower($status2) === 'completed') {
                echo "<div class='alert-success'>Vous avez complété la vaccination !</div>";
                echo "<div style='text-align:center; margin-top:10px;'><a href='certificate.php' class='btn btn-info'>Obtenir votre certificat</a></div>";
                echo "<div class='alert-danger' style='margin-top:12px;'>Partagez l'image ci-dessous avec vos proches :</div>";
                echo "<img class='result-image' src='images/IGotMyShot_Logo-FINAL.jpg' alt='IGotMyShot' />";
            } else {
                echo "<div class='alert-info'>Statut vaccin 2 : " . htmlspecialchars($status2) . "</div>";
            }
        }
        ?>
    </section>
</main>

<!-- FOOTER -->
<footer role="contentinfo">
    <div>
        <p><a href="index.html">Accueil</a> | <a href="index.html">Détails du Vaccin</a></p>
        <p>SANTE UNIT © 2025</p>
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
