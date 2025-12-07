<?php
session_start();
$message = "";

include "DBconnection.php";

if(isset($_POST['submit'])) { 
    if(count($_POST) > 0) {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        $result = mysqli_query($conn, "SELECT * FROM patients WHERE patientEmail='$username' AND password='$password'");
        $row = mysqli_fetch_array($result);

        if(is_array($row)) {
            $_SESSION["id"] = $row['id'];    
            $_SESSION["email"] = $row['patientEmail'];
            $_SESSION["name"] = $row['name'];
            header("Location:vaccineindex.php");
            exit;
        } else {
            $message = "Invalid ID or Password!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SLOCV Unit - Login</title>
<link rel="icon" type="image/png" href="images/vaccin.jpg">
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js"></script>

<style>
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('images/min_sante_2408.jpg') no-repeat center center;
    background-size: cover;
}

#login-box {
    width: 400px;
    padding: 40px 30px;
    background: rgba(52,58,64,0.95);
    color: white;
    border-radius: 12px;
    box-shadow: 0px 10px 25px rgba(0,0,0,0.3);
    text-align: center;
    animation: fadeIn 1s ease;
    transition: 0.3s ease;
}

#login-box:hover {
    transform: translateY(-5px);
    box-shadow: 0px 15px 35px rgba(0,0,0,0.5);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

#login h1 {
    margin-bottom: 30px;
    color: #f8f9fa;
    letter-spacing: 1px;
}

#login-box input[type="text"],
#login-box input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    border: 1px solid #ced4da;
    border-radius: 8px;
    font-size: 16px;
    transition: 0.3s ease, box-shadow 0.3s ease;
}

#login-box input[type="text"]:focus,
#login-box input[type="password"]:focus {
    border-color: #2575fc;
    box-shadow: 0 0 8px rgba(37,117,252,0.5);
    outline: none;
}

#login-box input[type="submit"] {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    border: none;
    border-radius: 8px;
    background: #2575fc;
    color: white;
    font-size: 18px;
    cursor: pointer;
    transition: 0.3s ease, transform 0.2s ease;
}

#login-box input[type="submit"]:hover {
    background: #6a11cb;
    transform: scale(1.05);
}

#login-box a.btn-danger {
    transition: 0.3s ease, transform 0.2s ease;
}

#login-box a.btn-danger:hover {
    background: #dc3545;
    transform: scale(1.05);
}

.alert-danger {
    margin-top: 15px;
    animation: shake 0.5s;
}

@keyframes shake {
    0% { transform: translateX(0); }
    20% { transform: translateX(-5px); }
    40% { transform: translateX(5px); }
    60% { transform: translateX(-5px); }
    80% { transform: translateX(5px); }
    100% { transform: translateX(0); }
}

@media (max-width: 500px) {
    #login-box {
        width: 90%;
        padding: 30px 20px;
    }
}
</style>

</head>
<body>

<div class="container" id="login">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div id="login-box" class="shadow">
                <form method="post">
                    <h1 class="text-center"><i class="fas fa-syringe"></i> Login</h1>
                    <div class="form-group">
                        <label for="username"><i class="fas fa-user"></i> Username</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock"></i> Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <input type="submit" name="submit" class="btn btn-primary btn-block" value="Log In">
                    <?php if($message != "") { ?>
                        <div class="alert alert-danger text-center"><?php echo $message; ?></div>
                    <?php } ?>
                </form>
                <a href="index.php" class="btn btn-danger btn-block mt-2">Back To Main Menu</a>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
