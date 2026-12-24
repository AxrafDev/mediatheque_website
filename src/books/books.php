<?php
require_once __DIR__ . '/../functions.php';
requireLogin();
require __DIR__ . '/../db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    try {
        $queryDelete = "DELETE FROM books WHERE id = ?";
        $delete = $pdo->prepare($queryDelete);
        $delete->execute([$_POST['id']]);

        // Reload the page with GET so the deleted book is no longer in the list.
        header('Location: books.php', true, 303);
        exit;
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? null) === 1451) {
            $_SESSION['delete_error'] = "You can't delete this book because it has loans.";
        } else {
            $_SESSION['delete_error'] = 'The book could not be deleted. Please try again.';
        }

        header('Location: books.php', true, 303);
        exit;
    }
}

$error = $_SESSION['delete_error'] ?? '';
unset($_SESSION['delete_error']);

$search = trim($_GET["search"] ?? "");
if ($search !== "") {
    $querySearch = $pdo->prepare("SELECT * FROM books where title LIKE :title OR author LIKE :author ");
    $querySearch->execute([
        "title" => "%$search%",
        "author" => "%$search%"
    ]);
} else {
    $querySearch = $pdo->query('SELECT id,title, author, total_copies FROM books ');
}
$books = $querySearch->fetchAll();












?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books | Library</title>
    <link rel="stylesheet" href="../style.css">
    <script src="main.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[var(--color-cream)] text-[var(--color-text)] antialiased">
    <!-- header -->
    <?php require __DIR__ . '/../header.php'; ?>
    <main class="mx-auto min-h-[calc(100vh-10rem)] max-w-screen-2xl px-4 py-8 sm:px-6 md:px-8 lg:px-10 lg:py-10">
        <section aria-labelledby="books-heading">
            <div class="mb-7 flex flex-col items-center justify-between gap-6 md:flex-row">
                <div class="hidden w-1/4 md:block"></div>

                <div class="text-center">
                    <h1 id="books-heading" class="font-serif text-5xl font-bold tracking-tight text-[var(--color-espresso)] sm:text-6xl">Books</h1>
                    <div class="mt-1 flex items-center justify-center gap-4">
                        <span aria-hidden="true" class="hidden h-0.5 w-16 bg-[var(--color-gold)] sm:block"></span>
                        <p class="font-serif text-lg italic text-[var(--color-brown)] sm:text-xl">Manage your library collection</p>
                        <span aria-hidden="true" class="hidden h-0.5 w-16 bg-[var(--color-gold)] sm:block"></span>
                    </div>
                </div>

                <div class="flex w-full justify-center md:w-1/4 md:justify-end">
                    <a href="books_add.php" class="inline-flex items-center gap-3 rounded-xl border-2 border-[var(--color-gold)] bg-[var(--color-espresso)] px-5 py-3 font-serif text-lg font-semibold text-[var(--color-cream-light)] shadow-sm transition hover:bg-[var(--color-brown)] focus:outline-none focus:ring-2 focus:ring-[var(--color-gold)] focus:ring-offset-2 focus:ring-offset-[var(--color-cream)] sm:px-7 sm:text-xl">
                        <span aria-hidden="true" class="text-3xl leading-none text-[var(--color-gold-light)]">+</span>
                        Add Book
                    </a>
                </div>
            </div>
            <!--  -->
            <!--  -->
            <!--  -->
            <form action="" method="get" role="search" class="mb-5">
                <label for="book-search" class="sr-only">Search books or authors</label>
                <div class="flex items-center gap-3 rounded-xl border-2 border-[var(--color-gold)] bg-[var(--color-cream-light)] px-4 py-3 shadow-sm focus-within:ring-2 focus-within:ring-[var(--color-gold-light)]">
                    <svg aria-hidden="true" class="h-6 w-6 shrink-0 text-[var(--color-espresso)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 5 5"></path>
                    </svg>
                    <input id="book-search" name="search" type="search" placeholder="Search books or authors..." class="w-full bg-transparent font-serif text-lg italic text-[var(--color-text)] outline-none placeholder:text-[var(--color-brown)] sm:text-xl">
                </div>
            </form>
            <?php if ($error): ?>
                <p
                    class="flex justify-center text-red-500 text-2xl"><?= display($error) ?></p>
            <?php endif; ?>
            <div class="mb-4 flex items-center gap-5">
                <p class="whitespace-nowrap font-serif text-lg italic text-[var(--color-text)]">Library collection</p>
                <span aria-hidden="true" class="h-0.5 w-full bg-[var(--color-gold)]"></span>
            </div>

            <div class="overflow-hidden rounded-2xl border-2 border-[var(--color-gold)] bg-[var(--color-cream-light)] shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] border-collapse text-left font-serif">
                        <thead class="bg-[var(--color-espresso)] text-[var(--color-cream-light)]">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-lg font-semibold sm:text-xl">Title</th>
                                <th scope="col" class="px-6 py-3 text-lg font-semibold sm:text-xl">Author</th>
                                <th scope="col" class="px-6 py-3 text-lg font-semibold sm:text-xl">Status</th>
                                <th scope="col" class="px-6 py-3 text-lg font-semibold sm:text-xl">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!--  -->
                            <?php if ($books === false): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center font-serif text-lg text-red-800" role="alert">
                                        Unable to load the books. Please try again later.
                                    </td>
                                </tr>
                            <?php elseif (empty($books)): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center font-serif text-lg text-[var(--color-brown)]">
                                        No books found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($books as $book): ?>
                                    <!--  -->
                                    <tr class="border-t border-[var(--color-gold-light)]">
                                        <td class="px-6 py-3">
                                            <div class="flex items-center gap-4">
                                                <div class="flex h-16 w-12 items-center justify-center rounded border border-[var(--color-gold)] bg-[var(--color-cream)] text-xs text-[var(--color-brown)]">
                                                    Cover
                                                </div>
                                                <span class="font-semibold"><?php echo display($book["title"]) ?></span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-3"><?php echo display($book["author"]) ?></td>
                                        <td class="px-6 py-3">
                                            <span class="<?php
                                                            if ($book["total_copies"] > 0) {
                                                                echo "rounded-full bg-lime-200 px-5 py-1 font-semibold text-green-950";
                                                            } else {
                                                                echo "rounded-full bg-amber-300 px-5 py-1 font-semibold text-amber-950";
                                                            }

                                                            ?>">
                                                <!-- php     -->
                                                <?php
                                                if ($book["total_copies"] > 0) {
                                                    echo "available";
                                                } else {
                                                    echo "unavailable";
                                                }

                                                ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-3">
                                            <div class="flex gap-3">
                                                <form action="books_edit.php" method="get">
                                                    <button type="submit" name="id" value="<?php echo (int) $book["id"] ?>"
                                                        class="rounded-lg border-2 border-[var(--color-gold)] px-4 py-1 text-[var(--color-brown)] transition-colors hover:bg-[var(--color-gold)] hover:text-white">
                                                        Edit
                                                    </button>
                                                </form>

                                                <form action="" method="post">
                                                    <button type="submit" name="id" value="<?php echo (int) $book["id"] ?>"
                                                        class="delete rounded-lg border-2 border-red-900 px-4 py-1 text-red-900 transition-colors hover:bg-red-900 hover:text-white">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <script type="module" src="./main.js"></script>
    </main>
    <?php require __DIR__ . '/../footer.php'; ?>
</body>

</html>
