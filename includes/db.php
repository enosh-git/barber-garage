<?php
$host = "sql112.infinityfree.com";
$username = "if0_42094788";
$password = "sYYsgORgTzo";
$database = "if0_42094788_barberdb";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>