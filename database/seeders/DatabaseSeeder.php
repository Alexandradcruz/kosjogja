<?php

namespace Database\Seeders;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (password otomatis di-hash oleh cast pada model User)
        User::updateOrCreate(
            ['email' => 'admin@kosjogja.test'],
            ['name' => 'Admin', 'password' => 'jogja12345']
        );

        $contoh = [
            [
                'nama' => 'Kost Putri Amarta',
                'area' => 'Seturan',
                'alamat' => 'Jl. Seturan Raya, Caturtunggal, Depok, Sleman',
                'jenis' => 'Putri',
                'kontak_pemilik' => '081200000003',
                'fasilitas_umum' => ['Dapur bersama', 'Wi-Fi', 'Parkir motor'],
                'deskripsi' => 'Kos nyaman dekat kampus dan pusat makan.',
                'tipe' => [
                    [
                        'nama_tipe' => 'Standar',
                        'jumlah_kamar' => 8,
                        'harga_per_bulan' => 1250000,
                        'fasilitas' => ['Kasur', 'Lemari', 'Kamar mandi dalam'],
                    ],
                ],
            ],
            [
                'nama' => 'Kost Ndalem Gejayan',
                'area' => 'Gejayan',
                'alamat' => 'Jl. Gejayan, Caturtunggal, Depok, Sleman',
                'jenis' => 'Campur',
                'kontak_pemilik' => '081200000001',
                'fasilitas_umum' => ['Wi-Fi', 'Area bersama', 'Parkir'],
                'deskripsi' => 'Rumah kos bernuansa Jawa yang tenang.',
                'tipe' => [
                    [
                        'nama_tipe' => 'Kelas 1',
                        'jumlah_kamar' => 5,
                        'harga_per_bulan' => 1450000,
                        'fasilitas' => ['AC', 'Kasur', 'Kamar mandi dalam'],
                    ],
                    [
                        'nama_tipe' => 'Kelas 2',
                        'jumlah_kamar' => 6,
                        'harga_per_bulan' => 950000,
                        'fasilitas' => ['Kipas angin', 'Kasur', 'Lemari'],
                    ],
                ],
            ],
        ];

        foreach ($contoh as $data) {
            $tipe = $data['tipe'];
            unset($data['tipe']);

            $data['slug'] = Str::slug($data['nama']).'-'.Str::lower(Str::random(5));

            $kos = Kos::create($data);
            $kos->tipeKamar()->createMany($tipe);
        }
    }
}
