<?php
// about.php - Page "À propos" complète et corrigée

session_start();

// En développement tu peux activer l'affichage d'erreurs, mais désactive en production
error_reporting(E_ALL);
ini_set('display_errors', 0);

include "DBconnection.php"; // doit définir $conn (mysqli)

// Si pas connecté -> redirection
if (!isset($_SESSION['email'])) {
    header("Location: loginindex.php");
    exit();
}

// Récupérer id & email depuis session
$id = isset($_SESSION['id']) ? $_SESSION['id'] : null;
$sessionEmail = isset($_SESSION['email']) ? $_SESSION['email'] : '';

// Initialise variables
$name = $password = $city = $vaccinename = $patientEmail = "";
$FvaccineLocation = $FvaccineTime = $status1 = "";
$SvaccineLocation = $SvaccineTime = $status2 = "";

if ($id && isset($conn)) {
    $id_safe = mysqli_real_escape_string($conn, $id);

    // Récupère patient
    $sql = "SELECT * FROM patients WHERE id='$id_safe' LIMIT 1";
    $res = mysqli_query($conn, $sql);
    if ($res && ($row = mysqli_fetch_assoc($res))) {
        $name = $row['name'] ?? '';
        $password = $row['password'] ?? '';
        $city = $row['city'] ?? '';
        $vaccinename = $row['vaccinename'] ?? '';
        $patientEmail = $row['patientEmail'] ?? $sessionEmail;
    } else {
        $patientEmail = $sessionEmail;
    }

    // Première demande
    $sql1 = "SELECT * FROM first_vaccine_requests WHERE patientID='$id_safe' LIMIT 1";
    $res1 = mysqli_query($conn, $sql1);
    if ($res1 && ($r1 = mysqli_fetch_assoc($res1))) {
        $FvaccineLocation = $r1['FvaccineLocation'] ?? '';
        $FvaccineTime     = $r1['FvaccineTime'] ?? '';
        $status1          = $r1['status'] ?? '';
    }

    // Deuxième demande
    $sql2 = "SELECT * FROM second_vaccine_requests WHERE patientID='$id_safe' LIMIT 1";
    $res2 = mysqli_query($conn, $sql2);
    if ($res2 && ($r2 = mysqli_fetch_assoc($res2))) {
        $SvaccineLocation = $r2['SvaccineLocation'] ?? '';
        $SvaccineTime     = $r2['SvaccineTime'] ?? '';
        $status2          = $r2['status'] ?? '';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Unité SLOCV - À propos</title>
<link rel="icon" type="image/png" href="min_sante_2408.png">
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<style>
/* === GLOBAL === */
html, body {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(rgba(0,0,0,0.33), rgba(0,0,0,0.33)), url('images/vaccin.jpg') no-repeat center center;
    background-size: cover;
    color: #fff;
}

/* wrapper pour pousser le footer en bas */
.wrapper {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* NAV */
.topnav {
    display: flex;
    gap: 12px;
    align-items: center;
    justify-content: space-between;
    padding: 10px 20px;
    background: rgba(0,0,0,0.6);
    box-shadow: 0 4px 8px rgba(0,0,0,0.35);
    position: sticky;
    top: 0;
    z-index: 10;
}

.brand {
    display:flex;
    align-items:center;
    gap:12px;
}

.brand img {
    height: 56px;
    width: auto;
    border-radius: 8px;
    object-fit: cover;
}

.topnav nav a {
    color: #fff;
    margin: 0 8px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.18s;
}

.topnav nav a:hover {
    color: #43e97b;
    transform: scale(1.03);
}

.topnav .title {
    font-size: 20px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}

.user {
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
}

.user img.user-icon {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(255,255,255,0.08);
    box-shadow: 0 4px 10px rgba(0,0,0,0.35);
}

.user i.fa-user-shield {
    font-size: 16px;
    color: #fff;
}

/* MAIN */
.content {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 28px 18px;
}

.section1 {
    width: 100%;
    max-width: 1000px;
    background: rgba(0,0,0,0.56);
    padding: 26px;
    border-radius: 12px;
    margin: 30px 0;
    box-shadow: 0 10px 30px rgba(0,0,0,0.45);
}

/* Info box décorée */
.info-box {
    max-width: 900px;
    background: rgba(0, 0, 0, 0.55);
    padding: 22px 28px;
    margin: 0 auto 16px;
    border-left: 6px solid #43e97b;
    border-radius: 10px;
    font-size: 17px;
    line-height: 1.6;
    color: #fff;
    backdrop-filter: blur(3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
}

.info-box span {
    color: #ffeb3b;
    font-weight: 700;
}

/* Statuts / alerts */
.status-block {
    width: 100%;
    max-width: 900px;
    margin: 12px auto;
    text-align: center;
}

.alert-warning, .alert-info, .alert-success, .alert-danger {
    padding: 12px 14px;
    margin: 10px auto;
    width: 100%;
    border-radius: 8px;
    font-size: 16px;
}

/* image résultat */
.result-image {
    width: 100%;
    max-width: 480px;
    margin: 12px auto 0;
    border-radius: 10px;
    display:block;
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

/* Responsive */
@media (max-width:768px) {
    .topnav {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    .info-box { padding: 16px; font-size: 15px; }
    .brand img { height: 48px; }
    footer { font-size: 13px; }
}
</style>
</head>
<body>
<div class="wrapper">

<!-- NAV -->
<header class="topnav" role="banner" aria-label="Main header">
    <div class="brand" aria-hidden="false">
        <img src="images/vaccin.jpg" alt="Logo Vaccination">
        <div>
            <div class="title">Temps de Vaccination</div>
            <div style="font-size:13px; color:#ffd;">Unité SLOCV</div>
        </div>
    </div>

    <nav role="navigation" aria-label="Main menu">
        <a href="VaccineIndex.php">Accueil</a>
        <a href="Vaccinedetails.php">Détails du Vaccin</a>
        <a href="myprofile.php">Mon Profil</a>
        <a href="about.php" aria-current="page">À propos</a>
        <a href="userLogout.php">Déconnexion</a>
    </nav>

    <div class="user" aria-live="polite">
        <img src="images/man_13486413.png" class="user-icon" alt="User icon">
        <i class="fa fa-user-shield" aria-hidden="true"></i>
        <span><?php echo htmlspecialchars($name ?: $sessionEmail); ?></span>
    </div>
</header>

<!-- MAIN -->
<main class="content" role="main">
    <section class="section1" aria-labelledby="about-title">
        <h1 id="about-title" style="text-align:center; margin-top:0;">À propos - Ministère de la Santé</h1>

        <article class="info-box" role="article" aria-label="Description du ministère">
            Le ministère a pour principale mission de <span>veiller sur la santé de la population</span> 
            dans le but de permettre le développement harmonieux de ses facultés physiques et mentales 
            et de son adaptation au milieu naturel et à l'environnement social du pays. 

            Ses moyens incluent la lutte contre les causes de détérioration du bien-être physique ou mental 
            qui peuvent l'affecter individuellement ou collectivement.

            À ce titre, il élabore pour le gouvernement la politique de santé publique, la planifie, veille
            à sa mise en œuvre et en contrôle l'exécution dans les domaines de <span>la prévention, des soins,
            du médicament, des stupéfiants, des laboratoires et de la réadaptation</span>.
        </article>

        <!-- STATUTS VACCINS -->
        <div class="status-block" role="status" aria-live="polite">
            <?php
            // Affiche les infos du premier vaccin si présentes
            if (!empty($FvaccineLocation) || !empty($FvaccineTime) || $status1 !== "") {
                if ($status1 === "" || $status1 === null) {
                    echo "<div class='alert-warning'>Vaccin 1 en attente</div>";
                    if ($FvaccineLocation) echo "<div class='alert-info'>Lieu : " . htmlspecialchars($FvaccineLocation) . "</div>";
                    if ($FvaccineTime) echo "<div class='alert-info'>Date/Heure : " . htmlspecialchars($FvaccineTime) . "</div>";
                } elseif (strtolower($status1) === 'compleated' || strtolower($status1) === 'completed') {
                    echo "<div class='alert-success'>Vaccin 1 complété.</div>";
                    echo "<p style='text-align:center; margin-top:10px;'><a class='btn btn-primary' href='secondVACCINE.php'>Prendre rendez-vous pour le 2ème</a></p>";
                } else {
                    echo "<div class='alert-info'>Statut Vaccin 1 : " . htmlspecialchars($status1) . "</div>";
                }
            }

            // Affiche les infos du second vaccin si présentes
            if (!empty($SvaccineLocation) || !empty($SvaccineTime) || $status2 !== "") {
                if ($status2 === "" || $status2 === null) {
                    echo "<div class='alert-warning'>Vaccin 2 en attente</div>";
                    if ($SvaccineLocation) echo "<div class='alert-info'>Lieu : " . htmlspecialchars($SvaccineLocation) . "</div>";
                    if ($SvaccineTime) echo "<div class='alert-info'>Date/Heure : " . htmlspecialchars($SvaccineTime) . "</div>";
                } elseif (strtolower($status2) === 'compleated' || strtolower($status2) === 'completed') {
                    echo "<div class='alert-success'>Vous avez complété la vaccination !</div>";
                    echo "<div style='margin-top:10px;'><a class='btn btn-info' href='certificate.php'>Obtenir votre certificat</a></div>";
                    echo "<div class='alert-danger' style='margin-top:12px;'>Partagez l'image ci-dessous avec vos proches :</div>";
                    echo "<img class='result-image' src='images/IGotMyShot_Logo-FINAL.jpg' alt='J'ai reçu mon vaccin'>";
                } else {
                    echo "<div class='alert-info'>Statut Vaccin 2 : " . htmlspecialchars($status2) . "</div>";
                }
            }

            // Si aucune info de vaccin, afficher message informatif
            if (empty($FvaccineLocation) && empty($FvaccineTime) && $status1 === "" && empty($SvaccineLocation) && empty($SvaccineTime) && $status2 === "") {
                echo "<div class='alert-info'>Aucune demande de rendez-vous de vaccination trouvée pour votre compte. Vous pouvez prendre rendez-vous depuis la page d'accueil.</div>";
            }
            ?>
        </div>
    </section>
</main>

<!-- FOOTER -->
<footer role="contentinfo">
    <div>
        <p><a href="VaccineIndex.php">Accueil</a> | <a href="Vaccinedetails.php">Détails du Vaccin</a></p>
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
