<?php use function Archive\e; $b = $t['booking']; ?>
<section class="booking" id="booking" aria-labelledby="booking-title">
  <header>
    <h2 id="booking-title"><?= e($b['title']) ?></h2>
    <p><?= e($b['lead']) ?></p>
  </header>
  <noscript><p class="booking__noscript"><?= e($b['noscript']) ?> <a href="<?= e($phoneLink) ?>"><?= e($phone) ?></a></p></noscript>

  <form class="booking__form" data-booking novalidate data-needs-script>
    <div class="booking__fields">
      <fieldset aria-describedby="error-quest">
        <legend><?= e($b['quest']) ?></legend>
        <div class="booking__quests">
          <?php foreach ($catalog->all() as $quest): ?>
          <label>
            <input type="radio" name="quest" value="<?= $quest->id ?>">
            <span>
              <img src="/art/<?= $quest->id ?>.svg" alt="" width="76" height="60" loading="lazy">
              <b><?= e($names[$quest->id]['name']) ?></b>
              <small><?= e(sprintf($b['quest_facts'], $quest->minPlayers, $quest->maxPlayers, $quest->age, $quest->price)) ?></small>
            </span>
          </label>
          <?php endforeach ?>
        </div>
        <p class="error" id="error-quest"></p>
      </fieldset>

      <fieldset aria-describedby="error-players">
        <legend><?= e($b['players']) ?></legend>
        <div class="choices">
          <?php foreach (range(2, 6) as $number): ?>
          <label><input type="radio" name="players" value="<?= $number ?>"><span><?= $number ?></span></label>
          <?php endforeach ?>
        </div>
        <p class="error" id="error-players"></p>
      </fieldset>

      <div class="booking__when" data-when hidden>
        <p class="booking__state" role="status" data-when-state></p>
        <fieldset>
          <legend><?= e($b['date']) ?></legend>
          <div class="booking__days" data-days></div>
        </fieldset>
        <fieldset aria-describedby="time-note error-time">
          <legend><?= e($b['time']) ?></legend>
          <div class="choices" data-times></div>
          <p class="note" id="time-note"><?= e($b['time_note']) ?></p>
        </fieldset>
      </div>
      <p class="error" id="error-time"></p>

      <div class="booking__person">
        <p>
          <label for="booking-name"><?= e($b['name']) ?></label>
          <input id="booking-name" name="name" autocomplete="given-name" maxlength="60" required aria-describedby="error-name">
          <span class="error" id="error-name"></span>
        </p>
        <p>
          <label for="booking-phone"><?= e($b['phone']) ?></label>
          <input id="booking-phone" name="phone" type="tel" autocomplete="tel" maxlength="24" required aria-describedby="error-phone phone-note">
          <span class="error" id="error-phone"></span>
          <span class="note" id="phone-note"><?= e($b['phone_note']) ?></span>
        </p>
        <p class="visually-hidden" aria-hidden="true">
          <label for="booking-website">Website</label>
          <input id="booking-website" name="website" tabindex="-1" autocomplete="off">
        </p>
      </div>
    </div>

    <aside class="sheet" aria-label="<?= e($b['summary']) ?>">
      <h3><?= e($b['summary']) ?></h3>
      <p class="sheet__quest" data-summary-quest></p>
      <p data-summary-time></p>
      <dl data-summary-price aria-live="polite"></dl>
      <button class="button" type="submit"><?= e($b['submit']) ?></button>
      <p class="error" role="alert" data-booking-error></p>
    </aside>
  </form>

  <div class="receipt" data-receipt tabindex="-1" hidden>
    <p class="receipt__stamp" aria-hidden="true"><?= e($b['done']) ?></p>
    <h3 data-receipt-title></h3>
    <dl data-receipt-facts></dl>
    <p><?= e($b['done_text']) ?></p>
    <button class="text-button" type="button" data-booking-again><?= e($b['again']) ?></button>
  </div>
</section>
