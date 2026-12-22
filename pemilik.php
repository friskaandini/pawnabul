<?php
/** Model pemilik hewan (encapsulation + validasi di dalam kelas). Satu pemilik bisa punya banyak hewan. */

class Pemilik
{
    private ?int $id;
    private string $nama;
    private string $telepon;
    private string $email;
    private string $alamat;
    /** @var HewanPeliharaan[] daftar hewan milik pemilik ini (1 pemilik -> banyak hewan) */
    private array $daftarHewan = [];

    public function __construct($nama, $telepon, $email = '', $alamat = '', ?int $id = null)
    {
        $this->setNama($nama);
        $this->setTelepon($telepon);
        $this->email = trim((string)$email);
        $this->alamat = trim((string)$alamat);
        $this->id = $id;
    }

    public function getId(): ?int { return $this->id; }

    public function getNama(): string { return $this->nama; }

    public function setNama($nama): void
    {
        $nama = trim((string)$nama);
        if ($nama === '') { throw new InvalidArgumentException('Nama pemilik wajib diisi.'); }
        $this->nama = $nama;
    }

    public function getTelepon(): string { return $this->telepon; }

    public function setTelepon($telepon): void
    {
        $telepon = trim((string)$telepon);
        // '-' dipakai untuk pemilik bayangan "Pembeli Umum" (penjualan toko tanpa hewan)
        if ($telepon !== '-' && !preg_match('/^[0-9+\-\s]{6,20}$/', $telepon)) {
            throw new InvalidArgumentException('Nomor telepon tidak valid (6-20 digit).');
        }
        $this->telepon = $telepon;
    }

    public function getEmail(): string { return $this->email; }
    public function getAlamat(): string { return $this->alamat; }

    // ------------------------------------------------ relasi: 1 pemilik punya banyak hewan
    public function tambahHewan(HewanPeliharaan $hewan): void
    {
        $this->daftarHewan[] = $hewan;
    }

    /** @return HewanPeliharaan[] */
    public function getDaftarHewan(): array { return $this->daftarHewan; }

    public function jumlahHewan(): int { return count($this->daftarHewan); }

    public function cariHewan(int $hewanId): ?HewanPeliharaan
    {
        foreach ($this->daftarHewan as $h) {
            if ($h->getId() === $hewanId) { return $h; }
        }
        return null;
    }

    public function punyaHewan(HewanPeliharaan $hewan): bool
    {
        return in_array($hewan, $this->daftarHewan, true);
    }

    /** Membuat objek Pemilik dari satu baris tabel owners. */
    public static function dariDb(array $row): self
    {
        return new self($row['nama'], $row['telepon'], $row['email'] ?? '', $row['alamat'] ?? '', (int)$row['id']);
    }
}
