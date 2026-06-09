<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname="restaurantpos";
$myCon = new mysqli($servername, $username, $password, $dbname);

if($myCon->connect_error){
    die("Connection Failed: " .$myCon->connect_error);
}
$brandName = "SOVANNARITH STORE";
?>