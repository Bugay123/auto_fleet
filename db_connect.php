<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "auto_fleet";

$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    die("Помилка підключення: " . $mysqli->connect_error);
}
?>
