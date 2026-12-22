<?php
/** Model OOP PAWNABUL: encapsulation, inheritance/abstraksi, polymorphism. */

const HARGA_DASAR_PENITIPAN = 30000; // per hari

abstract class HewanPeliharaan
{
    private string $nama;
    private string $jenis;
    private string $ras;
    private int $umur;
    private float $beratKg;
    private ?int $id = null;

    public function __construct(string $nama, string $jenis, string $ras, $umur, $beratKg)
    {
        $this->nama = $nama;
        $this->jenis = $jenis;
        $this->ras = $ras;
        $this->umur = (int)$umur;
        $this->beratKg = (float)$beratKg;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }
    public function getNama(): string { return $this->nama; }
    public function setNama(string $nama): void { $this->nama = $nama; }
    public function getJenis(): string { return $this->jenis; }
    public function getRas(): string { return $this->ras; }
    public function setRas(string $ras): void { $this->ras = $ras; }
    public function getUmur(): int { return $this->umur; }
    public function setUmur($umur): void { $this->umur = (int)$umur; }
    public function getBeratKg(): float { return $this->beratKg; }
    public function setBeratKg($berat): void { $this->beratKg = (float)$berat; }

    /** Tarif penitipan sesuai jenis hewan (polymorphism). */
    abstract public function hitungBiaya(int $hargaDasar, int $lamaHari): int;
}

class Kucing extends HewanPeliharaan
{
    public function __construct(string $nama, string $ras, $umur, $beratKg)
    {
        parent::__construct($nama, 'Kucing', $ras, $umur, $beratKg);
    }

    public function hitungBiaya(int $hargaDasar, int $lamaHari): int
    {
        return $hargaDasar * $lamaHari;
    }
}

class Anjing extends HewanPeliharaan
{
    public function __construct(string $nama, string $ras, $umur, $beratKg)
    {
        parent::__construct($nama, 'Anjing', $ras, $umur, $beratKg);
    }

    public function hitungBiaya(int $hargaDasar, int $lamaHari): int
    {
        $tambahan = $this->getBeratKg() > 10 ? 25000 : 0; // ras besar
        return ($hargaDasar + $tambahan) * $lamaHari;
    }
}

class Kelinci extends HewanPeliharaan
{
    public function __construct(string $nama, string $ras, $umur, $beratKg)
    {
        parent::__construct($nama, 'Kelinci', $ras, $umur, $beratKg);
    }

    public function hitungBiaya(int $hargaDasar, int $lamaHari): int
    {
        return max(0, $hargaDasar - 5000) * $lamaHari;
    }
}

function buat_model_hewan(string $nama, string $jenis, string $ras, $umur, $beratKg, ?int $id = null): HewanPeliharaan
{
    $kelas = ['Kucing' => Kucing::class, 'Anjing' => Anjing::class, 'Kelinci' => Kelinci::class];
    if (!isset($kelas[$jenis])) {
        throw new InvalidArgumentException('Jenis hewan harus Kucing, Anjing, atau Kelinci.');
    }
    $hewan = new $kelas[$jenis]($nama, $ras, $umur, $beratKg);
    $hewan->setId($id);
    return $hewan;
}

/** Membuat objek hewan dari satu baris tabel pets. */
function hewan_dari_db(array $row): HewanPeliharaan
{
    return buat_model_hewan($row['nama'], $row['jenis'], $row['ras'], $row['umur'], $row['berat_kg'], (int)$row['id']);
}
