<?php $title = $owner['nama']; $heading = e($owner['nama']);
$sub = e($owner['telepon']) . ($owner['email'] ? ' · ' . e($owner['email']) : '');
ob_start(); ?>
<a class="btn" href="<?= e(url('/pemilik/' . $owner['id'] . '/edit')) ?>"><?= icon('edit', 16) ?> Ubah</a>
<a class="btn btn-primary" href="<?= e(url('/checkin?owner_id=' . $owner['id'])) ?>"><?= icon('plus', 16) ?> Check-In</a>
<?php $actions = ob_get_clean(); ?>
<div class="grid g2">
  <div class="card">
    <div class="card-head"><h3>Hewan Peliharaan (<?= count($pets) ?>)</h3><a class="btn btn-sm" href="<?= e(url('/hewan/baru?owner_id=' . $owner['id'])) ?>"><?= icon('plus', 14) ?> Tambah</a></div>
    <div class="items">
    <?php foreach ($pets as $p): ?>
      <a class="item" href="<?= e(url('/hewan/' . $p['id'])) ?>"><div class="dot"><?= e(mb_substr($p['nama'], 0, 1)) ?></div>
        <div class="grow"><div class="ttl"><?= e($p['nama']) ?></div><div class="muted small"><?= e($p['jenis']) ?> · <?= e($p['ras']) ?> · <?= (int)$p['umur'] ?> th · <?= e($p['berat_kg']) ?> kg</div></div></a>
    <?php endforeach; ?>
    <?php if (!$pets): ?><div class="empty">Belum ada hewan.</div><?php endif; ?>
    </div>
    <dl class="kv" style="margin-top:18px"><dt>Alamat</dt><dd><?= e($owner['alamat'] ?: '-') ?></dd><dt>Terdaftar</dt><dd><?= e(tgl($owner['created_at'])) ?></dd></dl>
    <form method="post" action="<?= e(url('/pemilik/' . $owner['id'] . '/hapus')) ?>" data-confirm="Hapus pemilik ini?" style="margin-top:16px">
      <?= csrf_field() ?><button class="btn btn-danger btn-sm"><?= icon('trash', 14) ?> Hapus pemilik</button></form>
  </div>
  <div class="stack">
    <div class="card"><div class="card-head"><h3>Kunjungan Terakhir</h3></div>
      <div class="table-wrap"><table class="table"><tbody>
      <?php foreach ($visits as $v): ?><tr><td><div class="cell-main"><?= e($v['pet_nama']) ?></div><div class="cell-sub"><?= e(tgl($v['jadwal'])) ?> <?= e(jam($v['jadwal'])) ?></div></td><td><?= tipe_badge($v['tipe']) ?></td><td class="right"><?= e(rupiah($v['total_biaya'])) ?></td><td><?= status_badge($v['status']) ?></td></tr><?php endforeach; ?>
      <?php if (!$visits): ?><tr><td class="empty">Belum ada kunjungan.</td></tr><?php endif; ?></tbody></table></div></div>
    <div class="card"><div class="card-head"><h3>Invoice</h3></div>
      <div class="table-wrap"><table class="table"><tbody>
      <?php foreach ($invoices as $i): ?><tr><td><a class="cell-main" href="<?= e(url('/invoice/' . $i['id'])) ?>"><?= e($i['nomor']) ?></a><div class="cell-sub"><?= e(tgl($i['created_at'])) ?></div></td><td><?= e($i['metode']) ?></td><td class="right"><?= e(rupiah($i['total'])) ?></td></tr><?php endforeach; ?>
      <?php if (!$invoices): ?><tr><td class="empty">Belum ada invoice.</td></tr><?php endif; ?></tbody></table></div></div>
  </div>
</div>
