<?php

use function Archive\e;

$l = $t['list'];
$d = $t['dialog'];
$playerNumbers = range(2, 6);
$ages = [8, 10, 12, 14];
?>
<section class="quests" id="quests" aria-labelledby="quests-title">
  <h2 id="quests-title"><?= e($l['title']) ?></h2>

  <form class="filter" data-filter data-needs-script>
    <fieldset>
      <legend><?= e($l['players']) ?></legend>
      <div class="choices">
        <label><input type="radio" name="players" value="" checked><span><?= e($l['any']) ?></span></label>
        <?php foreach ($playerNumbers as $number): ?>
        <label><input type="radio" name="players" value="<?= $number ?>"><span><?= $number ?></span></label>
        <?php endforeach ?>
      </div>
    </fieldset>
    <fieldset>
      <legend><?= e($l['difficulty']) ?></legend>
      <div class="choices">
        <label><input type="radio" name="difficulty" value="" checked><span><?= e($l['any_difficulty']) ?></span></label>
        <?php foreach ($t['difficulty'] as $value => $label): ?>
        <label><input type="radio" name="difficulty" value="<?= $value ?>"><span><?= e($label) ?></span></label>
        <?php endforeach ?>
      </div>
    </fieldset>
    <label class="filter__age"><?= e($l['age']) ?>
      <select name="age">
        <option value=""><?= e($l['any_age']) ?></option>
        <?php foreach ($ages as $age): ?>
        <option value="<?= $age ?>"><?= e(sprintf($l['age_option'], $age)) ?></option>
        <?php endforeach ?>
      </select>
    </label>
    <p class="filter__count" role="status" data-filter-count><?= e(strtr($t['js']['results'], ['{count}' => (string) count($catalog->all())])) ?></p>
  </form>

  <ul class="quests__list" data-quest-list>
    <?php foreach ($catalog->all() as $quest): $text = $names[$quest->id]; ?>
    <li class="quest" data-quest="<?= $quest->id ?>">
      <figure class="print">
        <img src="/art/<?= $quest->id ?>.svg" alt="<?= e($text['art']) ?>" width="380" height="300" loading="lazy" decoding="async">
      </figure>
      <h3><?= e($text['name']) ?></h3>
      <p><?= e($text['teaser']) ?></p>
<?php require __DIR__ . '/../quest-facts.php' ?>
      <p class="quest__actions">
        <a class="button" href="#booking" data-book="<?= $quest->id ?>" aria-label="<?= e("{$l['book']}: {$text['name']}") ?>"><?= e($l['book']) ?></a>
        <button class="text-button" type="button" commandfor="quest-<?= $quest->id ?>" command="show-modal" aria-label="<?= e("{$l['more']}: {$text['name']}") ?>" data-needs-script><?= e($l['more']) ?></button>
      </p>
    </li>
    <?php endforeach ?>
  </ul>
  <div class="quests__empty" data-filter-empty hidden>
    <p><?= e($l['empty']) ?></p>
    <button class="text-button" type="button" data-filter-reset><?= e($l['reset']) ?></button>
  </div>

  <?php foreach ($catalog->all() as $quest): $text = $names[$quest->id]; ?>
  <dialog class="file" id="quest-<?= $quest->id ?>" data-quest-dialog="<?= $quest->id ?>" aria-labelledby="quest-<?= $quest->id ?>-title">
    <button class="file__close" type="button" commandfor="quest-<?= $quest->id ?>" command="close" aria-label="<?= e($d['close']) ?>" data-needs-script><i></i></button>
    <div class="file__body">
      <figure class="print"><img src="/art/<?= $quest->id ?>.svg" alt="" width="380" height="300" loading="lazy" decoding="async"></figure>
      <div>
        <h3 id="quest-<?= $quest->id ?>-title"><?= e($text['name']) ?></h3>
        <?php foreach ($text['story'] as $paragraph): ?>
        <p><?= e($paragraph) ?></p>
        <?php endforeach ?>
<?php require __DIR__ . '/../quest-facts.php' ?>
      </div>
      <div>
        <h4><?= e($d['rules']) ?></h4>
        <ul class="file__rules">
          <?php foreach ($d['rules_list'] as $rule): ?>
          <li><?= e($rule) ?></li>
          <?php endforeach ?>
          <?php if ($quest->age < 14): ?>
          <li><?= e($d['age']) ?></li>
          <?php endif ?>
        </ul>
      </div>
      <div data-needs-script>
        <h4><?= e($d['nearest']) ?></h4>
        <div class="file__times" data-nearest aria-live="polite"></div>
        <a class="button" href="#booking" data-book="<?= $quest->id ?>"><?= e($l['book']) ?></a>
      </div>
    </div>
  </dialog>
  <?php endforeach ?>
</section>
