<section class="tier-card">
    <div class="tier-top">
        <strong>Tipe kamar <span class="tier-number">{{ is_numeric($i) ? $i + 1 : '' }}</span></strong>
        <button type="button" class="btn btn-danger btn-sm remove">Hapus tipe</button>
    </div>

    <div class="form-grid">
        <div class="field">
            <label>Nama tipe *</label>
            <input name="tipe_kamar[{{ $i }}][nama_tipe]" maxlength="100" required
                   placeholder="Contoh: Kelas 1 VIP" value="{{ $tipe['nama_tipe'] ?? '' }}">
        </div>

        <div class="field">
            <label>Jumlah kamar *</label>
            <input name="tipe_kamar[{{ $i }}][jumlah_kamar]" type="number" min="1" max="999" required
                   value="{{ $tipe['jumlah_kamar'] ?? 1 }}">
        </div>

        <div class="field">
            <label>Harga / bulan (Rp) *</label>
            <input name="tipe_kamar[{{ $i }}][harga_per_bulan]" type="number" min="1" required
                   placeholder="1500000" value="{{ $tipe['harga_per_bulan'] ?? '' }}">
        </div>

        <div class="field">
            <label>Fasilitas kamar (pisahkan dengan koma)</label>
            <input name="tipe_kamar[{{ $i }}][fasilitas]" maxlength="1000"
                   placeholder="Tempat tidur, AC, Wi-Fi" value="{{ $tipe['fasilitas'] ?? '' }}">
        </div>
    </div>
</section>