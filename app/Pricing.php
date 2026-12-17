<?php

declare(strict_types=1);

namespace Archive;

/**
 * The browser repeats this formula in frontend/booking/price.ts to show the price at once.
 * Both are checked against tests/prices.json. Only the sum calculated here is stored.
 */
final readonly class Pricing
{
    public function __construct(
        public int $includedPlayers,
        public int $extraPlayer,
        public int $weekend,
        public int $codeDiscountPercent,
    ) {
    }

    public function calculate(Quest $quest, \DateTimeImmutable $date, int $players, bool $withCode): Price
    {
        $extra = max(0, $players - $this->includedPlayers) * $this->extraPlayer;
        $weekend = (int) $date->format('N') >= 6 ? $this->weekend : 0;
        $full = $quest->price + $extra + $weekend;
        $discount = $withCode ? intdiv($full * $this->codeDiscountPercent + 50, 100) : 0;

        return new Price($quest->price, $extra, $weekend, $discount);
    }
}
