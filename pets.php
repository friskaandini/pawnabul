<?php $title = 'Hewan'; $heading = 'Hewan'; $sub = 'Data seluruh hewan peliharaan';
ob_start(); ?><a class="btn btn-primary" href="<?= e(url('/hewan/baru')) ?>"><?= icon('plus', 16) ?> Tambah Hewan</a><?php $actions = ob_get_clean(); ?>
<div class="card">
  <form class="filters mb" method="get">
    <div class="search"><?= icon('search', 16) ?><input type="text" name="q" value="<?= e($cari) ?>" placeholder="Cari hewan, pemilik, ras"></div>
    <select name="jenis" data-autosubmit><option value="">Semua jenis</option><?php foreach (JENIS_HEWAN as $j): ?><option <?= selected($j === $jenis) ?>><?= e($j) ?></option><?php endforeach; ?></select>
    <button class="btn">Cari</button>
  </form>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Hewan</th><th>Jenis</th><th>Pemilik</th><th>Umur</th><th>Berat</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $p): ?><tr>
      <td><div class="row"><div class="dot"><?= e(mb_substr($p['nama'], 0, 1)) ?></div><div><a class="cell-main" href="<?= e(url('/hewan/' . $p['id'])) ?>"><?= e($p['nama']) ?></a><div class="cell-sub"><?= e($p['ras']) ?></div></div></div></td>
      <td><span class="badge"><?= e($p['jenis']) ?></span></td>
      <td><a href="<?= e(url('/pemilik/' . $p['owner_id'])) ?>"><?= e($p['owner_nama']) ?></a></td>
      <td><?= (int)$p['umur'] ?> th</td><td><?= e($p['berat_kg']) ?> kg</td>
      <td class="actions"><a class="btn btn-sm" href="<?= e(url('/checkin?owner_id=' . $p['owner_id'] . '&pet_id=' . $p['id'])) ?>">Check-In</a><a class="btn btn-sm btn-icon" href="<?= e(url('/hewan/' . $p['id'] . '/edit')) ?>"><?= icon('edit', 16) ?></a></td>
    </tr><?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="empty">Tidak ada hewan ditemukan.</td></tr><?php endif; ?>
  </tbody></table></div>
</div>
