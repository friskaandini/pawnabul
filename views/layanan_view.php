<?php
/** CRUD paket layanan grooming serta kandang (khusus Admin). */

function h_services(): void
{
    require_admin();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sid = to_int($_POST['id'] ?? null);
        $galat = null;
        try {
            $lay = new Layanan(post('nama'), post('kategori'), to_int($_POST['harga'] ?? null), to_int($_POST['durasi_menit'] ?? null, 30));
            $nama = $lay->getNama();
            $kat = $lay->getKategori();
            $harga = $lay->getHarga();
            $durasi = $lay->getDurasi();
        } catch (InvalidArgumentException $e) {
            $galat = $e->getMessage();
        }
        if ($galat !== null) {
            flash($galat, 'error');
        } else {
            $aktif = isset($_POST['aktif']) ? 1 : 0;
            if ($sid) {
                run('UPDATE services SET nama=?,kategori=?,harga=?,durasi_menit=?,deskripsi=?,aktif=? WHERE id=?', [$nama, $kat, $harga, $durasi, post('deskripsi'), $aktif, $sid]);
            } else {
                run('INSERT INTO services (nama,kategori,harga,durasi_menit,deskripsi,aktif) VALUES (?,?,?,?,?,?)', [$nama, $kat, $harga, $durasi, post('deskripsi'), $aktif]);
            }
            flash('Layanan disimpan.');
            redirect('/layanan');
        }
    }
    $editId = to_int($_GET['edit'] ?? null);
    render('services', ['rows' => q('SELECT * FROM services ORDER BY kategori,nama'), 'edit' => $editId ? q1('SELECT * FROM services WHERE id=?', [$editId]) : null]);
}

function h_service_delete(int $id): void { hapus_master('services', $id, '/layanan', 'Layanan tidak bisa dihapus.'); }

function h_cages(): void
{
    require_admin();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $cid = to_int($_POST['id'] ?? null);
        $nomor = strtoupper(post('nomor'));
        $jenis = post('jenis_hewan');
        if ($nomor === '' || !in_array($jenis, JENIS_HEWAN, true)) {
            flash('Nomor kandang dan jenis hewan wajib diisi.', 'error');
        } else {
            try {
                if ($cid) { run('UPDATE cages SET nomor=?, jenis_hewan=? WHERE id=?', [$nomor, $jenis, $cid]); }
                else { run('INSERT INTO cages (nomor,jenis_hewan) VALUES (?,?)', [$nomor, $jenis]); }
                flash('Kandang disimpan.');
                redirect('/kandang');
            } catch (PDOException $e) {
                flash('Nomor kandang sudah dipakai.', 'error');
            }
        }
    }
    $editId = to_int($_GET['edit'] ?? null);
    $rows = q("SELECT c.*, (SELECT p.nama FROM visits v JOIN pets p ON p.id=v.pet_id
               WHERE v.cage_id=c.id AND v.status IN ('Terjadwal','Berlangsung') LIMIT 1) penghuni FROM cages c ORDER BY c.nomor");
    render('cages', ['rows' => $rows, 'edit' => $editId ? q1('SELECT * FROM cages WHERE id=?', [$editId]) : null]);
}

function h_cage_delete(int $id): void { hapus_master('cages', $id, '/kandang', 'Kandang tidak bisa dihapus karena punya riwayat kunjungan.'); }
