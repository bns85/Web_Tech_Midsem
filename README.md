# TechNews — Mid-Semester Project (HTML, Bootstrap 5, PHP & MySQL)

## Student Details
- **Name:** Sourabha B N
- **Registration Number:** 24UG00381
- **Course:** ECS303 — Web Technologies (B.Tech. CSE, Semester V)
- **School:** School of Engineering, Chanakya University
- **Faculty / Course Coordinator:** Ganesh H S (`ganesh.vf@chanakyauniversity.edu.in`)

---

## Project Overview

**TechNews** is a technology news portal developed across three progressive stages for the mid-semester evaluation:

1. **Plain HTML (`HTML/`)** — Core page layouts, forms, tables, and navigation.
2. **Bootstrap 5 (`BOOTSTRAP/`)** — Responsive layouts using Bootstrap 5 grid, cards, forms, and tables.
3. **PHP & MySQL (`php/`)** — Server-side dynamic pages connected to MySQL (`technews_db`) using PDO prepared statements, HTML output escaping, and session-based login.

---

## Folder Structure

```text
Tech_News/
├── HTML/         # Plain HTML5 wireframed pages (abc.html, post.html, add.html, edit.html, ...)
├── BOOTSTRAP/    # Responsive Bootstrap 5.3.3 pages (index.html, post.html, add.html, edit.html, ...)
└── php/          # PHP + MySQL (PDO) application (index.php, abc.php, db.php, schema.sql, post.php, ...)
```

### Key Features in `php/`

- **Database Connection (`php/db.php`):** PDO connection to `technews_db` with UTF-8 (`utf8mb4`), error handling, and `e()` HTML escaping helper.
- **News Feed & Reader Pages (`php/abc.php`, `php/rm.php`):** Displays headline, recommendations, news grid, and full article view (`?id=`).
- **Article Management (`php/post.php`, `php/edit.php`):** Displays posts with category filtering (`All`, `Science`, `Technology`, `Health`, `Gadgets`), allows editing existing articles and deleting articles through POST requests.
- **Edit Article:** Allows modification of existing article details and updates the corresponding database records.
- **Delete Article:** Removes selected article records from the database using POST requests.
- **Search (`php/search.php`):** Keyword search using `LIKE` prepared statements.
- **Authentication & Profile (`php/create.php`, `php/login.php`, `php/profile.php`, `php/forgot.php`):** User registration using `password_hash()`, login using `password_verify()` and `session_regenerate_id()`, and profile/interests updates.
- **Newsletter Subscription (`php/subscribe.php`):** Saves subscriber name and email into MySQL.

---

## Implemented Article Operations

The PHP & MySQL version implements the following article management operations:

| Operation | Status |
|---|---|
| View articles | Implemented |
| Edit articles | Implemented |
| Delete articles | Implemented |
| Add new articles | Not implemented |

---

## How to Run Locally (XAMPP)

1. Copy or link the `php/` folder inside your XAMPP `htdocs/` directory (or run `php -S localhost:8000` inside `php/`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and import `php/schema.sql` to create the `technews_db` database and seed sample articles.
4. Open `http://localhost/php/index.php` (or `http://localhost:8000`) in your browser.

---

## Project Objective

The objective of this project is to understand web development progressively through HTML, Bootstrap 5, PHP, and MySQL, including database connectivity, dynamic content, article editing and deletion, authentication, and session management.

---

## Repository

**GitHub:** https://github.com/bns85/Web_Tech_Midsem

**Developed by:** Sourabha B N  
**Registration Number:** 24UG00381  
**Chanakya University**
