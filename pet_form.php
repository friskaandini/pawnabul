<?php $t = $pet ? 'Ubah Hewan' : 'Tambah Hewan'; $title = $t; $heading = $t;
$f = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : ($pet ?: []); ?>
<div class="card" style="max-width:720px">
  <form method="post">
    <?= csrf_field() ?>
    <div class="form-grid">
      <div class="field full"><label>Pemilik</label>
        <select name="owner_id" required><option value="">Pilih pemilik</option>
        <?php foreach ($owners as $o): ?><option value="<?= (int)$o['id'] ?>" <?= selected((int)$o['id'] === (int)$selOwner) ?>><?= e($o['nama']) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Nama hewan</label><input type="text" name="nama" value="<?= e($f['nama'] ?? '') ?>" required></div>
      <div class="field"><label>Jenis</label><select name="jenis"><?php foreach (JENIS_HEWAN as $j): ?><option <?= selected(($f['jenis'] ?? '') === $j) ?>><?= e($j) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Ras</label><input type="text" name="ras" value="<?= e($f['ras'] ?? '') ?>" required></div>
      <div class="field"><label>Umur (tahun)</label><input type="number" min="0" max="40" name="umur" value="<?= e($f['umur'] ?? '') ?>" required></div>
      <div class="field"><label>Berat (kg)</label><input type="number" step="0.1" min="0.1" name="berat_kg" value="<?= e($f['berat_kg'] ?? '') ?>" required></div>
      <div class="field full"><label>Catatan (alergi, perilaku, dll.)</label><textarea name="catatan"><?= e($f['catatan'] ?? '') ?></textarea></div>
    </div>
    <div class="row"><button class="btn btn-primary">Simpan</button><a class="btn" href="<?= e(url('/hewan')) ?>">Batal</a></div>
  </form>
</div>
