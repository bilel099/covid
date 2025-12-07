<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SLOCV Unit - Register</title>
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
    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('images/vaccin.jpg') no-repeat center center;
    background-size: cover;
}

#register-box {
    width: 450px;
    padding: 40px 30px;
    background: rgba(52,58,64,0.95);
    color: white;
    border-radius: 12px;
    box-shadow: 0px 10px 25px rgba(0,0,0,0.3);
    text-align: center;
    animation: fadeIn 1s ease;
    transition: 0.3s ease;
}

#register-box:hover {
    transform: translateY(-5px);
    box-shadow: 0px 15px 35px rgba(0,0,0,0.5);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

#register-box h1 {
    margin-bottom: 30px;
    color: #f8f9fa;
    letter-spacing: 1px;
}

#register-box input[type="text"],
#register-box input[type="email"],
#register-box input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    border: 1px solid #ced4da;
    border-radius: 8px;
    font-size: 16px;
    transition: 0.3s ease, box-shadow 0.3s ease;
}

#register-box input[type="text"]:focus,
#register-box input[type="email"]:focus,
#register-box input[type="password"]:focus {
    border-color: #2575fc;
    box-shadow: 0 0 8px rgba(37,117,252,0.5);
    outline: none;
}

#register-box input[type="submit"] {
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

#register-box input[type="submit"]:hover {
    background: #6a11cb;
    transform: scale(1.05);
}

#register-box a.btn-danger {
    transition: 0.3s ease, transform 0.2s ease;
}

#register-box a.btn-danger:hover {
    background: #dc3545;
    transform: scale(1.05);
}

@media (max-width: 500px) {
    #register-box {
        width: 90%;
        padding: 30px 20px;
    }
}
</style>

</head>
<body>

<div class="container" id="register">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div id="register-box" class="shadow">
                <form id="register-form" action="userinsert.php" method="post">
                    <h1 class="text-center"><i class="fas fa-shield-virus"></i> Register</h1>
                    
                    <div class="form-group">
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" id="email" class="form-control" placeholder="Enter your Email" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="password" id="password" class="form-control" placeholder="Make a Password" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="city" id="city" class="form-control" placeholder="Enter your City" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="nic" id="nic" class="form-control" placeholder="Enter your NIC" required>
                    </div>

                    <input type="submit" name="submit" class="btn btn-primary btn-block" value="Register">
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
