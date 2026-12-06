# Product Requirements Document (PRD)
# Axima-ERP — Sistem Manajemen Rental Kendaraan Rafi Motor

- **Versi:** 1.0
- **Status:** Draft untuk validasi stakeholder
- **Basis analisis:** Dokumen UTS ERP Rental Kendaraan Rafi Motor (2026)
- **Jenis produk:** Aplikasi web ERP internal + portal pelanggan
- **Bahasa antarmuka:** Bahasa Indonesia

---

## 1. Ringkasan Produk

Axima-ERP adalah aplikasi web terintegrasi untuk mengelola proses penyewaan kendaraan Rafi Motor dari pencarian kendaraan dan reservasi, serah-terima kendaraan, pengembalian, pemeriksaan kondisi, maintenance, invoice, pembayaran, deposit, hingga laporan pendapatan.

Sistem menggantikan pencatatan manual menggunakan buku, Excel, telepon, dan WhatsApp dengan data terpusat. Tujuan utama adalah menampilkan ketersediaan armada secara real-time, mencegah double booking, mempercepat layanan pelanggan, menyatukan riwayat transaksi, serta memastikan status kendaraan dan keuangan konsisten.

### 1.1 Konteks bisnis

Berdasarkan dokumen sumber:
- Armada awal Rafi Motor terdiri dari **6 mobil dan 7 motor** (13 unit).
- Volume operasional sekitar **3–7 transaksi sewa per hari**.
- Proses saat ini masih mengandalkan buku, Excel, telepon, dan WhatsApp.
- Kendala utama: pencatatan rawan salah/hilang, status kendaraan sulit dipantau, jadwal dapat bentrok, dan konfirmasi pelanggan lambat.

Jumlah 13 kendaraan dan 3–7 transaksi/hari adalah gambaran kondisi saat dokumen dibuat, bukan batas maksimum sistem.

## 2. Tujuan Produk dan Indikator Keberhasilan

| Tujuan | Indikator keberhasilan yang diharapkan |
|---|---|
| Mencegah double booking | Reservasi tidak dapat dikonfirmasi jika periode kendaraan beririsan dengan reservasi aktif atau maintenance aktif |
| Menyediakan informasi armada terkini | Perubahan status kendaraan tercermin pada daftar ketersediaan setelah transaksi diposting |
| Memusatkan data operasional | Reservasi, Check-Out, Check-In, maintenance, invoice, payment, deposit, dan log tersimpan dalam basis data yang saling berelasi |
| Mempercepat proses pelayanan | Pencarian kendaraan, perhitungan harga, dan pemeriksaan jadwal dilakukan sistem |
| Meningkatkan akurasi keuangan | Invoice mengacu pada reservasi dan Check-In; pembayaran memperbarui laporan pendapatan |
| Mendukung pengawasan | Pengguna berwenang dapat melihat riwayat transaksi, status armada, maintenance, dan laporan |

Target kuantitatif tambahan (misalnya waktu respons maksimum atau persentase pengurangan kesalahan) perlu disepakati saat UAT karena dokumen sumber tidak menetapkan angka tersebut.

## 3. Ruang Lingkup Produk

### 3.1 In-scope — rilis inti

Rilis inti mengikuti keputusan desain D-01 pada dokumen sumber: **Reservation-to-Cash (R2C) penuh**.

1. Autentikasi dan pengelolaan role.
2. Master data Customer, Vehicle, Category, Gallery, dan Payment Method.
3. Pencarian kendaraan berdasarkan kategori, tanggal sewa, dan budget.
4. Pemeriksaan ketersediaan real-time.
5. Pembuatan reservasi Draft dan konfirmasi oleh Rental Staff.
6. Pencegahan double booking.
7. Perhitungan otomatis biaya sewa berdasarkan durasi, paket, dan opsi tambahan.
8. Check-Out dengan checklist kondisi dan tanda tangan digital.
9. Check-In dengan pemeriksaan kondisi kendaraan.
10. Penjadwalan dan pencatatan maintenance.
11. Pencatatan Vehicle Ready setelah servis selesai.
12. Pembuatan dan posting invoice.
13. Pencatatan pembayaran tunai/transfer dan penyelesaian deposit.
14. Revenue Report yang diperbarui saat pembayaran diposting.
15. Pelacakan status dan riwayat transaksi.
16. Activity Log dan Vehicle Status Log.

### 3.2 Out-of-scope — pengembangan lanjutan

Hal-hal berikut dibahas sebagai konteks proses bisnis pada dokumen, tetapi **bukan bagian rilis inti**:
- Procure-to-Pay (P2P): Purchase Request, Purchase Order, penerimaan barang, stok spare part/BBM/perlengkapan, hutang supplier, dan pembayaran supplier.
- Akun/login Supplier.
- Payment gateway atau pembayaran online otomatis.
- Koreksi dokumen Posted menggunakan dokumen pembalik (reversal).
- Fitur lain yang belum dinyatakan pada Functional Requirements FR-01 sampai FR-18.

Catatan: Jangan menyamakan uraian proses P2P pada bagian gambaran bisnis/As-Is dengan fitur yang wajib dibangun. Keputusan desain D-01 secara eksplisit menempatkan P2P sebagai pengembangan lanjutan.

## 4. Pengguna dan Hak Akses

Sistem memiliki enam actor: satu actor Customer dan lima role internal.

| Role | Tanggung jawab utama | Akses inti |
|---|---|---|
| Admin | Mengelola pengguna, role, dan master data | User & Role, Vehicle, Category, Gallery, Customer, Payment Method |
| Customer | Mencari kendaraan dan membuat reservasi | Registrasi/login, pencarian, reservasi Draft, melihat dokumen miliknya sendiri |
| Rental Staff | Melayani pencarian/pemesanan dan mengonfirmasi reservasi | Pencarian, pembuatan reservasi, konfirmasi, riwayat sesuai kewenangan |
| Fleet Staff | Menyerahkan dan menerima kendaraan | Posting Check-Out, checklist, tanda tangan digital, posting Check-In, kondisi kendaraan |
| Maintenance Staff | Menangani kendaraan yang perlu servis | Jadwalkan Maintenance, update proses servis, catat Vehicle Ready |
| Finance | Menangani invoice dan pembayaran | Posting Invoice, mencatat pembayaran, menyelesaikan deposit, laporan keuangan |

Ketentuan akses:
- Customer hanya boleh membuat reservasi berstatus Draft dan melihat dokumennya sendiri.
- Customer tidak dapat melakukan Check-Out, Check-In, maintenance, posting invoice, atau mencatat pembayaran.
- Supplier adalah pihak eksternal tanpa akun sistem pada rilis ini.
- Manager tidak memiliki role/use case khusus pada rancangan; pemantauan menggunakan UC-17 dan UC-18 sesuai hak akses yang diberikan.
- Menu dan aksi (lihat, buat, ubah, posting) dibatasi berdasarkan role.

## 5. Modul Produk

### 5.1 Authentication & User Management
- Registrasi dan login Customer.
- Login pengguna internal.
- Admin membuat, mengubah, dan menonaktifkan user.
- Admin menetapkan satu role untuk setiap user.
- Username harus unik.
- Password disimpan dalam bentuk terenkripsi/hash yang aman.
- Aktivitas penting masuk Activity Log.

### 5.2 Master Data & Fleet
- Kelola kendaraan per unit, bukan sekadar jumlah stok.
- Data kendaraan minimal: ID, nama, merek, plat nomor, kategori, harga sewa, status.
- Kategori kendaraan, minimal Mobil dan Motor.
- Galeri foto kendaraan.
- Data Customer.
- Metode pembayaran dan rekening transfer yang terdaftar.
- Status kendaraan: Tersedia, Disewa, Perlu Maintenance, Tidak Tersedia (sedang Maintenance).

### 5.3 Rental & Reservation
- Customer atau Rental Staff dapat mencari kendaraan.
- Filter pencarian: kategori, tanggal/periode sewa, budget.
- Sistem menampilkan kendaraan yang tersedia pada periode yang diminta.
- Customer/Rental Staff membuat reservasi Draft dengan data customer, kendaraan, periode, paket, opsi tambahan, dan harga.
- Sistem menghitung total biaya sewa.
- Rental Staff melakukan konfirmasi.
- Saat konfirmasi, sistem mengulang pengecekan ketersediaan dan mengunci baris kendaraan di database transaction untuk mencegah dua pemesanan bersamaan.
- Jika kendaraan tidak tersedia, sistem menolak penyimpanan/konfirmasi dan menawarkan kendaraan alternatif dalam kategori sama.

### 5.4 Check-Out / Serah Terima
- Hanya untuk reservasi Confirmed.
- Fleet Staff mencatat kendaraan yang diserahkan.
- Checklist kondisi kendaraan disimpan per kendaraan.
- Tanda tangan digital Customer dicatat sebagai bukti serah terima.
- Setelah diposting, status kendaraan berubah menjadi Disewa.
- Perubahan status dicatat pada Vehicle Status Log.

### 5.5 Check-In / Pengembalian
- Fleet Staff mencatat pengembalian yang mengacu pada Check-Out.
- Tanggal kembali dan kondisi kendaraan dicatat.
- Sistem menentukan status setelah pemeriksaan:
  - Tersedia jika kendaraan dalam kondisi layak.
  - Perlu Maintenance jika ditemukan kerusakan/kebutuhan servis.
- Saat Check-In diposting, sistem otomatis membuat Invoice Draft.
- Perubahan status dicatat pada Vehicle Status Log.

### 5.6 Maintenance
- Maintenance Staff membuat jadwal maintenance untuk kendaraan.
- Maintenance aktif membuat kendaraan Tidak Tersedia dan tidak dapat direservasi.
- Status maintenance: Draft, Scheduled, In Progress, Completed, Cancelled.
- Setelah pekerjaan selesai, Maintenance Staff mencatat Vehicle Ready.
- Vehicle Ready yang diposting mengubah Maintenance menjadi Completed dan kendaraan kembali Tersedia.
- Mutasi status dicatat pada Vehicle Status Log.

### 5.7 Finance: Invoice, Payment & Deposit
- Sistem membuat Invoice Draft otomatis saat Check-In diposting.
- Finance memeriksa dan mem-posting invoice.
- Invoice harus mengacu pada Reservasi dan Check-In.
- Payment hanya boleh mengacu pada Invoice yang sudah Posted.
- Metode pembayaran rilis inti: tunai atau transfer.
- Pembayaran dapat dicatat satu kali atau beberapa kali hingga lunas sesuai kebutuhan transaksi.
- Deposit dicatat pada reservasi; status Held selama masa sewa dan Settled setelah diselesaikan bersama pembayaran.
- Saat pembayaran lunas dan deposit selesai, Invoice menjadi Paid dan Reservasi menjadi Closed secara otomatis.

### 5.8 Reporting & Transaction Tracking
- Lacak status dan riwayat dari Reservasi sampai Payment.
- Laporan ketersediaan kendaraan.
- Laporan maintenance.
- Revenue Report berdasarkan periode, total pendapatan, dan jumlah transaksi.
- Revenue Report diperbarui otomatis setiap pembayaran diposting.
- Semua role dapat mengakses laporan sesuai policy/hak akses.

### 5.9 Audit
- Activity Log mencatat user, waktu, dan jenis aktivitas penting.
- Vehicle Status Log mencatat setiap perubahan status, sumber dokumen, dan kendaraan terkait.
- Log tidak dapat dihapus melalui aplikasi.
- Status pada tabel Vehicle merupakan ringkasan kondisi terkini; Vehicle Status Log adalah riwayat mutasi yang bersifat append-only.

## 6. Alur Bisnis Utama (To-Be)

### 6.1 Reservasi sampai konfirmasi
1. Customer login atau Rental Staff membuka proses pemesanan.
2. Pengguna memilih kategori, periode sewa, dan budget.
3. Sistem menampilkan kendaraan yang tersedia.
4. Pengguna memilih kendaraan dan mengisi data reservasi.
5. Sistem memvalidasi Customer, tanggal, dan kendaraan.
6. Sistem menghitung biaya sewa.
7. Sistem memeriksa status kendaraan, reservasi aktif, dan jadwal maintenance.
8. Reservasi disimpan sebagai Draft.
9. Rental Staff melakukan konfirmasi.
10. Sistem mengulang pemeriksaan bentrok pada saat Confirm.
11. Jika tersedia, sistem mengunci kendaraan dan mengubah reservasi menjadi Confirmed.
12. Jika bentrok, konfirmasi ditolak dan sistem menawarkan alternatif kendaraan/jadwal.

### 6.2 Check-Out
1. Fleet Staff membuka reservasi Confirmed.
2. Fleet Staff mencatat unit yang diserahkan.
3. Checklist kondisi awal dan tanda tangan digital dicatat.
4. Check-Out diposting.
5. Sistem mengubah status kendaraan menjadi Disewa dan menulis Vehicle Status Log.

### 6.3 Check-In dan invoice
1. Fleet Staff membuka dokumen Check-Out terkait.
2. Fleet Staff mencatat tanggal kembali dan kondisi kendaraan.
3. Sistem menetapkan status Tersedia atau Perlu Maintenance.
4. Check-In diposting.
5. Sistem mencatat mutasi status.
6. Sistem otomatis membuat Invoice Draft berdasarkan data reservasi dan pengembalian.
7. Finance memeriksa dan mem-posting Invoice.

### 6.4 Maintenance
1. Maintenance Staff menjadwalkan servis.
2. Sistem mengubah status kendaraan menjadi Tidak Tersedia.
3. Maintenance berjalan dengan status In Progress.
4. Setelah servis selesai, Maintenance Staff membuat Vehicle Ready.
5. Vehicle Ready diposting.
6. Sistem mengubah Maintenance menjadi Completed dan kendaraan menjadi Tersedia.

### 6.5 Pembayaran
1. Finance membuka Invoice Posted.
2. Finance mencatat pembayaran tunai/transfer.
3. Sistem memvalidasi invoice dan jumlah pembayaran.
4. Finance menyelesaikan deposit.
5. Sistem memperbarui Revenue Report.
6. Jika tagihan lunas dan deposit selesai, Invoice menjadi Paid dan Reservasi menjadi Closed.

## 7. Functional Requirements

| ID | Requirement |
|---|---|
| FR-01 | Sistem dapat mendaftarkan akun Customer dan melakukan login. |
| FR-02 | Sistem dapat mencari kendaraan berdasarkan kategori, tanggal sewa, dan budget. |
| FR-03 | Sistem dapat membuat Reservasi berdasarkan kendaraan, tanggal sewa, dan data Customer. |
| FR-04 | Sistem dapat menampilkan status ketersediaan kendaraan secara real-time saat Reservasi dibuat. |
| FR-05 | Sistem dapat mengecek Reservasi dan jadwal Maintenance yang sudah ada untuk mencegah double booking. |
| FR-06 | Sistem dapat menampilkan alternatif kendaraan jika kendaraan yang dipilih tidak tersedia. |
| FR-07 | Sistem dapat menghitung total biaya sewa otomatis berdasarkan durasi, paket, dan opsi tambahan. |
| FR-08 | Sistem dapat mencatat serah terima kendaraan (Check-Out) beserta checklist kondisi dan tanda tangan digital. |
| FR-09 | Check-Out otomatis mengubah status kendaraan menjadi Disewa. |
| FR-10 | Sistem dapat mencatat pengembalian kendaraan (Check-In) beserta kondisi kendaraan. |
| FR-11 | Check-In otomatis mengubah status kendaraan menjadi Tersedia atau Perlu Maintenance. |
| FR-12 | Sistem dapat menjadwalkan dan mencatat Maintenance kendaraan. |
| FR-13 | Kendaraan yang sedang Maintenance otomatis Tidak Tersedia dan kembali Tersedia saat Vehicle Ready. |
| FR-14 | Sistem dapat mengelola data master kendaraan, kategori, galeri, metode pembayaran, dan pelanggan. |
| FR-15 | Sistem dapat membuat Invoice berdasarkan Reservasi dan data pengembalian kendaraan. |
| FR-16 | Sistem dapat mencatat pembayaran (tunai/transfer) dan menyelesaikan deposit. |
| FR-17 | Pembayaran otomatis memperbarui Revenue Report. |
| FR-18 | Sistem dapat menampilkan status dan riwayat transaksi dari Reservasi sampai Pembayaran. |

## 8. Business Rules

| ID | Aturan |
|---|---|
| BR-01 | Reservasi hanya untuk Customer dengan data valid. |
| BR-02 | Tanggal selesai tidak boleh sebelum tanggal mulai. |
| BR-03 | Kendaraan pada Reservasi harus ada di Vehicle Data. |
| BR-04 | Check-Out hanya untuk Reservasi terkonfirmasi. |
| BR-05 | Kendaraan tidak boleh dipesan ganda pada jadwal yang sama. |
| BR-06 | Check-Out mengubah status menjadi Disewa. |
| BR-07 | Check-In mengubah status menjadi Tersedia atau Perlu Maintenance. |
| BR-08 | Kendaraan yang sedang Maintenance tidak dapat direservasi. |
| BR-09 | Jadwal Maintenance dicek sebelum Reservasi disimpan/dikonfirmasi. |
| BR-10 | Vehicle Ready mengubah status kembali menjadi Tersedia. |
| BR-11 | Invoice harus mengacu ke Reservasi dan Check-In. |
| BR-12 | Pembayaran mengacu ke Invoice valid dan deposit diselesaikan. |

### 8.1 Definisi bentrok jadwal

Periode sewa menggunakan interval `[tanggal mulai, tanggal selesai)`. Dua periode beririsan jika:

`mulai_A < selesai_B AND mulai_B < selesai_A`

Reservasi aktif adalah reservasi berstatus Confirmed atau On Rent. Maintenance aktif adalah maintenance berstatus Scheduled atau In Progress.

Kendaraan tersedia pada periode yang diminta jika:
- Statusnya bukan Perlu Maintenance dan bukan Tidak Tersedia karena maintenance aktif.
- Tidak ada reservasi aktif yang beririsan.
- Tidak ada jadwal maintenance aktif yang beririsan.

Alternatif adalah kendaraan lain dalam kategori yang sama dan tersedia pada periode yang sama.

Pengecekan wajib dilakukan saat membuat Draft dan diulang saat Confirm karena jadwal dapat berubah. Proses konfirmasi harus aman terhadap dua request bersamaan (database transaction + row lock).

## 9. Non-Functional Requirements

| ID | Kategori | Kriteria |
|---|---|---|
| NFR-01 | Security | Login email/username dan password; password di-hash; foto KTP disimpan aman. |
| NFR-02 | Role-Based Access | Role Customer, Rental, Fleet, Maintenance, Finance; menu dan aksi dibatasi sesuai peran. |
| NFR-03 | Performance | Ketersediaan real-time, respons transaksi wajar, mendukung banyak pengguna. |
| NFR-04 | Data Integrity | Status konsisten, input divalidasi, data duplikat ditolak. |
| NFR-05 | Audit Trail | Catat user, waktu, dan aktivitas; Check-Out/Check-In tercatat; log tidak bisa dihapus. |
| NFR-06 | Usability | Antarmuka sederhana, pesan error jelas, target skor SUS minimal 68. |
| NFR-07 | Reliability | Data tidak hilang saat gangguan; stabil untuk 3–7 transaksi/hari dan periode ramai/liburan. |
| NFR-08 | Backup & Recovery | Backup database berkala, prosedur restore tersedia, pemulihan ke kondisi tertentu. |

Angka teknis seperti waktu respons, frekuensi backup, RPO, dan RTO perlu ditetapkan saat perencanaan teknis karena tidak dirinci dalam dokumen sumber.

## 10. Use Case

Sistem memiliki 21 use case dan enam actor.

| ID | Use case | Actor / pemicu |
|---|---|---|
| UC-01 | Kelola User dan Role | Admin |
| UC-02 | Kelola Master Data (Vehicle, Kategori, Gallery, Customer, Payment Method) | Admin |
| UC-03 | Registrasi dan Login | Customer |
| UC-04 | Cari Kendaraan | Customer, Rental Staff |
| UC-05 | Buat Reservasi (Draft) | Customer, Rental Staff |
| UC-06 | Cek Ketersediaan Real-Time | Sistem, dipanggil UC-04/UC-05 |
| UC-07 | Hitung Total Biaya Sewa | Sistem, dipanggil UC-05 |
| UC-08 | Cek Reservasi dan Jadwal Maintenance | Sistem, dipanggil UC-05/UC-10 |
| UC-09 | Tampilkan Alternatif Kendaraan | Sistem, kondisi extend |
| UC-10 | Konfirmasi Reservasi | Rental Staff |
| UC-11 | Posting Check-Out | Fleet Staff |
| UC-12 | Posting Check-In | Fleet Staff |
| UC-13 | Jadwalkan Maintenance | Maintenance Staff |
| UC-14 | Catat Vehicle Ready | Maintenance Staff |
| UC-15 | Posting Invoice | Finance |
| UC-16 | Catat Pembayaran dan Selesaikan Deposit | Finance |
| UC-17 | Lacak Status dan Riwayat Transaksi | Semua role sesuai hak akses |
| UC-18 | Lihat Laporan (ketersediaan, Maintenance, Revenue Report) | Semua role sesuai hak akses |
| UC-19 | Catat Status Kendaraan (ledger) | Sistem, dipanggil UC-11/12/13/14 |
| UC-20 | Buat Draft Invoice (otomatis) | Sistem, dipanggil UC-12 |
| UC-21 | Perbarui Revenue Report | Sistem, dipanggil UC-16 |

Relasi utama:
- UC-04 include UC-06.
- UC-05 include UC-06, UC-07, dan UC-08.
- UC-10 include UC-08.
- UC-09 extend UC-05 dan UC-10 bila kendaraan tidak tersedia/bentrok.
- UC-11, UC-12, UC-13, UC-14 include UC-19.
- UC-12 include UC-20.
- UC-16 include UC-21.

## 11. Status dan Transisi Dokumen

| Dokumen | Status |
|---|---|
| Reservasi | Draft, Confirmed, On Rent, Completed, Closed, Cancelled |
| Check-Out | Draft, Posted, Received |
| Check-In | Draft, Posted |
| Maintenance | Draft, Scheduled, In Progress, Completed, Cancelled |
| Vehicle Ready | Draft, Posted |
| Invoice | Draft, Posted, Paid, Cancelled |
| Payment | Draft, Posted |
| Deposit | Held, Settled |
| Revenue Report | Updated |

Aturan transisi:
1. Dokumen Draft dapat diedit dan dihapus oleh pembuatnya.
2. Dokumen Confirmed atau Scheduled tidak dapat diedit; pembatalan hanya boleh jika belum memiliki dokumen turunan atau maintenance berjalan.
3. Dokumen Posted tidak dapat diubah/dihapus. Koreksi dengan dokumen pembalik merupakan pengembangan lanjutan.
4. Status On Rent, Completed, Paid, dan Closed diubah otomatis oleh sistem, bukan dipilih manual oleh pengguna.

### 11.1 Status kendaraan

| Status | Makna dan transisi |
|---|---|
| Tersedia | Bisa direservasi jika jadwal kosong; Check-Out → Disewa; maintenance rutin terjadwal → Tidak Tersedia |
| Disewa | Tidak bisa direservasi pada periode berjalan; Check-In baik → Tersedia; Check-In perlu servis → Perlu Maintenance |
| Perlu Maintenance | Tidak bisa direservasi; maintenance dijadwalkan → Tidak Tersedia |
| Tidak Tersedia | Sedang Maintenance; Vehicle Ready → Tersedia |

## 12. Data Requirements dan Model Data

### 12.1 Master data

- Customer: Customer ID, nama, telepon, alamat, email.
- Vehicle: Vehicle ID, nama, merek, plat, harga sewa, status, kategori.
- Category: kode, nama kategori.
- Payment Method: nama bank, nama rekening, nomor rekening.
- User: User ID, nama, username, role.
- Role: Admin, Rental, Fleet, Maintenance, Finance, Customer.
- Gallery: gambar, keterangan, vehicle_id.

### 12.2 Transaction data

- Reservation: nomor reservasi, tanggal, Customer, periode, harga, status.
- Reservation Item: kendaraan dan detail periode/harga per unit.
- Check-Out dan Check-Out Item: reservasi, kendaraan, tanggal, checklist, tanda tangan digital.
- Check-In dan Check-In Item: Check-Out, tanggal kembali, kondisi, status.
- Maintenance dan Maintenance Item: kendaraan, jadwal, jenis servis, status, rincian pekerjaan.
- Vehicle Ready: Maintenance, kendaraan, tanggal siap.
- Invoice dan Invoice Item: reservasi, Check-In, Customer, total biaya, deposit, rincian biaya.
- Payment: invoice, metode, jumlah, tanggal.
- Deposit: reservasi, jumlah, status Held/Settled.
- Revenue Report: periode, total pendapatan, jumlah transaksi.
- Activity Log: user, waktu, aktivitas.
- Vehicle Status Log: vehicle, status asal/tujuan, sumber transaksi, waktu perubahan.

### 12.3 Entitas konseptual

ERD sumber menetapkan **23 entitas**:
1. Role
2. User
3. Activity Log
4. Customer
5. Category
6. Vehicle
7. Gallery
8. Payment Method
9. Reservation
10. Reservation Item
11. Check-Out
12. Check-Out Item
13. Check-In
14. Check-In Item
15. Maintenance
16. Maintenance Item
17. Invoice
18. Invoice Item
19. Vehicle Ready
20. Payment
21. Deposit
22. Revenue Report
23. Vehicle Status Log

### 12.4 Relasi utama

- Role 1—N User.
- User 1—N Activity Log.
- Category 1—N Vehicle.
- Vehicle 1—N Gallery.
- Customer 1—N Reservation.
- Reservation 1—N Reservation Item.
- Vehicle 1—N Reservation Item.
- Reservation 1—N Check-Out; Check-Out 1—N Check-Out Item.
- Reservation Item 1—N Check-Out Item.
- Check-Out 1—N Check-In; Check-In 1—N Check-In Item.
- Check-Out Item 1—N Check-In Item.
- Vehicle 1—N Maintenance; Maintenance 1—N Maintenance Item.
- Maintenance 1—1 Vehicle Ready.
- Reservation 1—N Invoice; Check-In 1—1 Invoice.
- Invoice 1—N Invoice Item; Invoice 1—N Payment.
- Payment Method 1—N Payment.
- Reservation 1—1 Deposit.
- Revenue Report 1—N Payment.
- Check-Out Item, Check-In Item, dan Vehicle Ready masing-masing menghasilkan mutasi Vehicle Status Log; Vehicle 1—N Vehicle Status Log.

Sumber memuat 27 relasi bernomor R01–R27. Detail setiap relasi dijelaskan pada rentalKendaraan.MD.

## 13. Rekomendasi Arsitektur Implementasi

Bagian ini merupakan rekomendasi implementasi, bukan keputusan teknologi wajib dari dokumen analisis.

### 13.1 Arsitektur

Gunakan **modular monolith** agar pengembangan dan deployment awal tetap sederhana, tetapi domain bisnis dipisahkan per modul:
- Identity & Access
- Customer
- Fleet & Vehicle
- Rental & Reservation
- Check-Out / Check-In
- Maintenance
- Finance
- Reporting
- Audit

### 13.2 Stack yang disarankan

- Backend: Laravel (dokumen sumber halaman 57 juga memberi contoh penggunaan Laravel Enum dan Policy).
- Database: MySQL atau PostgreSQL; pilih satu dan tetapkan sebelum implementasi.
- Frontend: Blade + Livewire untuk aplikasi internal yang sederhana, atau React sebagai frontend terpisah bila tim memang membutuhkan SPA.
- Storage: private storage untuk foto KTP, tanda tangan, dan dokumen sensitif.
- Queue: untuk proses non-kritis seperti notifikasi atau ekspor laporan bila diperlukan.

Pilihan database/frontend di atas adalah rekomendasi teknis dan perlu disepakati; bukan spesifikasi yang dinyatakan eksplisit oleh dokumen sumber.

### 13.3 Prinsip teknis wajib

- Gunakan database transaction untuk posting dokumen dan mutasi status.
- Gunakan row-level locking saat konfirmasi reservasi.
- Pisahkan status dokumen dari status kendaraan.
- Terapkan policy/authorization di backend, bukan hanya menyembunyikan menu frontend.
- Simpan password dengan password hashing yang aman.
- Simpan file KTP di private storage dan batasi akses.
- Activity Log dan Vehicle Status Log bersifat append-only.
- Gunakan database constraints, foreign key, unique key, dan validasi aplikasi.
- Simpan nominal uang dalam tipe decimal/integer rupiah, bukan floating point.
- Simpan waktu secara konsisten dan tampilkan sesuai zona waktu operasional.

## 14. Acceptance Criteria Utama

### Reservasi
- [ ] Customer dengan data valid dapat mendaftar/login.
- [ ] Customer/Rental Staff dapat mencari berdasarkan kategori, tanggal, dan budget.
- [ ] Sistem tidak menampilkan kendaraan yang tidak tersedia untuk periode yang diminta.
- [ ] Sistem menolak periode yang tanggal akhirnya sebelum tanggal mulai.
- [ ] Dua reservasi yang periodenya beririsan untuk kendaraan yang sama tidak dapat sama-sama dikonfirmasi, termasuk saat request bersamaan.
- [ ] Jika kendaraan tidak tersedia, alternatif kategori yang sama ditampilkan.
- [ ] Harga dihitung dari durasi, paket, dan opsi tambahan.

### Check-Out / Check-In
- [ ] Check-Out hanya dapat diposting dari Reservasi Confirmed.
- [ ] Checklist kondisi dan tanda tangan digital tersimpan.
- [ ] Posting Check-Out mengubah kendaraan menjadi Disewa.
- [ ] Check-In menyimpan tanggal kembali dan kondisi.
- [ ] Posting Check-In menghasilkan status Tersedia atau Perlu Maintenance.
- [ ] Check-In yang diposting menghasilkan satu Invoice Draft secara otomatis.

### Maintenance
- [ ] Maintenance Scheduled/In Progress membuat kendaraan tidak tersedia untuk reservasi.
- [ ] Vehicle Ready hanya dapat dicatat untuk Maintenance yang valid.
- [ ] Posting Vehicle Ready mengubah Maintenance menjadi Completed dan kendaraan menjadi Tersedia.

### Finance & reporting
- [ ] Invoice mengacu pada Reservasi dan Check-In yang benar.
- [ ] Payment tidak dapat dicatat terhadap Invoice yang belum Posted.
- [ ] Pembayaran tunai/transfer dapat dicatat dan deposit dapat diselesaikan.
- [ ] Pembayaran memperbarui Revenue Report.
- [ ] Invoice menjadi Paid dan Reservasi Closed saat pembayaran lunas dan deposit selesai.

### Security & audit
- [ ] Setiap role hanya dapat mengakses menu dan aksi yang diizinkan.
- [ ] Customer hanya dapat melihat transaksi miliknya sendiri.
- [ ] Password tidak disimpan dalam bentuk plaintext.
- [ ] Aksi penting tercatat di Activity Log.
- [ ] Perubahan status kendaraan tercatat di Vehicle Status Log.
- [ ] Log dan dokumen Posted tidak dapat dihapus/diubah melalui UI normal.

## 15. Prioritas Pengembangan

| Tahap | Fitur | Prioritas |
|---|---|---|
| 1 | Fondasi aplikasi, login, role, policy, activity log | P0 |
| 2 | Master Customer, Vehicle, Category, Gallery, Payment Method | P0 |
| 3 | Pencarian, ketersediaan, reservasi, anti-double booking, kalkulasi harga | P0 |
| 4 | Check-Out, checklist, tanda tangan digital, Check-In | P0 |
| 5 | Maintenance dan Vehicle Ready | P0 |
| 6 | Invoice, Payment, Deposit, Revenue Report | P0 |
| 7 | Riwayat transaksi, dashboard/laporan, audit trail | P1 |
| 8 | P2P, pengadaan, supplier, hutang, payment gateway | Future / out-of-scope |

## 16. Risiko dan Hal yang Perlu Diputuskan

1. **Aturan harga:** definisi paket, tarif per hari/jam, pembulatan durasi, biaya keterlambatan, biaya tambahan, dan denda belum dijabarkan lengkap.
2. **Deposit:** nominal, kapan dikumpulkan, kondisi pemotongan/pengembalian, dan penanganan selisih perlu disepakati.
3. **Pembayaran parsial:** dokumen mengizinkan satu invoice memiliki satu atau beberapa payment; kebijakan minimal pembayaran perlu divalidasi.
4. **Pembatalan reservasi:** batas waktu, refund, dan biaya pembatalan perlu dirinci.
5. **Dokumen identitas:** format, retensi, dan siapa yang boleh mengakses foto KTP perlu ditentukan.
6. **Tanda tangan digital:** perlu ditetapkan apakah berupa tanda tangan pada layar, nama/OTP, atau metode lain.
7. **Keterlambatan pengembalian:** aturan biaya dan perubahan jadwal belum terperinci.
8. **Zona waktu:** tetapkan zona waktu operasional (misalnya Asia/Makassar jika sesuai lokasi usaha).
9. **Backup & recovery:** tetapkan jadwal backup, masa retensi, RPO, dan RTO.
10. **P2P:** bila modul pembelian dan hutang supplier dibutuhkan, buat PRD/epic terpisah karena tidak termasuk FR rilis inti.

## 17. Referensi dan Traceability

PRD ini diturunkan dari dokumen **Analisis dan Perancangan Sistem Axima-ERP pada Usaha Rental Kendaraan — Studi Kasus Rafi Motor**:
- Latar belakang dan kondisi usaha: halaman 2.
- Proses bisnis R2C/P2P dan As-Is: halaman 3–7.
- Problem Analysis: halaman 8–13.
- To-Be: halaman 14–17.
- Functional Requirements: halaman 18–19.
- Non-Functional Requirements: halaman 20.
- Business Rules: halaman 21.
- Data Requirements: halaman 22.
- Design Decisions: halaman 24–25.
- Use Case: halaman 25–29.
- Activity/process anti-double booking: halaman 30–32.
- State diagram dan status dokumen: halaman 55–57.
- ERD dan 27 relasi: halaman 58–63.

---

## Catatan untuk Tim Pengembang

Gunakan dokumen ini sebagai baseline kebutuhan. Sebelum coding, validasikan bagian **Risiko dan Hal yang Perlu Diputuskan** dengan pemilik Rafi Motor. Jangan menambahkan P2P atau payment gateway ke rilis inti tanpa perubahan scope yang disetujui.
