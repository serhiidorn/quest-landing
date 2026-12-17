<?php use function Archive\e; $f = $t['facts']; ?>
<dl class="facts">
  <div><dt><?= e($f['difficulty']) ?></dt><dd><?= e($t['difficulty'][$quest->difficulty]) ?></dd></div>
  <div><dt><?= e($f['players']) ?></dt><dd><?= $quest->minPlayers ?>–<?= $quest->maxPlayers ?></dd></div>
  <div><dt><?= e($f['age']) ?></dt><dd><?= $quest->age ?>+</dd></div>
  <div><dt><?= e($f['minutes']) ?></dt><dd><?= e(sprintf($f['minutes_value'], $quest->minutes)) ?></dd></div>
</dl>
<p class="quest__price"><b><?= e(sprintf($f['price'], $quest->price)) ?></b> <?= e($f['per_team']) ?></p>
