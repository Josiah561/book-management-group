<?php
require_once __DIR__ . '/../config/db.php';

$added = isset($_GET['added']);

$stmt = $pdo->prepare(
    'SELECT c.id, c.name, COUNT(b.id) AS book_count
     FROM categories c
     LEFT JOIN books b ON b.category_id = c.id
     GROUP BY c.id, c.name
     ORDER BY c.name ASC'
);
$stmt->execute();
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categories</title>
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
    <h1>Categories</h1>

    <?php if ($added): ?>
        <p class="alert alert-success" role="status">Category added successfully.</p>
    <?php endif; ?>

    <p><a class="btn" href="add.php">Add Category</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Books</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($categories) === 0): ?>
                <tr>
                    <td colspan="4">No categories found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= (int) $category['id'] ?></td>
                        <td><?= e($category['name']) ?></td>
                        <td><?= (int) $category['book_count'] ?></td>
                        <td>
                            <a href="../books/list.php?category=<?= (int) $category['id'] ?>">View books</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</main>
<script src="../assets/js/script.js"></script>
</body>
</html>
