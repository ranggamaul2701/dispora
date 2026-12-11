@extends('layouts.app')
@section('title','Statistik & Direktori Pariwisata')
@section('content')
<div class="page-hero">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2" style="border-radius:20px;padding:5px 12px;font-size:.75rem">DATA RESMI DISPORAPAR</span>
        <h1 class="text-white fw-bold">Statistik & Direktori Pariwisata</h1>
        <p class="text-white-50 mb-0">Data resmi kunjungan wisatawan, destinasi, akomodasi, ekonomi kreatif, dan kelembagaan pariwisata Kota Samarinda.</p>
    </div>
</div>
<div class="container py-5">
    <div class="alert alert-primary d-flex align-items-center justify-content-between flex-wrap gap-2" style="border-radius:14px;font-size:.86rem">
        <div>
            <i class="bi bi-patch-check-fill me-1"></i>
            Sumber data: <strong>Rekapitulasi Kepariwisataan Disporapar Kota Samarinda</strong> (Wisatawan Nusantara: {{ number_format($totalWisnus, 0, ',', '.') }} • Mancanegara: {{ number_format($totalWisman, 0, ',', '.') }}).
        </div>
        <span class="badge bg-primary" style="border-radius:20px">PDRB 2023: Rp 6,14 Miliar • 2024: Rp 4,09 Miliar</span>
    </div>

    <div class="row g-4 mb-4">
        @foreach([
            ['bi-graph-up-arrow', number_format($totalKunjungan, 0, ',', '.'), 'Kunjungan Wisatawan (Jan–Okt)', '#1565C0'],
            ['bi-geo-alt-fill', $totalDestinasi, 'Destinasi Wisata Aktif', '#2E7D32'],
            ['bi-building-fill', $totalHotel, 'Hotel Berbintang Resmi', '#E65100'],
            ['bi-palette-fill', '374', 'Pelaku Ekonomi Kreatif', '#6A1B9A'],
        ] as $i => $k)
        <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $i * 60 }}">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:46px;height:46px;background:{{ $k[3] }}18;color:{{ $k[3] }}"><i class="bi {{ $k[0] }} fs-4"></i></div>
                    <span class="badge" style="background:{{ $k[3] }}18;color:{{ $k[3] }};border-radius:20px;font-size:.7rem">Resmi</span>
                </div>
                <div class="fw-bold fs-3" style="color:{{ $k[3] }}">{{ $k[1] }}</div>
                <div class="text-muted small">{{ $k[2] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-0"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Tren Kunjungan Wisatawan Bulanan</h5>
                        <small class="text-muted">Total akumulasi destinasi wisata Kota Samarinda (Wisnus & Wisman)</small>
                    </div>
                    <span class="badge bg-light text-primary border" style="border-radius:20px">Puncak: Juli ({{ number_format($kunjunganBulanan['Jul'], 0, ',', '.') }})</span>
                </div>
                @php $mx = max($kunjunganBulanan); @endphp
                <div class="d-flex align-items-end gap-2 mt-2" style="height:230px">
                    @foreach($kunjunganBulanan as $b => $v)
                    @php $pct = $mx > 0 ? max(8, round(($v / $mx) * 100)) : 8; @endphp
                    <div class="flex-fill text-center d-flex flex-column justify-content-end h-100" title="{{ $b }}: {{ number_format($v, 0, ',', '.') }} wisatawan">
                        <div class="text-muted" style="font-size:.66rem;font-weight:600;margin-bottom:4px">{{ $v >= 1000 ? number_format($v / 1000, 1, ',', '.') . 'rb' : $v }}</div>
                        <div class="rounded-top mx-auto" style="width:72%;height:{{ $pct }}%;background:linear-gradient(180deg,var(--biru-muda),var(--biru));transition:height .4s ease"></div>
                        <div class="small fw-semibold mt-2" style="font-size:.75rem">{{ $b }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-4 h-100">
                <h5 class="fw-bold mb-3"><i class="bi bi-trophy me-2 text-warning"></i>Destinasi Populer</h5>
                @foreach($top as $i => $d)
                <div class="d-flex align-items-center gap-3 {{ !$loop->last ? 'mb-3 pb-2 border-bottom' : '' }}">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0" style="width:32px;height:32px;background:var(--biru);font-size:.82rem">{{ $i + 1 }}</div>
                    <div class="flex-grow-1 min-w-0">
                        <a href="{{ route('destinasi.show', $d->slug) }}" class="fw-semibold text-dark text-decoration-none d-block text-truncate" style="font-size:.86rem">{{ $d->nama }}</a>
                        <small class="text-muted">{{ $d->kategori }} • <i class="bi bi-star-fill text-warning"></i> {{ $d->rating }}</small>
                    </div>
                    <span class="badge bg-light text-primary border" style="font-size:.72rem">{{ $d->ulasan }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-0"><i class="bi bi-journal-text me-2 text-primary"></i>Direktori Kepariwisataan Kota Samarinda</h5>
                <small class="text-muted">Data terpadu Desa Wisata, Pokdarwis, Biro Perjalanan Wisata, SPA, Ekonomi Kreatif & HKI.</small>
            </div>
            <a href="{{ route('layanan.hotel') }}" class="btn btn-sm btn-outline-primary" style="border-radius:20px"><i class="bi bi-building me-1"></i>Lihat 25 Hotel Resmi</a>
        </div>

        <ul class="nav nav-pills gap-2 mb-4" id="dirTab" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-desa" type="button">Desa Wisata ({{ count($desaWisata) }})</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-pokdarwis" type="button">Pokdarwis ({{ count($pokdarwis) }})</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-travel" type="button">Usaha Travel ({{ count($travelList) }})</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-spa" type="button">SPA & Refleksi ({{ count($spaList) }})</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-ekraf" type="button">Ekraf & HKI</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-asosiasi" type="button">Asosiasi & PDRB</button></li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="tab-desa">
                <div class="row g-3">
                    @foreach($desaWisata as $dw)
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 h-100">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <strong class="text-primary">{{ $dw['nama'] }}</strong>
                                <span class="badge bg-success-subtle text-success" style="border-radius:20px">{{ $dw['kategori'] }}</span>
                            </div>
                            <p class="small text-muted mb-2">{{ $dw['daya_tarik'] }}</p>
                            <div class="small text-secondary"><i class="bi bi-geo-alt me-1"></i>{{ $dw['alamat'] }}</div>
                            <div class="small text-secondary mt-1"><i class="bi bi-telephone me-1"></i>{{ $dw['kontak'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="tab-pane fade" id="tab-pokdarwis">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light"><tr><th>No</th><th>Nama Pokdarwis</th><th>Ketua</th><th>Alamat</th><th>Kontak</th></tr></thead>
                        <tbody>
                            @foreach($pokdarwis as $i => $pk)
                            <tr><td>{{ $i + 1 }}</td><td class="fw-semibold">{{ $pk['nama'] }}</td><td>{{ $pk['ketua'] }}</td><td>{{ $pk['alamat'] }}</td><td>{{ $pk['kontak'] }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-travel">
                <div class="table-responsive" style="max-height:380px;overflow-y:auto">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light sticky-top"><tr><th>No</th><th>Nama Usaha Travel</th><th>Jenis</th><th>Alamat</th></tr></thead>
                        <tbody>
                            @foreach($travelList as $i => $tr)
                            <tr><td>{{ $i + 1 }}</td><td class="fw-semibold">{{ $tr['nama'] }}</td><td><span class="badge bg-primary-subtle text-primary">{{ $tr['jenis'] }}</span></td><td>{{ $tr['alamat'] }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-spa">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light"><tr><th>No</th><th>Nama Usaha SPA</th><th>Pemilik / Penanggung Jawab</th><th>Alamat</th></tr></thead>
                        <tbody>
                            @foreach($spaList as $i => $sp)
                            <tr><td>{{ $i + 1 }}</td><td class="fw-semibold">{{ $sp['nama'] }}</td><td>{{ $sp['pemilik'] }}</td><td>{{ $sp['alamat'] }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-ekraf">
                <div class="row g-4">
                    <div class="col-md-7">
                        <h6 class="fw-bold mb-3">Sebaran Pelaku Ekonomi Kreatif (Total 374 Usaha)</h6>
                        @foreach($ekrafSubsektor as $ek)
                        @php $w = round(($ek['jumlah'] / 374) * 100); @endphp
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small mb-1"><span>{{ $ek['nama'] }}</span><strong>{{ $ek['jumlah'] }}</strong></div>
                            <div class="progress" style="height:8px"><div class="progress-bar bg-primary" style="width:{{ max(4, $w) }}%"></div></div>
                        </div>
                        @endforeach
                    </div>
                    <div class="col-md-5">
                        <h6 class="fw-bold mb-3">Sertifikat Hak Kekayaan Intelektual (HKI)</h6>
                        <div class="p-3 border rounded-3 mb-3">
                            <div class="fs-4 fw-bold text-primary">39 Sertifikat Merek</div>
                            <div class="small text-muted">Pelaku UMKM & ekonomi kreatif Samarinda yang telah terdaftar HKI Merek.</div>
                        </div>
                        <div class="p-3 border rounded-3">
                            <div class="fs-4 fw-bold text-success">32 Sertifikat Hak Cipta</div>
                            <div class="small text-muted">Karya seni tari, musik, kriya, dan produk kreatif bersertifikat Hak Cipta.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-asosiasi">
                <div class="row g-3">
                    @foreach($asosiasiList as $as)
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 h-100">
                            <span class="badge bg-info-subtle text-info mb-2">Asosiasi Resmi</span>
                            <h6 class="fw-bold mb-1">{{ $as['nama'] }}</h6>
                            <div class="small text-muted">Ketua: {{ $as['ketua'] }}</div>
                            <div class="small text-secondary mt-1">SK: {{ $as['sk'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
