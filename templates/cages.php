<?php $title = 'Kandang'; $heading = 'Kandang'; $sub = 'Kapasitas penitipan'; ?>
<div class="dash" style="grid-template-columns:minmax(0,1fr) 340px">
  <div class="card"><div class="table-wrap"><table class="table">
    <thead><tr><th>Nomor</th><th>Untuk</th><th>Status</th><th>Penghuni</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $c): ?><tr>
      <td class="cell-main"><?= e($c['nomor']) ?></td><td><?= e($c['jenis_hewan']) ?></td>
      <td><span class="badge <?= $c['status'] === 'Terisi' ? 'b-warn' : 'b-success' ?>"><?= e($c['status']) ?></span></td><td><?= e($c['penghuni'] ?: '-') ?></td>
      <td class="actions"><a class="btn btn-sm btn-icon" href="<?= e(url('/kandang?edit=' . $c['id'])) ?>"><?= icon('edit', 16) ?></a><?= del_form(url('/kandang/' . $c['id'] . '/hapus'), 'Hapus kandang ini?') ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="5" class="empty">Belum ada kandang.</td></tr><?php endif; ?>
  </tbody></table></div></div>
  <div class="card"><div class="card-head"><h3><?= $edit ? 'Ubah' : 'Tambah' ?> Kandang</h3></div>
    <form method="post" action="<?= e(url('/kandang')) ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
      <div class="field"><label>Nomor kandang</label><input type="text" name="nomor" value="<?= e($edit['nomor'] ?? '') ?>" placeholder="K-04" required></div>
      <div class="field"><label>Jenis hewan</label><select name="jenis_hewan"><?php foreach (JENIS_HEWAN as $j): ?><option <?= selected($edit && $edit['jenis_hewan'] === $j) ?>><?= e($j) ?></option><?php endforeach; ?></select></div>
      <div class="row"><button class="btn btn-primary">Simpan</button><?php if ($edit): ?><a class="btn" href="<?= e(url('/kandang')) ?>">Batal</a><?php endif; ?></div>
    </form></div>
</div>
