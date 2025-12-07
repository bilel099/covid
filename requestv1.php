<?php
session_start();
include "DBconnection.php";

// Vérifier si l'admin est connecté
if (!isset($_SESSION['email'])) {
    header("Location: adminlogin.php");
    exit();
}

// Récupérer infos admin
$id = $_SESSION['id'];
$result = mysqli_query($conn, "SELECT * FROM admins WHERE id='$id'") or die(mysqli_error($conn));
$row = mysqli_fetch_assoc($result);
$name = $row['name'];

// Gestion de la mise à jour
if (isset($_POST['updatedata'])) {
    $id = $_POST['update_id'];
    $FvaccineLocation = mysqli_real_escape_string($conn, $_POST['FvaccineLocation']);
    $FvaccineTime = mysqli_real_escape_string($conn, $_POST['FvaccineTime']);
    $Fstatus = mysqli_real_escape_string($conn, $_POST['Fstatus']);

    $stmt = mysqli_prepare($conn, "UPDATE first_vaccine_requests SET FvaccineLocation=?, FvaccineTime=?, status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $FvaccineLocation, $FvaccineTime, $Fstatus, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: requestv1.php");
    exit();
}

// Récupérer toutes les demandes Vaccine 1
$resultSet = mysqli_query($conn, "SELECT * FROM first_vaccine_requests ORDER BY id DESC") or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>SLOCV Unit - Requests V1</title>
<link rel="icon" type="image/png" href="228-2285847_emblem-of-sri-lanka-national-emblem-of-sri.png">
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js"></script>
<style>
:root{--blue1:#0b2a4a;--blue2:#0f3a63;}
body{margin:0;font-family:'Segoe UI',sans-serif;background: linear-gradient(180deg,#071225 0%,#071225 100%);color:#e8f5ff;}
body::before{content:"";position:fixed;top:0;left:0;width:120%;height:120%;
background: radial-gradient(circle at 20% 20%, rgba(0,122,255,0.25), transparent 60%),
radial-gradient(circle at 80% 80%, rgba(0,255,180,0.25), transparent 60%);
animation:moveBg 10s infinite alternate ease-in-out; z-index:-1; filter:blur(40px);}
@keyframes moveBg{0%{transform:translate(-5%,-5%);}100%{transform:translate(5%,5%);}}

/* Navbar */
.topnav{background: linear-gradient(90deg,var(--blue1),var(--blue2)); color:#fff; padding:14px 20px; display:flex; gap:18px; align-items:center; box-shadow:0 4px 22px rgba(0,0,0,0.28); position: sticky; top:0; z-index:100;}
.topnav img{height:52px; border-radius:6px;}
.topnav .brand{display:flex; gap:12px; align-items:center;}
.topnav h2{margin:0;font-size:18px;color:#fff;}
.topnav .nav-links{margin-left:20px; display:flex; gap:10px; align-items:center;}
.topnav .nav-links a{color:#cfeaff; text-decoration:none; padding:8px 12px; border-radius:8px; font-weight:600; transition:0.18s;}
.topnav .nav-links a:hover{background: rgba(255,255,255,0.06); color:#fff; transform: translateY(-1px);}
.topnav .user{margin-left:auto;font-size:14px;font-weight:600;color:#fff; display:flex;align-items:center; gap:8px;}

/* Table */
.container-main{max-width:1200px;margin:28px auto; padding:0 18px;}
.table-responsive{background:transparent;}
.table{background:#fff;color:#111;border-radius:10px;overflow:hidden; box-shadow:0 6px 20px rgba(0,0,0,0.2);}
.table thead th{background: linear-gradient(180deg,#0b5ed7,#0b74d7); color:#fff;border:none;}
.table td,.table th{vertical-align:middle;padding:12px 10px;}

/* Modal */
.modal-content{background: linear-gradient(180deg, rgba(255,255,255,0.05), rgba(255,255,255,0.02)); color:#fff;}

/* Buttons */
.btn-info{background:#009dff;border:none;}
.btn-info:hover{background:#00c8ff;}
.btn-warning{background:#ffc107;color:#222;}
.btn-warning:hover{background:#ffda2a;}
.btn-danger{background:#dc3545;}
.btn-danger:hover{background:#e94a4a;}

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
</style>
</head>
<body>

<!-- Navbar -->
<div class="topnav">
    <div class="brand">
        <img src="228-2285847_emblem-of-sri-lanka-national-emblem-of-sri.png" alt="logo">
        <div>
            <h2>SRI LANKAN ONLINE COVID VACCINATION</h2>
            <div style="font-size:12px;color:#cfeaff">Espace administration</div>
        </div>
    </div>
    <div class="nav-links">
        <a href="adminindex.php">Registered Patients</a>
        <a href="requestv1.php">Requests V1</a>
        <a href="requestv2.php">Requests V2</a>
        <a href="userLogout.php" style="background:#dc3545;color:#fff;">Log out</a>
    </div>
    <div class="user" aria-live="polite">
    <img src="images/doctor_2785482.png" class="doctor" alt="Doctor Icon">
    <i class="fa fa-user-shield"></i> <?php echo htmlspecialchars($name); ?>
</div>
</div>

<!-- Section Table -->
<div class="container-main table-responsive">
<h2 align="center">Vaccine 1 Requests</h2>
<table class="table table-striped table-bordered align-middle">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>City</th>
<th>Vaccine</th>
<th>Patient ID</th>
<th>Location</th>
<th>Date & Time</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while ($rows = mysqli_fetch_assoc($resultSet)): ?>
<tr>
<td><?php echo $rows['id']; ?></td>
<td><?php echo htmlspecialchars($rows['name']); ?></td>
<td><?php echo htmlspecialchars($rows['email']); ?></td>
<td><?php echo htmlspecialchars($rows['city']); ?></td>
<td><?php echo htmlspecialchars($rows['vaccinename']); ?></td>
<td><?php echo htmlspecialchars($rows['patientID']); ?></td>
<td><?php echo htmlspecialchars($rows['FvaccineLocation']); ?></td>
<td><?php echo htmlspecialchars($rows['FvaccineTime']); ?></td>
<td><?php echo htmlspecialchars($rows['status']); ?></td>
<td>
<button type="button" class="btn btn-info btn-sm editbtn"><i class="fa fa-edit"></i></button>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<!-- Update Modal -->
<div class="modal fade" id="editmodal" tabindex="-1" role="dialog" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<form method="post" action="">
<div class="modal-header">
<h5 class="modal-title">Update Request</h5>
<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
</div>
<div class="modal-body">
<input type="hidden" name="update_id" id="update_id" class="form-control">
<label>Name</label>
<input type="text" id="name" class="form-control" readonly>
<label>Email</label>
<input type="text" id="email" class="form-control" readonly>
<label>City</label>
<input type="text" id="city" class="form-control" readonly>
<label>Vaccine</label>
<input type="text" id="vaccinename" class="form-control" readonly>
<label>Patient ID</label>
<input type="text" id="patientID" class="form-control" readonly>
<label>Location</label>
<input type="text" name="FvaccineLocation" id="FvaccineLocation" class="form-control">
<label>Time</label>
<input type="text" name="FvaccineTime" id="FvaccineTime" class="form-control">
<label>Status</label>
<input type="text" name="Fstatus" id="Fstatus" class="form-control">
</div>
<div class="modal-footer">
<button type="submit" name="updatedata" class="btn btn-info">Update</button>
<button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
</div>
</form>
</div>
</div>
</div>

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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $('.editbtn').on('click', function(){
        $('#editmodal').modal('show');
        var $tr = $(this).closest('tr');
        var data = $tr.children('td').map(function(){ return $(this).text(); }).get();

        $('#update_id').val(data[0]);
        $('#name').val(data[1]);
        $('#email').val(data[2]);
        $('#city').val(data[3]);
        $('#vaccinename').val(data[4]);
        $('#patientID').val(data[5]);
        $('#FvaccineLocation').val(data[6]);
        $('#FvaccineTime').val(data[7]);
        $('#Fstatus').val(data[8]);
    });
});
</script>
</body>
</html>
