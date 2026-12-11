@extends('layouts.app')
@section('title', 'Hotel & Penginapan di Samarinda')

@section('content')
@include('partials.page-banner', [
    'title' => 'Hotel & Penginapan Samarinda',
    'bg' => 'hero-bg-1.jpg',
    'badge' => 'Akomodasi Wisata',
    'sub' => 'Temukan hotel nyaman di Kota Samarinda lengkap dengan foto, fasilitas, estimasi tarif, dan tautan pemesanan langsung ke Traveloka.',
    'crumbs' => [['Layanan'], ['Hotel & Penginapan']],
])

<section class="section-pad bg-soft">
    <div class="container">
        <div class="row g-3 mb-4 align-items-center" data-aos="fade-up">
            <div class="col-lg-5">
                <div class="search-bar">
                    <input id="hotelSearch" class="form-input" type="text" placeholder="Cari nama hotel atau area..." oninput="filterHotels()">
                    <button class="btn-accent" type="button" onclick="filterHotels()"><i class="bi bi-search"></i></button>
                </div>
            </div>
            <div class="col-lg-7 d-flex flex-wrap gap-2 align-items-center justify-content-lg-end">
                <button type="button" class="chip active" data-bintang="all" onclick="setBintangFilter('all', this)">Semua Hotel ({{ count($hotels) }})</button>
                @foreach($bintangList as $b)
                    <button type="button" class="chip" data-bintang="{{ $b }}" onclick="setBintangFilter('{{ $b }}', this)">
                        <i class="bi bi-star-fill text-warning me-1"></i> Bintang {{ $b }}
                    </button>
                @endforeach
                <a href="{{ route('kalkulator.index') }}" class="btn-accent"><i class="bi bi-calculator me-1"></i> Hitung Biaya</a>
            </div>
        </div>

        <div class="row g-4" id="hotelGrid">
            @foreach($hotels as $i => $h)
                <div class="col-lg-4 col-md-6 hotel-card-wrap"
                     data-bintang="{{ $h['bintang'] }}"
                     data-search="{{ strtolower($h['nama'] . ' ' . $h['area'] . ' ' . $h['alamat'] . ' ' . ($h['destinasi_terdekat'] ?? '')) }}"
                     data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 60 }}">
                    <div class="dest-card h-100 d-flex flex-column">
                        <div class="dest-card-thumb">
                            <img src="{{ media_url($h->gambar ?? $h['gambar'] ?? null, 'hotel') }}" alt="{{ $h['nama'] }}" loading="lazy" onerror="this.src='{{ asset('images/hero/hero-bg-1.jpg') }}'">
                            <span class="dest-badge">{{ $h['area'] }}</span>
                            <span class="rating-badge"><i class="bi bi-star-fill text-warning me-1"></i>Bintang {{ $h['bintang'] }}</span>
                        </div>
                        <div class="card-body-x d-flex flex-column flex-fill">
                            <h5>{{ $h['nama'] }}</h5>
                            <p style="font-size:.86rem">{{ $h['deskripsi'] }}</p>

                            <div class="meta-line"><span><i class="bi bi-cash-coin text-success"></i> <strong>{{ $h['harga_label'] }}</strong></span></div>
                            <div class="meta-line"><span><i class="bi bi-geo-alt text-danger"></i> {{ $h['alamat'] }}</span></div>
                            @if(!empty($h['kontak']) && $h['kontak'] !== '-')
                                <div class="meta-line"><span><i class="bi bi-telephone text-primary"></i> {{ $h['kontak'] }}@if(!empty($h['kamar'])) • {{ $h['kamar'] }} Kamar @endif</span></div>
                            @elseif(!empty($h['kamar']))
                                <div class="meta-line"><span><i class="bi bi-door-open text-primary"></i> {{ $h['kamar'] }} Kamar</span></div>
                            @endif
                            @if(!empty($h['destinasi_terdekat']))
                                <div class="meta-line"><span><i class="bi bi-signpost-2 text-primary"></i> {{ $h['destinasi_terdekat'] }}</span></div>
                            @endif

                            @if(!empty($h['fasilitas']))
                                <div class="d-flex flex-wrap gap-1 my-2">
                                    @foreach(array_slice($h['fasilitas'], 0, 4) as $f)
                                        <span class="pill gray py-0 px-2" style="font-size:.7rem">{{ $f }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-auto pt-2 d-flex gap-2">
                                <a target="_blank" rel="noopener"
                                   href="{{ method_exists($h, 'travelokaLink') ? $h->travelokaLink() : ($h['traveloka_url'] ?? 'https://www.traveloka.com/id-id/search?q=' . urlencode($h['nama'])) }}"
                                   class="btn-accent flex-fill justify-content-center" style="background:#0194F3;font-size:.82rem;padding:9px 12px">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Traveloka
                                </a>
                                <a href="{{ route('kalkulator.index', ['hotel' => $h['harga'], 'hotel_nama' => $h['nama']]) }}"
                                   class="btn-accent justify-content-center" style="background:var(--primary);font-size:.82rem;padding:9px 12px" title="Hitung estimasi menginap di hotel ini">
                                    <i class="bi bi-calculator"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="hotelEmpty" class="box text-center py-5 mt-4" style="display:none">
            <i class="bi bi-buildings" style="font-size:2.5rem;color:#90A4AE;display:block;margin-bottom:8px"></i>
            <h5 style="color:var(--primary)">Hotel tidak ditemukan</h5>
            <button type="button" class="btn-accent mt-2" onclick="resetHotelFilter()">Tampilkan Semua Hotel</button>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
var activeBintang = 'all';

function setBintangFilter(val, btn) {
    activeBintang = val;
    document.querySelectorAll('.chip[data-bintang]').forEach(function (c) { c.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    filterHotels();
}

function filterHotels() {
    var q = (document.getElementById('hotelSearch').value || '').toLowerCase().trim();
    var visible = 0;
    document.querySelectorAll('.hotel-card-wrap').forEach(function (card) {
        var matchBintang = (activeBintang === 'all') || (card.dataset.bintang === activeBintang);
        var matchQ = !q || (card.dataset.search || '').includes(q);
        var show = matchBintang && matchQ;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('hotelEmpty').style.display = visible === 0 ? 'block' : 'none';
}

function resetHotelFilter() {
    document.getElementById('hotelSearch').value = '';
    setBintangFilter('all', document.querySelector('.chip[data-bintang="all"]'));
}
</script>
@endpush
