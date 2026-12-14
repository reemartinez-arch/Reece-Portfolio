# Dynamic Portfolio Website

Portfolio website and content-management dashboard for Reece Henri A. Martinez.

## Requirements

- XAMPP (Apache, PHP 8+, and MySQL/MariaDB)
- A modern browser

## Project structure

```text
portfolio/
├── admin/                 Admin routes and dashboard styles
├── assets/
│   ├── css/               Public stylesheet
│   ├── images/            Public artwork and profile/project uploads
│   └── js/                Public interactions
├── config/                Database connection
├── database/              Database schema and sample seed data
├── includes/              Shared PHP helpers and admin form view
├── uploads/               Resume PDFs
├── index.php              Single-scroll portfolio and contact endpoint
├── about.php              Redirects to the About section in index.php
├── projects.php           Redirects to the Projects section in index.php
└── README.md
```

## Local setup

1. Copy this folder to `C:\xampp\htdocs\portfolio`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Import `database/portfolio_db.sql` in phpMyAdmin. **Importing this file drops
   and recreates `portfolio_db`, including its content and messages.**
4. Visit `http://localhost/portfolio/` for the single-scroll portfolio.
   Use the sticky navigation to move between Home, About, and Contact. Open
   Portfolio from the Hero action.
5. Older About and Projects URLs redirect to their sections on the main page.
7. Visit `http://localhost/portfolio/admin/login.php` for the dashboard.

The local seed account is `admin` / `password123`. Change the password before
deploying. The database connection defaults to the standard local XAMPP values
(`localhost`, user `root`, no password); update `config/db.php` if your local
MySQL credentials differ.

## Uploaded files

Resume PDFs are stored in `uploads/`. Profile and project images are stored in
`assets/images/`. Back up uploaded files and the database separately when
moving the project to another machine.
