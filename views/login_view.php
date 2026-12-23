<?php
/** Login dan logout, serta CRUD pegawai (khusus Admin). */

function h_login(): void
{
    if (current_user()) { redirect('/'); }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        check_csrf();
        $u = q1('SELECT * FROM users WHERE username=? AND aktif=1', [post('username')]);
        if ($u && password_verify((string)($_POST['password'] ?? ''), $u['password'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)$u['id'];
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
            redirect('/');
        }
        flash('Username atau password salah.', 'error');
    }
    render('login', ['title' => 'Masuk', '_bare' => true]);
}

function h_logout(): void
{
    $_SESSION = [];
    session_destroy();
    header('Location: ' . url('/login'));
    exit;
}

function h_staff(): void
{
    $me = require_admin();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $uid = to_int($_POST['id'] ?? null);
        $pw = (string)($_POST['password'] ?? '');
        $galat = null;
        try {
            $akun = new User(post('nama'), post('username'), post('role'));
            $nama = $akun->getNama();
            $uname = $akun->getUsername();
            $role = $akun->getRole();
        } catch (InvalidArgumentException $e) {
            $galat = $e->getMessage();
        }
        if ($galat !== null) {
            flash($galat, 'error');
        } elseif ((!$uid && strlen($pw) < 6) || ($pw !== '' && strlen($pw) < 6)) {
            flash('Password minimal 6 karakter.', 'error');
        } elseif ($uid === (int)$me['id'] && ($role !== 'Admin' || !isset($_POST['aktif']))) {
            flash('Anda tidak dapat menurunkan atau menonaktifkan akun sendiri.', 'error');
        } else {
            try {
                $aktif = isset($_POST['aktif']) ? 1 : 0;
                if ($uid) {
                    run('UPDATE users SET nama=?,username=?,role=?,aktif=? WHERE id=?', [$nama, $uname, $role, $aktif, $uid]);
                    if ($pw !== '') { run('UPDATE users SET password=? WHERE id=?', [password_hash($pw, PASSWORD_DEFAULT), $uid]); }
                } else {
                    run('INSERT INTO users (nama,username,password,role,aktif) VALUES (?,?,?,?,?)', [$nama, $uname, password_hash($pw, PASSWORD_DEFAULT), $role, $aktif]);
                }
                flash('Pegawai disimpan.');
                redirect('/pegawai');
            } catch (PDOException $e) {
                flash('Username sudah dipakai.', 'error');
            }
        }
    }
    $editId = to_int($_GET['edit'] ?? null);
    render('staff', ['rows' => q('SELECT * FROM users ORDER BY role, nama'), 'edit' => $editId ? q1('SELECT * FROM users WHERE id=?', [$editId]) : null]);
}

function h_staff_delete(int $id): void
{
    $me = require_admin();
    if ($id === (int)$me['id']) { flash('Anda tidak dapat menghapus akun sendiri.', 'error'); redirect('/pegawai'); }
    hapus_master('users', $id, '/pegawai', 'Pegawai tidak bisa dihapus.');
}
