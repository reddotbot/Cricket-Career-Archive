# Cricket-Career-Archive
A project that was to be created using PHP with SQL for storage and CSS for styling. It was created by combining different code blocks header, footer, main, etc. by the usage of file inclusion. To feed the data, admins are given permission to add data about new players or edit the existing ones.



# Cricketers Info

A PHP and MySQL web application for browsing cricket player profiles and managing career records through an admin dashboard.

## Features
- **Player Directory (`index.php`, `players.php`)**: Displays cricketers in a card grid with photo/fallback, role, country, team, age, auction cost, format/tournament tags, and career stats.
- **Player Detail View (`player.php`)**: Full profile page for an individual player with formatted stats and an admin edit shortcut.
- **Admin Authentication (`login.php`)**: Session-based login/logout using prepared statements and `password_verify()`.
- **Admin Dashboard (`dashboard.php`)**: Summary tiles (total players, runs, centuries, wickets) and a management table with delete actions.
- **Add Player (`add.php`)**: Admin-only form with prepared `INSERT` queries for personal details, formats, tournaments, and stats.
- **About Page (`about.php`)**: Project overview and feature summary.

## Tech Stack
- PHP (`mysqli`, sessions)
- MySQL / MariaDB (`cricket_db`, `players` and `admins` tables)
- HTML5, CSS3 (`style.css` with cache-busting `filemtime()` versioning)

## Project Structure
- `index.php` — Public landing page rendering the player grid
- `players.php` — Query and card-grid partial for all players
- `player.php` — Single-player detail view (`?id=`)
- `about.php` — About page
- `login.php` — Admin login and logout (`?logout=1`)
- `dashboard.php` — Admin summary metrics, table, and delete handler
- `add.php` — Admin form and `POST` handler to insert players
- `db.php` — Database connection, session start, and `require_admin()` guard
- `header.php` / `footer.php` — Shared layout and navigation

## Setup (Local)
1. Create the `cricket_db` database and import your `players` and `admins` tables.
2. Update database credentials in `db.php` (avoid committing real production secrets).
3. Serve the folder with PHP/Apache/Nginx (for example, `php -S localhost:8000` or XAMPP/LAMP).
4. Open `index.php` in your browser.

## Known Issues / TODO
- Finish the `$_SESSION['admin_name']` assignment and `else` branch in `login.php`.
- Verify `select.php` (referenced by edit links) is included in the repository.
