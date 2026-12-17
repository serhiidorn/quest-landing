<?php

declare(strict_types=1);

namespace Archive;

/** Takes bookings. One game, one start time, one team. */
final readonly class BookingDesk
{
    private const string MOMENT = 'Y-m-d H:i';

    public function __construct(
        private \PDO $pdo,
        private Catalog $catalog,
        private Schedule $schedule,
        private Pricing $pricing,
        private SecretCode $secretCode,
        private \DateTimeZone $timezone,
    ) {
    }

    /**
     * @throws InvalidBooking
     * @throws TimeTaken
     */
    public function book(BookingRequest $request, \DateTimeImmutable $now): Booking
    {
        // A repeated click or a retry after a lost answer gets the booking that already exists.
        $existing = $this->findByKey($request->key);
        if ($existing !== null) {
            return $existing;
        }

        $quest = $this->catalog->find($request->questId);
        $startsAt = $quest === null ? null : $this->schedule->opening($quest, $request->date, $request->time, $now);
        $phone = Phone::normalize($request->phone);
        $nameLength = mb_strlen($request->name);
        $withCode = $request->code !== '';

        $errors = array_keys(array_filter([
            'key' => preg_match('/^[\w-]{16,64}$/', $request->key) !== 1,
            'quest' => $quest === null,
            'time' => $quest !== null && $startsAt === null,
            'players' => $quest !== null && !$quest->accepts($request->players),
            'name' => $nameLength < 2 || $nameLength > 60,
            'phone' => $phone === null,
            'code' => $withCode && !$this->secretCode->matches($request->code),
        ]));
        if ($errors !== []) {
            throw new InvalidBooking($errors);
        }
        assert($quest !== null && $startsAt !== null && $phone !== null);

        $price = $this->pricing->calculate($quest, $startsAt, $request->players, $withCode);

        return Database::write($this->pdo, function () use ($request, $quest, $startsAt, $phone, $price, $now): Booking {
            // Checked again under the write lock: the twin of this request may have just finished.
            $existing = $this->findByKey($request->key);
            if ($existing !== null) {
                return $existing;
            }

            $insert = $this->pdo->prepare(<<<'SQL'
                INSERT INTO bookings (request_key, quest_id, starts_at, players, name, phone, language, total, discount, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ON CONFLICT (quest_id, starts_at) DO NOTHING
                SQL);
            $insert->execute([
                $request->key, $quest->id, $startsAt->format(self::MOMENT), $request->players, $request->name,
                $phone, $request->language, $price->total, $price->discount, $now->getTimestamp(),
            ]);
            if ($insert->rowCount() === 0) {
                throw new TimeTaken();
            }

            $id = (int) $this->pdo->lastInsertId();
            $this->pdo
                ->prepare('INSERT INTO notifications (booking_id, next_attempt_at) VALUES (?, ?)')
                ->execute([$id, $now->getTimestamp()]);

            return $this->find($id) ?? throw new \LogicException('The booking has just been saved.');
        });
    }

    /** @return list<array{date: string, times: list<array{time: string, free: bool}>}> */
    public function availability(Quest $quest, \DateTimeImmutable $now): array
    {
        $taken = $this->pdo->prepare('SELECT starts_at, 1 FROM bookings WHERE quest_id = ? AND starts_at >= ?');
        $taken->execute([$quest->id, $now->setTimezone($this->timezone)->format('Y-m-d')]);
        $takenAt = $taken->fetchAll(\PDO::FETCH_KEY_PAIR);

        $days = [];
        foreach ($this->schedule->openings($quest, $now) as $start) {
            $days[$start->format('Y-m-d')][] = [
                'time' => $start->format('H:i'),
                'free' => !isset($takenAt[$start->format(self::MOMENT)]),
            ];
        }

        return array_map(
            static fn (string $date, array $times): array => ['date' => $date, 'times' => $times],
            array_keys($days),
            array_values($days),
        );
    }

    public function find(int $id): ?Booking
    {
        return $this->fetch('SELECT * FROM bookings WHERE id = ?', $id);
    }

    private function findByKey(string $key): ?Booking
    {
        return $this->fetch('SELECT * FROM bookings WHERE request_key = ?', $key);
    }

    private function fetch(string $sql, int|string $value): ?Booking
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute([$value]);
        /** @var array{id: int, quest_id: int, starts_at: string, players: int, name: string, phone: string, language: string, total: int, discount: int}|false $row */
        $row = $statement->fetch();

        return $row === false ? null : new Booking(
            $row['id'],
            $row['quest_id'],
            new \DateTimeImmutable($row['starts_at'], $this->timezone),
            $row['players'],
            $row['name'],
            $row['phone'],
            $row['language'],
            $row['total'],
            $row['discount'],
        );
    }
}
