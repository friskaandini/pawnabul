<?php $title = 'Layanan'; $heading = 'Layanan'; $sub = 'Paket grooming dan perawatan'; ?>
<div class="dash" style="grid-template-columns:minmax(0,1fr) 360px">
  <div class="card"><div class="table-wrap"><table class="table">
    <thead><tr><th>Layanan</th><th>Kategori</th><th>Durasi</th><th class="right">Harga</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $s): ?><tr>
      <td><div class="cell-main"><?= e($s['nama']) ?></div><div class="cell-sub"><?= e($s['deskripsi']) ?></div></td><td><?= e($s['kategori']) ?></td><td><?= (int)$s['durasi_menit'] ?> mnt</td>
      <td class="right nowrap"><?= e(rupiah($s['harga'])) ?></td><td><span class="badge <?= $s['aktif'] ? 'b-success' : '' ?>"><?= $s['aktif'] ? 'Aktif' : 'Nonaktif' ?></span></td>
      <td class="actions"><a class="btn btn-sm btn-icon" href="<?= e(url('/layanan?edit=' . $s['id'])) ?>"><?= icon('edit', 16) ?></a><?= del_form(url('/layanan/' . $s['id'] . '/hapus'), 'Hapus layanan ini?') ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="empty">Belum ada layanan.</td></tr><?php endif; ?>
  </tbody></table></div></div>
  <div class="card"><div class="card-head"><h3><?= $edit ? 'Ubah' : 'Tambah' ?> Layanan</h3></div>
    <form method="post" action="<?= e(url('/layanan')) ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
      <div class="field"><label>Nama</label><input type="text" name="nama" value="<?= e($edit['nama'] ?? '') ?>" required></div>
      <div class="field"><label>Kategori</label><input type="text" name="kategori" value="<?= e($edit['kategori'] ?? 'Grooming') ?>" required></div>
      <div class="form-grid"><div class="field"><label>Harga (Rp)</label><input type="number" min="0" name="harga" value="<?= e($edit['harga'] ?? '') ?>" required></div>
      <div class="field"><label>Durasi (menit)</label><input type="number" min="1" name="durasi_menit" value="<?= e($edit['durasi_menit'] ?? 30) ?>" required></div></div>
      <div class="field"><label>Deskripsi</label><textarea name="deskripsi"><?= e($edit['deskripsi'] ?? '') ?></textarea></div>
      <label class="check mb"><input type="checkbox" name="aktif" <?= checked(!$edit || $edit['aktif']) ?>> Layanan aktif</label>
      <div class="row"><button class="btn btn-primary">Simpan</button><?php if ($edit): ?><a class="btn" href="<?= e(url('/layanan')) ?>">Batal</a><?php endif; ?></div>
    </form></div>
</div>
