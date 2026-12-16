-- Book Management System schema + seed data
-- Runs automatically the first time the MySQL container starts
-- (mounted into /docker-entrypoint-initdb.d). The database itself is
-- created by the MYSQL_DATABASE environment variable.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
    id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS books (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title          VARCHAR(255) NOT NULL,
    author         VARCHAR(255) NOT NULL,
    isbn           VARCHAR(20)  NOT NULL,
    category_id    INT UNSIGNED NULL,
    year_published SMALLINT UNSIGNED NOT NULL,
    quantity       INT UNSIGNED NOT NULL DEFAULT 0,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_books_isbn (isbn),
    KEY idx_books_title (title),
    KEY idx_books_author (author),
    CONSTRAINT fk_books_category
        FOREIGN KEY (category_id) REFERENCES categories (id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed data
INSERT INTO categories (name) VALUES
    ('Fiction'),
    ('Non-Fiction'),
    ('Science'),
    ('Technology'),
    ('History');

INSERT INTO books (title, author, isbn, category_id, year_published, quantity) VALUES
    ('To Kill a Mockingbird', 'Harper Lee',       '9780061120084', 1, 1960, 5),
    ('A Brief History of Time', 'Stephen Hawking', '9780553380163', 3, 1988, 3),
    ('Clean Code',            'Robert C. Martin',  '9780132350884', 4, 2008, 4),
    ('Sapiens',               'Yuval Noah Harari', '9780062316097', 5, 2011, 2),
    ('Educated',              'Tara Westover',     '9780399590504', 2, 2018, 6);
