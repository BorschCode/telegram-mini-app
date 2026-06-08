<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TelegramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    public function __construct(private readonly TelegramService $telegram) {}

    public function __invoke(Request $request): JsonResponse
    {
        $webhookSecret = config('telegram.webhook_secret');

        if ($webhookSecret && $request->header('X-Telegram-Bot-Api-Secret-Token') !== $webhookSecret) {
            return response()->json(['ok' => false, 'error' => 'Unauthorized'], 401);
        }

        $update = $request->json()->all();

        Log::channel('single')->info('Telegram update', ['update_id' => $update['update_id'] ?? null]);

        $message = $update['message'] ?? null;

        if ($message) {
            $this->handleMessage($message);
        }

        return response()->json(['ok' => true]);
    }

    /** @param array<string, mixed> $message */
    private function handleMessage(array $message): void
    {
        $chatId = $message['chat']['id'];
        $text = $message['text'] ?? '';
        $firstName = $message['from']['first_name'] ?? 'User';

        match (true) {
            str_starts_with($text, '/start') => $this->handleStart($chatId, $firstName),
            str_starts_with($text, '/help') => $this->handleHelp($chatId),
            default => null,
        };
    }

    private function handleStart(int|string $chatId, string $firstName): void
    {
        $appUrl = config('app.url');

        $text = "👋 Hello, <b>{$firstName}</b>!\n\n"
            ."This is the Telegram Mini App sandbox — an R&D project to explore the WebApp API.\n\n"
            .'Tap the button below to launch the Mini App:';

        $this->telegram->sendMessage($chatId, $text, [
            'reply_markup' => json_encode([
                'inline_keyboard' => [[
                    ['text' => '🚀 Open Mini App', 'web_app' => ['url' => "{$appUrl}/tg-mini-app/sandbox"]],
                ]],
            ]),
        ]);
    }

    private function handleHelp(int|string $chatId): void
    {
        $text = "<b>Available commands:</b>\n\n"
            .'/start — Launch the bot and open the Mini App\n'
            .'/help — Show this message';

        $this->telegram->sendMessage($chatId, $text);
    }
}
