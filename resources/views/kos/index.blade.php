@extends('layouts.app')

@section('title', 'Cari Kos di Yogyakarta — KosJogja')

@section('content')
<section class="hero">
    <div class="eyebrow">DIREKTORI KOS YOGYAKARTA</div>
    <h1>Temukan kos yang terasa <em>seperti rumah.</em></h1>
    <p>Jelajahi kos di area Yogyakarta, bandingkan tipe kamar dan fasilitas, lalu hubungi pemiliknya langsung.</p>

    <form class="search" method="GET" action="{{ route('kos.index') }}">
        <div class="search-field">
            <label class="sr-only" for="cari">Cari nama kos atau area</label>
            <input id="cari" name="cari" type="search"
                   value="{{ request('cari') }}" placeholder="Cari nama kos atau area...">
        </div>

        <div class="search-select">
            <label class="sr-only" for="area">Pilih area</label>
            <select id="area" name="area">
                <option value="">Semua area</option>
                @foreach ($daftarArea as $area)
                    <option value="{{ $area }}" @selected(request('area') === $area)>{{ $area }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn">Cari kos →</button>
    </form>
</section>

<section>
    <div class="section-head">
        <div>
            <div class="eyebrow">PILIHAN UNTUKMU</div>
            <h2>Kos pilihan di Jogja</h2>
        </div>
        <span class="muted">{{ $kos->total() }} tempat ditemukan</span>
    </div>

    <div class="grid">
        @forelse ($kos as $item)
            @php
                // Harga mulai = harga terendah dari semua tipe kamar
                $hargaMulai = $item->tipeKamar->min('harga_per_bulan');
                $fasilitas = array_slice($item->fasilitas_umum ?? [], 0, 3);
                $fotoKartu = $item->foto_url
                    ?? asset('storage/tipe-kamar/' . \App\Support\KosPhotoDefaults::coverFor($item->tipeKamar->first()));
            @endphp

            <article class="card">
                <a class="card-photo" href="{{ route('kos.show', $item->slug) }}" tabindex="-1" aria-hidden="true">
                    <img src="{{ $fotoKartu }}" alt="">
                </a>

                <div class="card-body">
                    <div class="tag">Kos {{ $item->jenis }} · {{ $item->area }}</div>
                    <h3 class="card-title">
                        <a href="{{ route('kos.show', $item->slug) }}">{{ $item->nama }}</a>
                    </h3>

                    <div class="price">
                        @if ($hargaMulai)
                            Mulai Rp{{ number_format($hargaMulai, 0, ',', '.') }} <small>/ bulan</small>
                        @else
                            <small>Hubungi pemilik untuk harga</small>
                        @endif
                    </div>

                    <p class="addr">⌖ {{ $item->alamat }}</p>

                    <div class="pills">
                        @foreach ($fasilitas as $f)
                            <span>{{ $f }}</span>
                        @endforeach
                    </div>

                    <p class="muted room-type-count">{{ $item->tipeKamar->count() }} tipe kamar</p>
                </div>
            </article>
        @empty
            <div class="empty">
                <p><strong>Belum ada kos yang cocok.</strong></p>
                <p class="muted">Coba kata kunci lain atau pilih "Semua area".</p>
                <a class="btn btn-soft" href="{{ route('kos.index') }}">Lihat semua kos</a>
            </div>
        @endforelse
    </div>

    @if ($kos->hasPages())
        <nav class="pager" aria-label="Halaman daftar kos">
            @if ($kos->previousPageUrl())
                <a class="btn btn-soft" href="{{ $kos->previousPageUrl() }}">← Sebelumnya</a>
            @endif

            <span class="muted">Halaman {{ $kos->currentPage() }} dari {{ $kos->lastPage() }}</span>

            @if ($kos->nextPageUrl())
                <a class="btn btn-soft" href="{{ $kos->nextPageUrl() }}">Berikutnya →</a>
            @endif
        </nav>
    @endif
</section>
@endsection
