<?php

declare(strict_types=1);

// Business rules in one place. Amounts are whole hryvnias.
return [
    'timezone' => 'Europe/Kyiv',

    'schedule' => [
        'days_ahead' => 21,
        // The team needs time to arrive and the host to prepare the room.
        'min_notice_minutes' => 120,
        // Start times by game length: the room is reset for half an hour between games.
        'starts' => [
            60 => ['10:00', '11:30', '13:00', '14:30', '16:00', '17:30', '19:00', '20:30'],
            75 => ['10:00', '11:45', '13:30', '15:15', '17:00', '18:45', '20:30'],
        ],
    ],

    'pricing' => [
        'included_players' => 4,
        'extra_player' => 200,
        'weekend' => 200,
        'code_discount_percent' => 15,
    ],

    // The answer to the lamp game. It never leaves the server.
    'secret_code' => '427',

    'limits' => [
        'booking' => ['max' => 8, 'minutes' => 10],
        'code' => ['max' => 15, 'minutes' => 10],
    ],
];
