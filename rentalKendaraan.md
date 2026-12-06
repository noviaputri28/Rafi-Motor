# Axima-ERP pada Usaha Rental Kendaraan — Studi Kasus Rafi Motor

> Konversi teks dari dokumen PDF **Dokumen UTS ERP Rental Kendaraan Rafi Motor** (63 halaman, 2026).
> Teks, urutan bab, istilah, tabel, dan uraian dipertahankan sejauh dapat diekstrak. Diagram, flowmap,
> use-case diagram, activity diagram, state diagram, dan ERD yang berupa gambar tidak dapat direkonstruksi
> sebagai gambar Markdown; keterangan dan penjelasan teksnya tetap disertakan pada halaman terkait.
> Hasil ekstraksi tabel dari PDF dapat memerlukan perapian format kolom.

## Identitas Dokumen

- Mata kuliah: Sistem ERP (Enterprise Resource Planning)
- Judul: Analisis dan Perancangan Sistem Axima-ERP pada Usaha Rental Kendaraan
- Studi kasus: Rafi Motor
- Kelompok: Sistem Informasi Pagi 2
- Institusi: Primakara University
- Tahun: 2026

## Isi Dokumen

<!-- Halaman PDF 1 -->

TUGAS SISTEM ERP
        (Enterprise Resource Planning)

Analisis dan Perancangan Sistem Axima-ERP
       pada Usaha Rental Kendaraan
                Studi Kasus: Rafi Motor

               Sistem Informasi Pagi 2
         Putu Eri Maheswara (2401010040)
      Ni Made Dwi Armitha Sari (2401010045)
      Putu Novia Putri Wijayanti (2401010049)
 Ngurah Gede Rangga Krisna Adiwangsa (2401010061)

                Primakara University
                       2026

---

<!-- Halaman PDF 2 -->

1. Latar Belakang
Rafi Motor adalah usaha rental kendaraan yang mengelola 6 unit mobil dan 7 unit motor dengan
sekitar 3 sampai 7 transaksi sewa per hari. Seluruh proses operasional, mulai dari pemesanan, serah
terima, pengembalian, hingga pembayaran, masih dicatat secara manual menggunakan buku dan
Excel serta dikomunikasikan lewat telepon atau WhatsApp.
Selain proses penyewaan, operasional rental juga melibatkan pemeliharaan kendaraan, pengadaan
kebutuhan (spare part, BBM, perlengkapan), dan keuangan. Ketika data tersebar di setiap bagian,
informasi menjadi terlambat dan tidak konsisten. Reservasi, armada, maintenance, pengadaan, dan
keuangan saling terkait sehingga datanya perlu terhubung dalam satu sistem terpadu. Kondisi yang
dihadapi Rafi Motor saat ini dirangkum sebagai berikut:

  No        Permasalahan                                      Uraian
                                  Usaha rental kendaraan dengan 6 mobil dan 7 motor,
  01    Deskripsi usaha           sekitar 3–7 transaksi sewa per hari, seluruhnya dicatat
                                  manual.
                                  Data sewa ditulis di buku sehingga mudah salah dan
  02    Pencatatan manual
                                  hilang.
  03    Armada sulit dipantau     Status kendaraan tidak terlihat jelas.
                                  Kendaraan yang sama bisa dipesan dua kali (double
  04    Jadwal bisa bentrok
                                  booking).
  05    Pelayanan terlambat       Pelanggan menunggu lama saat memesan.

Berdasarkan kondisi tersebut, diusulkan penerapan Axima-ERP (ERP untuk Rental dan Layanan
Kendaraan) pada Rafi Motor. Dokumen ini disusun mengikuti tahapan analisis dan perancangan
sistem ERP dari Step 1 sampai Step 4D: gambaran umum proses bisnis, analisis As-Is, analisis
masalah, rancangan To-Be, spesifikasi kebutuhan (fungsional, non-fungsional, business rule, data),
hingga pemodelan (use case, activity, state, dan ERD konseptual).

---

<!-- Halaman PDF 3 -->

2. Gambaran Umum Bisnis Proses (Step 1)
Axima-ERP dirancang untuk mendukung operasional rental kendaraan melalui dua proses bisnis
utama yang saling terhubung, yaitu Reservation-to-Cash (R2C) dan Procure-to-Pay (P2P).
Masing-masing proses terdiri dari dua subproses sehingga total terdapat empat proses bisnis yang
dianalisis.

               Gambar 2.1 Gambaran proses bisnis utama dan departemen terlibat

                                                                             Departemen /
  Proses Bisnis            Deskripsi                   Subproses
                                                                             Pihak Terlibat
                   Proses penyewaan              1. Reservasi & Serah
                                                                            Rental Staff,
Reservation-to-    kendaraan ke customer         Terima Kendaraan
                                                                            Fleet/Warehouse,
Cash (R2C)         hingga penerimaan             2. Pengembalian &
                                                                            Finance, Customer
                   pembayaran sewa.              Pembayaran Sewa
                   Proses pengadaan
                   kebutuhan operasional         3. Pembelian
                                                                       Purchasing,
Procure-to-Pay     (spare part, BBM,             Kebutuhan ke Supplier
                                                                       Maintenance,
(P2P)              perlengkapan) dari            4. Pembayaran Hutang
                                                                       Finance, Supplier
                   supplier hingga               ke Supplier
                   pembayaran hutang.

---

<!-- Halaman PDF 4 -->

3. As-Is Process per Proses Bisnis (Step 2A)
As-Is Process menggambarkan kondisi proses yang berjalan saat ini di Rafi Motor. Setiap proses
digambarkan dalam flowmap swimlane beserta penjelasan langkahnya.

3.1 Reservasi & Serah Terima Kendaraan (Step 2.A.1)

                Gambar 3.1 Flowmap As-Is Reservasi & Serah Terima Kendaraan
Pelanggan memesan kendaraan melalui telepon atau datang langsung, lalu Rental Staff mencatat
pesanan secara manual di buku atau Excel (langkah 1–2). Ketersediaan kendaraan dicek manual
lewat buku catatan atau telepon. Bila tidak tersedia, pelanggan mencari kendaraan lain atau pesanan
batal (langkah 3–4). Bila tersedia, harga dan jadwal dikonfirmasi secara lisan, kwitansi sewa dibuat
manual, lalu kendaraan disiapkan dan diserahkan oleh bagian Fleet/Armada dan pelanggan
menandatangani checklist (langkah 5–8).
Kesimpulan As-Is: Proses sudah berjalan, namun masih bergantung pada pencatatan manual dan
pengecekan ketersediaan lewat buku atau telepon, sehingga rawan bentrok jadwal pemesanan.

---

<!-- Halaman PDF 5 -->

3.2 Pengembalian & Pembayaran Sewa (Step 2.A.2)

                 Gambar 3.2 Flowmap As-Is Pengembalian & Pembayaran Sewa
Pelanggan mengembalikan kendaraan di akhir masa sewa, lalu Rental Staff menerima dan mencatat
pengembalian secara manual (langkah 1–2). Bagian Fleet memeriksa kondisi kendaraan: bila perlu
servis, kerusakan dicatat dan servis dijadwalkan; bila tidak, kendaraan ditandai tersedia di buku
armada secara manual (langkah 3–5). Total sewa dan deposit dihitung manual, pelanggan
membayar tunai atau transfer, lalu Finance memberi kwitansi dan mencatat di buku kas (langkah
6–8).
Kesimpulan As-Is: Proses sudah berjalan, namun status kendaraan dan catatan keuangan masih
diperbarui manual dan terpisah, sehingga ketersediaan armada dan pendapatan tidak langsung
akurat.

---

<!-- Halaman PDF 6 -->

3.3 Pembelian Kebutuhan ke Supplier (Step 2.A.3)

                  Gambar 3.3 Flowmap As-Is Pembelian Kebutuhan ke Supplier
Bagian bengkel/armada mengecek stok spare part, BBM, dan perlengkapan secara manual, lalu
menulis daftar kebutuhan (langkah 1–2). Purchasing menghubungi supplier lewat telepon atau
WhatsApp untuk menanyakan harga dan ketersediaan. Bila tidak tersedia, pembelian ditunda atau
mencari supplier lain; bila tersedia, pesanan dibuat secara lisan atau chat (langkah 3–5). Supplier
mengirim barang beserta nota, barang dicek manual dengan nota, dicatat di buku stok, lalu nota
diserahkan ke Purchasing untuk pembayaran (langkah 6–9).
Kesimpulan As-Is: Proses sudah berjalan, namun pesanan tidak tercatat secara terstruktur dan stok
dicek manual, sehingga kebutuhan bisa terlambat dipenuhi atau terbeli berulang.

---

<!-- Halaman PDF 7 -->

3.4 Pembayaran Hutang ke Supplier (Step 2.A.4)

                   Gambar 3.4 Flowmap As-Is Pembayaran Hutang ke Supplier
Supplier mengirim nota atau tagihan. Purchasing mencocokkan nota dengan catatan pesanan dan
barang yang diterima secara manual (langkah 1–2). Bila nota tidak sesuai, dikonfirmasi atau direvisi
lewat telepon/WhatsApp; bila sesuai, nota diserahkan ke Finance dan hutang dicatat di buku hutang
(langkah 3–5). Finance mengecek jatuh tempo dan membayar supplier secara tunai atau transfer,
supplier memberi kwitansi, lalu Finance mencatat pengeluaran dan menghapus hutang di buku
(langkah 6–9).
Kesimpulan As-Is: Proses sudah berjalan, namun hutang dan jatuh tempo bergantung pada catatan
manual, sehingga berisiko terlambat dibayar, terbayar ganda, atau tidak tercatat.

---

<!-- Halaman PDF 8 -->

4. Problem Analysis per Proses Bisnis (Step 2B)
Problem Analysis memetakan masalah utama, penyebab, dan dampak pada setiap proses As-Is.
Nomor langkah merujuk pada flowmap As-Is pada bagian 3.

4.1 Reservasi & Serah Terima Kendaraan (Step 2.B.1)

                                   Gambar 4.1 Problem Analysis
Masalah utama: Ketersediaan Kendaraan Tidak Real-Time. Pencatatan reservasi dan pengecekan
ketersediaan dilakukan manual lewat buku, Excel, dan telepon, sehingga status kendaraan tidak
langsung terupdate dan bisa terjadi bentrok jadwal (double booking).

Penyebab
 No            Penyebab                                         Uraian
                                       Pesanan dari telepon atau pelanggan yang datang
      Pencatatan order masih
  1                                    langsung ditulis di buku/Excel, tidak terhubung
      manual (langkah 2)
                                       dengan data kendaraan.
                                       Rental staff memeriksa buku catatan atau menelepon
      Cek ketersediaan dilakukan
  2                                    bagian armada, sehingga informasi sering tidak
      manual (langkah 3)
                                       terkini.
                                       Jadwal sewa tercatat terpisah di buku, telepon, dan
      Catatan jadwal tersebar
  3                                    catatan digital, tanpa pengecekan jadwal yang sudah
      (langkah 2–3)
                                       ada.
      Harga dan jadwal               Kesepakatan tidak tercatat secara terstruktur sebelum
  4
      dikonfirmasi lisan (langkah 5) kwitansi dibuat.
      Serah terima dicatat manual      Kwitansi dan checklist kondisi ditulis manual, status
  5
      (langkah 6–8)                    kendaraan “disewa” tidak langsung diperbarui.

---

<!-- Halaman PDF 9 -->

Dampak
 No             Dampak                                         Uraian
      Bentrok jadwal pemesanan        Kendaraan yang sama bisa dijanjikan ke dua
  1
      (double booking)                pelanggan pada waktu yang sama.
      Pesanan batal / pelanggan       Bila ketersediaan keliru atau lambat dipastikan,
  2
      pindah rental                   pelanggan mencari rental lain.
                                      Konfirmasi harus menunggu pengecekan manual,
  3   Respons ke pelanggan lambat
                                      terutama saat musim liburan.
                                      Kesepakatan lisan bisa berbeda dengan kwitansi atau
  4   Kesalahan harga dan jadwal
                                      catatan sewa.
      Pemilik sulit memantau          Status 6 mobil dan 7 motor tidak terlihat real-time
  5
      armada                          dalam satu data.

Inti masalah: Pencatatan reservasi dan pengecekan ketersediaan yang manual dan terpisah
membuat risiko bentrok jadwal meningkat dan respons ke pelanggan melambat.

4.2 Pengembalian & Pembayaran Sewa (Step 2.B.2)

                                  Gambar 4.2 Problem Analysis
Masalah utama: Status & Pembayaran Tidak Terintegrasi. Pengembalian, kondisi kendaraan,
perhitungan sewa, dan pembayaran dicatat manual di catatan terpisah, sehingga data armada dan
pendapatan tidak langsung akurat.

---

<!-- Halaman PDF 10 -->

Penyebab
 No             Penyebab                                        Uraian
                                       Check-In dan kondisi kendaraan ditulis di
      Pengembalian dicatat manual
  1                                    buku/checklist, tidak langsung memperbarui status
      (langkah 2)
                                       armada.
      Catatan servis terpisah          Kerusakan dan jadwal servis dicatat sendiri, tidak
  2
      (langkah 3–4)                    terhubung dengan jadwal reservasi.
      Status tersedia ditandai         Kendaraan baru dianggap tersedia setelah karyawan
  3
      manual (langkah 5)               menulisnya di buku armada.
      Biaya sewa dan deposit           Durasi, paket, dan biaya tambahan dihitung ulang
  4
      dihitung manual (langkah 6)      dari catatan sewa dengan tangan.
      Pembayaran dicatat di buku       Kwitansi dan buku kas tidak terhubung dengan data
  5
      kas terpisah (langkah 7–8)       penyewaan.

Dampak
 No              Dampak                                         Uraian
                                       Kendaraan bisa tampak tersedia atau disewa padahal
  1   Status kendaraan tidak akurat
                                       sebaliknya, memicu bentrok jadwal berikutnya.
      Kendaraan perlu servis           Servis yang tidak terhubung dengan jadwal sewa bisa
  2
      tersewa kembali                  terlewat.
      Kesalahan hitung biaya dan       Perhitungan manual berisiko salah dan menimbulkan
  3
      deposit                          selisih tagihan.
      Penyelesaian transaksi lebih     Pelanggan menunggu perhitungan dan pencatatan
  4
      lambat                           manual sebelum selesai.
      Laporan pendapatan sulit         Pemilik harus merekap riwayat transaksi dari
  5
      disusun                          beberapa catatan untuk evaluasi usaha.

Inti masalah: Status kendaraan, perhitungan sewa, dan pembayaran yang dicatat manual dan
terpisah membuat data armada dan pendapatan tidak langsung akurat.

---

<!-- Halaman PDF 11 -->

4.3 Pembelian Kebutuhan ke Supplier (Step 2.B.3)

                                  Gambar 4.3 Problem Analysis
Masalah utama: Pengadaan Manual & Stok Tidak Real-Time. Stok spare part, BBM, dan
perlengkapan dicek manual, dan pesanan ke supplier hanya lewat telepon atau WhatsApp, sehingga
kebutuhan bisa terlambat dipenuhi atau terbeli berulang.

Penyebab
 No             Penyebab                                       Uraian
      Cek stok dilakukan manual       Stok dihitung langsung dan ditulis di catatan, tidak
  1
      (langkah 1)                     terhubung dengan data kendaraan atau jadwal servis.
      Daftar kebutuhan dibuat         Kebutuhan ditulis manual, tidak otomatis muncul
  2
      terpisah (langkah 2)            dari jadwal maintenance.
      Pemesanan lewat
                                      Tidak ada dokumen permintaan dan pesanan
  3   telepon/WhatsApp (langkah
                                      terstruktur yang menjadi dasar pembelian.
      3, 5)
      Tidak ada pengecekan
                                      Barang yang sama bisa dipesan lagi karena pesanan
  4   pesanan yang berjalan
                                      sebelumnya tidak terlihat.
      (langkah 3–5)
      Penerimaan barang dicatat       Barang dicocokkan dengan nota secara manual, stok
  5
      manual (langkah 7–8)            baru diperbarui setelah ditulis di buku.

---

<!-- Halaman PDF 12 -->

Dampak
 No              Dampak                                         Uraian
                                       Spare part atau BBM yang habis tidak segera
  1   Kebutuhan terlambat dipenuhi
                                       terdeteksi.
      Risiko pembelian berulang
  2                                    Pesanan yang sama dapat diajukan lebih dari sekali.
      atau berlebih
      Kendaraan lebih lama tidak       Servis tertunda karena spare part belum ada,
  3
      tersedia                         sehingga kendaraan terlambat siap disewa.
      Informasi stok berbeda antar     Bengkel, Purchasing, dan Finance memegang catatan
  4
      bagian                           masing-masing.
      Riwayat pembelian sulit
  5                                    Nota dan pesanan tersebar di buku, chat, dan telepon.
      dilacak

Inti masalah: Tidak adanya data stok yang real-time dan dokumen pesanan yang terstruktur
membuat pengadaan terlambat atau berulang serta menghambat kesiapan armada.

4.4 Pembayaran Hutang ke Supplier (Step 2.B.4)

                                   Gambar 4.4 Problem Analysis
Masalah utama: Hutang dan Jatuh Tempo Tidak Terpantau. Nota, hutang, dan pembayaran ke
supplier dicatat di buku manual yang terpisah, sehingga hutang dan jatuh tempo sulit dipantau dan
rawan salah catat.

Penyebab
 No             Penyebab                                        Uraian
      Nota dicocokkan manual           Nota dibandingkan dengan catatan pesanan dan
  1
      (langkah 2)                      barang diterima secara manual.

---

<!-- Halaman PDF 13 -->

No             Penyebab                                        Uraian
      Revisi nota lewat
  2   telepon/WhatsApp (langkah        Koreksi nota tidak terdokumentasi dan bisa berulang.
      3)
      Hutang dicatat di buku           Buku hutang tidak terhubung dengan pesanan dan
  3
      terpisah (langkah 4–5)           penerimaan barang.
      Jatuh tempo dipantau manual      Pengecekan jatuh tempo bergantung pada catatan
  4
      (langkah 6)                      atau ingatan staf.
      Pembayaran dan pengeluaran       Hutang harus dicoret manual di buku setelah
  5
      dicatat manual (langkah 7–9)     pembayaran dilakukan.

Dampak
 No             Dampak                                          Uraian
                                       Jatuh tempo yang terlewat dapat mengganggu
  1   Pembayaran terlambat
                                       hubungan dengan supplier.
      Risiko pembayaran ganda          Nota yang sama bisa dibayar dua kali atau tidak
  2
      atau salah jumlah                sesuai tagihan.
      Hutang tidak tercatat atau       Selisih antara nota, pesanan, dan buku hutang sulit
  3
      tidak sesuai                     diketahui.
      Posisi kas dan hutang tidak      Pemilik sulit mengetahui total kewajiban yang harus
  4
      jelas                            dibayar.
      Laporan keuangan tidak           Rekap pengeluaran dari buku kas manual memakan
  5
      akurat                           waktu dan rawan salah.

Inti masalah: Pencatatan hutang, nota, dan pembayaran yang manual dan terpisah membuat jatuh
tempo sulit dipantau dan risiko salah bayar meningkat.

---

<!-- Halaman PDF 14 -->

5. To-Be Process per Proses Bisnis (Step 2C)
To-Be Process adalah rancangan proses usulan setelah Axima-ERP diterapkan di Rafi Motor. Setiap
langkah pada flowmap dipetakan ke Functional Requirement (FR) dan Business Rule (BR) yang
dijelaskan pada bagian 6 dan 8.

5.1 Reservasi & Serah Terima Kendaraan (Step 2.C.1)

               Gambar 5.1 Flowmap To-Be Reservasi & Serah Terima Kendaraan
Penjelasan proses To-Be
  •​ Booking dan cek ketersediaan real-time: Customer login dan mencari kendaraan (kategori,
     tanggal, budget). Sistem mengecek status armada, reservasi aktif, dan jadwal servis sebelum
     reservasi disimpan (FR-01, FR-02, FR-04).
  •​ Alternatif dan harga otomatis: bila bentrok atau sedang servis, sistem menolak dan
     menawarkan unit/jadwal lain (FR-06). Biaya dihitung otomatis dari durasi, paket, dan opsi
     tambahan (FR-07).
  •​ Check-Out digital terintegrasi: form booking dan foto KTP diverifikasi staf. Serah terima
     dengan checklist dan TTD digital mengubah status menjadi “disewa” dan disinkronkan ke
     Maintenance (FR-08, FR-09).

Perbaikan utama
 No            Perbaikan                                     Keterangan
  1   Cegah double booking             Reservasi dan servis dicek (BR-05).
  2   Data pelanggan satu sistem       Akun, KTP, dan riwayat tersimpan.
  3   Harga otomatis                   Durasi, paket, opsi tambahan.
  4   Status armada real-time          Berubah saat Check-Out.

---

<!-- Halaman PDF 15 -->

Catatan: To-Be 1 menggantikan pencatatan buku/Excel dan cek manual (As-Is langkah 1–7)
dengan reservasi online yang terhubung ke status armada dan jadwal Maintenance.

5.2 Pengembalian & Pembayaran Sewa (Step 2.C.2)

                Gambar 5.2 Flowmap To-Be Pengembalian & Pembayaran Sewa
Penjelasan proses To-Be
  •​ Check-In dan inspeksi kondisi: Fleet Staff mencatat pengembalian dan kondisi kendaraan.
     Sistem menentukan status “tersedia” atau “perlu maintenance” secara otomatis (FR-10,
     FR-11).
  •​ Maintenance sinkron ke Rental: kendaraan yang butuh servis “tidak tersedia” sampai Vehicle
     Ready sehingga tidak dapat direservasi (FR-12, FR-13, BR-08).
  •​ Invoice, pembayaran, dan laporan: invoice dibuat dari Reservasi dan Check-In (FR-15).
     Pembayaran tunai/transfer menyelesaikan deposit dan langsung memperbarui Revenue Report
     (FR-16, FR-17).

Perbaikan utama
 No            Perbaikan                                       Keterangan
  1   Status update otomatis             Tersedia / perlu servis saat Check-In.
  2   Invoice akurat                     Mengacu Reservasi dan Check-In.
  3   Deposit terselesaikan              Tercatat bersama pembayaran.
  4   Revenue real-time                  Tanpa buku kas manual.

Catatan: To-Be 2 menyatukan pengembalian, maintenance, dan keuangan: buku kas manual dan
kwitansi terpisah (As-Is langkah 9–11) digantikan pencatatan otomatis.

---

<!-- Halaman PDF 16 -->

5.3 Pembelian Kebutuhan ke Supplier (Step 2.C.3)

                 Gambar 5.3 Flowmap To-Be Pembelian Kebutuhan ke Supplier
Penjelasan proses To-Be
  •​ Permintaan kebutuhan terdata: Maintenance Staff mengajukan spare part, BBM, atau
     perlengkapan langsung di sistem sebagai Purchase Request.
  •​ Cek stok sebelum membeli: sistem mengecek stok. Bila cukup, barang dikeluarkan dari
     gudang (Stock Issue); bila tidak, Purchasing membuat Purchase Order ke supplier.
  •​ Penerimaan barang terhubung ke hutang: barang yang diterima dan lolos cek kualitas (Goods
     Receipt) menambah stok serta otomatis mencatat kewajiban bayar ke supplier.

Perbaikan utama
 No            Perbaikan                                    Keterangan
  1   Hindari beli ganda              Stok dicek lebih dulu.
  2   PO terdokumentasi               Supplier dan harga tercatat.
  3   Stok akurat                     Update saat barang diterima.
  4   Hutang otomatis                 Siap diproses Finance.

Catatan: To-Be 3 menjaga kesiapan servis (Vehicle Ready) agar tidak terhambat kekurangan suku
cadang pada bengkel dan armada Rafi Motor (usulan kelompok).

---

<!-- Halaman PDF 17 -->

5.4 Pembayaran Hutang ke Supplier (Step 2.C.4)

                  Gambar 5.4 Flowmap To-Be Pembayaran Hutang ke Supplier
Penjelasan proses To-Be
  •​ Verifikasi tagihan supplier: Purchasing mencocokkan PO, penerimaan barang, dan tagihan
     (3-way match). Bila ada selisih, supplier merevisi tagihan terlebih dahulu.
  •​ Hutang dan jatuh tempo tercatat: tagihan valid dicatat sebagai hutang usaha dengan jadwal
     jatuh tempo, lalu diajukan ke Manager untuk persetujuan.
  •​ Pembayaran dan laporan otomatis: Finance membayar (tunai/transfer). Status hutang lunas
     dan kas diperbarui otomatis; supplier menerima bukti bayar.

Perbaikan utama
 No            Perbaikan                                     Keterangan
  1   Pencocokan 3 dokumen             PO, barang, tagihan sesuai.
  2   Jatuh tempo terpantau            Tidak ada hutang terlewat.
  3   Persetujuan Manager              Kontrol pengeluaran kas.
  4   Kas dan hutang konsisten         Update otomatis.

Catatan: To-Be 4 menutup siklus P2P: pembelian, hutang, dan pembayaran tercatat dalam satu alur
sehingga laporan keuangan konsisten (usulan kelompok).

---

<!-- Halaman PDF 18 -->

6. Functional Requirement (Step 3A)
Functional Requirements menjelaskan apa yang harus dapat dilakukan oleh Axima-ERP. Setiap FR
memiliki ID, aktor, kebutuhan, dan modul yang bertanggung jawab. Modul yang digunakan adalah
Rental, Fleet & Vehicle, Maintenance, Finance, dan Integrated ERP.

   ID        Actor                        Requirement                            Module
                        Sistem dapat mendaftarkan akun Customer dan
FR-01     Customer                                                           Rental
                        melakukan login.
                        Sistem dapat mencari kendaraan berdasarkan
FR-02     Customer                                                           Rental, Fleet
                        kategori, tanggal sewa, dan budget.
          Customer / Sistem dapat membuat Reservasi berdasarkan
FR-03                                                                        Rental
          Admin      kendaraan, tanggal sewa, dan data Customer.
                        Sistem dapat menampilkan status ketersediaan
FR-04     System                                                          Rental, Fleet
                        kendaraan secara real-time saat Reservasi dibuat.
                        Sistem dapat mengecek Reservasi dan jadwal
                                                                             Rental,
FR-05     System        Maintenance yang sudah ada untuk mencegah
                                                                             Maintenance
                        double booking.
                        Sistem dapat menampilkan alternatif kendaraan
FR-06     System                                                             Rental
                        jika kendaraan yang dipilih tidak tersedia.
                        Sistem dapat menghitung total biaya sewa
FR-07     System        otomatis berdasarkan durasi, paket, dan opsi         Rental, Finance
                        tambahan.
                        Sistem dapat mencatat serah terima kendaraan
FR-08     Fleet Staff   (Check-Out) beserta checklist kondisi dan TTD        Rental, Fleet
                        digital.
                        Check-Out otomatis mengubah status kendaraan
FR-09     System                                                             Fleet
                        menjadi “disewa”.
                        Sistem dapat mencatat pengembalian kendaraan
FR-10     Fleet Staff                                                        Rental, Fleet
                        (Check-In) beserta kondisi kendaraan.
                        Check-In otomatis mengubah status kendaraan          Fleet,
FR-11     System
                        menjadi “tersedia” atau “perlu maintenance”.         Maintenance
          Maintenan Sistem dapat menjadwalkan dan mencatat
FR-12                                                                        Maintenance
          ce Staff  Maintenance kendaraan.
                        Kendaraan yang sedang Maintenance otomatis
                                                                             Maintenance,
FR-13     System        “tidak tersedia” dan kembali “tersedia” saat
                                                                             Fleet
                        Vehicle Ready.
                        Sistem dapat mengelola data master kendaraan,
FR-14     Admin         kategori, galeri, metode pembayaran, dan             Fleet
                        pelanggan.
                        Sistem dapat membuat Invoice berdasarkan
FR-15     System                                                             Finance
                        Reservasi dan data pengembalian kendaraan.

---

<!-- Halaman PDF 19 -->

ID        Actor                       Requirement                           Module
                       Sistem dapat mencatat pembayaran
FR-16     Finance                                                           Finance
                       (tunai/transfer) dan menyelesaikan deposit.
                       Pembayaran otomatis memperbarui Revenue
FR-17     System                                                            Finance
                       Report.
                       Sistem dapat menampilkan status dan riwayat
FR-18     User                                                              Integrated ERP
                       transaksi dari Reservasi sampai Pembayaran.

Catatan: sesuai keputusan desain D-01, lingkup sistem pada tahap ini adalah proses R2C penuh.
Pengadaan (P2P) dan payment gateway menjadi pengembangan lanjutan, sehingga FR di atas
berfokus pada modul Rental, Fleet, Maintenance, Finance, dan Integrated ERP.

---

<!-- Halaman PDF 20 -->

7. Non-Functional Requirement (Step 3B)
Non-Functional Requirements menjelaskan bagaimana Axima-ERP harus bekerja agar aman, stabil,
mudah digunakan, dan dapat diandalkan dalam mendukung operasional Rafi Motor.

 No      Kategori          Deskripsi Utama                        Detail Kriteria
                       Sistem aman dan hanya          Login email dan password
 01   Security         diakses pengguna               Password terenkripsi
                       berwenang.                     Foto KTP tersimpan aman
                                                      Role: Customer, Rental, Fleet,
                       Hak akses ditentukan           Maintenance, Finance
      Role-Based
 02                    berdasarkan peran
      Access                                          Menu sesuai peran
                       pengguna.
                                                      Aksi: lihat, buat, ubah, posting
                                                      Ketersediaan real-time
                       Respons cepat, terutama
 03   Performance                                     Respons transaksi wajar
                       saat Reservasi dibuat.
                                                      Mendukung banyak pengguna
                                                    Status kendaraan konsisten
                       Data konsisten, akurat, dan
 04   Data Integrity                                Validasi input transaksi
                       terjaga di setiap transaksi.
                                                    Tolak data duplikat
                       Aktivitas penting terekam      Catat user, waktu, jenis aktivitas
 05   Audit Trail      untuk monitoring dan           Check-Out/Check-In tercatat
                       audit.                         Log tidak bisa dihapus
                       Mudah digunakan dengan         Antarmuka sederhana
 06   Usability        antarmuka jelas dan            Pesan error yang jelas
                       konsisten.                     Target skor SUS minimal 68
                       Stabil dan dapat               Data tidak hilang saat gangguan
 07   Reliability      diandalkan dalam               Stabil untuk 3–7 transaksi/hari
                       penggunaan sehari-hari.        Lancar saat musim liburan
                       Data dapat di-backup dan       Backup database berkala
      Backup &
 08                    dipulihkan saat terjadi        Prosedur restore tersedia
      Recovery
                       masalah.                       Pulihkan ke kondisi tertentu

---

<!-- Halaman PDF 21 -->

8. Business Rule (Step 3C)
Business Rules adalah aturan bisnis yang ditanamkan sebagai kontrol sistem (system controls) di
Axima-ERP. Tujuannya menjaga konsistensi data, mencegah kesalahan transaksi, mengendalikan
proses bisnis, memastikan integrasi antar modul, dan mendukung kepatuhan serta audit.

   ID           Modul                          Aturan Bisnis (System Control)
BR-01     Rental                Reservasi hanya untuk Customer dengan data valid.
BR-02     Rental                Tanggal selesai tidak boleh sebelum tanggal mulai.
BR-03     Rental                Kendaraan pada Reservasi harus ada di Vehicle Data.
BR-04     Rental                Check-Out hanya untuk Reservasi terkonfirmasi.
                                Kendaraan tidak boleh dipesan ganda pada jadwal yang
BR-05     Fleet & Vehicle
                                sama.
BR-06     Fleet & Vehicle       Check-Out mengubah status menjadi disewa.
                                Check-In mengubah status menjadi tersedia atau perlu
BR-07     Fleet & Vehicle
                                maintenance.
                                Kendaraan yang sedang Maintenance tidak dapat
BR-08     Maintenance
                                direservasi.
BR-09     Maintenance           Jadwal Maintenance dicek sebelum Reservasi disimpan.
BR-10     Maintenance           Vehicle Ready mengubah status kembali menjadi tersedia.
BR-11     Finance               Invoice harus mengacu ke Reservasi dan Check-In.
                                Pembayaran mengacu ke Invoice valid dan deposit
BR-12     Finance
                                diselesaikan.

Contoh rule penting: Prevent Double Booking. Alurnya: (1) terima sewa — input tanggal dan
kendaraan; (2) cek status saat ini; (3) cek jadwal sewa yang aktif; (4) cek jadwal servis kendaraan;
(5) tolak dan tampilkan alternatif bila jadwal bentrok; (6) simpan reservasi jika tidak bentrok.

---

<!-- Halaman PDF 22 -->

9. Data Requirement (Step 3D)
Data Requirements mengidentifikasi data master (data referensi yang dipakai ulang) dan data
transaksi (data yang tercipta dari aktivitas bisnis) yang dibutuhkan agar proses reservasi,
maintenance, dan pembayaran berjalan terintegrasi.

9.1 Master Data

       Master Data                             Field / Atribut Utama
Customer                 Customer ID, Nama, Telepon, Alamat, Email
Vehicle                  Vehicle ID, Nama, Merek, Plat, Harga Sewa, Status
Kategori                 Kode, Nama Kategori
Payment Method           Nama Bank, Nama Rekening, No. Rekening
User                     User ID, Nama, Username
Role                     Rental, Fleet, Maintenance, Finance
Gallery                  Gambar, Keterangan, Vehicle

9.2 Transaction Data

    Data Transaksi                             Field / Atribut Utama
                         No. Reservasi, Tanggal, Customer, Vehicle, Periode & Harga,
Reservasi
                         Status
                         Check-Out No., Reservasi, Vehicle, Tanggal, Checklist, TTD
Check-Out
                         Digital
Check-In                 Check-In No., Check-Out, Tgl Kembali, Kondisi, Status
Maintenance              Maintenance No., Vehicle, Jadwal, Jenis Servis, Status
Invoice                  Invoice No., Reservasi, Customer, Total Biaya, Deposit
Payment                  Payment No., Invoice, Metode, Jumlah, Tanggal
Vehicle Ready            Vehicle, Maintenance No., Tanggal Siap
Revenue Report           Periode, Total Pendapatan, Jumlah Transaksi

9.3 Relasi Data Utama
Master data digunakan oleh transaksi. Alur relasi data utama pada Axima-ERP adalah sebagai
berikut:
  •​ Siklus sewa: Customer → Reservasi → Check-Out → Check-In
  •​ Siklus servis: Vehicle → Maintenance → Vehicle Ready
  •​ Siklus keuangan: Invoice → Payment → Revenue Report

---

<!-- Halaman PDF 23 -->

10. Step 4 (A-D)
Step 4 menerjemahkan hasil Step 1 sampai Step 3 (18 Functional Requirement, 8 Non-Functional
Requirement, 12 Business Rule, dan Data Requirements) menjadi desain sistem Axima-ERP. Step 4
terdiri dari 4.A Use Case Diagram (siapa melakukan apa di dalam sistem), 4.B Activity Diagram
(alur keputusan Prevent Double Booking dan 21 activity diagram untuk setiap use case), 4.C State
Diagram Status Dokumen (kapan dokumen boleh diubah, diposting, atau ditutup), dan 4.D ERD
Konseptual (entitas apa saja dan bagaimana relasinya).

10.1 Pemetaan Istilah Template ke Step 1–3
Kerangka template memakai istilah Sales–Purchasing–Warehouse–Finance, sedangkan kelompok
memakai modul Rental, Fleet, Maintenance, dan Finance pada Step 3. Istilahnya dipetakan sebagai
berikut.

                             Istilah pada Step 1–3
   Istilah template                                                    Keterangan
                                   kelompok
                                                           Pesanan sewa: kendaraan,
Sales Order (SO)        Reservasi (Reservation)            tanggal sewa, data Customer
                                                           (FR-03)
                                                           Vehicle ID, nama, merek, plat,
Product                 Vehicle (unit berplat)             harga sewa, status;
                                                           dikelompokkan dalam Kategori
                        Status kendaraan: Tersedia,
Stock On Hand /                                            Diperbarui real-time (FR-04,
                        Disewa, Perlu Maintenance,
saldo                                                      FR-09, FR-11, FR-13)
                        Tidak Tersedia
Prevent Duplicate                                          Aturan penting pada Step 3.C
                        Prevent Double Booking
PR                                                         (BR-05, BR-08, BR-09)
                                                           Serah terima kendaraan dengan
Delivery / Surat
                        Check-Out                          checklist kondisi dan TTD digital
Jalan
                                                           (FR-08)
                                                           Customer menandatangani saat
Proof of Delivery       TTD digital pada Check-Out
                                                           menerima kendaraan
                                                           Pengembalian kendaraan beserta
Goods Receipt           Check-In
                                                           kondisinya (FR-10)
                                                           Servis yang mengubah kendaraan
Maintenance /           Maintenance dan Vehicle
                                                           menjadi Tidak Tersedia lalu
Vehicle Ready           Ready
                                                           Tersedia (FR-12, FR-13)
                                                           Penagihan dari Reservasi dan
Invoice / Account
                        Invoice dan Payment                Check-In, lalu pembayaran dan
Receivable
                                                           deposit (FR-15, FR-16)
                                                           Diperbarui otomatis saat
Reporting               Revenue Report
                                                           pembayaran (FR-17)

---

<!-- Halaman PDF 24 -->

10.2 Design Decision
Keputusan berikut menjadi dasar seluruh Step 4.

 Kode                  Keputusan desain                                      Alasan
        Scope mencakup proses Reservation-to-Cash
        (R2C) penuh: Reservasi, Check-Out,
                                                          Step 3 tidak memuat FR untuk
        Check-In, Maintenance, Invoice, Payment
                                                          P2P; FR-15 sampai FR-17
        dan Deposit, sampai Revenue Report. Proses
                                                          mewajibkan pembayaran dan
D-01    Procure-to-Pay (pembelian spare part, BBM,
                                                          Revenue Report; jurnal
        hutang supplier) pada Step 1 hanya menjadi
                                                          menempatkan pembayaran digital
        konteks dan menjadi pengembangan lanjutan.
                                                          sebagai pengembangan ke depan.
        Pembayaran digital (payment gateway) juga
        pengembangan lanjutan.
        Status kendaraan dicatat sebagai ledger (tabel
                                                          Status dapat ditelusuri
        vehicle_status_logs, hanya bisa ditambah)
                                                          asal-usulnya; mendukung NFR
D-02    dan saldo (kolom status pada tabel vehicles)
                                                          Audit Trail, BR-06, BR-07, dan
        yang diperbarui dalam satu database
                                                          BR-10.
        transaction.
                                                          Satu reservasi dapat memuat lebih
        Dokumen transaksi Reservasi, Check-Out,
                                                          dari satu kendaraan (misalnya
D-03    Check-In, Maintenance, dan Invoice
                                                          rombongan wisata); detail
        memakai pola header dan detail.
                                                          menyimpan kondisi per kendaraan.
        Sistem tidak membuat dokumen pengadaan.
        Pada saat Reservasi disimpan atau
        di-Confirm, sistem memeriksa status               Menjalankan FR-05, FR-06,
D-04    kendaraan, Reservasi aktif, dan jadwal            BR-05, BR-08, dan BR-09 (Prevent
        Maintenance; bila bentrok, penyimpanan            Double Booking pada Step 3.C).
        ditolak dan sistem menampilkan alternatif
        kendaraan.
        Invoice Draft dibuat otomatis oleh sistem saat
        Check-In diposting, lalu diposting oleh
        Finance. Payment hanya boleh mengacu           Menyatukan FR-15, FR-16, BR-11,
D-05    Invoice yang sudah Posted. Invoice berstatus dan BR-12 dalam satu pemicu yang
        Paid dan Reservasi menjadi Closed secara       jelas.
        otomatis saat pembayaran lunas dan deposit
        selesai.
        Bukti serah terima berupa checklist kondisi
        dan TTD digital dicatat oleh Fleet Staff pada
        dokumen Check-Out. Customer memiliki
                                                          Menyelesaikan aktor ganda pada
        akun portal (FR-01) tetapi hanya dapat
D-06                                                      FR-03 dan FR-08; NFR
        membuat Reservasi berstatus Draft dan
                                                          Role-Based Access.
        melihat dokumennya sendiri. Supplier adalah
        pihak eksternal tanpa akun dan berada di luar
        FR.
        Vehicle dikelola per unit (berplat nomor),   Data Requirements: Vehicle ID dan
D-07    sehingga ketersediaan dihitung per kendaraan Plat; Reservasi memilih kendaraan
        dan periode sewa, bukan sebagai jumlah stok. tertentu (FR-03).

---

<!-- Halaman PDF 25 -->

Kode                 Keputusan desain                                       Alasan
        Role sistem: Admin, Rental, Fleet,
                                                          Menyatukan daftar role pada
D-08    Maintenance, Finance, ditambah Customer
                                                          NFR-02 dan Data Requirements.
        pada portal pelanggan.
        Saat Confirm, baris kendaraan dikunci (row        Mencegah double booking ketika
D-09    lock) di dalam transaction sebelum                dua pengguna memesan kendaraan
        pemeriksaan bentrok dilakukan.                    yang sama secara bersamaan.

Definisi ketersediaan kendaraan
Agar BR-05, BR-07, BR-08, dan BR-09 tidak ditafsirkan berbeda, sistem memakai definisi berikut
untuk satu kendaraan pada periode sewa [tanggal mulai, tanggal selesai).
  •​ Status kendaraan adalah salah satu dari Tersedia, Disewa, Perlu Maintenance, atau Tidak
     Tersedia (sedang Maintenance). Status berubah saat Check-Out (Disewa), Check-In (Tersedia
     atau Perlu Maintenance), Maintenance dimulai (Tidak Tersedia), dan Vehicle Ready
     (Tersedia).
  •​ Reservasi aktif adalah Reservasi lain berstatus Confirmed atau On Rent untuk kendaraan
     yang sama. Dua periode beririsan jika mulai A < selesai B dan mulai B < selesai A.
  •​ Jadwal Maintenance aktif adalah Maintenance berstatus Scheduled atau In Progress untuk
     kendaraan yang sama dengan periode beririsan.
  •​ Alternatif kendaraan adalah kendaraan lain pada Kategori yang sama yang Tersedia pada
     periode yang sama.
Bentrok = jumlah Reservasi aktif beririsan + jumlah Jadwal Maintenance aktif beririsan.
Tersedia pada periode = Status bukan Perlu Maintenance dan Bentrok = 0.
Reservasi hanya boleh disimpan jika kendaraan Tersedia pada periode tersebut. Jika tidak, sistem
menampilkan Alternatif kendaraan (FR-06).
Istilah penting: Draft (dokumen bisa diedit), Posted (sudah memengaruhi status kendaraan atau
keuangan, tidak bisa diubah), Confirmed (jadwal kendaraan terkunci), double booking (satu
kendaraan dijanjikan ke dua pelanggan pada periode beririsan), ledger (catatan setiap perubahan
status kendaraan), saldo (status kendaraan saat ini), Check-Out (serah terima), Check-In
(pengembalian), Vehicle Ready (kendaraan selesai servis dan siap disewa), BR (Business Rule), FR
(Functional Requirement), NFR (Non-Functional Requirement).

10.3 Use Case Diagram (Step 4A)
Axima-ERP melayani enam actor: Customer pada portal pelanggan serta lima role internal (Admin,
Rental Staff, Fleet Staff, Maintenance Staff, Finance). Supplier dan Manager tidak memiliki use
case tersendiri; Manager memakai UC-17 dan UC-18 sebagai bagian dari “Semua role”.
Analoginya seperti loket bank: setiap petugas hanya melayani transaksi di loketnya, dan nasabah
tidak masuk ke ruang server. Total 21 use case: 14 dipicu actor dan 7 berjalan otomatis lewat
include atau extend.

---

<!-- Halaman PDF 26 -->

Poin utama: actor System pada FR-04, FR-05, FR-06, FR-07, FR-09, FR-11, FR-13, FR-15, dan
FR-17 tidak digambar sebagai actor. Aktivitasnya menjadi use case yang dipanggil melalui relasi
include, karena terjadi otomatis setiap kali use case induknya berjalan. UC-09 memakai relasi
extend karena hanya berjalan bila kendaraan tidak tersedia atau jadwal bentrok, dan memperluas
dua use case dasar, yaitu UC-05 dan UC-10. Seluruh relasi include dan extend dijabarkan pada
bagian 10.4.

                                                             Relasi include /
     Actor                     Use case                                         FR terkait
                                                                 extend
                                                                                FR-14,
Admin              UC-01 Kelola User dan Role            -
                                                                                NFR-02
                   UC-02 Kelola Master Data
Admin              (Vehicle, Kategori, Gallery,          -                      FR-14
                   Customer, Payment Method)
Customer           UC-03 Registrasi dan Login            -                      FR-01
Customer,
                   UC-04 Cari Kendaraan                  include UC-06          FR-02
Rental Staff
                                                         include UC-06,
Customer,
                   UC-05 Buat Reservasi (Draft)          UC-07, UC-08;        FR-03
Rental Staff
                                                         di-extend oleh UC-09
                   UC-06 Cek Ketersediaan
Sistem (include)                                         -                      FR-04
                   Real-Time
Sistem (include) UC-07 Hitung Total Biaya Sewa           -                      FR-07
                   UC-08 Cek Reservasi dan Jadwal
Sistem (include)                                         -                      FR-05
                   Maintenance
                   UC-09 Tampilkan Alternatif            extend ke UC-05 dan
Sistem (extend)                                                                 FR-06
                   Kendaraan                             UC-10
                                                         include UC-08
                                                                                FR-03,
Rental Staff       UC-10 Konfirmasi Reservasi            (BR-09); di-extend
                                                                                FR-05
                                                         oleh UC-09
                   UC-11 Posting Check-Out                                      FR-08,
Fleet Staff                                              include UC-19
                   (checklist kondisi, TTD digital)                             FR-09
                   UC-12 Posting Check-In (kondisi       include UC-19,         FR-10,
Fleet Staff
                   kendaraan)                            UC-20                  FR-11
Maintenance                                                                     FR-12,
                   UC-13 Jadwalkan Maintenance           include UC-19
Staff                                                                           FR-13
Maintenance
                   UC-14 Catat Vehicle Ready             include UC-19          FR-13
Staff
Finance            UC-15 Posting Invoice                 -                      FR-15
                   UC-16 Catat Pembayaran dan                                   FR-16,
Finance                                                  include UC-21
                   Selesaikan Deposit                                           FR-17

---

<!-- Halaman PDF 27 -->

Relasi include /
     Actor                     Use case                                         FR terkait
                                                                 extend
                   UC-17 Lacak Status dan Riwayat
Semua role                                               -                      FR-18
                   Transaksi
                   UC-18 Lihat Laporan
                                                                                FR-17,
Semua role         (ketersediaan, Maintenance,           -
                                                                                FR-18
                   Revenue Report)
                                                                                FR-09,
                 UC-19 Catat Status Kendaraan
Sistem (include)                                         -                      FR-11,
                 (ledger)
                                                                                FR-13
                   UC-20 Buat Draft Invoice
Sistem (include)                                         -                      FR-15
                   (otomatis)
Sistem (include) UC-21 Perbarui Revenue Report           -                      FR-17

---

<!-- Halaman PDF 28 -->

Gambar 4.A. Use case diagram Axima-ERP Rafi Motor: 6 actor, 21 use case.

10.4 Penjelasan Relasi Include dan Extend
Include adalah relasi wajib: use case induk selalu memanggil use case yang disertakan setiap kali ia
berjalan, sehingga pada diagram digambar dengan panah putus-putus berlabel «include» dari use
case induk menuju use case yang disertakan. Extend adalah relasi bersyarat: use case tambahan
hanya berjalan bila kondisi tertentu terpenuhi, sehingga panah putus-putus berlabel «extend»
digambar dari use case tambahan menuju use case dasar yang diperluasnya.

---

<!-- Halaman PDF 29 -->

Pada Axima-ERP terdapat 11 relasi include dan 2 relasi extend, dengan rincian berikut.

         Dari (pangkal
 No                          Relasi     Ke (ujung panah)                Penjelasan dan acuan
            panah)
                                       UC-06 Cek             Setiap pencarian wajib memeriksa status
      UC-04 Cari
  1                          include   Ketersediaan          kendaraan agar hanya kendaraan yang
      Kendaraan
                                       Real-Time             tersedia yang ditampilkan (FR-04).
                                       UC-06 Cek             Saat Reservasi dibuat, status kendaraan
      UC-05 Buat
  2                          include   Ketersediaan          selalu dicek real-time sebelum disimpan
      Reservasi (Draft)
                                       Real-Time             (FR-04, BR-07, BR-08).
                                                             Total biaya dihitung otomatis dari durasi,
      UC-05 Buat                       UC-07 Hitung Total
  3                          include                         paket, dan opsi tambahan setiap kali
      Reservasi (Draft)                Biaya Sewa
                                                             Reservasi dibuat (FR-07).
                                                            Reservasi aktif dan jadwal Maintenance
                                       UC-08 Cek
      UC-05 Buat                                            dicek sebelum Reservasi disimpan untuk
  4                          include   Reservasi dan Jadwal
      Reservasi (Draft)                                     mencegah double booking (FR-05, BR-05,
                                       Maintenance
                                                            BR-09).
                                       UC-08 Cek            Pengecekan diulang saat Confirm karena
      UC-10 Konfirmasi
  5                          include   Reservasi dan Jadwal kondisi jadwal dapat berubah sejak Draft
      Reservasi
                                       Maintenance          dibuat (BR-09, D-04, D-09).
                                                             Check-Out selalu mengubah status
      UC-11 Posting                    UC-19 Catat Status
  6                          include                         kendaraan menjadi Disewa dan mencatatnya
      Check-Out                        Kendaraan (ledger)
                                                             di ledger (FR-09, BR-06).
                                                             Check-In selalu mengubah status menjadi
      UC-12 Posting                    UC-19 Catat Status
  7                          include                         Tersedia atau Perlu Maintenance dan
      Check-In                         Kendaraan (ledger)
                                                             mencatatnya di ledger (FR-11, BR-07).
      UC-12 Posting                    UC-20 Buat Draft      Draft Invoice selalu dibuat otomatis saat
  8                          include
      Check-In                         Invoice (otomatis)    Check-In diposting (FR-15, D-05).
                                                             Maintenance yang dijadwalkan mengubah
      UC-13 Jadwalkan                  UC-19 Catat Status
  9                          include                         status kendaraan menjadi Tidak Tersedia
      Maintenance                      Kendaraan (ledger)
                                                             (FR-13, BR-08).
      UC-14 Catat Vehicle              UC-19 Catat Status    Vehicle Ready mengubah status kendaraan
 10                          include
      Ready                            Kendaraan (ledger)    kembali menjadi Tersedia (FR-13, BR-10).
      UC-16 Catat
                                       UC-21 Perbarui        Setiap pembayaran yang diposting langsung
 11   Pembayaran dan         include
                                       Revenue Report        memperbarui Revenue Report (FR-17).
      Selesaikan Deposit
                                                             Hanya berjalan bila kendaraan yang dipilih
      UC-09 Tampilkan                  UC-05 Buat
 12                          extend                          tidak tersedia atau jadwalnya bentrok saat
      Alternatif Kendaraan             Reservasi (Draft)
                                                             Reservasi dibuat (FR-06).
                                                             Hanya berjalan bila saat Confirm ditemukan
      UC-09 Tampilkan                  UC-10 Konfirmasi
 13                          extend                          bentrok; Reservasi tetap Draft dan alternatif
      Alternatif Kendaraan             Reservasi
                                                             ditawarkan (D-04, FR-06).

Ringkasan peran use case. UC-06, UC-07, UC-08, UC-19, UC-20, dan UC-21 adalah use case
yang hanya berjalan sebagai bagian dari use case lain (include), sedangkan UC-09 hanya berjalan
bila syarat extend terpenuhi. Ketujuh use case ini tidak dipicu langsung oleh actor. Use case UC-01,
UC-02, UC-03, UC-15, UC-17, dan UC-18 berdiri sendiri tanpa relasi include maupun extend. Pada
UC-10 dan UC-05, UC-09 bersifat extend sehingga Reservasi tetap dapat disimpan atau
dikonfirmasi tanpa UC-09 bila kendaraan tersedia.

---

<!-- Halaman PDF 30 -->

11. Activity Diagram (Step 4B)

11.1 Activity Diagram Prevent Double Booking
Reservasi baru hanya disimpan jika kendaraan tidak sedang disewa, tidak dijadwalkan servis, dan
tidak dipesan pihak lain pada periode yang sama. Analoginya seperti sebelum menerima pesanan:
pemilik memeriksa papan jadwal sewa, lalu papan jadwal bengkel, dan baru menerima pesanan jika
kedua papan kosong.

 Gambar 4.B. Activity diagram Prevent Double Booking: 3 swimlane, 2 keputusan, UC-05 sampai
                                          UC-10.
Dua keputusan pada diagram menjalankan lima Business Rule sekaligus: keputusan pertama
menjalankan BR-07 dan BR-08 (status kendaraan), sedangkan keputusan kedua menjalankan BR-05
dan BR-09 (Reservasi aktif dan jadwal Maintenance). Validasi sebelum keputusan pertama
menjalankan BR-02 dan BR-03, dan konfirmasi di akhir menjalankan BR-04. Rumus Bentrok dan
Tersedia mengikuti definisi pada bagian 10.2.

 Langkah        Swimlane                            Aktivitas                 Rule / FR
             Customer / Rental
     1                         Input kendaraan dan tanggal sewa (UC-05).      -
             Staff
                                                                              BR-02,
     2       Axima-ERP           Validasi tanggal dan cek status kendaraan.
                                                                              BR-03

---

<!-- Halaman PDF 31 -->

Langkah         Swimlane                              Aktivitas                           Rule / FR
                                   Keputusan 1: status tersedia? Jika tidak,
                                                                                 BR-07,
                                   tampilkan alternatif kendaraan; pelanggan
     3       Axima-ERP                                                           BR-08,
                                   memilih alternatif atau mengubah tanggal lalu
                                                                                 FR-06
                                   mengulang dari langkah 1.
                                   Jika tersedia, cek Reservasi aktif dan jadwal           BR-05,
     4       Axima-ERP
                                   Maintenance yang beririsan.                             BR-09
                                   Keputusan 2: jadwal bentrok? Jika ya, tolak
                                                                                           BR-05,
     5       Axima-ERP             simpan dan tampilkan alternatif, lalu ulang
                                                                                           BR-09
                                   dari langkah 1.
                                   Jika tidak bentrok, simpan Reservasi dan
     6       Axima-ERP                                                                     D-09
                                   kunci jadwal kendaraan.
     7       Rental Staff          Konfirmasi Reservasi, lalu proses selesai.              BR-04

Pseudocode untuk Step 5 (opsional)
Seluruh keputusan dijalankan dalam satu database transaction, sehingga Reservasi dan perubahan
statusnya selalu tersimpan bersama atau gagal bersama.
  // ReservationService::confirm(Reservation $reservation)
  DB::transaction(function () use ($reservation) {
    foreach ($reservation->items as $item) {
     // kunci baris kendaraan agar dua pengguna tidak memesan unit yang sama (D-09)
     $vehicle = Vehicle::lockForUpdate()->findOrFail($item->vehicle_id); // BR-03

     $free = $this->availability->isFree( // BR-05, BR-07, BR-08, BR-09
      $vehicle, $reservation->start_at, $reservation->end_at,
      exceptReservation: $reservation->id);

     if (! $free) {
       throw new VehicleNotAvailableException( // D-04
        $this->availability->alternatives($vehicle, $reservation)); // FR-06
     }
   }
   $reservation->update(['status' => ReservationStatus::Confirmed]); // BR-04
  });

11.2 Activity Diagram per Use Case
Setiap use case pada diagram 4.A digambarkan dalam satu activity diagram swimlane sehingga
seluruhnya berjumlah 21. Kolom kiri pada diagram adalah actor atau use case pemanggil,
sedangkan kolom kanan adalah Axima-ERP. Kotak biru menandai langkah yang menyimpan atau
memposting data, belah ketupat menandai keputusan, dan kotak putus-putus abu-abu menandai
pemanggilan use case lain melalui relasi include atau extend. Ringkasannya sebagai berikut.

 Gambar               Use case                    Actor / swimlane             Relasi include / extend
  4.B-01   UC-01 Kelola User dan Role       Admin                         -

---

<!-- Halaman PDF 32 -->

Gambar               Use case                   Actor / swimlane             Relasi include / extend
4.B-02   UC-02 Kelola Master Data         Admin                         -
4.B-03   UC-03 Registrasi dan Login       Customer                      -
4.B-04   UC-04 Cari Kendaraan             Customer, Rental Staff        include UC-06
                                                                        include UC-06, UC-07,
4.B-05   UC-05 Buat Reservasi (Draft)     Customer, Rental Staff
                                                                        UC-08; extend UC-09
         UC-06 Cek Ketersediaan           Sistem (dipanggil UC-04 dan   di-include oleh UC-04,
4.B-06
         Real-Time                        UC-05)                        UC-05
4.B-07   UC-07 Hitung Total Biaya Sewa    Sistem (dipanggil UC-05)      di-include oleh UC-05
         UC-08 Cek Reservasi dan Jadwal   Sistem (dipanggil UC-05 dan   di-include oleh UC-05,
4.B-08
         Maintenance                      UC-10)                        UC-10
         UC-09 Tampilkan Alternatif       Sistem (extend UC-05 dan
4.B-09                                                                  extend ke UC-05, UC-10
         Kendaraan                        UC-10)
                                                                        include UC-08; di-extend
4.B-10   UC-10 Konfirmasi Reservasi       Rental Staff
                                                                        oleh UC-09
4.B-11   UC-11 Posting Check-Out          Fleet Staff                   include UC-19
4.B-12   UC-12 Posting Check-In           Fleet Staff                   include UC-19, UC-20
4.B-13   UC-13 Jadwalkan Maintenance      Maintenance Staff             include UC-19
4.B-14   UC-14 Catat Vehicle Ready        Maintenance Staff             include UC-19
4.B-15   UC-15 Posting Invoice            Finance                       -
         UC-16 Catat Pembayaran dan
4.B-16                                    Finance                       include UC-21
         Selesaikan Deposit
         UC-17 Lacak Status dan Riwayat
4.B-17                                    Semua role                    -
         Transaksi
4.B-18   UC-18 Lihat Laporan              Semua role                    -
         UC-19 Catat Status Kendaraan     Sistem (dipanggil UC-11,      di-include oleh UC-11,
4.B-19
         (ledger)                         UC-12, UC-13, UC-14)          UC-12, UC-13, UC-14
         UC-20 Buat Draft Invoice
4.B-20                                    Sistem (dipanggil UC-12)      di-include oleh UC-12
         (otomatis)
4.B-21   UC-21 Perbarui Revenue Report    Sistem (dipanggil UC-16)      di-include oleh UC-16

---

<!-- Halaman PDF 33 -->

11.2.1 UC-01 Kelola User dan Role
Actor: Admin. Relasi: -.
Admin menambah, mengubah, atau menonaktifkan user dan menetapkan role. Sistem memvalidasi
username yang unik dan role yang valid; bila lolos, user disimpan dengan password terenkripsi dan
aktivitasnya dicatat pada Activity Log. Bila tidak valid, sistem menampilkan pesan kesalahan dan
Admin memperbaiki data (FR-14, NFR-01, NFR-02, NFR-05).

                 Gambar 4.B-01. Activity diagram UC-01 Kelola User dan Role.

---

<!-- Halaman PDF 34 -->

11.2.2 UC-02 Kelola Master Data
Actor: Admin. Relasi: -.
Admin mengelola data master Vehicle, Kategori, Gallery, Customer, dan Payment Method. Sistem
menolak isian yang tidak lengkap atau duplikat, menyimpan perubahan bila valid, lalu mencatat
Activity Log (FR-14, NFR-04).

                  Gambar 4.B-02. Activity diagram UC-02 Kelola Master Data.

---

<!-- Halaman PDF 35 -->

11.2.3 UC-03 Registrasi dan Login
Actor: Customer. Relasi: -.
Customer mendaftar melalui portal dengan data diri dan foto KTP, lalu login dengan email dan
password. Sistem memvalidasi data, menyimpan akun dengan password terenkripsi, memverifikasi
kredensial saat login, dan membuka dashboard sesuai role Customer (FR-01, NFR-01).

                 Gambar 4.B-03. Activity diagram UC-03 Registrasi dan Login.

---

<!-- Halaman PDF 36 -->

11.2.4 UC-04 Cari Kendaraan
Actor: Customer, Rental Staff. Relasi: include UC-06.
Pengguna mengisi kategori, tanggal sewa, dan budget. Sistem memvalidasi tanggal, menyaring
kendaraan, dan memanggil UC-06 untuk memastikan hanya kendaraan tersedia yang ditampilkan.
Bila tidak ada hasil, pengguna mengubah kriteria pencarian (FR-02, BR-02).

                    Gambar 4.B-04. Activity diagram UC-04 Cari Kendaraan.

---

<!-- Halaman PDF 37 -->

11.2.5 UC-05 Buat Reservasi (Draft)
Actor: Customer, Rental Staff. Relasi: include UC-06, UC-07, UC-08; extend UC-09.
Pengguna memilih kendaraan dan mengisi tanggal serta data Customer. Sistem memvalidasi data
(BR-01, BR-02, BR-03), memanggil UC-06 dan UC-08, dan bila bentrok menjalankan UC-09
(extend) untuk menawarkan alternatif. Bila tidak bentrok, UC-07 menghitung biaya dan Reservasi
disimpan berstatus Draft (FR-03).

                Gambar 4.B-05. Activity diagram UC-05 Buat Reservasi (Draft).

---

<!-- Halaman PDF 38 -->

11.2.6 UC-06 Cek Ketersediaan Real-Time
Actor: Sistem (dipanggil UC-04 dan UC-05). Relasi: di-include oleh UC-04, UC-05.
Sistem membaca status kendaraan pada saldo status Vehicle. Kendaraan hanya dianggap lolos bila
berstatus Tersedia; status Disewa, Perlu Maintenance, atau Tidak Tersedia membuat hasilnya
negatif (FR-04, BR-07, BR-08).

             Gambar 4.B-06. Activity diagram UC-06 Cek Ketersediaan Real-Time.

---

<!-- Halaman PDF 39 -->

11.2.7 UC-07 Hitung Total Biaya Sewa
Actor: Sistem (dipanggil UC-05). Relasi: di-include oleh UC-05.
Sistem menghitung durasi sewa, mengambil harga sewa Vehicle sesuai paket, menambahkan opsi
tambahan, dan menyiapkan deposit. Total yang valid disimpan pada Reservasi Draft (FR-07,
BR-02).

               Gambar 4.B-07. Activity diagram UC-07 Hitung Total Biaya Sewa.

---

<!-- Halaman PDF 40 -->

11.2.8 UC-08 Cek Reservasi dan Jadwal Maintenance
Actor: Sistem (dipanggil UC-05 dan UC-10). Relasi: di-include oleh UC-05, UC-10.
Sistem mencari Reservasi aktif (Confirmed atau On Rent) dan jadwal Maintenance aktif (Scheduled
atau In Progress) pada kendaraan yang sama, menguji irisan periode, lalu menghitung Bentrok.
Jadwal dinyatakan bebas hanya bila Bentrok sama dengan 0 (FR-05, BR-05, BR-09).

        Gambar 4.B-08. Activity diagram UC-08 Cek Reservasi dan Jadwal Maintenance.

---

<!-- Halaman PDF 41 -->

11.2.9 UC-09 Tampilkan Alternatif Kendaraan
Actor: Sistem (extend UC-05 dan UC-10). Relasi: extend ke UC-05, UC-10.
Hanya berjalan bila kendaraan tidak tersedia atau jadwal bentrok. Sistem mencari kendaraan lain
pada Kategori yang sama, memeriksa status dan jadwal tiap kandidat, lalu menampilkan alternatif
atau menyarankan perubahan tanggal bila tidak ada (FR-06).

            Gambar 4.B-09. Activity diagram UC-09 Tampilkan Alternatif Kendaraan.

---

<!-- Halaman PDF 42 -->

11.2.10 UC-10 Konfirmasi Reservasi
Actor: Rental Staff. Relasi: include UC-08; di-extend oleh UC-09.
Rental Staff memverifikasi Reservasi Draft lalu memilih Confirm. Sistem mengunci baris
kendaraan dalam satu transaction (D-09), memanggil UC-08, dan bila bentrok menjalankan UC-09
sehingga Reservasi tetap Draft. Bila tidak bentrok, status menjadi Confirmed dan jadwal kendaraan
terkunci (FR-03, FR-05, BR-04, BR-09).

                 Gambar 4.B-10. Activity diagram UC-10 Konfirmasi Reservasi.

---

<!-- Halaman PDF 43 -->

11.2.11 UC-11 Posting Check-Out
Actor: Fleet Staff. Relasi: include UC-19.
Fleet Staff membuat Check-Out dari Reservasi Confirmed. Sistem memvalidasi Reservasi (BR-04);
bila valid, Fleet Staff mengisi checklist kondisi dan TTD digital Customer, dokumen diposting, dan
UC-19 mengubah status kendaraan menjadi Disewa (FR-08, FR-09, BR-06).

                   Gambar 4.B-11. Activity diagram UC-11 Posting Check-Out.

---

<!-- Halaman PDF 44 -->

11.2.12 UC-12 Posting Check-In
Actor: Fleet Staff. Relasi: include UC-19, UC-20.
Fleet Staff memeriksa kondisi kendaraan yang dikembalikan lalu memposting Check-In. Sistem
menetapkan hasil Tersedia atau Perlu Maintenance (BR-07), memanggil UC-19, membuat Draft
Invoice lewat UC-20, dan mengubah Reservasi menjadi Completed bila semua kendaraan sudah
kembali (FR-10, FR-11, D-05).

                   Gambar 4.B-12. Activity diagram UC-12 Posting Check-In.

---

<!-- Halaman PDF 45 -->

11.2.13 UC-13 Jadwalkan Maintenance
Actor: Maintenance Staff. Relasi: include UC-19.
Maintenance Staff membuat jadwal servis untuk kendaraan yang Perlu Maintenance atau servis
rutin. Sistem mengecek Reservasi aktif yang beririsan; bila aman, Maintenance berstatus Scheduled
dan UC-19 mengubah status kendaraan menjadi Tidak Tersedia sehingga tidak dapat direservasi
(FR-12, FR-13, BR-08, BR-09).

                Gambar 4.B-13. Activity diagram UC-13 Jadwalkan Maintenance.

---

<!-- Halaman PDF 46 -->

11.2.14 UC-14 Catat Vehicle Ready
Actor: Maintenance Staff. Relasi: include UC-19.
Setelah servis selesai, Maintenance Staff membuat dokumen Vehicle Ready. Sistem memvalidasi
Maintenance berstatus In Progress, memposting Vehicle Ready, mengubah Maintenance menjadi
Completed, dan UC-19 mengembalikan status kendaraan menjadi Tersedia (FR-13, BR-10).

                 Gambar 4.B-14. Activity diagram UC-14 Catat Vehicle Ready.

---

<!-- Halaman PDF 47 -->

11.2.15 UC-15 Posting Invoice
Actor: Finance. Relasi: -.
Finance membuka Draft Invoice hasil UC-20, memeriksa total sewa, biaya tambahan, dan deposit,
lalu memposting. Sistem memastikan Invoice mengacu Reservasi dan Check-In (BR-11); setelah
Posted, Invoice tidak dapat diubah (FR-15, D-05).

                     Gambar 4.B-15. Activity diagram UC-15 Posting Invoice.

---

<!-- Halaman PDF 48 -->

11.2.16 UC-16 Catat Pembayaran dan Selesaikan Deposit
Actor: Finance. Relasi: include UC-21.
Finance memilih Invoice Posted, mengisi metode dan jumlah pembayaran. Sistem memvalidasi
(BR-12), memposting Payment, menyelesaikan Deposit (Held menjadi Settled), memanggil UC-21,
lalu mengubah Invoice menjadi Paid dan Reservasi menjadi Closed secara otomatis (FR-16,
FR-17).

       Gambar 4.B-16. Activity diagram UC-16 Catat Pembayaran dan Selesaikan Deposit.

---

<!-- Halaman PDF 49 -->

11.2.17 UC-17 Lacak Status dan Riwayat Transaksi
Actor: Semua role. Relasi: -.
Pengguna membuka riwayat atau melacak dokumen dari Reservasi sampai Payment. Sistem
memeriksa hak akses sesuai role; Customer hanya dapat melihat dokumennya sendiri (FR-18,
NFR-02, D-06).

          Gambar 4.B-17. Activity diagram UC-17 Lacak Status dan Riwayat Transaksi.

---

<!-- Halaman PDF 50 -->

11.2.18 UC-18 Lihat Laporan
Actor: Semua role. Relasi: -.
Pengguna memilih jenis laporan (ketersediaan, Maintenance, atau Revenue Report) dan periode.
Sistem memeriksa hak akses lalu menyusun laporan dari data status kendaraan, Maintenance, dan
Payment (FR-17, FR-18, NFR-02).

                     Gambar 4.B-18. Activity diagram UC-18 Lihat Laporan.

---

<!-- Halaman PDF 51 -->

11.2.19 UC-19 Catat Status Kendaraan (ledger)
Actor: Sistem (dipanggil UC-11, UC-12, UC-13, UC-14). Relasi: di-include oleh UC-11, UC-12,
UC-13, UC-14.
Sistem memeriksa transisi status yang diizinkan. Bila valid, dalam satu database transaction sistem
menambah baris Vehicle Status Log (hanya bisa ditambah) dan memperbarui kolom status pada
Vehicle (saldo) sehingga keduanya selalu konsisten (FR-09, FR-11, FR-13, D-02, BR-06, BR-07,
BR-10).

            Gambar 4.B-19. Activity diagram UC-19 Catat Status Kendaraan (ledger).

---

<!-- Halaman PDF 52 -->

11.2.20 UC-20 Buat Draft Invoice (otomatis)
Actor: Sistem (dipanggil UC-12). Relasi: di-include oleh UC-12.
Saat Check-In diposting, sistem mengambil data Reservasi dan Check-In Item, menolak duplikat
bila Draft untuk Check-In itu sudah ada, menghitung total sewa, lalu membuat Invoice dan Invoice
Item berstatus Draft yang mengacu Reservasi dan Check-In (FR-15, BR-11, D-05).

             Gambar 4.B-20. Activity diagram UC-20 Buat Draft Invoice (otomatis).

---

<!-- Halaman PDF 53 -->

11.2.21 UC-21 Perbarui Revenue Report
Actor: Sistem (dipanggil UC-16). Relasi: di-include oleh UC-16.
Setelah Payment diposting, sistem mengambil periode laporan terkait. Bila Revenue Report periode
itu belum ada, sistem membuatnya; lalu Total Pendapatan dan Jumlah Transaksi ditambahkan dan
laporan disimpan berstatus Updated (FR-17).

               Gambar 4.B-21. Activity diagram UC-21 Perbarui Revenue Report.

---

<!-- Halaman PDF 54 -->

12. State Diagram (Step 4C)
Setiap dokumen hanya boleh diedit selama berstatus Draft. State Diagram menjelaskan kapan
dokumen boleh diubah, diposting, atau ditutup.

12.1 State Diagram Reservasi

                        Gambar 4.C-1. State diagram Reservasi: 6 status.

        Dari             Ke                                    Pemicu
                                      Confirm oleh Rental Staff (Reservasi online dari
Draft             Confirmed
                                      Customer diverifikasi Rental Staff)
Draft             Cancelled           Batal
Confirmed         Cancelled           Batal, belum ada Check-Out
Confirmed         On Rent             Check-Out diposting (otomatis oleh sistem)
On Rent           Completed           Check-In diposting untuk semua kendaraan (otomatis)
Completed         Closed              Payment lunas dan Deposit selesai (otomatis)

Selain pembatalan, perubahan status setelah Confirmed dilakukan otomatis oleh sistem berdasarkan
Check-Out, Check-In, dan Payment. Pada reservasi multi-kendaraan, status On Rent berlaku selama
masih ada kendaraan yang belum dikembalikan.

12.2 State Diagram Status Kendaraan
Status kendaraan juga digambarkan sebagai state diagram tersendiri karena menjadi inti integrasi
antar modul (Rental, Fleet, Maintenance).

---

<!-- Halaman PDF 55 -->

Gambar 4.C-2. State diagram status kendaraan: 4 status.

     Status                   Arti                                   Transisi
                                                Check-Out (BR-06) → Disewa;
                  Boleh direservasi bila jadwal
Tersedia                                        Maintenance rutin dijadwalkan → Tidak
                  kosong.
                                                Tersedia.
                                                  Check-In baik → Tersedia; Check-In
                  Tidak bisa direservasi pada
Disewa                                            perlu servis (BR-07) → Perlu
                  periode berjalan.
                                                  Maintenance.
Perlu             Menunggu jadwal servis;         Maintenance dijadwalkan (BR-08) →
Maintenance       tidak bisa direservasi.         Tidak Tersedia.
Tidak Tersedia    Sedang Maintenance.             Vehicle Ready (BR-10) → Tersedia.

12.3 Status Seluruh Dokumen
Urutan perubahan status pada seluruh dokumen:

---

<!-- Halaman PDF 56 -->

Gambar 4.C-3. Status seluruh dokumen.

  Dokumen                 Urutan status                            Pengubah status
                Draft, Confirmed, On Rent,           Customer/Rental Staff (Confirm,
Reservasi
                Completed, Closed, Cancelled         Cancel), sistem (sisanya)
                                                     Fleet Staff (Posted saat kendaraan
Check-Out       Draft, Posted, Received              keluar, Received saat TTD digital
                                                     tercatat)
Check-In        Draft, Posted                        Fleet Staff
                                                     Maintenance Staff (Schedule, Start,
                Draft, Scheduled, In Progress,
Maintenance                                          Cancel), sistem (Completed saat
                Completed, Cancelled
                                                     Vehicle Ready diposting)
Vehicle Ready   Draft, Posted                        Maintenance Staff
                                                     Sistem membuat Draft saat Check-In,
Invoice         Draft, Posted, Paid, Cancelled       Finance memposting (D-05), sistem
                                                     mengubah ke Paid
Payment         Draft, Posted                        Finance
                                                     Finance (menyelesaikan deposit,
Deposit         Held, Settled
                                                     FR-16)
Revenue
                Updated                              Sistem (FR-17)
Report

---

<!-- Halaman PDF 57 -->

Aturan transisi yang dijalankan sistem
 1.​ Dokumen Draft dapat diedit dan dihapus oleh pembuatnya.
 2.​ Dokumen Confirmed atau Scheduled tidak dapat diedit, dan hanya dapat dibatalkan jika
     belum memiliki dokumen turunan (Check-Out atau Maintenance yang berjalan).
 3.​ Dokumen Posted tidak dapat diubah atau dihapus oleh siapa pun, sesuai NFR Reliability dan
     Audit Trail (log tidak bisa dihapus). Koreksi dilakukan melalui dokumen pembalik pada
     pengembangan lanjutan.
 4.​ Status On Rent, Completed, Paid, dan Closed diubah otomatis oleh sistem, bukan dipilih
     pengguna.
Di Laravel, setiap daftar status ditulis sebagai PHP Enum, misalnya ReservationStatus, dengan
method canTransitionTo. Pemeriksaan siapa yang boleh mengubah status ditempatkan pada Policy.

---

<!-- Halaman PDF 58 -->

13. ERD Konseptual (Step 4D)
ERD Axima-ERP terdiri atas delapan entitas master dan pendukung (Role, User, Activity Log,
Customer, Category, Vehicle, Gallery, Payment Method), lima pasang dokumen header dan detail
(Reservation, Check-Out, Check-In, Maintenance, Invoice), empat entitas transaksi tunggal (Vehicle
Ready, Payment, Deposit, Revenue Report), dan satu entitas ledger status kendaraan (Vehicle Status
Log). Seluruhnya 23 entitas dan sesuai dengan Master Data dan Transaction Data pada Step 3.D.
Perubahan terbesar dari Step 3.D adalah status kendaraan tidak lagi hanya atribut master, melainkan
memiliki ledger.
Analogi rekening bank: mutasi rekening (Vehicle Status Log) mencatat setiap perubahan status
beserta sumbernya, sedangkan saldo (kolom status pada Vehicle) hanya ringkasan yang selalu bisa
dihitung ulang dari mutasi.

Gambar 4.D. ERD konseptual Axima-ERP Rafi Motor (23 entitas, 27 relasi bernomor R01 sampai
                                        R27).

---

<!-- Halaman PDF 59 -->

13.1 Daftar Entitas

     Kelompok               Jumlah                               Entitas
Master dan                               Role, User, Activity Log, Customer, Category,
                        8
pendukung                                Vehicle, Gallery, Payment Method
                                      Reservation – Reservation Item; Check-Out –
                                      Check-Out Item; Check-In – Check-In Item;
Header dan detail       10 (5 pasang)
                                      Maintenance – Maintenance Item; Invoice – Invoice
                                      Item
Transaksi tunggal       4                Vehicle Ready, Payment, Deposit, Revenue Report
Ledger status
                        1                Vehicle Status Log
kendaraan

13.2 Relasi Utama

             Relasi               Kardinalitas                      Keterangan
                                                   Satu kategori (Mobil/Motor) memuat
Category dan Vehicle              1-to-m
                                                   banyak kendaraan
                                                   Satu kendaraan dapat memiliki banyak
Vehicle dan Gallery               1-to-m
                                                   gambar
Role dan User                     1-to-m           Satu role dimiliki banyak user (NFR-02)
User dan Activity Log             1-to-m           Jejak audit setiap aksi pengguna (NFR-05)
                                                   Satu customer dapat memiliki banyak
Customer dan Reservation          1-to-m
                                                   reservasi (BR-01)
Reservation dan Reservation                        Satu reservasi memuat banyak kendaraan
                                  1-to-m
Item                                               (D-03)
                                                   Kendaraan harus terdaftar di Vehicle Data
Vehicle dan Reservation Item      1-to-m
                                                   (BR-03)
                                                   Check-Out hanya untuk Reservasi
Reservation dan Check-Out         1-to-m
                                                   terkonfirmasi (BR-04)
Reservation Item dan
                                  1-to-m           Serah terima dapat bertahap
Check-Out Item
                                                   Pengembalian mengacu Check-Out
Check-Out dan Check-In            1-to-m
                                                   (FR-10)
Check-Out Item dan Check-In
                                  1-to-m           Pengembalian dapat bertahap
Item
                                                   Satu kendaraan dapat dijadwalkan servis
Vehicle dan Maintenance           1-to-m
                                                   berkali-kali (BR-08)
Maintenance dan Vehicle                            Satu servis selesai dengan satu Vehicle
                                  1-to-1
Ready                                              Ready (BR-10)

---

<!-- Halaman PDF 60 -->

Relasi                  Kardinalitas                        Keterangan
                                                      Invoice mengacu Reservasi dan Check-In
Reservation dan Invoice             1-to-m
                                                      (BR-11)
Check-In dan Invoice                1-to-1            Invoice Draft dibuat dari Check-In (D-05)
                                                      Pembayaran mengacu Invoice valid
Invoice dan Payment                 1-to-m
                                                      (BR-12)
                                                      Metode pembayaran transfer mengacu
Payment Method dan Payment          1-to-m
                                                      rekening yang terdaftar
                                                      Deposit diselesaikan saat pembayaran
Reservation dan Deposit             1-to-1
                                                      (BR-12)
                                                      Laporan periode merangkum pembayaran
Revenue Report dan Payment          1-to-m
                                                      (FR-17)
Check-Out Item / Check-In
                                                      Setiap posting menghasilkan satu mutasi
Item / Vehicle Ready dan            1-to-1
                                                      status (BR-06, BR-07, BR-10)
Vehicle Status Log

13.3 Penjelasan Setiap Relasi ERD
Tabel berikut menjelaskan seluruh relasi pada Gambar 4.D menurut nomor R01 sampai R27.
Kardinalitas dibaca dari entitas pertama ke entitas kedua: 1-to-m berarti satu baris entitas pertama
dapat berhubungan dengan banyak baris entitas kedua, dan 1-to-1 berarti tepat satu pasangan. Tabel
ini melengkapi ringkasan pada bagian 13.2 dengan relasi header dan detail serta relasi ledger yang
sebelumnya belum diuraikan.

  No          Relasi           Kardinalitas                           Penjelasan
                                              Satu Role (Admin, Rental, Fleet, Maintenance, Finance,
                                              Customer) dimiliki banyak User, sedangkan setiap User
 R01   Role dan User             1-to-m
                                              hanya memiliki satu Role melalui kolom role_id. Relasi ini
                                              menjadi dasar hak akses menu dan aksi (NFR-02, D-08).
                                              Setiap aksi penting seperti login, posting, dan perubahan
                                              status disimpan sebagai satu baris Activity Log atas nama
 R02   User dan Activity Log     1-to-m
                                              User. Satu User dapat memiliki banyak log, dan log tidak
                                              dapat dihapus sehingga menjadi jejak audit (NFR-05).
                                              Satu Kategori (Mobil atau Motor) memuat banyak
                                              kendaraan, tetapi setiap Vehicle tepat berada pada satu
 R03   Category dan Vehicle      1-to-m
                                              Kategori. Kategori dipakai untuk pencarian (FR-02) dan
                                              untuk menentukan alternatif kendaraan pada UC-09.
                                              Satu kendaraan dapat memiliki banyak gambar pada
 R04   Vehicle dan Gallery       1-to-m       Gallery, misalnya foto depan, samping, dan interior, yang
                                              ditampilkan di portal pelanggan (FR-14).
                                              Satu Customer dapat membuat banyak Reservasi dari waktu
       Customer dan                           ke waktu, sedangkan setiap Reservasi dimiliki satu
 R05                             1-to-m
       Reservation                            Customer. Reservasi hanya boleh dibuat untuk Customer
                                              dengan data valid (BR-01).

---

<!-- Halaman PDF 61 -->

No           Relasi          Kardinalitas                           Penjelasan
                                            Hubungan header dan detail (D-03): satu Reservasi memuat
      Reservation dan                       satu atau lebih kendaraan, misalnya pada rombongan
R06                            1-to-m
      Reservation Item                      wisata. Detail menyimpan kendaraan, periode, dan harga
                                            tiap unit.
                                            Satu Vehicle dapat muncul pada banyak Reservation Item
      Vehicle dan                           untuk periode yang berbeda. Kendaraan harus terdaftar pada
R07                            1-to-m
      Reservation Item                      data master (BR-03) dan periodenya tidak boleh beririsan
                                            dengan Reservation Item aktif lain (BR-05).
                                            Check-Out hanya dibuat untuk Reservasi berstatus
      Reservation dan
R08                            1-to-m       Confirmed (BR-04). Satu Reservasi dapat memiliki lebih
      Check-Out
                                            dari satu Check-Out bila serah terima dilakukan bertahap.
                                            Hubungan header dan detail: satu dokumen Check-Out
      Check-Out dan
R09                            1-to-m       memuat checklist kondisi dan TTD digital untuk setiap
      Check-Out Item
                                            kendaraan yang diserahkan (FR-08).
                                            Setiap Check-Out Item merujuk ke Reservation Item yang
      Reservation Item dan                  diserahkan, sehingga sistem tahu kendaraan mana yang
R10                            1-to-m
      Check-Out Item                        sudah keluar. Satu Reservation Item dapat diserahkan
                                            bertahap.
                                            Check-In mengacu Check-Out yang bersangkutan (FR-10).
      Check-Out dan
R11                            1-to-m       Satu Check-Out dapat memiliki banyak Check-In bila
      Check-In
                                            kendaraan dikembalikan bertahap.
                                            Hubungan header dan detail: satu dokumen Check-In
      Check-In dan
R12                            1-to-m       memuat tanggal kembali dan kondisi setiap kendaraan yang
      Check-In Item
                                            dikembalikan.
                                            Kendaraan yang dikembalikan dicocokkan dengan
      Check-Out Item dan                    kendaraan yang diserahkan. Pengembalian bertahap
R13                            1-to-m
      Check-In Item                         membuat satu Check-Out Item dapat memiliki beberapa
                                            Check-In Item.
                                            Satu kendaraan dapat dijadwalkan servis berkali-kali
                                            sepanjang masa pakainya, sedangkan satu dokumen
      Vehicle dan
R14                            1-to-m       Maintenance hanya untuk satu kendaraan. Maintenance
      Maintenance
                                            aktif membuat kendaraan tidak dapat direservasi (BR-08,
                                            BR-09).
                                            Hubungan header dan detail: satu Maintenance memuat
      Maintenance dan
R15                            1-to-m       rincian pekerjaan servis, misalnya ganti oli atau perbaikan
      Maintenance Item
                                            rem, sebagai beberapa Maintenance Item.
                                            Satu Maintenance berakhir dengan paling banyak satu
                                            Vehicle Ready, dan setiap Vehicle Ready hanya mengacu
      Maintenance dan                       satu Maintenance (BR-10). Vehicle Ready dibuat setelah
R16                             1-to-1
      Vehicle Ready                         servis selesai, mengubah Maintenance menjadi Completed,
                                            dan mengembalikan status kendaraan menjadi Tersedia.
                                            Penjelasan lengkap ada pada bagian 13.3.1.
                                            Invoice harus mengacu Reservasi dan Check-In (BR-11).
      Reservation dan
R17                            1-to-m       Satu Reservasi dapat memiliki lebih dari satu Invoice,
      Invoice
                                            misalnya bila pengembalian dilakukan bertahap.
                                            Draft Invoice dibuat otomatis dari satu Check-In saat
R18   Check-In dan Invoice      1-to-1      Check-In diposting (D-05, UC-20). Satu Check-In
                                            menghasilkan satu Invoice sehingga tagihan tidak dobel.
                                            Hubungan header dan detail: satu Invoice memuat rincian
      Invoice dan Invoice
R19                            1-to-m       biaya per kendaraan, seperti biaya sewa dan biaya
      Item
                                            tambahan.

---

<!-- Halaman PDF 62 -->

No              Relasi            Kardinalitas                              Penjelasan
                                                    Pembayaran hanya boleh mengacu Invoice yang sudah
                                                    Posted (BR-12). Satu Invoice dapat dibayar dengan satu
 R20       Invoice dan Payment          1-to-m
                                                    atau beberapa Payment, dan menjadi Paid saat pembayaran
                                                    lunas.
                                                    Satu metode pembayaran (rekening bank terdaftar) dapat
           Payment Method dan
 R21                                    1-to-m      dipakai pada banyak Payment, sedangkan setiap Payment
           Payment
                                                    mencatat satu metode, termasuk tunai atau transfer (FR-16).
                                                    Setiap Reservasi memiliki satu Deposit. Deposit berstatus
           Reservation dan
 R22                                    1-to-1      Held selama sewa berjalan dan menjadi Settled saat Finance
           Deposit
                                                    menyelesaikannya bersama pembayaran (BR-12, FR-16).
                                                    Satu Revenue Report periode merangkum banyak Payment,
           Revenue Report dan                       sedangkan setiap Payment masuk ke laporan periodenya.
 R23                                    1-to-m
           Payment                                  Laporan diperbarui otomatis setiap pembayaran diposting
                                                    (FR-17, UC-21).
                                                    Setiap Check-Out Item yang diposting menghasilkan satu
           Check-Out Item dan
 R24                                    1-to-1      mutasi pada ledger, yaitu perubahan status dari Tersedia
           Vehicle Status Log
                                                    menjadi Disewa (BR-06, D-02).
                                                    Setiap Check-In Item yang diposting menghasilkan satu
           Check-In Item dan
 R25                                    1-to-1      mutasi pada ledger, yaitu menjadi Tersedia atau Perlu
           Vehicle Status Log
                                                    Maintenance (BR-07, D-02).
                                                    Setiap Vehicle Ready yang diposting menghasilkan satu
           Vehicle Ready dan
 R26                                    1-to-1      mutasi pada ledger, yaitu dari Tidak Tersedia menjadi
           Vehicle Status Log
                                                    Tersedia (BR-10, D-02).
                                                    Satu kendaraan memiliki banyak mutasi status sepanjang
                                                    waktu melalui kolom vehicle_id pada ledger. Saldo pada
           Vehicle dan Vehicle
 R27                                    1-to-m      kolom status Vehicle selalu dapat dihitung ulang dari mutasi
           Status Log
                                                    ini (D-02). Mutasi saat Maintenance dijadwalkan juga
                                                    ditulis pada ledger yang sama.

13.3.1 Relasi Maintenance dan Vehicle Ready
Maintenance dan Vehicle Ready adalah dua dokumen yang saling berpasangan pada siklus servis
(Vehicle → Maintenance → Vehicle Ready). Maintenance mencatat bahwa kendaraan masuk servis,
sedangkan Vehicle Ready mencatat bahwa servis tuntas dan kendaraan siap disewa lagi. Relasinya
1-to-1 (R16) karena satu kali servis hanya boleh ditutup oleh satu Vehicle Ready, dan satu Vehicle
Ready tidak boleh menutup servis lain. Secara teknis, Vehicle Ready menyimpan maintenance_id
yang bersifat unik sehingga tidak ada dua Vehicle Ready untuk Maintenance yang sama.
Relasi ini bekerja bersama dua relasi lain: Vehicle dan Maintenance (R14, 1-to-m), karena satu
kendaraan dapat diservis berkali-kali tetapi setiap servis tetap punya satu Vehicle Ready sendiri;
serta Vehicle Ready dan Vehicle Status Log (R26, 1-to-1), karena penutupan servis harus tercatat
sebagai satu mutasi status. Urutan kejadiannya adalah sebagai berikut.

                                                                                       Dampak pada status
 Langkah                     Kejadian                  Dokumen dan status
                                                                                          kendaraan
                                                                                     Tidak Tersedia (BR-08);
               Maintenance Staff                   Maintenance: Draft menjadi
       1                                                                             tidak dapat direservasi
               menjadwalkan servis (UC-13)         Scheduled
                                                                                     (BR-09)
       2       Servis dikerjakan                   Maintenance: In Progress          Tetap Tidak Tersedia

---

<!-- Halaman PDF 63 -->

Dampak pada status
 Langkah              Kejadian                  Dokumen dan status
                                                                                  kendaraan
           Servis selesai dan Maintenance   Vehicle Ready: Draft menjadi
    3      Staff mencatat Vehicle Ready     Posted; Maintenance menjadi    Kembali Tersedia (BR-10)
           (UC-14)                          Completed
                                                                           Saldo status pada Vehicle
           Sistem mencatat mutasi           Vehicle Status Log bertambah
    4                                                                      diperbarui dalam satu
           (UC-19)                          satu baris (R26)
                                                                           transaction (D-02)

Dengan relasi ini, kendaraan yang masih berstatus Maintenance tidak mungkin tampil sebagai
tersedia, dan kendaraan yang sudah Vehicle Ready langsung dapat dipesan kembali. Hal ini
menjawab masalah As-Is bahwa servis tidak terhubung dengan jadwal sewa (Bagian 4.2).
