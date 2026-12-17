<?php

declare(strict_types=1);

namespace Archive;

final class Database
{
    private const string SCHEMA = <<<'SQL'
        CREATE TABLE IF NOT EXISTS bookings (
            id INTEGER PRIMARY KEY,
            request_key TEXT NOT NULL UNIQUE,
            quest_id INTEGER NOT NULL,
            starts_at TEXT NOT NULL,
            players INTEGER NOT NULL,
            name TEXT NOT NULL,
            phone TEXT NOT NULL,
            language TEXT NOT NULL,
            total INTEGER NOT NULL,
            discount INTEGER NOT NULL,
            created_at INTEGER NOT NULL,
            UNIQUE (quest_id, starts_at)
        ) STRICT;

        CREATE TABLE IF NOT EXISTS notifications (
            booking_id INTEGER PRIMARY KEY REFERENCES bookings (id) ON DELETE CASCADE,
            attempts INTEGER NOT NULL DEFAULT 0,
            next_attempt_at INTEGER NOT NULL,
            sent_at INTEGER,
            last_error TEXT
        ) STRICT;

        CREATE TABLE IF NOT EXISTS attempts (
            kind TEXT NOT NULL,
            visitor TEXT NOT NULL,
            made_at INTEGER NOT NULL
        ) STRICT;
        CREATE INDEX IF NOT EXISTS attempts_by_visitor ON attempts (kind, visitor, made_at);

        CREATE TABLE IF NOT EXISTS settings (name TEXT PRIMARY KEY, value TEXT NOT NULL) STRICT;
        SQL;

    public static function open(string $path): \PDO
    {
        $isNew = $path === ':memory:' || !is_file($path);
        $pdo = new \PDO("sqlite:{$path}", options: [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA busy_timeout = 5000');
        $pdo->exec('PRAGMA foreign_keys = ON');
        if ($isNew) {
            $pdo->exec('PRAGMA journal_mode = WAL');
        }
        $pdo->exec(self::SCHEMA);

        return $pdo;
    }

    /**
     * Takes the write lock at the start, so two requests cannot both check first and write later.
     *
     * @template T
     *
     * @param callable(): T $work
     *
     * @return T
     */
    public static function write(\PDO $pdo, callable $work): mixed
    {
        $pdo->exec('BEGIN IMMEDIATE');
        try {
            $result = $work();
            $pdo->exec('COMMIT');

            return $result;
        } catch (\Throwable $error) {
            $pdo->exec('ROLLBACK');
            throw $error;
        }
    }
}
