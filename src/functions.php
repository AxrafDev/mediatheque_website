<?php 

function display(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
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
