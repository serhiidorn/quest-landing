<?php use function Archive\e; $c = $t['certificate']; ?>
<section class="certificate" id="certificate" aria-labelledby="certificate-title">
  <div class="certificate__copy">
    <h2 id="certificate-title"><?= e($c['title']) ?></h2>
    <p><?= e($c['text']) ?></p>
    <p class="certificate__price"><b><?= e(sprintf($c['price'], 2000)) ?></b> <?= e($c['price_note']) ?></p>
    <a class="button button--light" href="<?= e($phoneLink) ?>"><?= e($c['order']) ?></a>
  </div>
  <div class="warrant" aria-hidden="true">
    <p class="warrant__name"><?= e($t['name']) ?></p>
    <p class="warrant__title"><?= e($c['card_title']) ?></p>
    <p><?= e($c['card_text']) ?></p>
    <p class="warrant__valid"><?= e($c['card_valid']) ?></p>
    <svg viewBox="-92 -92 190 190"><use href="#seal"/></svg>
  </div>
</section>
