# Aura Store (vulnerable lab build) – answer key

**For local, isolated testing only (Laragon on localhost). Never deploy this build.**
Setup is the same as README.md (import `database.sql`, visit http://localhost/aura-store-vuln).
Create 2 customer accounts + 1 order each, so IDOR tests have data. Admin: admin@aurastore.com / admin123.

| # | Vulnerability | Location | Sample test | Fix |
|---|---|---|---|---|
| 1 | SQL injection (UNION/error/boolean/time) | `product.php?id=` | `?id=1 AND 1=1` / `?id=-1 UNION SELECT 1,2,3,4,5,6,7,8,9,10-- -` | prepared statements (the original code did this) |
| 2 | SQL injection | `index.php?q=` , `?cat=` | `?q=' OR '1'='1` , `?cat=1 OR 1=1` | prepared statements |
| 3 | SQL injection (ORDER BY) | `index.php?order=` | `?order=(SELECT SLEEP(3))` | allow-list of sort columns |
| 4 | IDOR – order disclosure | `order.php?id=` | log in as user A, request user B's order id | check `o.user_id = current user` |
| 5 | IDOR – user profile + password hash | `api/user.php?id=` | iterate `id=1..n` | owner/admin check, don't return hash |
| 6 | IDOR – delete any comment | `product.php` POST `delete_comment` | POST another user's `comment_id` | restore `AND user_id=?` for non-admins |
| 7 | Reflected XSS | `index.php?q=` (heading) | `?q=<script>alert(1)</script>` | `e()` |
| 8 | Stored XSS | comment body & commenter name on `product.php` | post `<img src=x onerror=alert(1)>`; register with an XSS name | `e()` on output |
| 9 | CSRF | `account.php` (email/password/phone, GET or POST, no token, no current password) | `account.php?action=password&password=hacked123` from another origin | `check_csrf()`, re-auth with current password, POST only, SameSite cookies |
| 10 | CSRF (admin) | `admin/users.php?action=toggle_admin&id=N` | admin visits attacker page → user promoted | `check_csrf()`, POST only |
| 11 | Unrestricted file upload | avatar upload in `account.php` | upload `shell.php` → `uploads/shell.php` | MIME + extension allow-list, random name, no-exec uploads dir |
| 12 | LFI | `page.php?page=` | `?page=../config.php` , `?page=php://filter/convert.base64-encode/resource=config.php` | allow-list of pages |
| 13 | LFI → RCE chain | #11 + #12 | upload PHP-containing file, include it via `page.php?page=uploads/<name>` | fix both |
| 14 | OS command injection | `status.php?host=` | `?host=127.0.0.1;id` / `127.0.0.1 & whoami` | `escapeshellarg()` + validate IP, or avoid shell |
| 15 | Info disclosure | `config.php` | DB errors / stack traces displayed | `display_errors=0`, log instead |
