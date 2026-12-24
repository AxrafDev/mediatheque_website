<?php
require_once __DIR__ . '/../functions.php';
requireLogin();
require __DIR__ . '/../db.php';


try {
    $query = 'SELECT m.first_name,m.last_name,b.title,l.loan_date,l.due_date,l.return_date FROM books as b 
                join loans as l on l.member_id = b.id
                join members as m on m.id = l.member_id';

            



} catch (\Throwable $th) {
    //throw $th;
}















?>












<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loans | Library</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-[#f3edda] font-serif text-[#2c1a12]">
    <?php require __DIR__ . '/../header.php'; ?>

    <main class="mx-auto max-w-screen-2xl space-y-6 px-4 py-6 sm:px-6 lg:px-10">
        <section class="rounded-2xl border-2 border-[#b58a12] bg-[#faf7ea] p-5 shadow-md sm:p-8">
            <div class="mb-5 flex items-center justify-center gap-5">
                <span class="hidden h-1 w-16 bg-[#b58a12] sm:block"></span>
                <h1 class="text-4xl font-bold sm:text-5xl">New loan</h1>
                <span class="hidden h-1 w-16 bg-[#b58a12] sm:block"></span>
            </div>

            <form action="" method="post" class="mx-auto max-w-5xl">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 sm:gap-8">
                    <label class="text-2xl font-bold">
                        Member <span class="text-red-700">*</span>
                        <select name="member_id" class="mt-2 w-full rounded-xl border-2 border-[#b58a12] bg-white px-4 py-2 font-normal">
                            <option selected disabled>Select</option>
                        </select>
                    </label>

                    <label class="text-2xl font-bold">
                        Book <span class="text-red-700">*</span>
                        <select name="book_id" class="mt-2 w-full rounded-xl border-2 border-[#b58a12] bg-white px-4 py-2 font-normal">
                            <option selected disabled>Select</option>
                        </select>
                    </label>
                </div>

                <div class="mt-6 flex justify-center">
                    <button type="submit" class="rounded-xl border-2 border-[#b58a12] bg-[#3b2115] px-8 py-3 text-xl font-bold text-[#faf7ea] hover:bg-[#57351f]">
                        Register loan
                    </button>
                </div>
            </form>
        </section>

        <section class="rounded-2xl border-2 border-[#b58a12] bg-[#faf7ea] p-4 shadow-md sm:p-6">
            <div class="mb-6 flex items-center justify-center gap-5">
                <span class="hidden h-1 w-16 bg-[#b58a12] sm:block"></span>
                <h2 class="text-4xl font-bold sm:text-5xl">Loans</h2>
                <span class="hidden h-1 w-16 bg-[#b58a12] sm:block"></span>
            </div>

            <div class="overflow-x-auto rounded-xl border-2 border-[#b58a12]">
                <table class="w-full min-w-[900px] border-collapse text-left text-lg sm:text-xl">
                    <thead class="bg-[#3b2115] text-[#faf7ea]">
                        <tr>
                            <th class="px-4 py-3">Member</th>
                            <th class="px-4 py-3">Book</th>
                            <th class="px-4 py-3">Loan date</th>
                            <th class="px-4 py-3">Expected return</th>
                            <th class="px-4 py-3">Return date</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!--  -->
                    <!--  -->
                        <!--  -->
                        <tr class="border-t-2 border-[#b58a12]">
                            <td class="px-4 py-3">Sara Amrani</td>
                            <td class="px-4 py-3">The Stranger</td>
                            <td class="px-4 py-3">24/12/2026</td>
                            <td class="px-4 py-3">07/01/2027</td>
                            <td class="px-4 py-3">—</td>
                            <td class="px-4 py-3"><span class="rounded-full bg-blue-200 px-4 py-1 font-bold text-blue-900">Active</span></td>
                            <td class="px-4 py-3"><button type="button" class="rounded-lg border-2 border-[#b58a12] bg-[#3b2115] px-4 py-1 font-bold text-white transition-colors hover:bg-[#57351f]">Return</button></td>
                        </tr>
                      
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
