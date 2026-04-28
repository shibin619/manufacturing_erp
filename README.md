# Manufacturing ERP — Local Setup Guide
## CI3 + HMVC (Modular Extensions) — Clean Build

---

## XAMPP Quick Start

### 1. Place files
Copy the `manufacturing_erp` folder to:
```
C:\xampp\htdocs\manufacturing_erp\
```

### 2. Create the database
1. Start Apache + MySQL in XAMPP Control Panel
2. Open: http://localhost/phpmyadmin
3. Create database named: `manufacturing_erp`
   - Character set: `utf8mb4`
   - Collation: `utf8mb4_unicode_ci`
4. Select the database → **Import** → choose `manufacturing_erp.sql` → **Go**

### 3. Enable mod_rewrite in XAMPP
Open `C:\xampp\apache\conf\httpd.conf`
Find: `#LoadModule rewrite_module modules/mod_rewrite.so`
Change to: `LoadModule rewrite_module modules/mod_rewrite.so`

Also find `AllowOverride None` (the one inside `<Directory "C:/xampp/htdocs">`) and change to:
`AllowOverride All`

Restart Apache.

### 4. Open the app
http://localhost/manufacturing_erp/

**Login credentials:**
| Email | Password | Role |
|-------|----------|------|
| admin@factory.com | admin123 | Admin |
| manager@factory.com | admin123 | Manager |
| staff@factory.com | admin123 | Staff |

---

## URL Map

| URL | Description |
|-----|-------------|
| `/` or `/dashboard` | KPI Dashboard |
| `/auth/login` | Login page |
| `/logout` | Logout |
| `/admin/users` | User management (admin only) |
| `/admin/users/create` | Add user |
| `/admin/companies` | Company list |
| `/admin/companies/create` | Add company |
| `/admin/branches` | Branch list |
| `/admin/branches/create` | Add branch |
| `/customers` | Customer list |
| `/customers/create` | Add customer |
| `/customers/view/1` | Customer details |
| `/suppliers` | Supplier list |
| `/suppliers/create` | Add supplier |
| `/products` | Product / RM list |
| `/products/create` | Add product |

---

## Role Permissions

| Action | Admin | Manager | Staff |
|--------|-------|---------|-------|
| View all pages | ✅ | ✅ | ✅ |
| Create / Edit records | ✅ | ✅ | ❌ |
| Manage users | ✅ | ❌ | ❌ |
| Manage companies | ✅ | ✅ | ❌ |

---

## Troubleshooting

**Blank page / 500 error:**
- Enable PHP error display in `index.php` (already set in development mode)
- Check XAMPP error log: `C:\xampp\apache\logs\error.log`

**Login not working (password verify fails):**
Run this PHP to generate a fresh hash:
```php
<?php echo password_hash('admin123', PASSWORD_DEFAULT); ?>
```
Then update the user in DB:
```sql
UPDATE users SET password='<new_hash>' WHERE email='admin@factory.com';
```

**404 on all pages except login:**
- Confirm mod_rewrite is enabled in Apache
- Confirm `AllowOverride All` is set for htdocs
- The `.htaccess` in project root must contain the rewrite rules

**Session not working:**
- Check `application/logs/` is writable (chmod 777 on Linux)
- Check `application/cache/` is writable

---

## Project Structure
```
manufacturing_erp/
├── index.php                    ← CI3 front controller
├── .htaccess                    ← URL rewriting
├── manufacturing_erp.sql        ← Database schema + seed
├── system/                      ← CI3 core (do not edit)
└── application/
    ├── config/
    │   ├── config.php           ← Base URL, session, encryption key
    │   ├── database.php         ← DB credentials
    │   ├── autoload.php         ← Auto-loaded libraries
    │   └── routes.php           ← URL routing
    ├── core/
    │   ├── MY_Controller.php    ← Base controller (auth gate, render)
    │   ├── MY_Loader.php        ← HMVC loader
    │   └── MY_Router.php        ← HMVC router
    ├── models/
    │   └── Base_model.php       ← Base model (CRUD helpers)
    ├── views/layouts/
    │   └── main.php             ← Main sidebar layout
    ├── third_party/MX/          ← HMVC Modular Extensions
    └── modules/
        ├── auth/                ← Login / Logout
        ├── reports/             ← Dashboard
        ├── users/               ← User CRUD (admin only)
        ├── company/             ← Company CRUD
        ├── branch/              ← Branch CRUD
        ├── customers/           ← Customer CRUD + detail view
        ├── suppliers/           ← Supplier CRUD
        └── products/            ← Product / RM CRUD
```
