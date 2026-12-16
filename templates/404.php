<?php defined('ROOT') || exit; ?>
  <section class="pg-hero pg-hero--404">
    <div class="wrap pg-hero__in">
      <p class="pg-404" aria-hidden="true">404</p>
      <h1 class="h2"><?= e(t('Səhifə tapılmadı')) ?></h1>
      <p class="lead"><?= e(t('Axtardığınız səhifə yoxdur və ya köçürülüb.')) ?></p>
      <a class="btn btn--wine btn--lg" href="<?= e(home_url()) ?>"><?= e(t('Ana səhifəyə qayıt')) ?></a>
    </div>
  </section>
