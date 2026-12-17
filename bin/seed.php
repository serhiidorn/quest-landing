<?php

declare(strict_types=1);

// Demo data: deletes all bookings and fills part of the calendar. The owner's chat is kept.

use Archive\App;

require dirname(__DIR__) . '/vendor/autoload.php';

$app = App::boot();
$now = new DateTimeImmutable();
$app->pdo->exec('DELETE FROM bookings');
$app->pdo->exec('DELETE FROM attempts');
$insert = $app->pdo->prepare(<<<'SQL'
    INSERT INTO bookings (request_key, quest_id, starts_at, players, name, phone, language, total, discount, created_at)
    VALUES (?, ?, ?, ?, 'Демо', '+380000000000', 'uk', ?, 0, ?)
    SQL);

mt_srand(395);
$count = 0;
foreach ($app->catalog->all() as $quest) {
    foreach ($app->desk->availability($quest, $now) as $index => $day) {
        $date = new DateTimeImmutable($day['date']);
        foreach ($day['times'] as $slot) {
            // Evenings, weekends and the nearest days fill up first.
            $chance = 12 + ($slot['time'] >= '17:00' ? 28 : 0) + ((int) $date->format('N') >= 6 ? 25 : 0) - $index * 2;
            if (mt_rand(1, 100) > $chance) {
                continue;
            }
            $price = $app->pricing->calculate($quest, $date, $quest->minPlayers, false);
            $insert->execute([
                "demo-{$quest->id}-{$day['date']}-{$slot['time']}", $quest->id, "{$day['date']} {$slot['time']}",
                $quest->minPlayers, $price->total, $now->getTimestamp(),
            ]);
            ++$count;
        }
    }
}
echo "Booked sessions: {$count}\n";
