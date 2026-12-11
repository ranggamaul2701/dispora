@extends('layouts.app')
@section('title', 'Kalkulator Biaya Wisata Samarinda')

@push('styles')
<style>
.k-card {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, .04);
}
.k-step-title {
    font-size: .95rem;
    font-weight: 800;
    color: var(--primary);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.k-step-num {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: var(--primary);
    color: #fff;
    font-size: .78rem;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.k-stepper {
    display: flex;
    align-items: center;
    border: 1px solid #CBD5E1;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
    height: 42px;
}
.k-stepper button {
    width: 38px;
    height: 100%;
    border: none;
    background: #F8FAFC;
    color: var(--primary);
    font-weight: 800;
    font-size: 1rem;
    cursor: pointer;
}
.k-stepper button:hover { background: #E2E8F0; }
.k-stepper input {
    width: 100%;
    border: none;
    text-align: center;
    font-weight: 800;
    color: #0F172A;
    outline: none;
    font-size: .95rem;
}
.k-dest-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    cursor: pointer;
    transition: all .15s;
    background: #fff;
}
.k-dest-row:hover { border-color: var(--primary); background: #F8FAFC; }
.k-dest-row.selected { border-color: var(--primary); background: #EFF6FF; }
.k-receipt {
    background: linear-gradient(160deg, var(--primary-dark), var(--primary));
    color: #fff;
    border-radius: 18px;
    padding: 26px;
    box-shadow: 0 12px 30px rgba(21, 101, 192, .22);
    position: sticky;
    top: 90px;
}
.k-receipt-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 0;
    border-bottom: 1px solid rgba(255, 255, 255, .14);
    font-size: .88rem;
}
@media print {
    header, footer, nav, .page-banner, .wa-float, #splash, .scroll-top, .no-print { display: none !important; }
    .k-receipt { background: #fff !important; color: #000 !important; box-shadow: none !important; border: 1px solid #ccc; }
    .k-receipt-row { border-color: #ddd !important; }
}
</style>
@endpush

@section('content')
@include('partials.page-banner', [
    'title' => 'Kalkulator Biaya Wisata',
    'bg' => 'hero-bg-2.jpg',
    'badge' => 'Perencana Anggaran',
    'sub' => 'Hitung perkiraan biaya liburan di Samarinda dengan cepat, praktis, dan transparan.',
    'crumbs' => [['Layanan'], ['Kalkulator Biaya']],
])

<section class="section-pad bg-soft">
<div class="container">
    <div class="row g-4">
        {{-- KIRI: INPUT SEDERHANA --}}
        <div class="col-lg-7 no-print d-flex flex-column gap-4">

            {{-- 1. Durasi & Rombongan --}}
            <div class="k-card">
                <div class="k-step-title"><span class="k-step-num">1</span> Peserta & Durasi Perjalanan</div>
                <div class="row g-3">
                    <div class="col-4">
                        <label class="form-label-x">Jumlah Orang</label>
                        <div class="k-stepper">
                            <button type="button" onclick="stepVal('orang', -1)">−</button>
                            <input type="number" id="orang" value="2" min="1" max="50">
                            <button type="button" onclick="stepVal('orang', 1)">+</button>
                        </div>
                    </div>
                    <div class="col-4">
                        <label class="form-label-x">Lama (Hari)</label>
                        <div class="k-stepper">
                            <button type="button" onclick="stepVal('hari', -1)">−</button>
                            <input type="number" id="hari" value="2" min="1" max="30">
                            <button type="button" onclick="stepVal('hari', 1)">+</button>
                        </div>
                    </div>
                    <div class="col-4">
                        <label class="form-label-x">Menginap (Malam)</label>
                        <div class="k-stepper">
                            <button type="button" onclick="stepVal('malam', -1)">−</button>
                            <input type="number" id="malam" value="1" min="0" max="30">
                            <button type="button" onclick="stepVal('malam', 1)">+</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. Hotel, Transport & Makan --}}
            <div class="k-card">
                <div class="k-step-title"><span class="k-step-num">2</span> Hotel, Transportasi & Konsumsi</div>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label-x mb-0">Hotel / Penginapan (per malam)</label>
                            <a href="{{ route('hotel.index') }}" style="font-size:.78rem;font-weight:700">Lihat Foto Hotel <i class="bi bi-arrow-right"></i></a>
                        </div>
                        <select id="inap" class="form-input">
                            <option value="0">Tidak Menginap — Rp 0</option>
                            <option value="150000">Homestay / Guest House — Rp 150.000</option>
                            @foreach($hotels ?? [] as $h)
                                <option value="{{ $h['harga'] }}" @selected((int)request('hotel') === (int)$h['harga'] || (!request('hotel') && $h['slug'] === 'hotel-selyca-mulia-samarinda'))>
                                    {{ $h['nama'] }} (★{{ $h['bintang'] }}) — Rp {{ number_format($h['harga'], 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-x">Transportasi Harian</label>
                        <select id="transport" class="form-input">
                            <option value="15000">Angkot / Bus — Rp 15.000 / org / hr</option>
                            <option value="75000">Sewa Motor — Rp 75.000 / hari</option>
                            <option value="250000" selected>Rental Mobil — Rp 250.000 / hari</option>
                            <option value="450000">Mobil + Supir & BBM — Rp 450.000 / hari</option>
                            <option value="70000">Taksi Online — Rp 70.000 / hari</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-x">Konsumsi (per orang / hari)</label>
                        <select id="makan" class="form-input">
                            <option value="40000">Hemat — Rp 40.000</option>
                            <option value="75000" selected>Standar — Rp 75.000</option>
                            <option value="130000">Wisata Kuliner — Rp 130.000</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- 3. Destinasi Wisata --}}
            <div class="k-card">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div class="k-step-title mb-0"><span class="k-step-num">3</span> Pilih Destinasi Wisata</div>
                    <div class="d-flex gap-2 align-items-center">
                        <input type="text" id="destSearch" oninput="filterDest()" placeholder="Cari destinasi..." style="padding:5px 10px;border:1px solid #CBD5E1;border-radius:8px;font-size:.82rem;outline:none;width:160px">
                        <button type="button" class="btn btn-sm btn-light border" style="font-size:.76rem" onclick="toggleAllDest(false)">Reset</button>
                    </div>
                </div>

                <div class="d-flex flex-column gap-2" style="max-height:320px;overflow-y:auto;padding-right:4px">
                    @foreach($destinasi as $d)
                        <div class="k-dest-row {{ in_array($d['nama'], ['Tepian Mahakam', 'Islamic Center Samarinda']) ? 'selected' : '' }}"
                             data-name="{{ strtolower($d['nama']) }}"
                             onclick="toggleDestItem(this, event)">
                            <div class="d-flex align-items-center gap-2" style="min-width:0">
                                <input type="checkbox" class="dest-checkbox" data-tarif="{{ $d['tarif'] }}" data-nama="{{ $d['nama'] }}"
                                       style="width:17px;height:17px;accent-color:var(--primary);flex-shrink:0"
                                       @checked(in_array($d['nama'], ['Tepian Mahakam', 'Islamic Center Samarinda']))>
                                <img src="{{ $d['gambar'] }}" alt="{{ $d['nama'] }}" loading="lazy"
                                     style="width:42px;height:42px;border-radius:8px;object-fit:cover;flex-shrink:0;background:#F1F5F9"
                                     onerror="this.src='{{ asset('images/no-image.png') }}'">
                                <div style="min-width:0">
                                    <div style="font-weight:700;font-size:.88rem;color:#0F172A" class="text-truncate">{{ $d['nama'] }}</div>
                                    <div style="font-size:.74rem;color:#64748B">{{ $d['kategori'] }}</div>
                                </div>
                            </div>
                            <span class="badge {{ $d['tarif'] == 0 ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' }}" style="font-size:.74rem;padding:5px 9px">
                                {{ $d['tarif'] == 0 ? 'Gratis' : 'Rp ' . number_format($d['tarif'], 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- KANAN: RINGKASAN BIAYA --}}
        <div class="col-lg-5">
            <div class="k-receipt">
                <div style="font-size:.76rem;text-transform:uppercase;letter-spacing:.08em;opacity:.8;font-weight:700">Estimasi Total Anggaran</div>
                <div id="totalBiaya" style="font-size:2.3rem;font-weight:800;line-height:1.2;margin:6px 0">Rp 0</div>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <span id="subSummary" style="font-size:.82rem;opacity:.88">2 orang • 2 hari • 1 malam</span>
                    <span id="badgePerOrang" class="badge bg-light text-primary fw-bold px-3 py-2" style="font-size:.8rem">Rp 0 / org</span>
                </div>

                <div id="rincianBiayaContainer" class="mb-3"></div>

                <div class="form-check form-switch mb-4 no-print">
                    <input class="form-check-input" type="checkbox" id="danaDarurat" onchange="hitung()" checked>
                    <label class="form-check-label" for="danaDarurat" style="font-size:.83rem;opacity:.92">
                        Tambahkan dana cadangan (+10%)
                    </label>
                </div>

                <div class="d-grid gap-2 no-print">
                    <button type="button" class="btn btn-light fw-bold py-2 text-primary" onclick="bagikanWhatsApp()">
                        <i class="bi bi-whatsapp text-success me-1"></i> Bagikan ke WhatsApp
                    </button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-light flex-fill py-2" style="font-size:.84rem" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i> Cetak PDF
                        </button>
                        <button type="button" class="btn btn-warning fw-bold flex-fill py-2" style="font-size:.84rem" onclick="kirimKeItinerary()">
                            <i class="bi bi-signpost-2 me-1"></i> Buat Itinerary
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
@endsection

@push('scripts')
<script>
function rp(n) { return 'Rp ' + Math.round(n || 0).toLocaleString('id-ID'); }

function stepVal(id, diff) {
    var el = document.getElementById(id);
    var v = Math.max(+(el.min || 0), Math.min(+(el.max || 999), (+el.value || 0) + diff));
    el.value = v;
    if (id === 'hari') {
        document.getElementById('malam').value = Math.max(0, v - 1);
    }
    hitung();
}

function toggleDestItem(div, ev) {
    var chk = div.querySelector('.dest-checkbox');
    if (!ev || ev.target !== chk) chk.checked = !chk.checked;
    div.classList.toggle('selected', chk.checked);
    hitung();
}

function toggleAllDest(check) {
    document.querySelectorAll('.k-dest-row').forEach(function(row) {
        var chk = row.querySelector('.dest-checkbox');
        chk.checked = check;
        row.classList.toggle('selected', check);
    });
    hitung();
}

function filterDest() {
    var q = (document.getElementById('destSearch').value || '').toLowerCase().trim();
    document.querySelectorAll('.k-dest-row').forEach(function(row) {
        row.style.display = (!q || (row.dataset.name || '').includes(q)) ? 'flex' : 'none';
    });
}

function hitung() {
    var orang = Math.max(1, +document.getElementById('orang').value || 1);
    var hari = Math.max(1, +document.getElementById('hari').value || 1);
    var malam = Math.max(0, +document.getElementById('malam').value || 0);

    var tiketTotal = 0, destCount = 0;
    document.querySelectorAll('.dest-checkbox:checked').forEach(function(c) {
        tiketTotal += (+c.dataset.tarif || 0) * orang;
        destCount++;
    });

    var transRate = +document.getElementById('transport').value || 0;
    var transTotal = (transRate === 15000) ? transRate * orang * hari : transRate * hari;

    var inapRate = +document.getElementById('inap').value || 0;
    var kamar = Math.ceil(orang / 2);
    var inapTotal = inapRate * kamar * malam;

    var makanRate = +document.getElementById('makan').value || 0;
    var makanTotal = makanRate * orang * hari;

    var subtotal = tiketTotal + transTotal + inapTotal + makanTotal;
    var darurat = document.getElementById('danaDarurat').checked ? Math.round(subtotal * 0.10) : 0;
    var grandTotal = subtotal + darurat;

    document.getElementById('totalBiaya').textContent = rp(grandTotal);
    document.getElementById('badgePerOrang').textContent = rp(grandTotal / orang) + ' / org';
    document.getElementById('subSummary').textContent = orang + ' orang • ' + hari + ' hari' + (malam > 0 ? ' • ' + malam + ' malam' : '') + ' • ' + destCount + ' destinasi';

    var rows = [
        ['Penginapan (' + kamar + ' kmr × ' + malam + ' mlm)', inapTotal],
        ['Transportasi (' + hari + ' hari)', transTotal],
        ['Konsumsi (' + orang + ' org × ' + hari + ' hr)', makanTotal],
        ['Tiket Wisata (' + destCount + ' tempat)', tiketTotal]
    ];
    if (darurat > 0) rows.push(['Dana Cadangan (10%)', darurat]);

    document.getElementById('rincianBiayaContainer').innerHTML = rows.map(function(r) {
        return '<div class="k-receipt-row"><span style="opacity:.86">' + r[0] + '</span><strong>' + rp(r[1]) + '</strong></div>';
    }).join('');
}

function bagikanWhatsApp() {
    var orang = document.getElementById('orang').value;
    var hari = document.getElementById('hari').value;
    var total = document.getElementById('totalBiaya').textContent;
    var perOrg = document.getElementById('badgePerOrang').textContent;
    var destList = [];
    document.querySelectorAll('.dest-checkbox:checked').forEach(function(c) { destList.push('- ' + c.dataset.nama); });
    var text = '*ESTIMASI BIAYA WISATA SAMARINDA*\n'
        + orang + ' orang • ' + hari + ' hari\n'
        + 'Destinasi:\n' + (destList.length ? destList.join('\n') : '- Belum dipilih') + '\n\n'
        + '*Total: ' + total + '* (' + perOrg + ')\n' + window.location.href;
    window.open('https://api.whatsapp.com/send?text=' + encodeURIComponent(text), '_blank');
}

function kirimKeItinerary() {
    var hari = Math.max(1, Math.min(7, +document.getElementById('hari').value || 1));
    var dests = [];
    document.querySelectorAll('.dest-checkbox:checked').forEach(function(c) { dests.push(c.dataset.nama); });
    try {
        localStorage.setItem('disporapar_samarinda_itinerary_import', JSON.stringify({ hari: hari, destinasi: dests }));
    } catch (e) {}
    window.location.href = '{{ route("itinerary.index") }}';
}

document.querySelectorAll('#orang,#hari,#malam,#inap,#transport,#makan').forEach(function(el) {
    el.addEventListener('input', hitung);
    el.addEventListener('change', hitung);
});
hitung();
</script>
@endpush
