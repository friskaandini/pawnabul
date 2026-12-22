<?php
/** CRUD pemilik dan hewan (termasuk catatan kesehatan). */

function validasi_pemilik(): array
{
    try {
        $p = new Pemilik(post('nama'), post('telepon'), post('email'), post('alamat')); // validasi di dalam model
    } catch (InvalidArgumentException $e) {
        return [null, $e->getMessage()];
    }
    return [[$p->getNama(), $p->getTelepon(), $p->getEmail(), $p->getAlamat()], null];
}

function h_owners(): void
{
    $cari = get('q');
    $rows = q("SELECT o.*, (SELECT COUNT(*) FROM pets WHERE owner_id=o.id) jml_hewan,
               (SELECT group_concat(nama, ', ') FROM pets WHERE owner_id=o.id) nama_hewan
               FROM owners o WHERE (o.nama LIKE ? OR o.telepon LIKE ?) AND o.nama != 'Pembeli Umum' ORDER BY o.nama", ["%$cari%", "%$cari%"]);
    render('owners', compact('rows', 'cari'));
}

function h_owner_new(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$data, $err] = validasi_pemilik();
        if ($err) {
            flash($err, 'error');
        } else {
            $id = run('INSERT INTO owners (nama,telepon,email,alamat,created_at) VALUES (?,?,?,?,?)', array_merge($data, [now_str()]));
            flash('Pemilik ditambahkan. Silakan tambah hewannya.');
            redirect('/hewan/baru?owner_id=' . $id);
        }
    }
    render('owner_form', ['owner' => null]);
}

function h_owner_edit(int $id): void
{
    $owner = q1('SELECT * FROM owners WHERE id=?', [$id]);
    if (!$owner) { render_error(404, 'Pemilik tidak ditemukan.'); }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$data, $err] = validasi_pemilik();
        if ($err) {
            flash($err, 'error');
        } else {
            run('UPDATE owners SET nama=?,telepon=?,email=?,alamat=? WHERE id=?', array_merge($data, [$id]));
            flash('Data pemilik diperbarui.');
            redirect('/pemilik/' . $id);
        }
    }
    render('owner_form', compact('owner'));
}

function h_owner_detail(int $id): void
{
    $owner = q1('SELECT * FROM owners WHERE id=?', [$id]);
    if (!$owner) { render_error(404, 'Pemilik tidak ditemukan.'); }
    $pets = q('SELECT * FROM pets WHERE owner_id=? ORDER BY nama', [$id]);
    $visits = q('SELECT v.*, p.nama pet_nama FROM visits v JOIN pets p ON p.id=v.pet_id WHERE p.owner_id=? ORDER BY v.jadwal DESC LIMIT 10', [$id]);
    $invoices = q('SELECT * FROM invoices WHERE owner_id=? ORDER BY created_at DESC LIMIT 10', [$id]);
    render('owner_detail', compact('owner', 'pets', 'visits', 'invoices'));
}

function h_owner_delete(int $id): void
{
    try {
        run('DELETE FROM owners WHERE id=?', [$id]);
        flash('Pemilik dihapus.');
    } catch (PDOException $e) {
        flash('Pemilik tidak bisa dihapus karena masih punya hewan atau invoice.', 'error');
        redirect('/pemilik/' . $id);
    }
    redirect('/pemilik');
}

function validasi_hewan(): array
{
    $ownerId = to_int($_POST['owner_id'] ?? null);
    $jenis = post('jenis');
    $nama = post('nama');
    $ras = post('ras');
    $umur = to_int($_POST['umur'] ?? null);
    $berat = str_replace(',', '.', post('berat_kg'));
    if (!$ownerId || !q1('SELECT 1 FROM owners WHERE id=?', [$ownerId])) { return [null, 'Pilih pemilik.']; }
    if ($nama === '' || $ras === '') { return [null, 'Nama dan ras wajib diisi.']; }
    if (!in_array($jenis, JENIS_HEWAN, true)) { return [null, 'Jenis hewan tidak valid.']; }
    if ($umur === null || $umur < 0 || !is_numeric($berat) || (float)$berat <= 0) { return [null, 'Umur dan berat harus berupa angka yang valid.']; }
    $h = buat_model_hewan($nama, $jenis, $ras, $umur, $berat); // lewat model (encapsulation)
    return [[$ownerId, $h->getNama(), $h->getJenis(), $h->getRas(), $h->getUmur(), $h->getBeratKg(), post('catatan')], null];
}

function h_pets(): void
{
    $cari = get('q');
    $jenis = get('jenis');
    $sql = 'SELECT p.*, o.nama owner_nama FROM pets p JOIN owners o ON o.id=p.owner_id WHERE (p.nama LIKE ? OR o.nama LIKE ? OR p.ras LIKE ?)';
    $args = ["%$cari%", "%$cari%", "%$cari%"];
    if (in_array($jenis, JENIS_HEWAN, true)) { $sql .= ' AND p.jenis=?'; $args[] = $jenis; }
    $rows = q($sql . ' ORDER BY p.nama', $args);
    render('pets', compact('rows', 'cari', 'jenis'));
}

function h_pet_new(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$data, $err] = validasi_hewan();
        if ($err) {
            flash($err, 'error');
        } else {
            run('INSERT INTO pets (owner_id,nama,jenis,ras,umur,berat_kg,catatan,created_at) VALUES (?,?,?,?,?,?,?,?)', array_merge($data, [now_str()]));
            flash('Hewan ditambahkan.');
            redirect('/pemilik/' . $data[0]);
        }
    }
    $owners = q('SELECT id,nama FROM owners ORDER BY nama');
    $selOwner = to_int($_POST['owner_id'] ?? ($_GET['owner_id'] ?? null));
    render('pet_form', ['pet' => null, 'owners' => $owners, 'selOwner' => $selOwner]);
}

function h_pet_edit(int $id): void
{
    $pet = q1('SELECT * FROM pets WHERE id=?', [$id]);
    if (!$pet) { render_error(404, 'Hewan tidak ditemukan.'); }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$data, $err] = validasi_hewan();
        if ($err) {
            flash($err, 'error');
        } else {
            run('UPDATE pets SET owner_id=?,nama=?,jenis=?,ras=?,umur=?,berat_kg=?,catatan=? WHERE id=?', array_merge($data, [$id]));
            flash('Data hewan diperbarui.');
            redirect('/hewan/' . $id);
        }
    }
    $owners = q('SELECT id,nama FROM owners ORDER BY nama');
    render('pet_form', ['pet' => $pet, 'owners' => $owners, 'selOwner' => (int)$pet['owner_id']]);
}

function h_pet_detail(int $id): void
{
    $pet = q1('SELECT p.*, o.nama owner_nama, o.telepon FROM pets p JOIN owners o ON o.id=p.owner_id WHERE p.id=?', [$id]);
    if (!$pet) { render_error(404, 'Hewan tidak ditemukan.'); }
    $health = q('SELECT * FROM health_records WHERE pet_id=? ORDER BY tanggal DESC', [$id]);
    $visits = q('SELECT v.*, (SELECT group_concat(nama, \', \') FROM visit_services WHERE visit_id=v.id) layanan FROM visits v WHERE pet_id=? ORDER BY jadwal DESC LIMIT 10', [$id]);
    render('pet_detail', compact('pet', 'health', 'visits'));
}

function h_pet_delete(int $id): void
{
    $pet = q1('SELECT owner_id FROM pets WHERE id=?', [$id]);
    if (!$pet) { render_error(404, 'Hewan tidak ditemukan.'); }
    try {
        run('DELETE FROM pets WHERE id=?', [$id]);
        flash('Hewan dihapus.');
    } catch (PDOException $e) {
        flash('Hewan tidak bisa dihapus karena punya riwayat kunjungan.', 'error');
        redirect('/hewan/' . $id);
    }
    redirect('/pemilik/' . $pet['owner_id']);
}

function h_health_add(int $id): void
{
    if (!q1('SELECT 1 FROM pets WHERE id=?', [$id])) { render_error(404, 'Hewan tidak ditemukan.'); }
    $jenis = post('jenis');
    $nama = post('nama');
    $tanggal = post('tanggal');
    $tempo = post('jatuh_tempo') ?: null;
    if (!valid_date($tanggal) || ($tempo !== null && !valid_date($tempo))) {
        flash('Format tanggal tidak valid.', 'error');
    } elseif (!in_array($jenis, ['Vaksin', 'Obat Cacing', 'Anti Kutu', 'Pemeriksaan'], true) || $nama === '') {
        flash('Jenis dan nama catatan wajib diisi.', 'error');
    } else {
        run('INSERT INTO health_records (pet_id,jenis,nama,tanggal,jatuh_tempo,catatan) VALUES (?,?,?,?,?,?)', [$id, $jenis, $nama, $tanggal, $tempo, post('catatan')]);
        flash('Catatan kesehatan ditambahkan.');
    }
    redirect('/hewan/' . $id);
}

function h_health_delete(int $id): void
{
    $r = q1('SELECT pet_id FROM health_records WHERE id=?', [$id]);
    if (!$r) { render_error(404, 'Catatan tidak ditemukan.'); }
    run('DELETE FROM health_records WHERE id=?', [$id]);
    flash('Catatan dihapus.');
    redirect('/hewan/' . $r['pet_id']);
}
