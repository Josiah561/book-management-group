<?php
require_once __DIR__ . '/../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$book = null;
$error = '';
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
    $error = 'Invalid book ID.';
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
        $error = 'Book not found.';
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
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Book</title>
</head>
<body>
<main class="container">
    <h1>Edit Book</h1>

    <?php if ($error !== ''): ?>
        <p class="alert alert-error" role="alert"><?= e($error) ?></p>
        <a class="btn btn-secondary" href="list.php">Back to books</a>
    <?php elseif ($book): ?>
        <form method="post" action="edit.php?id=<?= (int) $book['id'] ?>">
            <input type="hidden" name="id" value="<?= (int) $book['id'] ?>">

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

            <button type="submit">Update Book</button>
            <a class="btn btn-secondary" href="list.php">Cancel</a>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
