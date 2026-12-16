<?php
defined('ROOT') || exit;
/** Əməkdaşlıq / əlaqə bloku (ana səhifədə və əlavə səhifələrdə) */
$cPhone = setting('phone');
$cPhone2 = setting('phone2');
$cEmail = setting('email');
$cAddr = setting('address');
$cMap = setting('map_url');
$cHours = pairs(setting('hours'));
$cTopics = setting_lines('form_topics');
$telSvg = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.2 15.2 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg>';
?>
  <section class="sec coop" id="emekdasliq">
    <div class="wrap">
      <div class="coop__card">
        <div class="coop__info" id="elaqe">
<?php if (setting('coop_kicker') !== ''): ?>          <p class="eyebrow eyebrow--light"><i class="seed" aria-hidden="true"></i><?= e(setting('coop_kicker')) ?></p>
<?php endif; ?>
          <h2 class="h2 h2--light"><?= title_em(setting('coop_title'), setting('coop_title_em')) ?></h2>
<?php if (setting('coop_lede') !== ''): ?>          <p class="coop__lede"><?= e(setting('coop_lede')) ?></p>
<?php endif; ?>

          <ul class="contacts">
<?php if ($cPhone): ?>
            <li>
              <span class="contacts__ic"><?= $telSvg ?></span>
              <div><?php if (setting('phone_label') !== ''): ?><small><?= e(setting('phone_label')) ?></small><?php endif; ?><a href="<?= e(tel_href($cPhone)) ?>"><?= e($cPhone) ?></a></div>
            </li>
<?php endif; ?>
<?php if ($cPhone2): ?>
            <li>
              <span class="contacts__ic"><?= $telSvg ?></span>
              <div><?php if (setting('phone2_label') !== ''): ?><small><?= e(setting('phone2_label')) ?></small><?php endif; ?><a href="<?= e(tel_href($cPhone2)) ?>"><?= e($cPhone2) ?></a></div>
            </li>
<?php endif; ?>
<?php if ($cEmail): ?>
            <li>
              <span class="contacts__ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v12H3z"/><path d="m3 7 9 6 9-6"/></svg></span>
              <div><small><?= e(t('E-poçt')) ?></small><a href="mailto:<?= e($cEmail) ?>"><?= e($cEmail) ?></a></div>
            </li>
<?php endif; ?>
<?php if ($cAddr): ?>
            <li>
              <span class="contacts__ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
              <div><small><?= e(t('Ünvan')) ?></small><?php if ($cMap): ?><a href="<?= e($cMap) ?>" target="_blank" rel="noopener"><?= e($cAddr) ?></a><?php else: ?><span><?= e($cAddr) ?></span><?php endif; ?></div>
            </li>
<?php endif; ?>
          </ul>

<?php if ($cHours): ?>
          <dl class="hours">
<?php foreach ($cHours as [$d, $h]): ?>
            <div><dt><?= e($d) ?></dt><dd><?= e($h) ?></dd></div>
<?php endforeach; ?>
          </dl>
<?php endif; ?>
        </div>

        <form class="form" id="form" method="post" action="<?= e(base_path() . lang_prefix() . '/sorgu') ?>" novalidate>
<?php if ($cTopics): ?>
          <fieldset class="form__topics">
            <legend><?= e(t('Nə ilə maraqlanırsınız?')) ?></legend>
<?php foreach ($cTopics as $k => $tp): ?>
            <label><input type="checkbox" name="topic[]" value="<?= e($tp) ?>"<?= $k === 0 ? ' checked' : '' ?>><span><?= e($tp) ?></span></label>
<?php endforeach; ?>
          </fieldset>
<?php endif; ?>
          <div class="form__row">
            <label class="field"><span><?= e(t('Adınız')) ?></span><input name="name" autocomplete="name" required maxlength="190" placeholder="<?= e(t('Ad, soyad')) ?>"></label>
            <label class="field"><span><?= e(t('Şirkət')) ?></span><input name="company" autocomplete="organization" maxlength="190" placeholder="<?= e(t('İstəyə bağlı')) ?>"></label>
          </div>
          <div class="form__row">
            <label class="field"><span><?= e(t('Telefon')) ?></span><input name="phone" type="tel" autocomplete="tel" required maxlength="60" placeholder="+994"></label>
            <label class="field"><span><?= e(t('E-poçt')) ?></span><input name="email" type="email" autocomplete="email" maxlength="190" placeholder="<?= e(t('ad@sirket.az')) ?>"></label>
          </div>
          <label class="field"><span><?= e(t('Mesaj')) ?></span><textarea name="msg" rows="4" maxlength="5000" placeholder="<?= e(t('Həcm, qablaşdırma, çatdırılma yeri...')) ?>"></textarea></label>
          <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
          <button class="btn btn--wine btn--lg btn--block" type="submit"><?= e(t('Sorğunu göndər')) ?>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h13m-5-6 6 6-6 6"/></svg></button>
          <p class="form__err" role="alert" hidden></p>
          <p class="form__ok" role="status" hidden><?= e(setting('form_ok', t('Təşəkkür edirik! Sorğunuz qəbul olundu, tezliklə sizinlə əlaqə saxlayacağıq.'))) ?></p>
        </form>
      </div>
    </div>
  </section>
