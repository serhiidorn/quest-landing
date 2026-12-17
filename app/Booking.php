<?php

declare(strict_types=1);

namespace Archive;

final readonly class Booking
{
    public function __construct(
        public int $id,
        public int $questId,
        public \DateTimeImmutable $startsAt,
        public int $players,
        public string $name,
        public string $phone,
        public string $language,
        public int $total,
        public int $discount,
    ) {
    }

    public function number(): string
    {
        return sprintf('%d-%04d', $this->questId, $this->id);
    }
}
