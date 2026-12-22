<?php $title = 'Check-In'; $heading = 'Check-In'; $sub = 'Pilih pemilik, lalu centang hewan yang datang — bisa lebih dari satu'; ?>
<div class="card mb">
  <form method="get" action="<?= e(url('/checkin')) ?>" class="filters">
    <div class="field" style="margin:0;min-width:280px"><label>Pemilik</label>
      <select name="owner_id" data-autosubmit><option value="">Pilih pemilik…</option>
      <?php foreach ($owners as $o): ?><option value="<?= (int)$o['id'] ?>" <?= selected($owner && (int)$o['id'] === (int)$owner['id']) ?>><?= e($o['nama']) ?></option><?php endforeach; ?></select></div>
    <noscript><button class="btn">Pilih</button></noscript>
    <a class="btn" style="align-self:flex-end" href="<?= e(url('/pemilik/baru')) ?>"><?= icon('plus', 14) ?> Pemilik baru</a>
  </form>
</div>
<?php if ($owner): ?>
<form method="post" action="<?= e(url('/checkin')) ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="owner_id" value="<?= (int)$owner['id'] ?>">
  <div class="card mb">
    <div class="card-head"><h3>Waktu &amp; Petugas</h3></div>
    <div class="form-grid" style="grid-template-columns:repeat(3,minmax(0,1fr))">
      <div class="field"><label>Tanggal masuk</label><input type="date" name="tanggal" value="<?= e($now->format('Y-m-d')) ?>" required></div>
      <div class="field"><label>Jam</label><input type="time" name="jam" value="<?= e($now->format('H:i')) ?>" required></div>
      <div class="field"><label>Groomer / petugas</label><select name="groomer_id"><option value="">-</option><?php foreach ($groomers as $g): ?><option value="<?= (int)$g['id'] ?>"><?= e($g['nama']) ?></option><?php endforeach; ?></select></div>
      <div class="field full" style="grid-column:1/-1"><label>Catatan</label><input type="text" name="catatan" placeholder="Opsional"></div>
    </div>
  </div>
  <div class="card mb">
    <div class="card-head"><h3>Hewan milik <?= e($owner['nama']) ?></h3><span class="muted small"><?= count($pets) ?> hewan terdaftar</span></div>
    <?php foreach ($pets as $p): $pid = (int)$p['id']; ?>
    <div class="pet-pick" data-tipe="Grooming">
      <div class="top">
        <label><input type="checkbox" name="pet_ids[]" value="<?= $pid ?>" <?= checked(($selPet === $pid) || count($pets) === 1) ?>>
          <div class="dot"><?= e(mb_substr($p['nama'], 0, 1)) ?></div><div><b><?= e($p['nama']) ?></b><div class="muted small"><?= e($p['jenis']) ?> · <?= e($p['ras']) ?> · <?= e($p['berat_kg']) ?> kg</div></div></label>
        <select name="tipe_<?= $pid ?>" data-tipe style="width:auto"><option value="Grooming">Grooming</option><option value="Penitipan">Penitipan</option><option value="Keduanya">Grooming + Penitipan</option></select>
      </div>
      <div class="body">
        <div class="field"><label>Layanan</label>
          <div class="svc-grid"><?php foreach ($services as $s): ?><label class="svc"><input type="checkbox" name="layanan_<?= $pid ?>[]" value="<?= (int)$s['id'] ?>"><?= e($s['nama']) ?><small><?= e(rupiah($s['harga'])) ?></small></label><?php endforeach; ?></div></div>
        <div class="hotel-only"><div class="form-grid">
          <div class="field"><label>Kandang (<?= e($p['jenis']) ?>)</label>
            <select name="cage_<?= $pid ?>">
            <?php $n = 0; foreach ($cages as $c): if ($c['jenis_hewan'] !== $p['jenis']) { continue; } $n++; ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nomor']) ?></option><?php endforeach; ?>
            <?php if ($n === 0): ?><option value="">Tidak ada kandang kosong</option><?php endif; ?></select></div>
          <div class="field"><label>Lama menginap (hari)</label><input type="number" name="hari_<?= $pid ?>" min="1" max="60" value="1"></div>
        </div></div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if (!$pets): ?><div class="empty">Pemilik ini belum punya hewan. <a href="<?= e(url('/hewan/baru?owner_id=' . $owner['id'])) ?>"><b>Tambah hewan</b></a></div><?php endif; ?>
    <p class="muted small" style="margin:6px 0 0">Tarif penitipan: Rp 30.000/hari dasar (anjing &gt; 10 kg +Rp 25.000/hari, kelinci −Rp 5.000/hari). Total dihitung otomatis.</p>
  </div>
  <?php if ($pets): ?><div class="row"><button class="btn btn-primary">Proses Check-In</button><a class="btn" href="<?= e(url('/kunjungan')) ?>">Batal</a></div><?php endif; ?>
</form>
<?php endif; ?>
