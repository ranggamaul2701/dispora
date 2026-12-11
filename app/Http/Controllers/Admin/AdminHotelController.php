<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

require_once app_path('helpers.php');

class AdminHotelController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $bintang = $request->get('bintang');

        $hotels = Hotel::query()
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('nama', 'like', "%{$q}%")->orWhere('area', 'like', "%{$q}%")->orWhere('alamat', 'like', "%{$q}%")))
            ->when($bintang, fn ($w) => $w->where('bintang', (int) $bintang))
            ->orderByDesc('bintang')
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return view('admin.hotel.index', compact('hotels', 'q', 'bintang'));
    }

    public function create()
    {
        return view('admin.hotel.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->payload($request);
        if ($request->hasFile('foto')) {
            $data['gambar'] = store_image($request->file('foto'), 'hotel');
        }

        $item = Hotel::create($data);

        return redirect()->route('admin.hotel.index')->with('success', 'Hotel "' . $item->nama . '" berhasil ditambahkan.');
    }

    public function edit(Hotel $hotel)
    {
        return view('admin.hotel.form', ['item' => $hotel]);
    }

    public function update(Request $request, Hotel $hotel)
    {
        $data = $this->payload($request, $hotel->id);
        if ($request->hasFile('foto')) {
            delete_image($hotel->gambar, 'hotel');
            $data['gambar'] = store_image($request->file('foto'), 'hotel');
        }

        $hotel->update($data);

        return redirect()->route('admin.hotel.index')->with('success', 'Hotel "' . $hotel->nama . '" berhasil diperbarui.');
    }

    public function destroy(Hotel $hotel)
    {
        $nama = $hotel->nama;
        delete_image($hotel->gambar, 'hotel');
        $hotel->delete();

        return redirect()->route('admin.hotel.index')->with('success', 'Hotel "' . $nama . '" berhasil dihapus.');
    }

    private function payload(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'nama'               => ['required', 'string', 'max:255'],
            'bintang'            => ['required', 'integer', 'min:1', 'max:5'],
            'harga'              => ['required', 'integer', 'min:0'],
            'harga_label'        => ['nullable', 'string', 'max:120'],
            'area'               => ['nullable', 'string', 'max:120'],
            'alamat'             => ['required', 'string', 'max:500'],
            'kontak'             => ['nullable', 'string', 'max:120'],
            'kamar'              => ['nullable', 'integer', 'min:0'],
            'deskripsi'          => ['nullable', 'string'],
            'fasilitas'          => ['nullable', 'string', 'max:1000'],
            'destinasi_terdekat' => ['nullable', 'string', 'max:255'],
            'traveloka_url'      => ['nullable', 'url', 'max:500'],
            'foto'               => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_published'       => ['nullable', 'boolean'],
        ]);

        $baseSlug = Str::slug($validated['nama']);
        $slug = $baseSlug ?: 'hotel-' . time();
        $counter = 2;
        while (Hotel::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $fasilitas = array_values(array_filter(array_map('trim', explode(',', (string) ($validated['fasilitas'] ?? '')))));
        $harga = (int) $validated['harga'];
        $hargaLabel = trim((string) ($validated['harga_label'] ?? ''));
        if ($hargaLabel === '') {
            $hargaLabel = 'Mulai Rp ' . number_format($harga, 0, ',', '.') . ' / malam';
        }

        return [
            'nama'               => $validated['nama'],
            'slug'               => $slug,
            'bintang'            => (int) $validated['bintang'],
            'harga'              => $harga,
            'harga_label'        => $hargaLabel,
            'area'               => $validated['area'] ?: 'Kota Samarinda',
            'alamat'             => $validated['alamat'],
            'kontak'             => $validated['kontak'] ?? null,
            'kamar'              => $validated['kamar'] ?? null,
            'deskripsi'          => $validated['deskripsi'] ?? null,
            'fasilitas'          => $fasilitas,
            'destinasi_terdekat' => $validated['destinasi_terdekat'] ?? null,
            'traveloka_url'      => $validated['traveloka_url'] ?? null,
            'is_published'       => $request->boolean('is_published', true),
        ];
    }
}
