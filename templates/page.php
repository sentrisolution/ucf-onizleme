<?php
defined('ROOT') || exit;
/** @var array $page */
?>
  <section class="pg-hero">
    <div class="wrap pg-hero__in">
      <h1 class="h2"><?= e($page['title']) ?></h1>
<?php if (trim((string)$page['excerpt']) !== ''): ?>      <p class="lead"><?= nl2br(e($page['excerpt'])) ?></p>
<?php endif; ?>
    </div>
  </section>
<?php if ($page['image']): ?>
  <div class="wrap pg-img"><img <?= img_attrs($page['image']) ?> alt="<?= e($page['title']) ?>"></div>
<?php endif; ?>
<?php if (trim(strip_tags((string)$page['content'], '<img><iframe>')) !== ''): ?>
  <section class="sec pg-body">
    <div class="wrap"><div class="prose"><?= $page['content'] ?></div></div>
  </section>
<?php endif; ?>
<?php require ROOT . '/templates/partials/coop.php'; ?>
