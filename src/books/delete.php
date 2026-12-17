<?php
session_start();
require_once __DIR__ . '/../config/db.php'; // must provide $pdo

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id = filter_input(
    $_SERVER['REQUEST_METHOD'] === 'POST' ? INPUT_POST : INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$book  = null;
$error = '';

if (!$id) {
    $error = 'Invalid book ID.';
} else {
    $stmt = $pdo->prepare('SELECT id, title, author, isbn FROM books WHERE id = ?');
    $stmt->execute([$id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$book) {
        $error = 'Book not found.';
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
            $error = 'Your session expired. Please try again.';
        } else {
            $delete = $pdo->prepare('DELETE FROM books WHERE id = ?');
            $delete->execute([$id]);
            header('Location: list.php?deleted=1');
            exit;
        }
    }
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Book</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<main class="container">
    <h1>Delete Book</h1>

    <?php if ($error !== ''): ?>
        <p class="alert alert-error"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if ($book): ?>
        <div class="card">
            <p>Are you sure you want to delete this book? This cannot be undone.</p>
            <p><strong>Title:</strong> <?= e($book['title']) ?></p>
            <p><strong>Author:</strong> <?= e($book['author']) ?></p>
            <p><strong>ISBN:</strong> <?= e($book['isbn']) ?></p>

            <form method="post" action="delete.php" data-confirm="Delete this book permanently?">
                <input type="hidden" name="id" value="<?= e($book['id']) ?>">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <button type="submit" class="btn btn-danger">Yes, delete</button>
                <a class="btn btn-secondary" href="list.php">Cancel</a>
            </form>
        </div>
    <?php else: ?>
        <a class="btn btn-secondary" href="list.php">Back to list</a>
    <?php endif; ?>
</main>
<script src="/assets/js/script.js"></script>
</body>
</html>