# E-Commerce Lecturer Platform — Setup & Installation Guide

This document provides a complete, step-by-step breakdown of how this Laravel application was installed and configured in `/opt/ecommerce`, how the services are orchestrated, and how to start and develop the project.

---

## 1. Project Overview

- **Project Name:** Lecturer E-Commerce Platform (`Lecturer Ecommerce`)
- **Location:** `/opt/ecommerce`
- **Framework:** Laravel 12.x (PHP 8.3+)
- **Asset Bundler:** Vite 8.x
- **Container Environment:** Docker & Docker Compose via Laravel Sail
- **Database Engine:** MySQL 8.4 (with SQLite ready as zero-config local option)
- **Cache & Queue:** Redis 7 (Alpine)
- **Local Mail Testing:** Mailpit
- **Default Branch:** `main`

---

## 2. Port Allocation (Conflict-Free Configuration)

To ensure this project runs smoothly alongside any other running Docker containers or local web servers (such as Nginx Proxy Manager or other lab projects), the ports have been configured in `.env` as follows:

| Service | Container Internal Port | Host Mapped Port | Access URL |
| :--- | :--- | :--- | :--- |
| **Laravel App (HTTP)** | `80` | **`8080`** | [http://localhost:8080](http://localhost:8080) |
| **Vite Dev Server (HMR)** | `5173` | **`5174`** | [http://localhost:5174](http://localhost:5174) |
| **MySQL Database** | `3306` | **`3307`** | `localhost:3307` (`user: sail`, `db: laravel`) |
| **Redis Server** | `6379` | **`6380`** | `localhost:6380` |
| **Mailpit Dashboard** | `8025` | **`8026`** | [http://localhost:8026](http://localhost:8026) |
| **Mailpit SMTP** | `1025` | **`1026`** | `localhost:1026` |

---

## 3. Step-by-Step Installation Log

Here is the exact step-by-step procedure performed to initialize this directory:

### Step 1: Directory Permissions Setup
Because `/opt` is owned by `root`, permission was granted to the current development user (`agung` / UID 1000):
```bash
# Set user ownership for the project directory
sudo chown -R $USER:$USER /opt/ecommerce
```

### Step 2: Bootstrap Laravel Skeleton via Composer Container
Using an isolated Docker container with Composer and PHP 8.3+, the Laravel skeleton was created directly into the directory:
```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "/opt/ecommerce:/app" \
    -w /app \
    composer:latest \
    composer create-project laravel/laravel .
```

### Step 3: Install Frontend Dependencies
Node.js and NPM on the host system were used to install dependencies and build production assets:
```bash
cd /opt/ecommerce
npm install
npm run build
```

### Step 4: Install & Configure Laravel Sail
Laravel Sail was installed as a development dependency to manage Docker containers easily:
```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "/opt/ecommerce:/app" \
    -w /app \
    composer:latest \
    composer require laravel/sail --dev

# Publish compose.yaml for MySQL, Redis, and Mailpit
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "/opt/ecommerce:/app" \
    -w /app \
    composer:latest \
    php artisan sail:install --with=mysql,redis,mailpit
```

### Step 5: Configure Environment Variables (`.env`)
Updated `.env` with unique port bindings, application details, and correct user/group IDs for permissions:
- `APP_NAME="Lecturer Ecommerce"`
- `APP_URL=http://localhost:8080`
- `APP_PORT=8080`
- `FORWARD_DB_PORT=3307`
- `FORWARD_REDIS_PORT=6380`
- `FORWARD_MAILPIT_PORT=1026`
- `FORWARD_MAILPIT_DASHBOARD_PORT=8026`
- `VITE_PORT=5174`
- `WWWUSER=1000`
- `WWWGROUP=1000`

### Step 6: Initialize Git Version Control
```bash
git init
git branch -m main
```

---

## 4. How to Run the Application

### Option A: Using Laravel Sail (Recommended)

1. **Start all services in background:**
   ```bash
   ./vendor/bin/sail up -d
   ```
   *(Or using Docker Compose directly: `docker compose up -d`)*

2. **Run database migrations inside the container:**
   ```bash
   ./vendor/bin/sail artisan migrate
   ```

3. **Start the frontend hot module replacement (HMR) server:**
   ```bash
   npm run dev
   # or inside sail:
   ./vendor/bin/sail npm run dev
   ```

4. **Access the application:**
   - **Web App:** [http://localhost:8080](http://localhost:8080)
   - **Mailpit Web UI (Email Inbox):** [http://localhost:8026](http://localhost:8026)

5. **Stop containers:**
   ```bash
   ./vendor/bin/sail down
   ```

---

### Option B: Quick Artisan Commands via Composer / Docker Container
If you want to run artisan commands without booting full Sail services, you can invoke them directly:
```bash
docker run --rm -u $(id -u):$(id -g) -v $(pwd):/app -w /app composer:latest php artisan <command>
```
*Example:*
```bash
docker run --rm -u $(id -u):$(id -g) -v $(pwd):/app -w /app composer:latest php artisan list
```

---

## 5. Live Domain Setup (`ecommerce.tugaskuliah.id`)

The server uses **Nginx Proxy Manager** (running in the `gateway-nginx-proxy-1` container connected to the Docker network `proxy-nw`).

### Automatic Configuration Applied to Laravel
1. **Network Bridge:** The `laravel.test` container is attached to both `sail` and external `proxy-nw` in `compose.yaml`.
2. **Reverse Proxy Trust:** Configured `$middleware->trustProxies(at: '*')` in `bootstrap/app.php` so HTTPS headers and SSL termination from Nginx Proxy Manager are handled correctly.
3. **App URL:** Updated `APP_URL=https://ecommerce.tugaskuliah.id` in `.env`.

### Connecting via Nginx Proxy Manager (Port 81)
To make the domain live with SSL:
1. Open Nginx Proxy Manager dashboard at **`http://<SERVER_IP>:81`**.
2. Go to **Proxy Hosts** → **Add Proxy Host**.
3. Fill in the **Details** tab:
   - **Domain Names:** `ecommerce.tugaskuliah.id`
   - **Scheme:** `http`
   - **Forward Hostname / IP:** `ecommerce-laravel.test-1`
   - **Forward Port:** `80`
   - Check **Cache Assets**, **Block Common Exploits**, and **Websockets Support**.
4. Switch to the **SSL** tab:
   - **SSL Certificate:** *Request a new SSL Certificate* (Let's Encrypt)
   - Check **Force SSL**
   - Check **HTTP/2 Support**
   - Check **I Agree to the Let's Encrypt Terms of Service**
5. Click **Save**.

---

## 6. Recommended Architecture for Lecturer E-Commerce

For an **E-Commerce platform for Lecturers** (selling digital courses, lecture notes, academic consultations, research papers, or workshops), the suggested structure is:

### Core Entities & Domain Models:
1. **User / Lecturer Profile**
   - Fields: Name, Email, Bio, Academic Title, Department / Faculty, Rating, Avatar.
2. **Products / Course Materials**
   - Types: Digital Download (PDF/EPUB slides), Video Course, Academic Webinar / Consultation Session.
   - Fields: Title, Slug, Description, Lecturer ID, Price, Discount Price, File Path / Access Link, Status (`draft`, `published`).
3. **Categories / Academic Disciplines**
   - E.g.: Computer Science, Economics, Engineering, Medicine, Humanities.
4. **Orders & Order Items**
   - Tracking purchase history, payment status (`pending`, `completed`, `refunded`), invoice number.
5. **Lecturer Payouts / Commission**
   - Splitting revenue between the platform and the lecturer.
6. **Reviews & Ratings**
   - Student feedback on lecturer materials.

### Recommended Next Packages:
- **Authentication & Dashboard:** `laravel/breeze` (Blade, Livewire, or Vue/React)
  ```bash
  ./vendor/bin/sail composer require laravel/breeze --dev
  ./vendor/bin/sail artisan breeze:install
  ```
- **Admin Panel for Lecturers:** [Filament PHP](https://filamentphp.com/) (Rapid, beautiful admin panel tailored for Laravel)
  ```bash
  ./vendor/bin/sail composer require filament/filament
  ./vendor/bin/sail artisan filament:install --panels
  ```
- **Role Management:** `spatie/laravel-permission` (Lecturer, Student, SuperAdmin)
- **File Storage:** Local private disk or S3/MinIO for secure PDF/resource downloads.

---

## 7. Daily Cheat Sheet

| Action | Command |
| :--- | :--- |
| Start Docker Stack | `./vendor/bin/sail up -d` |
| View Container Logs | `./vendor/bin/sail logs -f` |
| Execute Artisan Command | `./vendor/bin/sail artisan <command>` |
| Execute Composer Command | `./vendor/bin/sail composer <command>` |
| Run Database Migrations | `./vendor/bin/sail artisan migrate` |
| Rollback & Reseed DB | `./vendor/bin/sail artisan migrate:fresh --seed` |
| Enter Container Shell | `./vendor/bin/sail shell` |
| Enter Database CLI | `./vendor/bin/sail mysql` |
| Stop Docker Stack | `./vendor/bin/sail down` |
