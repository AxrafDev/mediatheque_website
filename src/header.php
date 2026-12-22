<?php
require_once __DIR__ . '/functions.php';


$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$navItems = [
    ['label' => 'Books', 'href' => '/books/books.php', 'page' => 'books.php'],
    ['label' => 'Members', 'href' => '/members/members.php', 'page' => 'members.php'],
    ['label' => 'Loans', 'href' => '/loans/loans.php', 'page' => 'loans.php'],
];
?>

<header class="bg-[var(--color-espresso)] text-[var(--color-cream-light)] shadow-md">
    <nav aria-label="Main navigation" class="mx-auto flex max-w-screen-2xl flex-col gap-2 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6 md:px-8 md:py-4 lg:px-10">
        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 md:gap-x-5 lg:gap-x-8">
        <a href="/src/books/books.php" class="self-start rounded-md px-2 py-2 font-serif text-lg transition-colors hover:text-[var(--color-gold-light)] focus:outline-none focus:ring-2 focus:ring-[var(--color-gold-light)] sm:self-auto md:px-3 md:text-xl lg:text-2xl ">BOOKS</a>
        
        <a href="/src/loans/loans.php" class="self-start rounded-md px-2 py-2 font-serif text-lg transition-colors hover:text-[var(--color-gold-light)] focus:outline-none focus:ring-2 focus:ring-[var(--color-gold-light)] sm:self-auto md:px-3 md:text-xl lg:text-2xl">LOANS</a>
    
        <a href="/src/members/members.php" class="self-start rounded-md px-2 py-2 font-serif text-lg transition-colors hover:text-[var(--color-gold-light)] focus:outline-none focus:ring-2 focus:ring-[var(--color-gold-light)] sm:self-auto md:px-3 md:text-xl lg:text-2xl">MEMBERS</a>
    
        </div>


        <a href="/authentication/logout.php"
           class="self-start rounded-md px-2 py-2 font-serif text-lg transition-colors hover:text-[var(--color-gold-light)] focus:outline-none focus:ring-2 focus:ring-[var(--color-gold-light)] sm:self-auto md:px-3 md:text-xl lg:text-2xl">
            Logout
        </a>
    </nav>
</header>
