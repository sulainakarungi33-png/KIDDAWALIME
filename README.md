# Kidawalime Bakery Website (PHP + MySQL + Bootstrap)

## Setup on WampServer
1. Copy the `kidawalime-bakery` folder into `C:\wamp64\www\`.
2. Start WampServer (icon green), open phpMyAdmin (`http://localhost/phpmyadmin`).
3. Go to **Import**, choose `database/kidawalime_bakery_db.sql`, click **Go**. This creates `kidawalime_bakery_db`, all 7 tables and sample data.
4. If your MySQL user/password are not `root` / empty, edit `includes/config.php`.
5. Open `http://localhost/kidawalime-bakery/`.

An internet connection is needed for Bootstrap, Bootstrap Icons and Google Fonts (loaded from CDNs).

## First login (no default account)
After importing the database, open `http://localhost/kidawalime-bakery/setup.php` and create the first administrator
(choose your own username - common defaults such as "admin" are rejected). This page only works while no users exist.
Then log in at `/login`.

## Roles
- **Administrator**: everything.
- **Staff**: dashboard overview, products, orders, blog articles, customer enquiries and their own "Change Password" page. Categories, website content, slider and staff accounts are administrator-only.

## Things to finish before the site goes live
- **Logo**: `assets/img/logo.svg` is a placeholder. Replace it with the real Kidawalime logo (keep the file name, or change the `logo.svg` references in `includes/header.php`, `includes/footer.php` and `admin/_top.php`).
- **Photos**: no bakery photographs are bundled. Upload real ones in the dashboard (products, slider, About/Welcome images). Until then, gradient slides and a neutral placeholder image show.
- **Contact details, map, social links**: placeholders until the client verifies them (Dashboard > Website Content).
- **Prices**: sample prices (UGX) are placeholders.
- **About Us text**: only states that the logo shows the bakery was established in 1976. Add verified history in the dashboard.

## Security features
`password_hash()` / `password_verify()`, PDO prepared statements, CSRF tokens on every form, session ID regeneration at login, login throttling, POST-only logout, validated image uploads (real MIME check, 3 MB limit, random file names, PHP execution disabled in `uploads/`), output escaping, no public admin registration.

## Structure
```
index.php about.php products.php product.php order.php blog.php article.php contact.php login.php logout.php forgot-password.php setup.php sitemap.php robots.php
admin/        dashboard, products, categories, content, slider, orders, articles, enquiries, staff
includes/     config, db (PDO), functions, auth, header, footer
assets/       css, js, img
uploads/      products, slider, content (admin uploads)
database/     kidawalime_bakery_db.sql (WampServer) and kidawalime_bakery_db_cpanel.sql (cPanel)
docs/         platform justification, security + deployment checklist
.htaccess     HTTPS, clean URLs, caching, compression (needs mod_rewrite)
```

## Deploying on cPanel hosting
1. cPanel > **MySQL Databases**: create a database and a user, add the user to the database with ALL PRIVILEGES. Note the prefixed names (e.g. `account_kidawalime`).
2. cPanel > **phpMyAdmin**: select that database, then **Import** `database/kidawalime-bakery_db_cpanel.sql` (the version without CREATE DATABASE / USE lines).
3. Edit `includes/config.php`: set `DB_NAME`, `DB_USER`, `DB_PASS` to the prefixed values (`DB_HOST` stays `localhost`).
4. Upload the project to `public_html` (File Manager or FTP). Make sure `uploads/products`, `uploads/slider` and `uploads/content` are writable (permissions 755, or 775 if uploads fail).
5. Enable HTTPS (cPanel > SSL/TLS Status) and change the demo passwords immediately.

## Exam guide (BIT 2103) coverage
See `docs/PLATFORM_JUSTIFICATION.md` (Task 3) and `docs/SECURITY_AND_DEPLOYMENT_CHECKLIST.md` (Tasks 2, 4, 5: what the code already does and what you must still do on your own domain/cPanel).
Clean URLs and forced HTTPS are active only on a real domain (they are off on `localhost`).

## Optional local test login (not for the live site)
`database/dev_local_admin.sql` creates `admin` / `admin@123` for quick testing on WampServer only.
Import it after the main SQL file. Delete that user before deploying: it breaks the exam's Task 4 rules
(no default admin username, strong passwords). Note: the dashboard's password policy will reject `admin@123` if you try to set it there.
