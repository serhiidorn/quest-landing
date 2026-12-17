<?php use function Archive\e; $c = $t['contacts']; ?>
<section class="contacts" id="contacts" aria-labelledby="contacts-title">
  <h2 id="contacts-title"><?= e($c['title']) ?></h2>
  <dl>
    <div><dt><?= e($c['phone_label']) ?></dt><dd><a href="<?= e($phoneLink) ?>"><?= e($phone) ?></a></dd></div>
    <div><dt><?= e($c['mail_label']) ?></dt><dd><a href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a></dd></div>
    <div><dt><?= e($c['address_label']) ?></dt><dd><?= e($c['address']) ?><small><?= e($c['way']) ?></small></dd></div>
    <div><dt><?= e($c['hours_label']) ?></dt><dd><?= e($c['hours']) ?></dd></div>
  </dl>
</section>
