# KosJogja

KosJogja adalah aplikasi web untuk melihat informasi kos di Yogyakarta. Pengunjung bisa mencari kos berdasarkan nama, alamat, atau area, lalu melihat harga, tipe kamar, dan fasilitasnya. Admin mengelola informasi kos melalui halaman admin.

## Fitur

### Pengunjung

- Melihat kos yang sudah berstatus tayang.
- Mencari kos berdasarkan nama, alamat, atau area.
- Memfilter daftar kos berdasarkan area.
- Melihat halaman detail, tipe kamar, harga, dan fasilitas.
- Membuka galeri foto kamar. Foto stok dipilih berdasarkan fasilitas yang dicatat untuk tipe kamar.
- Menghubungi pemilik melalui nomor telepon.

### Admin

- Login dan logout.
- Menambah, mengubah, dan menghapus data kos.
- Mengatur status kos menjadi tayang atau draft.
- Mengelola satu atau beberapa tipe kamar dalam satu kos.
- Mengisi harga, jumlah kamar, fasilitas, serta mengunggah foto kos.
- Melihat grafik jumlah kos berdasarkan area dan jenis kos (Putri, Putra, Campur).

## Teknologi

- PHP 8.2 atau lebih baru
- Laravel 12
- SQLite (pengaturan awal) atau MySQL
- Blade, HTML, dan CSS

## Menjalankan project

Pastikan PHP, Composer, dan ekstensi PHP untuk database yang dipilih sudah tersedia. Langkah berikut memakai Windows PowerShell dan SQLite, sesuai pengaturan pada `.env.example`.

1. Pasang dependensi:

   ```powershell
   composer install
   ```

2. Buat file konfigurasi lokal:

   ```powershell
   Copy-Item .env.example .env
   ```

3. Jika memakai SQLite dan file database belum ada, buat file-nya:

   ```powershell
   New-Item database/database.sqlite -ItemType File
   ```

4. Buat kunci aplikasi dan jalankan migrasi beserta data awal:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   ```

5. Hubungkan folder penyimpanan foto ke folder publik:

   ```powershell
   php artisan storage:link
   ```

   Langkah ini cukup dilakukan sekali. Jika `public/storage` sudah ada, lewati perintah tersebut.

6. Jalankan server lokal:

   ```powershell
   php artisan serve
   ```

   Buka alamat yang ditampilkan di terminal, biasanya `http://127.0.0.1:8000`.

Untuk memakai MySQL, buat database terlebih dahulu, lalu ubah nilai `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` sebelum menjalankan migrasi.

## Login admin lokal

Seeder membuat satu akun admin untuk pengembangan lokal:

- Email: `admin@kosjogja.test`
- Kata sandi: `jogja12345`

Buka `/admin/login` setelah server berjalan. Seeder akan mengatur kembali kata sandi tersebut setiap kali `php artisan db:seed` dijalankan. Jangan gunakan kredensial bawaan ini untuk aplikasi yang dipublikasikan.

## Foto

Foto galeri tipe kamar berada di `storage/app/public/tipe-kamar`. Foto-foto tersebut merupakan foto stok untuk menggambarkan fasilitas, bukan foto asli setiap kos. Daftar sumber foto ada di [`storage/app/public/tipe-kamar/SUMBER-FOTO.md`](storage/app/public/tipe-kamar/SUMBER-FOTO.md).

Foto kos yang diunggah admin disimpan di `storage/app/public/kos`. Folder `public/storage` adalah tautan ke `storage/app/public` yang dibuat oleh `php artisan storage:link`.

## Struktur file utama

```text
app/Http/Controllers/KosController.php          Halaman daftar dan detail kos
app/Http/Controllers/Admin/AuthController.php   Login dan logout admin
app/Http/Controllers/Admin/KosController.php    Pengelolaan kos dan data grafik
app/Models/                                     Model Kos dan TipeKamar
app/Support/KosPhotoDefaults.php                 Pemilihan foto stok berdasarkan fasilitas
database/migrations/                            Struktur tabel
database/seeders/DatabaseSeeder.php              Akun admin dan dua data kos awal
resources/views/                                Halaman publik dan admin
public/css/                                     Gaya halaman
storage/app/public/tipe-kamar/                   Foto stok galeri kamar
tests/Feature/                                  Pengujian fitur
```

## Pengujian

Jalankan pengujian otomatis dengan:

```powershell
php artisan test
```

Pengujian yang tersedia memeriksa daftar kos tayang, filter area, akses dashboard admin, dan grafik. Pada pemeriksaan terakhir, 3 pengujian dengan 11 assertion berhasil.

## Batasan

- Aplikasi belum memiliki fitur pemesanan kos.
- Pengunjung belum memiliki akun; akun yang tersedia hanya untuk admin.
- Foto galeri tipe kamar adalah foto stok, sehingga belum tentu sama dengan kondisi kamar sebenarnya.
- Tombol kontak menggunakan nomor telepon pemilik.
