# Book Management System

A simple web app to manage a small library. It runs with Docker Compose: PHP 8.2 (Apache), MySQL 8.0, and phpMyAdmin.

You can add books, list and search books, filter by category, edit a book, delete a book with confirmation, and add and list categories.

## Features

- List all books in a table
- Search books by title or author
- Filter books by category
- Add a book with form validation
- Edit a book
- Delete a book with a confirmation prompt
- Add and list categories
- Docker setup: one command starts the app, the database, and phpMyAdmin

## Tech stack

| Part | Tool |
| --- | --- |
| App | PHP 8.2, Apache (`php:8.2-apache`) |
| Database | MySQL 8.0 |
| Database admin | phpMyAdmin |
| Frontend | HTML, CSS, JavaScript |
| Containers | Docker, Docker Compose |

## Folder structure

```
book-management-group/
|-- database/
|   `-- init.sql              # tables and seed data
|-- src/
|   |-- index.php             # landing page
|   |-- config/
|   |   `-- db.php            # shared PDO connection and e() helper
|   |-- books/
|   |   |-- list.php          # list, search, filter
|   |   |-- add.php           # add a book
|   |   |-- edit.php          # edit a book
|   |   `-- delete.php        # delete a book with confirmation
|   |-- categories/
|   |   |-- list.php          # list categories
|   |   `-- add.php           # add a category
|   `-- assets/
|       |-- css/style.css
|       `-- js/script.js
|-- Dockerfile
|-- docker-compose.yml
|-- .env.example
|-- PLAN.md
`-- README.md
```

## Setup steps

Requirements: Docker Desktop (with Docker Compose).

1. Clone the repo:

   ```bash
   git clone https://github.com/Josiah561/book-management-group.git
   cd book-management-group
   ```

2. Create your `.env` file from the example:

   ```bash
   cp .env.example .env
   ```

   Change the passwords in `.env` if you want. Do not commit `.env`.

3. Build and start the containers:

   ```bash
   docker compose up -d --build
   ```

   The first start runs `database/init.sql` and seeds 5 categories and 5 books.

4. Open the app in a browser:

   | Service | URL |
   | --- | --- |
   | App | http://localhost:8080 |
   | phpMyAdmin | http://localhost:8081 |

   phpMyAdmin login: user `bookuser` (or `root`), with the password from `.env`.

   If port 8081 is already used by another app, set `PMA_PORT` in `.env` to a free port (for example `8083`) and open `http://localhost:8083`.

5. Stop the containers:

   ```bash
   docker compose down
   ```

   To start again: `docker compose up -d`. To reset the database, run `docker compose down -v` and then `docker compose up -d --build`.

## Screenshots

| Screen | Screenshot |
| --- | --- |
| Landing page | ![Landing page](docs/screenshots/home.png) |
| Book list | ![Book list](docs/screenshots/books-list.png) |
| Search and filter | ![Search and filter](docs/screenshots/search-filter.png) |
| Add book | ![Add book](docs/screenshots/add-book.png) |
| Edit book | ![Edit book](docs/screenshots/edit-book.png) |
| Delete confirmation | ![Delete confirmation](docs/screenshots/delete-book.png) |
| Categories | ![Categories](docs/screenshots/categories.png) |
| phpMyAdmin login | ![phpMyAdmin login](docs/screenshots/phpmyadmin-login.png) |

## Team members

| Member | Role | Tasks |
| --- | --- | --- |
| Bandong, Josiah S. | Project Lead / Repo Maintainer; DevOps / Docker Engineer | Repo setup, branch protection, Projects board, Docker files, landing page, merge-conflict exercise, reviews and merges |
| Balderama, Alexander | Database Engineer; Backend Developer (Create) | `database/init.sql`, `src/config/db.php`, `src/books/add.php` |
| Balean, Pauleen | Backend Developer (Read / Search) | `src/books/list.php` with search and category filter |
| Baltazar, Ralph Christian J. | Backend Developer (Update); Categories | `src/books/edit.php`, `src/categories/add.php`, `src/categories/list.php` |
| Baniago, Angel | Frontend / UI Developer; Backend Developer (Delete); QA / Documentation | `src/books/delete.php`, `src/assets/css/style.css`, `src/assets/js/script.js`, tests, bug Issues, README |

## Git workflow

- Branch names: `feature/<short-name>` or `fix/<short-name>`.
- Commit messages: short and verb-first (example: `Add search by author on book list`).
- Every Pull Request needs at least 1 approval from another member.
- No direct pushes to `main`.
- Write `Closes #<issue-number>` in the PR description.
- Move the card on the Projects board: To Do -> In Progress -> In Review -> Done.

## Merge Conflict Log

The exercise in `PLAN.md` uses the main heading line of `src/index.php`.

**Branches:**
- `chore/conflict-demo` (Bandong) changed the heading to `Book Management System &ndash; Home`.
- `feature/index-page` (Bandong) changed the same heading to `Welcome to the Book Management System`.

**What happened:**
1. PR #22 (`chore/conflict-demo`) merged into `main` first (merge commit `5b21cac`).
2. PR #23 (`feature/index-page`) then showed a merge conflict on the same line in `src/index.php`.
3. The conflict was resolved locally with:

   ```bash
   git checkout feature/index-page
   git fetch origin
   git merge origin/main
   # edit src/index.php, keep the correct line, remove the conflict markers
   git add src/index.php
   git commit -m "Resolve merge conflict in index.php"
   git push origin feature/index-page
   ```

**Conflict markers seen in `src/index.php`:**

```text
<<<<<<< HEAD
    <h1>Welcome to the Book Management System</h1>
=======
    <h1>Book Management System &ndash; Home</h1>
>>>>>>> origin/main
```

**Resolution:** kept the heading from `main`:

```html
    <h1>Book Management System &ndash; Home</h1>
```

The other lines of the page were the same on both branches, so only this line needed a fix. The resolved file was committed as `dc73590` "Resolve merge conflict in index.php" and pushed to `feature/index-page`. After that PR #23 merged with no conflict.

**Screenshots** (terminal captures of the real merge and resolution):

![Merge conflict in src/index.php](docs/screenshots/merge-conflict.png)

![Merge conflict resolved in src/index.php](docs/screenshots/merge-conflict-resolved.png)

> Lesson: agree on who edits a shared file, and merge small PRs early. When both branches change the same line, fix it in a local merge before the PR review.
