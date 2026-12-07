# DEPI — Aura Store (Secure & Vulnerable Lab Builds)

This repository contains two versions of **Aura Store**, a PHP/MySQL online store built for **DEPI** to demonstrate and compare secure web development against common web application vulnerabilities.

## Why There Are Two Folders

| Folder | Purpose | Database |
|---|---|---|
| [`aura-store/`](./aura-store/) | **Secure reference build.** Implements prepared statements, output escaping (`htmlspecialchars` via `e()`), CSRF protection (`csrf_field()` / `check_csrf()`), and secure one-time password reset tokens. | `aura_store` |
| [`aura-store-vuln/`](./aura-store-vuln/) | **Intentionally vulnerable lab build.** Designed for local security testing, penetration testing practice, and comparing insecure code against the secure build. Includes 15 documented vulnerabilities (SQLi, IDOR, Reflected/Stored XSS, CSRF, unrestricted file upload, LFI, LFI→RCE, OS command injection, and info disclosure) in [`aura-store-vuln/VULNERABILITIES.md`](./aura-store-vuln/VULNERABILITIES.md). | `aura_store_vuln` |

> [!CAUTION]
> **`aura-store-vuln` is for local, isolated testing on `localhost` only.** Never deploy it to a public server or untrusted network.

---

## How to Run Locally (Laragon)

### Prerequisites
- [Laragon](https://laragon.org/) (with Apache and MySQL)

### 1. Place the Project in Laragon's `www` Directory
Clone or copy this repository's contents so that `aura-store` and `aura-store-vuln` sit directly inside your Laragon `www` folder (e.g., `C:\laragon\www\` or `D:\networks\laragon\www\`):

```text
www/
├── aura-store/
└── aura-store-vuln/
```

### 2. Start Services
Open **Laragon** and click **Start All** to run **Apache** and **MySQL**.

### 3. Import Both Databases
Both builds use separate databases (`aura_store` and `aura_store_vuln`) with Laragon's default MySQL credentials (`127.0.0.1`, user `root`, empty password — configured in each folder's `config.php`).

1. Open **HeidiSQL** (Laragon → **Database**) or another MySQL client.
2. Run [`aura-store/database.sql`](./aura-store/database.sql) to create and seed the `aura_store` database.
3. Run [`aura-store-vuln/database.sql`](./aura-store-vuln/database.sql) to create and seed the `aura_store_vuln` database.

*(Optional)* Additional SQL files (`products_upgrade.sql`, `sample_products.sql`, `update.sql`) are included in each folder if you want extra sample data or schema updates.

### 4. Open in Your Browser
- **Secure build:** http://localhost/aura-store
- **Vulnerable lab build:** http://localhost/aura-store-vuln

### Default Admin Credentials
- **Email:** `admin@aurastore.com`
- **Password:** `admin123`

> [!NOTE]
> `DEV_MODE` is set to `true` in `config.php` for both builds so password-reset links are displayed on screen without requiring a local mail server. For `aura-store-vuln` IDOR testing, create two customer accounts and place one order with each.
