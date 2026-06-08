<?php

return [
    'bot_token' => env('TELEGRAM_BOT_TOKEN'),
    'bot_name' => env('TELEGRAM_BOT_NAME', 'MyBot'),
    'webhook_secret' => env('TELEGRAM_WEBHOOK_SECRET'),
    'api_url' => 'https://api.telegram.org/bot',
];
