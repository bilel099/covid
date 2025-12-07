<?php
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "covidv";
$port = 3307;

// Créer la connexion
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

// Vérifier la connexion
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Connexion OK
// echo "Connexion réussie";
?>
