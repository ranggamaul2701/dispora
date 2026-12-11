<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Hotel;
use App\Support\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DestinasiController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->get('kategori');
        $q = trim((string) $request->get('q', ''));

        $destinasi = Destinasi::published()
            ->when($kategori && $kategori !== 'Semua', fn ($w) => $w->where('kategori', $kategori))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('nama', 'like', "%{$q}%")
                ->orWhere('alamat', 'like', "%{$q}%")->orWhere('deskripsi', 'like', "%{$q}%")))
            ->orderByDesc('rating')->paginate(9)->withQueryString();

        $kategoriList = array_merge(['Semua'], config('pariwisata.kategori_destinasi'));

        return view('destinasi.index', compact('destinasi', 'kategoriList', 'kategori', 'q'));
    }

    public function show(string $slug)
    {
        $item = Destinasi::published()->where('slug', $slug)->firstOrFail();
        $lainnya = Destinasi::published()->where('id', '!=', $item->id)->orderByDesc('rating')->take(4)->get();

        // Gunakan foto-foto khusus destinasi tersebut jika ada, atau fallback ke album galeri umum
        if (!empty($item->foto_tambahan) && count($item->foto_tambahan) > 0) {
            $foto = $item->galeri_foto;
        } elseif ($item->galeri_slug) {
            $foto = array_slice(Gallery::photos($item->galeri_slug), 0, 8);
        } else {
            $foto = [];
        }

        $allHotels = Hotel::published()->orderByDesc('bintang')->orderBy('nama')->get();
        $hotelTerdekatCards = collect($item->hotel_terdekat ?? [])->map(function ($raw) use ($allHotels) {
            $namePart = trim(explode('(', (string) $raw)[0]);
            $metaPart = '';
            if (preg_match('/\(([^)]+)\)/', (string) $raw, $m)) {
                $metaPart = $m[1];
            }
            $needle = trim(str_ireplace(['hotel', 'samarinda'], '', $namePart));
            $matched = $allHotels->first(function ($h) use ($needle, $namePart) {
                if (stripos($h->nama, $namePart) !== false || stripos($namePart, $h->nama) !== false) {
                    return true;
                }
                return $needle !== '' && stripos($h->nama, $needle) !== false;
            });

            return [
                'nama'   => $matched?->nama ?? $namePart,
                'meta'   => $metaPart ?: ($matched?->harga_label ?? ''),
                'bintang'=> $matched?->bintang ?? 4,
                'harga'  => $matched?->harga ?? 500000,
                'area'   => $matched?->area ?? 'Kota Samarinda',
                'gambar' => $matched?->gambar ? media_url($matched->gambar, 'hotel') : asset('images/hotel/hotel-mercure.jpg'),
                'url'    => 'https://www.traveloka.com/id-id/search?q=' . urlencode(($matched?->nama ?? $namePart) . ' Samarinda'),
            ];
        });

        if ($hotelTerdekatCards->isEmpty()) {
            $hotelTerdekatCards = $allHotels->take(3)->map(fn ($h) => [
                'nama'    => $h->nama,
                'meta'    => $h->harga_label ?: ('Mulai Rp ' . number_format($h->harga, 0, ',', '.') . '/malam'),
                'bintang' => $h->bintang,
                'harga'   => $h->harga,
                'area'    => $h->area ?? 'Kota Samarinda',
                'gambar'  => media_url($h->gambar, 'hotel'),
                'url'     => 'https://www.traveloka.com/id-id/search?q=' . urlencode($h->nama . ' Samarinda'),
            ]);
        }

        return view('destinasi.detail', compact('item', 'lainnya', 'foto', 'hotelTerdekatCards'));
    }
}
