<?php
require_once __DIR__ . '/../functions.php';
requireLogin();
require __DIR__ . '/../db.php';
require_once __DIR__ . '/../classes/members.php';

try {
    $query = 'SELECT l.id, m.first_name, m.last_name, b.title,l.loan_date, l.due_date, l.return_date
        FROM loans AS l
        LEFT JOIN books AS b ON b.id = l.book_id
        LEFT JOIN members AS m ON m.id = l.member_id
        ORDER BY l.loan_date DESC';

    $getInfos = $pdo->prepare($query);
    $getInfos->execute();
    $data = $getInfos->fetchAll();
} catch (PDOException $e) {
    //////////////////////
}



if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["loan_id"])) {

       $pdo->beginTransaction();

    $findLoan = $pdo->prepare(
        'SELECT book_id FROM loans WHERE id = ? AND return_date IS NULL'
    );
    $findLoan->execute([$_POST['loan_id']]);
    $loan = $findLoan->fetch();

    if ($loan) {
        $update = $pdo->prepare(
            'UPDATE loans SET return_date = ? WHERE id = ? AND return_date IS NULL'
        );
        $update->execute([date('Y-m-d'), $_POST['loan_id']]);

        if ($update->rowCount() === 1) {
            $add = $pdo->prepare(
                'UPDATE books SET total_copies = total_copies + 1 WHERE id = ?'
            );
            $add->execute([$loan['book_id']]);
        }
    }

    $pdo->commit();

    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}


$querybooks = "SELECT id,title FROM  books";
$getbooks = $pdo->prepare($querybooks);
$getbooks->execute();
$books = $getbooks->fetchAll();


$querymembers = "SELECT id,first_name,last_name FROM  members";
$getmembers = $pdo->prepare($querymembers);
$getmembers->execute();
$members = $getmembers->fetchAll();





if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);   // show it only once





if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['member_id']) && !empty($_POST['book_id'])) {
    try {
        $pdo->beginTransaction();

        $update = $pdo->prepare('UPDATE books SET total_copies = total_copies - 1 WHERE id = ? AND total_copies > 0');
        $update->execute([$_POST['book_id']]);

        if ($update->rowCount() === 0) {
            $pdo->rollBack();
            $_SESSION['error'] = 'No copies available.';
            header("Location: " . $_SERVER["PHP_SELF"]);
            exit;
        } else {
            $dueDate = (new DateTime())->modify('+14 days')->format('Y-m-d');
            $insertLoan = $pdo->prepare('INSERT INTO loans(loan_date,due_date,member_id,book_id) VALUES (?,?,?,?)');
            $insertLoan->execute([date('Y-m-d'), $dueDate, $_POST['member_id'], $_POST['book_id']]);

            $pdo->commit();
            header("Location: " . $_SERVER["PHP_SELF"]);
            exit;
        }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $_SESSION['error'] = 'Unable to save the loan.';
        header("Location: " . $_SERVER["PHP_SELF"]);
        exit;
    }
}



































// if($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['member_id']) && !empty($_POST['book_id'])){
//     $dueDate = (new DateTime())->modify('+14 days')->format('Y-m-d');
//     $queryAdd = "INSERT INTO loans(loan_date,due_date,member_id,book_id) VALUES (?,?,?,?)";
//     $insertLoan = $pdo->prepare($queryAdd);
//     $insertLoan->execute([date('Y-m-d'),$dueDate,$_POST["member_id"],$_POST["book_id"]]);
//     header("Location: " . $_SERVER["PHP_SELF"]);
//     exit;
// }


?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loans | Library</title>
    <link rel="stylesheet" href="../style.css">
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
            <!--  -->
            <!--  -->
            <!--  -->
            <!--  -->
            <form action="" method="post" class="mx-auto max-w-5xl">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 sm:gap-8">
                    <label class="text-2xl font-bold">
                        Member <span class="text-red-700">*</span>
                        <select name="member_id" class="mt-2 w-full rounded-xl border-2 border-[#b58a12] bg-white px-4 py-2 font-normal">
                            <option selected disabled>Select</option>
                            <?php foreach ($members as $member): ?>
                                <option value="<?= display($member["id"]) ?>"><?= display($member["first_name"] . $member["last_name"]) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label class="text-2xl font-bold">
                        Book <span class="text-red-700">*</span>
                        <select name="book_id" class="mt-2 w-full rounded-xl border-2 border-[#b58a12] bg-white px-4 py-2 font-normal">
                            <option selected disabled>Select</option>
                            <?php foreach ($books as $book): ?>
                                <option value="<?= display($book["id"]) ?>"><?= display($book["title"]) ?></option>
                            <?php endforeach; ?>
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
        <?php if ($error !== ''): ?>
            <p class="mt-4 text-center text-red-700" role="alert">
                <?= display($error) ?>
            </p>
        <?php endif; ?>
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
                        <?php foreach ($data as $element): ?>
                            <tr class="border-t-2 border-[#b58a12]">
                                <td class="px-4 py-3"><?= display($element["first_name"] . $element["last_name"]) ?></td>
                                <td class="px-4 py-3"><?= display($element["title"]) ?></td>
                                <td class="px-4 py-3"><?= display($element["loan_date"]) ?></td>
                                <td class="px-4 py-3"><?= display($element["due_date"]) ?></td>
                                <td class="px-4 py-3"><?= display($element["return_date"] ? $element["return_date"] : "--------------") ?></td>
                                <?php if ($element["return_date"]) {
                                    echo '<td class="px-4 py-3"><span class="rounded-full bg-green-200 px-4 py-1 font-bold text-green-900">Returned</span></td>';
                                } else {
                                    echo '<td class="px-4 py-3"><span class="rounded-full bg-blue-200 px-4 py-1 font-bold text-blue-900">Active</span></td>';
                                    echo '<td class="px-4 py-3">
                                            <form method="post" action="">
                                                <input type="hidden" name="loan_id" value="' . (int) $element['id'] . '">
                                                <button type="submit" class="rounded-lg border-2 border-[#b58a12] bg-[#3b2115] px-4 py-1 font-bold text-white transition-colors hover:bg-[#57351f]">Return</button>
                                            </form>
                                           </td>';
                                } ?>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <?php require __DIR__ . '/../footer.php'; ?>
</body>

</html>