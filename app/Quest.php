<?php

declare(strict_types=1);

namespace Archive;

final readonly class Quest
{
    public function __construct(
        public int $id,
        public string $difficulty,
        public int $minPlayers,
        public int $maxPlayers,
        public int $age,
        public int $minutes,
        public int $price,
    ) {
    }

    public function accepts(int $players): bool
    {
        return $players >= $this->minPlayers && $players <= $this->maxPlayers;
    }
}
