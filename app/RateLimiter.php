<?php

declare(strict_types=1);

namespace Archive;

/** Counts attempts per visitor. Addresses are stored only as hashes and are deleted after a day. */
final readonly class RateLimiter
{
    /** @param array<string, array{max: int, minutes: int}> $limits */
    public function __construct(private \PDO $pdo, private array $limits)
    {
    }

    public function allow(string $kind, string $address, \DateTimeImmutable $now): bool
    {
        ['max' => $max, 'minutes' => $minutes] = $this->limits[$kind];
        $visitor = hash('sha256', $address);
        $time = $now->getTimestamp();

        return Database::write($this->pdo, function () use ($kind, $visitor, $time, $max, $minutes): bool {
            $this->pdo->prepare('DELETE FROM attempts WHERE made_at < ?')->execute([$time - 86_400]);

            $count = $this->pdo->prepare('SELECT COUNT(*) FROM attempts WHERE kind = ? AND visitor = ? AND made_at > ?');
            $count->execute([$kind, $visitor, $time - $minutes * 60]);
            if ((int) $count->fetchColumn() >= $max) {
                return false;
            }
            $this->pdo->prepare('INSERT INTO attempts (kind, visitor, made_at) VALUES (?, ?, ?)')->execute([$kind, $visitor, $time]);

            return true;
        });
    }
}
