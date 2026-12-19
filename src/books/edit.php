<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = filter_input(
    $isPost ? INPUT_POST : INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);
if (!$id && $isPost) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
}

$book = null;
$loadError = '';
$errors = [];
$updated = !$isPost && isset($_GET['updated']);
$categories = [];
$form = [
    'title'          => '',
    'author'         => '',
    'isbn'           => '',
    'category_id'    => '',
    'year_published' => '',
    'quantity'       => '',
];

if (!$id) {
    http_response_code(400);
    $loadError = 'Invalid book ID.';
} else {
    $stmt = $pdo->prepare(
        'SELECT id, title, author, isbn, category_id, year_published, quantity
         FROM books
         WHERE id = :id'
    );
    $stmt->execute([':id' => $id]);
    $book = $stmt->fetch();

    if (!$book) {
        http_response_code(404);
        $loadError = 'Book not found.';
    } else {
        $catStmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
        $catStmt->execute();
        $categories = $catStmt->fetchAll();

        $form = [
            'title'          => (string) $book['title'],
            'author'         => (string) $book['author'],
            'isbn'           => (string) $book['isbn'],
            'category_id'    => $book['category_id'] === null ? '' : (string) $book['category_id'],
            'year_published' => (string) $book['year_published'],
            'quantity'       => (string) $book['quantity'],
        ];

        if ($isPost) {
            foreach ($form as $key => $_) {
                $form[$key] = trim((string) ($_POST[$key] ?? ''));
            }

            $token = $_POST['csrf_token'] ?? '';
            if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
                $errors[] = 'Your session expired. Submit the form again.';
            }

            if ($form['title'] === '' || mb_strlen($form['title']) > 255) {
                $errors[] = 'Title is required and must be 255 characters or fewer.';
            }

            if ($form['author'] === '' || mb_strlen($form['author']) > 255) {
                $errors[] = 'Author is required and must be 255 characters or fewer.';
            }

            $isbnClean = str_replace(['-', ' '], '', $form['isbn']);
            if (!preg_match('/^(\d{10}|\d{13})$/', $isbnClean)) {
                $errors[] = 'ISBN must have 10 or 13 digits.';
            }

            $validCategoryIds = array_map('intval', array_column($categories, 'id'));
            if (!ctype_digit($form['category_id']) || !in_array((int) $form['category_id'], $validCategoryIds, true)) {
                $errors[] = 'Select a valid category.';
            }

            $currentYear = (int) date('Y');
            if (!ctype_digit($form['year_published']) || (int) $form['year_published'] < 1000 || (int) $form['year_published'] > $currentYear) {
                $errors[] = "Year published must be between 1000 and {$currentYear}.";
            }

            if (!ctype_digit($form['quantity']) || (int) $form['quantity'] > 2147483647) {
                $errors[] = 'Quantity must be a whole number of 0 or more.';
            }

            if (!$errors) {
                try {
                    $update = $pdo->prepare(
                        'UPDATE books
                         SET title = :title,
                             author = :author,
                             isbn = :isbn,
                             category_id = :category_id,
                             year_published = :year_published,
                             quantity = :quantity
                         WHERE id = :id'
                    );
                    $update->execute([
                        ':title'          => $form['title'],
                        ':author'         => $form['author'],
                        ':isbn'           => $isbnClean,
                        ':category_id'    => (int) $form['category_id'],
                        ':year_published' => (int) $form['year_published'],
                        ':quantity'       => (int) $form['quantity'],
                        ':id'             => $id,
                    ]);

                    // Redirect after POST so a browser refresh does not submit twice.
                    header("Location: edit.php?id={$id}&updated=1");
                    exit;
                } catch (PDOException $ex) {
                    if ($ex->getCode() === '23000') {
                        $errors[] = 'A book with this ISBN already exists.';
                    } else {
                        $errors[] = 'Could not update the book. Try again.';
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Book</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav aria-label="Main navigation">
    <a href="../index.php">Home</a>
    <a href="list.php">Books</a>
    <a href="add.php">Add Book</a>
    <a href="../categories/list.php">Categories</a>
    <a href="../categories/add.php">Add Category</a>
</nav>
<main class="container">
    <h1>Edit Book</h1>

    <?php if ($loadError !== ''): ?>
        <p class="alert alert-error" role="alert"><?= e($loadError) ?></p>
        <a class="btn btn-secondary" href="list.php">Back to books</a>
    <?php elseif ($book): ?>
        <?php if ($updated): ?>
            <p class="alert alert-success" role="status">Book updated successfully.</p>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="alert alert-error" role="alert">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <form method="post" action="edit.php?id=<?= (int) $book['id'] ?>">
                <input type="hidden" name="id" value="<?= (int) $book['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                <label for="title">Title</label>
                <input type="text" id="title" name="title" maxlength="255" required value="<?= e($form['title']) ?>">

                <label for="author">Author</label>
                <input type="text" id="author" name="author" maxlength="255" required value="<?= e($form['author']) ?>">

                <label for="isbn">ISBN (10 or 13 digits)</label>
                <input type="text" id="isbn" name="isbn" maxlength="17" required value="<?= e($form['isbn']) ?>">

                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Select category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (string) $cat['id'] === $form['category_id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="year_published">Year Published</label>
                <input type="number" id="year_published" name="year_published" min="1000" max="<?= (int) date('Y') ?>" required value="<?= e($form['year_published']) ?>">

                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" min="0" required value="<?= e($form['quantity']) ?>">

                <div>
                    <button type="submit">Update Book</button>
                    <a class="btn btn-secondary" href="list.php">Cancel</a>
                </div>
            </form>
        </div>
    <?php endif; ?>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>
