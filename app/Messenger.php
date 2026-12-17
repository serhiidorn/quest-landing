<?php

declare(strict_types=1);

namespace Archive;

interface Messenger
{
    /** @throws MessageNotSent */
    public function send(string $chatId, string $html): void;
}
