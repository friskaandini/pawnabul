<?php
/** Struk pembayaran: satu struk memuat banyak hewan milik satu pemilik. */

/** Satu baris struk (penitipan, layanan, atau produk). */
class ItemStruk
{
    private string $tipe;
    private string $deskripsi;
    private int $qty;
    private int $harga;
    private ?HewanPeliharaan $hewan;   // objek hewan yang dilayani (null untuk produk)
    private ?string $namaHewan;        // disimpan juga sebagai teks untuk riwayat invoice
    private ?int $visitId;
    private ?int $produkId;

    public function __construct(string $tipe, string $deskripsi, int $qty, int $harga, ?HewanPeliharaan $hewan = null, ?int $visitId = null, ?int $produkId = null, ?string $namaHewan = null)
    {
        $this->tipe = $tipe;
        $this->deskripsi = $deskripsi;
        $this->qty = $qty;
        $this->harga = $harga;
        $this->hewan = $hewan;
        $this->namaHewan = $hewan ? $hewan->getNama() : $namaHewan;
        $this->visitId = $visitId;
        $this->produkId = $produkId;
    }

    public function getTipe(): string { return $this->tipe; }
    public function getDeskripsi(): string { return $this->deskripsi; }
    public function getQty(): int { return $this->qty; }
    public function getHarga(): int { return $this->harga; }
    public function getHewan(): ?HewanPeliharaan { return $this->hewan; }
    public function getNamaHewan(): ?string { return $this->namaHewan; }
    public function getVisitId(): ?int { return $this->visitId; }
    public function getProdukId(): ?int { return $this->produkId; }
    public function subtotal(): int { return $this->qty * $this->harga; }
}

/**
 * Satu struk untuk satu Pemilik, berisi item dari banyak hewan miliknya.
 * Item dikelompokkan per hewan saat dicetak; total dihitung sekali.
 */
class StrukPembayaran
{
    private Pemilik $pemilik;
    /** @var ItemStruk[] */
    private array $items = [];
    private int $diskon = 0;

    public function __construct(Pemilik $pemilik) { $this->pemilik = $pemilik; }

    public function getPemilik(): Pemilik { return $this->pemilik; }
    public function getPemilikId(): ?int { return $this->pemilik->getId(); }
    public function getItems(): array { return $this->items; }
    public function getDiskon(): int { return $this->diskon; }

    public function tambahItem(ItemStruk $item): void
    {
        // hewan di struk harus milik pemilik struk ini
        $hewan = $item->getHewan();
        if ($hewan !== null && !$this->pemilik->punyaHewan($hewan)) {
            throw new InvalidArgumentException($hewan->getNama() . ' bukan milik ' . $this->pemilik->getNama() . '.');
        }
        $this->items[] = $item;
    }

    public function setDiskon(int $diskon): void
    {
        $this->diskon = min(max($diskon, 0), $this->subtotal());
    }

    public function subtotal(): int
    {
        $s = 0;
        foreach ($this->items as $it) { $s += $it->subtotal(); }
        return $s;
    }

    public function total(): int { return $this->subtotal() - $this->diskon; }

    /** Jumlah hewan berbeda yang tercantum di struk ini. */
    public function jumlahHewan(): int
    {
        $nama = [];
        foreach ($this->items as $it) {
            if ($it->getNamaHewan() !== null) { $nama[$it->getNamaHewan()] = true; }
        }
        return count($nama);
    }

    /** @return array<int, array{0:?string,1:ItemStruk[],2:int}> */
    public function grupPerHewan(): array
    {
        $urut = [];
        $grup = [];
        foreach ($this->items as $it) {
            $k = $it->getNamaHewan() ?? '';
            if (!isset($grup[$k])) { $grup[$k] = []; $urut[] = $k; }
            $grup[$k][] = $it;
        }
        $out = [];
        foreach ($urut as $k) {
            $sub = 0;
            foreach ($grup[$k] as $it) { $sub += $it->subtotal(); }
            $out[] = [$k === '' ? null : (string)$k, $grup[$k], $sub];
        }
        return $out;
    }

    /** Membangun ulang struk dari invoice_items yang tersimpan (untuk halaman invoice). */
    public static function dariBarisDb(Pemilik $pemilik, array $baris, int $diskon = 0): self
    {
        $s = new self($pemilik);
        foreach ($baris as $r) {
            $s->tambahItem(new ItemStruk($r['tipe'], $r['deskripsi'], (int)$r['qty'], (int)$r['harga'], null, null, null, $r['pet_nama']));
        }
        $s->diskon = $diskon;
        return $s;
    }
}
