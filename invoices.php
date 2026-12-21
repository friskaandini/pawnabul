<?php $title = 'Invoice'; $heading = 'Invoice'; $sub = 'Riwayat pembayaran'; ?>
<div class="card">
  <form class="filters mb" method="get">
    <div class="search"><?= icon('search', 16) ?><input type="text" name="q" value="<?= e($cari) ?>" placeholder="Nomor atau pemilik"></div>
    <input type="date" name="dari" value="<?= e($dari) ?>"> <span class="muted">s/d</span> <input type="date" name="sampai" value="<?= e($sampai) ?>">
    <button class="btn">Terapkan</button><?php if ($cari || $dari || $sampai): ?><a class="btn" href="<?= e(url('/invoice')) ?>">Reset</a><?php endif; ?>
  </form>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Nomor</th><th>Pemilik</th><th>Hewan</th><th>Metode</th><th class="right">Total</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $i): ?><tr>
      <td><a class="cell-main" href="<?= e(url('/invoice/' . $i['id'])) ?>"><?= e($i['nomor']) ?></a><div class="cell-sub"><?= e(tgl($i['created_at'])) ?> <?= e(jam($i['created_at'])) ?></div></td>
      <td><?= e($i['owner_nama']) ?></td><td><?= (int)$i['jml_hewan'] ?> hewan</td><td><span class="badge"><?= e($i['metode']) ?></span></td>
      <td class="right"><b><?= e(rupiah($i['total'])) ?></b></td>
      <td class="actions"><a class="btn btn-sm" href="<?= e(url('/invoice/' . $i['id'])) ?>"><?= icon('receipt', 14) ?> Struk</a></td>
    </tr><?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="empty">Belum ada invoice.</td></tr><?php endif; ?>
  </tbody></table></div>
</div>
