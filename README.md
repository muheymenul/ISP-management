# 📡 NetWave ISP Management System
**University Demo Project** — PHP + MySQL + Bootstrap 5

---

## ⚡ Quick Setup (5 Minutes)

### Step 1 — Import Database
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **"New"** (top left) → Create database named **`isp_db`** → Click **Create**
3. Click on `isp_db` → Go to **"Import"** tab
4. Click **"Choose File"** → Select `database/isp_db.sql`
5. Click **"Go"** → Done ✅

### Step 2 — Put Files in XAMPP
1. Copy the entire `isp_system` folder to:
   - **Windows:** `C:\xampp\htdocs\isp_system`
   - **Mac/Linux:** `/Applications/XAMPP/htdocs/isp_system`

### Step 3 — Configure Database (if needed)
Open `config.php` and update if your MySQL has a password:
```php
define('DB_USER', 'root');   // Your phpMyAdmin username
define('DB_PASS', '');       // Your phpMyAdmin password (usually empty for XAMPP)
```

### Step 4 — Run
Open browser: `http://localhost/isp_system`

---

## 🔑 Login Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@isp.com | password |
| **Customer 1** | rahim@gmail.com | password |
| **Customer 2** | karim@gmail.com | password |
| **Customer 3** | fatema@gmail.com | password |

---

## 📄 Pages

### Public Pages
| URL | Description |
|-----|-------------|
| `/index.php` | Home page |
| `/packages.php` | All packages |
| `/about.php` | About us |
| `/contact.php` | Contact form |
| `/login.php` | Login |
| `/register.php` | New customer register |
| `/forgot_password.php` | Password reset (UI demo) |

### Admin Panel (`/admin/`)
| URL | Description |
|-----|-------------|
| `dashboard.php` | Charts + stats overview |
| `customers.php` | Add / edit / delete customers |
| `customer_view.php?id=X` | Customer profile detail |
| `packages.php` | Manage internet packages |
| `billing.php` | Bills + mark as paid |
| `invoice.php?id=X` | Printable invoice |
| `tickets.php` | View + reply to complaints |
| `employees.php` | Staff management |
| `reports.php` | Charts + CSV export |
| `settings.php` | Change password |

### Customer Portal (`/customer/`)
| URL | Description |
|-----|-------------|
| `dashboard.php` | Personal overview |
| `profile.php` | View/update profile |
| `package.php` | Current + available packages |
| `billing.php` | Full billing history |
| `tickets.php` | Submit + track complaints |

---

## 🗄️ Database Tables

| Table | Description |
|-------|-------------|
| `users` | Login accounts (admin + customers) |
| `customers` | Customer details & package info |
| `packages` | Internet packages (speed, price) |
| `bills` | Monthly bills + payment status |
| `tickets` | Complaints / support tickets |
| `employees` | Staff records |

---

## 🛠️ Tech Stack

- **Backend:** PHP 8+ (plain PHP, no framework needed)
- **Database:** MySQL via phpMyAdmin
- **Frontend:** HTML5, CSS3, Bootstrap 5, Tailwind CDN
- **Charts:** Chart.js (CDN)
- **Icons:** Font Awesome 6

---

## ✅ Features Checklist

- [x] Admin & Customer Login
- [x] Role-based dashboard
- [x] Customer CRUD (Add/Edit/Delete/View)
- [x] 8 Internet packages
- [x] Monthly billing system
- [x] Mark bills as paid
- [x] Printable invoice
- [x] Support ticket system
- [x] Admin ticket reply
- [x] Employee management
- [x] Reports with CSV export
- [x] Dashboard charts (Chart.js)
- [x] Dark/Light theme toggle
- [x] Responsive mobile design
- [x] Toast notifications

---

## 📁 Folder Structure

```
isp_system/
├── config.php              ← Database config
├── index.php               ← Home page
├── login.php               ← Login
├── register.php            ← Registration
├── logout.php              ← Logout
├── packages.php            ← Public packages
├── about.php               ← About page
├── contact.php             ← Contact page
├── forgot_password.php     ← Reset password UI
├── admin/
│   ├── _header.php         ← Admin layout header
│   ├── _footer.php         ← Admin layout footer
│   ├── dashboard.php
│   ├── customers.php
│   ├── customer_view.php
│   ├── packages.php
│   ├── billing.php
│   ├── invoice.php
│   ├── tickets.php
│   ├── employees.php
│   ├── reports.php
│   └── settings.php
├── customer/
│   ├── _header.php         ← Customer layout header
│   ├── _footer.php         ← Customer layout footer
│   ├── dashboard.php
│   ├── profile.php
│   ├── package.php
│   ├── billing.php
│   └── tickets.php
└── database/
    └── isp_db.sql          ← Import this into phpMyAdmin
```

---

## ⚠️ Troubleshooting

**"Connection failed"** → Check `config.php` DB_USER and DB_PASS match your XAMPP settings

**Blank page** → Make sure XAMPP Apache + MySQL are both running (green in XAMPP Control Panel)

**Login not working** → Make sure you imported the SQL file and the database name is exactly `isp_db`

---

*University Demo Project — Not for commercial use*
