<?php
// Titik masuk PAWNABUL (setara main.py).
// Jalankan: php -S localhost:8000 index.php   ->  http://localhost:8000

if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    // hanya folder assets/ yang boleh disajikan langsung (database & kode tetap tertutup)
    if (strpos($path, '/assets/') === 0 && is_file(__DIR__ . $path)) { return false; }
}

require __DIR__ . '/views/common.php';
foreach (['login', 'hewan', 'layanan', 'checkin', 'checkout'] as $v) {
    require __DIR__ . '/views/' . $v . '_view.php';
}

// ---------------------------------------------------------------- dashboard (main.py di versi asli)
function h_dashboard(): void
{
    $hari = today_str();
    $pendapatan = (int)q1('SELECT COALESCE(SUM(total),0) s FROM invoices WHERE substr(created_at,1,10)=?', [$hari])['s'];
    $aktif = (int)q1("SELECT COUNT(*) c FROM visits WHERE status='Berlangsung'")['c'];
    $jadwalN = (int)q1("SELECT COUNT(*) c FROM visits WHERE substr(jadwal,1,10)=? AND status IN ('Terjadwal','Berlangsung')", [$hari])['c'];
    $hewanN = (int)q1('SELECT COUNT(*) c FROM pets')['c'];
    $belumBayar = (int)q1("SELECT COUNT(DISTINCT p.owner_id) c FROM visits v JOIN pets p ON p.id=v.pet_id WHERE v.status IN ('Berlangsung','Selesai')")['c'];
    $jadwal = q("SELECT v.id, v.jadwal, v.tipe, v.status, p.nama pet_nama, p.jenis, o.nama owner_nama,
                 (SELECT group_concat(nama, ', ') FROM visit_services WHERE visit_id=v.id) layanan
                 FROM visits v JOIN pets p ON p.id=v.pet_id JOIN owners o ON o.id=p.owner_id
                 WHERE substr(v.jadwal,1,10)=? AND v.status IN ('Terjadwal','Berlangsung','Selesai')
                 ORDER BY v.jadwal LIMIT 6", [$hari]);
    $pengingat = [];
    $rows = q("SELECT h.*, p.nama pet_nama, o.nama owner_nama, o.telepon FROM health_records h
               JOIN pets p ON p.id=h.pet_id JOIN owners o ON o.id=p.owner_id
               WHERE h.jatuh_tempo IS NOT NULL AND h.jatuh_tempo<=?
               AND NOT EXISTS (SELECT 1 FROM health_records h2 WHERE h2.pet_id=h.pet_id AND h2.nama=h.nama AND h2.tanggal>h.tanggal)
               ORDER BY h.jatuh_tempo LIMIT 5", [add_days($hari, 14)]);
    foreach ($rows as $r) {
        $sisa = (int)(new DateTime($hari))->diff(new DateTime($r['jatuh_tempo']))->format('%r%a');
        $pengingat[] = ['r' => $r, 'sisa' => $sisa];
    }
    // grafik 7 hari
    $awal = add_days($hari, -6);
    $tot = [];
    foreach (q('SELECT substr(created_at,1,10) d, SUM(total) s FROM invoices WHERE substr(created_at,1,10)>=? GROUP BY d', [$awal]) as $r) {
        $tot[$r['d']] = (int)$r['s'];
    }
    $seri = [];
    $mx = 1;
    for ($i = 6; $i >= 0; $i--) {
        $d = add_days($hari, -$i);
        $nilai = $tot[$d] ?? 0;
        $mx = max($mx, $nilai);
        $seri[] = ['label' => date('d/m', strtotime($d)), 'nilai' => $nilai, 'today' => $d === $hari];
    }
    foreach ($seri as $k => $s) {
        $seri[$k]['pct'] = $s['nilai'] ? max(3, (int)round($s['nilai'] * 100 / $mx)) : 3;
        $seri[$k]['short'] = $s['nilai'] ? round($s['nilai'] / 1000) . 'k' : '0';
    }
    render('dashboard', compact('pendapatan', 'aktif', 'jadwalN', 'hewanN', 'belumBayar', 'jadwal', 'pengingat', 'seri'));
}

function h_api_kalender(): void
{
    header('Content-Type: application/json; charset=utf-8');
    $bulan = get('bulan');
    $out = [];
    if (preg_match('/^\d{4}-\d{2}$/', $bulan)) {
        foreach (q("SELECT substr(jadwal,1,10) d, COUNT(*) c FROM visits WHERE substr(jadwal,1,7)=? AND status!='Batal' GROUP BY d", [$bulan]) as $r) {
            $out[$r['d']] = (int)$r['c'];
        }
    }
    echo json_encode((object)$out);
}

// ---------------------------------------------------------------- tabel rute
$routes = [
    ['GET', '/login', 'h_login'], ['POST', '/login', 'h_login'], ['POST', '/logout', 'h_logout'],
    ['GET', '/', 'h_dashboard'], ['GET', '/api/kalender', 'h_api_kalender'],
    ['GET', '/pemilik', 'h_owners'], ['GET', '/pemilik/baru', 'h_owner_new'], ['POST', '/pemilik/baru', 'h_owner_new'],
    ['GET', '/pemilik/{id}', 'h_owner_detail'], ['GET', '/pemilik/{id}/edit', 'h_owner_edit'], ['POST', '/pemilik/{id}/edit', 'h_owner_edit'],
    ['POST', '/pemilik/{id}/hapus', 'h_owner_delete'],
    ['GET', '/hewan', 'h_pets'], ['GET', '/hewan/baru', 'h_pet_new'], ['POST', '/hewan/baru', 'h_pet_new'],
    ['GET', '/hewan/{id}', 'h_pet_detail'], ['GET', '/hewan/{id}/edit', 'h_pet_edit'], ['POST', '/hewan/{id}/edit', 'h_pet_edit'],
    ['POST', '/hewan/{id}/hapus', 'h_pet_delete'], ['POST', '/hewan/{id}/kesehatan', 'h_health_add'], ['POST', '/kesehatan/{id}/hapus', 'h_health_delete'],
    ['GET', '/kunjungan', 'h_visits'], ['GET', '/checkin', 'h_visit_new'], ['POST', '/checkin', 'h_visit_new'],
    ['POST', '/kunjungan/{id}/aksi', 'h_visit_action'],
    ['GET', '/checkout', 'h_kasir'], ['GET', '/checkout/{id}', 'h_kasir_owner'], ['POST', '/checkout/{id}', 'h_kasir_owner'],
    ['GET', '/toko', 'h_shop'], ['POST', '/toko/jual', 'h_shop_sell'],
    ['GET', '/invoice', 'h_invoices'], ['GET', '/invoice/{id}', 'h_invoice_detail'],
    ['GET', '/layanan', 'h_services'], ['POST', '/layanan', 'h_services'], ['POST', '/layanan/{id}/hapus', 'h_service_delete'],
    ['GET', '/kandang', 'h_cages'], ['POST', '/kandang', 'h_cages'], ['POST', '/kandang/{id}/hapus', 'h_cage_delete'],
    ['GET', '/produk', 'h_products'], ['POST', '/produk', 'h_products'], ['POST', '/produk/{id}/hapus', 'h_product_delete'],
    ['GET', '/pegawai', 'h_staff'], ['POST', '/pegawai', 'h_staff'], ['POST', '/pegawai/{id}/hapus', 'h_staff_delete'],
    ['GET', '/laporan', 'h_report'], ['GET', '/laporan/export.csv', 'h_report_csv'],
];

dispatch($routes);
