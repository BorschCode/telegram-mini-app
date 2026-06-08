<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    private string $apiUrl;

    public function __construct(
        private readonly string $botToken,
    ) {
        $this->apiUrl = 'https://api.telegram.org/bot'.$this->botToken;
    }

    /**
     * Validates Telegram Mini App initData using HMAC-SHA256.
     *
     * @return array<string, mixed>|false
     */
    public function validateInitData(string $rawInitData): array|false
    {
        if (empty($rawInitData)) {
            return false;
        }

        $data = [];
        parse_str($rawInitData, $data);

        $hash = $data['hash'] ?? null;

        if (! $hash) {
            return false;
        }

        unset($data['hash']);
        ksort($data);

        $dataCheckString = implode("\n", array_map(
            fn (string $key, string $value): string => "{$key}={$value}",
            array_keys($data),
            array_values($data),
        ));

        $secretKey = hash_hmac('sha256', $this->botToken, 'WebAppData', true);
        $computedHash = hash_hmac('sha256', $dataCheckString, $secretKey);

        if (! hash_equals($computedHash, $hash)) {
            return false;
        }

        if (isset($data['user'])) {
            $decoded = json_decode($data['user'], true);
            $data['user'] = is_array($decoded) ? $decoded : null;
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $options
     * @return array<string, mixed>
     */
    public function sendMessage(int|string $chatId, string $text, array $options = []): array
    {
        return $this->apiCall('sendMessage', array_merge([
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ], $options));
    }

    /** @return array<string, mixed> */
    public function setWebhook(string $url, ?string $secretToken = null): array
    {
        $params = ['url' => $url];

        if ($secretToken) {
            $params['secret_token'] = $secretToken;
        }

        return $this->apiCall('setWebhook', $params);
    }

    /** @return array<string, mixed> */
    public function getWebhookInfo(): array
    {
        return $this->apiCall('getWebhookInfo', []);
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    private function apiCall(string $method, array $params): array
    {
        $response = Http::post("{$this->apiUrl}/{$method}", $params);

        if (! $response->successful()) {
            Log::error("Telegram API error [{$method}]", [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }

        return $response->json() ?? [];
    }
}
