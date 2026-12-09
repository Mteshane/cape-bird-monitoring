<?php

$host = "localhost";
$database = "cape_bird_monitoring";
$username = "root";
$password = getenv("DB_PASSWORD");

$pdo = new PDO(
    "mysql:host=$host;dbname=$database;charset=utf8mb4",
    $username,
    $password
);

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);