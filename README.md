# Purrfect Pals 🐱

A cat-adoption demo built with PHP + MySQL (XAMPP-compatible). Visitors
browse adoptable cats, sign up, and submit an application; logged-in users
can list their own cats and track their applications from a dashboard.

## Running locally

### Option A — XAMPP (Windows / macOS)
1. Copy the whole `purrfect-pals` folder into `xampp/htdocs/`.
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Open <http://localhost/phpmyadmin>, click **Import**, choose
   `sql/database.sql` and click **Go**.
4. Visit <http://localhost/purrfect-pals/index.php>.

### Option B — Linux (PHP built-in server)
```bash
# Import schema
mysql -u root < sql/database.sql

# Start the PHP server from the project root
php -S 127.0.0.1:8088
```
Then open <http://127.0.0.1:8088/>.

If your MySQL/MariaDB user is not `root` / empty password, override the
defaults with environment variables before launching PHP:
```bash
DB_USER=myuser DB_PASS=mypass php -S 127.0.0.1:8088
```

## Project layout
```
purrfect-pals/
├── index.php          # Home page (hero + 3 featured cats)
├── cats.php           # All available cats
├── adopt.php          # Adoption application form
├── add-cat.php        # Authenticated form to list a cat
├── login.php / register.php / dashboard.php
├── partials/
│   ├── header.php     # Navbar + flash messages
│   └── footer.php     # Footer + bootstrap.js + script.js
├── css/style.css      # Theme overrides for Bootstrap (~180 lines)
├── js/script.js       # Conditional form logic + UI helpers (~145 lines)
├── php/               # All server-side handlers
│   ├── db.php             # Connection + shared helpers
│   ├── login.php          # POST /login
│   ├── register.php       # POST /register
│   ├── logout.php
│   ├── auth-check.php     # Guard for protected pages
│   ├── adopt-request.php  # POST /adopt
│   └── add-cat-process.php
├── sql/database.sql   # Schema + seed data
└── images/            # cat1..cat6 + hero-cat
```

## Talking points (for the demo)

* **`getAllCats()` vs `getCatById()`** — both live in `php/db.php`; one runs
  a list query joined on `users`, the other uses a prepared statement.
* **Prepared statements + `password_hash`** — every form handler binds
  parameters and the register handler hashes with `PASSWORD_DEFAULT`.
* **Conditional fields in JS** — `bindConditional()` in `js/script.js` is
  reused for three radio groups. Each section in `script.js` is wrapped
  in a feature-check so the file is safe to include on any page.
* **Live cat preview** — `adopt.php` exposes `window.catsData` as JSON
  and `script.js` renders the selected cat in `#cat_preview`.
* **`.btn-pink` fix** — the previous CSS only set `color: white` on
  `:hover`, leaving the button label invisible at rest. The new rules
  force the colour in every state (`:focus, :active, :visited`).
