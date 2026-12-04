@extends('layouts.app')

@section('title', 'Kelola Kos — KosJogja')

@section('content')
<section class="page">
    <div class="section-head">
        <div>
            <div class="eyebrow">DASHBOARD ADMIN</div>
            <h1 class="page-title">Kelola informasi kos</h1>
        </div>
        <a class="btn" href="{{ route('admin.kos.create') }}">+ Tambah kos</a>
    </div>

    @if (session('success'))
        <p class="alert alert-success" role="status">{{ session('success') }}</p>
    @endif

    @php
        $maksKosArea = max(1, (int) $statistikArea->max('total'));
        $jumlahSemuaJenis = max(1, (int) $statistikJenis->sum());
        $warnaJenis = ['Putri' => '#8b7be8', 'Putra' => '#43a98e', 'Campur' => '#f0a65a'];
        $awalDonat = 0;
        $potonganDonat = [];

        foreach ($statistikJenis as $jenis => $total) {
            $akhirDonat = $awalDonat + ($total / $jumlahSemuaJenis) * 100;
            if ($total > 0) {
                $potonganDonat[] = $warnaJenis[$jenis] . ' ' . $awalDonat . '% ' . $akhirDonat . '%';
            }
            $awalDonat = $akhirDonat;
        }

        $latarDonat = $potonganDonat ? implode(', ', $potonganDonat) : '#e8f1fb';
    @endphp

    <div class="admin-charts">
        <section class="admin-chart-card" aria-labelledby="chart-area-title" style="--chart-accent:#5b83dc">
            <div class="chart-heading">
                <div>
                    <h2 id="chart-area-title">Sebaran kos per area</h2>
                    <p>Jumlah listing di setiap wilayah</p>
                </div>
                <span class="chart-total-pill">{{ $statistikArea->sum('total') }} kos</span>
            </div>

            @if ($statistikArea->isNotEmpty())
                <div class="area-chart" role="img" aria-label="Grafik jumlah kos per area">
                    @foreach ($statistikArea as $statistik)
                        <div class="area-column" title="{{ $statistik->area }}: {{ $statistik->total }} kos">
                            <strong>{{ $statistik->total }}</strong>
                            <div class="area-bar-track">
                                <span class="area-bar" style="height: {{ max(10, ($statistik->total / $maksKosArea) * 100) }}%"></span>
                            </div>
                            <span class="area-name">{{ $statistik->area }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="muted">Belum ada data kos.</p>
            @endif
        </section>

        <section class="admin-chart-card" aria-labelledby="chart-jenis-title" style="--chart-accent:#43a98e">
            <div class="chart-heading">
                <div>
                    <h2 id="chart-jenis-title">Komposisi jenis kos</h2>
                    <p>Perbandingan kos Putri, Putra, dan Campur</p>
                </div>
                <span class="chart-total-pill">{{ $statistikJenis->sum() }} kos</span>
            </div>

            <div class="type-chart-content">
                <div class="type-donut" role="img" aria-label="Grafik komposisi jenis kos"
                     style="background: conic-gradient({{ $latarDonat }})">
                    <div class="type-donut-center">
                        <strong>{{ $statistikJenis->sum() }}</strong>
                        <span>total kos</span>
                    </div>
                </div>

                <div class="type-legend">
                    @foreach ($statistikJenis as $jenis => $total)
                        <div class="type-legend-row">
                            <span class="legend-label"><i style="background: {{ $warnaJenis[$jenis] }}"></i>{{ $jenis }}</span>
                            <strong>{{ $total }} <small>({{ round(($total / $jumlahSemuaJenis) * 100) }}%)</small></strong>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama kos</th>
                    <th>Area</th>
                    <th>Tipe kamar</th>
                    <th>Harga mulai</th>
                    <th>Kontak</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kos as $item)
                    <tr>
                        <td><strong>{{ $item->nama }}</strong></td>
                        <td>{{ $item->area }}</td>
                        <td>{{ $item->tipeKamar->count() }}</td>
                        <td>Rp{{ number_format($item->tipeKamar->min('harga_per_bulan') ?? 0, 0, ',', '.') }}</td>
                        <td>{{ $item->kontak_pemilik }}</td>
                        <td>
                            @if ($item->diterbitkan)
                                <span class="badge badge-ok">Tayang</span>
                            @else
                                <span class="badge badge-draft">Draft</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                @if ($item->diterbitkan)
                                    <a class="btn btn-soft btn-sm" href="{{ route('kos.show', $item->slug) }}"
                                       target="_blank" rel="noopener">Lihat</a>
                                @endif

                                <a class="btn btn-soft btn-sm" href="{{ route('admin.kos.edit', $item) }}">Edit</a>

                                <form class="inline-form" method="POST"
                                      action="{{ route('admin.kos.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus kos ini beserta semua tipe kamarnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-row">Belum ada data kos. Klik "Tambah kos" untuk memulai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($kos->hasPages())
        <nav class="pager-admin" aria-label="Halaman tabel kos">
            @if ($kos->previousPageUrl())
                <a class="btn btn-soft btn-sm" href="{{ $kos->previousPageUrl() }}">← Sebelumnya</a>
            @endif

            <span class="muted">Halaman {{ $kos->currentPage() }} dari {{ $kos->lastPage() }}</span>

            @if ($kos->nextPageUrl())
                <a class="btn btn-soft btn-sm" href="{{ $kos->nextPageUrl() }}">Berikutnya →</a>
            @endif
        </nav>
    @endif
</section>
@endsection
