<?php
// Runs when the hosted container starts. Creates the tables only if the database is empty.
if (PHP_SAPI !== 'cli' || !getenv('DB_HOST')) {
    exit; // local Docker loads sql/schema.sql by itself
}

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    getenv('DB_HOST'), getenv('DB_PORT') ?: '3306', getenv('DB_DATABASE'));

try {
    $pdo = new PDO($dsn, getenv('DB_USERNAME'), getenv('DB_PASSWORD'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    if ($pdo->query("SHOW TABLES LIKE 'users'")->fetchColumn()) {
        exit;
    }

    $password = getenv('ADMIN_PASSWORD');
    if (!$password) {
        fwrite(STDERR, "Database not set up: add the ADMIN_PASSWORD variable and redeploy.\n");
        exit;
    }

    $result = $pdo->query(file_get_contents(__DIR__ . '/schema.sql'));
    while ($result->nextRowset()) {
    }

    // Replace the public test password before anyone can use it.
    $pdo->prepare('UPDATE users SET password_hash = ?')
        ->execute([password_hash($password, PASSWORD_DEFAULT)]);

    echo "Database set up.\n";
} catch (PDOException $e) {
    fwrite(STDERR, 'Database setup failed: ' . $e->getMessage() . "\n");
}
