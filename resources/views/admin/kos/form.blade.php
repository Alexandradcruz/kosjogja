@php
    $kos = $kos ?? null;

    // Data tipe kamar: input lama (jika validasi gagal) > data tersimpan > satu baris kosong
    $tipeTersimpan = $kos
        ? $kos->tipeKamar->map(fn ($tipe) => [
            'nama_tipe' => $tipe->nama_tipe,
            'jumlah_kamar' => $tipe->jumlah_kamar,
            'harga_per_bulan' => $tipe->harga_per_bulan,
            'fasilitas' => implode(', ', $tipe->fasilitas ?? []),
        ])->all()
        : [['nama_tipe' => '', 'jumlah_kamar' => 1, 'harga_per_bulan' => '', 'fasilitas' => '']];

    $daftarTipe = old('tipe_kamar', $tipeTersimpan);
    $indeksBerikut = count($daftarTipe) ? max(array_keys($daftarTipe)) + 1 : 0;

    $action = $kos ? route('admin.kos.update', $kos) : route('admin.kos.store');
@endphp

<section class="page">
    <div class="form-card">
        <a class="link" href="{{ route('admin.kos.index') }}">← Kembali ke daftar</a>

        <div class="eyebrow form-eyebrow">DATA KOS</div>
        <h1>{{ $kos ? 'Edit informasi kos' : 'Tambah informasi kos' }}</h1>

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                Periksa kembali isian berikut:
                <ul class="alert-list">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
            @csrf
            @if ($kos)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="field">
                    <label for="nama">Nama kos *</label>
                    <input id="nama" name="nama" maxlength="150" required
                           value="{{ old('nama', $kos?->nama) }}">
                </div>

                <div class="field">
                    <label for="area">Area *</label>
                    <input id="area" name="area" maxlength="100" required
                           placeholder="Contoh: Gejayan" value="{{ old('area', $kos?->area) }}">
                </div>

                <div class="field full">
                    <label for="alamat">Alamat lengkap *</label>
                    <input id="alamat" name="alamat" maxlength="255" required
                           placeholder="Jalan, kelurahan, kecamatan" value="{{ old('alamat', $kos?->alamat) }}">
                </div>

                <div class="field">
                    <label for="jenis">Jenis kos *</label>
                    @php $jenisTerpilih = old('jenis', $kos?->jenis ?? 'Putri'); @endphp
                    <select id="jenis" name="jenis">
                        @foreach (['Putri', 'Putra', 'Campur'] as $jenis)
                            <option value="{{ $jenis }}" @selected($jenisTerpilih === $jenis)>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="kontak_pemilik">Nomor kontak pemilik *</label>
                    <input id="kontak_pemilik" name="kontak_pemilik" type="tel" maxlength="30" required
                           placeholder="08xxxxxxxxxx" value="{{ old('kontak_pemilik', $kos?->kontak_pemilik) }}">
                </div>

                <div class="field full">
                    <label for="foto-input">Upload foto kos (opsional)</label>
                    <input id="foto-input" name="foto" type="file"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <p class="hint">JPG, PNG, atau WEBP. Maksimal 5 MB.
                        @if ($kos) Jika tidak memilih foto baru, foto lama tetap dipakai. @endif
                    </p>
                    <img id="foto-preview" class="foto-preview" alt="Pratinjau foto kos"
                         @if ($kos?->foto_url) src="{{ $kos->foto_url }}" @else hidden @endif>
                </div>

                <div class="field full">
                    <label for="fasilitas_umum">Fasilitas umum kos (pisahkan dengan koma)</label>
                    <input id="fasilitas_umum" name="fasilitas_umum" maxlength="1000"
                           placeholder="Dapur bersama, tempat jemuran, ruang tamu, parkir"
                           value="{{ old('fasilitas_umum', implode(', ', $kos?->fasilitas_umum ?? [])) }}">
                </div>

                <div class="field full">
                    <label for="deskripsi">Deskripsi kos</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="3000">{{ old('deskripsi', $kos?->deskripsi) }}</textarea>
                </div>
            </div>

            <div class="tier-heading">
                <div>
                    <h2>Tipe kamar dan fasilitas</h2>
                    <p class="muted tier-heading-description">Isi harga, jumlah kamar, dan fasilitas untuk tiap tipe.</p>
                </div>
                <button type="button" id="tambah-tipe" class="btn btn-soft btn-sm">+ Tambah tipe</button>
            </div>

            <div id="tiers">
                @foreach ($daftarTipe as $i => $tipe)
                    @include('admin.kos._tipe', ['i' => $i, 'tipe' => $tipe])
                @endforeach
            </div>

            {{-- Cetakan untuk tipe baru. Isinya tidak dikirim sebelum disalin oleh JavaScript. --}}
            <template id="tier-template">
                @include('admin.kos._tipe', ['i' => '__INDEX__', 'tipe' => []])
            </template>

            <label class="check">
                <input type="checkbox" name="diterbitkan" value="1"
                       @checked(old('diterbitkan', $kos?->diterbitkan ?? true))>
                Tampilkan kos ini di halaman publik
            </label>

            <button type="submit" class="btn">
                {{ $kos ? 'Simpan perubahan' : 'Simpan informasi kos' }} →
            </button>
        </form>
    </div>
</section>

<script>
(function () {
    const wadah = document.getElementById('tiers');
    const cetakan = document.getElementById('tier-template');
    let indeks = {{ $indeksBerikut }};

    // Nomor "Tipe kamar 1, 2, 3..." selalu berurutan
    function perbaruiNomor() {
        wadah.querySelectorAll('.tier-number').forEach(function (el, urutan) {
            el.textContent = urutan + 1;
        });
    }

    // Tambah tipe kamar
    document.getElementById('tambah-tipe').addEventListener('click', function () {
        const html = cetakan.innerHTML.replaceAll('__INDEX__', indeks++);
        wadah.insertAdjacentHTML('beforeend', html);
        perbaruiNomor();
    });

    // Hapus tipe kamar (minimal tersisa satu)
    wadah.addEventListener('click', function (event) {
        const tombol = event.target.closest('.remove');
        if (!tombol) {
            return;
        }

        if (wadah.querySelectorAll('.tier-card').length <= 1) {
            alert('Minimal harus ada satu tipe kamar.');
            return;
        }

        tombol.closest('.tier-card').remove();
        perbaruiNomor();
    });

    // Pratinjau foto yang dipilih
    const inputFoto = document.getElementById('foto-input');
    const pratinjau = document.getElementById('foto-preview');

    inputFoto.addEventListener('change', function (event) {
        const berkas = event.target.files[0];
        if (!berkas) {
            return;
        }

        pratinjau.src = URL.createObjectURL(berkas);
        pratinjau.hidden = false;
    });

    perbaruiNomor();
})();
</script>
