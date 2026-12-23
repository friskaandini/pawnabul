<?php
$cur = '/' . trim(substr(rawurldecode((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)), strlen(base_dir())), '/');
$title = $title ?? 'Dashboard';
$heading = $heading ?? '';
$sub = $sub ?? '';
$actions = $actions ?? '';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · PAWNABUL</title>
<link rel="icon" href="<?= e(asset('img/favicon.png')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <div class="brand"><img src="<?= e(asset('img/logo.png')) ?>" alt="">PAWNABUL</div>
    <nav class="nav">
      <?php foreach (NAV as [$label, $items]): ?>
        <?php if ($label !== 'Admin' || $user['role'] === 'Admin'): ?>
        <div class="nav-label"><?= e($label) ?></div>
        <?php foreach ($items as [$text, $path, $ic]): ?>
          <?php $act = $path === '/' ? $cur === '/' : strpos($cur, $path) === 0; ?>
          <a href="<?= e(url($path)) ?>" class="<?= $act ? 'active' : '' ?>"><?= icon($ic) ?><?= e($text) ?></a>
        <?php endforeach; ?>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <div class="side-card">
      <h4>Okupansi Kandang</h4>
      <p><?= (int)$occ_terisi ?> dari <?= (int)$occ_total ?> kandang terisi</p>
      <div class="meter"><i style="width:<?= $occ_total ? (int)round($occ_terisi * 100 / $occ_total) : 0 ?>%"></i></div>
      <a class="btn btn-light btn-sm btn-block" href="<?= e(url('/checkin')) ?>"><?= icon('plus', 16) ?> Check-In</a>
    </div>
  </aside>
  <div class="main">
    <header class="topbar">
      <div class="row">
        <button class="btn btn-icon menu-btn" id="menu-btn" type="button"><?= icon('menu') ?></button>
        <div><h1><?= $heading ?></h1><div class="sub"><?= $sub ?></div></div>
      </div>
      <div class="top-right">
        <?= $actions ?>
        <div class="chip date"><?= icon('calendar', 16) ?> <?= e(tgl($today)) ?></div>
        <div class="user-chip">
          <div class="avatar"><?= e(mb_strtoupper(mb_substr($user['nama'], 0, 1))) ?></div>
          <div><b><?= e($user['nama']) ?></b><span><?= e($user['role']) ?></span></div>
          <form method="post" action="<?= e(url('/logout')) ?>" class="inline">
            <?= csrf_field() ?>
            <button class="btn btn-icon" title="Keluar" style="background:transparent"><?= icon('logout', 18) ?></button>
          </form>
        </div>
      </div>
    </header>
    <?php foreach (take_flash() as [$cat, $msg]): ?>
      <div class="flash <?= e($cat) ?>"><?= icon($cat === 'success' ? 'check' : 'x', 18) ?> <?= e($msg) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
  </div>
</div>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
