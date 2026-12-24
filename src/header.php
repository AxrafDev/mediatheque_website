<?php
require_once __DIR__ . '/functions.php';


$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>

    <header class="border-b-4 border-[#a18a4d] bg-[#2b1a12] text-[#faf6e9] shadow-md">
        <nav aria-label="Main navigation" class="mx-auto flex max-w-screen-2xl flex-col gap-2 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6 md:px-8 md:py-2 lg:px-10">
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 md:gap-x-5 lg:gap-x-8">
                <a href="../books/books.php" aria-current="page" class="self-start rounded-md border-b-4 border-[#c4a858] px-2 py-1 font-serif text-lg font-bold transition-colors hover:text-[#c4a858] focus:outline-none focus:ring-2 focus:ring-[#c4a858] sm:self-auto md:px-3 md:text-xl lg:text-2xl">BOOKS</a>
                <a href="../loans/loans.php" class="self-start rounded-md px-2 py-1 font-serif text-lg transition-colors hover:text-[#c4a858] focus:outline-none focus:ring-2 focus:ring-[#c4a858] sm:self-auto md:px-3 md:text-xl lg:text-2xl">LOANS</a>
                <a href="../members/members.php" class="self-start rounded-md px-2 py-1 font-serif text-lg transition-colors hover:text-[#c4a858] focus:outline-none focus:ring-2 focus:ring-[#c4a858] sm:self-auto md:px-3 md:text-xl lg:text-2xl">MEMBERS</a>
            </div>
            <a href="../authentication/logout.php" class="self-start rounded-md px-2 py-1 font-serif text-lg transition-colors hover:text-[#c4a858] focus:outline-none focus:ring-2 focus:ring-[#c4a858] sm:self-auto md:px-3 md:text-xl lg:text-2xl">Logout</a>
        </nav>
    </header>