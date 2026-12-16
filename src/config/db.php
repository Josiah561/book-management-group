<?php

/**
 * Shared PDO connection.
 * Include with: require_once __DIR__ . '/../config/db.php';  (from src/books or src/categories)
 * Gives you a ready-to-use $pdo object.
 *
 * Values come from the environment (.env via docker-compose).
 * The host is "db" (the compose service name), NOT localhost.
 * Fallbacks match the professor's docker-php83 setup so it also runs there.
 */

$dbHost = getenv('DB_HOST') ?: 'db';
$dbName = getenv('DB_NAME') ?: 'testdb';
$dbUser = getenv('DB_USER') ?: 'user';
$dbPass = getenv('DB_PASSWORD') ?: 'pass';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('Database connection failed. Check that the db container is running and your .env values are correct.');
}

/** Shortcut for safely printing user data in HTML. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
