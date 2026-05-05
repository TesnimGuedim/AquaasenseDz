# 🌊 AquaSense DZ

> **Smart Water & Urban Issue Reporting Platform for Algerian Municipalities**

AquaSense DZ is a multilingual civic web platform that empowers citizens to report water and urban infrastructure problems directly to their municipality. Agents, directors, analysts, and admins each have dedicated dashboards to manage, track, and resolve issues efficiently.

---

## ✨ Features

- 📢 **Citizen Reporting** — Submit water/urban complaints with photo evidence and neighborhood selection
- 🔔 **Real-Time Notifications** — Citizens receive status updates as their reports are processed
- 📊 **Analytics Dashboard** — Directors and analysts access charts, trends, and sustainability data
- 👥 **Role-Based Access** — 5 distinct roles: Citizen, Agent, Director, Admin, Analyst
- 🌍 **Multilingual** — Full support for Arabic (RTL), French, and English
- 🔐 **OTP Authentication** — Citizens log in via phone number + one-time password
- 📁 **Photo Uploads** — Citizens can attach images to their reports
- 💡 **Suggestions System** — Citizens can submit improvement suggestions

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.0+ |
| Database | MySQL 8.0+ / MariaDB 10.6+ |
| Frontend | Vanilla JS, HTML5, CSS3 |
| Charts | Chart.js |
| Icons | RemixIcon |
| Fonts | Google Fonts (Poppins, Cairo) |
| Server | Apache 2.4+ with mod_rewrite |

---

## 📁 Project Structure

```
aquasense/
├── index.php                   ← Main application (UI + routing logic)
├── database.sql                ← Database schema + seed data
├── .htaccess                   ← Apache URL rewrite rules
├── includes/
│   ├── config.php              ← DB config, session helpers, constants
│   └── translations.php        ← AR / FR / EN translation strings
├── api/
│   └── index.php               ← AJAX API (all backend actions)
└── uploads/
    └── reports/                ← Citizen-uploaded report photos
```

---

## 🚀 Installation

### Prerequisites

- PHP 8.0+ with extensions: `pdo`, `pdo_mysql`, `mbstring`, `fileinfo`
- MySQL 8.0+ or MariaDB 10.6+
- Apache 2.4+ with `mod_rewrite` enabled
- XAMPP / WAMP / Laragon (for local development)

### Steps

**1. Copy the project files**

```
XAMPP  →  C:/xampp/htdocs/aquasense/
WAMP   →  C:/wamp64/www/aquasense/
Linux  →  /var/www/html/aquasense/
```

**2. Create the database**

- Open phpMyAdmin → `http://localhost/phpmyadmin`
- Create a new database named `aquasense_dz` with collation `utf8mb4_unicode_ci`
- Import `database.sql` via the SQL tab

**3. Configure the connection**

Edit `includes/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'aquasense_dz');
define('DB_USER', 'root');
define('DB_PASS', '');
```

**4. Create the uploads folder**

```bash
mkdir -p uploads/reports
chmod 755 uploads/
chmod 755 uploads/reports/
```

On Windows with XAMPP, manually create:
`C:/xampp/htdocs/aquasense/uploads/reports/`

**5. Open the app**

```
http://localhost/aquasense/
```


---

## 🔒 User Roles

| Role | Capabilities |
|---|---|
| **Citizen** | Submit reports, track status, receive notifications, send suggestions |
| **Agent** | View all reports, update statuses, send notifications |
| **Director** | Advanced dashboard, analytics, charts, sustainability data |
| **Admin** | Manage staff (add / remove / activate accounts) |
| **Analyst** | Water quality data, smart analysis, forecasting |

---

## 🌍 Language Support

The app supports **3 languages** selectable via the `ع | FR | EN` buttons in the header:

- 🇩🇿 **Arabic** (العربية) — RTL layout
- 🇫🇷 **French** — LTR layout
- 🇬🇧 **English** — LTR layout

Language preference is saved in PHP session and a 30-day cookie.

---

## 🚨 Production Checklist

- [ ] Remove OTP demo line from `api/index.php`
- [ ] Integrate a real SMS provider (Twilio, Vonage, etc.)
- [ ] Enable HTTPS and update `.htaccess`
- [ ] Change all default account passwords
- [ ] Configure email (verify `mail()` or use SMTP via PHPMailer)

---

## 🐛 Troubleshooting

| Problem | Solution |
|---|---|
| DB connection error | Check MySQL is running; verify credentials in `config.php` |
| Blank page | Enable `display_errors` in PHP; check Apache `error_log` |
| Uploads not working | Check `uploads/` folder permissions; check `upload_max_filesize` in `php.ini` |
| mod_rewrite not found | Run `a2enmod rewrite`; in XAMPP uncomment `LoadModule rewrite_module` in `httpd.conf` |

---
## 👩‍💻 Author

**Tesnim Guedim**
🎓 University of Biskra, Algeria
🐙 GitHub: [TesnimGuedim](https://github.com/TesnimGuedim)

## 📄 License

This project was developed as an academic project. All rights reserved © 2026 AquaSense DZ.
