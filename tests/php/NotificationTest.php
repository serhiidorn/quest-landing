<?php

declare(strict_types=1);

namespace Archive\Tests;

use Archive\App;
use Archive\BookingRequest;
use Archive\MessageNotSent;
use Archive\Messenger;
use PHPUnit\Framework\TestCase;

final class NotificationTest extends TestCase
{
    public function testFailedMessageIsSentLaterAndOnlyOnce(): void
    {
        $app = new App(dirname(__DIR__, 2), ':memory:');
        $now = new \DateTimeImmutable('2026-12-17 12:00 Europe/Kyiv');
        $messenger = new class implements Messenger {
            public bool $broken = true;
            /** @var list<string> */
            public array $sent = [];

            public function send(string $chatId, string $html): void
            {
                if ($this->broken) {
                    throw new MessageNotSent('Network: timeout');
                }
                $this->sent[] = $html;
            }
        };
        $queue = $app->notifications($messenger);

        $app->desk->book(new BookingRequest(
            'a1b2c3d4-e5f6-7890', 148, '2026-12-19', '17:00', 6, '<b>Орест</b>', '+380000000001', 'uk', '427',
        ), $now);
        self::assertSame(0, $queue->deliver('1', $now));
        self::assertNotNull($app->desk->find(1), 'The booking stays when Telegram is down.');

        $messenger->broken = false;
        self::assertSame(0, $queue->deliver('1', $now->modify('+9 seconds')), 'The pause is not over yet.');
        self::assertSame(1, $queue->deliver('1', $now->modify('+10 seconds')));
        self::assertSame(0, $queue->deliver('1', $now->modify('+1 day')));

        self::assertStringContainsString('19.12.2026, субота, 17:00', $messenger->sent[0]);
        self::assertStringContainsString('До сплати: 2 040 грн (знижка за код 360 грн)', $messenger->sent[0]);
        self::assertStringContainsString('&lt;b&gt;Орест&lt;/b&gt;', $messenger->sent[0]);
    }
}
