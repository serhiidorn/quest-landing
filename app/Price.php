<?php

declare(strict_types=1);

namespace Archive;

/** A calculated price with its parts. Whole hryvnias. */
final readonly class Price
{
    public int $total;

    public function __construct(
        public int $base,
        public int $extraPlayers,
        public int $weekend,
        public int $discount,
    ) {
        $this->total = $base + $extraPlayers + $weekend - $discount;
    }
}
