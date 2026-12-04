<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KosController extends Controller
{
    // Tabel daftar kos
    public function index()
    {
        $kos = Kos::with('tipeKamar')->latest()->paginate(10);
        $statistikArea = Kos::query()
            ->selectRaw('area, COUNT(*) as total')
            ->groupBy('area')
            ->orderByDesc('total')
            ->orderBy('area')
            ->get();
        $statistikJenis = collect(['Putri', 'Putra', 'Campur'])
            ->mapWithKeys(fn ($jenis) => [$jenis => Kos::where('jenis', $jenis)->count()]);

        return view('admin.kos.index', compact('kos', 'statistikArea', 'statistikJenis'));
    }

    // Form tambah
    public function create()
    {
        return view('admin.kos.create');
    }

    // Simpan kos baru beserta tipe kamarnya
    public function store(Request $request)
    {
        [$data, $tipeKamar] = $this->validasiData($request);

        $data['slug'] = Str::slug($data['nama']).'-'.Str::lower(Str::random(5));
        $data['foto'] = $request->file('foto')?->store('kos', 'public');
        $data['diterbitkan'] = $request->boolean('diterbitkan');

        // Transaksi: kos dan tipe kamar tersimpan bersama, atau tidak sama sekali
        DB::transaction(function () use ($data, $tipeKamar) {
            $kos = Kos::create($data);
            $kos->tipeKamar()->createMany($this->siapkanTipeKamar($tipeKamar));
        });

        return redirect()->route('admin.kos.index')
            ->with('success', 'Informasi kos dan tipe kamarnya berhasil ditambahkan.');
    }

    // Form edit
    public function edit(Kos $kos)
    {
        $kos->load('tipeKamar');

        return view('admin.kos.edit', compact('kos'));
    }

    // Simpan perubahan
    public function update(Request $request, Kos $kos)
    {
        [$data, $tipeKamar] = $this->validasiData($request);

        // Slug tidak diubah supaya tautan publik tetap berlaku
        unset($data['foto']);

        $fotoLama = $kos->foto;
        $fotoBaru = $request->file('foto')?->store('kos', 'public');

        if ($fotoBaru) {
            $data['foto'] = $fotoBaru;
        }

        $data['diterbitkan'] = $request->boolean('diterbitkan');

        DB::transaction(function () use ($kos, $data, $tipeKamar) {
            $kos->update($data);

            // Cara sederhana: hapus semua tipe lama lalu buat ulang dari form
            $kos->tipeKamar()->delete();
            $kos->tipeKamar()->createMany($this->siapkanTipeKamar($tipeKamar));
        });

        // Hapus file foto lama bila diganti (dan bukan berupa URL luar)
        if ($fotoBaru && $fotoLama && ! Str::startsWith($fotoLama, ['http://', 'https://'])) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('admin.kos.index')
            ->with('success', 'Informasi kos berhasil diperbarui.');
    }

    // Hapus kos (tipe kamar ikut terhapus lewat cascadeOnDelete)
    public function destroy(Kos $kos)
    {
        $foto = $kos->foto;

        $kos->delete();

        if ($foto && ! Str::startsWith($foto, ['http://', 'https://'])) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->route('admin.kos.index')
            ->with('success', 'Informasi kos dan tipe kamarnya berhasil dihapus.');
    }

    /**
     * Validasi input form. Mengembalikan [data kos, daftar tipe kamar].
     */
    private function validasiData(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'area' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'in:Putri,Putra,Campur'],
            'kontak_pemilik' => ['required', 'string', 'max:30'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'fasilitas_umum' => ['nullable', 'string', 'max:1000'],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
            'tipe_kamar' => ['required', 'array', 'min:1'],
            'tipe_kamar.*.nama_tipe' => ['required', 'string', 'max:100'],
            'tipe_kamar.*.jumlah_kamar' => ['required', 'integer', 'min:1', 'max:999'],
            'tipe_kamar.*.harga_per_bulan' => ['required', 'integer', 'min:1'],
            'tipe_kamar.*.fasilitas' => ['nullable', 'string', 'max:1000'],
        ], $this->pesanValidasi(), $this->namaAtribut());

        $tipeKamar = $data['tipe_kamar'];
        unset($data['tipe_kamar']);

        // "Dapur, Wi-Fi, Parkir" menjadi ['Dapur', 'Wi-Fi', 'Parkir']
        $data['fasilitas_umum'] = $this->pecahDaftar($data['fasilitas_umum'] ?? '');

        return [$data, $tipeKamar];
    }

    // Ubah teks fasilitas tiap tipe kamar menjadi array
    private function siapkanTipeKamar(array $tipeKamar): array
    {
        return collect($tipeKamar)->map(function ($tipe) {
            $tipe['fasilitas'] = $this->pecahDaftar($tipe['fasilitas'] ?? '');

            return $tipe;
        })->values()->all();
    }

    // Memecah teks berkoma menjadi array yang bersih
    private function pecahDaftar(string $teks): array
    {
        return collect(explode(',', $teks))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    // Pesan error berbahasa Indonesia
    private function pesanValidasi(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'in' => ':attribute tidak valid.',
            'integer' => ':attribute harus berupa angka bulat.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG, PNG, atau WEBP.',
            'array' => ':attribute tidak valid.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file' => ':attribute maksimal :max KB.',
            'max.numeric' => ':attribute maksimal :max.',
            'min.numeric' => ':attribute minimal :min.',
            'min.array' => 'Minimal harus ada :min tipe kamar.',
            'uploaded' => ':attribute gagal diunggah. Periksa ukuran file.',
        ];
    }

    // Nama kolom yang ramah dibaca
    private function namaAtribut(): array
    {
        return [
            'nama' => 'Nama kos',
            'area' => 'Area',
            'alamat' => 'Alamat',
            'jenis' => 'Jenis kos',
            'kontak_pemilik' => 'Kontak pemilik',
            'foto' => 'Foto kos',
            'fasilitas_umum' => 'Fasilitas umum',
            'deskripsi' => 'Deskripsi',
            'tipe_kamar' => 'Tipe kamar',
            'tipe_kamar.*.nama_tipe' => 'Nama tipe kamar',
            'tipe_kamar.*.jumlah_kamar' => 'Jumlah kamar',
            'tipe_kamar.*.harga_per_bulan' => 'Harga per bulan',
            'tipe_kamar.*.fasilitas' => 'Fasilitas kamar',
        ];
    }
}
