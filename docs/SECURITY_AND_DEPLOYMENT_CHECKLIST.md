# Security, performance and SEO checklist (Tasks 2, 4 and 5)

## Already done in the code
| Item | Where |
|---|---|
| Force HTTPS (live server only) | `.htaccess` rule 1 |
| HSTS, CSP, X-Frame-Options, nosniff, Referrer-Policy | `includes/config.php` |
| No default admin username: first admin created at `/setup.php` (works only while no users exist) | `setup.php` |
| Strong password policy (10+ chars, upper, lower, digit), `password_hash()` | `includes/functions.php`, `setup.php`, `admin/staff.php` |
| Login-attempt limit (5 failures / 15 min per IP and per account, stored in MySQL) | `includes/auth.php`, table `login_attempts` |
| Session fixation protection, HttpOnly/SameSite cookies, POST-only logout | `includes/auth.php`, `logout.php` |
| CSRF tokens, prepared statements, output escaping, honeypot on public forms | all forms |
| Safe uploads (MIME check, size limit, random names, PHP disabled in uploads) | `includes/functions.php`, `uploads/.htaccess` |
| SQL dumps, docs and `.md` files blocked from the web; `includes/` denied | `.htaccess`, `includes/.htaccess` |
| Friendly URLs, unique titles + meta descriptions, canonical + Open Graph, Bakery JSON-LD | `.htaccess`, `includes/header.php` |
| XML sitemap and robots.txt (generated from the database) | `sitemap.php`, `robots.php` |
| Image compression on upload (resize to 1400px, WebP/JPEG via GD) | `upload_image()` |
| GZIP + browser caching | `.htaccess` |
| 500+ word keyword article (seeded; edit/replace with the client's own) | `articles` table |

## You must still do on the live server (needs your own accounts - screenshot each as dated evidence)
1. **Domain + DNS**: register the domain, point nameservers to the host.
2. **cPanel**: create the MySQL database/user, import `kidawalime_bakery_db_cpanel.sql`, create a staging subdomain, take a backup.
3. **Email**: create two accounts (e.g. info@ and orders@) and test send/receive in webmail.
4. **SSL**: install a certificate (AutoSSL / Let's Encrypt) and check for no mixed-content warnings.
5. **Firewall / malware scan**: enable an available tool (e.g. Imunify360, ModSecurity, or a plugin-independent scanner your host provides); schedule automated backups (JetBackup / cPanel Backup) and demonstrate a restore.
6. **File permissions**: folders 755, files 644; `includes/config.php` 640 or 600 if the host allows; `uploads/*` writable.
7. **2FA** (optional extra): enable it on the cPanel/hosting account itself.
8. **Search Console**: verify the domain, submit `https://yourdomain/sitemap.xml`.
9. **Speed tests**: run PageSpeed Insights or GTmetrix before and after enabling caching/compression and keep both reports.
10. **GitHub**: create a repository with README + docs, make at least 8 meaningful commits and merge one feature branch through a pull request.
11. **Examiner account**: create a temporary administrator in Dashboard > Staff for the marker, and delete it after marking.
12. After going live, delete or leave `setup.php` (it already returns "Not found" once a user exists).
