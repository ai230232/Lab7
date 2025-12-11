<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "lab7";  

$connect = mysqli_connect($host, $user, $pass, $dbname);

if (!$connect) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
