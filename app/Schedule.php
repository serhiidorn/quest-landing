<?php

declare(strict_types=1);

namespace Archive;

/** Which start times exist at all. What is already booked is known to the database. */
final readonly class Schedule
{
    /** @param array<int, list<string>> $starts start times by game length in minutes */
    public function __construct(
        private array $starts,
        private int $daysAhead,
        private int $minNoticeMinutes,
        private \DateTimeZone $timezone,
    ) {
    }

    /** @return list<\DateTimeImmutable> */
    public function openings(Quest $quest, \DateTimeImmutable $now): array
    {
        $local = $now->setTimezone($this->timezone);
        $earliest = $local->modify("+{$this->minNoticeMinutes} minutes");
        $openings = [];
        for ($day = 0; $day < $this->daysAhead; ++$day) {
            $date = $local->modify("+{$day} days");
            foreach ($this->starts[$quest->minutes] ?? [] as $time) {
                [$hour, $minute] = array_map(intval(...), explode(':', $time));
                $start = $date->setTime($hour, $minute);
                if ($start >= $earliest) {
                    $openings[] = $start;
                }
            }
        }

        return $openings;
    }

    /** Returns the start moment only if the game can really begin then. */
    public function opening(Quest $quest, string $date, string $time, \DateTimeImmutable $now): ?\DateTimeImmutable
    {
        foreach ($this->openings($quest, $now) as $start) {
            if ($start->format('Y-m-d H:i') === "{$date} {$time}") {
                return $start;
            }
        }

        return null;
    }
}
