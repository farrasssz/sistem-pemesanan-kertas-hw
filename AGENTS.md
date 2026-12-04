# AGENTS.md — Sistem Informasi Pemesanan & Pemotongan Kertas Custom (HW Kertas)

Dokumen ini adalah panduan teknis dan fungsional utama bagi AI coding agent dalam membangun aplikasi **Sistem Pemesanan & Pemotongan Kertas Custom** di atas basis proyek `sistemPemesananKatering`.

---

## 1. Konteks, Arsitektur & Efisiensi Pengerjaan

* **Basis Codebase:** Salinan proyek `sistemPemesananKatering` (Laravel 12, PHP 8.2+, MySQL/MariaDB)[cite: 6].
* **1 Template UI (Bootstrap 5 Volt):**
  * Gunakan **1 template CSS/JS** bawaan proyek ini (Bootstrap 5 Volt). **DILARANG** menginstal Tailwind CSS, template e-commerce eksternal, atau mengubah konfigurasi `vite.config.js`[cite: 2, 6].
  * **Sisi Pengelola (`pengelola`):** Gunakan layout admin (sidebar + tabel manajemen).
  * **Sisi Pelanggan (`pelanggan`):** Gunakan layout katalog toko online (*top navbar* + *Bootstrap 5 Card Grid* responsif) yang menampilkan gambar produk, deskripsi kertas, ukuran plano, harga, dan tombol pesan.
* **Gaya Kode & Efisiensi Token:**
  * Ikuti pola kode `sistemPemesananKatering`: Controller standar/resource, `$request->validate(...)`, Eloquent ORM langsung di Controller, dan Blade (`@extends`, `@section`)[cite: 2, 6].
  * Jangan membuat Repository, Service Layer berlapis, DTO, atau file abstraksi yang tidak perlu. Fokus selesaikan fitur secara ringkas, bersih, dan langsung berjalan.
  * Gunakan penamaan tabel, kolom, route, dan variabel domain dalam **Bahasa Indonesia**.

---

## 2. Peran Pengguna & Autentikasi

Terdapat **2 peran (role)** aktif menggunakan middleware bawaan proyek (`checkislogin` dan `checkrole`)[cite: 2]:

1. **`pengelola`** (Pemilik / Admin Toko)
   * Mengelola master data jenis kertas (CRUD + upload gambar & deskripsi).
   * Mengelola antrean pesanan, mengatur urutan prioritas pengerjaan (`nomor_urut`), mengubah status produksi, memverifikasi pembayaran, menginput pesanan dari WhatsApp, mencetak lembar kerja potong, dan mengatur hak **Teken** pelanggan.
2. **`pelanggan`** (Pembeli Umum & Pelanggan Langganan)
   * Dapat **mendaftar akun sendiri (Self-Registration)** melalui halaman Register (otomatis mendapat `role = 'pelanggan'` dan `boleh_teken = false`).
   * Melihat etalase katalog kertas, memesan potong custom dengan simulasi plano otomatis, mengunggah bukti transfer, memantau status & urutan antrean, mengubah/membatalkan pesanan sebelum dipotong, dan melakukan **Pesan Ulang**.

---

## 3. Skema Database (6 Tabel Inti)

Buat migrasi bersih untuk **6 tabel** berikut (ganti tabel bawaan katering setelah referensi strukturnya dipahami):

### 1. `users`
* `id` (PK)
* `nama` (string)
* `email` (string, unique)
* `password` (string)
* `no_wa` (string, nullable — wajib diisi saat register pelanggan)
* `role` (enum/string: `'pengelola'`, `'pelanggan'`, default `'pelanggan'`)
* `boleh_teken` (boolean, default `false` — diaktifkan oleh `pengelola` untuk pelanggan langganan tertentu)
* `timestamps`

### 2. `jenis_kertas`
* `id` (PK)
* `nama_kertas` (string — Duplek, Samson, Koran, Karton Manila, Karton Keras, Buffalo)[cite: 1, 2]
* `gramatur` (string, nullable — misal: `"250 gsm"`, `"80 gsm"`)
* `deskripsi` (text, nullable — penjelasan karakteristik & kegunaan kertas untuk etalase pelanggan)
* `gambar` (string, nullable — path gambar produk, mendukung path lokal `images/kertas/...` maupun upload `storage/kertas/...`)
* `panjang_plano_cm` (decimal 8,2 — default awal `100.00`)
* `lebar_plano_cm` (decimal 8,2 — default awal `65.00`)
* `harga_per_plano` (integer — dalam Rupiah)
* `biaya_potong_per_plano` (integer, default `0` — biaya jasa potong per plano)
* `stok_plano` (integer, default `100`)
* `is_aktif` (boolean, default `true`)
* `timestamps`

### 3. `pesanan`
* `id` (PK)
* `kode_pesanan` (string, unique — format: `ORD-YYYYMMDD-XXXX`)
* `user_id` (FK -> `users.id`, **wajib terisi**; untuk pesanan via WhatsApp, pengelola memilih akun pelanggan terdaftar)
* `sumber_pesanan` (enum: `'web'`, `'whatsapp'`, default `'web'`)
* `nomor_urut` (integer — urutan antrean produksi; default `max(nomor_urut) + 1` pada pesanan aktif)
* `status_pesanan` (enum: `'menunggu_konfirmasi'`, `'antre_potong'`, `'sedang_dipotong'`, `'siap_diambil'`, `'selesai'`, `'dibatalkan'`)
* `total_harga` (integer — akumulasi subtotal seluruh item)
* `catatan_pelanggan` (text, nullable)
* `catatan_pengelola` (text, nullable — misal: alasan perubahan nomor urut atau catatan teknis)
* `timestamps`

### 4. `detail_pesanan`
* `id` (PK)
* `pesanan_id` (FK -> `pesanan.id`, `onDelete('cascade')`)
* `jenis_kertas_id` (FK -> `jenis_kertas.id`)
* `panjang_potong_cm` (decimal 8,2)
* `lebar_potong_cm` (decimal 8,2)
* `jumlah_potongan_diminta` (integer — jumlah lembar hasil potong yang diminta pelanggan)
* `orientasi_potong` (enum: `'normal'`, `'diputar'` — orientasi dengan hasil potong terbanyak per plano)
* `hasil_per_plano` (integer — jumlah potongan yang didapat dari 1 lembar plano)
* `jumlah_plano_dipakai` (integer — `ceil(jumlah_potongan_diminta / hasil_per_plano)`)
* `harga_satuan_plano` (integer — snapshot `harga_per_plano + biaya_potong_per_plano` saat transaksi)
* `subtotal` (integer — `jumlah_plano_dipakai * harga_satuan_plano`)
* `timestamps`

### 5. `pembayaran`
* `id` (PK)
* `pesanan_id` (FK -> `pesanan.id`, `onDelete('cascade')`)
* `metode_pembayaran` (enum: `'transfer'`, `'tunai'`, `'teken'`)
* `status_pembayaran` (enum: `'belum_bayar'`, `'menunggu_verifikasi'`, `'lunas'`, `'teken_belum_lunas'`)
* `bukti_transfer` (string, nullable — path file di `storage/app/public/bukti_transfer`)
* `tanggal_bayar` (datetime, nullable)
* `timestamps`

### 6. `log_perubahan_pesanan`
* `id` (PK)
* `pesanan_id` (FK -> `pesanan.id`, `onDelete('cascade')`)
* `user_id` (FK -> `users.id` — pelaku perubahan)
* `aksi` (string — contoh: `'Ubah Ukuran/Jumlah'`, `'Ubah Urutan Antrean'`, `'Status Berubah'`, `'Pesanan Dibatalkan'`)
* `keterangan` (text — detail nilai lama vs nilai baru)
* `timestamps`

---

## 4. Daftar Fitur Wajib (Scope Terkunci F-01 s.d. F-10)

Jangan menambahkan fitur di luar daftar berikut[cite: 2]:

* **F-01 — Etalase Katalog Jenis Kertas & Pemesanan Custom + Hitung Plano Otomatis:**
  * Halaman utama pelanggan menampilkan kartu produk kertas (gambar produk, nama, gramatur, deskripsi singkat, ukuran plano, harga per plano, stok, dan tombol **Pesan**).
  * Pengelola dapat menambah/mengedit master kertas beserta deskripsi dan upload foto produk (`jpg, jpeg, png`, maks 2MB).
  * Pelanggan dapat memesan 1 atau lebih ukuran potong dalam satu transaksi; sistem menghitung `hasil_per_plano`, `jumlah_plano_dipakai`, dan `subtotal` secara real-time di form (JS) dan divalidasi ulang di backend saat simpan.
* **F-02 — Ubah & Batalkan Pesanan Sebelum Dipotong:**
  * Pelanggan hanya dapat mengubah ukuran/jumlah item atau membatalkan pesanan selama `status_pesanan` masih `'menunggu_konfirmasi'` atau `'antre_potong'`.
  * Jika status sudah `'sedang_dipotong'`, `'siap_diambil'`, `'selesai'`, atau `'dibatalkan'`, tombol ubah dan batal dinonaktifkan/disembunyikan.
* **F-03 — Riwayat Perubahan Pesanan (`log_perubahan_pesanan`):**
  * Setiap perubahan item pesanan, pembatalan, perubahan status produksi, atau perubahan `nomor_urut` wajib dicatat ke `log_perubahan_pesanan` dan ditampilkan pada halaman detail pesanan.
* **F-04 — Pesan Ulang (*Reorder*):**
  * Pada riwayat pesanan (`selesai` / `dibatalkan`), pelanggan dapat menekan tombol **Pesan Ulang** untuk menyalin item pesanan lama menjadi pesanan baru menggunakan harga kertas terbaru saat ini.
* **F-05 — Manajemen Antrean & Atur Ulang Urutan Kerja:**
  * Pengelola melihat antrean pesanan aktif terurut berdasarkan `nomor_urut` ASC.
  * Pengelola dapat mengubah `nomor_urut` pesanan (naik/turun atau input nomor prioritas) beserta alasan singkat, yang otomatis tercatat di `log_perubahan_pesanan` agar pelanggan mengetahui jika posisinya bergeser.
* **F-06 — Update Status Produksi & Notifikasi Siap Diambil (In-App + Link WhatsApp):**
  * Alur status: `menunggu_konfirmasi` -> `antre_potong` -> `sedang_dipotong` -> `siap_diambil` -> `selesai`.
  * Pelanggan melihat banner/badge notifikasi menonjol saat pesanan berstatus **`siap_diambil`**.
  * Pengelola memiliki tombol **"Kirim Info via WhatsApp"** (`https://wa.me/{no_wa}?text=...`) dengan teks template otomatis berisi kode pesanan dan pemberitahuan pesanan siap diambil.
* **F-07 — Pembayaran Teken (Khusus Pelanggan Terdaftar & Diizinkan):**
  * Metode pembayaran **`teken`** hanya ditampilkan jika `boleh_teken == true` pada akun pelanggan pemesan.
  * Pesanan dengan metode `teken` dapat langsung diproses ke antrean tanpa upload bukti transfer, dengan status pembayaran `'teken_belum_lunas'` hingga dilunasi oleh pengelola.
* **F-08 — Upload & Verifikasi Bukti Transfer:**
  * Untuk metode `'transfer'`, pelanggan mengunggah foto bukti transfer (`jpg, jpeg, png`, maks 2MB).
  * Pengelola memverifikasi bukti transfer pada halaman detail pesanan untuk mengubah status pembayaran menjadi `'lunas'`.
* **F-09 — Input Pesanan dari WhatsApp oleh Pengelola:**
  * Form khusus di panel `pengelola` untuk mencatat pesanan masuk via WhatsApp (`sumber_pesanan = 'whatsapp'`).
  * Pengelola memilih akun pelanggan dari dropdown (`Nama — No. WA` dengan penanda `[Bisa Teken]` jika `boleh_teken = true`). Sediakan modal/form cepat **"+ Daftarkan Pelanggan Baru"** (Nama, No. WA, Email) bila pemesan WA belum memiliki akun.
* **F-10 — Lembar Kerja Potong Kertas (Tampilan Cetak / Print-Friendly):**
  * Halaman detail pesanan di panel `pengelola` memiliki tombol **"Cetak Lembar Potong"** yang membuka halaman bersih siap cetak (`@media print`) berisi: Kode Pesanan, Nama Pelanggan, Nomor Urut, Jenis Kertas, Ukuran Plano, Ukuran Potong, Orientasi (`Normal` / `Diputar`), Jumlah Plano Diambil, dan Total Lembar Hasil Potong.

---

## 5. Rumus Perhitungan Potong Kertas Plano (Wajib Akurat)

Gunakan method helper pada model `DetailPesanan` dengan logika grid 2D sederhana[cite: 2]:

1. **Validasi Ukuran:**
   * Minimal salah satu orientasi harus muat di dalam plano:
     * Normal: `panjang_potong <= panjang_plano` DAN `lebar_potong <= lebar_plano`
     * Diputar: `panjang_potong <= lebar_plano` DAN `lebar_potong <= panjang_plano`
   * Jika keduanya `false`, gagalkan validasi dengan pesan: *"Ukuran potong melebihi ukuran kertas plano yang dipilih."*
2. **Hitung Kapasitas per Plano:**
   * `kapasitas_normal = floor(panjang_plano / panjang_potong) * floor(lebar_plano / lebar_potong)`
   * `kapasitas_diputar = floor(panjang_plano / lebar_potong) * floor(lebar_plano / panjang_potong)`
   * Jika `kapasitas_diputar > kapasitas_normal`: `hasil_per_plano = kapasitas_diputar`, `orientasi_potong = 'diputar'`
   * Selain itu: `hasil_per_plano = kapasitas_normal`, `orientasi_potong = 'normal'`
3. **Hitung Kebutuhan Plano & Biaya:**
   * `jumlah_plano_dipakai = (int) ceil($jumlah_potongan_diminta / $hasil_per_plano)`
   * `harga_satuan_plano = $jenisKertas->harga_per_plano + $jenisKertas->biaya_potong_per_plano`
   * `subtotal = $jumlah_plano_dipakai * $harga_satuan_plano`

### Kasus Uji Wajib
* **Kasus 1:** Plano `100 × 65 cm`, Potong `50 × 30 cm`, Minta `10` lembar -> Normal `2×2 = 4`, Diputar `3×1 = 3` -> Terbaik: `4` (`normal`), butuh `ceil(10/4) = 3` plano.
* **Kasus 2:** Plano `100 × 65 cm`, Potong `32 × 50 cm`, Minta `6` lembar -> Normal `3×1 = 3`, Diputar `2×2 = 4` -> Terbaik: `4` (`diputar`), butuh `ceil(6/4) = 2` plano.

---

## 6. Data Awal (Database Seeder)

Sediakan `DatabaseSeeder` (`php artisan migrate:fresh --seed`):

1. **Akun Pengguna:**
   * Pengelola: `admin@tokokertas.test` / `password` (`role = 'pengelola'`)
   * Pelanggan Reguler: `budi@pelanggan.test` / `password` (`role = 'pelanggan'`, `boleh_teken = false`, `no_wa = '6281234567890'`)
   * Pelanggan Langganan Teken: `percetakan.maju@pelanggan.test` / `password` (`role = 'pelanggan'`, `boleh_teken = true`, `no_wa = '6289876543210'`)
2. **6 Jenis Kertas Awal (`100 × 65 cm`):**
   * Saat seeding, cek apakah file gambar ada di `public/images/kertas/{slug}.jpg` (atau `.png`). Jika ada, simpan path-nya ke kolom `gambar`; jika tidak ada, biarkan `null` dan tampilkan gambar placeholder SVG/default di Blade.
   * **Duplek** (`250 gsm` | Rp 6.500 | `duplek.jpg`): *"Kertas karton dua sisi dengan satu permukaan putih licin mengilap dan sisi belakang abu-abu. Cocok untuk kemasan dus makanan, kotak kue, dan hangtag."*
   * **Samson** (`80 gsm` | Rp 3.000 | `samson.jpg`): *"Kertas kraft berwarna cokelat natural dengan serat kuat dan tidak mudah sobek. Ideal untuk amplop besar, pembungkus paket, dan map dokumen."*
   * **Koran** (`55 gsm` | Rp 2.000 | `koran.jpg`): *"Kertas tipis ekonomis bertekstur ringan dan mudah dilipat. Umum digunakan untuk pembungkus barang, alas cetak, dan kebutuhan kerajinan."*
   * **Karton Manila** (`160 gsm` | Rp 4.500 | `karton-manila.jpg`): *"Kertas karton bertekstur halus dengan ketebalan sedang dan pilihan warna cerah. Cocok untuk map folder, kartu stok, dan tugas prakarya."*
   * **Karton Keras (Board)** (`1000 gsm` | Rp 12.000 | `karton-keras.jpg`): *"Papan karton tebal dan sangat kaku (greyboard/hardboard). Digunakan untuk sampul buku hardcover, kotak kado eksklusif (hardbox), dan maket."*
   * **Buffalo** (`230 gsm` | Rp 5.500 | `buffalo.jpg`): *"Kertas tebal bertekstur garis-garis halus khas kulit kayu dengan tampilan elegan. Banyak dipakai untuk sampul jilid laporan, sertifikat, dan kartu undangan."*

---

## 7. Pertanyaan Terbuka untuk Pemilik Toko

Nilai berikut menggunakan placeholder yang dapat diubah langsung melalui CRUD Master Kertas sambil menunggu konfirmasi pemilik toko:
1. Ukuran plano riil dan harga jual terkini per jenis kertas (apakah semua `65 × 100 cm` atau ada yang `79 × 109 cm`).
2. Skema biaya jasa potong (gratis, per lembar plano, atau batas minimal tertentu).
3. Ukuran potong terkecil (cm) yang sanggup dipotong mesin potong toko.
4. Aturan penyerahan sisa potongan kertas (*waste*) kepada pelanggan.
5. Batas nominal kredit dan tenggat pelunasan bagi pelanggan dengan hak `teken`.