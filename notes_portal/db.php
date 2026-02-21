<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "notes_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("<h2>Connection failed</h2><p>" . mysqli_connect_error() . "</p><p><b>Fix:</b> 1) Start MySQL in XAMPP/WAMP<br>2) Create database: <code>CREATE DATABASE notes_db;</code> in phpMyAdmin</p>");
}
?>
