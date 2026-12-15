# 🎬 Movie Theater Seat Reservation System

A full-featured Movie Theater Seat Reservation and Management System built with PHP 8.2, Apache, MySQL, Docker, and Bootstrap. Configured and optimized for high-performance cloud deployment on **Render** with **Aiven Cloud MySQL**.

---

## 🌟 Key Features

- **Customer Seat Booking**: Real-time theater selection, seat group selection (Box 1, Box 2, etc.), date & showtime selection, and ticket reservation.
- **Admin Dashboard**: Manage movies, cover posters, show dates, theaters, and seat group capacities.
- **PHP 8.2 & Modern Architecture**: Modernized PHP 8.x codebase with strict type-safety, null-coalescing checks, and secure input handling.
- **Aiven Cloud MySQL SSL**: Full support for Aiven Cloud custom 5-digit ports, SSL encryption (`MYSQLI_CLIENT_SSL`), and environment variables.
- **1-Click Web Database Importer (`db_setup.php`)**: Built-in visual installer that tests database connectivity, checks table health, and imports `theater_db.sql` in a single click.
- **Render Reverse Proxy & Dynamic Port Ready**: Pre-configured Dockerfile, Apache reverse proxy configs, and `.htaccess` rules that eliminate internal port 10000 leaks and trailing-slash redirection bugs.

---

## 🔐 Default Admin Credentials

| Parameter | Details |
| :--- | :--- |
| **Admin Login URL** | `/admin/login.php` |
| **Username** | `admin` |
| **Password** | `admin123` |
| **Database Name** | `theater_db` (or Aiven's `defaultdb`) |

---

## ⚙️ Cloud Environment Variables (Cloudflare D1)

Configure these environment variables in your **Render Web Service Dashboard** (under **Environment**):

| Variable | Description |
| :--- | :--- |
| `CF_API_TOKEN` | Cloudflare API Token with D1 Edit permission |
| `CF_ACCOUNT_ID` | Cloudflare Account ID |
| `CF_D1_DATABASE_ID` | Cloudflare D1 Database UUID (`movies-seat-reservation-system`) |

---

## 🚀 Render Deployment Guide

### Step 1: Push Code to GitHub
Repository URL:
```bash
https://github.com/abadhbiharisd-98/Movies-Seat-Reservation-System
```

### Step 2: Create Web Service on Render
1. Log in to [Render.com](https://dashboard.render.com).
2. Click **New +** -> **Web Service**.
3. Connect your GitHub repository: `abadhbiharisd-98/Movies-Seat-Reservation-System`.
4. Render will auto-detect the **Dockerfile** and `render.yaml`.
5. Set the **Instance Type** to `Free` (or higher).

### Step 3: Add Environment Variables
In the Render Web Service settings, add the 6 environment variables listed in the table above:
- `DB_SERVER`
- `DB_PORT`
- `DB_USERNAME`
- `DB_PASSWORD`
- `DB_NAME`
- `DB_SSL` = `true`

### Step 4: Deploy & Initialize Database
1. Click **Create Web Service** / **Deploy**.
2. Once the build completes and the service is live, open:
   ```
   https://<your-render-app-name>.onrender.com/db_setup.php
   ```
3. Check the connection status (should display green **Connected to MySQL** with SSL enabled).
4. Click **"1-Click Import Database (theater_db.sql)"**.
5. Once imported, click **Go to Admin Login** or **Public Website Homepage**.

---

## 🛠️ Project Architecture

```
Movie_Seat_Reservation_System/
├── admin/
│   ├── assets/              # Admin UI vendor styles, fonts, scripts
│   ├── admin_class.php      # Core business logic & database CRUD operations
│   ├── ajax.php             # AJAX routing controller
│   ├── book.php             # Bookings management table
│   ├── db_connect.php       # Aiven MySQL connection with SSL & env support
│   ├── header.php           # Admin header & assets
│   ├── index.php            # Admin master layout
│   ├── login.php            # Secure admin authentication
│   ├── manage_movie.php     # Add / edit movie modal
│   ├── manage_seat.php      # Add / edit seat capacities modal
│   ├── manage_theater.php   # Add / edit theaters modal
│   ├── movielist.php        # Movie catalog table
│   ├── navbar.php           # Admin sidebar navigation
│   ├── theater_settings.php # Theater configuration view
│   └── topbar.php           # Admin top header navigation
├── assets/
│   └── img/                 # Movie poster covers & backgrounds
├── css/
│   └── styles.css           # Frontend styling
├── database/
│   └── theater_db.sql       # Database schema & seed data
├── js/
│   └── scripts.js           # Frontend scripts
├── .htaccess                # Apache reverse proxy & port-stripping rules
├── Dockerfile               # Production PHP 8.2-Apache container definition
├── db_setup.php             # 1-Click visual Aiven database setup & health check
├── home.php                 # Homepage featured movie carousel
├── index.php                # Public landing page with direct file routing
├── manage_reserve.php       # Dynamic seat selection component
├── movie_carousel.php       # Movie slider component
├── movies.php               # All movies list page
├── readme.txt               # Original documentation
├── render.yaml              # Render blueprint specification
├── reserve.php              # Seat reservation booking form
└── start.sh                 # Apache startup script for dynamic $PORT
```

---

## 🛡️ Reverse Proxy & Trailing Slash Fixes

When hosting behind reverse proxies (like Render's Cloudflare / Envoy edge):
1. **Dynamic Port Binding**: `start.sh` automatically configures Apache to listen on Render's assigned `$PORT` environment variable.
2. **Port-Stripping Rules**: `.htaccess` strips internal port `:10000` from public redirect responses.
3. **Canonical Settings**: `UseCanonicalName Off` and `UseCanonicalPhysicalPort Off` prevent Apache from rewriting external URLs to internal hostnames.
4. **Direct File Routing**: All links explicitly target script files (`admin/login.php`, `admin/index.php`) instead of bare folder names (`/admin`), avoiding default 301 trailing-slash port leaks.

---

## 📄 License & Credits
- Source template: Movie Theater Seat Reservation System
- Modernized & cloud-engineered for Render & Aiven MySQL.
