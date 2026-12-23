<?php $title = $inv['nomor']; $heading = 'Struk Pembayaran'; $sub = e($inv['nomor']);
ob_start(); ?><a class="btn" href="<?= e(url('/invoice')) ?>">Kembali</a><button class="btn btn-primary" type="button" data-print><?= icon('printer', 16) ?> Cetak</button><?php $actions = ob_get_clean(); ?>
<div class="receipt">
  <div class="head"><img src="<?= e(asset('img/logo.png')) ?>" alt=""><h2>PAWNABUL</h2><div class="muted small">Pet Salon &amp; Hotel</div></div>
  <div class="r-line"><span class="muted">No.</span><b><?= e($inv['nomor']) ?></b></div>
  <div class="r-line"><span class="muted">Tanggal</span><span><?= e(tgl($inv['created_at'])) ?> <?= e(jam($inv['created_at'])) ?></span></div>
  <div class="r-line"><span class="muted">Pemilik</span><b><?= e($inv['owner_nama']) ?></b></div>
  <div class="r-line"><span class="muted">Kasir</span><span><?= e($inv['kasir'] ?: '-') ?></span></div>
  <hr>
  <?php foreach ($grup as [$nama, $items, $sub2]): ?>
  <div class="r-group">
    <div class="r-pet"><?= icon('paw', 16) ?> <?= e($nama ?? 'Produk Toko') ?></div>
    <?php foreach ($items as $it): ?><div class="r-line"><span><?= e($it->getDeskripsi()) ?><?php if ($it->getQty() > 1): ?> <span class="muted">(<?= $it->getQty() ?> × <?= e(rupiah($it->getHarga())) ?>)</span><?php endif; ?></span><span><?= e(rupiah($it->subtotal())) ?></span></div><?php endforeach; ?>
    <?php if (count($grup) > 1): ?><div class="r-line sub"><span>Subtotal <?= e($nama ?? 'Produk') ?></span><span><?= e(rupiah($sub2)) ?></span></div><?php endif; ?>
  </div>
  <?php endforeach; ?>
  <hr>
  <div class="r-line"><span>Subtotal</span><span><?= e(rupiah($inv['subtotal'])) ?></span></div>
  <?php if ((int)$inv['diskon']): ?><div class="r-line"><span>Diskon</span><span>- <?= e(rupiah($inv['diskon'])) ?></span></div><?php endif; ?>
  <div class="r-total"><span>TOTAL</span><span><?= e(rupiah($inv['total'])) ?></span></div>
  <div class="r-line" style="margin-top:8px"><span class="muted"><?= e($inv['metode']) ?></span><span><?= e(rupiah($inv['jumlah_bayar'])) ?></span></div>
  <?php if ($inv['metode'] === 'Tunai'): ?><div class="r-line"><span class="muted">Kembalian</span><span><?= e(rupiah($inv['kembalian'])) ?></span></div><?php endif; ?>
  <hr><p class="muted small" style="text-align:center;margin:0">Terima kasih sudah mempercayakan anabul Anda kepada kami.</p>
</div>
