<?php
require_once __DIR__ . '/../config/db.php';

$stmt = $pdo->prepare(
    'SELECT b.id, b.title, b.author, b.isbn, c.name AS category, b.year_published, b.quantity
     FROM books b
     LEFT JOIN categories c ON c.id = b.category_id
     ORDER BY b.title'
);
$stmt->execute();
$books = $stmt->fetchAll();