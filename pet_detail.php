<?php $title = $pet['nama']; $heading = e($pet['nama']);
$sub = e($pet['jenis']) . ' · ' . e($pet['ras']) . ' · milik <a href="' . e(url('/pemilik/' . $pet['owner_id'])) . '"><b>' . e($pet['owner_nama']) . '</b></a>';
ob_start(); ?>
<a class="btn" href="<?= e(url('/hewan/' . $pet['id'] . '/edit')) ?>"><?= icon('edit', 16) ?> Ubah</a>
<a class="btn btn-primary" href="<?= e(url('/checkin?owner_id=' . $pet['owner_id'] . '&pet_id=' . $pet['id'])) ?>"><?= icon('plus', 16) ?> Check-In</a>
<?php $actions = ob_get_clean(); ?>
<div class="grid g2">
  <div class="stack">
    <div class="card">
      <div class="profile"><div class="avatar"><?= e(mb_substr($pet['nama'], 0, 1)) ?></div><div><h3><?= e($pet['nama']) ?></h3><span class="muted"><?= (int)$pet['umur'] ?> tahun · <?= e($pet['berat_kg']) ?> kg</span></div></div>
      <dl class="kv"><dt>Jenis</dt><dd><?= e($pet['jenis']) ?></dd><dt>Ras</dt><dd><?= e($pet['ras']) ?></dd><dt>Pemilik</dt><dd><?= e($pet['owner_nama']) ?> (<?= e($pet['telepon']) ?>)</dd><dt>Catatan</dt><dd><?= e($pet['catatan'] ?: '-') ?></dd></dl>
      <form method="post" action="<?= e(url('/hewan/' . $pet['id'] . '/hapus')) ?>" data-confirm="Hapus hewan ini?" style="margin-top:16px"><?= csrf_field() ?><button class="btn btn-danger btn-sm"><?= icon('trash', 14) ?> Hapus hewan</button></form>
    </div>
    <div class="card"><div class="card-head"><h3>Riwayat Kunjungan</h3></div>
      <div class="table-wrap"><table class="table"><tbody>
      <?php foreach ($visits as $v): ?><tr><td><div class="cell-main"><?= e(tgl($v['jadwal'])) ?></div><div class="cell-sub"><?= e($v['layanan'] ?: $v['tipe']) ?></div></td><td class="right"><?= e(rupiah($v['total_biaya'])) ?></td><td><?= status_badge($v['status']) ?></td></tr><?php endforeach; ?>
      <?php if (!$visits): ?><tr><td class="empty">Belum ada kunjungan.</td></tr><?php endif; ?></tbody></table></div></div>
  </div>
  <div class="card">
    <div class="card-head"><h3>Catatan Kesehatan</h3></div>
    <form method="post" action="<?= e(url('/hewan/' . $pet['id'] . '/kesehatan')) ?>" style="margin-bottom:18px"><?= csrf_field() ?>
      <div class="form-grid">
        <div class="field"><label>Jenis</label><select name="jenis"><option>Vaksin</option><option>Obat Cacing</option><option>Anti Kutu</option><option>Pemeriksaan</option></select></div>
        <div class="field"><label>Nama</label><input type="text" name="nama" placeholder="mis. Vaksin Rabies" required></div>
        <div class="field"><label>Tanggal</label><input type="date" name="tanggal" value="<?= e($today) ?>" required></div>
        <div class="field"><label>Jatuh tempo berikutnya</label><input type="date" name="jatuh_tempo"></div>
        <div class="field full"><label>Catatan</label><input type="text" name="catatan"></div>
      </div><button class="btn btn-primary btn-sm"><?= icon('plus', 14) ?> Tambah catatan</button>
    </form>
    <div class="items">
    <?php foreach ($health as $h): ?>
      <div class="item"><div class="grow"><div class="ttl"><?= e($h['nama']) ?> <span class="badge"><?= e($h['jenis']) ?></span></div>
        <div class="muted small"><?= e(tgl($h['tanggal'])) ?><?= $h['jatuh_tempo'] ? ' · berikutnya ' . e(tgl($h['jatuh_tempo'])) : '' ?><?= $h['catatan'] ? ' · ' . e($h['catatan']) : '' ?></div></div>
        <form class="inline" method="post" action="<?= e(url('/kesehatan/' . $h['id'] . '/hapus')) ?>" data-confirm="Hapus catatan ini?"><?= csrf_field() ?><button class="btn btn-sm btn-icon btn-danger"><?= icon('x', 14) ?></button></form></div>
    <?php endforeach; ?>
    <?php if (!$health): ?><div class="empty">Belum ada catatan kesehatan.</div><?php endif; ?>
    </div>
  </div>
</div>
