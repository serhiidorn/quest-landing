<?php

declare(strict_types=1);

namespace Archive;

/** Tells the owner about bookings. A booking and its queue entry are saved together, so nothing is lost when Telegram fails. */
final readonly class NotificationQueue
{
    /** Pauses between attempts in seconds; the last one repeats. */
    private const array PAUSES = [10, 30, 120, 600, 3600];

    /** @param array<int, string> $questNames */
    public function __construct(
        private \PDO $pdo,
        private BookingDesk $desk,
        private Messenger $messenger,
        private array $questNames,
    ) {
    }

    /** Sends everything that is due. Returns the number of messages sent. */
    public function deliver(string $chatId, \DateTimeImmutable $now): int
    {
        $due = $this->pdo->prepare(
            'SELECT booking_id, attempts FROM notifications WHERE sent_at IS NULL AND next_attempt_at <= ? ORDER BY booking_id LIMIT 20',
        );
        $due->execute([$now->getTimestamp()]);
        /** @var list<array{booking_id: int, attempts: int}> $rows */
        $rows = $due->fetchAll();

        $sent = 0;
        foreach ($rows as ['booking_id' => $id, 'attempts' => $attempts]) {
            $booking = $this->desk->find($id);
            if ($booking === null) {
                continue;
            }
            try {
                $name = $this->questNames[$booking->questId] ?? (string) $booking->questId;
                $this->messenger->send($chatId, BookingMessage::html($booking, $name));
                $this->pdo
                    ->prepare('UPDATE notifications SET sent_at = ?, attempts = attempts + 1, last_error = NULL WHERE booking_id = ?')
                    ->execute([$now->getTimestamp(), $id]);
                ++$sent;
            } catch (MessageNotSent $error) {
                $pause = max(self::PAUSES[min($attempts, count(self::PAUSES) - 1)], $error->retryAfterSeconds);
                $this->pdo
                    ->prepare('UPDATE notifications SET next_attempt_at = ?, attempts = attempts + 1, last_error = ? WHERE booking_id = ?')
                    ->execute([$now->getTimestamp() + $pause, $error->getMessage(), $id]);
            }
        }

        return $sent;
    }
}
