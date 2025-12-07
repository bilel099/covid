<?php
// adminindex.php
session_start();
include "DBconnection.php";

// Vérifier si l'admin est connecté
if (!isset($_SESSION['email'])) {
    header("Location: adminlogin.php");
    exit;
}

// Récupérer les informations de l'admin connecté
$id = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
$email = isset($_SESSION['email']) ? $_SESSION['email'] : '';

// Récupérer nom de l'admin (sécurisé)
$name = "Admin";
if ($id) {
    $stmtA = mysqli_prepare($conn, "SELECT name FROM admins WHERE id = ? LIMIT 1");
    if ($stmtA) {
        mysqli_stmt_bind_param($stmtA, "i", $id);
        mysqli_stmt_execute($stmtA);
        $resA = mysqli_stmt_get_result($stmtA);
        if ($resA && ($rA = mysqli_fetch_assoc($resA))) {
            $name = $rA['name'];
        }
        mysqli_stmt_close($stmtA);
    }
}

// Statistiques simples
$totalPatients = 0;
$totalV1Requests = 0;
$totalV2Requests = 0;

$resCount = mysqli_query($conn, "SELECT COUNT(*) AS c FROM patients");
if ($resCount) {
    $rowC = mysqli_fetch_assoc($resCount);
    $totalPatients = (int)$rowC['c'];
}

$resV1 = mysqli_query($conn, "SELECT COUNT(*) AS c FROM first_vaccine_requests");
if ($resV1) { $totalV1Requests = (int)mysqli_fetch_assoc($resV1)['c']; }

$resV2 = mysqli_query($conn, "SELECT COUNT(*) AS c FROM second_vaccine_requests");
if ($resV2) { $totalV2Requests = (int)mysqli_fetch_assoc($resV2)['c']; }

// Recherche simple (GET) — safe via prepared statements
$search = "";
$patients = [];
if (isset($_GET['q']) && trim($_GET['q']) !== "") {
    $search = trim($_GET['q']);
    $like = "%{$search}%";
    $stmt = mysqli_prepare($conn, "SELECT * FROM patients WHERE name LIKE ? OR patientEmail LIKE ? OR nic LIKE ? ORDER BY id DESC LIMIT 1000");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res) {
            while ($r = mysqli_fetch_assoc($res)) $patients[] = $r;
        }
        mysqli_stmt_close($stmt);
    }
} else {
    // pas de recherche -> récupérer tous (limite 1000 pour sécurité)
    $resAll = mysqli_query($conn, "SELECT * FROM patients ORDER BY id DESC LIMIT 1000");
    if ($resAll) {
        while ($r = mysqli_fetch_assoc($resAll)) $patients[] = $r;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>SLOCV Unit - Admin</title>
<link rel="icon" type="image/png" href="min_sante_2408.png">
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

<style>

:root{
    --blue1: #0b2a4a;
    --blue2: #0f3a63;
    --accent: #2bb673;
    --card-bg: rgba(255,255,255,0.03);
    --glass: rgba(255,255,255,0.02);
}
*{box-sizing:border-box;font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body {
    margin:0;
    background: linear-gradient(180deg, #071225 0%, #071225 100%);
    color: #e8f5ff;
    -webkit-font-smoothing:antialiased;
    -moz-osx-font-smoothing:grayscale;
}
.doctor {
    width: 28px;
    height: 28px;
    vertical-align: middle;
    margin-right: 6px;
    border-radius: 50%;
    object-fit: cover;
}

body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 120%;
    height: 120%;
    background: radial-gradient(circle at 20% 20%, rgba(0,122,255,0.25), transparent 60%),
                radial-gradient(circle at 80% 80%, rgba(0,255,180,0.25), transparent 60%);
    animation: moveBg 10s infinite alternate ease-in-out;
    z-index: -1;
    filter: blur(40px);
}


@keyframes moveBg {
    0% {
        transform: translate(-5%, -5%);
    }
    100% {
        transform: translate(5%, 5%);
    }
}
.topnav {
    background: linear-gradient(90deg,var(--blue1),var(--blue2));
    color: #fff;
    padding: 14px 20px;
    display:flex;
    gap:18px;
    align-items:center;
    box-shadow: 0 4px 22px rgba(0,0,0,0.28);
    position: sticky;
    top: 0;
    z-index: 100;
}
.topnav img { height:52px; border-radius:6px; }
.topnav .brand {
    display:flex; gap:12px; align-items:center;
}
.topnav h2 { margin:0; font-size:18px; letter-spacing:0.4px; color:#fff; }
.topnav .nav-links { margin-left:20px; display:flex; gap:10px; align-items:center; }
.topnav .nav-links a {
    color:#cfeaff; text-decoration:none; padding:8px 12px; border-radius:8px; font-weight:600; transition:0.18s;
}
.topnav .nav-links a:hover { background: rgba(255,255,255,0.06); color:#fff; transform: translateY(-1px); }
.topnav .user { margin-left:auto; font-size:14px; font-weight:600; color:#fff; display:flex; align-items:center; gap:8px; }

/* ================= MAIN LAYOUT ================= */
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

/* ================= SEARCH AREA ================= */
.search-row { display:flex; gap:10px; margin-bottom:14px; align-items:center; }
.search-row input[type="text"] { flex:1; padding:10px 12px; border-radius:8px; border:1px solid rgba(255,255,255,0.06); background: rgba(255,255,255,0.02); color:#fff; }
.search-row input::placeholder { color: rgba(255,255,255,0.55); }
.search-row .btn { padding:10px 14px; border-radius:8px; }

/* ================= TABLE ================= */
.table-responsive { background:transparent; }
.table { background: #fff; color: #111; border-radius:10px; overflow:hidden; box-shadow: 0 6px 20px rgba(0,0,0,0.2); }
.table thead th { background: linear-gradient(180deg,#0b5ed7,#0b74d7); color:#fff; border:none; }
.table tbody tr { background:#fff; }
.table td, .table th { vertical-align: middle; padding:12px 10px; }

/* password mask */
.password-mask { font-family: monospace; letter-spacing:2px; }

/* action buttons */
.btn-action { margin-right:6px; }

/* ================= FOOTER ================= */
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
/* ================= RESPONSIVE ================= */
@media (max-width:960px) {
    .cards { flex-direction:column; }
    .topnav { flex-direction:column; align-items:flex-start; gap:10px; padding:12px; }
    .topnav .user { margin-left:0; }
    .search-row { flex-direction:column; align-items:stretch; }
    .search-row a[style*="margin-left:auto"] { margin-left:0; }
}
</style>
</head>
<body>

<div class="topnav">
    <div class="brand">
        <img src="images/vaccin.jpg" alt="logo">
        <div>
            <h2>Ministère de la Santé </h2>
            <div style="font-size:12px;color:#cfeaff">Espace administration</div>
        </div>
    </div>

    <div class="nav-links" role="navigation" aria-label="Menu principal">
        <a href="adminindex.php"><i class="fa fa-users"></i> Patient S'inscrire</a>
        <a href="requestv1.php"><i class="fa fa-syringe"></i> Etape V1</a>
        <a href="requestv2.php"><i class="fa fa-syringe"></i> Etape V2</a>
        <a href="userLogout.php" style="background:#dc3545; color:#fff;"><i class="fa fa-sign-out-alt"></i> Au Revoir</a>
    </div>

   <div class="user" aria-live="polite">
    <img src="images/doctor_2785482.png" class="doctor" alt="Doctor Icon">
    <i class="fa fa-user-shield"></i> <?php echo htmlspecialchars($name); ?>
</div>

</div>

<div class="container-main">

    <div class="cards" role="region" aria-label="Statistiques">
        <div class="card-stat" role="article" aria-label="Total patients">
            <h3>Total Patients</h3>
            <p><?php echo number_format($totalPatients); ?></p>
        </div>
        <div class="card-stat" role="article" aria-label="Requests vaccin 1">
            <h3>Requests Vaccin 1</h3>
            <p><?php echo number_format($totalV1Requests); ?></p>
        </div>
        <div class="card-stat" role="article" aria-label="Requests vaccin 2">
            <h3>Requests Vaccin 2</h3>
            <p><?php echo number_format($totalV2Requests); ?></p>
        </div>
    </div>

    <form method="get" class="search-row" role="search" aria-label="Recherche patients">
        <input type="text" name="q" placeholder="Rechercher par nom, email ou NIC..." value="<?php echo htmlspecialchars($search); ?>" aria-label="Champ de recherche">
        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Rechercher</button>
        <a href="adminindex.php" class="btn btn-outline-light">Réinitialiser</a>
        <a href="export_patients_csv.php" class="btn btn-success" style="margin-left:auto"><i class="fa fa-file-csv"></i> Export CSV</a>
    </form>

    <!-- patients table -->
    <div class="table-responsive" role="region" aria-label="Table des patients">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th style="width:60px">ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Mot de passe</th>
                    <th>Vaccin</th>
                    <th>Ville</th>
                    <th>NIC</th>
                    <th style="width:160px">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($patients) === 0): ?>
                <tr><td colspan="8" class="text-center">Aucun patient trouvé.</td></tr>
            <?php else: ?>
                <?php foreach ($patients as $row): ?>
                    <tr>
                        <td><?php echo (int)$row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['patientEmail']); ?></td>
                        <td class="password-mask" title="Cliquer pour afficher/masquer">
                            <?php
                                $pwd = isset($row['password']) ? $row['password'] : '';
                                if ($pwd === '') {
                                    echo "<span style='color:rgba(0,0,0,0.35)'>—</span>";
                                } else {
                                    $masked = str_repeat('•', min(8, max(4, strlen($pwd))));
                                    echo '<span class="mask" data-pwd="'.htmlspecialchars($pwd).'">'.$masked.'</span>';
                                }
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['vaccinename']); ?></td>
                        <td><?php echo htmlspecialchars($row['city']); ?></td>
                        <td><?php echo htmlspecialchars($row['nic']); ?></td>
                        <td>
                            <a href="viewPatient.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-info btn-action" title="Voir"><i class="fa fa-eye"></i></a>
                            <a href="editPatient.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-warning btn-action" title="Éditer"><i class="fa fa-edit"></i></a>
                            <a href="deletePatient.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-danger btn-action" title="Supprimer" onclick="return confirm('Supprimer ce patient ?');"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- footer -->
   <footer>
    <div>
        <p><a href="index.html">Accueil</a> | <a href="index.html">Détails du Vaccin</a></p>
        <p>SANTE UNIT © 2025</p>
    </div>
    <div>
        <p><i class="fa fa-map-marker"></i> Rue 1925, Ministère de la Santé, Sousse </p>
        <p><i class="fa fa-phone"></i> +216 198</p>
        <p><i class="fa fa-envelope"></i> <a href="#">santetunisie@gmail.tn, Ministéresanté@gmail.com</a></p>
    </div>
    <div>
        <p>Dernière mise à jour : 06 Décemer 2025</p>
    </div>
</footer>

<!-- JS: reveal password (client-side only) -->
<script>
document.addEventListener('click', function(e){
    if (e.target && e.target.classList.contains('mask')) {
        const span = e.target;
        const revealed = span.getAttribute('data-revealed');
        if (revealed === '1') {
            const pwd = span.getAttribute('data-pwd');
            const masked = '•'.repeat(Math.min(8, Math.max(4, pwd.length)));
            span.textContent = masked;
            span.setAttribute('data-revealed', '0');
            span.style.color = '';
        } else {
            span.textContent = span.getAttribute('data-pwd');
            span.setAttribute('data-revealed', '1');
            span.style.color = '#222';
        }
    }
});
</script>

<script src="js/bootstrap.min.js"></script>
</body>
</html>
