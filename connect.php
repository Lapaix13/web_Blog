<?php

$host = "localhost";
$username = "root";
$password = "";
$db = "bbk";
$dsn = "mysql:host=$host;dbname=$db;charset=utf8";


//เชื่อมต่อฐานข้อมูล
try {
    $pdo = new PDO($dsn, $username, $password);
    // echo "Connected successfully";   
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo $e->getMessage();
}

?>