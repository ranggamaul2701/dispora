@extends('layouts.app')
@section('title', 'Itinerary Builder — Rencana Wisata Samarinda')

@push('styles')
<style>
.it-card {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, .04);
}
.it-dest-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    background: #fff;
    cursor: pointer;
    transition: all .15s;
}
.it-dest-row:hover { border-color: var(--primary); background: #F8FAFC; }
.it-day-btn {
    padding: 8px 16px;
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    background: #fff;
    color: #334155;
    font-weight: 700;
    font-size: .85rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.it-day-btn.active {
    background: var(--primary);
    color: #fff;
    border-color: var(--primary);
}
.it-item {
    display: flex;
    gap: 14px;
    padding: 14px 16px;
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    align-items: flex-start;
}
.it-time {
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    padding: 5px 8px;
    font-weight: 700;
    font-size: .84rem;
    color: var(--primary);
    background: #F8FAFC;
    width: 92px;
}
@media print {
    header, footer, nav, .page-banner, .wa-float, #splash, .scroll-top, .no-print, .col-lg-4 { display: none !important; }
    .col-lg-8 { width: 100% !important; max-width: 100% !important; flex: 0 0 100% !important; }
}
</style>
@endpush

@section('content')
@include('partials.page-banner', [
    'title' => 'Itinerary Builder',
    'bg' => 'hero-bg-3.jpg',
    'badge' => 'Rencana Perjalanan',
    'sub' => 'Susun jadwal wisata harian di Samarinda secara praktis, lalu buka rutenya di Google Maps.',
    'crumbs' => [['Layanan'], ['Itinerary Builder']],
])

<section class="section-pad bg-soft">
<div class="container">

    {{-- TOP BAR: INFO PERJALANAN & PRESET --}}
    <div class="it-card mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label-x">Nama Rencana Perjalanan</label>
                <input id="tripNama" class="form-input" value="Liburan Samarinda" oninput="saveToStorage()">
            </div>
            <div class="col-md-2">
                <label class="form-label-x">Tanggal Mulai</label>
                <input id="tripTgl" type="date" class="form-input" onchange="saveToStorage()">
            </div>
            <div class="col-md-3">
                <label class="form-label-x">Hotel Pilihan</label>
                <select id="tripHotel" class="form-input" onchange="updateHotelLink(); saveToStorage();">
                    <option value="">— Tanpa Hotel —</option>
                    @foreach($hotels ?? [] as $h)
                        <option value="{{ $h['nama'] }}">{{ $h['nama'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2 no-print">
                <button type="button" class="btn btn-success flex-fill fw-bold py-2" style="font-size:.84rem" onclick="bagikanItinWA()">
                    <i class="bi bi-whatsapp me-1"></i> WhatsApp
                </button>
                <button type="button" class="btn btn-outline-secondary py-2 px-3" onclick="window.print()" title="Cetak PDF">
                    <i class="bi bi-printer"></i>
                </button>
                <button type="button" class="btn btn-outline-danger py-2 px-3" onclick="resetSemua()" title="Reset">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3 pt-3 border-top no-print">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span style="font-size:.8rem;font-weight:700;color:#64748B">Template Cepat:</span>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadSampleTrip('1hari')">1 Hari</button>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadSampleTrip('2hari')">2 Hari</button>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadSampleTrip('3hari')">3 Hari</button>
            </div>
            <div class="d-flex gap-2">
                <a id="btnHotelTraveloka" target="_blank" rel="noopener" href="{{ route('hotel.index') }}" class="btn btn-sm text-white fw-bold" style="background:#0194F3">
                    <i class="bi bi-buildings me-1"></i> Lihat Hotel
                </a>
                <a href="{{ route('kalkulator.index') }}" class="btn btn-sm btn-warning fw-bold">
                    <i class="bi bi-calculator me-1"></i> Hitung Biaya
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- KIRI: KATALOG DESTINASI --}}
        <div class="col-lg-4 no-print">
            <div class="it-card" style="position:sticky;top:90px">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-bold" style="color:var(--primary)">Pilih Destinasi</h6>
                    <span class="badge bg-primary-subtle text-primary" id="activeDayText">Hari 1</span>
                </div>
                <input type="text" id="itinSearch" oninput="filterItinDest()" placeholder="Cari destinasi..." class="form-input mb-3" style="padding:8px 12px;font-size:.86rem">
                <div id="itinDestList" class="d-flex flex-column gap-2" style="max-height:440px;overflow-y:auto;padding-right:4px">
                    @foreach($destinasi as $d)
                        <div class="it-dest-row" data-name="{{ strtolower($d['nama']) }}" data-json="{{ json_encode($d) }}" onclick="tambahDestinasi(JSON.parse(this.dataset.json))">
                            <div class="d-flex align-items-center gap-2" style="min-width:0">
                                <img src="{{ $d['gambar'] }}" alt="{{ $d['nama'] }}" loading="lazy"
                                     style="width:42px;height:42px;border-radius:8px;object-fit:cover;flex-shrink:0;background:#F1F5F9"
                                     onerror="this.src='{{ asset('images/no-image.png') }}'">
                                <div style="min-width:0">
                                    <div style="font-weight:700;font-size:.86rem;color:#0F172A" class="text-truncate">{{ $d['nama'] }}</div>
                                    <div style="font-size:.74rem;color:#64748B">{{ $d['kategori'] }} • {{ $d['harga'] }}</div>
                                </div>
                            </div>
                            <span class="btn btn-sm btn-primary rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:26px;height:26px;flex-shrink:0">
                                <i class="bi bi-plus-lg"></i>
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- KANAN: TIMELINE JADWAL --}}
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-2 mb-3 flex-wrap no-print">
                <div id="dayTabsContainer" class="d-flex gap-2 flex-wrap"></div>
                <button type="button" class="btn btn-sm btn-outline-primary fw-bold" style="border-radius:10px;padding:7px 14px" onclick="tambahHariBaru()">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Hari
                </button>
            </div>

            <div class="it-card mb-3 py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3 flex-wrap" style="font-size:.86rem">
                        <strong id="barHariJudul" style="color:var(--primary)">Hari 1</strong>
                        <span class="text-muted">•</span>
                        <span><strong id="barDestCount">0</strong> Destinasi</span>
                        <span class="text-muted">•</span>
                        <span>Estimasi <strong id="barDurasi">0 Jam</strong></span>
                        <span class="text-muted">•</span>
                        <span>Tiket <strong id="barTiket" class="text-success">Rp 0</strong></span>
                    </div>
                    <div class="d-flex gap-2 no-print">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="urutkanJam()">
                            <i class="bi bi-sort-numeric-down me-1"></i> Urutkan Jam
                        </button>
                        <button type="button" class="btn btn-sm btn-primary fw-bold" onclick="bukaRuteGoogleMaps()">
                            <i class="bi bi-map me-1"></i> Rute Google Maps
                        </button>
                    </div>
                </div>
            </div>

            <div id="timelineContainer" class="d-flex flex-column gap-2"></div>
        </div>
    </div>

</div>
</section>
@endsection

@push('scripts')
<script>
var masterDestinasi = @json($destinasi);
var plan = [[]];
var aktifHari = 0;
var STORAGE_KEY = 'disporapar_samarinda_itinerary_v2';

var tglEl = document.getElementById('tripTgl');
if (tglEl && !tglEl.value) tglEl.value = new Date().toISOString().slice(0, 10);

function escHtml(s) {
    if (!s) return '';
    var d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
}

function updateHotelLink() {
    var sel = document.getElementById('tripHotel');
    var btn = document.getElementById('btnHotelTraveloka');
    if (!sel || !btn) return;
    if (sel.value) {
        btn.href = 'https://www.traveloka.com/id-id/search?q=' + encodeURIComponent(sel.value);
        btn.innerHTML = '<i class="bi bi-box-arrow-up-right me-1"></i> Pesan di Traveloka';
    } else {
        btn.href = '{{ route("hotel.index") }}';
        btn.innerHTML = '<i class="bi bi-buildings me-1"></i> Lihat Hotel';
    }
}

function loadSavedPlan() {
    try {
        var imp = localStorage.getItem('disporapar_samarinda_itinerary_import');
        if (imp) {
            localStorage.removeItem('disporapar_samarinda_itinerary_import');
            var impData = JSON.parse(imp);
            if (impData && Array.isArray(impData.destinasi) && impData.destinasi.length > 0) {
                var days = Math.max(1, Math.min(7, impData.hari || 1));
                plan = Array.from({ length: days }, function () { return []; });
                var slots = ['08:30', '11:00', '14:00', '16:30', '19:00'];
                impData.destinasi.forEach(function (nama, idx) {
                    var f = masterDestinasi.find(function (m) { return m.nama === nama; });
                    if (f) {
                        var di = idx % days;
                        plan[di].push({
                            id: f.id, nama: f.nama, kategori: f.kategori, harga: f.harga || 'Gratis',
                            tarif: f.tarif || 0, durasi: f.durasi || '1 - 2 Jam',
                            gambar: f.gambar || '',
                            alamat: f.alamat || f.nama + ', Samarinda',
                            jam: slots[plan[di].length] || '16:00', catatan: ''
                        });
                    }
                });
                aktifHari = 0;
                saveToStorage();
                return;
            }
        }
        var raw = localStorage.getItem(STORAGE_KEY);
        if (raw) {
            var data = JSON.parse(raw);
            if (data && Array.isArray(data.plan) && data.plan.length > 0) {
                plan = data.plan;
                aktifHari = Math.min(data.aktifHari || 0, plan.length - 1);
                if (data.tripNama) document.getElementById('tripNama').value = data.tripNama;
                if (data.tripTgl) document.getElementById('tripTgl').value = data.tripTgl;
                if (data.tripHotel && document.getElementById('tripHotel')) document.getElementById('tripHotel').value = data.tripHotel;
            }
        }
    } catch (e) {}
    updateHotelLink();
}

function saveToStorage() {
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify({
            tripNama: document.getElementById('tripNama').value,
            tripTgl: document.getElementById('tripTgl').value,
            tripHotel: document.getElementById('tripHotel').value,
            plan: plan,
            aktifHari: aktifHari
        }));
    } catch (e) {}
}

function saveAndRender() { saveToStorage(); renderAll(); }

function tambahDestinasi(dest) {
    if (!plan[aktifHari]) plan[aktifHari] = [];
    if (plan[aktifHari].some(function (x) { return x.nama === dest.nama; })) {
        alert(dest.nama + ' sudah ada di Hari ' + (aktifHari + 1));
        return;
    }
    var slots = ['08:30', '11:00', '14:00', '16:30', '19:00'];
    plan[aktifHari].push({
        id: dest.id, nama: dest.nama, kategori: dest.kategori,
        harga: dest.harga || 'Gratis', tarif: dest.tarif || 0,
        durasi: dest.durasi || '1 - 2 Jam', gambar: dest.gambar || '',
        alamat: dest.alamat || dest.nama + ', Samarinda',
        jam: slots[plan[aktifHari].length] || '16:00', catatan: ''
    });
    saveAndRender();
}

function hapusDestinasi(idx) { plan[aktifHari].splice(idx, 1); saveAndRender(); }

function geserUrutan(idx, diff) {
    var t = idx + diff;
    if (t < 0 || t >= plan[aktifHari].length) return;
    var tmp = plan[aktifHari][idx];
    plan[aktifHari][idx] = plan[aktifHari][t];
    plan[aktifHari][t] = tmp;
    saveAndRender();
}

function updateJam(idx, val) { if (plan[aktifHari][idx]) { plan[aktifHari][idx].jam = val; saveToStorage(); } }
function updateCatatan(idx, val) { if (plan[aktifHari][idx]) { plan[aktifHari][idx].catatan = val; saveToStorage(); } }
function setAktifHari(idx) { aktifHari = idx; saveAndRender(); }

function tambahHariBaru() {
    if (plan.length >= 7) return alert('Maksimal 7 hari.');
    plan.push([]);
    aktifHari = plan.length - 1;
    saveAndRender();
}

function hapusHari(idx) {
    if (plan.length <= 1) return;
    if (confirm('Hapus Hari ' + (idx + 1) + '?')) {
        plan.splice(idx, 1);
        aktifHari = Math.min(aktifHari, plan.length - 1);
        saveAndRender();
    }
}

function urutkanJam() {
    if (!plan[aktifHari] || plan[aktifHari].length < 2) return;
    plan[aktifHari].sort(function (a, b) { return (a.jam || '').localeCompare(b.jam || ''); });
    saveAndRender();
}

function resetSemua() {
    if (confirm('Kosongkan seluruh rencana perjalanan?')) {
        plan = [[]];
        aktifHari = 0;
        localStorage.removeItem(STORAGE_KEY);
        saveAndRender();
    }
}

function loadSampleTrip(type) {
    var map = {
        '1hari': {
            nama: '1 Hari: Pesona Sungai & Heritage Samarinda',
            days: [['Islamic Center Samarinda', 'Citra Niaga Samarinda', 'Tepian Mahakam', 'Mahakam Lampion Garden']]
        },
        '2hari': {
            nama: '2 Hari: Budaya & Alam Samarinda',
            days: [['Islamic Center Samarinda', 'Tepian Mahakam'], ['Desa Budaya Pampang', 'Air Terjun Tanah Merah']]
        },
        '3hari': {
            nama: '3 Hari: Jelajah Lengkap Samarinda',
            days: [['Islamic Center Samarinda', 'Mahakam Lampion Garden'], ['Desa Budaya Pampang', 'Jungle Water World Samarinda'], ['Museum Kota Samarinda', 'Kampung Tenun Samarinda']]
        }
    };
    var cfg = map[type];
    if (!cfg) return;
    document.getElementById('tripNama').value = cfg.nama;
    var slots = ['09:00', '12:00', '16:00', '19:00'];
    plan = cfg.days.map(function (names) {
        return names.map(function (n, idx) {
            var f = masterDestinasi.find(function (m) { return m.nama === n; }) || {};
            return {
                id: f.id || null, nama: f.nama || n, kategori: f.kategori || 'Wisata',
                harga: f.harga || 'Gratis', tarif: f.tarif || 0, durasi: f.durasi || '1 - 2 Jam',
                gambar: f.gambar || '',
                alamat: f.alamat || n + ', Samarinda', jam: slots[idx] || '15:00', catatan: ''
            };
        });
    });
    aktifHari = 0;
    saveAndRender();
}

function filterItinDest() {
    var q = (document.getElementById('itinSearch').value || '').toLowerCase().trim();
    document.querySelectorAll('.it-dest-row').forEach(function (c) {
        c.style.display = (!q || (c.dataset.name || '').includes(q)) ? 'flex' : 'none';
    });
}

function bukaRuteGoogleMaps() {
    var items = plan[aktifHari] || [];
    if (!items.length) return alert('Tambahkan minimal 1 destinasi pada hari ini.');
    window.open('https://www.google.com/maps/dir/' + items.map(function (it) { return encodeURIComponent(it.nama + ', Samarinda'); }).join('/'), '_blank');
}

function bagikanItinWA() {
    var judul = document.getElementById('tripNama').value || 'Itinerary Samarinda';
    var tgl = document.getElementById('tripTgl').value;
    var hotel = document.getElementById('tripHotel').value;
    var text = '*' + judul.toUpperCase() + '*\n';
    if (tgl) text += 'Tanggal: ' + tgl + '\n';
    if (hotel) text += 'Hotel: ' + hotel + '\n';
    text += '\n';
    plan.forEach(function (items, i) {
        text += '*HARI ' + (i + 1) + '*\n';
        text += items.length ? items.map(function (it) { return '- ' + it.jam + ' ' + it.nama + (it.catatan ? ' (' + it.catatan + ')' : ''); }).join('\n') : '- Belum ada jadwal';
        text += '\n\n';
    });
    window.open('https://api.whatsapp.com/send?text=' + encodeURIComponent(text + window.location.href), '_blank');
}

function renderAll() {
    var tabs = document.getElementById('dayTabsContainer');
    tabs.innerHTML = '';
    plan.forEach(function (items, i) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'it-day-btn' + (i === aktifHari ? ' active' : '');
        btn.innerHTML = 'Hari ' + (i + 1) + ' <span class="badge ' + (i === aktifHari ? 'bg-light text-primary' : 'bg-secondary-subtle text-dark') + '">' + items.length + '</span>'
            + (plan.length > 1 ? ' <i class="bi bi-x" onclick="event.stopPropagation();hapusHari(' + i + ')"></i>' : '');
        btn.onclick = function () { setAktifHari(i); };
        tabs.appendChild(btn);
    });
    document.getElementById('activeDayText').textContent = 'Hari ' + (aktifHari + 1);

    var items = plan[aktifHari] || [];
    document.getElementById('barHariJudul').textContent = 'Hari ' + (aktifHari + 1);
    document.getElementById('barDestCount').textContent = items.length;
    var jam = 0, tiket = 0;
    items.forEach(function (it) {
        var m = (it.durasi || '').match(/(\d+)/);
        jam += m ? +m[1] : 1.5;
        tiket += (+it.tarif || 0);
    });
    document.getElementById('barDurasi').textContent = jam + ' Jam';
    document.getElementById('barTiket').textContent = 'Rp ' + tiket.toLocaleString('id-ID');

    var cont = document.getElementById('timelineContainer');
    if (!items.length) {
        cont.innerHTML = '<div class="it-card text-center py-5" style="border-style:dashed">'
            + '<i class="bi bi-calendar-plus" style="font-size:2.4rem;color:#94A3B8;display:block;margin-bottom:8px"></i>'
            + '<div class="fw-bold mb-1">Hari ' + (aktifHari + 1) + ' masih kosong</div>'
            + '<div style="font-size:.85rem;color:#64748B">Klik destinasi di sebelah kiri atau pilih Template Cepat di atas.</div>'
            + '</div>';
        return;
    }

    cont.innerHTML = items.map(function (it, idx) {
        var matched = !it.gambar ? masterDestinasi.find(function (m) { return m.nama === it.nama; }) : null;
        var imgSrc = it.gambar || (matched && matched.gambar) || '{{ asset("images/no-image.png") }}';
        return '<div class="it-item">'
            + '<input type="time" class="it-time" value="' + it.jam + '" onchange="updateJam(' + idx + ', this.value)">'
            + '<img src="' + escHtml(imgSrc) + '" alt="' + escHtml(it.nama) + '" style="width:48px;height:48px;border-radius:10px;object-fit:cover;flex-shrink:0;background:#F1F5F9" onerror="this.src=\'{{ asset("images/no-image.png") }}\'">'
            + '<div style="flex:1;min-width:0">'
                + '<div class="d-flex justify-content-between align-items-start gap-2">'
                    + '<div><div style="font-weight:800;color:var(--primary);font-size:.98rem">' + escHtml(it.nama) + '</div>'
                    + '<div style="font-size:.76rem;color:#64748B">' + escHtml(it.kategori) + ' • ' + escHtml(it.harga) + ' • ' + escHtml(it.durasi) + '</div></div>'
                    + '<div class="d-flex gap-1 no-print">'
                        + (idx > 0 ? '<button type="button" class="btn btn-sm btn-light border py-0 px-1" onclick="geserUrutan(' + idx + ',-1)"><i class="bi bi-chevron-up"></i></button>' : '')
                        + (idx < items.length - 1 ? '<button type="button" class="btn btn-sm btn-light border py-0 px-1" onclick="geserUrutan(' + idx + ',1)"><i class="bi bi-chevron-down"></i></button>' : '')
                        + '<button type="button" class="btn btn-sm btn-light border text-danger py-0 px-1" onclick="hapusDestinasi(' + idx + ')"><i class="bi bi-trash"></i></button>'
                    + '</div>'
                + '</div>'
                + '<input type="text" class="form-control form-control-sm mt-2" style="font-size:.8rem;background:#F8FAFC" placeholder="Catatan singkat (opsional)..." value="' + escHtml(it.catatan || '') + '" oninput="updateCatatan(' + idx + ', this.value)">'
            + '</div>'
        + '</div>';
    }).join('');
}

loadSavedPlan();
renderAll();
</script>
@endpush
