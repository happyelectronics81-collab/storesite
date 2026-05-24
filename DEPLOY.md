# Deploy ohhyess to InfinityFree or ProFreeHost

Both hosts are similar: upload files to **htdocs**, create **MySQL** in the panel, import SQL, edit **config**, run the web installer once, then **delete `install/`**.

---

## Part 1 — Create hosting account

### InfinityFree
1. Sign up at [infinityfree.com](https://www.infinityfree.com/)
2. **Client Area → Create Account** (pick a subdomain like `ohhyess.infinityfreeapp.com`)
3. Wait until the account is **Active**

### ProFreeHost
1. Sign up at [profreehost.com](https://profreehost.com/)
2. Create a hosting account + subdomain (e.g. `ohhyess.epizy.com`)

---

## Part 2 — Create MySQL database

### InfinityFree
1. **Client Area → your site → MySQL Databases**
2. Click **Create Database**
3. Save these 4 values:
   - **MySQL Host Name** (e.g. `sql301.infinityfree.com`) — **not** `localhost`
   - **Database Name** (e.g. `if0_39123456_ohyess`)
   - **MySQL User Name**
   - **MySQL Password**

### ProFreeHost
1. **Control Panel (VistaPanel) → MySQL Databases**
2. Create database + user, assign **ALL PRIVILEGES**
3. Note host (often `localhost` or `sql###.epizy.com`), database name, user, password

---

## Part 3 — Upload website files

### What to upload
Upload **everything** inside your project folder **except**:
- `install/run-cli.php` (optional, not needed online)
- Local-only notes

**Must include:** `index.php`, `admin/`, `assets/`, `config/`, `includes/`, `uploads/`, `database/`, `install/setup.php`, all `.php` files.

### Where to upload
| Host | Folder |
|------|--------|
| InfinityFree | **htdocs** (File Manager or FTP) |
| ProFreeHost | **htdocs** or **public_html** |

**Important:** `index.php` must be directly inside `htdocs`, not in a subfolder — unless you want `yoursite.com/Store%20Wbsite%20Test/`.

For a clean URL, put files in **htdocs root**:
```
htdocs/
  index.php
  admin/
  assets/
  config/
  ...
```

### Upload methods
- **File Manager** → htdocs → Upload (zip, then extract)
- **FTP:** Host `ftpupload.net` (InfinityFree) — credentials in **FTP Details** in panel

### Folder permissions
Set **755** (or **775**) on:
- `uploads/`
- `uploads/products/`
- `uploads/digital/`

---

## Part 4 — Configure database & site URL

1. On the server, copy:
   - `config/database.example.php` → `config/database.php`
   - `config/app.example.php` → `config/app.php`

2. Edit **`config/database.php`** with your panel values:
```php
return [
    'host' => 'sql301.infinityfree.com',  // from panel
    'dbname' => 'if0_39123456_ohyess',
    'username' => 'if0_39123456',
    'password' => 'your_password',
    'charset' => 'utf8mb4',
];
```

3. Edit **`config/app.php`** — set your real HTTPS URL:
```php
'url' => 'https://ohhyess.infinityfreeapp.com',
```

This fixes cart, login redirects, and download links.

---

## Part 5 — Import database (choose ONE method)

### Method A — Web installer (easiest)
1. Open: `https://yoursite.infinityfreeapp.com/install/setup.php`
2. Click **Run Installation**
3. If it fails (some hosts block `CREATE DATABASE`), use Method B.

### Method B — phpMyAdmin (recommended on free hosting)
1. Panel → **phpMyAdmin** → select your database
2. **Import** → choose `database/schema-hosting.sql`
3. Click **Go**
4. Open once: `https://yoursite.com/install/set-admin-password.php`  
   (or run setup.php only to reset admin password)

**Admin login after import:**
- Email: `admin@ohhyess.com`
- Password: run installer once OR use `set-admin-password.php` below

---

## Part 6 — Enable HTTPS (InfinityFree)

1. **Client Area → your site → SSL Certificates**
2. Enable **Free SSL** for your domain
3. Set `config/app.php` url to **`https://`**

---

## Part 7 — Security (required)

After the site works:

1. **Delete** or rename the `install/` folder on the server  
2. **Delete** `hosting-check.php` if you uploaded it  
3. Change admin password: **Admin → Profile** or reset via installer once  
4. Never commit `config/database.php` with real passwords to public GitHub  

---

## Part 8 — Test checklist

| Test | URL |
|------|-----|
| Home | `https://yoursite.com/` |
| Products | `/products.php` |
| Register / Login | `/register.php` |
| Admin | `/admin/login.php` |
| Add product + image | Admin → Products |
| Checkout | Cart → Pay (demo mode until payment keys added) |

---

## Common problems

### "Database connection failed"
- Wrong **host** (InfinityFree almost never uses `localhost`)
- Typo in database name / user / password
- Database not created in panel

### CSS/JS broken, ugly page
- Set **`config/app.php` → `url`** to exact live URL with `https://`
- Clear browser cache

### 403 on uploads / images
- CHMOD **755** on `uploads/` and subfolders

### Installer redirects forever
- Import `schema-hosting.sql` manually in phpMyAdmin
- Fill `database.php` correctly

### Payment gateways
- Razorpay/Stripe need **HTTPS** and API keys in **Admin → Settings**
- Until configured, checkout uses **demo simulate payment**

### Email (password reset)
- Free hosts often block `mail()`. Reset link may only show on screen in demo mode; use SMTP plugin later if needed.

### File upload size
- Free hosts often limit **~10 MB**. Keep digital product ZIPs small or use external download links.

---

## Quick reference

| Item | Value |
|------|--------|
| Admin URL | `/admin/login.php` |
| Default admin | `admin@ohhyess.com` / `Admin@123` (change after deploy) |
| SQL file for hosting | `database/schema-hosting.sql` |
| Config files | `config/database.php`, `config/app.php` |

---

## InfinityFree vs ProFreeHost

| | InfinityFree | ProFreeHost |
|---|--------------|-------------|
| MySQL host | Usually `sql###.infinityfree.com` | Often `localhost` or `sql###.epizy.com` |
| File root | `htdocs` | `htdocs` / `public_html` |
| FTP | `ftpupload.net` | See panel FTP section |
| SSL | Free in client area | Free in control panel |

Same PHP code works on both — only **database host**, **credentials**, and **`app.url`** change.
