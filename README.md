

### **Project Overview**

**telegram-mini-app** is a research and development sandbox built on **Laravel 11**. The primary goal of this project is to explore, benchmark, and document the architectural patterns of Telegram Mini Apps (TMAs). It serves as a hands-on guide to understanding how Web Apps launch, authenticate, and communicate with the Telegram client.

### **Core Objectives**

1. **The Vendor Approach:** Implementing high-level abstraction using the **Nutgram** framework (`SergiX44/Nutgram`) to handle bot commands, inline queries, and Mini App initialization smoothly.
2. **The Pure PHP Approach (Zero-Vendor):** Peeling back the layers to write raw PHP handlers using `cURL`, native global arrays (`$_POST`, `file_get_contents('php://input')`), and manual cryptographic verification.
3. **Security Testing:** Deep-diving into Telegram's `initData` validation using HMAC-SHA256 signatures to securely authorize frontend users without passwords.
4. **Interactive Sandbox:** A lightweight frontend (HTML/JS) inside Laravel Blade to test Telegram WebApp JS SDK features (Haptic Feedback, MainButton, CloudStorage, Biometric Manager).

---

# 📁 Part 2: The `README.md` File

Below is the complete Markdown text for your repository. You can copy and paste this directly into your `README.md` file.

```markdown
# Telegram Mini App Exploration Sandbox (Laravel)

An R&D Laravel project designed to dissect, test, and understand how **Telegram Mini Apps (TMA)** operate. This repository acts as a comparative guide between utilizing modern **vendor packages** and writing **pure, low-level PHP** from scratch.

---

## 🚀 Purpose of the Project

The goal of this project is to demystify the mechanics behind Telegram Mini Apps. It answers two fundamental engineering questions:
1. How do production-ready vendor libraries abstract Telegram's Bot API?
2. How does the underlying protocol actually work when using nothing but vanilla PHP?

---

## 🛠 Project Architecture & Approaches

### 1. The Vendor Approach (`/app/Http/Controllers/Api/VendorBotController.php`)
Uses **Nutgram** (`sergix44/nutgram`), the premier Laravel-friendly Telegram framework.
* **Benefits:** Automatic Dependency Injection, built-in validation, structured Handlers/Middlewares, and fluent Mini App schema parsing.
* **Tested Features:** Long-polling via Supervisor, Webhook setup, and standard stateful conversations.

### 2. The Pure PHP Approach (`/app/Http/Controllers/Api/PureBotController.php`)
Written with zero external dependencies, utilizing native PHP primitives.
* **Data Ingestion:** Reading raw JSON payloads via `file_get_contents('php://input')`.
* **API Delivery:** Direct API network dispatches using native PHP `curl_*` functions.
* **Why do this?** To visually trace the HTTP lifecycles, headers, and payloads rawly hitting our server from Telegram.

### 3. Pure PHP `initData` Cryptographic Validation
One of the most critical aspects of Mini Apps is verifying that the user data sent by the frontend hasn't been spoofed. The project contains a native PHP implementation of Telegram's security handshake:
```php
// Conceptual low-level verification happening inside the Pure PHP router
$dataCheckString = "auth_date=...\nuser=..."; 
$secretKey = hash_hmac('sha256', env('TELEGRAM_BOT_TOKEN'), 'WebAppData', true);
$hash = hash_hmac('sha256', $dataCheckString, $secretKey);

if (hash_equals($hash, $receivedHash)) {
    // User is genuinely authenticated by Telegram!
}

```

---

## 📦 Features Included

* [x] **Dual-Bot Core:** Toggleable endpoints for Vendor-driven or Pure PHP-driven webhooks.
* [x] **Mini App Client Simulator:** A built-in Laravel Blade route (`/tg-mini-app/sandbox`) loaded with the official Telegram WebApp JS SDK.
* [x] **Secure Authentication Bridge:** Routes to validate hashes and auto-log users into Laravel sessions using their Telegram credentials.
* [x] **Supervisor Monitor:** Pre-configured config files to keep the bot listener alive 24/7.

---

## 🔧 Installation & Setup

### 1. Clone & Dependencies

```bash
git clone [https://github.com/your-username/telegram-mini-app.git](https://github.com/your-username/telegram-mini-app.git)
cd telegram-mini-app
composer install
npm install && npm run dev

```

### 2. Environment Configuration

Copy the `.env.example` file and fill in your Telegram Bot credentials:

```env
TELEGRAM_BOT_TOKEN=1234567890:ABCdefGhIJKlmNoPQRsTUVwXyZ
TELEGRAM_BOT_NAME=MyMiniAppTestBot

```

### 3. Expose Your Local Server (Crucial!)

Telegram requires an **HTTPS URL** to send Webhooks and render Mini Apps. Use Ngrok, LocalTunnel, or Laravel Herd Pro:

```bash
ngrok http 8000

```

Copy your secure URL (e.g., `https://a1b2-c3d4.ngrok-free.app`).

### 4. Register the Webhook

* **For Vendor (Nutgram):** `php artisan nutgram:hook:set https://your-domain.com/api/bot/vendor`
* **For Pure PHP:** Make a manual POST request or access an initialization route pointing to `https://your-domain.com/api/bot/pure`

---

## 🧪 Testing the Approaches

This project exposes the following local endpoints to easily inspect network logs using tools like **Postman** or **Telescope**:

| Endpoint | Method | Handling Method | Description |
| --- | --- | --- | --- |
| `/api/bot/vendor` | `POST` | **Nutgram Package** | Telegram webhook target handled by vendor framework. |
| `/api/bot/pure` | `POST` | **Pure PHP Core** | Telegram webhook target processed via raw PHP streams. |
| `/api/auth/validate-pure` | `POST` | **Pure PHP Utility** | Validates the Mini App `initData` string using raw native crypto operations. |
| `/tg-mini-app/sandbox` | `GET` | **Blade / Vanilla JS** | Visual UI page to load inside Telegram to test visual actions. |

---

## 📈 How to Launch the Mini App inside Telegram

1. Open **@BotFather** in Telegram.
2. Select your bot and click **/newapp**.
3. Follow the prompts, and when asked for the **URL**, paste your Ngrok/Herd HTTPS link pointing to the sandbox route:
`https://YOUR_SUBDOMAIN.ngrok-free.app/tg-mini-app/sandbox`
4. Open the created link inside your Telegram client on mobile or desktop and watch the logs fly!

```

---

### 💡 Pro-Tip for your Implementation:
When testing your **Pure PHP** approach vs the **Vendor** approach, use Laravel's built-in `Log` facade (`Log::info(file_get_contents('php://input'));`) inside your raw routes. This will print the raw incoming Telegram JSON packets directly into your `storage/logs/laravel.log`, making it incredibly easy to learn exactly what parameters Telegram sends when a user opens or interacts with your Mini App!