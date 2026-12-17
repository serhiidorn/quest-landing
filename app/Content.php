<?php

declare(strict_types=1);

namespace Archive;

/** Texts of one language version. Both files have the same keys, which a test checks. */
final readonly class Content
{
    /**
     * @param array<string, mixed> $texts
     * @param array<int, array{name: string, teaser: string, story: list<string>, art: string}> $quests
     */
    private function __construct(public string $language, public array $texts, public array $quests)
    {
    }

    public static function load(string $root, string $language): self
    {
        /** @var array{quests: array<int, array{name: string, teaser: string, story: list<string>, art: string}>}&array<string, mixed> $texts */
        $texts = require "{$root}/content/{$language}.php";
        $quests = $texts['quests'];
        unset($texts['quests']);

        return new self($language, $texts, $quests);
    }
}
