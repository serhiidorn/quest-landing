<?php

declare(strict_types=1);

// Sends booking messages to the owner. Runs as a separate process, so a slow Telegram never slows the visitor down.

use Archive\App;
use Archive\Settings;
use Archive\Telegram;

require dirname(__DIR__) . '/vendor/autoload.php';

$app = App::boot();
$token = getenv('TELEGRAM_BOT_TOKEN') ?: '';
if ($token === '') {
    fwrite(STDERR, "TELEGRAM_BOT_TOKEN is empty: bookings are saved, messages wait.\n");
}
$queue = $app->notifications(new Telegram($token));

// Restarted by Docker once an hour, which picks up new code and frees memory.
$stopAt = time() + 3600;
while (time() < $stopAt) {
    $chat = $app->settings->get(Settings::OWNER_CHAT);
    if ($token !== '' && $chat !== null) {
        $queue->deliver($chat, new DateTimeImmutable());
    }
    sleep(2);
}
