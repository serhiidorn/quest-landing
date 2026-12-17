<?php

declare(strict_types=1);

namespace Archive\Tests;

use PHPUnit\Framework\TestCase;

final class ContentTest extends TestCase
{
    public function testBothLanguagesHaveTheSameTexts(): void
    {
        $root = dirname(__DIR__, 2);
        /** @var array<mixed> $ukrainian */
        $ukrainian = require "{$root}/content/uk.php";
        /** @var array<mixed> $english */
        $english = require "{$root}/content/en.php";

        self::assertSame($this->keys($ukrainian), $this->keys($english));
    }

    /**
     * @param array<mixed> $texts
     *
     * @return list<string>
     */
    private function keys(array $texts, string $prefix = ''): array
    {
        $keys = [];
        foreach ($texts as $key => $value) {
            $keys = is_array($value) ? [...$keys, ...$this->keys($value, "{$prefix}{$key}.")] : [...$keys, "{$prefix}{$key}"];
        }

        return $keys;
    }
}
