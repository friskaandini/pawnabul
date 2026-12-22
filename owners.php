<?php $title = 'Pemilik'; $heading = 'Pemilik'; $sub = 'Satu pemilik bisa memiliki banyak hewan';
ob_start(); ?><a class="btn btn-primary" href="<?= e(url('/pemilik/baru')) ?>"><?= icon('plus', 16) ?> Tambah Pemilik</a><?php $actions = ob_get_clean(); ?>
<div class="card">
  <form class="filters mb" method="get"><div class="search"><?= icon('search', 16) ?><input type="text" name="q" value="<?= e($cari) ?>" placeholder="Cari nama atau telepon"></div><button class="btn">Cari</button></form>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Pemilik</th><th>Telepon</th><th>Hewan</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $o): ?>
      <tr>
        <td><a href="<?= e(url('/pemilik/' . $o['id'])) ?>" class="cell-main"><?= e($o['nama']) ?></a><div class="cell-sub"><?= e($o['alamat']) ?></div></td>
        <td><?= e($o['telepon']) ?></td>
        <td><span class="badge b-success"><?= (int)$o['jml_hewan'] ?> hewan</span> <span class="cell-sub"><?= e($o['nama_hewan'] ?? '') ?></span></td>
        <td class="actions">
          <a class="btn btn-sm" href="<?= e(url('/checkin?owner_id=' . $o['id'])) ?>">Check-In</a>
          <a class="btn btn-sm btn-icon" href="<?= e(url('/pemilik/' . $o['id'] . '/edit')) ?>" title="Ubah"><?= icon('edit', 16) ?></a>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="4" class="empty">Belum ada data pemilik.</td></tr><?php endif; ?>
    </tbody></table></div>
</div>
