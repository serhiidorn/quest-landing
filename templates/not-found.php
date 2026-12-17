<?php use function Archive\e; ?>
<!doctype html>
<html lang="uk">
<head>
<?php require __DIR__ . '/head.php' ?>
<title><?= e($t['not_found']['title']) ?></title>
<meta name="robots" content="noindex">
</head>
<body>
<main class="not-found">
  <h1><?= e($t['not_found']['title']) ?></h1>
  <p><?= e($t['not_found']['text']) ?></p>
  <p><a class="button" href="/"><?= e($t['not_found']['back']) ?></a></p>
</main>
</body>
</html>
