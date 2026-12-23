<?php $t = $owner ? 'Ubah Pemilik' : 'Tambah Pemilik'; $title = $t; $heading = $t;
$f = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : ($owner ?: []); ?>
<div class="card" style="max-width:720px">
  <form method="post">
    <?= csrf_field() ?>
    <div class="form-grid">
      <div class="field"><label>Nama lengkap</label><input type="text" name="nama" value="<?= e($f['nama'] ?? '') ?>" required></div>
      <div class="field"><label>Telepon</label><input type="tel" name="telepon" value="<?= e($f['telepon'] ?? '') ?>" required></div>
      <div class="field full"><label>Email (opsional)</label><input type="email" name="email" value="<?= e($f['email'] ?? '') ?>"></div>
      <div class="field full"><label>Alamat</label><textarea name="alamat"><?= e($f['alamat'] ?? '') ?></textarea></div>
    </div>
    <div class="row"><button class="btn btn-primary">Simpan</button><a class="btn" href="<?= e(url('/pemilik')) ?>">Batal</a></div>
  </form>
</div>
