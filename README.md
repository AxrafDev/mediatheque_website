# Médiathèque

A small library management app for librarians. It provides sign-in, book catalog management, and loan tracking.

## Stack

- PHP 8.3 with Apache
- MySQL 8.0, accessed through PDO
- Docker Compose for local development
- Tailwind CSS via the browser CDN; Vite and Tailwind packages are also included in the repository

## Requirements

- Docker Desktop (or Docker Engine with the Compose plugin)
- Git, if cloning the repository

## Installation

1. Clone the repository and open its directory:

   ```bash
   git clone <repository-url>
   cd mediatheque
   ```

2. Start the containers:

   ```bash
   docker compose up --build
   ```

3. Open the app at [http://localhost:8080](http://localhost:8080). Sign in with one of the test accounts below.

The first MySQL startup imports `sql/schema.sql`, which creates the tables and inserts sample users, books, categories, members, and loans. The Compose database uses a persistent volume. If you need a fresh database, stop the stack and remove that volume with `docker compose down -v`, then start it again. **This deletes the local database data.**

The local phpMyAdmin instance is available at [http://localhost:8081](http://localhost:8081). Use host `db`, user `user`, and password `password`.

## Test accounts

Both seeded accounts use the password `password`.

| Role | Email |
| --- | --- |
| Manager | `manager@mediatheque.test` |
| Librarian | `librarian@mediatheque.test` |

The current app signs in both roles and does not show different permissions by role.

## Features

- Librarian sign-in and logout
- Search books by title or author
- Add, edit, and delete books
- Assign categories to books
- Register a loan when a copy is available
- Mark an active loan as returned and view loan history
- Seed data for trying the main screens

## Project layout

```text
src/
  authentication/  Sign-in and logout pages
  books/           Book list, add, edit, and delete flows
  loans/           Loan registration, return, and history
  db.php           PDO database connection
  functions.php    Shared output and authentication helpers
sql/schema.sql     Schema and seed data
docker-compose.yml Local web, database, and phpMyAdmin services
```

## Notes

- Seed SQL runs automatically only when MySQL initializes an empty data directory.
- The credentials in `docker-compose.yml` are for local development; replace them before deploying anywhere shared or public.
- No automated test suite is currently defined in `package.json`.

#Demo

https://mediatheque-website.dockhosting.cloud/authentication/login.php

