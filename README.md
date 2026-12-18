# Falgun Singh Bais — Vice City Cinematic Portfolio & Control Center CMS

A production-ready, database-driven personal portfolio featuring an original Vice City sunset & neon-noir visual identity, built with **PHP 8.2+**, **MySQL (PDO)**, **HTML5**, **CSS3**, **JavaScript**, **GSAP + ScrollTrigger**, and **Lucide Icons**. Every section, mission project, skill node, timeline milestone, color palette swatch, font family, hero background image/video, ambient sound track, and SEO tag is managed dynamically from `/admin`.

---

## Architecture Overview

```text
MyPortfolio/
├── .env.example              # Environment template (DB, session, upload limits)
├── .htaccess                 # Subdirectory rewrite & private folder protection
├── composer.json             # PSR-4 metadata (no external Composer install required)
├── app/
│   ├── bootstrap.php         # Autoloader, .env loader, security headers, session start
│   ├── Config/               # Env.php, Database.php (PDO singleton)
│   ├── Core/                 # Auth, Csrf, Helpers, Router, Uploader, Validator
│   ├── Controllers/          # PublicController, AdminAuthController, AdminDashboardController, AdminCrudController
│   ├── Models/               # BaseModel + 12 domain models (prepared statements)
│   └── Views/                # Layouts, reusable components, public & 15+ admin views
├── database/
│   ├── schema.sql            # Normalized portfolio_db schema (18 tables)
│   └── seed.sql              # Initial data for Falgun Singh Bais & 5 projects
└── public/
    ├── index.php             # Front controller
    ├── router.php            # PHP built-in server router
    ├── .htaccess             # Clean URL rewriting & security headers
    ├── assets/               # main.css, admin.css, main.js, admin.js, defaults/
    └── uploads/              # Randomized media storage (PHP execution blocked via .htaccess)
```

---

## Local Development on macOS with MAMP

1. **Install MAMP**: Download and install MAMP (Free or Pro) with **PHP 8.2+** and **MySQL**.
2. **Start Servers**: Launch MAMP and click **Start** (default ports: Apache `8888`, MySQL `8889`, or standard `80` / `3306`).
3. **Import Database**:
   - Open MAMP WebStart &rarr; **phpMyAdmin** (`http://localhost:8888/phpMyAdmin5/`).
   - Import `database/schema.sql`, then import `database/seed.sql`.
   - Or run via MAMP MySQL CLI:
     ```bash
     /Applications/MAMP/Library/bin/mysql -u root -proot -P 8889 < database/schema.sql
     /Applications/MAMP/Library/bin/mysql -u root -proot -P 8889 < database/seed.sql
     ```
4. **Configure Environment**:
   ```bash
   cp .env.example .env
   ```
   Edit `.env` for MAMP defaults:
   ```ini
   APP_URL=http://localhost:8888
   DB_HOST=127.0.0.1
   DB_PORT=8889
   DB_DATABASE=portfolio_db
   DB_USERNAME=root
   DB_PASSWORD=root
   ```
5. **Point Document Root**:
   - In MAMP Preferences &rarr; **Server** &rarr; set **Document Root** to `/Users/sunilsinghbais/MyPortfolio/public`.
   - *(Alternative)* Place or symlink the project inside `/Applications/MAMP/htdocs/MyPortfolio`, set `APP_URL=http://localhost:8888/MyPortfolio`, and visit `http://localhost:8888/MyPortfolio/`.
6. **Ensure Upload Permissions**:
   ```bash
   chmod -R 755 public/uploads
   ```
7. **Open in Browser**:
   - Public Portfolio: `http://localhost:8888/`
   - First-Time Admin Setup: `http://localhost:8888/admin` (automatically redirects to `/admin/setup` until the first admin account is created).

---

## Local Development with XAMPP or PHP Built-in Server

### PHP Built-in Development Server (with Homebrew PHP 8.2+ & MySQL)
1. Import `database/schema.sql` and `database/seed.sql` into MySQL.
2. Copy `.env.example` to `.env` and update `DB_*` credentials.
3. Start the server from the project root:
   ```bash
   php -S localhost:8000 -t public public/router.php
   ```
4. Visit `http://localhost:8000` and `http://localhost:8000/admin`.

### XAMPP
1. Place the project in `xampp/htdocs/MyPortfolio` (or point a VirtualHost to `MyPortfolio/public`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Import `database/schema.sql` and `database/seed.sql` via phpMyAdmin.
4. Copy `.env.example` to `.env` (`DB_PORT=3306`, `DB_USERNAME=root`, `DB_PASSWORD=`).

---

## First-Time Admin Setup & Security

- No default/hardcoded admin password is stored in SQL or source code.
- Navigating to `/admin` when the `admins` table is empty automatically opens `/admin/setup`.
- Create your administrator username, email, and password (minimum 8 characters, hashed via `password_hash()`). Once created, `/admin/setup` permanently locks itself.
- Security protections included:
  - `password_hash()` / `password_verify()` with automatic `password_needs_rehash()`
  - Session ID regeneration on login & password change (`HttpOnly`, `SameSite=Lax`, strict mode, inactivity timeout)
  - Per-session CSRF tokens on all POST & AJAX mutations
  - PDO prepared statements with `ATTR_EMULATE_PREPARES = false`
  - IP + username login rate limiting (`login_attempts` table, 5 failed attempts / 15-min cooldown)
  - Strict upload validation: `finfo` magic-byte MIME check, extension allowlist, `getimagesize()`, `%PDF-` header validation, randomized hex filenames, and `.htaccess` blocking script execution in `public/uploads/`
  - Contact form anti-spam: CSRF + hidden honeypot + minimum form dwell time + IP submission throttling

---

## Production Deployment Checklist

1. **Web Root**: Point your Apache/Nginx virtual host document root strictly to the `public/` directory so `app/`, `database/`, and `.env` are outside the web root.
2. **Environment**: Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://yourdomain.com`, and `SESSION_SECURE=true` in `.env`.
3. **Database**: Use a dedicated least-privilege MySQL user (e.g., `SELECT, INSERT, UPDATE, DELETE` on `portfolio_db` only, not `root`).
4. **HTTPS**: Enable SSL/TLS (Let's Encrypt / Cloudflare) and redirect HTTP to HTTPS.
5. **Nginx Rewrite Example** (if using Nginx instead of Apache):
   ```nginx
   location / {
       try_files $uri $uri/ /index.php?$query_string;
   }
   location ~ ^/uploads/.*\.php$ {
       deny all;
   }
   ```
6. **Backups**: Schedule automated `mysqldump portfolio_db` and backups of `public/uploads/`.
