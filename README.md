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
deploying. The ignored `.env` file contains the standard local XAMPP database
values (`localhost`, user `root`, no password). Update those values if your
local MySQL credentials differ. Render does not receive this file; configure
the hosted database values in Render's environment settings.

## Uploaded files

Resume PDFs are stored in `uploads/`. Profile and project images are stored in
`assets/images/`. Back up uploaded files and the database separately when
moving the project to another machine.

## Deploying on Render

This repository includes a Render Blueprint in `render.yaml`. It creates a PHP
8.3/Apache web service and a persistent disk for uploaded images and resumes.
The web service uses a paid Starter instance because Render disks are not
available on the free web-service plan.

Render does not provide a managed MySQL database. This app can connect to TiDB
Cloud Serverless over its MySQL-compatible protocol and uses TLS certificate
verification. Before deploying:

1. Provision a reachable MySQL database with your preferred database provider.
2. In Render, choose **New + > Blueprint**, connect this repository, and deploy
   the Blueprint. Enter the TiDB host, database name, username, and password
   when prompted for `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD`. The
   Blueprint sets `DB_PORT` to `4000` and `DB_SSL_CA` to the container's trusted
   CA bundle.
3. Initialize the new database with `database/portfolio_db.sql`. The first
   three SQL statements drop and recreate `portfolio_db`; do not run those
   statements against an existing database or one where you need to preserve
   data. For a provider-created database, select it in the provider's SQL
   console and run the file starting at `SET NAMES utf8mb4;`.
4. Change the seeded admin password immediately after deployment.

The ignored local `.env` is prefilled with the TiDB host, port, database, and
username provided for this project. Set `DB_PASSWORD` in that file before
connecting. For XAMPP, set `DB_SSL_CA` to a trusted CA bundle path. On Render,
the app uses the system CA bundle automatically for TiDB Cloud hosts; the
Blueprint also sets `DB_SSL_CA` explicitly.
