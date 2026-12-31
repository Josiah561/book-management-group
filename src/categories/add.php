<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));

    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $errors[] = 'Your session expired. Submit the form again.';
    }

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Category name is required and must be 100 characters or fewer.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
            $stmt->execute([':name' => $name]);

            // Redirect after POST so a browser refresh does not insert twice.
            header('Location: list.php?added=1');
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $errors[] = 'A category with this name already exists.';
            } else {
                $errors[] = 'Could not save the category. Try again.';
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
    <title>Add Category</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav aria-label="Main navigation">
    <a href="../index.php">Home</a>
    <a href="../books/list.php">Books</a>
    <a href="../books/add.php">Add Book</a>
    <a href="list.php">Categories</a>
    <a href="add.php">Add Category</a>
</nav>
<main class="container">
    <h1>Add Category</h1>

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
        <form method="post" action="add.php">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

            <label for="name">Category Name</label>
            <input type="text" id="name" name="name" maxlength="100" required value="<?= e($name) ?>">

            <div>
                <button type="submit">Add Category</button>
                <a class="btn btn-secondary" href="list.php">Cancel</a>
            </div>
        </form>
    </div>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>
