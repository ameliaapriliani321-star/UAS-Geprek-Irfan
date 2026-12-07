# Sistem Pencatatan Outlet — Geprek Irfan Sambalado
Aplikasi Laravel (Blade + Tailwind CDN) hasil turunan dokumen APSI Kelompok 11
(SRS, Use Case, DFD). Paket ini adalah **kode aplikasi yang ditimpakan ke proyek Laravel 11/12 baru**.

## Cara memasang
Prasyarat: PHP 8.2+, Composer, MySQL (XAMPP/Laragon) atau SQLite.

```bash
# 1. Buat proyek Laravel baru
composer create-project laravel/laravel geprek-irfan
# 2. Salin isi folder ini ke dalam proyek tadi (timpa file yang sama)
#    Linux/Mac : cp -r <folder-paket>/* <folder-paket>/.env.example geprek-irfan/
#    Windows   : xcopy /E /Y <folder-paket>\* geprek-irfan\   (lalu salin .env.example manual)
cd geprek-irfan
# 3. Siapkan .env
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
# 4. Buat database kosong "geprek_irfan" di MySQL (phpMyAdmin), lalu:
php artisan migrate --seed
php artisan db:seed --class=DemoDataSeeder   # opsional: data contoh untuk laporan
php artisan serve
```
Buka http://localhost:8000

> Untuk SQLite: di `.env` ganti blok MySQL dengan `DB_CONNECTION=sqlite`, lalu `touch database/database.sqlite`.

## Akun contoh (password semuanya: `password`)
| Peran | Email |
|---|---|
| Pemilik (A-01) | pemilik@geprek.test |
| Karyawan Pelayanan/Kasir (A-02) | kasir1@geprek.test (outlet 1), kasir2@…, kasir3@… |
| Karyawan Dapur (A-03) | dapur1@geprek.test (outlet 1), dapur2@…, dapur3@… |

## Pemetaan Use Case → Fitur
| UC | Aktor | Halaman |
|---|---|---|
| UC-01 Catat Pesanan | Kasir | `/pesanan/buat` |
| UC-02 Lihat Daftar Pesanan Dapur | Dapur | `/dapur` |
| UC-03 Perbarui Status Pesanan | Dapur | tombol "Selesai disiapkan" (ada konfirmasi) |
| UC-04 Lihat Status Pesanan | Kasir | `/pesanan` (cari nomor pesanan) |
| UC-05 Periksa Kesesuaian Pesanan | Kasir | `/pesanan/{id}` (hanya jika sudah selesai disiapkan) |
| UC-06 Catat Stok Harian | Kasir | `/stok/buat` |
| UC-07 Catat Kas Outlet | Kasir | `/kas/buat` |
| UC-08 Telusuri Selisih Stok dan Kas | Pemilik | `/laporan/selisih` |
| UC-09 Lihat Rekap Outlet | Pemilik | `/laporan/rekap` |

NFR: login + pembatasan akses per peran (NFR-02); catatan stok & kas tidak bisa diubah/dihapus setelah disimpan (NFR-03);
halaman dapur auto-refresh 20 detik dan form dibuat ringkas (NFR-01/04).

## Struktur database (dari data store DFD)
- `outlets` — 15 outlet
- `users` — `role` (pemilik/kasir/dapur) + `outlet_id`
- `menus` — nama, kategori, harga, aktif
- `orders` + `order_items` — **D1 Pesanan** (nomor, jenis dine_in/online, status, pemeriksaan kesesuaian: hasil, catatan, pemeriksa, waktu)
- `stock_items` + `daily_stocks` — **D2 Stok Harian** (stok awal, tambahan, terjual, sisa, pencatat, shift; beras per takaran)
- `cash_entries` — **D3 Kas Outlet** (masuk/keluar, jumlah, keterangan, pencatat, shift)

## Asumsi (silakan sesuaikan / konfirmasi ke dosen)
- Dokumen tidak berisi daftar menu, harga, atau shift. Menu/harga di seeder hanya **contoh**; shift dibuat Pagi/Sore.
- Selisih stok = (awal + tambahan) − terjual − sisa.
- Selisih kas = total penjualan pada sistem − kas masuk yang dicatat kasir (per hari). Dengan asumsi kas masuk = uang penjualan.
- Tidak ada fitur kelola karyawan/outlet di UI (ada di seeder); di luar 9 use case.
