<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk · PAWNABUL</title>
<link rel="icon" href="<?= e(asset('img/favicon.png')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<div class="login">
  <div class="login-form"><div class="login-box">
    <div class="brand"><img src="<?= e(asset('img/logo.png')) ?>" alt="">PAWNABUL</div>
    <h1>Selamat datang</h1>
    <p class="muted" style="margin:0 0 24px">Masuk untuk mengelola salon, penitipan, dan kasir.</p>
    <?php foreach (take_flash() as [$cat, $msg]): ?><div class="flash <?= e($cat) ?>"><?= e($msg) ?></div><?php endforeach; ?>
    <form method="post" action="<?= e(url('/login')) ?>" autocomplete="off">
      <?= csrf_field() ?>
      <div class="field"><label>Username</label><input type="text" name="username" required autofocus></div>
      <div class="field"><label>Password</label><input type="password" name="password" required></div>
      <button class="btn btn-primary btn-block" style="padding:12px">Masuk</button>
    </form>
    <div class="demo"><b>Akun contoh</b><br>Admin: admin / admin123<br>Pegawai: pegawai / pegawai123</div>
  </div></div>
  <div class="login-panel"><div>
    <img src="<?= e(asset('img/logo-white.png')) ?>" alt="">
    <h2>Rawat anabul, rapi urusannya.</h2>
    <p>Jadwal grooming, penitipan, kasir multi-hewan, dan laporan dalam satu dashboard.</p>
  </div></div>
</div>
</body>
</html>
