<?php

declare(strict_types=1);

// Connects the owner's chat: prints a one-time code and waits until somebody sends it to the bot.

use Archive\App;
use Archive\MessageNotSent;
use Archive\Settings;
use Archive\Telegram;

require dirname(__DIR__) . '/vendor/autoload.php';

$token = getenv('TELEGRAM_BOT_TOKEN') ?: '';
if ($token === '') {
    exit("Put the token in .env, line TELEGRAM_BOT_TOKEN=, then run bin/app up\n");
}
$telegram = new Telegram($token);

try {
    $bot = $telegram->call('getMe');
    $name = is_string($bot['username'] ?? null) ? $bot['username'] : '';
    $code = (string) random_int(100_000, 999_999);
    echo "Open https://t.me/{$name}, press Start and send the bot this code: {$code}\nWaiting for 5 minutes...\n";

    $offset = 0;
    $stopAt = time() + 300;
    while (time() < $stopAt) {
        $updates = $telegram->call('getUpdates', ['offset' => $offset, 'timeout' => 10, 'allowed_updates' => ['message']]);
        /** @var array{update_id: int, message?: array{text?: string, chat: array{id: int}}} $update */
        foreach ($updates as $update) {
            $offset = $update['update_id'] + 1;
            if (trim($update['message']['text'] ?? '') !== $code) {
                continue;
            }
            $chat = (string) ($update['message']['chat']['id'] ?? '');
            App::boot()->settings->set(Settings::OWNER_CHAT, $chat);
            $telegram->call('getUpdates', ['offset' => $offset]);
            $telegram->send($chat, "Готово. Сюди приходитимуть нові бронювання.");
            exit("The chat is connected.\n");
        }
    }
} catch (MessageNotSent $error) {
    exit("{$error->getMessage()}\n");
}
echo "The code did not arrive. Run the command again.\n";
exit(1);
