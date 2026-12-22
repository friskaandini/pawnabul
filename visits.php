<?php $title = 'Transaksi'; $heading = 'Transaksi'; $sub = 'Check-in, grooming, dan penitipan hewan';
ob_start(); ?><a class="btn btn-primary" href="<?= e(url('/checkin')) ?>"><?= icon('plus', 16) ?> Check-In</a><?php $actions = ob_get_clean(); ?>
<div class="card">
  <form class="filters mb" method="get">
    <div class="search"><?= icon('search', 16) ?><input type="text" name="q" value="<?= e($cari) ?>" placeholder="Cari hewan atau pemilik"></div>
    <input type="date" name="tanggal" value="<?= e($tanggal) ?>">
    <select name="status" data-autosubmit><option value="">Semua status</option><?php foreach (['Terjadwal', 'Berlangsung', 'Selesai', 'Dibayar', 'Batal'] as $s): ?><option <?= selected($s === $status) ?>><?= e($s) ?></option><?php endforeach; ?></select>
    <button class="btn">Terapkan</button><?php if ($tanggal || $status || $cari): ?><a class="btn" href="<?= e(url('/kunjungan')) ?>">Reset</a><?php endif; ?>
  </form>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Jadwal</th><th>Hewan</th><th>Layanan</th><th>Kandang</th><th class="right">Biaya</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $v): $aksi = url('/kunjungan/' . $v['id'] . '/aksi'); ?><tr>
      <td class="nowrap"><div class="cell-main"><?= e(tgl($v['jadwal'])) ?></div><div class="cell-sub"><?= e(jam($v['jadwal'])) ?><?= $v['lama_hari'] ? ' · ' . (int)$v['lama_hari'] . ' hari' : '' ?></div></td>
      <td><a class="cell-main" href="<?= e(url('/hewan/' . $v['pet_id'])) ?>"><?= e($v['pet_nama']) ?></a><div class="cell-sub"><a href="<?= e(url('/pemilik/' . $v['owner_id'])) ?>"><?= e($v['owner_nama']) ?></a></div></td>
      <td><?= tipe_badge($v['tipe']) ?><div class="cell-sub"><?= e($v['layanan'] ?? '') ?><?= $v['groomer'] ? ' · ' . e($v['groomer']) : '' ?></div></td>
      <td><?= e($v['kandang'] ?: '-') ?></td>
      <td class="right nowrap"><?= e(rupiah($v['total_biaya'])) ?></td>
      <td><?= status_badge($v['status']) ?></td>
      <td class="actions">
        <?php if ($v['status'] === 'Terjadwal'): ?><form class="inline" method="post" action="<?= e($aksi) ?>"><?= csrf_field() ?><input type="hidden" name="aksi" value="mulai"><button class="btn btn-sm btn-primary">Mulai</button></form><?php endif; ?>
        <?php if ($v['status'] === 'Berlangsung'): ?><form class="inline" method="post" action="<?= e($aksi) ?>"><?= csrf_field() ?><input type="hidden" name="aksi" value="selesai"><button class="btn btn-sm">Selesai</button></form><?php endif; ?>
        <?php if (in_array($v['status'], ['Berlangsung', 'Selesai'], true)): ?><a class="btn btn-sm btn-primary" href="<?= e(url('/checkout/' . $v['owner_id'])) ?>">Check-Out</a><?php endif; ?>
        <?php if (in_array($v['status'], ['Terjadwal', 'Berlangsung'], true)): ?><form class="inline" method="post" action="<?= e($aksi) ?>" data-confirm="Batalkan kunjungan ini?"><?= csrf_field() ?><input type="hidden" name="aksi" value="batal"><button class="btn btn-sm btn-danger btn-icon" title="Batalkan"><?= icon('x', 14) ?></button></form><?php endif; ?>
        <?php if ($v['status'] === 'Dibayar' && $v['invoice_id']): ?><a class="btn btn-sm" href="<?= e(url('/invoice/' . $v['invoice_id'])) ?>">Struk</a><?php endif; ?>
      </td></tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="7" class="empty">Tidak ada kunjungan.</td></tr><?php endif; ?>
  </tbody></table></div>
</div>
