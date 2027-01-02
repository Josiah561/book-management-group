<?php
require_once __DIR__ . '/../config/db.php';

$search = trim($_GET['search'] ?? '');

$categoryId = $_GET['category'] ?? '';

$catStmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
$catStmt->execute();
$categories = $catStmt->fetchAll();

$sql = 'SELECT b.id, b.title, b.author, b.isbn, c.name AS category, b.year_published, b.quantity
        FROM books b
        LEFT JOIN categories c ON c.id = b.category_id';
$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(b.title LIKE ? OR b.author LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
}
if ($categoryId !== '' && ctype_digit($categoryId)) {
    $where[] = 'b.category_id = ?';
    $params[] = (int) $categoryId;
}
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY b.title';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Books</title>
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
    <h1>Books</h1>
    <form method="get">
        <input type="text" name="search" placeholder="Search by title or author"
            value="<?= htmlspecialchars($search) ?>">
            <select name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>"
                        <?= (string) $cat['id'] === $categoryId ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <button type="submit">Search</button>
    </form>
    <a href="add.php">Add book</a>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Title</th><th>Author</th><th>ISBN</th><th>Category</th>
                <th>Year</th><th>Qty</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($books) === 0): ?>
            <tr><td colspan="7">No books found.</td></tr>
        <?php endif; ?>    
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= htmlspecialchars($book['title']) ?></td>
                <td><?= htmlspecialchars($book['author']) ?></td>
                <td><?= htmlspecialchars($book['isbn'] ?? '') ?></td>
                <td><?= htmlspecialchars($book['category'] ?? 'Uncategorized') ?></td>
                <td><?= (int) $book['year_published'] ?></td>
                <td><?= (int) $book['quantity'] ?></td>
                <td>
                    <a href="edit.php?id=<?= (int) $book['id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $book['id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
    <script src="../assets/js/script.js"></script>
</body>
</html>