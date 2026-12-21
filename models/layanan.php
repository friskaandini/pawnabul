<?php
/** Model layanan grooming/perawatan. */

class Layanan
{
    private string $nama;
    private string $kategori;
    private int $harga;
    private int $durasi;

    public function __construct($nama, $kategori, $harga, $durasi = 30)
    {
        $this->setNama($nama);
        $this->setKategori($kategori);
        $this->setHarga($harga);
        $this->setDurasi($durasi);
    }

    public function getNama(): string { return $this->nama; }
    public function setNama($nama): void
    {
        $nama = trim((string)$nama);
        if ($nama === '') { throw new InvalidArgumentException('Nama layanan wajib diisi.'); }
        $this->nama = $nama;
    }

    public function getKategori(): string { return $this->kategori; }
    public function setKategori($kategori): void
    {
        $kategori = trim((string)$kategori);
        if ($kategori === '') { throw new InvalidArgumentException('Kategori layanan wajib diisi.'); }
        $this->kategori = $kategori;
    }

    public function getHarga(): int { return $this->harga; }
    public function setHarga($harga): void
    {
        if ($harga === null || (int)$harga < 0) { throw new InvalidArgumentException('Harga harus berupa angka 0 atau lebih.'); }
        $this->harga = (int)$harga;
    }

    public function getDurasi(): int { return $this->durasi; }
    public function setDurasi($durasi): void
    {
        if ($durasi === null || (int)$durasi < 1) { throw new InvalidArgumentException('Durasi minimal 1 menit.'); }
        $this->durasi = (int)$durasi;
    }
}
