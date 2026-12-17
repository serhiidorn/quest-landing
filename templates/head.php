<?php use function Archive\e; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#e4e3df">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<?php foreach ($assets['fonts'] as $font): ?>
<link rel="preload" href="<?= e($font) ?>" as="font" type="font/woff2" crossorigin>
<?php endforeach ?>
<?php foreach ($assets['styles'] as $style): ?>
<link rel="stylesheet" href="<?= e($style) ?>">
<?php endforeach ?>
