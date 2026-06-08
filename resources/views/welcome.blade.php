<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Telegram Mini App Sandbox</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { tg: '#2AABEE', 'tg-dark': '#1A8EC9' }
                }
            }
        }
    </script>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif; }
        .step-line::before {
            content: '';
            position: absolute;
            left: 1.125rem;
            top: 2.5rem;
            bottom: -0.5rem;
            width: 2px;
            background: #e5e7eb;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    <div class="min-h-screen">

        {{-- Header --}}
        <header class="border-b border-gray-200 bg-white">
            <div class="mx-auto max-w-4xl px-6 py-5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-tg text-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.447 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.12l-6.871 4.326-2.962-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.131.833.941z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-gray-900 leading-none">Telegram Mini App</h1>
                            <p class="text-xs text-gray-500 mt-0.5">R&D Sandbox · Laravel 13 + Inertia + React</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Running</span>
                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-tg">{{ app()->environment() }}</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-4xl px-6 py-10 space-y-10">

            {{-- Hero --}}
            <section>
                <h2 class="text-2xl font-bold text-gray-900">Pure PHP · Zero Vendor Lock-in</h2>
                <p class="mt-2 text-gray-600 max-w-2xl">
                    An R&D sandbox to dissect Telegram Mini Apps at the protocol level — raw HMAC-SHA256
                    <code class="rounded bg-gray-100 px-1.5 py-0.5 text-sm font-mono">initData</code> validation,
                    zero-dependency webhook handling, and a live React sandbox page inside Telegram.
                </p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="/tg-mini-app/sandbox"
                       class="inline-flex items-center gap-2 rounded-xl bg-tg px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-tg-dark transition-colors">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.447 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.12l-6.871 4.326-2.962-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.131.833.941z"/>
                        </svg>
                        Open Sandbox
                    </a>
                    <a href="/login"
                       class="inline-flex items-center gap-2 rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                        Sign in
                    </a>
                </div>
            </section>

            {{-- What's built --}}
            <section>
                <h3 class="text-base font-semibold text-gray-900 mb-4">What's built</h3>
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach([
                        ['🔐', 'initData HMAC-SHA256', 'Pure PHP validation — no Nutgram, no SDK wrapper. Constant-time hash_equals comparison.'],
                        ['🤖', 'Webhook handler', 'Zero-dependency JSON receiver. /start sends an inline Mini App button. All updates logged.'],
                        ['📱', 'React sandbox page', '/tg-mini-app/sandbox — Info, Actions & Debug tabs. Tests every WebApp SDK feature.'],
                        ['🔑', 'Auth bridge', 'POST /api/telegram/auth validates initData server-side and firstOrCreate a Laravel user.'],
                    ] as [$icon, $title, $desc])
                    <div class="rounded-xl border border-gray-200 bg-white p-4">
                        <div class="flex items-start gap-3">
                            <span class="text-xl">{{ $icon }}</span>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $title }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $desc }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>

            {{-- Quick Start --}}
            <section>
                <h3 class="text-base font-semibold text-gray-900 mb-5">Quick start</h3>
                <ol class="space-y-6">

                    @php
                    $steps = [
                        [
                            'n' => '1',
                            'title' => 'Fill in your bot token',
                            'done' => !empty(config('telegram.bot_token')),
                            'code' => 'TELEGRAM_BOT_TOKEN=1234567890:ABCdefGhIJKlmNoPQRsTUVwXyZ
TELEGRAM_BOT_NAME=your_bot_username
TELEGRAM_WEBHOOK_SECRET=any_secret_string',
                            'note' => 'Get your token from @BotFather → /newbot',
                        ],
                        [
                            'n' => '2',
                            'title' => 'Start Docker and run migrations',
                            'done' => false,
                            'code' => 'vendor/bin/sail up -d
vendor/bin/sail artisan migrate',
                            'note' => 'Creates the users table with telegram_id column.',
                        ],
                        [
                            'n' => '3',
                            'title' => 'Expose your local server with ngrok',
                            'done' => false,
                            'code' => 'ngrok http ' . parse_url(config('app.url'), PHP_URL_PORT ?? 8024),
                            'note' => 'Copy the HTTPS URL — e.g. https://a1b2-c3d4.ngrok-free.app',
                        ],
                        [
                            'n' => '4',
                            'title' => 'Update APP_URL and register the webhook',
                            'done' => false,
                            'code' => '# In .env
APP_URL=https://a1b2-c3d4.ngrok-free.app

# Then:
vendor/bin/sail artisan config:clear
vendor/bin/sail artisan tinker --execute \'
app(\App\Services\TelegramService::class)
    ->setWebhook(
        "https://a1b2-c3d4.ngrok-free.app/api/telegram/webhook",
        config("telegram.webhook_secret")
    );
\'',
                            'note' => 'Replace the ngrok URL with your actual tunnel address.',
                        ],
                        [
                            'n' => '5',
                            'title' => 'Register the Mini App in @BotFather',
                            'done' => false,
                            'code' => '@BotFather → /newapp → select your bot
Web App URL: https://a1b2-c3d4.ngrok-free.app/tg-mini-app/sandbox',
                            'note' => 'BotFather gives you a t.me/your_bot/app_name link to share.',
                        ],
                    ];
                    @endphp

                    @foreach($steps as $i => $step)
                    <li class="relative flex gap-4 {{ $i < count($steps) - 1 ? 'step-line' : '' }}">
                        <div class="relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border-2 text-sm font-bold
                            {{ $step['done'] ? 'border-green-500 bg-green-500 text-white' : 'border-gray-300 bg-white text-gray-500' }}">
                            @if($step['done'])
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else
                                {{ $step['n'] }}
                            @endif
                        </div>
                        <div class="flex-1 pb-2">
                            <div class="flex items-center gap-2 mb-2">
                                <p class="text-sm font-semibold text-gray-900">{{ $step['title'] }}</p>
                                @if($step['done'])
                                    <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">done</span>
                                @endif
                            </div>
                            <pre class="rounded-lg bg-gray-900 px-4 py-3 text-xs text-gray-100 overflow-x-auto leading-relaxed font-mono">{{ $step['code'] }}</pre>
                            @if($step['note'])
                                <p class="mt-1.5 text-xs text-gray-500">{{ $step['note'] }}</p>
                            @endif
                        </div>
                    </li>
                    @endforeach
                </ol>
            </section>

            {{-- Routes --}}
            <section>
                <h3 class="text-base font-semibold text-gray-900 mb-3">Routes</h3>
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50">
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Method</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Path</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Description</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach([
                                ['GET', '/', 'This page', 'gray'],
                                ['GET', '/tg-mini-app/sandbox', 'Mini App sandbox (Inertia React)', 'blue'],
                                ['POST', '/api/telegram/webhook', 'Telegram webhook receiver', 'yellow'],
                                ['POST', '/api/telegram/auth', 'initData validation + user bridge', 'yellow'],
                                ['GET', '/login', 'Laravel auth — login', 'purple'],
                                ['GET', '/register', 'Laravel auth — register', 'purple'],
                                ['GET', '/dashboard', 'Authenticated dashboard', 'purple'],
                            ] as [$method, $path, $desc, $color])
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3">
                                    <span class="rounded px-1.5 py-0.5 text-xs font-mono font-bold
                                        {{ $method === 'GET' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                                        {{ $method }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <code class="text-xs font-mono text-gray-800">{{ $path }}</code>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600">{{ $desc }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- initData explanation --}}
            <section>
                <h3 class="text-base font-semibold text-gray-900 mb-3">How <code class="text-sm font-mono text-tg">initData</code> validation works</h3>
                <div class="rounded-xl border border-gray-200 bg-white p-5 space-y-3">
                    <p class="text-sm text-gray-600">
                        When a user opens your Mini App, Telegram injects a signed
                        <code class="rounded bg-gray-100 px-1.5 py-0.5 text-xs font-mono">initData</code>
                        string into <code class="rounded bg-gray-100 px-1.5 py-0.5 text-xs font-mono">window.Telegram.WebApp.initData</code>.
                        The server validates it before trusting any user identity claim.
                    </p>
                    <pre class="rounded-lg bg-gray-900 px-4 py-3 text-xs text-gray-100 overflow-x-auto leading-relaxed font-mono">// 1. Sort all fields (excluding hash) alphabetically
// 2. Join as "key=value\nkey=value"
// 3. Derive secret: HMAC-SHA256("WebAppData", bot_token)  ← message & key are swapped
// 4. Compute hash: HMAC-SHA256(data_check_string, secret)
// 5. Compare with hash_equals() — constant-time, no timing attacks

$secretKey = hash_hmac('sha256', $botToken, 'WebAppData', true);
$computed  = hash_hmac('sha256', $dataCheckString, $secretKey);
hash_equals($computed, $receivedHash); // → true = genuine Telegram user</pre>
                    <p class="text-xs text-gray-500">
                        The swap — <code class="font-mono">'WebAppData'</code> as message, <code class="font-mono">$botToken</code> as key — is
                        required by Telegram's spec. Reversing them is the most common implementation mistake.
                    </p>
                </div>
            </section>

            {{-- Run tests --}}
            <section>
                <h3 class="text-base font-semibold text-gray-900 mb-3">Run tests</h3>
                <pre class="rounded-xl bg-gray-900 px-4 py-3 text-xs text-gray-100 font-mono leading-relaxed">vendor/bin/sail artisan test --compact --filter=TelegramAuthTest

# Covers: missing init_data (422), tampered hash (401),
#         valid initData (200), firstOrCreate user, idempotent re-auth</pre>
            </section>

        </main>

        {{-- Footer --}}
        <footer class="border-t border-gray-200 mt-10">
            <div class="mx-auto max-w-4xl px-6 py-5 flex items-center justify-between">
                <p class="text-xs text-gray-400">Laravel {{ app()->version() }} · PHP {{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}</p>
                <div class="flex items-center gap-4 text-xs text-gray-400">
                    <span>DB: <strong class="text-gray-600">{{ config('database.default') }}</strong></span>
                    <span>Session: <strong class="text-gray-600">{{ config('session.driver') }}</strong></span>
                    <span>Env: <strong class="text-gray-600">{{ app()->environment() }}</strong></span>
                </div>
            </div>
        </footer>

    </div>

</body>
</html>
