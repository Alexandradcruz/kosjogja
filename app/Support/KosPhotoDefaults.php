<?php

namespace App\Support;

use App\Models\TipeKamar;

class KosPhotoDefaults
{
    /**
     * Pilih foto stok lokal dari fasilitas tipe kamar.
     * Foto kamar mandi hanya ditambahkan jika ada fasilitas "kamar mandi dalam".
     * Kloset jongkok tidak memicu foto kamar mandi.
     */
    public static function galleryFor(?TipeKamar $tipe): array
    {
        $fasilitas = collect($tipe?->fasilitas ?? [])
            ->map(fn ($nama) => mb_strtolower(trim($nama)))
            ->all();

        $kamarKosong = self::ada($fasilitas, 'kamar kosong');
        $adaAc = in_array('ac', $fasilitas, true);
        $adaTv = self::ada($fasilitas, 'tv');
        $adaWaterheater = self::ada($fasilitas, 'waterheater', 'water heater', 'pemanas air');
        $adaKipas = self::ada($fasilitas, 'kipas angin', 'kipas');
        $adaKasur = self::ada($fasilitas, 'tempat tidur', 'kasur', 'springbed');
        $adaLemari = self::ada($fasilitas, 'lemari');
        $adaMejaKursi = self::ada($fasilitas, 'meja', 'kursi');

        if ($kamarKosong) {
            $galeri = [
                self::foto('kelas-3-ruang-kosong.jpg', 'Kamar kosong tanpa furnitur'),
                self::foto('kelas-3-sudut-jendela.jpg', 'Sudut kamar kosong dengan jendela'),
            ];
        } else {
            $galeri = [];

            if ($adaAc && $adaTv) {
                $galeri[] = self::foto('vip-tampak-utama.jpg', 'Kamar dengan AC dan TV');
            } elseif ($adaAc) {
                $galeri[] = self::foto('kamar-ac-ruang.jpg', 'Ruang dengan AC');
            } elseif ($adaTv) {
                $galeri[] = self::foto('kamar-tempat-tidur-tv.jpg', 'Kamar dengan tempat tidur dan TV');
            }

            if ($adaAc && $adaTv) {
                $galeri[] = self::foto('kamar-tempat-tidur-tv.jpg', 'Kamar dengan TV');
            }

            if ($adaKipas) {
                $galeri[] = self::foto('kamar-kipas-dan-kasur.jpg', 'Kamar dengan kipas angin dan kasur');
            }

            if ($adaLemari) {
                $galeri[] = self::foto('kelas-2-kamar-lemari.jpg', 'Kamar dengan lemari pakaian');
            }

            if ($adaMejaKursi) {
                $galeri[] = self::foto('kelas-2-meja-kursi.jpg', 'Kamar dengan meja dan kursi');
            }

            // Foto kasur menjadi gambar utama jika belum ada foto fasilitas lain.
            // Ini menghindari dua close-up kasur yang tampak hampir sama dalam satu galeri.
            if ($adaKasur && $galeri === []) {
                $galeri[] = self::foto('vip-detail-springbed.jpg', 'Kasur dengan bantal');
            }

            if ($adaWaterheater) {
                $galeri[] = self::foto('waterheater-kamar-mandi.jpg', 'Water heater di area shower');
            }

            if ($galeri === [] && ! self::ada($fasilitas, 'kamar mandi dalam')) {
                $fotoDefault = $adaKasur ? 'vip-detail-springbed.jpg' : 'vip-sudut-kamar.jpg';
                $altDefault = $adaKasur ? 'Kasur dengan bantal' : 'Sudut kamar tidur';
                $galeri[] = self::foto($fotoDefault, $altDefault);
            }
        }

        if (self::ada($fasilitas, 'kamar mandi dalam')) {
            $galeri[] = self::foto(
                'kelas-3-kamar-mandi.jpg',
                'Kamar mandi dalam'
            );
        }

        return $galeri;
    }

    /** Pilih foto utama berdasarkan fasilitas tipe kamar pertama. */
    public static function coverFor(?TipeKamar $tipe): string
    {
        $fasilitas = collect($tipe?->fasilitas ?? [])
            ->map(fn ($nama) => mb_strtolower(trim($nama)))
            ->all();

        if (self::ada($fasilitas, 'kamar kosong')) {
            return 'kelas-3-ruang-kosong.jpg';
        }

        if (in_array('ac', $fasilitas, true) && self::ada($fasilitas, 'tv')) {
            return 'vip-tampak-utama.jpg';
        }

        if (in_array('ac', $fasilitas, true)) {
            return 'kamar-ac-ruang.jpg';
        }

        if (self::ada($fasilitas, 'tv')) {
            return 'kamar-tempat-tidur-tv.jpg';
        }

        if (self::ada($fasilitas, 'kipas angin', 'kipas')) {
            return 'kamar-kipas-dan-kasur.jpg';
        }

        if (self::ada($fasilitas, 'lemari')) {
            return 'kelas-2-kamar-lemari.jpg';
        }

        if (self::ada($fasilitas, 'meja', 'kursi')) {
            return 'kelas-2-meja-kursi.jpg';
        }

        if (self::ada($fasilitas, 'tempat tidur', 'kasur', 'springbed')) {
            return 'vip-sudut-kamar.jpg';
        }

        if (self::ada($fasilitas, 'kamar mandi dalam')) {
            return 'kelas-3-kamar-mandi.jpg';
        }

        return 'vip-sudut-kamar.jpg';
    }

    private static function ada(array $fasilitas, string ...$kataKunci): bool
    {
        return collect($fasilitas)->contains(function ($nama) use ($kataKunci) {
            foreach ($kataKunci as $kata) {
                if (str_contains($nama, $kata)) {
                    return true;
                }
            }

            return false;
        });
    }

    private static function foto(string $file, string $alt): array
    {
        return compact('file', 'alt');
    }
}
