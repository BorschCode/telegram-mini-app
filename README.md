# Telegram Mini App — R&D Sandbox (Laravel)

[![Telegram](https://img.shields.io/badge/Telegram-WebApp_API-2AABEE?logo=telegram&logoColor=white)](https://core.telegram.org/bots/webapps)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-red?logo=laravel&logoColor=white)](https://laravel.com)
[![React](https://img.shields.io/badge/React-19-61DAFB?logo=react&logoColor=black)](https://react.dev)
[![Inertia](https://img.shields.io/badge/Inertia.js-3.x-6C63FF?logo=inertia&logoColor=white)](https://inertiajs.com)
[![Docker](https://img.shields.io/badge/Docker-ready-2496ED?logo=docker&logoColor=white)](https://www.docker.com)
[![PHP](https://img.shields.io/badge/PHP-8.5-blue?logo=php&logoColor=white)](https://php.net)
[![Tests](https://img.shields.io/badge/Tests-Pest_4-green?logo=php&logoColor=white)](https://pestphp.com)

Powered by **Laravel 13**, **Inertia.js 3**, **React 19**, **TailwindCSS 4**, **PostgreSQL**, **Laravel Sail**

---

## Overview

An R&D sandbox to dissect, test, and deeply understand how **Telegram Mini Apps** work at the protocol level. The project deliberately avoids third-party Telegram packages (no Nutgram, no SDK wrappers) in favor of raw PHP — so every HTTP exchange, HMAC handshake, and WebApp lifecycle event is visible and traceable.

### What this answers

- How does Telegram's `initData` HMAC-SHA256 security handshake actually work?
- What raw JSON does Telegram send to a webhook endpoint?
- How do you bridge a Telegram user identity into a Laravel session?
- What can the Telegram WebApp JavaScript SDK actually do?

### Key highlights

- 🔐 **Pure PHP `initData` validation** — no third-party crypto helpers, raw `hash_hmac` implementation
- 🤖 **Zero-dependency webhook handler** — reads `json()` directly, no framework adapter
- 📱 **React Mini App sandbox** — runs inside Telegram, adapts to its light/dark theme automatically
- 🧪 **Three tabs: Info / Actions / Debug** — test every WebApp SDK feature from one screen
- 🔑 **Telegram → Laravel auth bridge** — validates initData on the server, `firstOrCreate` user
- 🐳 **Fully Dockerized** — Laravel Sail, PostgreSQL, zero local PHP/Node required

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 13 |
| Frontend | React 19 + Inertia.js 3 |
| Styling | TailwindCSS 4 |
| Language | PHP 8.5 |
| Database | PostgreSQL 17 |
| Container | Laravel Sail (Docker) |
| Testing | Pest 4 |
| Build | Vite 8 |

---

## Features

### Bot & Webhook
- ✅ `/start` command opens the Mini App via an inline button
- ✅ `/help` command
- ✅ Webhook secret token validation (`X-Telegram-Bot-Api-Secret-Token` header)
- ✅ Raw JSON update parsing — no framework abstraction
- ✅ Full request logged to `storage/logs/laravel.log` for inspection

### Telegram Mini App (React)
- ✅ **Info tab** — WebApp version, platform, viewport, Telegram user card, server auth result
- ✅ **Actions tab** — live test of `showAlert`, `showConfirm`, `showPopup`, MainButton, haptic feedback (impact + notification types), `expand()`, `close()`
- ✅ **Debug tab** — event log, raw `initData` string (tap to copy), `initDataUnsafe` JSON dump, theme params
- ✅ Auto light/dark theme via `tg.colorScheme`
- ✅ Calls `tg.ready()` and `tg.expand()` on mount

### Authentication Bridge
- ✅ `POST /api/telegram/auth` — server-side HMAC-SHA256 validation of `initData`
- ✅ Auto `firstOrCreate` Laravel user from Telegram ID
- ✅ Returns validated user payload + Laravel user ID

### Security
- ✅ `initData` HMAC uses `hash_equals` (constant-time comparison, prevents timing attacks)
- ✅ Webhook protected by optional `X-Telegram-Bot-Api-Secret-Token`
- ✅ API routes use Laravel's `api` middleware group (no CSRF surface on public endpoints)

---

## Project Structure

```
app/
├── Http/Controllers/Api/
│   ├── TelegramWebhookController.php   # Pure PHP webhook handler
│   └── TelegramAuthController.php      # initData validation + user bridge
├── Services/
│   └── TelegramService.php             # validateInitData, sendMessage, setWebhook
└── Models/
    └── User.php                        # +telegram_id column

config/
└── telegram.php                        # bot_token, bot_name, webhook_secret

routes/
├── web.php                             # GET /tg-mini-app/sandbox (Inertia)
└── api.php                             # POST /api/telegram/webhook + /auth

resources/js/
├── pages/telegram/
│   └── sandbox.tsx                     # Mini App — 3 tabs, full SDK test suite
├── hooks/
│   └── use-telegram-webapp.ts          # ready(), expand(), exposes user/initData
└── types/
    └── telegram.d.ts                   # Full TypeScript types for window.Telegram.WebApp

database/migrations/
└── ..._add_telegram_id_to_users_table  # nullable, unique bigint

tests/Feature/
└── TelegramAuthTest.php                # 5 tests covering auth & HMAC validation
```

---

## Installation

### Prerequisites

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) running
- [ngrok](https://ngrok.com/download) installed (for webhook + Mini App)
- A Telegram bot created via [@BotFather](https://t.me/BotFather)

### 1. Clone & install

```bash
git clone https://github.com/your-username/telegram-mini-app.git
cd telegram-mini-app

cp .env.example .env
composer install
```

### 2. Configure environment

Open `.env` and fill in the Telegram credentials:

```env
TELEGRAM_BOT_TOKEN=1234567890:ABCdefGhIJKlmNoPQRsTUVwXyZ
TELEGRAM_BOT_NAME=your_bot_username
TELEGRAM_WEBHOOK_SECRET=your_secret_string   # optional but recommended
```

> Get your token from [@BotFather](https://t.me/BotFather) → `/newbot` → copy the token.

### 3. Start Docker + migrate

```bash
vendor/bin/sail up -d
vendor/bin/sail artisan migrate
vendor/bin/sail npm run build
```

### 4. Verify it's running

```bash
vendor/bin/sail artisan route:list --path=telegram
```

Expected output:
```
POST  api/telegram/webhook   telegram.webhook
POST  api/telegram/auth      telegram.auth
GET   tg-mini-app/sandbox    telegram.sandbox
```

---

## Exposing Locally with ngrok

Telegram requires an **HTTPS URL** for both webhooks and Mini Apps. ngrok creates a secure tunnel to your local server.

### Step 1 — Start the tunnel

```bash
ngrok http 8024
```

Copy the HTTPS URL from ngrok output:
```
Forwarding   https://a1b2-c3d4.ngrok-free.app -> http://localhost:8024
```

### Step 2 — Update APP_URL

In `.env`:
```env
APP_URL=https://a1b2-c3d4.ngrok-free.app
```

Then clear config cache:
```bash
vendor/bin/sail artisan config:clear
```

### Step 3 — Register the webhook

```bash
vendor/bin/sail artisan tinker --execute '
app(\App\Services\TelegramService::class)
    ->setWebhook(
        "https://a1b2-c3d4.ngrok-free.app/api/telegram/webhook",
        config("telegram.webhook_secret")
    );
'
```

Verify it was set:
```bash
vendor/bin/sail artisan tinker --execute '
print_r(app(\App\Services\TelegramService::class)->getWebhookInfo());
'
```

### Step 4 — Register the Mini App in BotFather

1. Open [@BotFather](https://t.me/BotFather) in Telegram
2. Send `/newapp` (or `/myapps` to edit an existing bot)
3. Select your bot
4. Follow the prompts and set the **Web App URL** to:
   ```
   https://a1b2-c3d4.ngrok-free.app/tg-mini-app/sandbox
   ```
5. BotFather will give you a direct link like `https://t.me/your_bot/sandbox`

### Step 5 — Test

Send `/start` to your bot → tap **Open Mini App** → the sandbox loads inside Telegram with your user data, three tabs, and all SDK test buttons live.

---

## API Reference

### Endpoints

| Method | Path | Auth | Description |
|---|---|---|---|
| `GET` | `/tg-mini-app/sandbox` | — | Mini App sandbox (Inertia React page) |
| `POST` | `/api/telegram/webhook` | Webhook secret header | Receives Telegram updates |
| `POST` | `/api/telegram/auth` | — | Validates `initData`, returns user |

### `POST /api/telegram/auth`

**Request body:**
```json
{
    "init_data": "auth_date=1234567890&user=%7B%22id%22%3A12345%7D&hash=abc123..."
}
```

**Success response `200`:**
```json
{
    "valid": true,
    "telegram_user": {
        "id": 12345678,
        "first_name": "John",
        "last_name": "Doe",
        "username": "johndoe",
        "language_code": "en",
        "is_premium": false
    },
    "laravel_user_id": 1,
    "chat_type": "sender",
    "auth_date": 1234567890
}
```

**Failure response `401`:**
```json
{
    "valid": false,
    "message": "Invalid initData signature."
}
```

### Bot commands

| Command | Response |
|---|---|
| `/start` | Welcome message with **Open Mini App** inline button |
| `/help` | List of available commands |

---

## How `initData` Validation Works

When a user opens your Mini App, Telegram injects a signed `initData` string into `window.Telegram.WebApp.initData`. The signature guarantees the data hasn't been tampered with.

**The validation algorithm (inside `TelegramService::validateInitData`):**

```
1. Parse initData query string → extract `hash`, remove it from the data
2. Sort remaining fields alphabetically by key
3. Build data-check string: join sorted fields as "key=value" separated by "\n"
4. Derive secret key: HMAC-SHA256("WebAppData", bot_token)  ← note: key and data are swapped vs usual
5. Compute hash: HMAC-SHA256(data_check_string, secret_key)
6. Compare with hash_equals() ← constant-time, prevents timing attacks
```

```php
$secretKey = hash_hmac('sha256', $this->botToken, 'WebAppData', true);
$computedHash = hash_hmac('sha256', $dataCheckString, $secretKey);

if (! hash_equals($computedHash, $hash)) {
    return false;  // tampered or from a different bot
}
```

> The swap — using `'WebAppData'` as the **message** and `$botToken` as the **key** — is intentional and required by Telegram's spec. A common mistake is reversing these.

---

## Running Tests

```bash
vendor/bin/sail artisan test --compact --filter=TelegramAuthTest
```

The test suite covers:
- Missing `init_data` → 422
- Tampered hash → 401
- Valid initData → 200 with user payload
- First auth → creates Laravel user in DB
- Repeat auth → returns same user ID (no duplicates)

---

## Debugging

**Watch incoming webhook payloads in real-time:**
```bash
vendor/bin/sail artisan pail
```

Every `POST /api/telegram/webhook` call logs the full update object. You can also send a test payload manually:

```bash
curl -s -X POST https://a1b2-c3d4.ngrok-free.app/api/telegram/webhook \
  -H "Content-Type: application/json" \
  -d '{"update_id":1,"message":{"chat":{"id":123},"text":"/start","from":{"first_name":"Test"}}}'
```

**Check the sandbox page locally (without Telegram):**

Open `http://localhost:8024/tg-mini-app/sandbox` in a browser. The page will load with all three tabs visible — `window.Telegram.WebApp` won't be available so the Debug tab will show "Not in Telegram", but the UI and layout are fully inspectable.

---

## Troubleshooting

| Problem | Fix |
|---|---|
| Webhook returns 401 | Check `TELEGRAM_WEBHOOK_SECRET` matches what was passed to `setWebhook()` |
| Mini App shows blank page | Run `vendor/bin/sail npm run build` after any frontend changes |
| `initData` validation fails in tests | The test overrides `telegram.bot_token` config — call `app()->forgetInstance(TelegramService::class)` after `config()` to force re-binding |
| ngrok URL changes on restart | Re-run Step 2–3 with the new URL; ngrok free tier randomizes the subdomain each restart |
| `APP_URL` still shows `localhost` | Run `vendor/bin/sail artisan config:clear` after editing `.env` |

---

## License

MIT
