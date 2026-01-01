# Ravify — PHP Music Streaming

![Ravify](img/logo.png)

[![PHP](https://img.shields.io/badge/PHP-%3E%3D7.0-blue)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-compatible-orange)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/License-Add%20Your%20License-lightgrey)](#)

Ravify is a lightweight PHP music streaming web application with a clean, responsive UI and a small admin panel for managing uploads. It includes user-facing features (browse, search, play, like/dislike, download, contact) and an admin dashboard to manage music and simple tasks.

**Repository structure (high level)**
- **`index.php`**: Home / Trending music
- **`listen.php`**: Music player page (custom HTML5 audio player + controls)
- **`search.php`**: Search results page
- **`listenn.php`**: Secure download endpoint
- **`sendEmail.php`**, **`contact.php`**: Contact form + mail sender
- **`vote.php`**: Like / Dislike AJAX endpoint
- **`conn.php`**: Database connection (configure with your DB credentials)
- **`sql/ravify.sql`**: Database schema and seed (import into MySQL)
- **`song/`**, **`thumbnail/`**: Media storage folders for uploads and thumbnails
- **`vault-core/`**: Admin panel (login, add/list/update/delete music, tasks)

**Key Features - User**
- Browse trending and recent music on the homepage
- Play music using the built-in HTML5 audio player with custom controls (seek, forward, rewind, time display)
- Like / Dislike songs (AJAX) with live counts
- Download tracks via a secure download endpoint
- Search music by title
- Contact form that sends email via `sendEmail.php`

**Key Features - Admin (vault-core)**
- Authentication-protected admin area (`vault-core/login.php`)
- Add new music (upload MP3 + thumbnail) via `vault-core/add_music.php`
- List / Update / Delete uploaded music via `vault-core/list_music.php` and `vault-core/update_music.php`
- Simple To-Do widget (add, toggle, delete tasks) using `vault-core/add_task.php`, `vault-core/list_tasks.php`, `vault-core/toggle_task.php`, `vault-core/delete_task.php`

**Tech Stack & Libraries**
- Backend: PHP + MySQL
- Frontend: Bootstrap 4, jQuery
- Media & UI libs included: Plyr (player), OwlCarousel, SlickNav, jQuery Nice Select
- SCSS source files included in `sass/` and `vault-core/scss/`

**How I built it (implementation notes)**
- The app uses a classic PHP+MySQL stack with a central `conn.php` for DB access. Many queries use prepared statements (see `listen.php`, `listenn.php`) to prevent SQL injection for parameterized queries.
- Media files are stored in `song/` and thumbnails in `thumbnail/`. The admin panel handles uploads, renaming files with unique names to avoid collisions.
- The player is an HTML5 `<audio>` element with a custom control layer implemented in plain JavaScript for play/pause, seek, forward, rewind, and formatted time display. Event listeners keep the UI in sync with playback.
- Like/dislike actions are sent via AJAX to `vote.php`, which atomically increments counters and returns JSON with the updated counts.
- The contact form posts to `sendEmail.php` which sends HTML email using PHP's `mail()` (on Windows it sets `sendmail_from`), replace with transactional email service in production.

**Database setup**
1. Create a MySQL database (default name used in repo: `ravify`).
2. Import the schema and sample data: `sql/ravify.sql` (use phpMyAdmin or mysql CLI).
3. Edit `conn.php` to set your database credentials (host, username, password, database).

Example (conn.php):

```php
$servername = "localhost";
$username   = "root";
$password   = ""; // set your DB password
$database   = "ravify";
```

**Quick local setup**
1. Ensure you have PHP (7.4+ recommended) and MySQL installed, or use XAMPP / WAMP / Laragon on Windows.
2. Place this project in your webserver root (e.g., `C:\xampp\htdocs\ravify` or `www` folder).
3. Import `sql/ravify.sql` into your MySQL server.
4. Update `conn.php` with your DB credentials.
5. Ensure `song/` and `thumbnail/` folders are writable by PHP for uploads.
6. Open your browser and visit `http://localhost/ravify/`.

**Admin panel**
- Access: `vault-core/` (e.g., `http://localhost/ravify/vault-core/`)
- Default admin creation: There's a `vault-core/create_admin.php` to create an admin user. Make sure to check and secure the account after first login.

**Security & production notes**
- Use HTTPS in production.
- Replace or augment PHP `mail()` with a reliable transactional email provider (SMTP, SendGrid, Mailgun).
- Use strong password hashing (password_hash) and secure session handling for admin accounts.
- Validate and sanitize all user inputs; preferably centralize DB access and use prepared statements everywhere.
- Limit upload file types and check MIME types; this project includes basic validation for MP3 and images in the admin upload flow.

**Customization ideas / Next steps**
- Add user accounts and playlists
- Use a streaming CDN or object storage for large media files
- Add analytics and download counters
- Implement rate-limiting and CSRF protection for forms
- Containerize with Docker for reproducible deployments

**Where to look in the code**
- Home/trending: [index.php](index.php)
- Player page: [listen.php](listen.php)
- Admin panel: [vault-core/index.php](vault-core/index.php)
- Admin music management: [vault-core/add_music.php](vault-core/add_music.php), [vault-core/list_music.php](vault-core/list_music.php)
- DB schema: [sql/ravify.sql](sql/ravify.sql)

If you'd like, I can:
- run a dependency and security checklist
- improve the README badges and add a LICENSE
- add a simple Dockerfile for local development

---
_README generated and tailored for this repository. Update the License badge and contact email as needed._
