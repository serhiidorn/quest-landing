<?php

declare(strict_types=1);

// One visitor for BookingTest::testTwoRequestsAtOnceMakeOneBooking. Prints the answer status.

use Archive\Api;
use Archive\App;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

[, $database, $key] = $argv;
[$status] = (new Api(new App(dirname(__DIR__, 2), $database)))->handle('POST', '/api/bookings', [
    'key' => $key, 'quest' => 148, 'date' => '2026-12-19', 'time' => '17:00',
    'players' => 4, 'name' => 'Орест', 'phone' => '+380000000001', 'language' => 'uk',
], $key, new DateTimeImmutable('2026-12-17 12:00 Europe/Kyiv'));
echo $status;
