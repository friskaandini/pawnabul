<?php $title = 'Produk'; $heading = 'Produk Toko'; $sub = 'Stok makanan, aksesoris, dan perlengkapan'; ?>
<div class="dash" style="grid-template-columns:minmax(0,1fr) 340px">
  <div class="card"><div class="table-wrap"><table class="table">
    <thead><tr><th>Produk</th><th>Kategori</th><th class="right">Harga</th><th>Stok</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $p): $st = (int)$p['stok']; ?><tr>
      <td class="cell-main"><?= e($p['nama']) ?></td><td><?= e($p['kategori']) ?></td><td class="right nowrap"><?= e(rupiah($p['harga'])) ?></td>
      <td><span class="badge <?= $st === 0 ? 'b-danger' : ($st < 5 ? 'b-warn' : 'b-success') ?>"><?= $st ?></span></td>
      <td class="actions"><a class="btn btn-sm btn-icon" href="<?= e(url('/produk?edit=' . $p['id'])) ?>"><?= icon('edit', 16) ?></a><?= del_form(url('/produk/' . $p['id'] . '/hapus'), 'Hapus produk ini?') ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="5" class="empty">Belum ada produk.</td></tr><?php endif; ?>
  </tbody></table></div></div>
  <div class="card"><div class="card-head"><h3><?= $edit ? 'Ubah' : 'Tambah' ?> Produk</h3></div>
    <form method="post" action="<?= e(url('/produk')) ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
      <div class="field"><label>Nama produk</label><input type="text" name="nama" value="<?= e($edit['nama'] ?? '') ?>" required></div>
      <div class="field"><label>Kategori</label><input type="text" name="kategori" value="<?= e($edit['kategori'] ?? 'Umum') ?>"></div>
      <div class="form-grid"><div class="field"><label>Harga (Rp)</label><input type="number" min="0" name="harga" value="<?= e($edit['harga'] ?? '') ?>" required></div>
      <div class="field"><label>Stok</label><input type="number" min="0" name="stok" value="<?= e($edit['stok'] ?? 0) ?>" required></div></div>
      <div class="row"><button class="btn btn-primary">Simpan</button><?php if ($edit): ?><a class="btn" href="<?= e(url('/produk')) ?>">Batal</a><?php endif; ?></div>
    </form></div>
</div>
