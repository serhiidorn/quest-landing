<?php

declare(strict_types=1);

namespace Archive;

final class InvalidBooking extends \RuntimeException
{
    /** @param non-empty-list<string> $fields names of the form fields to correct */
    public function __construct(public readonly array $fields)
    {
        parent::__construct('Invalid fields: ' . implode(', ', $fields));
    }
}
