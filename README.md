# Архів 395: landing page for quest rooms

The first screen is an old case file: an ultraviolet lamp reveals clues, the clues make a code and the code gives a discount.
Below it is a regular, convenient site: quests with a filter, booking and a Telegram message to the owner.
Languages: Ukrainian at `/` and English at `/en/`. The company, quests and bookings are sample data.

**Stack:** semantic HTML, modern CSS, TypeScript without frameworks, PHP 8.4, SQLite, Docker. Vite is used only for the build.

## Getting started

Only Docker is required: PHP, Composer and Node run in containers.

```bash
bin/app setup     # first run: .env, dependencies, build, demo data (deletes bookings!)
bin/app up        # regular start
```

Site: http://localhost:8100

| Command | What it does |
|---|---|
| `bin/app check` | everything before a commit: PHPStan, PHPUnit, TypeScript, Biome, Vitest |
| `bin/app test` | tests only |
| `bin/app build` | rebuilds styles and scripts |
| `bin/app fresh` | **deletes all bookings** and fills part of the calendar again, the owner's chat is kept |
| `bin/app telegram` | connects the owner's chat |
| `bin/app down` | stops everything |

After PHP changes that affect messages: `docker compose restart worker`.

## Telegram

1. Put the token from @BotFather in `.env`, line `TELEGRAM_BOT_TOKEN=`, then run `bin/app up`.
2. `bin/app telegram` shows a one-time code to send to the bot. That chat will receive the bookings.

Without a token or a chat everything works, messages wait in the queue.

## Project structure

| Path | Contents |
|---|---|
| `config/` | facts and rules: quests, prices, schedule, code, limits |
| `content/` | texts in two languages with the same keys |
| `templates/` | page HTML, one file per section |
| `frontend/` | TypeScript and CSS |
| `app/` | booking, price, schedule, message queue |
| `public/art/` | quest drawings |

## How the hard parts are solved

- **The lamp.** The circle and the layer under it move in opposite directions and only `transform` changes, so frames are cheap
  (`frontend/lamp.ts`). Speed depends on time, not on the refresh rate. The lamp never leaves the folder and never covers text or
  buttons. On a phone it follows the finger while scrolling keeps working.
- **Without the lamp.** The same clues open with buttons, and the game can be skipped.
- **The code** is checked by the server, the answer lives in `config/app.php`. The page contains the clues but not the answer.
- **Price.** The formula exists in PHP and in TypeScript, both are checked against the same examples in `tests/prices.json`. The server
  does not read the total sent by the browser.
- **Two bookings for one time.** A write lock and a unique "quest + time" key in the database. A test runs 8 processes at once.
- **Repeated click.** The browser creates the booking key, a repeat gets the booking that already exists.
- **Telegram failure.** A booking and its queue entry are saved together, a separate process does the sending, pauses range from
  10 seconds to an hour. If Telegram accepts a message and the response is lost, it arrives twice: Telegram has no deduplication key.
- **Spam.** A hidden field and at most 8 booking attempts per 10 minutes from one address. Behind a reverse proxy the real address must
  be passed through `REMOTE_ADDR` (`set_real_ip_from` in nginx).
- **Without JavaScript** all texts, prices, rules and contacts are visible, and a phone number is shown for booking.

## Quality

- Chrome, Firefox and WebKit: the full path to a booking on desktop and at phone size.
- Keyboard only: clues, code, filter, quest dialog, booking.
- Widths 320, 360, 390, 768, 1024, 1280, 1440, 1920 and a phone in landscape: no sideways scrolling.
- axe: 0 violations in both languages, in the quest dialog and in a form with errors.
- Lighthouse: 100 for accessibility, best practices and SEO; performance on desktop 95–100.

## Credits

- The drawings, folder, fingerprint and icon were made for this project.
- Prata, Geologica and Marck Script fonts: SIL Open Font License 1.1, served locally.
