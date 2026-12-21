<?php $title = 'Laporan'; $heading = 'Laporan'; $sub = 'Pendapatan ' . e(tgl($awal)) . ' – ' . e(tgl($akhir));
ob_start(); ?><a class="btn" href="<?= e(url('/laporan/export.csv?dari=' . $awal . '&sampai=' . $akhir)) ?>"><?= icon('download', 16) ?> Unduh CSV</a><?php $actions = ob_get_clean(); ?>
<div class="card mb"><form class="filters" method="get"><input type="date" name="dari" value="<?= e($awal) ?>"><span class="muted">s/d</span><input type="date" name="sampai" value="<?= e($akhir) ?>"><button class="btn btn-primary">Terapkan</button></form></div>
<div class="grid g4 mb">
  <div class="stat featured"><div class="ic"><?= icon('wallet') ?></div><div class="lbl">Total Pendapatan</div><div class="num" style="font-size:20px;margin-top:6px"><?= e(rupiah($ring['t'])) ?></div></div>
  <div class="stat"><div class="ic"><?= icon('receipt') ?></div><div class="lbl">Jumlah Invoice</div><div class="num"><?= (int)$ring['n'] ?></div></div>
  <div class="stat"><div class="ic"><?= icon('paw') ?></div><div class="lbl">Hewan Dilayani</div><div class="num"><?= (int)$hewanN ?></div></div>
  <div class="stat"><div class="ic"><?= icon('scissors') ?></div><div class="lbl">Total Diskon</div><div class="num" style="font-size:20px;margin-top:6px"><?= e(rupiah($ring['d'])) ?></div></div>
</div>
<div class="grid g2">
  <div class="card"><div class="card-head"><h3>Pendapatan per Hari</h3></div>
    <?php if ($harian): ?><div class="bars"><?php foreach ($harian as $h): ?><div class="bar"><span><?= (int)round($h['t'] / 1000) ?>k</span><div class="col"><i style="height:<?= max(3, (int)round($h['t'] * 100 / $mx)) ?>%"></i></div><b><?= e(substr($h['d'], 8, 2) . '/' . substr($h['d'], 5, 2)) ?></b></div><?php endforeach; ?></div>
    <?php else: ?><div class="empty">Tidak ada transaksi pada periode ini.</div><?php endif; ?></div>
  <div class="stack">
    <div class="card"><div class="card-head"><h3>Rincian Pendapatan</h3></div>
      <div class="r-line"><span>Penitipan</span><b><?= e(rupiah($perTipe['Penitipan'] ?? 0)) ?></b></div>
      <div class="r-line"><span>Layanan grooming</span><b><?= e(rupiah($perTipe['Layanan'] ?? 0)) ?></b></div>
      <div class="r-line"><span>Produk toko</span><b><?= e(rupiah($perTipe['Produk'] ?? 0)) ?></b></div></div>
    <div class="card"><div class="card-head"><h3>Layanan Terlaris</h3></div>
      <?php foreach ($top as $t): ?><div class="r-line"><span><?= e($t['deskripsi']) ?> <span class="muted small">×<?= (int)$t['qty'] ?></span></span><b><?= e(rupiah($t['s'])) ?></b></div><?php endforeach; ?>
      <?php if (!$top): ?><div class="empty">Belum ada data.</div><?php endif; ?></div>
  </div>
</div>
