<?php
session_start();              
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';

if(isset($_SESSION["user_id"])){
        header('Location: ../books/books.php');
        exit;
}

    $error = '';

if($_SERVER["REQUEST_METHOD" ] == "POST"){

    $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $_SESSION["email"] = $email;


    if(!$email || $password === ''){
        $error = "Please enter a valid email and a password";
    }
    else{
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if($user && password_verify($password,$user["password_hash"])){
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'];
            header('Location: ../books/books.php');
            exit;
        }else{
            $error =  'Invalid email or password.';
        }
    }

};
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in | Books</title>
    <link rel="stylesheet" href="../style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-[var(--color-cream)] text-[var(--color-text)] antialiased">
   
    <main class="flex min-h-screen items-center justify-center px-5 py-10 md:px-8 md:py-12 lg:px-12">
        <section class="w-full max-w-md rounded-2xl border border-[var(--color-gold)]/30 bg-[var(--color-cream-light)] px-6 py-8 shadow-xl shadow-[var(--color-espresso)]/10 md:max-w-lg md:px-10 md:py-10 lg:max-w-xl lg:px-14 lg:py-12">
            <header class="mb-8 text-center md:mb-10">
                <div class="mb-8 md:mb-10">
                    <p class="font-serif text-5xl font-bold tracking-tight text-[var(--color-espresso)] md:text-6xl lg:text-7xl">Books</p>
                    <div class="mt-3 flex items-center justify-center gap-3 text-[var(--color-gold)] md:mt-4 md:gap-4">
                        <span class="h-px w-12 bg-[var(--color-gold)] md:w-16"></span>
                        <svg aria-hidden="true" viewBox="0 0 48 40" fill="none" class="h-9 w-11 md:h-11 md:w-12">
                            <path d="M7 7.5 32 3l9 4-24 5.5-10-5Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                            <path d="M7 8v7l10 5V13m0 0 24-5v7l-24 5m-10-5 25-5 9 4-24 5-10-4Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                            <path d="M7 20v7l10 5V25m0 0 24-5v7l-24 5m-10-5 25-5 9 4-24 5-10-4Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                        </svg>
                        <span class="h-px w-12 bg-[var(--color-gold)] md:w-16"></span>
                    </div>
                </div>
                <h1 class="font-serif text-4xl font-bold text-[var(--color-espresso)] md:text-5xl lg:text-6xl">Sign in</h1>

        
                <p class="mt-2 font-serif text-base text-[var(--color-brown)] md:mt-3 md:text-lg lg:text-xl">Sign in to your librarian account</p>
            </header>

            <form action="<?= display($_SERVER["PHP_SELF"] ?? "") ?>" method="post" class="space-y-5 md:space-y-6">
                <div>
                    <label for="email" class="mb-2 block font-serif text-base font-semibold text-[var(--color-espresso)] md:text-lg">Email</label>
                    <input id="email" name="email" type="email" autocomplete="username" required
                        class="w-full rounded-lg border-2 border-[var(--color-gold)] bg-transparent px-4 py-3 text-base text-[var(--color-text)] outline-none transition placeholder:text-[var(--color-brown)]/60 focus:border-[var(--color-espresso)] focus:ring-4 focus:ring-[var(--color-gold)]/15 md:py-3.5">
                </div>

                <div>
                    <label for="password" class="mb-2 block font-serif text-base font-semibold text-[var(--color-espresso)] md:text-lg">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        class="w-full rounded-lg border-2 border-[var(--color-gold)] bg-transparent px-4 py-3 text-base text-[var(--color-text)] outline-none transition focus:border-[var(--color-espresso)] focus:ring-4 focus:ring-[var(--color-gold)]/15 md:py-3.5">
                </div>
                        <?php if ($error): ?>
                <p style="color:red"><?= display($error) ?></p>
            <?php endif; ?>
                <button type="submit" class="w-full rounded-lg bg-[var(--color-espresso)] px-5 py-3.5 font-serif text-lg font-semibold tracking-[0.14em] text-[var(--color-cream-light)] shadow-md transition hover:bg-[var(--color-brown)] focus:outline-none focus:ring-4 focus:ring-[var(--color-gold)]/40 active:translate-y-px md:py-4 md:text-xl">
                    LOG IN
                </button>
            </form>
        </section>
    </main>
</body>
</html>

