<?php

declare(strict_types=1);

namespace Archive;

/** What the visitor sent, with the right types but not yet checked against the rules. */
final readonly class BookingRequest
{
    public function __construct(
        public string $key,
        public int $questId,
        public string $date,
        public string $time,
        public int $players,
        public string $name,
        public string $phone,
        public string $language,
        public string $code,
    ) {
    }

    /** @param array<mixed> $input */
    public static function fromInput(array $input): self
    {
        $text = static fn (string $field): string => is_scalar($input[$field] ?? null) ? trim((string) $input[$field]) : '';

        return new self(
            $text('key'),
            (int) $text('quest'),
            $text('date'),
            $text('time'),
            (int) $text('players'),
            $text('name'),
            $text('phone'),
            $text('language') === 'en' ? 'en' : 'uk',
            $text('code'),
        );
    }
}
