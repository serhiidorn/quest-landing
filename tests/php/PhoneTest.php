<?php

declare(strict_types=1);

namespace Archive\Tests;

use Archive\Phone;
use PHPUnit\Framework\TestCase;

final class PhoneTest extends TestCase
{
    public function testAcceptsTheSameNumbersAsTheForm(): void
    {
        /** @var array{valid: list<string>, invalid: list<string>} $phones */
        $phones = json_decode((string) file_get_contents(dirname(__DIR__) . '/phones.json'), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame(
            ['+380000000395', '+380000000395', '+380000000395', '+380000000395', '+48000000000'],
            array_map(Phone::normalize(...), $phones['valid']),
        );
        self::assertSame(array_fill(0, count($phones['invalid']), null), array_map(Phone::normalize(...), $phones['invalid']));
    }
}
