<?php
defined('ROOT') || exit;
/** @var string $content @var array $meta @var bool $isHome */
$siteName = setting('site_name', 'UCF');
$logo = setting('logo', 'assets/img/ucf-logo.webp');
$ujarLogo = setting('ujar_logo', 'assets/img/ujar-logo-reversed.svg');
$phone = setting('phone');
$email = setting('email');
$address = setting('address');
$ctaLabel = setting('cta_label', t('Əməkdaşlıq'));
$ctaLink = resolve_link(setting('cta_link', '#emekdasliq'), $isHome);
$ogImage = !empty($meta['image']) ? $meta['image'] : setting('og_image');
$socials = array_filter(['instagram' => setting('instagram'), 'facebook' => setting('facebook'), 'linkedin' => setting('linkedin'), 'youtube' => setting('youtube'), 'tiktok' => setting('tiktok')]);
$footProducts = array_map('loc', DB::all('SELECT title FROM products WHERE status = 1 AND in_footer = 1 ORDER BY sort, id'));
$wa = preg_replace('/\D/', '', setting('whatsapp'));
$altPath = (string)($meta['alt'] ?? '');
$langUrls = [];
foreach (array_keys(LANGS) as $l) $langUrls[$l] = home_url($l) . $altPath;
?><!DOCTYPE html>
<html lang="<?= e(lang()) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($meta['title'] ?? $siteName) ?></title>
<?php if (!empty($meta['desc'])): ?>
  <meta name="description" content="<?= e($meta['desc']) ?>">
<?php endif; ?>
<?php if (!empty($meta['noindex'])): ?>
  <meta name="robots" content="noindex">
<?php endif; ?>
<?php if (!empty($meta['canonical'])): ?>
  <link rel="canonical" href="<?= e($meta['canonical']) ?>">
  <meta property="og:url" content="<?= e($meta['canonical']) ?>">
<?php endif; ?>
<?php if (!isset($meta['noindex'])): foreach ($langUrls as $l => $u): ?>
  <link rel="alternate" hreflang="<?= $l ?>" href="<?= e(site_url(ltrim(substr($u, strlen(base_path())), '/'))) ?>">
<?php endforeach; endif; ?>
  <meta property="og:type" content="website">
  <meta property="og:locale" content="<?= lang() === 'en' ? 'en_US' : 'az_AZ' ?>">
  <meta property="og:title" content="<?= e($meta['title'] ?? $siteName) ?>">
<?php if (!empty($meta['desc'])): ?>
  <meta property="og:description" content="<?= e($meta['desc']) ?>">
<?php endif; ?>
<?php if ($ogImage): ?>
  <meta property="og:image" content="<?= e(preg_match('#^https?://#', $ogImage) ? $ogImage : site_url($ogImage)) ?>">
<?php endif; ?>
  <meta name="theme-color" content="#fbf6f0">
  <link rel="icon" href="<?= e(media_url(setting('favicon', 'assets/img/ujar-logo.svg'))) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<?php if (!empty($preload)): ?>
  <link rel="preload" as="image" href="<?= e(media_url($preload)) ?>">
<?php endif; ?>
  <?= setting('head_code') ?>

</head>
<body class="<?= $isHome ? 'is-home' : 'is-inner' ?>">
<a class="skip" href="#main"><?= e(t('Əsas məzmuna keç')) ?></a>

<header class="hdr" id="top">
  <div class="wrap hdr__in">
    <a class="hdr__logo" href="<?= e(home_url()) ?>" aria-label="<?= e($siteName . ' ' . t('ana səhifə')) ?>">
      <img <?= img_attrs($logo) ?> alt="<?= e($siteName) ?>">
    </a>
    <nav class="nav" id="nav" aria-label="<?= e(t('Əsas menyu')) ?>">
<?php foreach (menu_items('in_header') as $m): ?>
      <a href="<?= e(resolve_link($m['link'], $isHome)) ?>"<?= $m['new_tab'] ? ' target="_blank" rel="noopener"' : '' ?>><?= e($m['label']) ?></a>
<?php endforeach; ?>
      <a class="btn btn--wine nav__cta-m" href="<?= e($ctaLink) ?>"><?= e($ctaLabel) ?></a>
    </nav>
    <div class="hdr__right">
      <div class="lang" aria-label="<?= e(t('Dil')) ?>">
<?php foreach ($langUrls as $l => $u): ?>
        <a href="<?= e($u) ?>" hreflang="<?= $l ?>" lang="<?= $l ?>"<?= $l === lang() ? ' aria-current="page"' : '' ?>><?= strtoupper($l) ?></a>
<?php endforeach; ?>
      </div>
<?php if ($phone): ?>
      <a class="hdr__tel" href="<?= e(tel_href($phone)) ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.2 15.2 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg>
        <span><?= e($phone) ?></span>
      </a>
<?php endif; ?>
      <a class="btn btn--wine hdr__cta" href="<?= e($ctaLink) ?>"><?= e($ctaLabel) ?></a>
      <button class="burger" id="burger" aria-label="<?= e(t('Menyunu aç')) ?>" aria-expanded="false" aria-controls="nav"><span></span><span></span></button>
    </div>
  </div>
</header>

<main id="main">
<?= $content ?>
</main>

<footer class="ftr">
  <div class="wrap ftr__grid">
    <div class="ftr__brand">
      <div class="ftr__logos">
        <span class="ftr__ucf">UCF</span>
        <img src="<?= e(media_url($ujarLogo)) ?>" width="22" height="40" alt="Ujar">
      </div>
      <p><?= e(setting('footer_text')) ?></p>
<?php if ($socials): ?>
      <div class="ftr__soc">
<?php foreach ($socials as $k => $u): ?>
        <a href="<?= e($u) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($k)) ?>"><?= icon($k, 'ic', 1.6) ?></a>
<?php endforeach; ?>
      </div>
<?php endif; ?>
    </div>
    <nav class="ftr__col" aria-label="<?= e(t('Səhifələr')) ?>">
      <h3><?= e(t('Səhifələr')) ?></h3>
<?php foreach (menu_items('in_footer') as $m): ?>
      <a href="<?= e(resolve_link($m['link'], $isHome)) ?>"<?= $m['new_tab'] ? ' target="_blank" rel="noopener"' : '' ?>><?= e($m['label']) ?></a>
<?php endforeach; ?>
    </nav>
<?php if ($footProducts): ?>
    <nav class="ftr__col" aria-label="<?= e(t('Ujar məhsulları')) ?>">
      <h3>Ujar</h3>
<?php foreach ($footProducts as $fp): ?>
      <a href="<?= e(resolve_link('#ujar', $isHome)) ?>"><?= e($fp['title']) ?></a>
<?php endforeach; ?>
    </nav>
<?php endif; ?>
    <div class="ftr__col">
      <h3><?= e(t('Əlaqə')) ?></h3>
<?php if ($phone): ?>      <a href="<?= e(tel_href($phone)) ?>"><?= e($phone) ?></a>
<?php endif; ?>
<?php if ($email): ?>      <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
<?php endif; ?>
<?php if ($address): ?>      <span><?= e($address) ?></span>
<?php endif; ?>
    </div>
  </div>
  <div class="wrap ftr__bottom">
    <span><?= e(str_replace('{il}', date('Y'), setting('copyright', t('© {il} UCF. Bütün hüquqlar qorunur.')))) ?></span>
    <span class="sby">website by <a href="https://sentri.az/" target="_blank" rel="noopener"><i aria-hidden="true"></i>Sentri</a></span>
  </div>
</footer>
<?php if ($wa): ?>
<a class="wa" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="<?= e(t('WhatsApp ilə yazın')) ?>"><?= icon('whatsapp', 'ic', 1.7) ?></a>
<?php endif; ?>

<script>window.UCF = { send: <?= json_encode(base_path() . '/sorgu') ?>, sub: <?= json_encode(base_path() . '/abune') ?> };</script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
<?= setting('body_code') ?>

</body>
</html>
