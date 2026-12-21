<?php

$host = "db";
$dbname = "mediatheque";
$dbuser = "user";
$dbpassword = "password";


$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

$dbh = new PDO($dsn,$dbuser,$dbpassword);
try {
    $pdo = new PDO($dsn, $dbuser, $dbpassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Log details privately while developing.
    error_log($e->getMessage());

    // Don't show database credentials or internal details to website visitors.
    die('Could not connect to the database.');
};


$sqlinsert = 'INSERT INTO books (title, author, isbn, publication_year, total_copies) VALUES (:title,:author, :isbn, :publication_year, :total_copies)';

$title = "batman";
$author = "idk";
$isbn = 1234567891234;
$publication_year = 2020;
$total_copies = 12;
$stmt = $pdo->prepare($sqlinsert);  
$stmt->execute([
    "title" =>$title,
    "author"=>$author, 
    "isbn"=>$isbn, 
    "publication_year"=>$publication_year, 
    "total_copies"=> $total_copies,
]);







?>