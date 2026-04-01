# MES Future Academy — Setup Guide

## Prerequisites
- PHP 8.1+
- MySQL 5.7+ / MariaDB 10.3+
- Composer
- Apache with mod_rewrite (or Nginx)

---

## 1. Install Dependencies

```bash
composer install
```

---

## 2. Configure Environment

Copy `.env.example` to `.env` and fill in your values:

```bash
cp .env.example .env
```

Edit `.env`:

```env
APP_URL=http://yourdomain.com      # No trailing slash

DB_HOST=localhost
DB_NAME=mes_future_academy
DB_USER=your_db_user
DB_PASS=your_db_password

GOOGLE_CLIENT_ID=xxx.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=xxx
ADMIN_EMAIL=your-admin@gmail.com   # Comma-separated for multiple admins

GEMINI_API_KEY=AIza...
```

---

## 3. Set Up Database

```bash
mysql -u root -p < database/schema.sql
```

Or paste `database/schema.sql` into phpMyAdmin.

---

## 4. Google OAuth Setup

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project (or select existing)
3. Enable **Google+ API** / **Google Identity API**
4. Go to **Credentials → Create OAuth 2.0 Client ID**
5. Application type: **Web Application**
6. Authorized redirect URIs: `http://yourdomain.com/auth/google/callback`
7. Copy Client ID and Secret to `.env`

---

## 5. Gemini API Key

1. Go to [Google AI Studio](https://aistudio.google.com/)
2. Create an API key
3. Paste it as `GEMINI_API_KEY` in `.env`

---

## 6. Web Server Configuration

### Apache
The `.htaccess` files are included. Ensure `mod_rewrite` is enabled:
```bash
a2enmod rewrite
```

Your VirtualHost should point to the `public/` directory:
```apache
DocumentRoot /var/www/mes-future-academy/public
```

### Nginx
```nginx
root /var/www/mes-future-academy/public;
index index.php;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/run/php/php8.1-fpm.sock;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

---

## 7. File Permissions

```bash
chmod -R 755 public/assets/
chmod 644 .env
```

---

## Admin Access

Navigate to `/login` and sign in with the Google account specified in `ADMIN_EMAIL`.

Admin panel: `/admin`

---

## Project Structure

```
mes-future-academy/
├── config/
│   └── app.php              # App configuration & constants
├── database/
│   └── schema.sql           # Database schema
├── src/
│   ├── Auth/
│   │   └── GoogleAuth.php   # Google OAuth handler
│   ├── Controllers/
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   ├── BlogController.php
│   │   └── HomeController.php
│   ├── Core/
│   │   ├── BaseController.php
│   │   ├── Database.php     # PDO wrapper
│   │   └── Router.php       # Simple URL router
│   ├── Models/
│   │   ├── Admission.php
│   │   ├── Blog.php
│   │   └── User.php
│   ├── Services/
│   │   └── GeminiService.php  # Gemini 2.5 Pro integration
│   └── Views/
│       ├── admin/           # Admin panel views
│       ├── auth/            # Login page
│       ├── blog/            # Blog views
│       ├── layouts/         # Shared layouts (main & admin)
│       └── *.php            # Page views
├── public/
│   ├── index.php            # Front controller
│   ├── .htaccess
│   └── assets/
│       ├── css/style.css
│       └── js/main.js
├── .env                     # Your config (gitignored)
├── .env.example
├── .htaccess
└── composer.json
```
