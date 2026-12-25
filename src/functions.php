<?php 

function display(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function isValidIsbn13($isbn): bool {
    $isbn = (string) $isbn;
    return preg_match('/^[0-9]{13}$/', $isbn) === 1
        && filter_var($isbn, FILTER_VALIDATE_INT) !== false;
}

function requireLogin(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['user_id'])) {
        header('Location: ../authentication/login.php');
        exit;
    }
}
?>
