<?php
require_once __DIR__ . '/../config/db.php';

$errors = [];
$success = isset($_GET['success']);
$old = [
    'title' => '',
    'author' => '',
    'isbn' => '',
    'category_id' => '',
    'year_published' => '',
    'quantity' => '',
];

// Categories for the dropdown
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $_) {
        $old[$key] = trim($_POST[$key] ?? '');
    }

    // Validation
    if ($old['title'] === '' || mb_strlen($old['title']) > 255) {
        $errors[] = 'Title is required (max 255 characters).';
    }
    if ($old['author'] === '' || mb_strlen($old['author']) > 255) {
        $errors[] = 'Author is required (max 255 characters).';
    }

    $isbnClean = str_replace(['-', ' '], '', $old['isbn']);
    if (!preg_match('/^(\d{10}|\d{13})$/', $isbnClean)) {
        $errors[] = 'ISBN must be 10 or 13 digits.';
    }

    $validCategoryIds = array_column($categories, 'id');
    if (!ctype_digit($old['category_id']) || !in_array((int) $old['category_id'], array_map('intval', $validCategoryIds), true)) {
        $errors[] = 'Please choose a category.';
    }

    $currentYear = (int) date('Y');
    if (!ctype_digit($old['year_published']) || (int) $old['year_published'] < 1000 || (int) $old['year_published'] > $currentYear) {
        $errors[] = "Year published must be between 1000 and {$currentYear}.";
    }

    if (!ctype_digit($old['quantity'])) {
        $errors[] = 'Quantity must be a whole number, 0 or more.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
                 VALUES (:title, :author, :isbn, :category_id, :year_published, :quantity)'
            );
            $stmt->execute([
                ':title'          => $old['title'],
                ':author'         => $old['author'],
                ':isbn'           => $isbnClean,
                ':category_id'    => (int) $old['category_id'],
                ':year_published' => (int) $old['year_published'],
                ':quantity'       => (int) $old['quantity'],
            ]);
            // Post/Redirect/Get so refreshing does not resubmit the form
            header('Location: add.php?success=1');
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $errors[] = 'A book with this ISBN already exists.';
            } else {
                $errors[] = 'Could not save the book. Please try again.';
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
    <title>Add Book</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <main class="container">
        <h1>Add Book</h1>

        <?php if ($success): ?>
            <p class="alert alert-success">Book added successfully.</p>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="add.php">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="255" required value="<?= e($old['title']) ?>">

            <label for="author">Author</label>
            <input type="text" id="author" name="author" maxlength="255" required value="<?= e($old['author']) ?>">

            <label for="isbn">ISBN (10 or 13 digits)</label>
            <input type="text" id="isbn" name="isbn" maxlength="17" required value="<?= e($old['isbn']) ?>">

            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Select category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= (string) $cat['id'] === $old['category_id'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="year_published">Year Published</label>
            <input type="number" id="year_published" name="year_published" min="1000" max="<?= date('Y') ?>" required value="<?= e($old['year_published']) ?>">

            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" min="0" required value="<?= e($old['quantity']) ?>">

            <button type="submit">Add Book</button>
            <a href="list.php">View all books</a>
        </form>
    </main>
</body>

</html>