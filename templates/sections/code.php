<?php use function Archive\e; $c = $t['code']; ?>
<section class="code" id="code" aria-labelledby="code-title" data-needs-script>
  <div class="code__intro">
    <h2 id="code-title"><?= e($c['title']) ?></h2>
    <p><?= e($c['lead']) ?></p>
  </div>
  <ul class="code__clues">
    <?php foreach ($c['clues'] as $id => $clue): ?>
    <li class="clue" data-clue-card="<?= $id ?>">
      <h3><?= e($clue['name']) ?></h3>
      <p><?= e($clue['hint']) ?></p>
      <button class="text-button" type="button" aria-label="<?= e("{$c['look']}: {$clue['name']}") ?>"><?= e($c['look']) ?></button>
      <p class="clue__text" role="status" data-text="<?= e($clue['text']) ?>"></p>
    </li>
    <?php endforeach ?>
  </ul>
  <form class="code__form" data-code-form novalidate>
    <label for="code-input"><?= e($c['field']) ?></label>
    <div>
      <input id="code-input" name="code" inputmode="numeric" maxlength="3" autocomplete="off" spellcheck="false" aria-describedby="code-answer">
      <button class="button" type="submit"><?= e($c['check']) ?></button>
    </div>
    <p id="code-answer" role="status"></p>
    <p class="code__skip"><?= e($c['skip']) ?></p>
  </form>
</section>
