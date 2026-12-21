<?php $title = 'Check-Out'; $heading = 'Check-Out'; $sub = 'Semua hewan milik satu pemilik dibayar dalam satu struk'; ?>
<div class="grid g2" style="grid-template-columns:minmax(0,1.5fr) minmax(0,1fr)">
  <div class="card">
    <div class="card-head"><h3>Siap Check-Out</h3></div>
    <div class="items">
    <?php foreach ($rows as $r): ?>
      <a class="item" href="<?= e(url('/checkout/' . $r['id'])) ?>">
        <div class="dot"><?= e(mb_substr($r['nama'], 0, 1)) ?></div>
        <div class="grow"><div class="ttl"><?= e($r['nama']) ?></div><div class="muted small"><?= (int)$r['jml'] ?> hewan · <?= e($r['hewan']) ?></div></div>
        <div class="right"><b><?= e(rupiah($r['total'])) ?></b><div class="muted small">Check-Out →</div></div>
      </a>
    <?php endforeach; ?>
    <?php if (!$rows): ?><div class="empty">Tidak ada transaksi yang menunggu pembayaran.</div><?php endif; ?>
    </div>
  </div>
  <div class="card">
    <div class="card-head"><h3>Invoice Terbaru</h3><a class="btn btn-sm" href="<?= e(url('/invoice')) ?>">Semua</a></div>
    <div class="items">
    <?php foreach ($recent as $i): ?><a class="item" href="<?= e(url('/invoice/' . $i['id'])) ?>"><div class="grow"><div class="ttl"><?= e($i['nomor']) ?></div><div class="muted small"><?= e($i['owner_nama']) ?></div></div><b><?= e(rupiah($i['total'])) ?></b></a><?php endforeach; ?>
    <?php if (!$recent): ?><div class="empty">Belum ada invoice.</div><?php endif; ?>
    </div>
  </div>
</div>
