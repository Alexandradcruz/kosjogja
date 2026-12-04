@extends('layouts.app')

@section('title', $kos->nama . ' — KosJogja')

@section('content')
<article class="detail">
    <a class="link" href="{{ route('kos.index') }}">
        ← Kembali ke daftar kos
    </a>

    <div class="detail-photo">
        <img
            src="{{ $kos->foto_url ?? asset('storage/tipe-kamar/' . \App\Support\KosPhotoDefaults::coverFor($kos->tipeKamar->first())) }}"
            alt="Foto {{ $kos->nama }}"
        >
    </div>

    <div class="eyebrow detail-eyebrow">
        KOS {{ $kos->jenis }} · {{ $kos->area }}
    </div>

    <h1>{{ $kos->nama }}</h1>
    <p class="muted">⌖ {{ $kos->alamat }}</p>

    @if ($kos->deskripsi)
        <p class="desc">{{ $kos->deskripsi }}</p>
    @endif

    <h2>Pilihan tipe kamar</h2>

    <div class="room-types">
        @forelse ($kos->tipeKamar as $tipe)
            <section class="room">
                <div class="eyebrow">{{ $tipe->nama_tipe }}</div>
                <div class="room-count">{{ $tipe->jumlah_kamar }} kamar</div>

                <div class="price">
                    Rp{{ number_format($tipe->harga_per_bulan, 0, ',', '.') }}
                    <small>/ bulan</small>
                </div>

                <h3>Fasilitas kamar</h3>

                <div class="pills">
                    @forelse ($tipe->fasilitas ?? [] as $fasilitas)
                        <span>{{ $fasilitas }}</span>
                    @empty
                        <span>Informasi fasilitas belum tersedia.</span>
                    @endforelse
                </div>

                @php($galeriTipe = \App\Support\KosPhotoDefaults::galleryFor($tipe))

                @if ($galeriTipe)
                    <button
                        type="button"
                        class="btn btn-soft room-detail-button"
                        onclick="document.getElementById('detail-kamar-{{ $tipe->id }}').showModal()"
                    >
                        Lihat detail
                    </button>

                    <dialog id="detail-kamar-{{ $tipe->id }}" class="room-detail-dialog">
                        <div class="room-detail-dialog-header">
                            <h2>{{ $tipe->nama_tipe }}</h2>
                            <button
                                type="button"
                                class="room-detail-close"
                                aria-label="Tutup galeri"
                                onclick="this.closest('dialog').close()"
                            >
                                &times;
                            </button>
                        </div>

                        <div class="room-photo-gallery">
                            @foreach ($galeriTipe as $fotoKamar)
                                <img
                                    class="room-detail-photo"
                                    src="{{ asset('storage/tipe-kamar/' . $fotoKamar['file']) }}"
                                    alt="{{ $fotoKamar['alt'] }}"
                                >
                            @endforeach
                        </div>
                    </dialog>
                @endif
            </section>
        @empty
            <p class="muted">Informasi tipe kamar belum tersedia.</p>
        @endforelse
    </div>

    <h2>Fasilitas umum kos</h2>

    <div class="pills">
        @forelse ($kos->fasilitas_umum ?? [] as $fasilitas)
            <span>{{ $fasilitas }}</span>
        @empty
            <span>Belum ada informasi fasilitas umum.</span>
        @endforelse
    </div>

    <h2>Kontak pemilik</h2>

    <div class="contact-row">
        <a
            class="btn btn-soft"
            href="tel:{{ preg_replace('/[^0-9+]/', '', $kos->kontak_pemilik) }}"
        >
            {{ $kos->kontak_pemilik }}
        </a>
    </div>
</article>
@endsection
