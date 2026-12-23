<?php $title = 'Check-Out ' . $owner['nama']; $heading = 'Check-Out · ' . e($owner['nama']); $sub = 'Centang hewan yang akan dibayar — semuanya masuk ke satu struk';
ob_start(); ?><a class="btn" href="<?= e(url('/checkout')) ?>">Kembali</a><?php $actions = ob_get_clean(); ?>
<?php if (!$visits): ?>
<div class="card empty">Tidak ada kunjungan yang siap dibayar untuk pemilik ini.</div>
<?php else: ?>
<form method="post" action="<?= e(url('/checkout/' . $owner['id'])) ?>" id="checkout" class="co" data-total="0">
  <?= csrf_field() ?>
  <div class="stack">
    <div class="card">
      <div class="card-head"><h3>Hewan (<?= count($visits) ?>)</h3></div>
      <?php foreach ($visits as $v): ?>
      <label class="visit-co">
        <input type="checkbox" name="visit_ids[]" value="<?= (int)$v['id'] ?>" data-total="<?= (int)$v['total_biaya'] ?>" checked>
        <div class="grow">
          <div class="row between"><b><?= e($v['pet_nama']) ?> <span class="muted" style="font-weight:600">· <?= e($v['jenis']) ?></span></b><b><?= e(rupiah($v['total_biaya'])) ?></b></div>
          <?php if ((int)$v['lama_hari'] > 0): ?><div class="r-line"><span>Penitipan <?= (int)$v['lama_hari'] ?> hari<?= $v['kandang'] ? ' (kandang ' . e($v['kandang']) . ')' : '' ?></span><span><?= e(rupiah($v['biaya_menginap'])) ?></span></div><?php endif; ?>
          <?php foreach ($svc[$v['id']] as $s): ?><div class="r-line"><span><?= e($s['nama']) ?></span><span><?= e(rupiah($s['harga'])) ?></span></div><?php endforeach; ?>
        </div>
      </label>
      <?php endforeach; ?>
    </div>
    <div class="card">
      <div class="card-head"><h3>Produk Toko (opsional)</h3></div>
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
    <button class="btn btn-primary btn-block" style="padding:12px;margin-top:8px"><?= icon('check', 18) ?> Proses Check-Out</button>
  </div>
</form>
<?php endif; ?>
