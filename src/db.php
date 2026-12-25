<?php

$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '3306';
$dbname = getenv('DB_DATABASE') ?: (getenv('DB_NAME') ?: 'mediatheque');
$dbuser = getenv('DB_USERNAME') ?: (getenv('DB_USER') ?: 'user');
$dbpassword = getenv('DB_PASSWORD') ?: 'password';

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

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

//////////INSERTING/////
// $sqlinsert = 'INSERT INTO books (title, author, isbn, publication_year, total_copies) VALUES (:title,:author, :isbn, :publication_year, :total_copies)';

// $title = "batman";
// $author = "idk";
// $isbn = 123456789124;
// $publication_year = 2020;
// $total_copies = 12;
// $stmt = $pdo->prepare($sqlinsert);  
// $stmt->execute([
//     "title" =>$title,
//     "author"=>$author, 
//     "isbn"=>$isbn, 
//     "publication_year"=>$publication_year, 
//     "total_copies"=> $total_copies,
// ]);

////////////FETCHING ONE USER ///////////
// $bookId = $pdo->lastInsertId();

// $s = $pdo->prepare('SELECT id, title FROM books WHERE id = :id');
// $s->execute(['id' => $bookId]);

// $book = $s->fetch();

// if ($book) {
//     echo $book['title'];
// } else {
//     echo 'Book not found.';
// }



////////////FETCHING ALL USERS ///////////


// $quaryBooksGet = $pdo->query('SELECT title, author, total_copies FROM books ');
// $books = $quaryBooksGet->fetchAll();

// foreach ($books as $book) {
//     echo htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') . '<br>';
// }


////////////UPDATING A USER ///////////


// $stmt = $pdo->prepare(
//     'UPDATE users SET name = :name WHERE id = :id'
// );

// $stmt->execute([
//     'name' => 'Maya Chen',
//     'id' => 1,
// ]);


////////////DELETING USERS ///////////



// $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
// $stmt->execute(['id' => 1]);



?>
