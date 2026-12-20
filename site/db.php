<?php

$host = "localhost";
$db_name = "golden_crust_bakery";
$db_user = "root";
$db_password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_password,
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
    );
    // echo "Connected to the database.";
} catch (PDOException $ex) {
    die("Could not connect to database.");
}
