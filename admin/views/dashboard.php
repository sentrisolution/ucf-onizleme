<?php
defined('ROOT') || exit;
/** @var array $counts @var int $unread @var array $messages */
$labels = ['slides' => ['Mənşət slaydları', 'image'], 'product_lines' => ['Məhsul istiqamətləri', 'grid'], 'products' => ['Ujar məhsulları', 'star'], 'steps' => ['İstehsal mərhələləri', 'layers'], 'pages' => ['Səhifələr', 'file'], 'subscribers' => ['Abunəçilər', 'mail']];
?>
<div class="cards">
  <a class="stat-card stat-card--accent" href="<?= e(admin_url('messages')) ?>"><?= icon('inbox') ?><div><b><?= $unread ?></b><span>Oxunmamış sorğu</span></div></a>
  <?php foreach ($counts as $k => $n): ?>
    <a class="stat-card" href="<?= e(admin_url('list', ['e' => $k])) ?>"><?= icon($labels[$k][1]) ?><div><b><?= $n ?></b><span><?= e($labels[$k][0]) ?></span></div></a>
  <?php endforeach; ?>
</div>

<div class="grid-2">
  <section class="panel">
    <div class="panel__head"><h2>Son sorğular</h2><a href="<?= e(admin_url('messages')) ?>">Hamısı →</a></div>
    <?php if (!$messages): ?><p class="muted">Hələ sorğu yoxdur.</p><?php endif; ?>
    <ul class="msg-list">
      <?php foreach ($messages as $m): ?>
        <li class="<?= $m['is_read'] ? '' : 'is-unread' ?>"><a href="<?= e(admin_url('message', ['id' => $m['id']])) ?>">
          <b><?= e($m['name']) ?><?= $m['company'] ? ' (' . e($m['company']) . ')' : '' ?></b><span><?= e($m['phone'] ?: $m['email']) ?></span><small><?= e(date('d.m.Y H:i', strtotime($m['created_at']))) ?></small>
        </a></li>
      <?php endforeach; ?>
    </ul>
  </section>
  <section class="panel">
    <div class="panel__head"><h2>Tez keçidlər</h2></div>
    <div class="quick">
      <a href="<?= e(admin_url('list', ['e' => 'slides'])) ?>"><?= icon('image') ?>Mənşət slaydları</a>
      <a href="<?= e(admin_url('list', ['e' => 'products'])) ?>"><?= icon('star') ?>Ujar məhsulları</a>
      <a href="<?= e(admin_url('settings')) ?>#sections"><?= icon('pen') ?>Bölmə mətnləri</a>
      <a href="<?= e(admin_url('settings')) ?>#contact"><?= icon('phone') ?>Əlaqə məlumatları</a>
      <a href="<?= e(admin_url('list', ['e' => 'menu_items'])) ?>"><?= icon('menu') ?>Menyu</a>
      <a href="<?= e(admin_url('edit', ['e' => 'pages'])) ?>"><?= icon('plus') ?>Yeni səhifə</a>
      <a href="<?= e(admin_url('media')) ?>"><?= icon('folder') ?>Şəkil yüklə</a>
    </div>
    <div class="panel__head" style="margin-top:22px"><h2>Verilənlər bazası</h2></div>
    <p class="muted small">Sürücü: <b><?= e(DB::$driver === 'sqlite' ? 'SQLite (fayl)' : 'MySQL / MariaDB') ?></b><?php if (DB::$driver !== 'sqlite'): ?> · Baza: <b><?= e(cfg('db')['name'] ?? '') ?></b><br>Bazaya birbaşa baxmaq üçün hostinq panelindəki (cPanel) <b>phpMyAdmin</b> bölməsini açın.<?php endif; ?></p>
  </section>
</div>
