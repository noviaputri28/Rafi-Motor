# Axima ERP — Rafi Motor

Aplikasi ERP rental kendaraan (R2C penuh) untuk Rafi Motor. Dibangun dengan Laravel 12, Livewire 4, Blade, Tailwind CSS 4, Alpine.js, dan MariaDB.

## Fitur

- **Master data**: role & pengguna internal, customer (dengan KTP privat), kategori, kendaraan + galeri, metode pembayaran, paket rental, add-on.
- **Rental**: pencarian kendaraan berdasarkan periode/kategori/budget, kalkulasi harga (harian × durasi, diskon paket, add-on per hari), reservasi Draft, konfirmasi anti-double-booking dengan alternatif, pembatalan.
- **Fleet**: check-out dengan checklist dan tanda tangan digital, check-in dengan kondisi + biaya keterlambatan/kerusakan, invoice draft otomatis.
- **Maintenance**: penjadwalan yang memblokir reservasi beririsan, mulai servis, vehicle ready, pembatalan.
- **Finance**: posting invoice, pembayaran parsial/lunas, penyelesaian deposit, revenue report bulanan, penutupan reservasi otomatis.
- **Portal customer**: pencarian & booking, reservasi saya, invoice saya, timeline transaksi.
- **Laporan & audit**: ketersediaan, maintenance, revenue, tracking transaksi, activity log append-only.

## Kebutuhan

- PHP 8.2+ dengan ekstensi standar Laravel
- Composer
- Node.js 20+ dan npm
- MariaDB/MySQL (konfigurasi contoh memakai port `3307`, user `root`, tanpa password)
- Database `axima_erp` dan `axima_erp_testing`

## Instalasi

```bash
composer install
copy .env.example .env
php artisan key:generate
npm install
```

Sesuaikan koneksi database di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=axima_erp
DB_USERNAME=root
DB_PASSWORD=
```

Siapkan database lalu jalankan migrasi dan seeder:

```sql
CREATE DATABASE axima_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE axima_erp_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Aplikasi berjalan di `http://localhost:8000`.

## Akun Demo

Semua akun memakai password yang sama: **`password`**.

| Username | Role | Email |
| --- | --- | --- |
| `admin` | Admin | admin@axima.test |
| `rental` | Rental Staff | rental@axima.test |
| `fleet` | Fleet Staff | fleet@axima.test |
| `maintenance` | Maintenance Staff | maintenance@axima.test |
| `finance` | Finance | finance@axima.test |
| `customer` | Customer (Budi Santoso) | customer@axima.test |

Login dapat memakai username atau email.

## Data Seed

- 6 role, 6 akun demo, 3 customer (1 akun portal + 2 walk-in)
- 2 kategori, **13 kendaraan** (6 mobil, 7 motor)
- Paket: Harian (1 hari, 0%), Mingguan (7 hari, 10%), Bulanan (30 hari, 15%)
- 4 add-on, 1 metode tunai + 3 transfer bank
- Data demo transaksi lengkap (reservasi selesai + deposit, reservasi mendatang, draft, maintenance terjadwal) hanya untuk environment non-testing

## Aturan Bisnis Utama

- Ketersediaan memakai aturan irisan: `mulai_A < selesai_B AND mulai_B < selesai_A`. Kendaraan berstatus Disewa tidak memblokir periode masa depan; bentrok ditentukan oleh irisan jadwal.
- Harga: `hari = max(1, selisih tanggal)`, diskon paket dihitung dari subtotal sewa, add-on dihitung per hari.
- Deposit terpisah dari tagihan (Held → Settled). Deposit 0 otomatis dianggap selesai.
- Konfirmasi reservasi memakai transaksi DB + `lockForUpdate` pada kendaraan (diurutkan per ID) dan menolak bentrok dengan menampilkan alternatif kategori sama.
- Check-out hanya dari reservasi Confirmed/On Rent; check-in membuat tepat satu invoice Draft per check-in.
- Invoice hanya berasal dari reservasi + check-in; pembayaran hanya untuk invoice Posted, boleh parsial, overpayment ditolak.
- Invoice menjadi Paid dan reservasi Closed setelah lunas dan deposit selesai.
- Nomor dokumen: `RSV-YYYYMMDD-0001`, `CO-`, `CI-`, `MNT-`, `VR-`, `INV-`, `PAY-`.
- Activity log dan vehicle status log bersifat append-only.

## Peran & Akses

| Role | Area |
| --- | --- |
| Admin | Seluruh master data, operasional, laporan, audit, pengguna |
| Rental | Customer, pencarian, reservasi, konfirmasi, pembatalan |
| Fleet | Check-out, check-in, tanda tangan digital |
| Maintenance | Maintenance, vehicle ready |
| Finance | Invoice, pembayaran, deposit, revenue report |
| Customer | Portal customer; hanya data miliknya |

Otorisasi diterapkan berlapis: middleware `role`, Policy per aksi/kepemilikan data, dan validasi di backend.

## Pengujian

Test memakai database khusus `axima_erp_testing` (lihat `phpunit.xml`).

```bash
php artisan test
```

Cakupan test mencakup rumus irisan jadwal, kalkulasi harga/diskon/add-on, anti-double-booking, alternatif kendaraan, aturan check-out/check-in, invoice otomatis, maintenance vs reservasi, pembayaran parsial/overpayment, deposit, revenue report, RBAC & isolasi customer, serta append-only log.

## Deploy ke Vercel

Repository sudah dilengkapi konfigurasi Vercel (`vercel.json`, `api/index.php`, `.vercelignore`) dan build asset Vite di `public/build`.

Langkah deploy:

1. Import repository GitHub `noviaputri28/Rafi-Motor` di Vercel.
2. Framework preset: **Other**. Build Command dan Install Command boleh dikosongkan (Vercel PHP runtime menjalankan Composer).
3. Tambahkan environment variable `APP_KEY` dengan hasil `php artisan key:generate --show`.
4. Deploy.

Catatan untuk deployment demo ini:

- Database default memakai `database/vercel.sqlite` yang disalin ke `/tmp/axima-erp.sqlite` saat function pertama kali berjalan. Data demo akan kembali ke kondisi awal ketika instance Vercel didaur ulang.
- Session memakai cookie dan cache memakai array agar aman di filesystem read-only Vercel.
- File upload (KTP, foto, tanda tangan) tersimpan sementara di `/tmp`; untuk data produksi gunakan database MySQL/MariaDB eksternal dan object storage/S3.
- Jika `APP_KEY` tidak diatur, aplikasi memakai fallback key per deployment agar demo tetap bisa dibuka. Selalu atur `APP_KEY` untuk pemakaian nyata.
- Untuk database permanen, set `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada environment Vercel, lalu jalankan migrasi dan seeder ke database tersebut.

## Struktur Singkat

```
app/
  Enums/            status dokumen, role, status kendaraan
  Models/           26 model domain
  Policies/         otorisasi per role dan kepemilikan data
  Services/         logika bisnis & transaksi database
  Http/Middleware/  EnsureRole
  Livewire/         Admin, Rental, Fleet, Maintenance, Finance, Reports, Portal
resources/views/    layout sidebar, komponen, halaman Livewire
database/           migration & seeder
tests/              Unit & Feature
```

## Penyimpanan Privat

- KTP customer: `storage/app/private/ktp`
- Tanda tangan check-out: `storage/app/private/signatures`

File privat diakses melalui route ber-otorisasi (`/files/ktp/{customer}`, `/files/signature/{checkOut}`), bukan URL publik.
