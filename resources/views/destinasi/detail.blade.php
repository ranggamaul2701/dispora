@extends('layouts.app')
@section('title', $item->nama)
@section('meta', \Illuminate\Support\Str::limit($item->deskripsi, 150))

@section('content')
@include('partials.page-banner', [
    'title' => $item->nama,
    'bgUrl' => media_url($item->gambar, 'destinasi'),
    'badge' => e($item->kategori),
    'extra' => '<div style="color:rgba(255,255,255,.9);font-size:.9rem;margin:4px 0 8px"><i class="bi bi-star-fill text-warning me-1"></i><strong>' . number_format($item->rating, 1) . '</strong> (' . number_format($item->ulasan) . ' ulasan) &nbsp;•&nbsp; <i class="bi bi-geo-alt"></i> ' . e(\Illuminate\Support\Str::limit($item->alamat, 65)) . '</div>',
    'crumbs' => [['Destinasi', route('destinasi.index')], [$item->nama]],
])

@php
    $mainFotoUrl = media_url($item->gambar, 'destinasi');
    $galleryItems = $foto ?? [];
@endphp

<section class="section-pad bg-soft">
<div class="container">
    <div class="row g-4 align-items-start">
        <div class="col-lg-8">

            {{-- 1. FOTO UTAMA DESTINASI (PERTAMA KELIHATAN) --}}
            <div class="box p-3 p-md-4 mb-4">
                <div class="position-relative overflow-hidden rounded-4" style="background:#e9f1fb">
                    <img src="{{ $mainFotoUrl }}"
                         alt="{{ $item->nama }}"
                         class="w-100 d-block"
                         style="height:430px;object-fit:cover;cursor:{{ count($galleryItems) ? 'pointer' : 'default' }}"
                         @if(count($galleryItems)) onclick="openLb(0)" @endif
                         onerror="this.src='{{ asset('images/no-image.png') }}'">
                    <div class="position-absolute top-0 start-0 m-3 d-flex gap-2 flex-wrap">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-2" style="border-radius:20px;font-size:.78rem">
                            <i class="bi bi-tag-fill me-1"></i>{{ $item->kategori }}
                        </span>
                    </div>
                    <div class="position-absolute bottom-0 end-0 m-3 d-flex gap-2">
                        @if(count($galleryItems))
                            <button type="button" onclick="openLb(0)" class="btn btn-light btn-sm fw-semibold shadow-sm" style="border-radius:20px;padding:6px 14px">
                                <i class="bi bi-arrows-fullscreen me-1"></i>Lihat Foto ({{ count($galleryItems) }})
                            </button>
                        @endif
                    </div>
                </div>

                @if(count($galleryItems) > 1)
                    <div class="row g-2 mt-2">
                        @foreach(array_slice($galleryItems, 0, 6) as $i => $f)
                            <div class="col-4 col-sm-2">
                                <div class="gallery-card rounded-3 overflow-hidden" style="height:72px;cursor:pointer" onclick="openLb({{ $i }})">
                                    <img src="{{ $f['url'] }}" alt="{{ $f['judul'] ?? $item->nama }}" class="w-100 h-100" style="object-fit:cover" loading="lazy" onerror="this.src='{{ asset('images/no-image.png') }}'">
                                    <div class="gallery-card-overlay"><span style="font-size:.7rem"><i class="bi bi-zoom-in"></i></span></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- 4 RINGKASAN INFO CEPAT --}}
                <div class="row g-2 g-md-3 mt-3 pt-3 border-top">
                    @foreach([
                        ['bi-ticket-perforated', 'Harga Tiket', $item->harga],
                        ['bi-clock', 'Jam Buka', $item->jam],
                        ['bi-stopwatch', 'Estimasi Waktu', $item->durasi],
                        ['bi-star-fill', 'Rating', number_format($item->rating, 1) . ' / 5'],
                    ] as $r)
                        <div class="col-6 col-md-3">
                            <div class="text-center h-100 rounded-3 p-3" style="background:var(--light-bg);border:1px solid var(--border)">
                                <i class="bi {{ $r[0] }}" style="font-size:1.3rem;color:var(--primary)"></i>
                                <div class="info-label mt-1" style="font-size:.72rem">{{ $r[1] }}</div>
                                <div style="font-weight:800;color:var(--primary);font-size:.84rem;line-height:1.3">{{ $r[2] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 2. TENTANG DESTINASI --}}
            <div class="box mb-4">
                <h4 class="box-title"><i class="bi bi-info-circle me-2"></i>Tentang Destinasi</h4>
                <p style="line-height:1.85;margin:0;color:#334155">{!! nl2br(e($item->deskripsi)) !!}</p>
            </div>

            {{-- 3. FASILITAS & TIPS --}}
            @if(!empty($item->fasilitas))
                <div class="box mb-4">
                    <h4 class="box-title"><i class="bi bi-check2-circle me-2"></i>Fasilitas Tersedia</h4>
                    <div class="row g-2">
                        @foreach($item->fasilitas as $f)
                            <div class="col-6 col-md-4">
                                <div style="display:flex;align-items:center;gap:9px;padding:10px 13px;background:var(--light-bg);border:1px solid var(--border);border-radius:10px;font-size:.86rem;font-weight:500">
                                    <i class="bi bi-check-circle-fill flex-shrink-0" style="color:var(--primary)"></i>
                                    <span>{{ $f }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($item->tips)
                <div class="mb-4" style="background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:var(--radius);padding:24px 26px">
                    <h5 style="color:#fff;font-weight:800;margin-bottom:8px"><i class="bi bi-lightbulb me-2 text-warning"></i>Tips Berkunjung</h5>
                    <p style="color:rgba(255,255,255,.92);line-height:1.75;margin:0;font-size:.94rem">{{ $item->tips }}</p>
                </div>
            @endif

            {{-- 4. GALERI FOTO LENGKAP (JIKA LEBIH DARI 1 FOTO) --}}
            @if(count($galleryItems) > 1)
                <div class="box mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h4 class="box-title mb-0"><i class="bi bi-images me-2"></i>Galeri Foto {{ $item->nama }}</h4>
                        @if($item->galeri_slug && empty($item->foto_tambahan))
                            <a href="{{ route('galeri.album', $item->galeri_slug) }}" class="btn-accent" style="padding:7px 16px;font-size:.82rem">Lihat Semua Album <i class="bi bi-arrow-right"></i></a>
                        @else
                            <span class="badge" style="background:var(--light-bg);color:var(--primary);font-weight:700;padding:6px 12px;border-radius:20px;font-size:.8rem">{{ count($galleryItems) }} Foto</span>
                        @endif
                    </div>
                    <div class="row g-2">
                        @foreach($galleryItems as $i => $f)
                            <div class="col-6 col-md-4">
                                <div class="gallery-card" onclick="openLb({{ $i }})">
                                    <img src="{{ $f['url'] }}" alt="{{ $f['judul'] ?? $item->nama }}" loading="lazy" onerror="this.src='{{ asset('images/no-image.png') }}'">
                                    <div class="gallery-card-overlay"><span><i class="bi bi-zoom-in me-1"></i> Perbesar</span></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- 6. PETA LOKASI & ALAMAT (DI BAGIAN PALING BAWAH) --}}
            <div class="box mb-0">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                    <div>
                        <h4 class="box-title mb-1"><i class="bi bi-geo-alt me-2"></i>Lokasi & Peta Wisata</h4>
                        <p class="mb-0 text-muted small"><i class="bi bi-pin-map-fill me-1 text-primary"></i>{{ $item->alamat }}</p>
                    </div>
                    <a class="btn-accent" style="padding:8px 16px;font-size:.83rem" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($item->nama . ' ' . $item->alamat) }}">
                        <i class="bi bi-cursor-fill me-1"></i> Buka Google Maps
                    </a>
                </div>
                <div class="rounded-3 overflow-hidden border">
                    <iframe src="{{ $item->mapsUrl() }}" width="100%" height="340" style="border:0;display:block" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

        </div>

        {{-- SIDEBAR KANAN --}}
        <div class="col-lg-4">
            <div class="box mb-4">
                <h5 class="box-title" style="font-size:.95rem">Bagikan Destinasi</h5>
                <div class="d-flex gap-2 flex-wrap">
                    @php $u = urlencode(url()->current()); $t = urlencode($item->nama); @endphp
                    <a target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ $u }}" class="btn-accent" style="background:#1877F2"><i class="bi bi-facebook"></i></a>
                    <a target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url={{ $u }}&text={{ $t }}" class="btn-accent" style="background:#111"><i class="bi bi-twitter-x"></i></a>
                    <a target="_blank" rel="noopener" href="https://wa.me/?text={{ $t }}%20{{ $u }}" class="btn-accent" style="background:#25D366"><i class="bi bi-whatsapp"></i></a>
                    <a target="_blank" rel="noopener" href="https://t.me/share/url?url={{ $u }}&text={{ $t }}" class="btn-accent" style="background:#26A5E4"><i class="bi bi-telegram"></i></a>
                </div>
            </div>

            <div class="box mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="box-title mb-0" style="font-size:.95rem"><i class="bi bi-building me-1"></i>Hotel Terdekat</h5>
                    <a href="{{ route('hotel.index') }}" class="small fw-bold text-decoration-none">Semua Hotel →</a>
                </div>
                @foreach($hotelTerdekatCards as $ht)
                    <div class="d-flex gap-3 {{ !$loop->last ? 'pb-3 mb-3 border-bottom' : 'mb-2' }}" style="border-color:var(--border)!important">
                        <img src="{{ $ht['gambar'] }}" alt="{{ $ht['nama'] }}" style="width:76px;height:76px;object-fit:cover;border-radius:12px;flex-shrink:0;border:1px solid var(--border)" onerror="this.src='{{ asset('images/hotel/hotel-mercure.jpg') }}'">
                        <div class="flex-grow-1 min-w-0">
                            <div style="font-weight:800;color:var(--primary);font-size:.86rem;line-height:1.3" class="text-truncate">{{ $ht['nama'] }}</div>
                            <div class="small text-warning my-1" style="font-size:.74rem">
                                @for($s = 0; $s < $ht['bintang']; $s++)<i class="bi bi-star-fill"></i>@endfor
                                <span class="text-muted ms-1">Bintang {{ $ht['bintang'] }}</span>
                            </div>
                            @if($ht['meta'])
                                <div class="text-muted mb-2" style="font-size:.75rem;line-height:1.35">{{ $ht['meta'] }}</div>
                            @endif
                            <div class="d-flex gap-1">
                                <a target="_blank" rel="noopener" href="{{ $ht['url'] }}" class="btn btn-sm text-white fw-semibold" style="background:#0194F3;border-radius:8px;font-size:.72rem;padding:4px 10px">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Traveloka
                                </a>
                                <a href="{{ route('kalkulator.index', ['hotel' => $ht['harga'], 'hotel_nama' => $ht['nama']]) }}" class="btn btn-sm btn-outline-primary" style="border-radius:8px;font-size:.72rem;padding:4px 8px" title="Hitung di Kalkulator">
                                    <i class="bi bi-calculator"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="box mb-4">
                <h5 class="box-title" style="font-size:.95rem">Destinasi Lainnya</h5>
                @foreach($lainnya as $l)
                    <a href="{{ route('destinasi.show', $l->slug) }}" style="display:flex;gap:12px;padding-bottom:12px;margin-bottom:12px;border-bottom:1px solid var(--border)">
                        <img src="{{ media_url($l->gambar, 'destinasi') }}" alt="{{ $l->nama }}" style="width:64px;height:64px;object-fit:cover;border-radius:10px;flex-shrink:0">
                        <div>
                            <div style="font-weight:800;color:var(--primary);font-size:.88rem;line-height:1.3">{{ $l->nama }}</div>
                            <div style="font-size:.76rem;color:var(--text-soft)"><i class="bi bi-ticket-perforated"></i> {{ $l->harga }}</div>
                            <div style="font-size:.76rem;color:var(--text-soft)"><i class="bi bi-star-fill text-warning me-1"></i>{{ number_format($l->rating, 1) }}</div>
                        </div>
                    </a>
                @endforeach
                <a href="{{ route('destinasi.index') }}" class="btn-accent w-100 justify-content-center mt-1">Semua Destinasi</a>
            </div>

            <div style="background:var(--primary);border-radius:var(--radius);padding:24px;text-align:center">
                <div style="font-size:2.2rem;color:#fff;margin-bottom:8px"><i class="bi bi-calculator"></i></div>
                <h6 style="color:#fff;font-weight:800">Rencanakan Perjalanan</h6>
                <p style="color:rgba(255,255,255,.78);font-size:.84rem">Hitung estimasi biaya atau susun itinerary wisata Anda.</p>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a href="{{ route('kalkulator.index') }}" class="btn-primary-custom" style="padding:9px 16px;font-size:.82rem">Kalkulator</a>
                    <a href="{{ route('itinerary.index') }}" class="btn-accent" style="padding:9px 16px;font-size:.82rem">Itinerary</a>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

@if(count($galleryItems))
<div class="lightbox" id="lb" onclick="if(event.target===this)closeLb()">
    <button class="lb-close" onclick="closeLb()" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
    <img id="lbImg" src="" alt="">
    <div class="d-flex gap-3 mt-3"><button class="lb-btn" onclick="stepLb(-1)">← Sebelumnya</button><button class="lb-btn" onclick="stepLb(1)">Berikutnya →</button></div>
</div>
@push('scripts')
<script>
var lbPhotos = @json(array_column($galleryItems, 'url')), lbCur = 0, lb = document.getElementById('lb'), lbImg = document.getElementById('lbImg');
function openLb(i){ lbCur = i; lbImg.src = lbPhotos[i]; lb.classList.add('open'); document.body.style.overflow = 'hidden'; }
function closeLb(){ lb.classList.remove('open'); document.body.style.overflow = ''; }
function stepLb(d){ lbCur = (lbCur + d + lbPhotos.length) % lbPhotos.length; lbImg.src = lbPhotos[lbCur]; }
document.addEventListener('keydown', function(e){ if(!lb.classList.contains('open')) return; if(e.key==='Escape') closeLb(); if(e.key==='ArrowLeft') stepLb(-1); if(e.key==='ArrowRight') stepLb(1); });
</script>
@endpush
@endif
@endsection
