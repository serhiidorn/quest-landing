<?php

declare(strict_types=1);

namespace Archive\Tests;

use Archive\Api;
use Archive\App;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class BookingTest extends TestCase
{
    private const array VALID = [
        'key' => 'a1b2c3d4-e5f6-7890', 'quest' => 148, 'date' => '2026-12-19', 'time' => '17:00',
        'players' => 4, 'name' => 'Орест', 'phone' => '+380 00 000 00 01', 'language' => 'uk',
    ];

    private App $app;
    private \DateTimeImmutable $now;

    protected function setUp(): void
    {
        $this->app = new App(dirname(__DIR__, 2), ':memory:');
        $this->now = new \DateTimeImmutable('2026-12-17 12:00 Europe/Kyiv');
    }

    public function testBooksAndCountsThePriceItself(): void
    {
        [$status, $answer] = $this->book(['players' => 5, 'total' => 1]);

        self::assertSame(201, $status);
        self::assertSame(['148-0001', 2200, 0], [$answer['number'], $answer['total'], $answer['discount']]);
        self::assertFalse($this->isFree('17:00'));
        self::assertTrue($this->isFree('15:15'));
    }

    public function testTakenTimeIsRefused(): void
    {
        $this->book();

        self::assertSame([409, ['error' => 'taken']], $this->book(['key' => 'another-visitor-0001']));
        self::assertSame(201, $this->book(['key' => 'another-visitor-0002', 'quest' => 286])[0], 'Other rooms are free at that time.');
    }

    public function testRepeatedRequestReturnsTheSameBooking(): void
    {
        $first = $this->book();

        self::assertSame($first, $this->book());
        self::assertSame(1, $this->rowsIn('bookings'));
        self::assertSame(1, $this->rowsIn('notifications'));
    }

    /** @return iterable<string, array{array<string, mixed>, list<string>}> */
    public static function wrongInput(): iterable
    {
        yield 'unknown quest' => [['quest' => 999], ['quest']];
        yield 'time that does not exist' => [['time' => '17:05'], ['time']];
        yield 'too soon' => [['date' => '2026-12-17', 'time' => '13:30'], ['time']];
        yield 'past day' => [['date' => '2026-12-16'], ['time']];
        yield 'beyond the calendar' => [['date' => '2027-01-07'], ['time']];
        yield 'too few players' => [['players' => 2], ['players']];
        yield 'too many players' => [['players' => 7], ['players']];
        yield 'no name and phone' => [['name' => ' ', 'phone' => ''], ['name', 'phone']];
        yield 'phone with letters' => [['phone' => '0000000abc'], ['phone']];
        yield 'wrong code' => [['code' => '111'], ['code']];
        yield 'nested value' => [['name' => ['x']], ['name']];
    }

    /**
     * @param array<string, mixed> $change
     * @param list<string> $fields
     */
    #[DataProvider('wrongInput')]
    public function testWrongInputIsNamedByField(array $change, array $fields): void
    {
        self::assertSame([422, ['error' => 'invalid', 'fields' => $fields]], $this->book($change));
        self::assertSame(0, $this->rowsIn('bookings'));
    }

    public function testFirstAndLastBookableMoments(): void
    {
        self::assertSame(201, $this->book(['date' => '2026-12-17', 'time' => '15:15'])[0]);
        self::assertSame(201, $this->book(['key' => 'another-visitor-0001', 'date' => '2027-01-06'])[0]);
    }

    public function testCodeGivesDiscount(): void
    {
        self::assertSame([200, ['discount' => 15]], $this->call('/api/code', ['code' => '427']));
        self::assertSame([422, ['error' => 'wrong_code']], $this->call('/api/code', ['code' => '395']));

        [, $answer] = $this->book(['code' => '427']);
        self::assertSame([1700, 300], [$answer['total'], $answer['discount']]);
    }

    public function testBotsAndFloodAreStopped(): void
    {
        self::assertSame(201, $this->book(['website' => 'https://example.com'])[0]);
        self::assertSame(0, $this->rowsIn('bookings'));

        for ($i = 0; $i < 8; ++$i) {
            $this->book(['name' => '']);
        }
        self::assertSame([429, ['error' => 'too_many']], $this->book());

        $this->now = $this->now->modify('+11 minutes');
        self::assertSame(201, $this->book()[0]);
    }

    public function testTwoRequestsAtOnceMakeOneBooking(): void
    {
        $database = tempnam(sys_get_temp_dir(), 'quest');
        self::assertIsString($database);
        unlink($database);
        (new App(dirname(__DIR__, 2), $database))->pdo;

        $workers = [];
        for ($i = 0; $i < 8; ++$i) {
            $pipes = [];
            $process = proc_open([PHP_BINARY, __DIR__ . '/book-once.php', $database, "visitor-number-000{$i}"], [1 => ['pipe', 'w']], $pipes);
            self::assertIsResource($process);
            $workers[] = [$process, $pipes[1]];
        }
        $statuses = [];
        foreach ($workers as [$process, $output]) {
            $statuses[] = stream_get_contents($output);
            proc_close($process);
        }
        array_map(unlink(...), glob("{$database}*") ?: []);

        sort($statuses);
        self::assertSame(['201', ...array_fill(0, 7, '409')], $statuses);
    }

    /**
     * @param array<string, mixed> $change
     *
     * @return array{int, array<string, mixed>}
     */
    private function book(array $change = []): array
    {
        return $this->call('/api/bookings', [...self::VALID, ...$change]);
    }

    /**
     * @param array<string, mixed> $input
     *
     * @return array{int, array<string, mixed>}
     */
    private function call(string $path, array $input): array
    {
        return (new Api($this->app))->handle('POST', $path, $input, '127.0.0.1', $this->now);
    }

    private function isFree(string $time): bool
    {
        $quest = $this->app->catalog->find(148);
        self::assertNotNull($quest);
        foreach ($this->app->desk->availability($quest, $this->now) as $day) {
            foreach ($day['times'] as $slot) {
                if ($day['date'] === '2026-12-19' && $slot['time'] === $time) {
                    return $slot['free'];
                }
            }
        }
        self::fail("No {$time} in the schedule.");
    }

    private function rowsIn(string $table): int
    {
        $result = $this->app->pdo->query("SELECT COUNT(*) FROM {$table}");
        self::assertNotFalse($result);

        return (int) $result->fetchColumn();
    }
}
