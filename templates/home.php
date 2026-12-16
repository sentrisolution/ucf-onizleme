<?php
defined('ROOT') || exit;
/** @var array $slides @var array $lines @var array $products @var array $steps */
$showBuild = setting('show_build', '1') === '1';
$segs = [
    'who' => [t('Kim üçün'), setting_lines('build_who')],
    'vol' => [t('Həcm'), setting_lines('build_vol')],
    'geo' => [t('Çatdırılma'), setting_lines('build_geo')],
];
$ticker = setting_lines('ticker');
$autoplay = max(0, (int)setting('hero_autoplay', '6'));
?>
<?php if ($slides): ?>
  <style>
<?php foreach ($slides as $i => $s): ?>
    .hero[data-scene="<?= $i ?>"]{<?= slide_vars($s) ?>}
<?php endforeach; ?>
  </style>
  <section class="hero" id="stage" data-scene="0" data-autoplay="<?= $autoplay ?>" aria-roledescription="<?= e(t('karusel')) ?>" aria-label="<?= e(t('Məhsullar')) ?>">
    <div class="hero__drip" aria-hidden="true"><svg viewBox="0 0 1440 120" preserveAspectRatio="none"><path d="M0 0h1440v38c-22 0-26 30-48 30s-24-30-50-30h-120c-26 0-24 64-50 64s-24-64-50-64H900c-24 0-26 42-52 42s-26-42-52-42H560c-26 0-24 76-52 76s-26-76-52-76H260c-24 0-24 34-48 34s-24-34-48-34H96c-22 0-22 52-46 52S26 38 0 38z"/></svg></div>

    <div class="hero__word" aria-hidden="true">
<?php foreach ($slides as $i => $s): $w = up(trim((string)$s['word'])); ?>
      <span data-i="<?= $i ?>" style="--len:<?= max(3, mb_strlen($w)) ?>"><?= e($w) ?></span>
<?php endforeach; ?>
    </div>

    <div class="hero__fl" aria-hidden="true">
<?php foreach ($slides as $i => $s): ?>
      <div class="flg" data-i="<?= $i ?>">
<?php foreach (FL_SLOTS as $n => [$x, $y, $r, $d, $cls]): if (empty($s['fl' . $n])) continue; ?>
        <img<?= $cls ? ' class="' . $cls . '"' : '' ?> src="<?= e(media_url($s['fl' . $n])) ?>" alt="" loading="lazy" style="--x:<?= $x ?>;--y:<?= $y ?>;--w:<?= max(16, min(600, (int)$s['fl' . $n . '_w'])) ?>px;--r:<?= $r ?>;--d:<?= $d ?>">
<?php endforeach; ?>
      </div>
<?php endforeach; ?>
    </div>

    <div class="hero__shots" aria-hidden="true">
      <div class="hero__par">
<?php foreach ($slides as $i => $s): ?>
        <img class="shot<?= $s['shot_tall'] ? ' shot--tall' : '' ?><?= $i === 0 ? ' is-on' : '' ?>" data-i="<?= $i ?>" <?= img_attrs((string)$s['shot']) ?> alt=""<?= $i ? ' loading="lazy"' : '' ?>>
<?php endforeach; ?>
      </div>
    </div>

    <div class="wrap hero__ui">
      <div class="hero__copy">
        <h1 class="sr"><?= e(setting('hero_h1', setting('site_name', 'UCF'))) ?></h1>
        <div class="scenes">
<?php foreach ($slides as $i => $s): $pills = lines_to_array($s['pills']); ?>
          <article class="scene<?= $i === 0 ? ' is-on' : '' ?>" data-i="<?= $i ?>"<?= $i ? ' aria-hidden="true"' : '' ?>>
<?php if ($s['kicker'] !== ''): ?>            <p class="scene__k"><?= e($s['kicker']) ?></p>
<?php endif; ?>
            <h2 class="scene__t"><span><?= e($s['title']) ?></span></h2>
<?php if ($s['tagline'] !== ''): ?>            <p class="scene__tag"><?= e($s['tagline']) ?></p>
<?php endif; ?>
<?php if ($s['text'] !== ''): ?>            <p class="scene__d"><?= e($s['text']) ?></p>
<?php endif; ?>
<?php if ($pills): ?>            <ul class="scene__pills"><?php foreach ($pills as $p): ?><li><?= e($p) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<?php if ($s['volume'] !== ''): ?>            <p class="scene__v"><?= str_replace('|', '<i>|</i>', e($s['volume'])) ?></p>
<?php endif; ?>
          </article>
<?php endforeach; ?>
        </div>
      </div>

<?php if ($showBuild): ?>
      <aside class="build" aria-label="<?= e(t('Sorğu qur')) ?>">
        <p class="build__h"><?= e(setting('build_title', t('Sorğunu qur'))) ?> <b id="bName"><?= e($slides[0]['name']) ?></b></p>
<?php foreach ($segs as $k => [$lbl, $opts]): if (!$opts) continue; ?>
        <div class="build__g">
          <span><?= e($lbl) ?></span>
          <div class="seg" data-name="<?= $k ?>"><?php foreach ($opts as $j => $o): ?><button<?= $j === 0 ? ' class="is-on"' : '' ?> type="button"><?= e($o) ?></button><?php endforeach; ?></div>
        </div>
<?php endforeach; ?>
        <div class="build__f">
          <div class="step-n"><button type="button" data-d="-1" aria-label="<?= e(t('Azalt')) ?>"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></button><output id="bQty">1</output><button type="button" data-d="1" aria-label="<?= e(t('Artır')) ?>"><svg viewBox="0 0 24 24"><path d="m6 15 6-6 6 6"/></svg></button></div>
          <button class="build__add" type="button" id="bAdd"><?= e(t('Sorğuya əlavə et')) ?></button>
        </div>
        <p class="build__list" id="bList" hidden></p>
      </aside>
<?php endif; ?>
    </div>

    <div class="hero__nav">
      <button class="arr" type="button" data-d="-1" aria-label="<?= e(t('Əvvəlki məhsul')) ?>"><svg viewBox="0 0 24 24"><path d="m14 6-6 6 6 6"/></svg></button>
      <div class="sw" role="tablist" aria-label="<?= e(t('Məhsul seç')) ?>">
<?php foreach ($slides as $i => $s): ?>
        <button class="sw__b<?= $i === 0 ? ' is-on' : '' ?>" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-i="<?= $i ?>" data-bg="<?= e(hex_color($s['bg'])) ?>" data-name="<?= e($s['name']) ?>" style="--c:<?= e(hex_color($s['bg'])) ?>" aria-label="<?= e($s['name']) ?>"><img src="<?= e(media_url($s['swatch'] ?: $s['shot'])) ?>" alt=""></button>
<?php endforeach; ?>
      </div>
      <button class="arr" type="button" data-d="1" aria-label="<?= e(t('Növbəti məhsul')) ?>"><svg viewBox="0 0 24 24"><path d="m10 6 6 6-6 6"/></svg></button>
      <span class="hero__hint"><?= e(t('Sürüşdürün')) ?></span>
    </div>
  </section>
<?php endif; ?>

<?php if ($ticker): ?>
  <section class="hero-after">
    <div class="ticker" aria-hidden="true">
      <div class="ticker__track">
        <?php for ($k = 0; $k < 2; $k++) foreach ($ticker as $tw) echo '<span>' . e($tw) . '</span><i></i>'; ?>

      </div>
    </div>
  </section>
<?php endif; ?>

<?php if (setting('show_about', '1') === '1'): $aImg = setting('about_image'); $aPh = setting('about_photo'); ?>
  <section class="sec about" id="haqqimizda">
    <div class="wrap about__grid">
      <div class="about__media rv">
<?php if ($aImg): ?>
        <figure class="about__main"><img <?= img_attrs($aImg) ?> loading="lazy" alt="<?= e(setting('about_title')) ?>"></figure>
<?php endif; ?>
<?php if ($aPh): ?>
        <figure class="polaroid polaroid--orchard">
          <img <?= img_attrs($aPh) ?> loading="lazy" alt="<?= e(setting('about_photo_caption')) ?>">
<?php if (setting('about_photo_caption') !== ''): ?>          <figcaption><?= e(setting('about_photo_caption')) ?></figcaption>
<?php endif; ?>
        </figure>
<?php endif; ?>
      </div>
      <div class="about__copy">
        <p class="eyebrow rv"><i class="seed" aria-hidden="true"></i><?= e(setting('about_kicker')) ?></p>
        <h2 class="h2 rv"><?= title_em(setting('about_title'), setting('about_title_em')) ?></h2>
<?php if (setting('about_lead') !== ''): ?>        <p class="lead rv"><?= nl2br(e(setting('about_lead'))) ?></p>
<?php endif; ?>
<?php foreach (preg_split('/\R{2,}/', trim(setting('about_text'))) as $para): if (trim($para) === '') continue; ?>
        <p class="rv"><?= nl2br(e(trim($para))) ?></p>
<?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php if (setting('show_lines', '1') === '1' && $lines): ?>
  <section class="sec lines" id="mehsullar">
    <div class="wrap">
      <div class="sec__head">
        <div>
          <p class="eyebrow rv"><i class="seed" aria-hidden="true"></i><?= e(setting('lines_kicker')) ?></p>
          <h2 class="h2 rv"><?= title_em(setting('lines_title'), setting('lines_title_em')) ?></h2>
        </div>
<?php if (setting('lines_note') !== ''): ?>        <p class="sec__note rv"><?= e(setting('lines_note')) ?></p>
<?php endif; ?>
      </div>
      <div class="lines__grid">
<?php foreach ($lines as $l): ?>
        <article class="line rv">
<?php if ($l['image']): ?>          <div class="line__img"><img <?= img_attrs($l['image']) ?> loading="lazy" alt="<?= e($l['title']) ?>"></div>
<?php endif; ?>
          <div class="line__body">
<?php if ($l['tag'] !== ''): ?>            <p class="line__tag"><?= e($l['tag']) ?></p>
<?php endif; ?>
            <h3><?= e($l['title']) ?></h3>
            <p><?= e($l['text']) ?></p>
          </div>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php if (setting('show_ujar', '1') === '1' && $products): ?>
  <section class="ujar" id="ujar">
    <div class="wrap">
      <div class="ujar__head">
        <img class="ujar__logo rv" src="<?= e(media_url(setting('ujar_logo', 'assets/img/ujar-logo-reversed.svg'))) ?>" width="64" height="115" alt="Ujar">
        <div>
          <p class="eyebrow eyebrow--light rv"><i class="seed" aria-hidden="true"></i><?= e(setting('ujar_kicker')) ?></p>
          <h2 class="h2 h2--light rv"><?= title_em(setting('ujar_title'), setting('ujar_title_em')) ?></h2>
        </div>
<?php if (setting('ujar_intro') !== ''): ?>        <p class="ujar__intro rv"><?= e(setting('ujar_intro')) ?></p>
<?php endif; ?>
      </div>
      <div class="ujar__grid">
<?php foreach ($products as $p): $meta = lines_to_array($p['meta']); ?>
        <article class="prod rv">
          <div class="prod__img"><img <?= img_attrs($p['image']) ?> loading="lazy" alt="<?= e($p['title']) ?>"></div>
          <div class="prod__body">
<?php if ($p['badge'] !== ''): ?>            <span class="badge<?= $p['badge_style'] === 'ice' ? ' badge--ice' : '' ?>"><?= e($p['badge']) ?></span>
<?php endif; ?>
            <h3><?= e($p['title']) ?></h3>
            <p><?= e($p['text']) ?></p>
<?php if ($meta): ?>            <ul class="prod__meta"><?php foreach ($meta as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
          </div>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php if (setting('show_frozen', '1') === '1'): $uses = setting_lines('frozen_uses'); ?>
  <section class="sec frozen">
    <div class="wrap frozen__grid">
      <div class="frozen__copy">
        <p class="eyebrow eyebrow--ice rv"><svg class="flake" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M4.9 6l14.2 12M19.1 6 4.9 18M9 3.5l3 2.5 3-2.5M9 20.5l3-2.5 3 2.5"/></svg><?= e(setting('frozen_kicker')) ?></p>
        <h2 class="h2 h2--ice rv"><?= title_em(setting('frozen_title'), setting('frozen_title_em')) ?></h2>
        <p class="rv"><?= e(setting('frozen_text')) ?></p>
<?php if ($uses): ?>
        <ul class="uses rv" aria-label="<?= e(t('İstifadə yerləri')) ?>"><?php foreach ($uses as $u): ?><li><?= e($u) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<?php if (setting('frozen_note') !== ''): ?>        <p class="frozen__note rv"><?= e(setting('frozen_note')) ?></p>
<?php endif; ?>
      </div>
      <div class="frozen__media">
<?php foreach (['a' => 'frozen_img1', 'b' => 'frozen_img2', 'c' => 'frozen_img3'] as $cls => $key): $fi = setting($key); if (!$fi) continue; ?>
        <figure class="polaroid polaroid--<?= $cls ?> rv"><img <?= img_attrs($fi) ?> loading="lazy" alt=""></figure>
<?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php if (setting('show_process', '1') === '1' && $steps): ?>
  <section class="sec process" id="istehsal">
    <div class="wrap">
      <div class="sec__head sec__head--center">
        <p class="eyebrow rv"><i class="seed" aria-hidden="true"></i><?= e(setting('process_kicker')) ?></p>
        <h2 class="h2 rv"><?= title_em(setting('process_title'), setting('process_title_em')) ?></h2>
      </div>
      <div class="steps">
<?php foreach ($steps as $st): ?>
        <article class="step rv">
          <span class="step__ic"><?= step_icon((string)$st['icon']) ?></span>
          <h3><?= e($st['title']) ?></h3>
          <p><?= e($st['text']) ?></p>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php require ROOT . '/templates/partials/coop.php'; ?>

<?php if (setting('show_news', '1') === '1'): ?>
  <section class="news">
    <div class="wrap news__in">
      <div>
        <h2 class="news__title"><?= e(setting('news_title')) ?></h2>
        <p><?= e(setting('news_text')) ?></p>
      </div>
      <form class="news__form" id="news" novalidate>
        <label class="sr" for="news-email"><?= e(t('E-poçt ünvanı')) ?></label>
        <input id="news-email" name="email" type="email" placeholder="<?= e(t('E-poçt ünvanınız')) ?>" autocomplete="email" required>
        <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <button class="btn btn--wine" type="submit"><?= e(t('Abunə olun')) ?></button>
      </form>
    </div>
  </section>
<?php endif; ?>
