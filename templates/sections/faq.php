<?php use function Archive\e; ?>
<section class="faq" id="faq" aria-labelledby="faq-title">
  <h2 id="faq-title"><?= e($t['faq']['title']) ?></h2>
  <div>
    <?php foreach ($t['faq']['items'] as [$question, $answer]): ?>
    <details name="faq">
      <summary><?= e($question) ?></summary>
      <p><?= e($answer) ?></p>
    </details>
    <?php endforeach ?>
  </div>
</section>
