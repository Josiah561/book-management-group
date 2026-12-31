<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav aria-label="Main navigation">
    <a href="index.php">Home</a>
    <a href="books/list.php">Books</a>
    <a href="books/add.php">Add Book</a>
    <a href="categories/list.php">Categories</a>
    <a href="categories/add.php">Add Category</a>
</nav>
<main class="container">
    <h1>Welcome to the Book Management System</h1>

    <p>Manage your library in one place. Add books, search and filter the list, edit details, and organize everything by category.</p>

    <div class="card">
        <h2>Books</h2>
        <p>View all books, search by title or author, and filter by category.</p>
        <a class="btn" href="books/list.php">View Books</a>
        <a class="btn btn-secondary" href="books/add.php">Add Book</a>
    </div>

    <div class="card">
        <h2>Categories</h2>
        <p>See all categories and how many books each one holds.</p>
        <a class="btn" href="categories/list.php">View Categories</a>
        <a class="btn btn-secondary" href="categories/add.php">Add Category</a>
    </div>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
