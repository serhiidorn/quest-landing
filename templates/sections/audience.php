<?php use function Archive\e; ?>
<section class="audience" id="audience" aria-labelledby="audience-title">
  <h2 id="audience-title"><?= e($t['audience']['title']) ?></h2>
  <ul class="audience__list">
    <?php foreach ($t['audience']['items'] as [$kind, $title, $text, $action]): ?>
    <li>
      <h3><?= e($title) ?></h3>
      <p><?= e($text) ?></p>
      <a class="text-button" href="#<?= $kind === 'work' ? 'contacts' : 'quests' ?>" data-audience="<?= $kind ?>"><?= e($action) ?></a>
    </li>
    <?php endforeach ?>
  </ul>
</section>
