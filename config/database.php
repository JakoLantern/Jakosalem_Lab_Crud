<?php
$host = "localhost";
$db = "jakosalem_tasklist";
$user = "root";     // default user for XAMPP please change accdingly to your personal XAMPP setup
$pass = "";         // the default password for XAMPP, please change same as user

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //to get associative arrays as a default
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>