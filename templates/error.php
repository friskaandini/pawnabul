<?php if (!empty($_bare)): ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Error <?= (int)$kode ?> · PAWNABUL</title><link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>"></head>
<body><div class="login" style="grid-template-columns:1fr"><div class="login-form"><div class="login-box">
<h1>Oops, <?= (int)$kode ?></h1><p class="muted"><?= e($pesan) ?></p><a class="btn btn-primary" href="<?= e(url('/login')) ?>">Ke halaman masuk</a>
</div></div></div></body></html>
<?php else: $title = 'Error ' . $kode; $heading = 'Oops, ' . (int)$kode; ?>
<div class="card empty"><h2 style="margin-bottom:8px"><?= e($pesan) ?></h2><a class="btn btn-primary" href="<?= e(url('/')) ?>">Kembali ke Dashboard</a></div>
<?php endif; ?>
