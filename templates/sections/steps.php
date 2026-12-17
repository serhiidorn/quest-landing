<?php use function Archive\e; ?>
<section class="steps" id="steps" aria-labelledby="steps-title">
  <h2 id="steps-title"><?= e($t['steps']['title']) ?></h2>
  <ol class="steps__list">
    <?php foreach ($t['steps']['items'] as [$title, $text]): ?>
    <li>
      <h3><?= e($title) ?></h3>
      <p><?= e($text) ?></p>
    </li>
    <?php endforeach ?>
  </ol>
</section>
