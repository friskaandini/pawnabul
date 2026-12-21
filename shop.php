<?php $title = 'Toko'; $heading = 'Toko'; $sub = 'Katalog produk dan penjualan langsung';
ob_start();
if ($user['role'] === 'Admin'): ?><a class="btn" href="<?= e(url('/produk')) ?>"><?= icon('edit', 16) ?> Kelola Produk</a><?php endif;
$actions = ob_get_clean(); ?>
<form method="post" action="<?= e(url('/toko/jual')) ?>" id="checkout" class="co" data-total="0">
  <?= csrf_field() ?>
  <div class="stack">
    <div class="card">
      <div class="card-head"><h3>Katalog Produk</h3><span class="muted small"><?= count($rows) ?> produk</span></div>
      <div class="table-wrap"><table class="table">
        <thead><tr><th>Produk</th><th>Kategori</th><th class="right">Harga</th><th>Stok</th></tr></thead><tbody>
        <?php foreach ($rows as $p): $st = (int)$p['stok']; ?><tr><td class="cell-main"><?= e($p['nama']) ?></td><td><?= e($p['kategori']) ?></td><td class="right nowrap"><?= e(rupiah($p['harga'])) ?></td>
          <td><span class="badge <?= $st === 0 ? 'b-danger' : ($st < 5 ? 'b-warn' : 'b-success') ?>"><?= $st ?></span></td></tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="4" class="empty">Belum ada produk.</td></tr><?php endif; ?>
      </tbody></table></div>
    </div>
    <div class="card">
      <div class="card-head"><h3>Jual Produk</h3></div>
      <div id="prods">
        <div class="prod-row"><select name="produk_id[]"><option value="">Pilih produk…</option><?php foreach ($products as $p): ?><option value="<?= (int)$p['id'] ?>" data-harga="<?= (int)$p['harga'] ?>"><?= e($p['nama']) ?> — <?= e(rupiah($p['harga'])) ?> (stok <?= (int)$p['stok'] ?>)</option><?php endforeach; ?></select><input type="number" name="produk_qty[]" min="1" value="1"></div>
        <div><button class="btn btn-sm" type="button" id="add-prod"><?= icon('plus', 14) ?> Tambah baris</button></div>
      </div>
    </div>
  </div>
  <div class="card sum">
    <div class="card-head"><h3>Ringkasan</h3></div>
    <div class="sum-row"><span class="muted">Subtotal</span><b id="sum-sub">Rp 0</b></div>
    <div class="field" style="margin-bottom:6px"><label>Diskon (Rp)</label><input type="number" min="0" name="diskon" id="diskon" value="0"></div>
    <div class="sum-row"><span class="muted">Diskon</span><b id="sum-disc">- Rp 0</b></div>
    <hr style="border:0;border-top:1.5px dashed #cfd8d2">
    <div class="sum-row"><b>Total</b><span class="sum-total" id="sum-total">Rp 0</span></div>
    <div class="field"><label>Metode pembayaran</label><select name="metode" id="metode"><?php foreach (METODE as $m): ?><option><?= e($m) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Uang diterima (tunai)</label>
      <div class="row" style="flex-wrap:nowrap"><input type="number" min="0" name="jumlah_bayar" id="jumlah_bayar" value="0"><button type="button" class="btn btn-sm" id="uang-pas">Uang pas</button></div></div>
    <div class="sum-row"><span class="muted">Kembalian</span><b id="sum-change">Rp 0</b></div>
    <button class="btn btn-primary btn-block" style="padding:12px;margin-top:8px"><?= icon('check', 18) ?> Proses Pembayaran</button>
  </div>
</form>
