# KosJogja

KosJogja adalah aplikasi web direktori kos di Yogyakarta. Pengunjung dapat mencari kos berdasarkan nama atau area, melihat informasi kamar dan fasilitas, lalu menghubungi pemilik. Admin dapat mengelola listing kos dari dashboard.

> Data awal dan akun admin dari seeder ditujukan untuk pengembangan lokal. Ganti kredensial dan periksa kembali data sebelum aplikasi dipublikasikan.

## Fitur

### Halaman pengunjung

- Menampilkan daftar kos yang sudah diterbitkan.
- Mencari kos berdasarkan nama, area, atau alamat.
- Memfilter daftar berdasarkan area.
- Melihat jenis kos, alamat, fasilitas umum, harga, tipe kamar, dan jumlah kamar.
- Membuka galeri foto kamar yang dipilih berdasarkan fasilitas tipe kamar.
- Menghubungi pemilik melalui nomor telepon yang tersedia.

### Dashboard admin

- Login admin.
- Menambah, mengubah, menerbitkan, menyembunyikan, dan menghapus data kos.
- Menambahkan satu atau beberapa tipe kamar untuk setiap kos.
- Mengisi harga, jumlah kamar, fasilitas, dan foto.
- Melihat grafik jumlah kos per area dan per jenis kos (Putri, Putra, Campur).

## Teknologi

- PHP 8.2 atau lebih baru
- Laravel 12
- MySQL atau SQLite
- Blade, HTML, dan CSS
- Node.js dan npm untuk proses aset frontend jika diperlukan

## Persiapan

Pastikan perangkat sudah memiliki PHP, Composer, database MySQL atau SQLite, serta Node.js dan npm.

## Instalasi

1. Pasang dependensi PHP:

   ```bash
   composer install
   ```

2. Buat file konfigurasi lokal:

   ```bash
   cp .env.example .env
   ```

   Di Windows PowerShell, gunakan:

   ```powershell
   Copy-Item .env.example .env
   ```

3. Buat kunci aplikasi:

   ```bash
   php artisan key:generate
   ```

4. Atur koneksi database di `.env`.

   Untuk MySQL, isi variabel `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai konfigurasi lokal. Pastikan database sudah dibuat. Untuk SQLite, gunakan `DB_CONNECTION=sqlite` dan siapkan file database yang dirujuk oleh `DB_DATABASE`.

5. Jalankan migrasi dan data awal:

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. Buat tautan untuk file yang disimpan pada disk publik:

   ```bash
   php artisan storage:link
   ```

   Jika tautan `public/storage` sudah ada, langkah ini tidak perlu diulang.

7. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Buka alamat yang ditampilkan oleh Artisan, biasanya `http://127.0.0.1:8000`.

### Aset frontend (opsional)

Jika sedang mengubah aset yang dikelola npm/Vite, pasang dependensi dan buat hasil build:

```bash
npm install
npm run build
```

## Pemeriksaan

Jalankan pengujian fitur dengan:

```bash
php artisan test
```

Pengujian otomatis mencakup daftar kos tayang, filter area, akses dashboard admin, dan tampilan grafik. Untuk pemeriksaan manual, coba juga alur berikut:

1. Buka halaman utama, cari nama kos, lalu pilih area.
2. Buka detail kos dan periksa tipe kamar, fasilitas, galeri, serta tombol telepon.
3. Login sebagai admin, tambah atau ubah data kos dan lebih dari satu tipe kamar.
4. Kirim form dengan kolom wajib kosong untuk melihat pesan validasi.
5. Periksa grafik dashboard setelah data kos diubah.

## Login admin lokal

Seeder membuat akun pengembangan berikut:

- Email: `admin@kosjogja.test`
- Kata sandi: `jogja12345`

Buka `/admin/login` setelah aplikasi berjalan. Ganti kata sandi bawaan sebelum aplikasi digunakan di luar lingkungan lokal.

## Penyimpanan foto

Foto unggahan kos dan foto stok galeri kamar disimpan di `storage/app/public`. Foto stok ditampilkan berdasarkan fasilitas kamar; foto tersebut merupakan ilustrasi dan bukan dokumentasi asli setiap kos. Catatan sumber foto tersedia di [`storage/app/public/tipe-kamar/SUMBER-FOTO.md`](storage/app/public/tipe-kamar/SUMBER-FOTO.md).

## Struktur penting

```text
app/Http/Controllers/       Controller halaman publik dan admin
app/Models/                 Model Kos dan TipeKamar
app/Support/                Pemetaan foto kamar berdasarkan fasilitas
database/migrations/        Struktur tabel database
database/seeders/           Akun admin dan data awal
resources/views/            Template Blade
public/css/                 Gaya halaman publik dan dashboard
storage/app/public/         Foto unggahan dan foto stok
```
