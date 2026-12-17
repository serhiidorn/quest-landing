<?php

declare(strict_types=1);

namespace Archive;

/**
 * Builds the objects from config/. The only place that knows how they fit together.
 *
 * @phpstan-type Config array{
 *     timezone: non-empty-string,
 *     schedule: array{days_ahead: int, min_notice_minutes: int, starts: array<int, list<string>>},
 *     pricing: array{included_players: int, extra_player: int, weekend: int, code_discount_percent: int},
 *     secret_code: string,
 *     limits: array<string, array{max: int, minutes: int}>
 * }
 */
final class App
{
    public readonly Catalog $catalog;
    public readonly Pricing $pricing;
    public readonly SecretCode $secretCode;
    public readonly \DateTimeZone $timezone;

    public \PDO $pdo { get => $this->pdo ??= Database::open($this->databasePath); }
    public BookingDesk $desk { get => $this->desk ??= new BookingDesk($this->pdo, $this->catalog, $this->schedule, $this->pricing, $this->secretCode, $this->timezone); }
    public RateLimiter $limiter { get => $this->limiter ??= new RateLimiter($this->pdo, $this->limits); }
    public Settings $settings { get => $this->settings ??= new Settings($this->pdo); }

    private readonly Schedule $schedule;

    /** @var array<string, array{max: int, minutes: int}> */
    private readonly array $limits;

    public function __construct(public readonly string $root, private readonly string $databasePath)
    {
        /** @var Config $config */
        $config = require "{$root}/config/app.php";
        /** @var list<array{id: int, difficulty: string, min_players: int, max_players: int, age: int, minutes: int, price: int}> $quests */
        $quests = require "{$root}/config/quests.php";

        $this->timezone = new \DateTimeZone($config['timezone']);
        $this->catalog = Catalog::fromRows($quests);
        $this->schedule = new Schedule(
            $config['schedule']['starts'],
            $config['schedule']['days_ahead'],
            $config['schedule']['min_notice_minutes'],
            $this->timezone,
        );
        $this->pricing = new Pricing(
            $config['pricing']['included_players'],
            $config['pricing']['extra_player'],
            $config['pricing']['weekend'],
            $config['pricing']['code_discount_percent'],
        );
        $this->secretCode = new SecretCode($config['secret_code']);
        $this->limits = $config['limits'];
    }

    public static function boot(): self
    {
        $root = dirname(__DIR__);

        return new self($root, "{$root}/var/bookings.sqlite");
    }

    public function notifications(Messenger $messenger): NotificationQueue
    {
        return new NotificationQueue($this->pdo, $this->desk, $messenger, $this->questNames());
    }

    /** @return array<int, string> names in the owner's language */
    private function questNames(): array
    {
        $content = Content::load($this->root, 'uk');

        return array_map(static fn (array $quest): string => $quest['name'], $content->quests);
    }
}
