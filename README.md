# Full Stack Developer Assessment: Uptime Monitor

Hi! Welcome to my submission for the Full Stack Developer Assessment. I have designed and built this Website Uptime Monitoring software using Laravel and Vue.js.

## 🚀 How I Approached the Requirements

I approached this project with a strong focus on clean code, scalability, and adherence to Laravel best practices. Here is a breakdown of how I implemented the core features:

- **Scalable Monitoring:** To ensure the app can support hundreds of clients simultaneously without crashing, I avoided checking websites synchronously. Instead, my scheduler runs a command every 15 minutes that dispatches individual **Queue Jobs** for each website. This allows the checks to be processed efficiently in the background (ready to be powered by Redis).
- **Strict Timeouts:** Inside the queue job, I used Laravel's HTTP Client with a strict 10-second timeout (`Http::timeout(10)->get()`). If a site takes longer than 10 seconds or returns a server error, I immediately flag it as down.
- **Email Alerts:** I created a custom `WebsiteDown` Mailable. I made sure to strictly follow the formatting rules for the subject line (`[website URL] is down!`) and the email body, and configured the sender to be `do-not-reply@example.com`.
- **Vue.js SPA Frontend:** For the dashboard, I built a Single Page Application using Vue 3. It dynamically updates the website lists based on the selected client without reloading the page. I also implemented the requested security dialog with the exact required text to warn users before they visit external links.
- **Automated Testing:** To validate the correctness of my implementation, I wrote Feature tests (`CheckWebsiteJobTest`). I mocked the HTTP responses and the Mail facade to prove the core logic works flawlessly in both "up" and "down" scenarios.

---

## 🛠️ Tech Stack Used
- **Backend:** Laravel 11.x (PHP), MySQL
- **Frontend:** Vue.js 3, Tailwind CSS
- **Background Processing:** Laravel Queue Worker & Scheduler

---

## ⚙️ How to Run My Code Locally

### 1. Installation & Database Setup
Please clone the repository and install the dependencies:
```bash
composer install
cp .env.example .env
php artisan key:generate
```

Make sure your database credentials in the `.env` file are correct, then run my migrations and seed the dummy data. (The seeder includes an intentionally failing URL to demonstrate the email alerts).
```bash
php artisan migrate:fresh --seed
```

### 2. Starting the Application
Because I used background queues for scalability, you will need to start three separate processes in your terminal to see the full functionality:

**Terminal 1: Start the Web Server**
```bash
php artisan serve
```
*You can now visit `http://localhost:8000` to view the Vue dashboard.*

**Terminal 2: Start the Queue Worker (Crucial)**
```bash
php artisan queue:work
```
*This is required to process the background HTTP pings and trigger the outgoing emails asynchronously.*

**Terminal 3: Start the Scheduler**
```bash
php artisan schedule:work
```
*This will trigger my automated monitoring checks every 15 minutes.*

*(**Demo Tip:** If you want to force a monitoring check immediately to test the emails without waiting 15 minutes, you can stop the scheduler and manually run `php artisan app:monitor-websites`)*

### 3. Running the Tests
```bash
php artisan test
```

Thank you for reviewing my assessment!
