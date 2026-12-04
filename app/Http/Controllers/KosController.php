<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class KosController extends Controller
{
    // Beranda: daftar kos + pencarian + filter area
    public function index(Request $request)
    {
        // Hanya kos yang berstatus tayang (diterbitkan = true)
        $query = Kos::query()->with('tipeKamar')->where('diterbitkan', true);

        if ($request->filled('cari')) {
            $kataKunci = $request->string('cari')->toString();

            $query->where(function ($builder) use ($kataKunci) {
                $builder->where('nama', 'like', "%{$kataKunci}%")
                    ->orWhere('area', 'like', "%{$kataKunci}%")
                    ->orWhere('alamat', 'like', "%{$kataKunci}%");
            });
        }

        if ($request->filled('area')) {
            $query->where('area', $request->string('area')->toString());
        }

        // withQueryString: tautan halaman berikutnya tetap membawa kata kunci dan area
        $kos = $query->latest()->paginate(9)->withQueryString();

        // Isi pilihan dropdown area
        $daftarArea = Kos::query()
            ->where('diterbitkan', true)
            ->distinct()
            ->orderBy('area')
            ->pluck('area');

        return view('kos.index', compact('kos', 'daftarArea'));
    }

    // Detail satu kos berdasarkan slug
    public function show(string $slug)
    {
        $kos = Kos::query()
            ->with('tipeKamar')
            ->where('diterbitkan', true)
            ->where('slug', $slug)
            ->firstOrFail(); // slug tidak ada atau kos disembunyikan: tampil 404

        return view('kos.show', compact('kos'));
    }
}
