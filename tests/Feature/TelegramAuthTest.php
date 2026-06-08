<?php

use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeInitData(string $botToken, array $fields): string
{
    ksort($fields);
    $dataCheckString = implode("\n", array_map(
        fn ($k, $v) => "{$k}={$v}",
        array_keys($fields),
        array_values($fields),
    ));

    $secretKey = hash_hmac('sha256', $botToken, 'WebAppData', true);
    $hash = hash_hmac('sha256', $dataCheckString, $secretKey);

    return http_build_query([...$fields, 'hash' => $hash]);
}

it('returns 422 when init_data is missing', function () {
    $this->postJson('/api/telegram/auth')
        ->assertUnprocessable();
});

it('returns 401 for tampered initData', function () {
    $this->postJson('/api/telegram/auth', ['init_data' => 'hash=deadbeef&auth_date=1234567890'])
        ->assertUnauthorized()
        ->assertJson(['valid' => false]);
});

it('validates correct initData and returns user data', function () {
    $botToken = 'test-bot-token-12345';
    config(['telegram.bot_token' => $botToken]);
    app()->forgetInstance(TelegramService::class);

    $user = ['id' => 12345678, 'first_name' => 'Test', 'last_name' => 'User', 'username' => 'testuser'];
    $fields = [
        'auth_date' => (string) time(),
        'user' => json_encode($user),
    ];

    $initData = makeInitData($botToken, $fields);

    $this->postJson('/api/telegram/auth', ['init_data' => $initData])
        ->assertOk()
        ->assertJson(['valid' => true])
        ->assertJsonPath('telegram_user.id', 12345678)
        ->assertJsonPath('telegram_user.username', 'testuser');
});

it('creates a Laravel user on first Telegram auth', function () {
    $botToken = 'test-bot-token-12345';
    config(['telegram.bot_token' => $botToken]);
    app()->forgetInstance(TelegramService::class);

    $fields = [
        'auth_date' => (string) time(),
        'user' => json_encode(['id' => 99887766, 'first_name' => 'New', 'last_name' => 'User']),
    ];

    $initData = makeInitData($botToken, $fields);

    $this->postJson('/api/telegram/auth', ['init_data' => $initData])
        ->assertOk()
        ->assertJsonStructure(['laravel_user_id']);

    $this->assertDatabaseHas('users', [
        'telegram_id' => 99887766,
        'email' => 'telegram_99887766@telegram.local',
    ]);
});

it('returns the same Laravel user on repeated Telegram auth', function () {
    $botToken = 'test-bot-token-12345';
    config(['telegram.bot_token' => $botToken]);
    app()->forgetInstance(TelegramService::class);

    $fields = [
        'auth_date' => (string) time(),
        'user' => json_encode(['id' => 11223344, 'first_name' => 'Repeat', 'last_name' => 'User']),
    ];

    $initData = makeInitData($botToken, $fields);

    $firstId = $this->postJson('/api/telegram/auth', ['init_data' => $initData])
        ->assertOk()
        ->json('laravel_user_id');

    config(['telegram.bot_token' => $botToken]);
    app()->forgetInstance(TelegramService::class);

    $secondId = $this->postJson('/api/telegram/auth', ['init_data' => $initData])
        ->assertOk()
        ->json('laravel_user_id');

    expect($firstId)->toBe($secondId);
    expect(User::where('telegram_id', 11223344)->count())->toBe(1);
});
