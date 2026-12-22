<?php
/** Bootstrap PAWNABUL: konfigurasi, helper, sesi, CSRF, auth, dan router. */

define('ROOT_PATH', dirname(__DIR__));
define('DB_PATH', ROOT_PATH . '/pethotel.db');

date_default_timezone_set('Asia/Jakarta');

// Cadangan bila ekstensi mbstring belum aktif di php.ini
if (!function_exists('mb_substr')) {
    function mb_substr($s, $start, $len = null) { return $len === null ? substr((string)$s, $start) : substr((string)$s, $start, $len); }
}
if (!function_exists('mb_strtoupper')) {
    function mb_strtoupper($s) { return strtoupper((string)$s); }
}

foreach (['hewan', 'pemilik', 'layanan', 'user', 'transaksi'] as $_m) {
    require ROOT_PATH . '/models/' . $_m . '.php';
}
require ROOT_PATH . '/database.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

const JENIS_HEWAN = ['Kucing', 'Anjing', 'Kelinci'];
const TIPE_KUNJUNGAN = ['Grooming', 'Penitipan', 'Keduanya'];
const METODE = ['Tunai', 'QRIS', 'Transfer', 'Kartu'];
const PEMBELI_UMUM = 'Pembeli Umum'; // pemilik bayangan untuk penjualan toko tanpa hewan
const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

const NAV = [
    ['Menu', [['Dashboard', '/', 'dashboard'], ['Check-In', '/checkin', 'paw'],
              ['Check-Out', '/checkout', 'wallet'], ['Transaksi', '/kunjungan', 'calendar'],
              ['Toko', '/toko', 'box'], ['Invoice', '/invoice', 'receipt'],
              ['Pemilik', '/pemilik', 'users'], ['Hewan', '/hewan', 'heart']]],
    ['Admin', [['Layanan', '/layanan', 'scissors'], ['Kandang', '/kandang', 'home'],
               ['Laporan', '/laporan', 'chart'], ['Pegawai', '/pegawai', 'staff']]],
];

const ICONS = [
    'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="2"/><rect x="14" y="3" width="7" height="5" rx="2"/><rect x="14" y="12" width="7" height="9" rx="2"/><rect x="3" y="16" width="7" height="5" rx="2"/>',
    'calendar' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/>',
    'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c2 .8 3.5 2.6 3.5 5.7"/>',
    'paw' => '<circle cx="6" cy="10" r="1.8"/><circle cx="10" cy="6" r="1.8"/><circle cx="14" cy="6" r="1.8"/><circle cx="18" cy="10" r="1.8"/><path d="M12 12c-3 0-5.5 3-5.5 5.2 0 1.6 1.4 2.3 2.8 2.3 1 0 1.7-.5 2.7-.5s1.7.5 2.7.5c1.4 0 2.8-.7 2.8-2.3C17.5 15 15 12 12 12z"/>',
    'scissors' => '<circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M8.1 8.1 20 20M8.1 15.9 20 4"/>',
    'home' => '<path d="M3 11 12 3l9 8"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
    'receipt' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
    'box' => '<path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
    'chart' => '<path d="M4 20V10M10 20V4M16 20v-8M21 20H3"/>',
    'heart' => '<path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0 1 12 7.5 4.3 4.3 0 0 1 19.5 10C19.5 15.4 12 20 12 20z"/>',
    'staff' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/>',
    'logout' => '<path d="M9 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4M16 8l4 4-4 4M20 12H9"/>',
    'plus' => '<path d="M12 5v14M5 12h14"/>',
    'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
    'edit' => '<path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16z"/>',
    'trash' => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
    'check' => '<path d="m5 12 5 5 9-10"/>',
    'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
    'printer' => '<path d="M7 9V3h10v6M7 17H5a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2"/><rect x="7" y="14" width="10" height="7" rx="1"/>',
    'bell' => '<path d="M6 16V11a6 6 0 0 1 12 0v5l2 2H4z"/><path d="M10 21h4"/>',
    'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
    'play' => '<path d="M7 5l12 7-12 7z"/>',
    'wallet' => '<rect x="3" y="6" width="18" height="14" rx="3"/><path d="M3 10h18M16 15h2"/>',
    'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'download' => '<path d="M12 4v11M7 11l5 5 5-5M5 20h14"/>',
    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
];

// ------------------------------------------------------------ helper tampilan
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function icon(string $name, int $size = 20): string
{
    return '<svg class="i" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . (ICONS[$name] ?? '') . '</svg>';
}

function rupiah($n): string { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }

function tgl($s): string
{
    $d = DateTime::createFromFormat('Y-m-d', substr((string)$s, 0, 10));
    return $d ? ((int)$d->format('j')) . ' ' . BULAN[(int)$d->format('n') - 1] . ' ' . $d->format('Y') : '-';
}

function jam($s): string { return $s && strlen((string)$s) >= 16 ? substr((string)$s, 11, 5) : ''; }

/** Folder aplikasi di URL (apa adanya, boleh berisi spasi atau tanda kurung). */
function base_dir(): string
{
    static $b = null;
    if ($b !== null) { return $b; }
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = rtrim(dirname($script), '/');
    if ($dir === '.' || basename($script) !== 'index.php') { $dir = ''; }
    return $b = $dir;
}

/** Versi aman untuk dipakai di link/redirect (spasi dll. di-encode). */
function base_path(): string
{
    return implode('/', array_map('rawurlencode', explode('/', base_dir())));
}

function url(string $path = '/'): string { return base_path() . $path; }
function asset(string $path): string { return base_path() . '/assets/' . $path; }

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function flash(string $msg, string $type = 'success'): void { $_SESSION['flash'][] = [$type, $msg]; }

function take_flash(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
    return $_SESSION['csrf'];
}

function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">'; }

function render(string $view, array $data = []): void
{
    $data['user'] = current_user();
    $data['today'] = today_str();
    if ($data['user'] && empty($data['_bare'])) {
        $r = q1('SELECT COUNT(*) total, SUM(status=\'Terisi\') terisi FROM cages');
        $data['occ_total'] = (int)$r['total'];
        $data['occ_terisi'] = (int)($r['terisi'] ?? 0);
    }
    extract($data, EXTR_SKIP);
    ob_start();
    require ROOT_PATH . '/templates/' . $view . '.php';
    $content = ob_get_clean();
    if (!empty($_bare)) {
        echo $content;
    } else {
        require ROOT_PATH . '/templates/layout.php';
    }
}

function render_error(int $kode, string $pesan): void
{
    http_response_code($kode);
    render('error', ['kode' => $kode, 'pesan' => $pesan, 'title' => 'Error ' . $kode, 'heading' => 'Oops, ' . $kode, 'sub' => '', 'actions' => '', '_bare' => current_user() === null]);
    exit;
}

// ------------------------------------------------------------ input & database
function q(string $sql, array $args = []): array
{
    $st = db()->prepare($sql);
    $st->execute($args);
    return $st->fetchAll();
}

function q1(string $sql, array $args = []): ?array
{
    $st = db()->prepare($sql);
    $st->execute($args);
    $r = $st->fetch();
    return $r === false ? null : $r;
}

function run(string $sql, array $args = []): int
{
    $st = db()->prepare($sql);
    $st->execute($args);
    return (int)db()->lastInsertId();
}

function clean($v): string { return trim((string)($v ?? '')); }
function post(string $k): string { return clean($_POST[$k] ?? ''); }
function get(string $k): string { return clean($_GET[$k] ?? ''); }

function to_int($v, ?int $default = null): ?int
{
    if ($v === null) { return $default; }
    $v = trim((string)$v);
    return preg_match('/^-?\d+$/', $v) ? (int)$v : $default;
}

function arr($v): array { return is_array($v) ? $v : []; }

function valid_date(string $s, string $fmt = 'Y-m-d'): bool
{
    $d = DateTime::createFromFormat($fmt, $s);
    return $d !== false && $d->format($fmt) === $s;
}

function add_days(string $date, int $n): string
{
    return (new DateTime($date))->modify(($n >= 0 ? '+' : '') . $n . ' days')->format('Y-m-d');
}

function selected($cond): string { return $cond ? 'selected' : ''; }
function checked($cond): string { return $cond ? 'checked' : ''; }

// ------------------------------------------------------------ auth
function current_user(): ?array
{
    static $loaded = false, $user = null;
    if (!$loaded) {
        $loaded = true;
        if (!empty($_SESSION['uid'])) {
            $user = q1('SELECT * FROM users WHERE id=? AND aktif=1', [$_SESSION['uid']]);
            if ($user === null) { unset($_SESSION['uid']); }
        }
    }
    return $user;
}

function require_login(): array
{
    $u = current_user();
    if ($u === null) { redirect('/login'); }
    return $u;
}

function require_admin(): array
{
    $u = require_login();
    if ($u['role'] !== 'Admin') { render_error(403, 'Halaman ini khusus Admin.'); }
    return $u;
}

function check_csrf(): void
{
    $t = $_POST['csrf_token'] ?? '';
    if (!is_string($t) || $t === '' || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        render_error(400, 'Token keamanan tidak valid. Muat ulang halaman.');
    }
}

// ------------------------------------------------------------ router
function dispatch(array $routes): void
{
    $uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $base = base_dir();
    if ($base !== '' && strpos($uri, $base) === 0) { $uri = substr($uri, strlen($base)); }
    $uri = '/' . trim($uri, '/');
    if ($uri === '/index.php') { $uri = '/'; }
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    foreach ($routes as $route) {
        [$m, $pattern, $handler] = $route;
        if ($m !== $method) { continue; }
        $regex = '#^' . str_replace('\{id\}', '(\d+)', preg_quote($pattern, '#')) . '$#';
        if (preg_match($regex, $uri, $mt)) {
            array_shift($mt);
            if ($handler !== 'h_login') { require_login(); }
            if ($method === 'POST') { check_csrf(); }
            call_user_func_array($handler, array_map('intval', $mt));
            return;
        }
    }
    render_error(404, 'Halaman tidak ditemukan.');
}

// ------------------------------------------------------------ helper view
function status_badge(string $s): string
{
    $m = ['Terjadwal' => '', 'Berlangsung' => 'b-info', 'Selesai' => 'b-warn', 'Dibayar' => 'b-success', 'Batal' => 'b-danger'];
    return '<span class="badge ' . ($m[$s] ?? '') . '">' . e($s) . '</span>';
}

function tipe_badge(string $t): string
{
    $cls = $t === 'Grooming' ? 'b-success' : ($t === 'Penitipan' ? 'b-info' : 'b-warn');
    return '<span class="badge ' . $cls . '">' . ($t === 'Keduanya' ? 'Grooming + Penitipan' : e($t)) . '</span>';
}

function del_form(string $url, string $msg): string
{
    return '<form class="inline" method="post" action="' . e($url) . '" data-confirm="' . e($msg) . '">' . csrf_field()
        . '<button class="btn btn-danger btn-sm btn-icon" title="Hapus">' . icon('trash', 16) . '</button></form>';
}

// ------------------------------------------------------------ helper bersama
/** Memuat objek Pemilik dari database beserta semua hewannya (1 pemilik -> banyak hewan). */
function muat_pemilik(int $ownerId): ?Pemilik
{
    $row = q1('SELECT * FROM owners WHERE id=?', [$ownerId]);
    if (!$row) { return null; }
    $pemilik = Pemilik::dariDb($row);
    foreach (q('SELECT * FROM pets WHERE owner_id=? ORDER BY nama', [$ownerId]) as $p) {
        $pemilik->tambahHewan(hewan_dari_db($p));
    }
    return $pemilik;
}

function free_cage($cageId): void
{
    if ($cageId) { run("UPDATE cages SET status='Kosong' WHERE id=?", [$cageId]); }
}

function hapus_master(string $tabel, int $id, string $back, string $pesanGagal): void
{
    require_admin();
    $boleh = ['services', 'cages', 'products', 'users'];
    if (!in_array($tabel, $boleh, true)) { render_error(400, 'Tabel tidak valid.'); }
    try {
        run("DELETE FROM $tabel WHERE id=?", [$id]);
        flash('Data dihapus.');
    } catch (PDOException $e) {
        flash($pesanGagal, 'error');
    }
    redirect($back);
}
