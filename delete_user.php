<?php
session_start();
include "db.php";
if (!isset($_SESSION['user'])) header("Location: login.php");

$matric = $_GET['matric'];

mysqli_query($connect, "DELETE FROM users WHERE matric='$matric'");

header("Location: user_list.php");
