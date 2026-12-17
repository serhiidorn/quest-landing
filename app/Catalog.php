<?php

declare(strict_types=1);

namespace Archive;

final readonly class Catalog
{
    /** @param array<int, Quest> $quests by id, in display order */
    private function __construct(private array $quests)
    {
    }

    /** @param list<array{id: int, difficulty: string, min_players: int, max_players: int, age: int, minutes: int, price: int}> $rows */
    public static function fromRows(array $rows): self
    {
        $quests = [];
        foreach ($rows as $row) {
            $quests[$row['id']] = new Quest(
                $row['id'],
                $row['difficulty'],
                $row['min_players'],
                $row['max_players'],
                $row['age'],
                $row['minutes'],
                $row['price'],
            );
        }

        return new self($quests);
    }

    public function find(int $id): ?Quest
    {
        return $this->quests[$id] ?? null;
    }

    /** @return array<int, Quest> */
    public function all(): array
    {
        return $this->quests;
    }

    public function lowestPrice(): int
    {
        return min(array_map(static fn (Quest $quest): int => $quest->price, $this->quests) ?: [0]);
    }
}
