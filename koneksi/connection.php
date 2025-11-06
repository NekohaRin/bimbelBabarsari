<?php
$server = 'localhost';
$user = 'root';
$password = 'Sc1encen';
$database = 'bimbelku';

$connect = mysqli_connect($server, $user, $password, $database);

if (!$connect) {
    die("Connection Failed: " . mysqli_connect_errno());
}

date_default_timezone_set('Asia/Jakarta');
