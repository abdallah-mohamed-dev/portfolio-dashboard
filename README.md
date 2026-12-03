# Portfolio Dashboard (php-dash)

A small plain-PHP admin dashboard for managing portfolio projects, with a JSON API that a portfolio site can read from.

## Features
- Admin login / logout (session based) — credentials in `config/auth.php`
- Projects CRUD: list, create, edit, delete (`modules/projects`)
- Rich project fields: title, type badge colors, short/full description, features, tech stack (+ colors), stats, images, live / GitHub / Figma links, sort order
- Public JSON API: `GET /api/projects` (`api/router.php`, `api/projects/index.php`)
- SQLite storage (`database/portfolio.db`), schema + seed data in `database/init.php`

## Requirements
- PHP 8+ with `pdo_sqlite`
- Apache with `mod_rewrite` (routing via `.htaccess` → `index.php`), or PHP built-in server

## Run locally
```bash
php -S localhost:8000 index.php
```
Then open `http://localhost:8000/login`.

## Routes
| Method | Path | Handler |
|---|---|---|
| GET | `/` | redirect to `/dashboard/projects` |
| GET/POST | `/login` | `modules/auth/login.php` |
| GET | `/logout` | `modules/auth/logout.php` |
| GET | `/dashboard/projects` | list |
| GET | `/dashboard/projects/create` | create form |
| POST | `/dashboard/projects/store` | store |
| GET | `/dashboard/projects/edit?id=` | edit form |
| POST | `/dashboard/projects/update` | update |
| POST | `/dashboard/projects/delete` | delete |
| GET | `/api/*` | `api/router.php` |

## Structure
```
api/        JSON API router + projects endpoint
config/     auth + database connection
database/   SQLite db + schema/seed
modules/    auth and projects pages/actions
views/      layout (base, header, sidebar)
index.php   front controller / router
```

## Security note
The default admin password in `config/auth.php` is a placeholder — change it before deploying.
