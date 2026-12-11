<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Destinasi;
use App\Models\Hotel;
use Illuminate\Support\Str;

require_once app_path('helpers.php');

class LayananController extends Controller
{
    public function peta()
    {
        $destinasi = Destinasi::published()->orderBy('nama')->get();

        return view('layanan.peta', compact('destinasi'));
    }

    public function statistik()
    {
        $kunjunganBulanan = [
            'Jan' => 111852,
            'Feb' => 95744,
            'Mar' => 20305,
            'Apr' => 53101,
            'Mei' => 32408,
            'Jun' => 37132,
            'Jul' => 155521,
            'Agu' => 79705,
            'Sep' => 95014,
            'Okt' => 2339,
        ];

        $desaWisata = [
            ['nama' => 'Desa Budaya Pampang', 'kategori' => 'Maju', 'alamat' => 'Jl. Wisata Budaya Pampang, Kel. Budaya Pampang', 'kontak' => '0812-5499-375', 'daya_tarik' => 'Tari tradisional Sabtu–Minggu 14.00 WITA, Lamin adat, susur sungai & UMKM'],
            ['nama' => 'Kampung Ketupat Kelurahan Masjid', 'kategori' => 'Berkembang', 'alamat' => 'Jl. Mangkupelas, Kel. Masjid, Samarinda Seberang', 'kontak' => '0822-5319-0453', 'daya_tarik' => 'Belajar menganyam ketupat, membatik canting & kuliner khas ketupat'],
            ['nama' => 'Kampung Tenun Samarinda', 'kategori' => 'Berkembang', 'alamat' => 'Jl. P. Bendahara, Kel. Tenun, Samarinda Seberang', 'kontak' => '0813-5006-0047', 'daya_tarik' => 'Proses tenun Sarung Samarinda alat tradisional & belajar menenun'],
            ['nama' => 'Desa Wisata Puncak Steling', 'kategori' => 'Rintisan', 'alamat' => 'Kel. Sungai Dama, Kec. Samarinda Ilir', 'kontak' => '0813-4645-1718', 'daya_tarik' => 'Panorama kota dari ketinggian, sunrise/sunset & kuliner sore'],
        ];

        $pokdarwis = [
            ['nama' => 'Pokdarwis Desa Budaya Pampang', 'ketua' => 'Yusak Lukas, A.Md', 'alamat' => 'Desa Budaya Pampang', 'kontak' => '0812-5499-375'],
            ['nama' => 'Pokdarwis Kampung Ketupat Warna Warni Kencana', 'ketua' => 'H. Abdul Azis, A.Md', 'alamat' => 'Jl. Mangkupelas, Kel. Masjid', 'kontak' => '0822-5319-0453'],
            ['nama' => 'Pokdarwis Amanah Masjid Shiratal Mustaqiem', 'ketua' => 'Khairuddin', 'alamat' => 'Jl. P. Bendahara, Kel. Tenun', 'kontak' => '0822-5533-4789'],
            ['nama' => 'Pokdarwis Tenun Samarinda', 'ketua' => 'H. Sofiansyah Has', 'alamat' => 'Jl. P. Bendahara, Kel. Tenun', 'kontak' => '0813-5006-0047'],
            ['nama' => 'Pokdarwis Puncak Steling', 'ketua' => 'La Riamu', 'alamat' => 'Kel. Sungai Dama', 'kontak' => '0813-4645-1718'],
            ['nama' => 'Pokdarwis Wisata Pemandian Serayu Lestari', 'ketua' => 'Warno Al Khalil', 'alamat' => 'Jl. Serayu, Kel. Tanah Merah', 'kontak' => '0811-5540-100'],
        ];

        $travelList = [
            ['nama' => 'PT. Dwidaya World Wide (Dwidaya Tour)', 'jenis' => 'BPW', 'alamat' => 'Jl. Untung Suropati No. 8 Big Mall Lt. GF A-07'],
            ['nama' => 'PT. Sunjaya Abadi Tour & Travel', 'jenis' => 'BPW', 'alamat' => 'Jl. Cendana No. 12 B, Teluk Lerong Ulu'],
            ['nama' => 'PT. Nusantara Wisata Tour & Travel', 'jenis' => 'BPW', 'alamat' => 'Komplek GTL / Karpotek Jl. Kemangi Kav PP No. 13 A'],
            ['nama' => 'ASA Tour & Travel', 'jenis' => 'BPW', 'alamat' => 'Jl. Kadrie Oening No. 33 RT. 10, Air Hitam'],
            ['nama' => 'PT. Totogasono Sekawan', 'jenis' => 'BPW', 'alamat' => 'Jl. KH. Abdul Hasan No. 41 Ruko 06, Pasar Pagi'],
            ['nama' => 'PT. Sumber Mutiara Enam Delapan', 'jenis' => 'BPW', 'alamat' => 'Jl. Dr. Soetomo No. 36 RT. 40, Sidodadi'],
            ['nama' => 'PT. Akar Tunas Mandiri Tour & Travel', 'jenis' => 'BPW', 'alamat' => 'Jl. PM Noor Samping Gedung Education / SMA 10, Sempaja'],
            ['nama' => 'PT. Nesia Wisata', 'jenis' => 'BPW', 'alamat' => 'Jl. M. Yamin No. 6, Samarinda'],
            ['nama' => 'PT. Zatina Tour & Travel', 'jenis' => 'BPW', 'alamat' => 'Jl. Sultan Sulaiman RT. 11 No. 18, Samarinda'],
            ['nama' => 'PT. Cendana Mitra Perkasa (Cendana Travel 1)', 'jenis' => 'APW', 'alamat' => 'Jl. Cendana Gg. 09 No. 06, Teluk Lerong'],
            ['nama' => 'PT. Cendana Mitra Perkasa (Cendana Travel 2)', 'jenis' => 'APW', 'alamat' => 'Jl. Cendana Gg. 09 No. 06, Teluk Lerong'],
            ['nama' => 'PT. Cendana Mitra Perkasa (Pusat)', 'jenis' => 'APW', 'alamat' => 'Jl. Cendana No. 8, Teluk Lerong'],
            ['nama' => 'PT. Cendana Mitra Perkasa Cabang Lambung', 'jenis' => 'APW', 'alamat' => 'Jl. Lambung Mangkurat No. 9, Sungai Pinang Dalam'],
            ['nama' => 'PT. Cendana Mitra Perkasa Cabang Palaran', 'jenis' => 'APW', 'alamat' => 'Jl. Ampera II RT. 10, Rawa Makmur, Palaran'],
            ['nama' => 'PT. Cendana Mitra Perkasa Cabang Lempake', 'jenis' => 'APW', 'alamat' => 'Jl. D.I. Panjaitan, Lempake, Samarinda Utara'],
            ['nama' => 'PT. Anugerah Jaya', 'jenis' => 'APW', 'alamat' => 'Ruko Segiri Jl. Pahlawan, Sidodadi'],
            ['nama' => 'PT. Avidz Rizky Jaya', 'jenis' => 'APW', 'alamat' => 'Jl. Juanda 7 No. 7, Air Hitam'],
            ['nama' => 'CV. Asliya Travel', 'jenis' => 'APW', 'alamat' => 'Jl. Anggi, Teluk Lerong Ulu'],
            ['nama' => 'PT. Makna Utama Tour', 'jenis' => 'BPW & APW (Umroh/Haji)', 'alamat' => 'Jl. Merdeka No. 310, Sungai Pinang Dalam'],
            ['nama' => 'PT. Elsafa Berkah Utama', 'jenis' => 'BPW & APW (Umroh/Haji)', 'alamat' => 'Jl. KH. Wahid Hasyim II Gg. Mawar No. 100, Sempaja Timur'],
            ['nama' => 'PT. Hafidjah Tour', 'jenis' => 'BPW & APW (Umroh/Haji)', 'alamat' => 'Jl. Untung Suropati Gg. Mujahidin, Karang Asam Ulu'],
            ['nama' => 'PT. Taibah Semesta Wisata', 'jenis' => 'BPW & APW (Umroh/Haji)', 'alamat' => 'Jl. M. Yamin No. 82, Gunung Kelua'],
            ['nama' => 'PT. Dayakindo Kalimantan Utama', 'jenis' => 'BPW & APW (Umroh/Haji)', 'alamat' => 'Jl. Panglima Batur No. 35, Pasar Pagi'],
        ];

        $spaList = [
            ['nama' => 'Borneo SPA Samarinda', 'pemilik' => 'Yudha Aditya Nugraha', 'alamat' => 'Jl. Bhayangkara No. 58, Kel. Bugis, Samarinda Kota'],
            ['nama' => 'Majesty SPA & Leisure Club', 'pemilik' => 'Cenny Indah Geovani', 'alamat' => 'Jl. S. Parman, Komplek Mall Lembuswana Blok D29-30'],
            ['nama' => 'NEST Family Reflexology & SPA', 'pemilik' => 'Maya Sidarta', 'alamat' => 'Jl. Gatot Subroto No. 17 RT. 28, Kel. Bandara'],
            ['nama' => "Queen's Hearth Family Reflexology", 'pemilik' => 'Dedi Fahrudin', 'alamat' => 'Jl. Cempedak No. 05 Komp. Vorvo, Sidodadi'],
            ['nama' => 'Golden Butterfly SPA', 'pemilik' => 'Wahyu Abadi', 'alamat' => 'Jl. Imam Bonjol No. 08 RT. 20, Pelabuhan'],
            ['nama' => 'Flamboyan Massage & SPA', 'pemilik' => 'Fathurrizqi', 'alamat' => 'Jl. P. Banda No. 02, Karang Mumus'],
        ];

        $ekrafSubsektor = [
            ['nama' => 'Kuliner', 'jumlah' => 257],
            ['nama' => 'Seni Pertunjukan', 'jumlah' => 54],
            ['nama' => 'Kriya', 'jumlah' => 28],
            ['nama' => 'Fashion', 'jumlah' => 23],
            ['nama' => 'Musik', 'jumlah' => 6],
            ['nama' => 'Aplikasi, Arsitektur, Desain Interior, TV/Radio, Seni Rupa & Penerbitan', 'jumlah' => 6],
        ];

        $asosiasiList = [
            ['nama' => 'DPC Himpunan Pramuwisata Indonesia (HPI) Kota Samarinda', 'ketua' => 'Drs. H. Rustam', 'sk' => '045/SK/DPDHPIkaltim/XI/2022'],
            ['nama' => 'DPC PUTRI (Perhimpunan Usaha Taman Rekreasi Indonesia)', 'ketua' => 'Sheilla Achmad', 'sk' => '01/INT/C/SK/SEK/DPD/VII/2022'],
            ['nama' => 'BPC PHRI (Perhimpunan Hotel dan Restoran Indonesia) Samarinda', 'ketua' => 'Hj. Leny Marlina, SE', 'sk' => '0003/KPTS/BPD-PHRI/II/2021'],
        ];

        return view('layanan.statistik', [
            'totalDestinasi'   => Destinasi::published()->count(),
            'totalAgenda'      => Agenda::published()->count(),
            'totalHotel'       => Hotel::published()->count(),
            'top'              => Destinasi::published()->orderByDesc('ulasan')->take(5)->get(),
            'kunjunganBulanan' => $kunjunganBulanan,
            'totalWisnus'      => 682973,
            'totalWisman'      => 148,
            'totalKunjungan'   => 683121,
            'desaWisata'       => $desaWisata,
            'pokdarwis'        => $pokdarwis,
            'travelList'       => $travelList,
            'spaList'          => $spaList,
            'ekrafSubsektor'   => $ekrafSubsektor,
            'asosiasiList'     => $asosiasiList,
        ]);
    }

    public function kalkulator()
    {
        $destinasi = Destinasi::published()->orderBy('nama')->get()->map(function ($d) {
            preg_match_all('/\d[\d.]*/', (string) $d->harga, $m);
            $angka = collect($m[0])->map(fn ($x) => (int) str_replace('.', '', $x))->filter()->values();
            $tarif = $angka->first() ?? 0;

            return [
                'id'       => $d->id,
                'nama'     => $d->nama,
                'kategori' => $d->kategori,
                'icon'     => $d->icon ?: 'bi-geo-alt',
                'harga'    => $d->harga,
                'tarif'    => $tarif,
                'durasi'   => $d->durasi,
                'gambar'   => media_url($d->gambar, 'destinasi'),
                'rating'   => $d->rating ?? 0,
                'ulasan'   => $d->ulasan ?? 0,
                'alamat'   => $d->alamat,
                'url'      => route('destinasi.show', $d->slug),
            ];
        });

        $kategoriList = collect($destinasi)->pluck('kategori')->filter()->unique()->values();
        $hotels = Hotel::published()->orderByDesc('bintang')->orderBy('nama')->get();

        return view('layanan.kalkulator', compact('destinasi', 'kategoriList', 'hotels'));
    }

    public function hotel()
    {
        $hotels = Hotel::published()->orderByDesc('bintang')->orderBy('nama')->get();
        $bintangList = $hotels->pluck('bintang')->unique()->sortDesc()->values();

        return view('layanan.hotel', compact('hotels', 'bintangList'));
    }

    public function kalender()
    {
        $events = Agenda::published()->orderBy('tanggal_mulai')->get()->map(fn ($a) => [
            'id'             => $a->id,
            'nama'           => $a->nama,
            'mulai'          => $a->tanggal_mulai->format('Y-m-d'),
            'selesai'        => $a->tanggalAkhir()->format('Y-m-d'),
            'mulai_format'   => $a->tanggal_mulai->translatedFormat('d M Y'),
            'selesai_format' => $a->tanggalAkhir()->translatedFormat('d M Y'),
            'kat'            => $a->kategori,
            'icon'           => $a->icon ?: 'bi-calendar-event',
            'lokasi'         => $a->lokasi,
            'jam'            => $a->jam_mulai,
            'gambar'         => media_url($a->gambar, 'agenda'),
            'deskripsi'      => Str::limit(strip_tags((string) $a->deskripsi), 130),
            'penyelenggara'  => $a->penyelenggara,
            'url'            => route('agenda.show', $a->id),
        ])->values();

        $kategoriList = Agenda::published()->whereNotNull('kategori')->pluck('kategori')->filter()->unique()->values();

        return view('layanan.kalender', compact('events', 'kategoriList'));
    }

    public function itinerary()
    {
        $destinasi = Destinasi::published()->orderBy('nama')->get()->map(function ($d) {
            preg_match_all('/\d[\d.]*/', (string) $d->harga, $m);
            $angka = collect($m[0])->map(fn ($x) => (int) str_replace('.', '', $x))->filter()->values();
            $tarif = $angka->first() ?? 0;

            return [
                'id'       => $d->id,
                'nama'     => $d->nama,
                'kategori' => $d->kategori,
                'icon'     => $d->icon ?: 'bi-geo-alt',
                'harga'    => $d->harga,
                'tarif'    => $tarif,
                'durasi'   => $d->durasi,
                'alamat'   => $d->alamat,
                'jam'      => $d->jam,
                'gambar'   => media_url($d->gambar, 'destinasi'),
                'rating'   => $d->rating ?? 0,
                'url'      => route('destinasi.show', $d->slug),
            ];
        });

        $kategoriList = collect($destinasi)->pluck('kategori')->filter()->unique()->values();
        $hotels = Hotel::published()->orderByDesc('bintang')->orderBy('nama')->get();

        return view('layanan.itinerary', compact('destinasi', 'kategoriList', 'hotels'));
    }
}
