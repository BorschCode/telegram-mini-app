<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TelegramAuthController extends Controller
{
    public function __construct(private readonly TelegramService $telegram) {}

    public function authenticate(Request $request): JsonResponse
    {
        $request->validate([
            'init_data' => ['required', 'string'],
        ]);

        $data = $this->telegram->validateInitData($request->string('init_data'));

        if ($data === false) {
            return response()->json([
                'valid' => false,
                'message' => 'Invalid initData signature.',
            ], 401);
        }

        $telegramUser = $data['user'] ?? null;
        $laravelUser = null;

        if ($telegramUser && isset($telegramUser['id'])) {
            $laravelUser = $this->findOrCreateUser($telegramUser);
        }

        return response()->json([
            'valid' => true,
            'telegram_user' => $telegramUser,
            'laravel_user_id' => $laravelUser?->id,
            'chat_type' => $data['chat_type'] ?? null,
            'auth_date' => isset($data['auth_date']) ? (int) $data['auth_date'] : null,
        ]);
    }

    /** @param array<string, mixed> $telegramUser */
    private function findOrCreateUser(array $telegramUser): User
    {
        $telegramId = (int) $telegramUser['id'];

        return User::firstOrCreate(
            ['telegram_id' => $telegramId],
            [
                'name' => trim(($telegramUser['first_name'] ?? '').' '.($telegramUser['last_name'] ?? '')),
                'email' => "telegram_{$telegramId}@telegram.local",
                'password' => Hash::make(Str::random(40)),
                'email_verified_at' => now(),
            ],
        );
    }
}
