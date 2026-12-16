# Stok Gudang ATK

Aplikasi pencatatan stok gudang untuk toko alat tulis Pak Hendra (Kasus C). Saldo stok selalu bisa dipercaya dan bisa ditelusuri: setiap angka berasal dari transaksi yang tercatat lengkap dengan nama petugasnya, dan transaksi tidak bisa diubah atau dihapus.

Panduan pengguna untuk pemilik dan petugas (dengan screenshot): [docs/Panduan-Pengguna-Stok-Gudang.docx](docs/Panduan-Pengguna-Stok-Gudang.docx), juga tersedia dalam versi [PDF](docs/Panduan-Pengguna-Stok-Gudang.pdf).

## 1. Cara Menjalankan

- **Tech stack dan versi:**
  - PHP 8.3, Laravel 13
  - SQLite 3 (bawaan, tidak perlu server database) atau MySQL 8 (sudah diuji di MySQL 8.0.44)
  - Tampilan: Blade + CSS/JS biasa. Tidak perlu Node.js/npm dan tidak perlu build.
- **Prasyarat yang harus terinstall:**
  - PHP 8.3 atau lebih baru, dengan ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo` (untuk MySQL: `pdo_mysql`)
  - Composer 2
  - Git
- **Cara mengisi konfigurasi (.env):**
  - Cukup salin `.env.example` menjadi `.env` (dilakukan otomatis oleh `composer setup` di bawah). Nilai bawaannya sudah siap pakai:
    - `DB_CONNECTION=sqlite`: database berupa file `database/database.sqlite`
    - `APP_LOCALE=id`: tampilan dan pesan dalam bahasa Indonesia
    - Zona waktu `Asia/Jakarta` (bisa diganti lewat `APP_TIMEZONE`)
  - Untuk MySQL 8: buat database kosong (misalnya `stok-gudang`, `utf8mb4`), lalu isi `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. Setelah itu jalankan `php artisan migrate:fresh --seed`.
  - Email lupa kata sandi: bawaannya `MAIL_MAILER=log`, jadi email hanya ditulis ke `storage/logs/laravel.log` (tautannya bisa disalin dari sana). Untuk benar-benar mengirim email, isi `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, dan pastikan `APP_URL` sesuai alamat aplikasi.
- **Cara menyiapkan database:**
  ```bash
  git clone https://github.com/chairulsabri/Asietex-Stok-Gudang.git
  cd Asietex-Stok-Gudang
  composer setup
  ```
  `composer setup` menjalankan `composer install`, membuat `.env`, membuat `APP_KEY`, membuat file `database/database.sqlite`, lalu menjalankan `php artisan migrate:fresh --seed`. Seeder mengisi 4 akun, 15 barang ATK, dan contoh transaksi 3 bulan terakhir.

  Untuk mengosongkan dan mengisi ulang data contoh kapan saja: `php artisan migrate:fresh --seed`

  **Alternatif untuk MySQL: import dump.** File [database/dump/stok-gudang.sql](database/dump/stok-gudang.sql) berisi salinan database MySQL beserta transaksi contoh tambahan (struktur, data, dan trigger penolak ubah/hapus transaksi). Tabel teknis (sesi, cache, antrian, token reset kata sandi) hanya disertakan strukturnya, tanpa isi. Akun di dalamnya sama dengan bagian 2.
  ```bash
  mysql -u root -p -e "CREATE DATABASE \`stok-gudang\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
  mysql -u root -p --default-character-set=utf8mb4 stok-gudang < database/dump/stok-gudang.sql
  ```
  Lalu isi `.env` dengan `DB_CONNECTION=mysql` dan `DB_DATABASE=stok-gudang`. Jangan jalankan `migrate:fresh` setelah import, karena perintah itu mengosongkan database. Dump ini adalah potret saat dibuat; transaksi yang dicatat sesudahnya tidak ikut sampai dump dibuat ulang.
- **Cara menjalankan aplikasi:**
  ```bash
  php artisan serve
  ```
  Buka http://localhost:8000 lalu masuk dengan salah satu akun di bagian 2.

  Menjalankan automated test:
  ```bash
  php artisan test                   # 34 test: aturan stok, koreksi, opname, rekap, anti dobel, data master, lupa kata sandi, hak akses
  bash tests/concurrency/race.sh     # uji rebutan stok dengan 10 proses PHP yang berjalan bersamaan
  ```
  Keduanya memakai SQLite. Untuk menjalankannya di MySQL, siapkan database uji kosong (isinya akan dihapus), misalnya `stok-gudang-test`:
  ```bash
  DB_CONNECTION=mysql DB_DATABASE=stok-gudang-test php artisan test
  DB_CONNECTION=mysql DB_DATABASE=stok-gudang-test bash tests/concurrency/race.sh
  ```

## 2. Akun Uji Coba

| Role | Email | Password | Yang bisa dilakukan |
| --- | --- | --- | --- |
| Pemilik (admin) | hendra@tokoatk.test | password | Semua yang bisa dilakukan petugas, ditambah: menambah/mengubah data barang dan stok minimum, mengelola data master (kategori, satuan, supplier, tujuan), menambah akun petugas, mengganti kata sandi, menonaktifkan petugas |
| Petugas | andi@tokoatk.test | password | Mencatat barang masuk dan keluar, mengoreksi salah input, stock opname, melihat stok, riwayat, kartu stok, rekap bulanan, unduh rekap |
| Petugas | budi@tokoatk.test | password | Sama seperti Andi |
| Petugas | citra@tokoatk.test | password | Sama seperti Andi |

## 3. Keputusan dan Asumsi

Kenapa memilih kasus ini: masalah Pak Hendra pada dasarnya soal **kepercayaan pada angka**. Sumber masalahnya bukan rumus, tapi kenyataan bahwa angka di Excel bisa ditimpa siapa saja tanpa jejak. Ini bisa diselesaikan dengan desain data yang tepat: stok tidak disimpan sebagai angka yang diedit, melainkan dihitung dari daftar transaksi yang hanya bisa ditambah (ledger). Kasus ini juga menguji hal yang sering dianggap remeh di aplikasi nyata: klik dobel, sinyal putus, dua orang menyimpan bersamaan, dan input dengan tanggal mundur.

| Hal yang kurang jelas | Keputusan saya | Alasannya |
| --- | --- | --- |
| Bagaimana stok disimpan | Setiap perubahan stok adalah satu baris di tabel `stock_movements` (ledger). Kolom `items.stock` hanya salinan saldo yang diperbarui di transaksi database yang sama. | Saldo selalu bisa dihitung ulang dan dicocokkan dari riwayatnya, tidak ada angka yang "tiba-tiba berubah". |
| "Tidak bisa diedit atau dihapus" itu sekuat apa | Tidak ada menu atau route untuk edit/hapus transaksi, model menolak update/delete, dan **trigger database** menolak `UPDATE`/`DELETE` pada tabel transaksi. | Kalau hanya disembunyikan di tampilan, orang yang membuka database langsung masih bisa mengubahnya. |
| Cara koreksi salah input | Petugas membuka transaksi yang salah, mengisi "jumlah yang benar" dan alasan. Sistem mencatat transaksi koreksi sebesar selisihnya, yang menunjuk ke transaksi asli. Untuk salah barang atau salah tanggal: koreksi ke 0, lalu catat ulang yang benar. | Petugas tidak perlu menghitung selisih sendiri, dan transaksi asli beserta koreksinya tetap terlihat berdampingan. |
| Tanggal koreksi | Koreksi berlaku di **tanggal transaksi aslinya**. Waktu koreksi dicatat terpisah di kolom "dicatat". | Saldo historis menjadi benar. Rekap bulan lalu memang bisa berubah karena koreksi, tetapi rantai saldo awal = saldo akhir bulan sebelumnya tetap terjaga, dan koreksinya terlihat jelas di kartu stok. |
| Siapa boleh mengoreksi | Semua petugas, dengan alasan wajib diisi. | Koreksi tercatat atas nama yang mengoreksi dan tidak bisa dihapus, jadi tetap bisa diawasi. Kalau harus menunggu pemilik, petugas cenderung mengakali dengan transaksi palsu. |
| Mencegah transaksi dobel | Setiap formulir membawa kode unik (idempotency key) yang disimpan dengan indeks unik. Kiriman kedua dengan kode yang sama tidak dicatat lagi, dan petugas mendapat pesan "sudah tersimpan sebelumnya". Tombol Simpan juga dikunci setelah ditekan, dan halaman Barang Masuk/Keluar menampilkan 10 transaksi terakhir petugas itu. Kalau dari formulir baru dicatat transaksi dengan barang, jenis, jumlah, dan tanggal yang sama dengan transaksi yang dicatat (oleh siapa pun) dalam 30 menit terakhir, sistem menampilkan peringatan "Mungkin dobel" dan baru menyimpan setelah petugas mencentang konfirmasi. | Klik dobel dan kirim ulang karena sinyal putus mengirim kode yang sama. Peringatan 30 menit menangkap kasus petugas membuka formulir baru karena mengira transaksinya belum masuk, tanpa melarang transaksi kembar yang memang terjadi. |
| Dua petugas mengeluarkan stok terakhir bersamaan | Baris barang dikunci di awal transaksi database (`UPDATE` dulu, lalu `SELECT ... FOR UPDATE`), lalu saldo dicek. Permintaan kedua menunggu, lalu melihat stok yang sudah berkurang dan ditolak. | Diuji dengan 10 proses paralel sungguhan (`tests/concurrency/race.sh`): stok 3 hasilnya 3 berhasil dan 7 ditolak. |
| Transaksi bertanggal mundur | Diizinkan (petugas sering telat input), tetapi barang keluar ditolak kalau membuat saldo minus di tanggal itu **atau di tanggal mana pun sesudahnya**. Pesan error menyebut tanggal yang akan minus. Tanggal di masa depan tidak diizinkan. | Ini masalah lanjutan no. 1. Tanpa pengecekan ke depan, input mundur bisa membuat saldo minggu lalu minus walaupun saldo hari ini cukup. |
| Urutan transaksi di hari yang sama | Diurutkan sesuai urutan pencatatan. Barang keluar yang dicatat sebelum barang masuk di hari yang sama dianggap terjadi lebih dulu. | Lebih ketat dan konsisten dengan saldo berjalan di kartu stok. Kalau ditolak, petugas cukup mencatat barang masuknya dulu. |
| Arti "di bawah stok minimum" | Barang ditandai "Perlu dipesan" kalau stok **≤** stok minimum, dan "Habis" kalau stoknya 0. Barang-barang ini selalu tampil paling atas, dengan jumlahnya di menu. | Saat stok tepat di angka minimum, itulah saatnya memesan. Menunggu sampai di bawahnya berarti sudah terlambat. |
| Stock opname | Petugas mengisi hasil hitung fisik di daftar barang (kolom yang dikosongkan berarti tidak dihitung). Sistem membuat transaksi "Opname" sebesar selisihnya, **bertanggal hari ini**. Barang yang hasilnya cocok tetap dicatat dengan selisih 0 sebagai bukti sudah dicek. | Hasil hitung fisik berlaku untuk saat ini, sehingga opname bertanggal mundur tidak masuk akal. |
| Transaksi di tengah opname | Halaman opname menyimpan posisi transaksi terakhir saat dibuka. Kalau sebelum disimpan ada transaksi baru untuk barang yang dihitung, opname ditolak (tidak ada yang tersimpan). Barang itu dikosongkan dan diminta dihitung ulang, hasil hitung barang lain tetap terisi. | Hasil hitung fisik hanya bisa dibandingkan dengan stok sistem pada saat yang sama. Lebih aman meminta hitung ulang satu barang daripada menyimpan selisih yang salah. |
| Lupa kata sandi | Tautan "Lupa kata sandi?" di halaman masuk mengirim tautan atur ulang (berlaku 60 menit) ke email akun. Hanya akun aktif yang dikirimi tautan, dan pesannya sama untuk email terdaftar maupun tidak. Pemilik tetap bisa mengganti kata sandi petugas di menu Petugas. | Petugas tidak harus menunggu pemilik. Pesan yang sama mencegah orang menebak email mana yang terdaftar. |
| Kolom di rekap bulanan | Saldo awal, Masuk, Keluar, **Penyesuaian Opname**, Saldo akhir. Koreksi masuk ke kolom Masuk/Keluar sesuai transaksi yang dikoreksi. | Opname bukan barang masuk atau keluar. Kalau dicampur, Pak Hendra tidak bisa melihat berapa selisih yang ditemukan saat opname. |
| Format unduhan rekap | CSV dengan pemisah titik koma (`;`) dan UTF-8 BOM. | Langsung terbuka rapi di Excel berpengaturan Indonesia, tanpa menambah library. |
| Jumlah barang | Bilangan bulat. | Barang ATK dihitung per pcs/rim/box/pak. Satuan diatur per barang. |
| Supplier dan tujuan | Wajib dipilih dari **data master** yang dikelola pemilik (menu Data Master). Petugas tidak bisa menambah sendiri; server juga menolak nama yang tidak terdaftar atau sudah nonaktif. | Kolom ini memang ada di Excel Pak Hendra dan dibutuhkan untuk menelusuri asal-usul barang. Dengan daftar tetap, satu supplier tidak tercatat dengan ejaan berbeda-beda, sehingga riwayat dan pencarian bisa dipercaya. |
| Data master | Kategori, Satuan, Supplier, dan Tujuan masing-masing punya tabel sendiri yang hanya dikelola pemilik. Data yang sudah dipakai tidak bisa dihapus, hanya dinonaktifkan (tidak muncul lagi sebagai pilihan). Transaksi tetap menyimpan **nama** supplier/tujuan sebagai teks, sehingga nama supplier/tujuan yang sudah dipakai tidak bisa diganti. Nama satuan dan kategori boleh diganti; ganti nama satuan ikut mengganti barang yang memakainya. Saat migrasi, data master diisi otomatis dari satuan barang serta supplier/tujuan di transaksi yang sudah ada. | Ledger tidak boleh diubah, jadi transaksi lama tidak bisa diarahkan ulang ke data baru. Menyimpan nama apa adanya membuat riwayat tetap sama dengan yang dicatat saat itu. |
| Data barang | Hanya pemilik yang menambah/mengubah barang. Kode barang tidak bisa diubah. Barang yang sudah punya transaksi tidak bisa dihapus. Saat menambah barang, bisa langsung diisi "stok awal" untuk memindahkan saldo dari Excel. | Kode adalah kunci penelusuran. Stok awal dicatat sebagai transaksi juga, sehingga asal-usulnya tetap terlihat. |
| Akun petugas | Tidak bisa dihapus, hanya dinonaktifkan. Akun nonaktif langsung keluar walaupun sesinya masih terbuka. | Nama pencatat di riwayat harus tetap ada. |
| Database | SQLite sebagai bawaan; MySQL 8 juga didukung dan sudah diuji (semua automated test, uji proses paralel, dan trigger penolak ubah/hapus). | Penguji cukup punya PHP. SQLite cukup untuk satu gudang dengan beberapa petugas; MySQL dipakai bila aplikasi dijalankan di server. |
| Tampilan | Dashboard bertema biru dengan sidebar yang bisa dibuka-tutup (di layar lebar menyusut jadi ikon dan diingat browser; di HP menjadi laci menu). Halaman Barang Masuk/Keluar memakai lebar penuh untuk daftar transaksi terakhir, dan formulir pencatatannya terbuka di modal (elemen `<dialog>` bawaan browser; tanpa JavaScript formulir tampil langsung di halaman). Server-rendered (Blade), CSS sendiri, sedikit JavaScript, ikon SVG inline, logo PT. Asietex Sinar Indopratama. | Petugas gudang mungkin mencatat dari HP. Tanpa build step, aplikasi lebih mudah dijalankan dan dirawat. |

## 4. Yang Belum Selesai

Bagian yang belum selesai atau masih bermasalah (kalau ada):

- Email lupa kata sandi butuh pengaturan SMTP di `.env`. Tanpa itu, email hanya ditulis ke log aplikasi. Email akun contoh (`@tokoatk.test`) juga bukan alamat sungguhan.
- Peringatan "Mungkin dobel" hanya membandingkan transaksi 30 menit terakhir. Transaksi yang dicatat ulang lebih lama dari itu tetap dianggap transaksi baru; daftar transaksi terakhir di formulir dan koreksi tetap menjadi jalan keluarnya.
