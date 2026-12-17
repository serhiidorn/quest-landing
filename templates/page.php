<?php

use function Archive\e;

$phone = '+380 00 000 03 95';
$phoneLink = 'tel:+380000000395';
$mail = 'archive395@example.com';
$url = $siteUrl . $paths[$language];
$otherLanguage = $language === 'uk' ? 'en' : 'uk';
$section = static function (string $name) use (&$section, $t, $names, $catalog, $language, $phone, $phoneLink, $mail): void {
    require __DIR__ . "/sections/{$name}.php";
};
?>
<!doctype html>
<html lang="<?= e($language) ?>">
<head>
<?php require __DIR__ . '/head.php' ?>
<title><?= e($t['meta']['title']) ?></title>
<meta name="description" content="<?= e($t['meta']['description']) ?>">
<link rel="canonical" href="<?= e($url) ?>">
<link rel="alternate" hreflang="uk" href="<?= e($siteUrl . $paths['uk']) ?>">
<link rel="alternate" hreflang="en" href="<?= e($siteUrl . $paths['en']) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($siteUrl . $paths['uk']) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($t['name']) ?>">
<meta property="og:locale" content="<?= $language === 'uk' ? 'uk_UA' : 'en_GB' ?>">
<meta property="og:title" content="<?= e($t['meta']['title']) ?>">
<meta property="og:description" content="<?= e($t['meta']['description']) ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= e("{$siteUrl}/og-{$language}.jpg") ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= e($t['meta']['og_alt']) ?>">
<meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json"><?php require __DIR__ . '/schema.php' ?></script>
<script type="application/json" id="page-data"><?= $data ?></script>
<script type="module" src="<?= e($assets['script']) ?>"></script>
<noscript><style>dialog { display: block; position: static; margin-block: 24px; } [data-needs-script] { display: none; }</style></noscript>
</head>
<body>
<a class="skip-link" href="#quests"><?= e($t['skip']) ?></a>

<header class="top">
  <a class="top__logo" href="<?= e($paths[$language]) ?>"><?= e($t['name']) ?></a>
  <nav class="top__menu" id="menu" aria-label="<?= e($t['nav']['label']) ?>" popover>
    <?php foreach (['quests', 'steps', 'certificate', 'faq', 'contacts'] as $link): ?>
    <a href="#<?= $link ?>"><?= e($t['nav'][$link]) ?></a>
    <?php endforeach ?>
  </nav>
  <p class="top__languages">
    <b aria-current="true"><?= $language === 'uk' ? 'UA' : 'EN' ?></b>
    <a href="<?= e($paths[$otherLanguage]) ?>" hreflang="<?= $otherLanguage ?>" lang="<?= $otherLanguage ?>" aria-label="<?= e($t['language']['switch']) ?>" data-language-switch><?= $otherLanguage === 'uk' ? 'UA' : 'EN' ?></a>
  </p>
  <a class="top__phone" href="<?= e($phoneLink) ?>"><?= e($phone) ?></a>
  <button class="top__toggle" type="button" popovertarget="menu" aria-label="<?= e($t['nav']['label']) ?>"><i></i></button>
</header>

<main>
<?php
foreach (['hero', 'code', 'quests', 'steps', 'audience', 'certificate', 'booking', 'faq', 'contacts'] as $name) {
    $section($name);
}
?>
</main>

<footer class="footer">
  <p><?= e($t['footer']) ?></p>
  <p><a href="<?= e($paths[$otherLanguage]) ?>" hreflang="<?= $otherLanguage ?>" lang="<?= $otherLanguage ?>" data-language-switch><?= e($t['language']['other']) ?></a></p>
</footer>
</body>
</html>
