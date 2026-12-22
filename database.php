<?php
/** SQLite: skema + data contoh PAWNABUL. */

const SCHEMA_SQL = <<<'SQL'

CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL, username TEXT NOT NULL UNIQUE, password TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'Pegawai' CHECK (role IN ('Admin','Pegawai')),
  aktif INTEGER NOT NULL DEFAULT 1
);
CREATE TABLE IF NOT EXISTS owners (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL, telepon TEXT NOT NULL, email TEXT NOT NULL DEFAULT '',
  alamat TEXT NOT NULL DEFAULT '', created_at TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS pets (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  owner_id INTEGER NOT NULL, nama TEXT NOT NULL,
  jenis TEXT NOT NULL CHECK (jenis IN ('Kucing','Anjing','Kelinci')),
  ras TEXT NOT NULL, umur INTEGER NOT NULL CHECK (umur >= 0),
  berat_kg REAL NOT NULL CHECK (berat_kg > 0),
  catatan TEXT NOT NULL DEFAULT '', created_at TEXT NOT NULL,
  FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE RESTRICT
);
CREATE TABLE IF NOT EXISTS health_records (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_id INTEGER NOT NULL,
  jenis TEXT NOT NULL CHECK (jenis IN ('Vaksin','Obat Cacing','Anti Kutu','Pemeriksaan')),
  nama TEXT NOT NULL, tanggal TEXT NOT NULL, jatuh_tempo TEXT, catatan TEXT NOT NULL DEFAULT '',
  FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS services (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL, kategori TEXT NOT NULL, harga INTEGER NOT NULL CHECK (harga >= 0),
  durasi_menit INTEGER NOT NULL DEFAULT 30, deskripsi TEXT NOT NULL DEFAULT '',
  aktif INTEGER NOT NULL DEFAULT 1
);
CREATE TABLE IF NOT EXISTS cages (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nomor TEXT NOT NULL UNIQUE, jenis_hewan TEXT NOT NULL,
  status TEXT NOT NULL DEFAULT 'Kosong' CHECK (status IN ('Kosong','Terisi'))
);
CREATE TABLE IF NOT EXISTS products (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL, kategori TEXT NOT NULL DEFAULT 'Umum',
  harga INTEGER NOT NULL CHECK (harga >= 0), stok INTEGER NOT NULL DEFAULT 0 CHECK (stok >= 0)
);
CREATE TABLE IF NOT EXISTS invoices (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nomor TEXT NOT NULL UNIQUE, owner_id INTEGER NOT NULL, kasir_id INTEGER,
  subtotal INTEGER NOT NULL, diskon INTEGER NOT NULL DEFAULT 0, total INTEGER NOT NULL,
  metode TEXT NOT NULL, jumlah_bayar INTEGER NOT NULL, kembalian INTEGER NOT NULL DEFAULT 0,
  created_at TEXT NOT NULL,
  FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE RESTRICT,
  FOREIGN KEY (kasir_id) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS visits (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pet_id INTEGER NOT NULL,
  tipe TEXT NOT NULL CHECK (tipe IN ('Grooming','Penitipan','Keduanya')),
  cage_id INTEGER, groomer_id INTEGER,
  jadwal TEXT NOT NULL, tanggal_masuk TEXT NOT NULL, tanggal_keluar TEXT NOT NULL,
  lama_hari INTEGER NOT NULL DEFAULT 0 CHECK (lama_hari >= 0),
  biaya_menginap INTEGER NOT NULL DEFAULT 0, biaya_layanan INTEGER NOT NULL DEFAULT 0,
  total_biaya INTEGER NOT NULL DEFAULT 0,
  status TEXT NOT NULL DEFAULT 'Terjadwal'
    CHECK (status IN ('Terjadwal','Berlangsung','Selesai','Dibayar','Batal')),
  invoice_id INTEGER, catatan TEXT NOT NULL DEFAULT '', created_at TEXT NOT NULL,
  FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE RESTRICT,
  FOREIGN KEY (cage_id) REFERENCES cages(id) ON DELETE RESTRICT,
  FOREIGN KEY (groomer_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS visit_services (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  visit_id INTEGER NOT NULL, service_id INTEGER, nama TEXT NOT NULL, harga INTEGER NOT NULL,
  FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE CASCADE,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS invoice_items (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  invoice_id INTEGER NOT NULL, visit_id INTEGER, product_id INTEGER,
  pet_nama TEXT, tipe TEXT NOT NULL CHECK (tipe IN ('Penitipan','Layanan','Produk')),
  deskripsi TEXT NOT NULL, qty INTEGER NOT NULL, harga INTEGER NOT NULL, subtotal INTEGER NOT NULL,
  FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
  FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE SET NULL,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);
CREATE INDEX IF NOT EXISTS idx_visits_jadwal ON visits(jadwal);
CREATE INDEX IF NOT EXISTS idx_visits_pet ON visits(pet_id);
CREATE INDEX IF NOT EXISTS idx_pets_owner ON pets(owner_id);
CREATE INDEX IF NOT EXISTS idx_items_invoice ON invoice_items(invoice_id);
SQL;

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        if (!extension_loaded('pdo_sqlite')) {
            http_response_code(500);
            exit('<h3>Ekstensi pdo_sqlite belum aktif.</h3><p>Buka php.ini, hapus tanda ; di depan <code>extension=pdo_sqlite</code> dan <code>extension=sqlite3</code>, lalu restart PHP/Apache.</p>');
        }
        if (!is_writable(dirname(DB_PATH))) {
            http_response_code(500);
            exit('<h3>Folder proyek tidak bisa ditulis.</h3><p>Aplikasi perlu membuat file pethotel.db di folder ini. Beri izin tulis pada folder tersebut.</p>');
        }
        $dir = dirname(DB_PATH);
        if (!is_dir($dir)) { mkdir($dir, 0775, true); }
        $baru = !file_exists(DB_PATH);
        $pdo = new PDO('sqlite:' . DB_PATH);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
        if ($baru) { init_db($pdo); }
    }
    return $pdo;
}

function now_str(): string { return date('Y-m-d H:i:s'); }
function today_str(): string { return date('Y-m-d'); }

function init_db(PDO $db): void
{
    $db->exec(SCHEMA_SQL);
    if ((int)$db->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
        seed_db($db);
    }
}

function seed_db(PDO $db): void
{
    $ins = function (string $sql, array $rows) use ($db) {
        $st = $db->prepare($sql);
        foreach ($rows as $r) { $st->execute($r); }
    };
    $d = fn(int $n): string => date('Y-m-d', strtotime(($n >= 0 ? '+' : '') . $n . ' days'));
    $now = now_str();
    $db->beginTransaction();
    $ins('INSERT INTO users (nama, username, password, role) VALUES (?,?,?,?)', [
        ['Administrator', 'admin', password_hash('admin123', PASSWORD_DEFAULT), 'Admin'],
        ['Rani Groomer', 'pegawai', password_hash('pegawai123', PASSWORD_DEFAULT), 'Pegawai'],
        ['Dimas Kasir', 'dimas', password_hash('dimas123', PASSWORD_DEFAULT), 'Pegawai'],
    ]);
    $ins('INSERT INTO owners (nama, telepon, email, alamat, created_at) VALUES (?,?,?,?,?)', [
        ['Ayu Lestari', '081234567890', 'ayu@example.com', 'Jl. Melati No. 10', $now],
        ['Budi Santoso', '082233445566', 'budi@example.com', 'Jl. Kenanga No. 5', $now],
        ['Citra Dewi', '085711223344', '', 'Jl. Mawar No. 21', $now],
    ]);
    $ins('INSERT INTO pets (owner_id, nama, jenis, ras, umur, berat_kg, catatan, created_at) VALUES (?,?,?,?,?,?,?,?)', [
        [1, 'Milo', 'Kucing', 'Domestik', 2, 4.2, '', $now],
        [1, 'Mochi', 'Kelinci', 'Mini Rex', 1, 1.5, '', $now],
        [1, 'Luna', 'Kucing', 'Persia', 3, 3.8, 'Bulu mudah kusut', $now],
        [2, 'Bruno', 'Anjing', 'Golden Retriever', 3, 18.0, 'Takut suara dryer', $now],
        [3, 'Coco', 'Anjing', 'Pomeranian', 2, 3.5, '', $now],
        [3, 'Kiki', 'Kucing', 'Anggora', 4, 4.0, 'Alergi shampoo wangi', $now],
    ]);
    $ins('INSERT INTO services (nama, kategori, harga, durasi_menit, deskripsi) VALUES (?,?,?,?,?)', [
        ['Mandi & Sisir', 'Grooming', 50000, 60, 'Mandi, pengeringan, dan sisir.'],
        ['Potong Kuku', 'Perawatan', 20000, 15, 'Perawatan kuku hewan.'],
        ['Paket Lengkap', 'Grooming', 85000, 90, 'Mandi, sisir, dan potong kuku.'],
        ['Bersih Telinga', 'Perawatan', 25000, 15, 'Pembersihan telinga.'],
        ['Anti Kutu & Jamur', 'Perawatan', 40000, 30, 'Perawatan anti kutu dan jamur.'],
        ['Trimming Bulu', 'Grooming', 60000, 60, 'Merapikan dan memotong bulu.'],
        ['Spa & Aromaterapi', 'Grooming', 75000, 75, 'Pijat ringan dan aromaterapi.'],
    ]);
    $ins('INSERT INTO cages (nomor, jenis_hewan) VALUES (?,?)', [
        ['K-01', 'Kucing'], ['K-02', 'Kucing'], ['K-03', 'Kucing'], ['A-01', 'Anjing'],
        ['A-02', 'Anjing'], ['A-03', 'Anjing'], ['L-01', 'Kelinci'], ['L-02', 'Kelinci'],
    ]);
    $ins('INSERT INTO products (nama, kategori, harga, stok) VALUES (?,?,?,?)', [
        ['Makanan Kucing 1 kg', 'Makanan', 45000, 20], ['Makanan Anjing 1 kg', 'Makanan', 52000, 15],
        ['Shampoo Anti Kutu 250 ml', 'Perawatan', 38000, 12], ['Kalung Lonceng', 'Aksesoris', 25000, 30],
        ['Pasir Kucing 5 L', 'Kebersihan', 30000, 18], ['Snack Training', 'Makanan', 15000, 40],
    ]);
    $ins('INSERT INTO health_records (pet_id, jenis, nama, tanggal, jatuh_tempo, catatan) VALUES (?,?,?,?,?,?)', [
        [1, 'Vaksin', 'Vaksin F3', $d(-350), $d(15), ''], [3, 'Vaksin', 'Vaksin F4', $d(-370), $d(-5), ''],
        [4, 'Vaksin', 'Vaksin Rabies', $d(-340), $d(7), ''], [5, 'Obat Cacing', 'Drontal', $d(-80), $d(10), ''],
        [2, 'Pemeriksaan', 'Cek kesehatan rutin', $d(-30), null, 'Sehat'],
    ]);
    // kunjungan contoh: Ayu menitipkan Milo + grooming Mochi (siap checkout 1 struk)
    $v = 'INSERT INTO visits (pet_id,tipe,cage_id,groomer_id,jadwal,tanggal_masuk,tanggal_keluar,lama_hari,biaya_menginap,biaya_layanan,total_biaya,status,created_at) VALUES ';
    $db->prepare($v . "(1,'Keduanya',1,2,?,?,?,2,60000,50000,110000,'Berlangsung',?)")->execute([$d(-1) . ' 10:00', $d(-1), $d(1), $now]);
    $db->exec("UPDATE cages SET status='Terisi' WHERE id=1");
    $db->exec("INSERT INTO visit_services (visit_id,service_id,nama,harga) VALUES (1,1,'Mandi & Sisir',50000)");
    $db->prepare($v . "(2,'Grooming',NULL,2,?,?,?,0,0,85000,85000,'Berlangsung',?)")->execute([$d(0) . ' 09:00', $d(0), $d(0), $now]);
    $db->exec("INSERT INTO visit_services (visit_id,service_id,nama,harga) VALUES (2,3,'Paket Lengkap',85000)");
    $db->prepare($v . "(5,'Grooming',NULL,2,?,?,?,0,0,60000,60000,'Terjadwal',?)")->execute([$d(0) . ' 14:00', $d(0), $d(0), $now]);
    $db->exec("INSERT INTO visit_services (visit_id,service_id,nama,harga) VALUES (3,6,'Trimming Bulu',60000)");
    // riwayat invoice untuk grafik
    $hist = [[-6, 185000], [-5, 95000], [-4, 260000], [-3, 140000], [-2, 210000], [-1, 120000]];
    foreach ($hist as $i => [$off, $total]) {
        $n = $i + 1;
        $db->prepare('INSERT INTO invoices (nomor,owner_id,kasir_id,subtotal,diskon,total,metode,jumlah_bayar,kembalian,created_at) VALUES (?,?,?,?,0,?,?,?,0,?)')
            ->execute(['PWN-' . str_replace('-', '', $d($off)) . '-001', $n % 2 ? 2 : 3, 3, $total, $total, $n % 2 ? 'Tunai' : 'QRIS', $total, $d($off) . ' 15:30:00']);
        $db->prepare("INSERT INTO invoice_items (invoice_id,pet_nama,tipe,deskripsi,qty,harga,subtotal) VALUES (?,?,'Layanan','Paket Lengkap',1,?,?)")
            ->execute([$n, $n % 2 ? 'Bruno' : 'Coco', $total, $total]);
    }
    $db->commit();
}
