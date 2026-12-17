<?php

declare(strict_types=1);

namespace Archive\Tests;

use Archive\App;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PricingTest extends TestCase
{
    /** @return iterable<string, array{int, string, int, bool, int, int}> */
    public static function prices(): iterable
    {
        $file = (string) file_get_contents(dirname(__DIR__) . '/prices.json');
        /** @var list<array{about: string, quest: int, date: string, players: int, code: bool, total: int, discount: int}> $cases */
        $cases = json_decode($file, true, flags: JSON_THROW_ON_ERROR);
        foreach ($cases as $case) {
            yield $case['about'] => [$case['quest'], $case['date'], $case['players'], $case['code'], $case['total'], $case['discount']];
        }
    }

    #[DataProvider('prices')]
    public function testPriceMatchesTheSharedExamples(int $questId, string $date, int $players, bool $code, int $total, int $discount): void
    {
        $app = new App(dirname(__DIR__, 2), ':memory:');
        $quest = $app->catalog->find($questId);
        self::assertNotNull($quest);

        $price = $app->pricing->calculate($quest, new \DateTimeImmutable($date), $players, $code);

        self::assertSame([$total, $discount], [$price->total, $price->discount]);
    }
}
