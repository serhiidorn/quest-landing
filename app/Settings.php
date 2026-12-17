<?php

declare(strict_types=1);

namespace Archive;

final readonly class Settings
{
    public const string OWNER_CHAT = 'telegram_owner_chat';

    public function __construct(private \PDO $pdo)
    {
    }

    public function get(string $name): ?string
    {
        $statement = $this->pdo->prepare('SELECT value FROM settings WHERE name = ?');
        $statement->execute([$name]);
        $value = $statement->fetchColumn();

        return is_string($value) ? $value : null;
    }

    public function set(string $name, string $value): void
    {
        $this->pdo
            ->prepare('INSERT INTO settings (name, value) VALUES (?, ?) ON CONFLICT (name) DO UPDATE SET value = excluded.value')
            ->execute([$name, $value]);
    }
}
