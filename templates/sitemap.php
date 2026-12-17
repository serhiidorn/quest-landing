<?php use function Archive\e; ?>
<?= '<?xml version="1.0" encoding="UTF-8"?>' . "\n" ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach ($paths as $path): ?>
  <url>
    <loc><?= e($siteUrl . $path) ?></loc>
<?php foreach ($paths as $code => $alternate): ?>
    <xhtml:link rel="alternate" hreflang="<?= $code ?>" href="<?= e($siteUrl . $alternate) ?>"/>
<?php endforeach ?>
  </url>
<?php endforeach ?>
</urlset>
