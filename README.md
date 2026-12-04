# KosJogja

KosJogja adalah aplikasi web untuk melihat informasi kos di Yogyakarta. Pengunjung bisa mencari kos berdasarkan nama, alamat, atau area, lalu melihat harga, tipe kamar, dan fasilitasnya. Admin mengelola informasi kos melalui halaman admin.

## Tujuan project

Project ini dibuat supaya informasi kos di Yogyakarta bisa dicari dari satu tempat. Pengunjung dapat melihat beberapa informasi kos dan menghubungi pemilik tanpa harus membuka halaman pengelolaan.

Repository: [github.com/Alexandradcruz/kosjogja](https://github.com/Alexandradcruz/kosjogja)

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

## Struktur dan nama berkas

```text
routes/web.php                                  Route halaman publik dan admin
app/Http/Controllers/KosController.php          Daftar dan detail kos publik
app/Http/Controllers/Admin/AuthController.php   Login dan logout admin
app/Http/Controllers/Admin/KosController.php    Pengelolaan kos dan data grafik
app/Models/Kos.php                              Model data kos
app/Models/TipeKamar.php                        Model tipe kamar
app/Models/User.php                             Model akun admin
app/Support/KosPhotoDefaults.php                 Pemilihan foto stok dari fasilitas kamar
database/migrations/                            Pembuatan tabel database
database/seeders/DatabaseSeeder.php              Akun admin dan dua data kos awal
resources/views/layouts/app.blade.php            Kerangka halaman
resources/views/kos/index.blade.php              Daftar kos publik
resources/views/kos/show.blade.php               Detail kos
resources/views/admin/auth/login.blade.php        Form login admin
resources/views/admin/kos/index.blade.php         Dashboard, grafik, dan daftar kos admin
resources/views/admin/kos/form.blade.php          Form data kos dan tipe kamar
resources/views/admin/kos/_tipe.blade.php         Bagian form untuk satu tipe kamar
public/css/app.css                               Gaya umum
public/css/kos.css                               Gaya halaman publik
public/css/admin.css                             Gaya halaman admin
storage/app/public/tipe-kamar/                    Foto stok galeri kamar
tests/Feature/KosDirectoryTest.php                Pengujian fitur utama
```

Grafik berada di halaman daftar admin dan datanya disiapkan di `Admin/KosController.php`; project ini tidak memakai `DashboardController.php` terpisah.

## Pengujian

Jalankan pengujian otomatis dengan:

```powershell
php artisan test
```

Pengujian yang tersedia memeriksa daftar kos tayang, filter area, akses dashboard admin, dan grafik. Pada pemeriksaan terakhir, 3 pengujian dengan 11 assertion berhasil.

## Alur demonstrasi

1. Buka halaman utama. Tunjukkan daftar kos yang tayang, lalu cari nama atau area dan gunakan filter area.
2. Buka detail salah satu kos. Tunjukkan alamat, fasilitas, tipe kamar, harga, dan galeri foto. Jelaskan bahwa foto kamar merupakan foto stok.
3. Masuk lewat `/admin/login` menggunakan akun lokal yang tercantum di atas. Tunjukkan grafik jumlah kos per area dan per jenis kos.
4. Tambahkan satu data kos untuk pengujian, isi dua tipe kamar dengan jumlah, harga, dan fasilitas berbeda, lalu simpan sebagai tayang.
5. Tunjukkan kos tersebut di halaman publik. Kembali ke admin untuk mengubah data atau mengubah statusnya menjadi draft, lalu tunjukkan bahwa kos draft tidak tampil untuk pengunjung.
6. Coba kirim form dengan kolom wajib yang kosong untuk menunjukkan validasi. Hapus kembali data uji jika tidak diperlukan.
7. Logout dari akun admin.

Gunakan data uji baru saat demonstrasi agar data kos yang sudah ada tidak ikut berubah atau terhapus.

## Bukti kompetensi

| Unit kompetensi | Bukti yang bisa ditunjukkan |
|---|---|
| J.620100.005.02 — Implementasi User Interface | Halaman daftar dan detail kos, form admin, serta stylesheet di `public/css/`. |
| J.620100.010.01 — Eksekusi bahasa pemrograman berbasis teks, grafik, dan multimedia | Jalankan aplikasi dengan `php artisan serve`; tunjukkan halaman, grafik dashboard, dan galeri foto. |
| J.620100.015.01 — Organisasi file sumber daya pemrograman | Tunjukkan pembagian route, controller, model, view, migration, seeder, stylesheet, dan pengujian pada struktur di atas. |
| J.620100.016.01 — Guidelines dan best practices | Tunjukkan validasi form, perlindungan route admin dengan middleware, token CSRF, dan transaksi saat menyimpan kos beserta tipe kamarnya. |
| J.620100.017.02 — Pemrograman terstruktur | Tunjukkan method controller, kondisi untuk pencarian dan status tayang, serta perulangan untuk menampilkan daftar kos dan tipe kamar. |
| J.620100.019.02 — Penggunaan library atau komponen yang sudah tersedia | Tunjukkan pemakaian Laravel, Blade, Eloquent, validasi, autentikasi, dan penyimpanan file Laravel. |

## Kendala dan perbaikan

- **Foto kamar belum sesuai fasilitas.** Foto galeri awalnya terlihat berulang atau kurang cocok dengan fasilitas tipe kamar. Pemilihan foto kemudian dibuat berdasarkan fasilitas melalui `app/Support/KosPhotoDefaults.php`. Foto yang digunakan tetap foto stok, bukan foto asli kos.
- **Foto galeri tidak ikut saat project diunggah.** Aturan bawaan penyimpanan Laravel mengabaikan file di `storage/app/public`. Aturannya disesuaikan agar foto stok di `storage/app/public/tipe-kamar` ikut tersimpan di repository, sedangkan foto unggahan kos tetap menjadi file lokal.
- **Push pertama ditolak oleh GitHub.** Repository GitHub sudah memiliki commit README. Riwayat remote diambil dan digabungkan dengan project lokal, konflik README diselesaikan dengan mempertahankan README KosJogja, lalu project berhasil di-push.

## Batasan

- Aplikasi belum memiliki fitur pemesanan kos.
- Pengunjung belum memiliki akun; akun yang tersedia hanya untuk admin.
- Foto galeri tipe kamar adalah foto stok, sehingga belum tentu sama dengan kondisi kamar sebenarnya.
- Tombol kontak menggunakan nomor telepon pemilik.
