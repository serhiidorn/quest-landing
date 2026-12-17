<?php use function Archive\e; $h = $t['hero']; ?>
<section class="hero">
  <div class="hero__copy">
    <a class="hero__clues" href="#code" data-clue-status hidden></a>
    <h1><?= e($h['title']) ?></h1>
    <p class="hero__lead"><?= e($h['lead']) ?></p>
    <div class="hero__actions">
      <a class="button" href="#quests"><?= e($h['choose']) ?></a>
      <button class="text-button" type="button" data-lamp-toggle data-label-on="<?= e($h['lamp_on']) ?>" data-label-off="<?= e($h['lamp_off']) ?>" hidden></button>
    </div>
    <dl class="hero__facts">
      <div><dt><?= e($h['price']) ?></dt><dd><?= e(sprintf($h['price_value'], $catalog->lowestPrice())) ?></dd></div>
      <div><dt><?= e($h['age']) ?></dt><dd><?= e($h['age_value']) ?></dd></div>
      <div><dt><?= e($h['hours']) ?></dt><dd><?= e($h['hours_value']) ?></dd></div>
    </dl>
  </div>
  <div class="folder" data-lamp-stage>
<?php require __DIR__ . '/../scene.php' ?>
  </div>
</section>
