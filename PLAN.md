# Task Distribution Plan

**Project:** Book Management System
**Group:** Group ni Balderama
**Repository:** https://github.com/Josiah561/book-management-group (replace with the real link)
**Deadline:** December 19

## Task Distribution Plan

| Member name | Role | Assigned tasks / features | Branch name(s) | Target date |
| --- | --- | --- | --- | --- |
| Bandong | Project Lead / Repo Maintainer; DevOps / Docker Engineer | Set up repo, collaborators, branch protection, and Projects board. Docker setup (`Dockerfile`, `docker-compose.yml`, `.env.example`, `.gitignore`). Landing page `src/index.php`. Merge-conflict exercise. Review and merge PRs. | `feature/repo-setup`, `feature/docker-setup`, `feature/index-page`, `chore/conflict-demo` | Dec 16 (setup, Docker); Dec 18 (conflict exercise, final check) |
| Balderama | Database Engineer; Backend Developer (Create) | Database tables and seed data in `database/init.sql`. DB connection in `src/config/db.php`. Add book form and insert query in `src/books/add.php`. | `feature/database-setup`, `feature/add-book` | Dec 16 |
| Balean | Backend Developer (Read / Search) | List books in `src/books/list.php`. Search by title or author. Filter by category. | `feature/list-books`, `feature/search-filter` | Dec 17 |
| Baltazar | Backend Developer (Update); Categories | Edit book in `src/books/edit.php`. Categories add and list in `src/categories/`. | `feature/edit-book`, `feature/categories` | Dec 17 |
| Baniago | Frontend / UI Developer; Backend Developer (Delete); QA / Documentation | Delete book with confirmation in `src/books/delete.php`. CSS in `src/assets/css/style.css`. JS in `src/assets/js/script.js`. Test all features, file bug Issues, write `README.md` with screenshots and Merge Conflict Log. | `feature/delete-book`, `feature/ui-styling`, `docs/readme` | Dec 17 (delete, CSS, JS); Dec 19 (QA, README) |

## Team agreements

- **Branch naming:** `feature/<short-name>`, `fix/<short-name>` (example: `feature/add-book`).
- **Commit message format:** short verb-first message (example: `Add search by author on book list`). Each member writes at least 5 meaningful commits under their own GitHub account.
- **Review rule:** every Pull Request needs at least 1 approval from another member before merging.
- **No one pushes directly to `main`.**
- **Pull Requests:** write `Closes #<issue-number>` in the PR description and add a screenshot for visible changes.
- **Board:** move the card to In Progress when you start, In Review when you open the PR, and Done after the merge.
- **Issues:** one Issue per task, with an assignee.
- **Secrets:** never commit `.env` or real passwords. Commit `.env.example` only.
- **Database access:** use PDO prepared statements for all queries. In `src/config/db.php`, the host is `db`, not `localhost`.
- **Communication:** use the group chat for daily updates. Post when you open a PR so your reviewer can act.

## Issues to create

| # | Issue title | Owner |
| --- | --- | --- |
| 1 | Set up repo, collaborators, branch protection, and Projects board | Bandong |
| 2 | Set up Docker: Dockerfile, docker-compose.yml, .env.example, .gitignore | Bandong |
| 3 | Build landing page and navigation (`src/index.php`) | Bandong |
| 4 | Design database tables and seed data (`database/init.sql`) | Balderama |
| 5 | Create DB connection and shared helpers (`src/config/db.php`) | Balderama |
| 6 | Add book form, validation, and insert query | Balderama |
| 7 | List all books in a table | Balean |
| 8 | Search books by title or author, filter by category | Balean |
| 9 | Edit book form and update query | Baltazar |
| 10 | Categories: add and list pages | Baltazar |
| 11 | Delete book with confirmation prompt | Baniago |
| 12 | App styles (CSS) and shared scripts (JS) | Baniago |
| 13 | Merge-conflict exercise in `index.php` | Bandong and Baniago |
| 14 | Test all features, file bug Issues, finish README with screenshots and conflict log | Baniago |

## File ownership

| Member | Files |
| --- | --- |
| Bandong | `docker-compose.yml`, `Dockerfile`, `.env.example`, `.gitignore`, `PLAN.md`, `src/index.php` |
| Balderama | `database/init.sql`, `src/config/db.php`, `src/books/add.php` |
| Balean | `src/books/list.php` |
| Baltazar | `src/books/edit.php`, `src/categories/add.php`, `src/categories/list.php` |
| Baniago | `src/books/delete.php`, `src/assets/css/style.css`, `src/assets/js/script.js`, `README.md` |

## Review pairs

Every PR needs at least 1 approval from a member who did not write it. Bandong checks every PR before merge.

| PR author | Primary reviewer | Backup reviewer |
| --- | --- | --- |
| Bandong | Baniago | Balderama |
| Balderama | Bandong | Balean |
| Balean | Balderama | Baltazar |
| Baltazar | Balean | Baniago |
| Baniago | Baltazar | Bandong |

Each reviewer leaves at least one comment before approving or requesting changes.

## Merge-conflict exercise

**File:** `src/index.php` (the page title or the main heading line).

1. Bandong pushes the first version of `src/index.php` to `main`.
2. Bandong (branch `chore/conflict-demo`) and Baniago (branch `feature/index-page`) each change the same line on their own branch.
3. Bandong opens and merges the first PR.
4. Baniago opens the second PR. GitHub shows a conflict.
5. Baniago resolves it locally:

   ```bash
   git checkout feature/index-page
   git pull origin main
   # edit src/index.php, keep the correct line, remove the conflict markers
   git add src/index.php
   git commit -m "Resolve merge conflict in index.php"
   git push
   ```

6. Baniago takes screenshots of the conflict and the fix, and adds them to `README.md` under **Merge Conflict Log**.

## Milestones

| Date | What must be done |
| --- | --- |
| Dec 15 (today) | Plan agreed, Issues created, Projects board set up, repo scaffolding and Docker skeleton pushed |
| Dec 16 | Docker runs with one command; `database/init.sql`, `src/config/db.php`, and add book merged |
| Dec 17 | List, search/filter, edit book, categories, delete book, CSS, and JS merged |
| Dec 18 (deadline) | QA pass on all features; bug fix PRs merged; README with screenshots and Merge Conflict Log finished; all cards in **Done**; project finished |

Work that is not pushed and merged to `main` before the deadline is not counted. Open PRs early in the day so a reviewer has time to approve them.
