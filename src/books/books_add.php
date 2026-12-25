<?php
require_once __DIR__ . '/../functions.php';
requireLogin();
require __DIR__ . '/../db.php';




$error = '';
$titleError = '';
$authorError = '';
$categoriesError = '';
$isbnError = '';
$publicationYearError = '';
$copiesError = '';
$query = "SELECT id, label FROM categories ORDER BY label ";
$getallcategories = $pdo->prepare($query);
$getallcategories->execute();

$allCategories = $getallcategories->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $categories = $_POST['categories'] ?? [];
    $isbn = trim($_POST['isbn'] ?? '');
    $publication_year = trim($_POST['publication_year'] ?? '');
    $total_copies = trim($_POST['total_copies'] ?? '');


    $titleError = $title === '' ? 'Enter a title.' : '';
    $authorError = $author === '' ? 'Enter an author.' : '';

    if (!is_array($categories) || count($categories) === 0) {
        $categoriesError = 'Select at least one category.';
    } elseif (array_diff(array_map('intval', $categories), array_map('intval', array_column($allCategories, 'id')))) {
        $categoriesError = 'Select valid categories.';
    }

    $isbnError = isValidIsbn13($isbn) ? '' : 'Enter a 13-digit ISBN.';

    $publicationYearError = filter_var($publication_year, FILTER_VALIDATE_INT) === false
        || (int) $publication_year < 1400
        || (int) $publication_year > 2026
        ? 'Enter a publication year between 1400 and 2026.'
        : '';

    $copiesError = filter_var($total_copies, FILTER_VALIDATE_INT) === false
        || (int) $total_copies < 0
        || (int) $total_copies > 1000
        ? 'Enter a number of copies between 0 and 1000.'
        : '';

    if ($titleError === '' && $authorError === '' && $categoriesError === '' && $isbnError === '' && $publicationYearError === '' && $copiesError === '') {
        try {
            $pdo->beginTransaction();
            $queryInsert = 'INSERT INTO books (title, author, isbn, publication_year, total_copies) VALUES (:title,:author, :isbn, :publication_year, :total_copies)';

            $queryAddBooks = $pdo->prepare($queryInsert);
            $queryAddBooks->execute([
                "title" => $title,
                "author" => $author,
                "isbn" => $isbn,
                "publication_year" => $publication_year,
                "total_copies" => $total_copies,
            ]);
            $bookId = $pdo->lastInsertId();
            $booksCategoriesInsert = $pdo->prepare("INSERT INTO book_categories (book_id, category_id) VALUES (?, ?)");
            foreach (array_unique($categories) as $categoryId) {
                $booksCategoriesInsert->execute([$bookId, (int) $categoryId]);
            }
            $pdo->commit();
            header('Location: books.php', true, 303);
            exit;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if (($e->errorInfo[1] ?? null) === 1062) {
                $isbnError = 'A book with this ISBN already exists.';
            } else {
                $error = 'The book could not be saved. Please try again.';
            }
        }
    }
}
?>
















<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book | Library</title>
    <link rel="stylesheet" href="../style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-[#f3eedc] text-[#352218] antialiased">
<?php require __DIR__ . '/../header.php'; ?>

    <main class="mx-auto max-w-screen-2xl px-4 py-7 sm:px-6 md:px-8 lg:px-10 lg:py-8">
        <a href="books.php" class="inline-flex items-center gap-2 font-serif text-xl font-semibold text-[#8b6b1f] underline decoration-2 underline-offset-4 transition-colors hover:text-[#563b2c] focus:outline-none focus:ring-2 focus:ring-[#a18a4d] sm:text-2xl">
            <span aria-hidden="true">←</span> Back to books
        </a>

        <section aria-labelledby="add-book-heading" class="mx-auto mt-1 max-w-5xl">
            <div class="mb-6 text-center">
                <h1 id="add-book-heading" class="font-serif text-5xl font-bold tracking-tight text-[#2b1a12] sm:text-6xl md:text-7xl">Add Book</h1>
                <div class="mt-1 flex items-center justify-center gap-4 sm:gap-6">
                    <span aria-hidden="true" class="hidden h-1 w-16 bg-[#a18a4d] sm:block"></span>
                    <p class="font-serif text-xl italic text-[#563b2c] sm:text-2xl md:text-3xl">Add a new work to your collection</p>
                    <span aria-hidden="true" class="hidden h-1 w-16 bg-[#a18a4d] sm:block"></span>
                </div>
            </div>
            
            <form action="" method="post" class="rounded-2xl border-2 border-[#a18a4d] bg-[#faf6e9] p-5 shadow-lg sm:p-7 md:p-9">
                <?php if ($error !== ''): ?>
                    <p class="mb-4 text-xl font-semibold text-red-700" role="alert"><?= display($error) ?></p>
                <?php endif; ?>
                <!--  -->
                <!--  -->
                <!--  -->
                <div class="space-y-5">
                    <div>
                        <label for="title" class="mb-1 block font-serif text-2xl font-bold sm:text-3xl">Title <span class="text-red-700">*</span></label>
                        <input id="title" name="title" type="text"  class="w-full rounded-xl border-2 border-[#a18a4d] bg-white px-4 py-2 font-serif text-xl outline-none transition focus:border-[#563b2c] focus:ring-2 focus:ring-[#c4a858] sm:text-2xl">
                        <p class="mt-1 font-serif text-lg text-red-700" role="alert"><?= display($titleError) ?></p>
                    </div>

                    <div>
                        <label for="author" class="mb-1 block font-serif text-2xl font-bold sm:text-3xl">Author <span class="text-red-700">*</span></label>
                        <input id="author" name="author" type="text"  class="w-full rounded-xl border-2 border-[#a18a4d] bg-white px-4 py-2 font-serif text-xl outline-none transition focus:border-[#563b2c] focus:ring-2 focus:ring-[#c4a858] sm:text-2xl">
                        <p class="mt-1 font-serif text-lg text-red-700" role="alert"><?= display($authorError) ?></p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                        <div>
                            <label for="isbn" class="mb-1 block font-serif text-2xl font-bold sm:text-3xl">ISBN <span class="text-red-700">*</span></label>
                            <input id="isbn" name="isbn" type="text"  maxlength="13"  class="w-full rounded-xl border-2 border-[#a18a4d] bg-white px-4 py-2 font-serif text-xl outline-none transition focus:border-[#563b2c] focus:ring-2 focus:ring-[#c4a858] sm:text-2xl">
                            <p class="mt-1 font-serif text-lg text-red-700" role="alert"><?= display($isbnError) ?></p>
                        </div>

                        <div>
                            <label for="publication_year" class="mb-1 block font-serif text-2xl font-bold sm:text-3xl">Publication year <span class="text-red-700">*</span></label>
                            <input id="publication_year" name="publication_year"  type="number"  min="1400" max="2026" class="w-full rounded-xl border-2 border-[#a18a4d] bg-white px-4 py-2 font-serif text-xl outline-none transition focus:border-[#563b2c] focus:ring-2 focus:ring-[#c4a858] sm:text-2xl">
                            <p class="mt-1 font-serif text-lg text-red-700" role="alert"><?= display($publicationYearError) ?></p>
                        </div>

                        <div>
                            <label for="total_copies" class="mb-1 block font-serif text-2xl font-bold sm:text-3xl">Number of copies <span class="text-red-700">*</span></label>
                            <input id="total_copies" name="total_copies"  type="number" required min="0" max="1000" value="1" class="w-full rounded-xl border-2 border-[#a18a4d] bg-white px-4 py-2 font-serif text-xl outline-none transition focus:border-[#563b2c] focus:ring-2 focus:ring-[#c4a858] sm:text-2xl">
                            <p class="mt-1 font-serif text-lg text-red-700" role="alert"><?= display($copiesError) ?></p>
                        </div>
                    </div>

                    <fieldset>
                        <legend class="font-serif text-2xl font-bold sm:text-3xl">Categories <span class="text-red-700">*</span></legend>
                        <p class="mb-3 font-serif text-lg italic sm:text-xl">Choose one or more categories</p>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            <?php foreach ($allCategories as $category): ?>
                                <label class="flex cursor-pointer items-center gap-3 rounded-xl border-2 border-[#a18a4d] px-4 py-2 font-serif text-xl font-semibold transition hover:bg-[#f3eedc] focus-within:ring-2 focus-within:ring-[#c4a858] sm:text-2xl">
                                    <input type="checkbox" name="categories[]" value="<?= (int) $category['id'] ?>" class="size-6 accent-[#563b2c]">
                                    <?= display($category['label']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <p class="mt-2 font-serif text-lg text-red-700" role="alert"><?= display($categoriesError) ?></p>
                    </fieldset>
                </div>

                <div class="mt-7 flex flex-col-reverse justify-end gap-3 sm:flex-row sm:gap-5">
                    <a href="books.php" class="inline-flex items-center justify-center rounded-xl border-2 border-[#a18a4d] bg-[#faf6e9] px-7 py-2 font-serif text-xl font-bold text-[#8b6b1f] transition hover:bg-[#f3eedc] focus:outline-none focus:ring-2 focus:ring-[#c4a858] sm:text-2xl">Cancel</a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl border-2 border-[#a18a4d] bg-[#2b1a12] px-7 py-2 font-serif text-xl font-bold text-[#faf6e9] transition hover:bg-[#563b2c] focus:outline-none focus:ring-2 focus:ring-[#c4a858] sm:text-2xl">Save Book</button>
                </div>
            </form>
        </section>
    </main>
        <?php require __DIR__ . '/../footer.php'; ?>
</body>
</html>
