<?php

declare(strict_types=1);

namespace Archive;

final class MessageNotSent extends \RuntimeException
{
    public function __construct(string $reason, public readonly int $retryAfterSeconds = 0)
    {
        parent::__construct($reason);
    }
}
