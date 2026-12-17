<?php

declare(strict_types=1);

namespace Archive;

/** The message the owner gets about a booking, in Telegram HTML. */
final class BookingMessage
{
    public static function html(Booking $booking, string $questName): string
    {
        $escape = static fn (string $text): string => htmlspecialchars($text, ENT_NOQUOTES);
        $weekday = ['понеділок', 'вівторок', 'середа', 'четвер', 'п’ятниця', 'субота', 'неділя'][(int) $booking->startsAt->format('N') - 1];
        $money = number_format($booking->total, 0, '', ' ');

        return implode("\n", array_filter([
            "<b>Нова бронь {$booking->number()}</b>",
            '',
            "<b>{$escape($questName)}</b>",
            "{$booking->startsAt->format('d.m.Y')}, {$weekday}, {$booking->startsAt->format('H:i')}",
            "Гравців: {$booking->players}",
            "До сплати: {$money} грн" . ($booking->discount > 0 ? " (знижка за код {$booking->discount} грн)" : ''),
            '',
            $escape($booking->name),
            $escape($booking->phone),
            $booking->language === 'en' ? 'Мова клієнта: англійська' : null,
        ], static fn (?string $line): bool => $line !== null));
    }
}
