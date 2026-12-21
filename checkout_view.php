<?php
/** Check-out: status layanan, pembayaran, kembalian, invoice, rekap pendapatan, dan toko. */

function h_kasir(): void
{
    $rows = q("SELECT o.id, o.nama, o.telepon, COUNT(v.id) jml, SUM(v.total_biaya) total, group_concat(p.nama, ', ') hewan
               FROM visits v JOIN pets p ON p.id=v.pet_id JOIN owners o ON o.id=p.owner_id
               WHERE v.status IN ('Berlangsung','Selesai') GROUP BY o.id ORDER BY o.nama");
    $recent = q('SELECT i.*, o.nama owner_nama FROM invoices i JOIN owners o ON o.id=i.owner_id ORDER BY i.id DESC LIMIT 5');
    render('kasir', compact('rows', 'recent'));
}

function h_kasir_owner(int $ownerId): void
{
    $owner = q1('SELECT * FROM owners WHERE id=?', [$ownerId]);
    if (!$owner) { render_error(404, 'Pemilik tidak ditemukan.'); }
    $visits = q("SELECT v.*, p.nama pet_nama, p.jenis, c.nomor kandang FROM visits v
                 JOIN pets p ON p.id=v.pet_id LEFT JOIN cages c ON c.id=v.cage_id
                 WHERE p.owner_id=? AND v.status IN ('Berlangsung','Selesai') ORDER BY p.nama, v.jadwal", [$ownerId]);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') { proses_checkout($owner, $visits); return; }
    $svc = [];
    foreach ($visits as $v) { $svc[$v['id']] = q('SELECT * FROM visit_services WHERE visit_id=?', [$v['id']]); }
    $products = q('SELECT * FROM products WHERE stok>0 ORDER BY nama');
    render('checkout', compact('owner', 'visits', 'svc', 'products'));
}

function proses_checkout(array $owner, array $visits): void
{
    $balik = '/checkout/' . $owner['id'];
    $tersedia = [];
    foreach ($visits as $v) { $tersedia[(int)$v['id']] = $v; }
    $dipilih = [];
    foreach (arr($_POST['visit_ids'] ?? []) as $x) {
        $n = to_int($x);
        if ($n !== null) { $dipilih[$n] = $n; }
    }
    foreach ($dipilih as $vid) {
        if (!isset($tersedia[$vid])) { $dipilih = []; break; }
    }
    if (!$dipilih) { flash('Pilih minimal satu hewan yang akan dibayar.', 'error'); redirect($balik); }
    $pemilik = muat_pemilik((int)$owner['id']); // objek Pemilik + semua hewannya dari database
    $struk = new StrukPembayaran($pemilik);      // satu struk untuk pemilik ini
    ksort($dipilih);
    foreach ($dipilih as $vid) { // banyak hewan -> SATU struk
        $v = $tersedia[$vid];
        $hewan = $pemilik->cariHewan((int)$v['pet_id']); // objek HewanPeliharaan milik pemilik
        if ($hewan === null) { flash('Hewan tidak sesuai dengan pemilik.', 'error'); redirect($balik); }
        if ((int)$v['lama_hari'] > 0 && (int)$v['biaya_menginap'] > 0) {
            $struk->tambahItem(new ItemStruk('Penitipan',
                'Penitipan ' . $v['lama_hari'] . ' hari (' . tgl($v['tanggal_masuk']) . ' - ' . tgl($v['tanggal_keluar']) . ')',
                (int)$v['lama_hari'], intdiv((int)$v['biaya_menginap'], (int)$v['lama_hari']), $hewan, $vid));
        }
        foreach (q('SELECT * FROM visit_services WHERE visit_id=?', [$vid]) as $s) {
            $struk->tambahItem(new ItemStruk('Layanan', $s['nama'], 1, (int)$s['harga'], $hewan, $vid));
        }
    }
    $stokPakai = [];
    $ids = arr($_POST['produk_id'] ?? []);
    $qtys = arr($_POST['produk_qty'] ?? []);
    foreach ($ids as $i => $pidRaw) {
        $pid = to_int($pidRaw);
        $qty = to_int($qtys[$i] ?? null, 0);
        if (!$pid || $qty < 1) { continue; }
        $stokPakai[$pid] = ($stokPakai[$pid] ?? 0) + $qty;
    }
    foreach ($stokPakai as $pid => $qty) {
        $p = q1('SELECT * FROM products WHERE id=?', [$pid]);
        if (!$p || (int)$p['stok'] < $qty) {
            flash('Stok ' . ($p ? $p['nama'] : 'produk') . ' tidak mencukupi.', 'error');
            redirect($balik);
        }
        $struk->tambahItem(new ItemStruk('Produk', $p['nama'], $qty, (int)$p['harga'], null, null, (int)$pid));
    }
    $struk->setDiskon((int)to_int($_POST['diskon'] ?? null, 0));
    $metode = post('metode');
    if (!in_array($metode, METODE, true)) { flash('Pilih metode pembayaran.', 'error'); redirect($balik); }
    $total = $struk->total();
    $bayar = $metode === 'Tunai' ? (int)to_int($_POST['jumlah_bayar'] ?? null, 0) : $total;
    if ($bayar < $total) { flash('Uang yang dibayarkan kurang (' . rupiah($total - $bayar) . ').', 'error'); redirect($balik); }
    $db = db();
    try {
        $db->beginTransaction();
        $n = (int)q1('SELECT COUNT(*) c FROM invoices WHERE substr(created_at,1,10)=?', [today_str()])['c'] + 1;
        $nomor = sprintf('PWN-%s-%03d', date('Ymd'), $n);
        while (q1('SELECT 1 FROM invoices WHERE nomor=?', [$nomor])) {
            $n++;
            $nomor = sprintf('PWN-%s-%03d', date('Ymd'), $n);
        }
        $inv = run('INSERT INTO invoices (nomor,owner_id,kasir_id,subtotal,diskon,total,metode,jumlah_bayar,kembalian,created_at) VALUES (?,?,?,?,?,?,?,?,?,?)',
            [$nomor, $struk->getPemilikId(), current_user()['id'], $struk->subtotal(), $struk->getDiskon(), $total, $metode, $bayar, $bayar - $total, now_str()]);
        foreach ($struk->getItems() as $it) {
            run('INSERT INTO invoice_items (invoice_id,visit_id,product_id,pet_nama,tipe,deskripsi,qty,harga,subtotal) VALUES (?,?,?,?,?,?,?,?,?)',
                [$inv, $it->getVisitId(), $it->getProdukId(), $it->getNamaHewan(), $it->getTipe(), $it->getDeskripsi(), $it->getQty(), $it->getHarga(), $it->subtotal()]);
        }
        foreach ($stokPakai as $pid => $qty) { run('UPDATE products SET stok=stok-? WHERE id=?', [$qty, $pid]); }
        foreach ($dipilih as $vid) {
            run("UPDATE visits SET status='Dibayar', invoice_id=? WHERE id=?", [$inv, $vid]);
            free_cage($tersedia[$vid]['cage_id']);
        }
        $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) { $db->rollBack(); }
        flash('Pembayaran gagal diproses.', 'error');
        redirect($balik);
    }
    flash('Pembayaran berhasil. ' . $struk->jumlahHewan() . ' hewan milik ' . $pemilik->getNama() . ' masuk dalam 1 struk.');
    redirect('/invoice/' . $inv);
}

// ---------------------------------------------------------------- invoice
function h_invoices(): void
{
    $cari = get('q');
    $dari = get('dari');
    $sampai = get('sampai');
    $sql = "SELECT i.*, o.nama owner_nama,
            (SELECT COUNT(DISTINCT pet_nama) FROM invoice_items WHERE invoice_id=i.id AND pet_nama IS NOT NULL) jml_hewan
            FROM invoices i JOIN owners o ON o.id=i.owner_id WHERE (i.nomor LIKE ? OR o.nama LIKE ?)";
    $args = ["%$cari%", "%$cari%"];
    if ($dari !== '') { $sql .= ' AND substr(i.created_at,1,10)>=?'; $args[] = $dari; }
    if ($sampai !== '') { $sql .= ' AND substr(i.created_at,1,10)<=?'; $args[] = $sampai; }
    $rows = q($sql . ' ORDER BY i.id DESC LIMIT 200', $args);
    render('invoices', compact('rows', 'cari', 'dari', 'sampai'));
}

function h_invoice_detail(int $id): void
{
    $inv = q1('SELECT i.*, o.nama owner_nama, o.telepon, u.nama kasir FROM invoices i JOIN owners o ON o.id=i.owner_id
               LEFT JOIN users u ON u.id=i.kasir_id WHERE i.id=?', [$id]);
    if (!$inv) { render_error(404, 'Invoice tidak ditemukan.'); }
    $items = q('SELECT * FROM invoice_items WHERE invoice_id=? ORDER BY id', [$id]);
    $struk = StrukPembayaran::dariBarisDb(muat_pemilik((int)$inv['owner_id']), $items, (int)$inv['diskon']);
    render('invoice_detail', ['inv' => $inv, 'grup' => $struk->grupPerHewan(), 'struk' => $struk]);
}

function periode(): array
{
    $awal = get('dari') ?: date('Y-m-01');
    $akhir = get('sampai') ?: today_str();
    if (!valid_date($awal) || !valid_date($akhir)) { $awal = date('Y-m-01'); $akhir = today_str(); }
    return [$awal, $akhir];
}

function h_report(): void
{
    require_admin();
    [$awal, $akhir] = periode();
    $ring = q1('SELECT COUNT(*) n, COALESCE(SUM(total),0) t, COALESCE(SUM(diskon),0) d FROM invoices WHERE substr(created_at,1,10) BETWEEN ? AND ?', [$awal, $akhir]);
    $perTipe = [];
    foreach (q('SELECT ii.tipe, SUM(ii.subtotal) s FROM invoice_items ii JOIN invoices i ON i.id=ii.invoice_id WHERE substr(i.created_at,1,10) BETWEEN ? AND ? GROUP BY ii.tipe', [$awal, $akhir]) as $r) {
        $perTipe[$r['tipe']] = (int)$r['s'];
    }
    $harian = q('SELECT substr(created_at,1,10) d, COUNT(*) n, SUM(total) t FROM invoices WHERE substr(created_at,1,10) BETWEEN ? AND ? GROUP BY d ORDER BY d', [$awal, $akhir]);
    $mx = 1;
    foreach ($harian as $h) { $mx = max($mx, (int)$h['t']); }
    $top = q("SELECT ii.deskripsi, SUM(ii.qty) qty, SUM(ii.subtotal) s FROM invoice_items ii JOIN invoices i ON i.id=ii.invoice_id
              WHERE ii.tipe='Layanan' AND substr(i.created_at,1,10) BETWEEN ? AND ? GROUP BY ii.deskripsi ORDER BY s DESC LIMIT 5", [$awal, $akhir]);
    $hewanN = (int)q1('SELECT COUNT(DISTINCT v.id) c FROM visits v JOIN invoices i ON i.id=v.invoice_id WHERE substr(i.created_at,1,10) BETWEEN ? AND ?', [$awal, $akhir])['c'];
    render('report', compact('awal', 'akhir', 'ring', 'perTipe', 'harian', 'mx', 'top', 'hewanN'));
}

function h_report_csv(): void
{
    require_admin();
    [$awal, $akhir] = periode();
    $rows = q('SELECT i.nomor, i.created_at, o.nama owner_nama, i.subtotal, i.diskon, i.total, i.metode
               FROM invoices i JOIN owners o ON o.id=i.owner_id WHERE substr(i.created_at,1,10) BETWEEN ? AND ? ORDER BY i.id', [$awal, $akhir]);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="pawnabul-' . $awal . '_' . $akhir . '.csv"');
    echo "\xEF\xBB\xBF";
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Nomor', 'Waktu', 'Pemilik', 'Subtotal', 'Diskon', 'Total', 'Metode']);
    foreach ($rows as $r) { fputcsv($out, array_values($r)); }
    fclose($out);
}

function h_shop(): void
{
    $rows = q('SELECT * FROM products ORDER BY kategori, nama');
    $products = array_values(array_filter($rows, function ($r) { return (int)$r['stok'] > 0; }));
    render('shop', compact('rows', 'products'));
}

function pembeli_umum_id(): int
{
    $r = q1('SELECT id FROM owners WHERE nama=?', [PEMBELI_UMUM]);
    if ($r) { return (int)$r['id']; }
    return run('INSERT INTO owners (nama,telepon,email,alamat,created_at) VALUES (?,?,?,?,?)',
        [PEMBELI_UMUM, '-', '', 'Penjualan langsung di toko', now_str()]);
}

function h_shop_sell(): void
{
    $stokPakai = [];
    $ids = arr($_POST['produk_id'] ?? []);
    $qtys = arr($_POST['produk_qty'] ?? []);
    foreach ($ids as $i => $pidRaw) {
        $pid = to_int($pidRaw);
        $qty = to_int($qtys[$i] ?? null, 0);
        if ($pid && $qty >= 1) { $stokPakai[$pid] = ($stokPakai[$pid] ?? 0) + $qty; }
    }
    if (!$stokPakai) { flash('Pilih minimal satu produk.', 'error'); redirect('/toko'); }
    $struk = new StrukPembayaran(muat_pemilik(pembeli_umum_id()));
    foreach ($stokPakai as $pid => $qty) {
        $p = q1('SELECT * FROM products WHERE id=?', [$pid]);
        if (!$p || (int)$p['stok'] < $qty) {
            flash('Stok ' . ($p ? $p['nama'] : 'produk') . ' tidak mencukupi.', 'error');
            redirect('/toko');
        }
        $struk->tambahItem(new ItemStruk('Produk', $p['nama'], $qty, (int)$p['harga'], null, null, (int)$pid));
    }
    $struk->setDiskon((int)to_int($_POST['diskon'] ?? null, 0));
    $metode = post('metode');
    if (!in_array($metode, METODE, true)) { flash('Pilih metode pembayaran.', 'error'); redirect('/toko'); }
    $total = $struk->total();
    $bayar = $metode === 'Tunai' ? (int)to_int($_POST['jumlah_bayar'] ?? null, 0) : $total;
    if ($bayar < $total) { flash('Uang yang dibayarkan kurang (' . rupiah($total - $bayar) . ').', 'error'); redirect('/toko'); }
    $db = db();
    try {
        $db->beginTransaction();
        $n = (int)q1('SELECT COUNT(*) c FROM invoices WHERE substr(created_at,1,10)=?', [today_str()])['c'] + 1;
        $nomor = sprintf('PWN-%s-%03d', date('Ymd'), $n);
        while (q1('SELECT 1 FROM invoices WHERE nomor=?', [$nomor])) {
            $n++;
            $nomor = sprintf('PWN-%s-%03d', date('Ymd'), $n);
        }
        $inv = run('INSERT INTO invoices (nomor,owner_id,kasir_id,subtotal,diskon,total,metode,jumlah_bayar,kembalian,created_at) VALUES (?,?,?,?,?,?,?,?,?,?)',
            [$nomor, $struk->getPemilikId(), current_user()['id'], $struk->subtotal(), $struk->getDiskon(), $total, $metode, $bayar, $bayar - $total, now_str()]);
        foreach ($struk->getItems() as $it) {
            run('INSERT INTO invoice_items (invoice_id,visit_id,product_id,pet_nama,tipe,deskripsi,qty,harga,subtotal) VALUES (?,?,?,?,?,?,?,?,?)',
                [$inv, null, $it->getProdukId(), null, $it->getTipe(), $it->getDeskripsi(), $it->getQty(), $it->getHarga(), $it->subtotal()]);
            run('UPDATE products SET stok=stok-? WHERE id=?', [$it->getQty(), $it->getProdukId()]);
        }
        $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) { $db->rollBack(); }
        flash('Penjualan gagal diproses.', 'error');
        redirect('/toko');
    }
    flash('Penjualan toko berhasil dicatat.');
    redirect('/invoice/' . $inv);
}

function h_products(): void
{
    require_admin();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pid = to_int($_POST['id'] ?? null);
        $nama = post('nama');
        $kat = post('kategori') ?: 'Umum';
        $harga = to_int($_POST['harga'] ?? null);
        $stok = to_int($_POST['stok'] ?? null);
        if ($nama === '' || $harga === null || $harga < 0 || $stok === null || $stok < 0) {
            flash('Nama, harga, dan stok wajib valid.', 'error');
        } else {
            if ($pid) { run('UPDATE products SET nama=?,kategori=?,harga=?,stok=? WHERE id=?', [$nama, $kat, $harga, $stok, $pid]); }
            else { run('INSERT INTO products (nama,kategori,harga,stok) VALUES (?,?,?,?)', [$nama, $kat, $harga, $stok]); }
            flash('Produk disimpan.');
            redirect('/produk');
        }
    }
    $editId = to_int($_GET['edit'] ?? null);
    render('products', ['rows' => q('SELECT * FROM products ORDER BY kategori,nama'), 'edit' => $editId ? q1('SELECT * FROM products WHERE id=?', [$editId]) : null]);
}

function h_product_delete(int $id): void { hapus_master('products', $id, '/produk', 'Produk tidak bisa dihapus.'); }
