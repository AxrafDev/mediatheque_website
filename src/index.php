<?php
try {
    $pdo = new PDO(
        'mysql:host=db;dbname=mediatheque;charset=utf8mb4',
        'user',
        'password',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "Connected to the database!";
} catch (PDOException $e) {
    echo "Connection failed.";
}