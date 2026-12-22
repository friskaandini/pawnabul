<?php
/** Check-in: jadwal, alokasi kandang, dan perhitungan tarif (banyak hewan sekaligus). */

function h_visits(): void
{
    $tanggal = get('tanggal');
    $status = get('status');
    $cari = get('q');
    $sql = "SELECT v.*, p.nama pet_nama, p.jenis, o.id owner_id, o.nama owner_nama, c.nomor kandang, u.nama groomer,
            (SELECT group_concat(nama, ', ') FROM visit_services WHERE visit_id=v.id) layanan
            FROM visits v JOIN pets p ON p.id=v.pet_id JOIN owners o ON o.id=p.owner_id
            LEFT JOIN cages c ON c.id=v.cage_id LEFT JOIN users u ON u.id=v.groomer_id
            WHERE (p.nama LIKE ? OR o.nama LIKE ?)";
    $args = ["%$cari%", "%$cari%"];
    if ($tanggal !== '') { $sql .= ' AND substr(v.jadwal,1,10)=?'; $args[] = $tanggal; }
    if (in_array($status, ['Terjadwal', 'Berlangsung', 'Selesai', 'Dibayar', 'Batal'], true)) { $sql .= ' AND v.status=?'; $args[] = $status; }
    $rows = q($sql . ' ORDER BY v.jadwal DESC LIMIT 200', $args);
    render('visits', compact('rows', 'tanggal', 'status', 'cari'));
}

function h_visit_new(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') { simpan_kunjungan(); return; }
    $ownerId = to_int($_GET['owner_id'] ?? null);
    $owner = $ownerId ? q1('SELECT * FROM owners WHERE id=?', [$ownerId]) : null;
    $pets = $owner ? q('SELECT * FROM pets WHERE owner_id=? ORDER BY nama', [$ownerId]) : [];
    render('visit_new', [
        'owners' => q("SELECT id,nama FROM owners WHERE nama != 'Pembeli Umum' ORDER BY nama"), 'owner' => $owner, 'pets' => $pets,
        'services' => q('SELECT * FROM services WHERE aktif=1 ORDER BY kategori,nama'),
        'cages' => q("SELECT * FROM cages WHERE status='Kosong' ORDER BY nomor"),
        'groomers' => q('SELECT id,nama FROM users WHERE aktif=1 ORDER BY nama'),
        'now' => new DateTime(), 'selPet' => to_int($_GET['pet_id'] ?? null),
    ]);
}

function simpan_kunjungan(): void
{
    $ownerId = to_int($_POST['owner_id'] ?? null);
    $balik = '/checkin?owner_id=' . (int)$ownerId;
    $owner = $ownerId ? q1('SELECT * FROM owners WHERE id=?', [$ownerId]) : null;
    if (!$owner) { flash('Pilih pemilik terlebih dahulu.', 'error'); redirect('/checkin'); }
    $tanggal = post('tanggal');
    $jam = post('jam');
    if (!valid_date($tanggal) || !valid_date($jam, 'H:i')) { flash('Tanggal atau jam tidak valid.', 'error'); redirect($balik); }
    $groomerId = to_int($_POST['groomer_id'] ?? null);
    if ($groomerId && !q1('SELECT 1 FROM users WHERE id=? AND aktif=1', [$groomerId])) { $groomerId = null; }
    $petIds = [];
    foreach (arr($_POST['pet_ids'] ?? []) as $x) {
        $n = to_int($x);
        if ($n !== null) { $petIds[$n] = $n; }
    }
    if (!$petIds) { flash('Pilih minimal satu hewan.', 'error'); redirect($balik); }
    $layananAktif = [];
    foreach (q('SELECT * FROM services WHERE aktif=1') as $s) { $layananAktif[(int)$s['id']] = $s; }
    $rencana = [];
    $kandangTerpakai = [];
    foreach ($petIds as $pid) {
        $pet = q1('SELECT * FROM pets WHERE id=? AND owner_id=?', [$pid, $ownerId]);
        if (!$pet) { flash('Hewan tidak sesuai dengan pemilik.', 'error'); redirect($balik); }
        if (q1("SELECT 1 FROM visits WHERE pet_id=? AND status IN ('Terjadwal','Berlangsung')", [$pid])) {
            flash($pet['nama'] . ' masih punya kunjungan aktif dan belum dapat check-in lagi.', 'error');
            redirect($balik);
        }
        $tipe = post('tipe_' . $pid);
        if (!in_array($tipe, TIPE_KUNJUNGAN, true)) { flash('Jenis kunjungan ' . $pet['nama'] . ' tidak valid.', 'error'); redirect($balik); }
        $hotel = in_array($tipe, ['Penitipan', 'Keduanya'], true);
        $groom = in_array($tipe, ['Grooming', 'Keduanya'], true);
        $svcIds = [];
        foreach (arr($_POST['layanan_' . $pid] ?? []) as $x) {
            $n = to_int($x);
            if ($n !== null && isset($layananAktif[$n])) { $svcIds[$n] = $n; }
        }
        if ($groom && !$svcIds) { flash('Pilih minimal satu layanan grooming untuk ' . $pet['nama'] . '.', 'error'); redirect($balik); }
        $lama = 0;
        $cageId = null;
        if ($hotel) {
            $lama = to_int($_POST['hari_' . $pid] ?? null, 0);
            $cageId = to_int($_POST['cage_' . $pid] ?? null);
            $cage = $cageId ? q1('SELECT * FROM cages WHERE id=?', [$cageId]) : null;
            if ($lama < 1 || $lama > 60) { flash('Lama menginap ' . $pet['nama'] . ' harus 1-60 hari.', 'error'); redirect($balik); }
            if (!$cage || $cage['status'] !== 'Kosong' || $cage['jenis_hewan'] !== $pet['jenis'] || isset($kandangTerpakai[$cageId])) {
                flash('Pilih kandang kosong yang sesuai untuk ' . $pet['nama'] . ' (' . $pet['jenis'] . ').', 'error');
                redirect($balik);
            }
            $kandangTerpakai[$cageId] = true;
        }
        $hewan = buat_model_hewan($pet['nama'], $pet['jenis'], $pet['ras'], $pet['umur'], $pet['berat_kg']);
        $biayaInap = $hotel ? $hewan->hitungBiaya(HARGA_DASAR_PENITIPAN, $lama) : 0; // polymorphism
        $biayaSvc = 0;
        foreach ($svcIds as $s) { $biayaSvc += (int)$layananAktif[$s]['harga']; }
        $rencana[] = [$pet, $tipe, $cageId, $lama, $biayaInap, $biayaSvc, array_values($svcIds)];
    }
    $db = db();
    try {
        $db->beginTransaction();
        foreach ($rencana as [$pet, $tipe, $cageId, $lama, $bInap, $bSvc, $svcIds]) {
            $vid = run("INSERT INTO visits (pet_id,tipe,cage_id,groomer_id,jadwal,tanggal_masuk,tanggal_keluar,lama_hari,biaya_menginap,biaya_layanan,total_biaya,status,catatan,created_at)
                        VALUES (?,?,?,?,?,?,?,?,?,?,?,'Terjadwal',?,?)",
                [$pet['id'], $tipe, $cageId, $groomerId, "$tanggal $jam", $tanggal, add_days($tanggal, $lama), $lama, $bInap, $bSvc, $bInap + $bSvc, post('catatan'), now_str()]);
            foreach ($svcIds as $s) {
                run('INSERT INTO visit_services (visit_id,service_id,nama,harga) VALUES (?,?,?,?)', [$vid, $s, $layananAktif[$s]['nama'], $layananAktif[$s]['harga']]);
            }
            if ($cageId) { run("UPDATE cages SET status='Terisi' WHERE id=?", [$cageId]); }
        }
        $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) { $db->rollBack(); }
        flash('Gagal menyimpan kunjungan.', 'error');
        redirect($balik);
    }
    flash(count($rencana) . ' hewan milik ' . $owner['nama'] . ' berhasil dijadwalkan.');
    redirect('/kunjungan?tanggal=' . $tanggal);
}

function h_visit_action(int $id): void
{
    $v = q1('SELECT * FROM visits WHERE id=?', [$id]);
    if (!$v) { render_error(404, 'Kunjungan tidak ditemukan.'); }
    $aksi = post('aksi');
    if ($aksi === 'mulai' && $v['status'] === 'Terjadwal') {
        run("UPDATE visits SET status='Berlangsung' WHERE id=?", [$id]);
        flash('Kunjungan dimulai.');
    } elseif ($aksi === 'selesai' && $v['status'] === 'Berlangsung') {
        run("UPDATE visits SET status='Selesai' WHERE id=?", [$id]);
        free_cage($v['cage_id']);
        flash('Kunjungan selesai, siap di kasir.');
    } elseif ($aksi === 'batal' && in_array($v['status'], ['Terjadwal', 'Berlangsung'], true)) {
        run("UPDATE visits SET status='Batal' WHERE id=?", [$id]);
        free_cage($v['cage_id']);
        flash('Kunjungan dibatalkan.');
    } else {
        flash('Aksi tidak dapat dilakukan pada status ini.', 'error');
    }
    $ref = $_SERVER['HTTP_REFERER'] ?? '';
    $pr = $ref !== '' ? parse_url($ref) : false;
    $hostSaya = explode(':', $_SERVER['HTTP_HOST'] ?? '')[0];
    if ($pr && ($pr['host'] ?? '') === $hostSaya && isset($pr['path'])) {
        header('Location: ' . $pr['path'] . (isset($pr['query']) ? '?' . $pr['query'] : ''));
        exit;
    }
    redirect('/kunjungan');
}
