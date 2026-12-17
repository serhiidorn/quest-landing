<?php

declare(strict_types=1);

namespace Archive;

/** Escapes a value for HTML text and attributes. */
function e(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE);
}
