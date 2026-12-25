<?php
require_once __DIR__ . '/../functions.php';
requireLogin();
require __DIR__ . '/../db.php';

$query = 'SELECT id, label FROM categories ORDER BY label';
$getallcategories= $pdo->prepare($query);
$getallcategories->execute();
$allCategories =$getallcategories->fetchall();


$queryGet = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$queryGet->execute([$_GET["id"]]);
$book = $queryGet->fetch();

$queryGetCategories = $pdo->prepare("SELECT category_id FROM book_categories WHERE book_id = ?");
$queryGetCategories->execute([$_GET['id']]);
$CategoriesChecked =$queryGetCategories->fetchAll(PDO::FETCH_COLUMN);



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $categories = $_POST['categories'] ?? [];
    $isbn = trim($_POST['isbn'] ?? '');
    $publication_year = trim($_POST['publication_year'] ?? '');
    $total_copies = trim($_POST['total_copies'] ?? '');


    if ($title === '') {
        $error = 'Enter a title.';
    } elseif ($author === '') {
        $error = 'Enter an author.';
    } elseif (!is_array($categories) || count($categories) === 0) {
        $error = 'Select at least one category.';
    } elseif (array_diff(array_map('intval', $categories), array_column($allCategories, 'id'))) {
        $error = 'Select valid categories.';
    } elseif (!isValidIsbn13($isbn)) {
        $error = 'Enter a valid ISBN-13.';
    } elseif (
        filter_var($publication_year, FILTER_VALIDATE_INT) === false|| (int) $publication_year < 1400 || (int) $publication_year > 2026
    ) {
        $error = 'Enter a publication year between 1400 and 2026.';
    } elseif (
        filter_var($total_copies, FILTER_VALIDATE_INT) === false || (int) $total_copies < 0 || (int) $total_copies > 1000
    ) {
        $error = 'Enter a number of copies between 0 and 1000.';
    }else{


    try {
        // $queryInsert = 'INSERT INTO books (title, author, isbn, publication_year, total_copies) VALUES (:title,:author, :isbn, :publication_year, :total_copies)';
        $queryUpdate = 'UPDATE books SET title = ?, author = ?, isbn = ?, publication_year = ?, total_copies = ? WHERE id = ?';

         $queryAddBooks = $pdo->prepare($queryUpdate);  

        $queryAddBooks->execute([$title, $author, $isbn, $publication_year, $total_copies,$_GET["id"]]);

        $bookId = $_GET["id"];
        $booksCategoriesInsert = $pdo->prepare("INSERT INTO book_categories (book_id, category_id) VALUES (?, ?)");

        $queryDeletCategories = "DELETE FROM book_categories WHERE book_id = ?";
        $deleteCategory = $pdo->prepare($queryDeletCategories);
        $deleteCategory->execute([$_GET['id']]);

        foreach (array_unique($categories) as $categoryId) {
            $booksCategoriesInsert->execute([$bookId, (int) $categoryId]);
        }
    
        header('Location: books.php', true, 303);
        exit;
    } catch(PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = ($e->errorInfo[1] ?? null) === 1062
            ? 'A book with this ISBN already exists.'
            : 'The book could not be saved. Please try again.';
    }



}
}





?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book | Library</title>
    <link rel="stylesheet" href="../style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-[#F3EDDA] font-serif text-[#2C1A12] antialiased">
    <?php require __DIR__ . '/../header.php'; ?>

    <main class="mx-auto max-w-screen-2xl px-4 py-7 sm:px-6 md:px-8 lg:px-10 lg:py-8">
        <a href="books.php" class="inline-flex items-center gap-2 text-xl font-semibold text-[#9E8850] underline decoration-2 underline-offset-4 transition-colors hover:text-[#2C1A12] focus:outline-none focus:ring-2 focus:ring-[#9E8850] sm:text-2xl">
            <span aria-hidden="true">←</span> Back to books
        </a>

        <section aria-labelledby="edit-book-heading" class="mx-auto mt-1 max-w-5xl">
            <div class="mb-6 text-center">
                <h1 id="edit-book-heading" class="text-5xl font-bold tracking-tight sm:text-6xl md:text-7xl">Edit Book</h1>
                <div class="mt-2 flex items-center justify-center gap-4 sm:gap-6">
                    <span aria-hidden="true" class="hidden h-1 w-16 bg-[#9E8850] sm:block"></span>
                    <p class="text-xl italic text-[#2C1A12] sm:text-2xl md:text-3xl">Update this work's details</p>
                    <span aria-hidden="true" class="hidden h-1 w-16 bg-[#9E8850] sm:block"></span>
                </div>
            </div>

            <form action="" method="post" class="rounded-2xl border border-[#9E8850] bg-[#FAF7EA] p-5 shadow-sm sm:p-7 md:p-9">
                <?php if (!empty($error)): ?>
                    <p class="mb-4 text-center text-xl font-semibold text-red-700" role="alert"><?= display($error) ?></p>
                <?php endif; ?>
                <div class="space-y-5">
                    <div>
                        <label for="title" class="mb-1 block text-2xl font-bold sm:text-3xl">Title <span class="text-[#7A1F1F]">*</span></label>
                        <input id="title" name="title" type="text" value="<?php echo display($book['title'] ?? ''); ?>" required class="w-full rounded-xl border border-[#9E8850] bg-[#FAF7EA] px-4 py-2 text-xl outline-none transition focus:ring-2 focus:ring-[#9E8850] sm:text-2xl">
                    </div>

                    <div>
                        <label for="author" class="mb-1 block text-2xl font-bold sm:text-3xl">Author <span class="text-[#7A1F1F]">*</span></label>
                        <input id="author" name="author" type="text" value="<?php echo display($book['author'] ?? ''); ?>" required class="w-full rounded-xl border border-[#9E8850] bg-[#FAF7EA] px-4 py-2 text-xl outline-none transition focus:ring-2 focus:ring-[#9E8850] sm:text-2xl">
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                        <div>
                            <label for="isbn" class="mb-1 block text-2xl font-bold sm:text-3xl">ISBN <span class="text-[#7A1F1F]">*</span></label>
                            <input id="isbn" name="isbn" type="text" value="<?php echo display($book['isbn'] ?? ''); ?>" class="w-full rounded-xl border border-[#9E8850] bg-[#FAF7EA] px-4 py-2 text-xl outline-none transition focus:ring-2 focus:ring-[#9E8850] sm:text-2xl">
                        </div>

                        <div>
                            <label for="publication_year" class="mb-1 block text-2xl font-bold sm:text-3xl">Publication year <span class="text-[#7A1F1F]">*</span></label>
                            <input id="publication_year" name="publication_year" type="number" value="<?php echo display((string) ($book['publication_year'] ?? '')); ?>" min="1400" max="2026" required class="w-full rounded-xl border border-[#9E8850] bg-[#FAF7EA] px-4 py-2 text-xl outline-none transition focus:ring-2 focus:ring-[#9E8850] sm:text-2xl">
                        </div>

                        <div>
                            <label for="total_copies" class="mb-1 block text-2xl font-bold sm:text-3xl">Copies <span class="text-[#7A1F1F]">*</span></label>
                            <input id="total_copies" name="total_copies" type="number" value="<?php echo display((string) ($book['total_copies'] ?? '')); ?>" min="0" max="1000" required class="w-full rounded-xl border border-[#9E8850] bg-[#FAF7EA] px-4 py-2 text-xl outline-none transition focus:ring-2 focus:ring-[#9E8850] sm:text-2xl">
                        </div>
                    </div>

                    <fieldset>
                        <legend class="text-2xl font-bold sm:text-3xl">Categories <span class="text-[#7A1F1F]">*</span></legend>
                        <p class="mb-3 text-lg italic sm:text-xl">Choose one or more categories</p>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            <?php foreach ($allCategories as $category): ?>
                                <label class="flex cursor-pointer items-center gap-3 rounded-xl border-2 border-[#a18a4d] px-4 py-2 font-serif text-xl font-semibold transition hover:bg-[#f3eedc] focus-within:ring-2 focus-within:ring-[#c4a858] sm:text-2xl">
                                    <input type="checkbox"<?=in_array($category['id'], $CategoriesChecked) ? "checked" : "";?>     name="categories[]" value="<?= (int) $category['id'] ?>" class="size-6 accent-[#563b2c]">
                                    <?= display($category['label']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                </div>

                <div class="mt-7 flex flex-col-reverse justify-end gap-3 sm:flex-row sm:gap-5">
                    <a href="books.php" class="inline-flex items-center justify-center rounded-xl border border-[#9E8850] bg-[#FAF7EA] px-7 py-2 text-xl font-bold text-[#9E8850] transition hover:bg-[#F3EDDA] focus:outline-none focus:ring-2 focus:ring-[#9E8850] sm:text-2xl">Cancel</a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl border border-[#9E8850] bg-[#2C1A12] px-7 py-2 text-xl font-bold text-[#FAF7EA] transition hover:bg-[#40291D] focus:outline-none focus:ring-2 focus:ring-[#9E8850] sm:text-2xl">Update Book</button>
                </div>
            </form>
        </section>
    </main>
        <?php require __DIR__ . '/../footer.php'; ?>
</body>
</html>
