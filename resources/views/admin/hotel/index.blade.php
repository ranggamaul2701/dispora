@extends('admin.layout')
@section('title', 'Hotel & Akomodasi')
@section('content')
@include('admin.partials.head', [
    'icon' => 'bi-building-fill',
    'bg' => 'linear-gradient(135deg,#0277BD,#039BE5)',
    'judul' => 'Hotel & Akomodasi',
    'sub' => 'Kelola daftar hotel resmi, tarif estimasi, dan foto hotel Samarinda',
    'search' => $q,
    'tombol' => [route('admin.hotel.create'), 'Tambah Hotel'],
])

<div class="dcard">
    <div style="overflow-x:auto"><table class="dtable">
        <thead><tr><th>Foto</th><th>Nama Hotel</th><th>Kelas</th><th>Tarif / Malam</th><th>Kamar</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse($hotels as $h)
            <tr>
                <td><img class="thumb" src="{{ media_url($h->gambar, 'hotel') }}" alt="{{ $h->nama }}"></td>
                <td>
                    <div style="font-weight:800;color:var(--primary)">{{ $h->nama }}</div>
                    <small style="color:var(--text-soft)">{{ $h->area }} • {{ \Illuminate\Support\Str::limit($h->alamat, 45) }}</small>
                </td>
                <td><span class="pill amber"><i class="bi bi-star-fill text-warning me-1"></i>Bintang {{ $h->bintang }}</span></td>
                <td style="font-size:.84rem;font-weight:600">Rp {{ number_format($h->harga, 0, ',', '.') }}</td>
                <td style="font-size:.84rem">{{ $h->kamar ? $h->kamar . ' kamar' : '—' }}</td>
                <td><span class="pill {{ $h->is_published ? 'green' : 'gray' }}">{{ $h->is_published ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="text-end" style="white-space:nowrap">
                    <a href="{{ route('layanan.hotel') }}" target="_blank" class="btn-i bi-view" title="Lihat di website"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.hotel.edit', $h) }}" class="btn-i bi-edit" title="Edit & Upload Foto"><i class="bi bi-pencil"></i></a>
                    @include('admin.partials.hapus', ['action' => route('admin.hotel.destroy', $h), 'pesan' => 'Kamu akan menghapus hotel "' . $h->nama . '". Tindakan ini tidak dapat dibatalkan.'])
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center py-5" style="color:#90A4AE"><div style="font-size:2.2rem;color:#90A4AE;margin-bottom:8px"><i class="bi bi-building"></i></div>Belum ada data hotel.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($hotels->hasPages())<div style="padding:16px;border-top:1px solid var(--sky)">{{ $hotels->links() }}</div>@endif
</div>
@endsection
