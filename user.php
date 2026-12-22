<?php
/** Model akun pegawai/admin. */

class User
{
    private string $nama;
    private string $username;
    private string $role;

    public function __construct($nama, $username, $role = 'Pegawai')
    {
        $nama = trim((string)$nama);
        $username = trim((string)$username);
        $role = trim((string)$role);
        if ($nama === '') { throw new InvalidArgumentException('Nama pegawai wajib diisi.'); }
        if (!preg_match('/^[A-Za-z0-9_.]{3,30}$/', $username)) {
            throw new InvalidArgumentException('Username 3-30 karakter (huruf, angka, titik, garis bawah).');
        }
        if (!in_array($role, ['Admin', 'Pegawai'], true)) { throw new InvalidArgumentException('Role harus Admin atau Pegawai.'); }
        $this->nama = $nama;
        $this->username = $username;
        $this->role = $role;
    }

    public function getNama(): string { return $this->nama; }
    public function getUsername(): string { return $this->username; }
    public function getRole(): string { return $this->role; }
    public function isAdmin(): bool { return $this->role === 'Admin'; }
}
