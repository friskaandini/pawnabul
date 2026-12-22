# PAWNABUL — Pet Salon & Hotel (PHP)

Fork dari `hewanpbo` (Tkinter) menjadi aplikasi web PHP bergaya SaaS. Tanpa framework, tanpa Composer, database SQLite otomatis.

## Kebutuhan
PHP 7.4 atau lebih baru dengan ekstensi `pdo_sqlite` (di XAMPP aktif secara bawaan; kalau error "could not find driver", hapus tanda `;` di `extension=pdo_sqlite` pada `php.ini`).

## Menjalankan
```bash
php -S localhost:8000 index.php
```
Buka http://localhost:8000. Database dibuat di `pethotel.db` beserta data contoh. Hapus file itu untuk reset.

Pakai XAMPP/Laragon: letakkan folder ini di `htdocs`, lalu buka `http://localhost/pawnabul-php/` (mod_rewrite harus aktif, `.htaccess` sudah disediakan).

Akun contoh: `admin / admin123` (Admin) dan `pegawai / pegawai123` (Pegawai).

## Fitur
Sama dengan versi Python: dashboard (grafik, kalender, pengingat vaksin), pemilik & hewan, catatan kesehatan, Check-In grooming/penitipan, Check-Out multi-hewan + Toko (katalog & penjualan langsung), invoice & struk cetak, laporan + CSV, master layanan/kandang/produk/pegawai, CSRF + password hash.

## Satu pemilik, banyak hewan, satu struk
Di **Check-In** beberapa hewan milik satu pemilik dicentang sekaligus (masing-masing punya layanan & kandang). Di **Check-Out**, semua kunjungan aktif pemilik itu muncul sebagai checklist; `StrukPembayaran` menggabungkan item semua hewan terpilih (+ produk) menjadi **satu invoice** dengan satu total. Struk menampilkan item dikelompokkan per hewan.

## OOP (`models/`)
- Encapsulation: properti `private` + getter/setter, validasi di dalam kelas (`Pemilik`, `Layanan`, `User`)
- Inheritance/abstraksi: `HewanPeliharaan` (abstract) → `Kucing`, `Anjing`, `Kelinci`
- Polymorphism: `hitungBiaya($hargaDasar, $lamaHari)` — dasar Rp 30.000/hari; anjing > 10 kg +Rp 25.000/hari; kelinci −Rp 5.000/hari
- `StrukPembayaran` + `ItemStruk` menggabungkan banyak hewan ke satu struk

## Pembagian modul (sama seperti proyek asli dosen)
| File | Isi |
|---|---|
| `index.php` | dashboard (ringkasan, grafik, kalender) + titik masuk |
| `database.php` | skema + data awal SQLite (`pethotel.db`) |
| `views/login_view.php` | login dan CRUD pegawai (khusus Admin) |
| `views/hewan_view.php` | CRUD pemilik dan hewan, catatan kesehatan |
| `views/layanan_view.php` | CRUD paket grooming dan kandang |
| `views/checkin_view.php` | check-in, alokasi kandang, perhitungan tarif (banyak hewan sekaligus) |
| `views/checkout_view.php` | status layanan, pembayaran, kembalian, invoice, rekap pendapatan, toko |
| `views/common.php` | helper bersama (database, sesi, CSRF, format) |
| `models/` | `hewan`, `pemilik`, `layanan`, `transaksi`, `user` (kelas OOP) |

Folder tambahan karena sekarang berbentuk web: `templates/` (halaman HTML) dan `assets/` (css, js, logo).
