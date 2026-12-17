<?php

declare(strict_types=1);

namespace Archive;

/** JSON endpoints. Error codes are translated by the page. */
final readonly class Api
{
    public function __construct(private App $app)
    {
    }

    /**
     * @param array<mixed> $input query of a GET request or JSON body of a POST request
     *
     * @return array{int, array<string, mixed>} status and answer
     */
    public function handle(string $method, string $path, array $input, string $address, \DateTimeImmutable $now): array
    {
        return match ("{$method} {$path}") {
            'GET /api/availability' => $this->availability($input, $now),
            'POST /api/code' => $this->code($input, $address, $now),
            'POST /api/bookings' => $this->book($input, $address, $now),
            default => [404, ['error' => 'not_found']],
        };
    }

    /**
     * @param array<mixed> $input
     *
     * @return array{int, array<string, mixed>}
     */
    private function availability(array $input, \DateTimeImmutable $now): array
    {
        $quest = $this->app->catalog->find((int) (is_scalar($input['quest'] ?? null) ? $input['quest'] : 0));

        return $quest === null
            ? [404, ['error' => 'not_found']]
            : [200, ['days' => $this->app->desk->availability($quest, $now)]];
    }

    /**
     * @param array<mixed> $input
     *
     * @return array{int, array<string, mixed>}
     */
    private function code(array $input, string $address, \DateTimeImmutable $now): array
    {
        if (!$this->app->limiter->allow('code', $address, $now)) {
            return [429, ['error' => 'too_many']];
        }
        $guess = is_string($input['code'] ?? null) ? $input['code'] : '';

        return $this->app->secretCode->matches($guess)
            ? [200, ['discount' => $this->app->pricing->codeDiscountPercent]]
            : [422, ['error' => 'wrong_code']];
    }

    /**
     * @param array<mixed> $input
     *
     * @return array{int, array<string, mixed>}
     */
    private function book(array $input, string $address, \DateTimeImmutable $now): array
    {
        // People never see this field. Bots that fill it get an answer that looks like success.
        if (($input['website'] ?? '') !== '') {
            return [201, ['number' => '000-0000']];
        }
        if (!$this->app->limiter->allow('booking', $address, $now)) {
            return [429, ['error' => 'too_many']];
        }

        try {
            $booking = $this->app->desk->book(BookingRequest::fromInput($input), $now);
        } catch (InvalidBooking $error) {
            return [422, ['error' => 'invalid', 'fields' => $error->fields]];
        } catch (TimeTaken) {
            return [409, ['error' => 'taken']];
        }

        return [201, [
            'number' => $booking->number(),
            'quest' => $booking->questId,
            'date' => $booking->startsAt->format('Y-m-d'),
            'time' => $booking->startsAt->format('H:i'),
            'players' => $booking->players,
            'total' => $booking->total,
            'discount' => $booking->discount,
        ]];
    }
}
