<?php $title = 'Dashboard'; $heading = 'Dashboard'; $sub = 'Ringkasan operasional hari ini'; ?>
<div class="dash">
  <div class="stack">
    <div class="hello">
      <div>
        <h2>Halo, <?= e(explode(' ', $user['nama'])[0]) ?>!</h2>
        <p>Ada <?= (int)$jadwalN ?> jadwal hari ini dan <?= (int)$belumBayar ?> pemilik menunggu checkout. Semoga harimu lancar.</p>
        <a class="btn btn-primary" href="<?= e(url('/checkin')) ?>"><?= icon('plus', 16) ?> Check-In baru</a>
      </div>
      <img src="<?= e(asset('img/logo.png')) ?>" alt="">
    </div>
    <div class="grid g4">
      <div class="stat"><div class="ic"><?= icon('paw') ?></div><div class="lbl">Total Hewan</div><div class="num"><?= (int)$hewanN ?></div></div>
      <div class="stat"><div class="ic"><?= icon('clock') ?></div><div class="lbl">Sedang Berlangsung</div><div class="num"><?= (int)$aktif ?></div></div>
      <div class="stat"><div class="ic"><?= icon('calendar') ?></div><div class="lbl">Jadwal Hari Ini</div><div class="num"><?= (int)$jadwalN ?></div></div>
      <div class="stat featured"><div class="ic"><?= icon('wallet') ?></div><div class="lbl">Pendapatan Hari Ini</div><div class="num" style="font-size:20px;margin-top:6px"><?= e(rupiah($pendapatan)) ?></div></div>
    </div>
    <div class="card">
      <div class="card-head"><h3>Pendapatan 7 Hari Terakhir</h3><span class="muted small">dalam ribu rupiah</span></div>
      <div class="bars">
        <?php foreach ($seri as $s): ?>
        <div class="bar <?= $s['today'] ? 'today' : '' ?>"><span><?= e($s['short']) ?></span><div class="col"><i style="height:<?= (int)$s['pct'] ?>%"></i></div><b><?= e($s['label']) ?></b></div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="card">
      <div class="card-head"><h3>Pengingat Kesehatan</h3><span class="muted small">vaksin &amp; perawatan jatuh tempo</span></div>
      <?php if ($pengingat): ?><div class="items">
        <?php foreach ($pengingat as $p): $r = $p['r']; $sisa = $p['sisa']; ?>
        <div class="item">
          <div class="dot"><?= e(mb_substr($r['pet_nama'], 0, 1)) ?></div>
          <div class="grow"><div class="ttl"><?= e($r['pet_nama']) ?> · <?= e($r['nama']) ?></div><div class="muted small">Pemilik <?= e($r['owner_nama']) ?> · <?= e($r['telepon']) ?></div></div>
          <?php if ($sisa < 0): ?><span class="badge b-danger">Terlambat <?= -$sisa ?> hari</span>
          <?php elseif ($sisa === 0): ?><span class="badge b-warn">Hari ini</span>
          <?php else: ?><span class="badge b-warn"><?= $sisa ?> hari lagi</span><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div><?php else: ?><div class="empty">Tidak ada pengingat dalam 14 hari ke depan.</div><?php endif; ?>
    </div>
  </div>
  <div class="stack">
    <div class="card">
      <div class="cal-head"><b id="cal-title"></b>
        <div class="row" style="gap:4px"><button class="btn btn-sm btn-icon" id="cal-prev" type="button">&lsaquo;</button><button class="btn btn-sm btn-icon" id="cal-next" type="button">&rsaquo;</button></div></div>
      <div class="cal-grid" id="cal-grid"></div>
      <div id="calendar" data-api="<?= e(url('/api/kalender')) ?>" data-link="<?= e(url('/kunjungan')) ?>"></div>
      <p class="muted small" style="margin:12px 0 0">Titik hijau = ada jadwal. Klik tanggal untuk melihat.</p>
    </div>
    <div class="card">
      <div class="card-head"><h3>Jadwal Hari Ini</h3><a class="btn btn-sm" href="<?= e(url('/kunjungan?tanggal=' . $today)) ?>">Semua</a></div>
      <?php if ($jadwal): ?><div class="items">
        <?php foreach ($jadwal as $j): ?>
        <div class="item <?= $j['status'] === 'Berlangsung' ? 'green' : '' ?>">
          <div class="grow"><div class="ttl"><?= e($j['pet_nama']) ?> <span class="muted" style="font-weight:600">· <?= e($j['owner_nama']) ?></span></div>
            <div class="muted small"><?= e(jam($j['jadwal'])) ?> · <?= e($j['layanan'] ?: $j['tipe']) ?></div></div>
          <?php if ($j['status'] === 'Terjadwal'): ?>
          <form method="post" action="<?= e(url('/kunjungan/' . $j['id'] . '/aksi')) ?>" class="inline"><?= csrf_field() ?><input type="hidden" name="aksi" value="mulai"><button class="btn btn-sm btn-primary">Mulai</button></form>
          <?php else: ?><?= status_badge($j['status']) ?><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div><?php else: ?><div class="empty">Belum ada jadwal hari ini.</div><?php endif; ?>
    </div>
  </div>
</div>
