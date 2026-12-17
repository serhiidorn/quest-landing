<?php

declare(strict_types=1);

namespace Archive;

final readonly class SecretCode
{
    public function __construct(#[\SensitiveParameter] private string $answer)
    {
    }

    public function matches(string $guess): bool
    {
        return hash_equals($this->answer, $guess);
    }
}
