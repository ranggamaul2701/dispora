@extends('admin.layout')
@section('title', $item ? 'Edit Hotel' : 'Tambah Hotel')
@section('content')
@include('admin.partials.head', [
    'icon' => 'bi-building-fill',
    'bg' => 'linear-gradient(135deg,#0277BD,#039BE5)',
    'judul' => $item ? 'Edit Hotel' : 'Tambah Hotel Baru',
    'sub' => $item ? 'Perbarui informasi dan foto hotel' : 'Tambahkan data hotel resmi ke website',
    'kembali' => route('admin.hotel.index'),
])

<form method="POST" enctype="multipart/form-data" action="{{ $item ? route('admin.hotel.update', $item) : route('admin.hotel.store') }}">
    @csrf @if($item) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="dcard mb-4">
                <div class="dcard-h"><div class="dcard-t"><span class="ic"><i class="bi bi-card-checklist"></i></span> Informasi Hotel</div></div>
                <div class="dcard-b"><div class="row g-3">
                    <div class="col-md-8"><label class="f-label">Nama Hotel *</label><input class="f-input @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama', $item?->nama) }}" required></div>
                    <div class="col-md-4"><label class="f-label">Kelas Bintang *</label>
                        <select class="f-input" name="bintang" required>
                            @foreach([5, 4, 3, 2, 1] as $b)
                                <option value="{{ $b }}" @selected((int) old('bintang', $item?->bintang ?? 3) === $b)>Bintang {{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6"><label class="f-label">Area / Kawasan</label><input class="f-input" name="area" value="{{ old('area', $item?->area) }}" placeholder="Pusat Kota / Tepian Mahakam"></div>
                    <div class="col-md-6"><label class="f-label">Kontak / Telepon</label><input class="f-input" name="kontak" value="{{ old('kontak', $item?->kontak) }}" placeholder="0541-xxxxxx / 08xx-xxxx-xxxx"></div>
                    <div class="col-12"><label class="f-label">Alamat Lengkap *</label><textarea class="f-input" rows="2" name="alamat" required>{{ old('alamat', $item?->alamat) }}</textarea></div>
                    <div class="col-12"><label class="f-label">Deskripsi Hotel</label><textarea class="f-input" rows="4" name="deskripsi" placeholder="Deskripsi singkat keunggulan lokasi & fasilitas hotel...">{{ old('deskripsi', $item?->deskripsi) }}</textarea></div>
                    <div class="col-12"><label class="f-label">Fasilitas</label><input class="f-input" name="fasilitas" value="{{ old('fasilitas', is_array($item?->fasilitas) ? implode(', ', $item->fasilitas) : '') }}" placeholder="WiFi Cepat, Kolam Renang, Sarapan, Parkir Gratis"><div class="f-hint">Pisahkan setiap fasilitas dengan tanda koma.</div></div>
                    <div class="col-12"><label class="f-label">Destinasi Terdekat (Opsional)</label><input class="f-input" name="destinasi_terdekat" value="{{ old('destinasi_terdekat', $item?->destinasi_terdekat) }}" placeholder="Tepian Mahakam (1,1 km) • Citra Niaga (0,9 km)"></div>
                    <div class="col-12"><label class="f-label">Link Langsung Traveloka (Opsional)</label><input type="url" class="f-input" name="traveloka_url" value="{{ old('traveloka_url', $item?->traveloka_url) }}" placeholder="https://www.traveloka.com/id-id/hotel/indonesia/..."><div class="f-hint">Jika diisi, tombol Traveloka akan langsung membuka halaman hotel ini di Traveloka.</div></div>
                </div></div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dcard mb-4">
                <div class="dcard-h"><div class="dcard-t"><span class="ic"><i class="bi bi-image"></i></span> Foto Hotel</div></div>
                <div class="dcard-b">
                    <div style="position:relative;border-radius:11px;overflow:hidden;border:2px solid var(--sky);background:#EBF3FC;margin-bottom:12px;min-height:160px;display:flex;align-items:center;justify-content:center">
                        <img class="img-prev" id="prev"
                             src="{{ $item?->gambar ? media_url($item->gambar, 'hotel') : '' }}"
                             alt="Foto Hotel"
                             style="margin-bottom:0;border:none;background:transparent;width:100%;height:185px;object-fit:cover;{{ $item?->gambar ? 'display:block' : 'display:none' }}"
                             onerror="this.style.display='none';document.getElementById('no-prev-placeholder').style.display='flex'">
                        <div id="no-prev-placeholder" style="{{ $item?->gambar ? 'display:none;' : 'display:flex;' }}flex-direction:column;align-items:center;justify-content:center;padding:30px 15px;color:var(--text-soft)">
                            <i class="bi bi-building" style="font-size:2.5rem;color:#90CAF9;display:block;margin-bottom:6px"></i>
                            <span style="font-size:.85rem;font-weight:600">Belum ada foto hotel</span>
                        </div>
                    </div>
                    <label class="f-label mb-1">Upload / Ganti Foto Hotel</label>
                    <input type="file" class="f-input" name="foto" accept=".jpg,.jpeg,.png,.webp" onchange="prevImg(this)">
                    <div class="f-hint">Format JPG / PNG / WebP, maks 5 MB.</div>
                </div>
            </div>

            <div class="dcard mb-4">
                <div class="dcard-h"><div class="dcard-t"><span class="ic"><i class="bi bi-cash-coin"></i></span> Tarif & Kapasitas</div></div>
                <div class="dcard-b d-flex flex-column gap-3">
                    <div><label class="f-label">Tarif Estimasi / Malam (Rp) *</label><input type="number" min="0" step="1000" class="f-input" name="harga" value="{{ old('harga', $item?->harga ?? 400000) }}" required><div class="f-hint">Digunakan pada Kalkulator Biaya & Itinerary.</div></div>
                    <div><label class="f-label">Label Harga (Opsional)</label><input class="f-input" name="harga_label" value="{{ old('harga_label', $item?->harga_label) }}" placeholder="Otomatis: Mulai Rp 400.000 / malam"></div>
                    <div><label class="f-label">Jumlah Kamar (Opsional)</label><input type="number" min="0" class="f-input" name="kamar" value="{{ old('kamar', $item?->kamar) }}" placeholder="Contoh: 120"></div>
                    <label class="switch-box">
                        <input type="hidden" name="is_published" value="0">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item?->is_published ?? true))>
                        <div><div style="font-weight:700;color:var(--primary);font-size:.88rem">Tampilkan di website</div><small style="color:var(--text-soft)">Nonaktifkan untuk menyembunyikan</small></div>
                    </label>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button class="btn-d btn-blue justify-content-center" style="padding:13px" type="submit"><i class="bi bi-check-circle-fill"></i> {{ $item ? 'Simpan Perubahan' : 'Tambah Hotel' }}</button>
                <a href="{{ route('admin.hotel.index') }}" class="btn-d btn-light-d justify-content-center"><i class="bi bi-x-circle"></i> Batal</a>
            </div>
        </div>
    </div>
</form>
@endsection
@push('scripts')
<script>
function prevImg(i){
    if(i.files && i.files[0]){
        var r = new FileReader();
        r.onload = function(e){
            var prev = document.getElementById('prev');
            prev.src = e.target.result;
            prev.style.display = 'block';
            var ph = document.getElementById('no-prev-placeholder');
            if(ph) ph.style.display = 'none';
        };
        r.readAsDataURL(i.files[0]);
    }
}
</script>
@endpush
