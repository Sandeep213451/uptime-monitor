# Website Uptime Monitoring Software

A full-stack Laravel & Vue.js application designed to monitor the uptime of registered client websites. It runs automated background checks every 15 minutes and sends email alerts when a website is unreachable or returns an error. Built as part of a Full Stack Developer Assessment.

## Features
- **Automated Monitoring:** Uses Laravel's Task Scheduler and Queues to perform HTTP checks efficiently in the background.
- **Downtime Alerts:** Sends formatted email notifications to clients if a website times out (>10s) or returns an HTTP error.
- **Vue.js Dashboard:** A responsive Single Page Application (SPA) displaying clients and their associated websites dynamically.
- **Security Intercept:** Custom Vue dialog intercepting external links to warn users before leaving the platform.
- **Scalable Architecture:** Job dispatching ensures the main thread isn't blocked, ready to scale with Redis for hundreds of clients.

## Tech Stack
- **Backend:** Laravel (PHP), MySQL
- **Frontend:** Vue.js 3 (CDN for MVP), Tailwind CSS
- **Queues:** Laravel Queue Worker

## Setup Instructions

### 1. Requirements
- PHP >= 8.2
- Composer
- MySQL/MariaDB

### 2. Installation
```bash
git clone <repository-url>
cd uptime-monitor
composer install
cp .env.example .env
php artisan key:generate
```

### 3. Database & Seeding
Ensure your `DB_*` credentials in `.env` are correct. The seeder will automatically insert dummy clients and test URLs (including an intentionally failing URL to test the email system).
```bash
php artisan migrate:fresh --seed
```

### 4. Running the Application Locally
To fully test the application, you must run the following commands in **separate terminal windows**:

**1. Start the Web Server:**
```bash
php artisan serve
```
*Visit `http://localhost:8000` to view the Vue dashboard.*

**2. Start the Queue Worker (Required):**
```bash
php artisan queue:work
```
*This handles the background HTTP pings and outgoing emails asynchronously.*

**3. Start the Scheduler:**
```bash
php artisan schedule:work
```
*This triggers the monitoring checks every 15 minutes.*

*(**Demo Tip:** To force a check immediately without waiting, you can manually run `php artisan app:monitor-websites`)*

## Testing
Integration tests are included to validate the core business logic (mocking HTTP timeouts and asserting Email Mailables).
```bash
php artisan test
```
