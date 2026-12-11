<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Destinasi;
use App\Models\Hotel;
use App\Models\Pesan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin Disporapar', 'email' => 'admin@disporapar.go.id', 'password' => Hash::make('Admin@2025'), 'role' => 'admin']);
        User::create(['name' => 'Tamu Wisatawan', 'email' => 'tamu@example.com', 'password' => Hash::make('Tamu@2025'), 'role' => 'tamu']);

        $destinasi = array (
  0 => 
  array (
    'nama' => 'Tepian Mahakam',
    'slug' => 'tepian-mahakam',
    'hotel_terdekat' => array (
  0 => 'Hotel Mercure Samarinda (1,1 km • Mulai Rp 680.000/malam)',
  1 => 'Swiss-Belhotel Borneo Samarinda (1,4 km • Mulai Rp 620.000/malam)',
  2 => 'Hotel Horison Samarinda (1,6 km • Mulai Rp 450.000/malam)',
),
    'kategori' => 'Wisata Alam',
    'gambar' => 'images-3-hdmgzp.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-geo-alt',
    'rating' => 4.8,
    'ulasan' => 125,
    'harga' => 'Gratis',
    'jam' => '24 Jam',
    'durasi' => '1-2 Jam',
    'alamat' => 'Jl. Gajah Mada, Samarinda',
    'maps' => NULL,
    'deskripsi' => 'Kawasan wisata populer di tepian Sungai Mahakam yang menjadi salah satu ikon Kota Samarinda.',
    'fasilitas' => 
    array (
      0 => 'Area Parkir',
      1 => 'Tempat Duduk',
      2 => 'Spot Foto',
      3 => 'Area Kuliner',
    ),
    'tips' => 'Datang pada sore hari untuk menikmati suasana matahari terbenam di tepian Sungai Mahakam.',
    'galeri_slug' => 'tepian-mahakam',
    'is_published' => true,
  ),
  1 => 
  array (
    'nama' => 'Islamic Center Samarinda',
    'slug' => 'islamic-center-samarinda',
    'hotel_terdekat' => array (
  0 => 'Hotel Bumi Senyiur Samarinda (2,1 km • Mulai Rp 590.000/malam)',
  1 => 'Hotel Mercure Samarinda (2,8 km • Mulai Rp 680.000/malam)',
  2 => 'Hotel Selyca Mulia Samarinda (3,2 km • Mulai Rp 540.000/malam)',
),
    'kategori' => 'Wisata Religi',
    'gambar' => 'unnamed-dqnqqc.webp',
    'foto_tambahan' => 
    array (
      0 => 'destinasi/646f2df1-c1d8-4157-923f-2160cab0f084.jpg',
      1 => 'destinasi/ddf23bc8-c557-49b9-a9b1-fc774571e8f3.jpg',
      2 => 'destinasi/45f39edd-486f-4fcb-902a-06c4f57fd653.jpg',
      3 => 'destinasi/44dd1e28-f131-48d8-ae9a-825fd952c54a.jpg',
      4 => 'destinasi/fdda5b34-3e5a-4bd9-94e8-2807249801b7.jpg',
      5 => 'destinasi/f39fab00-b25b-4307-8fbb-1aed12075688.jpg',
      6 => 'destinasi/10256273-439a-4f97-a55e-bbdb6fab617e.jpg',
      7 => 'destinasi/36978c03-e5e3-499e-a32c-38b6cd98b322.jpg',
    ),
    'icon' => 'bi-geo-alt',
    'rating' => 4.9,
    'ulasan' => 210,
    'harga' => 'Gratis',
    'jam' => '08.00-21.00',
    'durasi' => '1-2 Jam',
    'alamat' => 'Jl. Slamet Riyadi, Samarinda',
    'maps' => NULL,
    'deskripsi' => 'Masjid Islamic Center Samarinda merupakan salah satu landmark dan tujuan wisata religi di Kota Samarinda.',
    'fasilitas' => 
    array (
      0 => 'Area Parkir',
      1 => 'Tempat Ibadah',
      2 => 'Toilet',
      3 => 'Spot Foto',
    ),
    'tips' => 'Gunakan pakaian yang sopan dan menjaga ketertiban ketika berada di area masjid.',
    'galeri_slug' => 'tepian-mahakam',
    'is_published' => true,
  ),
  2 => 
  array (
    'nama' => 'Buddhist centre samarinda',
    'slug' => 'buddhist-centre-samarinda',
    'hotel_terdekat' => array (
  0 => 'Hotel Aston Samarinda (3,5 km • Mulai Rp 600.000/malam)',
  1 => 'Hotel Harris Samarinda (3,8 km • Mulai Rp 650.000/malam)',
  2 => 'Hotel Midtown Xpress Samarinda (2,9 km • Mulai Rp 380.000/malam)',
),
    'kategori' => 'Wisata Religi',
    'gambar' => 'destinasi/088fe9de-686e-4d5a-8600-c872e5280862.jpg',
    'foto_tambahan' => 
    array (
      0 => 'destinasi/14d4cbc3-b11a-4080-94ac-b0d6311ce849.jpg',
      1 => 'destinasi/0759bce7-654b-4b39-8ff4-50fe32666cb0.jpg',
      2 => 'destinasi/1fc8d04f-c339-4f24-bee8-fd1357e5b829.jpg',
      3 => 'destinasi/5d852fe5-d787-4455-a82d-48894ef78ab7.jpg',
      4 => 'destinasi/1ac62881-f3ae-4acf-afe6-ab91fb49fce9.jpg',
      5 => 'destinasi/c92ef1b3-dc9a-44ea-91a3-e0a99bc8490d.jpg',
      6 => 'destinasi/b66796cd-958e-4407-be4e-c096e3160ad2.jpg',
      7 => 'destinasi/40035560-5a8a-4c47-a1fd-a6968cee3c61.jpg',
    ),
    'icon' => 'bi-geo-alt',
    'rating' => 0.0,
    'ulasan' => 0,
    'harga' => 'Gratis',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Jl. D.I. Panjaitan No.68, RT.20, Mugirejo, Kec. Sungai Pinang, Kota Samarinda, Kalimantan Timur 75243',
    'maps' => NULL,
    'deskripsi' => 'Wisata Religi Yang Ada Di Samarinda',
    'fasilitas' => 
    array (
      0 => 'Area Parkir',
      1 => 'Tempat Duduk',
      2 => 'Spot Foto',
      3 => 'Area Kuliner',
    ),
    'tips' => NULL,
    'galeri_slug' => NULL,
    'is_published' => true,
  ),
  3 => 
  array (
    'nama' => 'Desa Budaya Pampang',
    'slug' => 'desa-budaya-pampang',
    'hotel_terdekat' => array (
  0 => 'Hotel Mesra Internasional Samarinda (16 km • Mulai Rp 420.000/malam)',
  1 => 'Fugo Hotel Samarinda (18 km • Mulai Rp 720.000/malam)',
  2 => 'Hotel Aston Samarinda (19 km • Mulai Rp 600.000/malam)',
),
    'kategori' => 'Wisata Budaya',
    'gambar' => 'images-5-cxqynz.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-geo-alt',
    'rating' => 4.8,
    'ulasan' => 18,
    'harga' => 'Gratis',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Jl. Wisata Budaya Pampang No. 32, Kelurahan Sungai Siring, Kecamatan Samarinda Utara, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Desa Budaya Pampang merupakan destinasi wisata budaya yang memperkenalkan kehidupan dan tradisi masyarakat Dayak Kenyah. Pengunjung dapat melihat rumah adat Lamin, pertunjukan tari tradisional, pakaian adat, serta berbagai kerajinan khas masyarakat setempat.',
    'fasilitas' => 
    array (
      0 => 'Rumah adat Lamin',
      1 => 'area pertunjukan',
      2 => 'area parkir',
      3 => 'pusat informasi',
      4 => 'kios kerajinan',
    ),
    'tips' => 'Usahakan datang pada hari Minggu saat pertunjukan budaya berlangsung. Hormati adat istiadat dan mintalah izin sebelum mengambil foto warga.',
    'galeri_slug' => 'wisata-budaya',
    'is_published' => true,
  ),
  4 => 
  array (
    'nama' => 'Kampung Tenun Samarinda',
    'slug' => 'kampung-tenun-samarinda',
    'hotel_terdekat' => array (
  0 => 'Hotel Harris Samarinda (2,0 km • Mulai Rp 650.000/malam)',
  1 => 'Swiss-Belhotel Borneo Samarinda (2,7 km • Mulai Rp 620.000/malam)',
  2 => 'Hotel Bumi Senyiur Samarinda (3,1 km • Mulai Rp 590.000/malam)',
),
    'kategori' => 'Wisata Budaya',
    'gambar' => 'whatsapp-image-2024-02-20-at-110454-hsfkwx.jpeg',
    'foto_tambahan' => 
    array (
      0 => 'destinasi/e78dc88d-5c53-42ab-b9ad-6d5242e16e6e.jpg',
      1 => 'destinasi/c7b7d87a-6590-40f0-9eee-17a9b722af59.jpg',
      2 => 'destinasi/e7f9822c-0133-4518-9194-a76e6f8dbd1d.jpg',
      3 => 'destinasi/14f742c6-5f79-4d34-a97a-5e0a987364f8.jpeg',
      4 => 'destinasi/716f906a-974e-48c3-9fda-073b40df1f58.webp',
      5 => 'destinasi/ffd630d1-90ab-4c5a-8de4-fb536b4ce784.jpg',
      6 => 'destinasi/a8cf0a74-3029-411d-9235-ec4709c00be3.jpg',
      7 => 'destinasi/e0c2d4fe-92fa-4b34-95bf-75e3b59b387a.jpg',
      8 => 'destinasi/481daa52-d115-4f90-8df6-820f98433f45.jpg',
    ),
    'icon' => 'bi-geo-alt',
    'rating' => 4.8,
    'ulasan' => 43,
    'harga' => 'Gratis',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Kelurahan Tenun, Kecamatan Samarinda Seberang, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'ampung Tenun merupakan sentra kerajinan Sarung Samarinda yang menjadi bagian penting dari identitas budaya kota. Pengunjung dapat melihat proses pembuatan sarung menggunakan alat tenun tradisional serta membeli produk hasil karya pengrajin lokal.',
    'fasilitas' => 
    array (
      0 => 'Rumah produksi tenun',
      1 => 'toko kerajinan',
      2 => 'area permukiman wisata',
      3 => 'pusat informasi',
    ),
    'tips' => 'atang pada siang hari saat aktivitas pengrajin berlangsung. Siapkan uang tunai jika ingin membeli produk tenun.',
    'galeri_slug' => 'wisata-budaya',
    'is_published' => true,
  ),
  5 => 
  array (
    'nama' => 'Air Terjun Tanah Merah',
    'slug' => 'air-terjun-tanah-merah',
    'hotel_terdekat' => array (
  0 => 'Hotel Mesra Internasional Samarinda (11 km • Mulai Rp 420.000/malam)',
  1 => 'Hotel Aston Samarinda (13 km • Mulai Rp 600.000/malam)',
  2 => 'Hotel Midtown Xpress Samarinda (12 km • Mulai Rp 380.000/malam)',
),
    'kategori' => 'Wisata Alam',
    'gambar' => '4-air-terjun-tanah-merah-undxyn.jpeg',
    'foto_tambahan' => 
    array (
      0 => 'destinasi/7f0d3a0e-8658-4657-8f13-176bf0108700.jpg',
      1 => 'destinasi/4a47e8e8-ed09-4cc5-a670-921a0911043d.jpg',
      2 => 'destinasi/40869a6d-a051-4f7f-8fb1-e6d71a80a6b9.jpg',
      3 => 'destinasi/230e1f00-7858-43b9-9020-2993c386cd44.jpg',
      4 => 'destinasi/510adf31-1702-4fa6-98c9-7ad1715c63fd.jpg',
      5 => 'destinasi/49ff53f1-f0b1-4d1c-bc18-b0dbebcd3843.jpg',
      6 => 'destinasi/1fe3e44f-1823-4de6-95c7-035dcc393c3b.jpg',
      7 => 'destinasi/ee6b1cb8-cc37-42f9-9384-ef1365f97da7.jpg',
      8 => 'destinasi/2ef13167-de56-4e8d-8041-29a6135fb4d5.jpg',
    ),
    'icon' => 'bi-geo-alt',
    'rating' => 4.6,
    'ulasan' => 30,
    'harga' => 'Gratis',
    'jam' => '08.00 - 16.00 WITA',
    'durasi' => '1 - 3 Jam',
    'alamat' => 'Kelurahan Tanah Merah, Kecamatan Samarinda Utara, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Air Terjun Tanah Merah merupakan destinasi wisata alam yang menawarkan suasana sejuk dan pemandangan air terjun di tengah lingkungan hijau. Tempat ini cocok untuk rekreasi keluarga dan menikmati keindahan alam.',
    'fasilitas' => 
    array (
      0 => 'rea parkir',
      1 => 'jalur pejalan kaki',
      2 => 'gazebo',
      3 => 'toilet',
      4 => 'area istirahat',
    ),
    'tips' => 'Gunakan alas kaki antiselip, hindari berenang saat arus deras, dan periksa kondisi cuaca sebelum berangkat.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  6 => 
  array (
    'nama' => 'Mahakam Lampion Garden',
    'slug' => 'mahakam-lampion-garden',
    'hotel_terdekat' => array (
  0 => 'Hotel Bumi Senyiur Samarinda (1,5 km • Mulai Rp 590.000/malam)',
  1 => 'Hotel Mercure Samarinda (1,8 km • Mulai Rp 680.000/malam)',
  2 => 'Fugo Hotel Samarinda (2,4 km • Mulai Rp 720.000/malam)',
),
    'kategori' => 'Wisata Kuliner',
    'gambar' => 'mahakam-lampion-garden-iz9mys.jpg',
    'foto_tambahan' => 
    array (
      0 => 'destinasi/355dc30e-07ba-4feb-8978-6f9d4c324c2b.jpg',
      1 => 'destinasi/39204420-7cdf-4b1c-83f8-a7118f619460.jpg',
      2 => 'destinasi/b242b8ea-826c-4b47-b6a1-1c4ed6acead7.jpg',
      3 => 'destinasi/6cab2004-844f-4bf6-a9e4-622d57c7f8fc.jpg',
      4 => 'destinasi/9acd5142-cfa3-4407-9ac7-b6a5099a0450.jpg',
      5 => 'destinasi/48d7e771-3cf0-4fe1-b4dc-eec9e5a9f597.jpg',
      6 => 'destinasi/c0a720f6-28f2-477a-9e6b-b5209a2020ec.jpg',
      7 => 'destinasi/40b80148-988a-4368-9894-22e9ec4b823d.jpg',
    ),
    'icon' => 'bi-geo-alt',
    'rating' => 5.0,
    'ulasan' => 115,
    'harga' => 'Gratis',
    'jam' => '17:00 24:00 WITA',
    'durasi' => '1 Jam',
    'alamat' => 'Jl. Slamet Riyadi No. 75, Kelurahan Karang Asam Ilir, Kecamatan Sungai Kunjang, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Mahakam Lampion Garden merupakan taman rekreasi dengan berbagai dekorasi lampion dan spot foto tematik. Destinasi ini menjadi pilihan wisata keluarga pada sore hingga malam hari dengan suasana menarik di kawasan tepi Sungai Mahakam.',
    'fasilitas' => 
    array (
      0 => 'Area parkir',
      1 => 'spot foto',
      2 => 'taman rekreasi',
      3 => 'toilet',
      4 => 'tempat ibadah',
      5 => 'pusat informasi',
    ),
    'tips' => 'Datang menjelang malam agar lampion terlihat lebih menarik. Bawa kamera atau ponsel untuk berfoto dan tetap awasi anak-anak.',
    'galeri_slug' => 'festival',
    'is_published' => true,
  ),
  7 => 
  array (
    'nama' => 'Kampung Ketupat',
    'slug' => 'kampung-ketupat',
    'hotel_terdekat' => array (
  0 => 'Hotel Harris Samarinda (1,8 km • Mulai Rp 650.000/malam)',
  1 => 'Swiss-Belhotel Borneo Samarinda (2,4 km • Mulai Rp 620.000/malam)',
  2 => 'Hotel Horison Samarinda (2,6 km • Mulai Rp 450.000/malam)',
),
    'kategori' => 'Wisata Budaya',
    'gambar' => 'images-6-2dlduq.jpg',
    'foto_tambahan' => 
    array (
      0 => 'destinasi/2d7f15f8-eb15-4c6c-bf49-16e2e3a22f37.jpg',
      1 => 'destinasi/867a157f-032a-4dea-88be-33048af4e699.jpg',
      2 => 'destinasi/c9ca776a-ac11-4f35-9a73-e8702cd75cde.jpg',
      3 => 'destinasi/f7fa504f-5e6c-4bd1-bb6b-c0b2a8fcc97c.jpg',
      4 => 'destinasi/b2926155-e0c0-4736-ab61-90ad4e332e92.jpg',
      5 => 'destinasi/c7dc87b1-d7c4-4254-9dd0-a66bff4ff349.jpg',
      6 => 'destinasi/d6a2a8c6-4109-45e4-824f-8c59a4696df3.jpeg',
      7 => 'destinasi/afa76e90-627d-4a93-9337-4a48e5beb9b8.jpg',
      8 => 'destinasi/6b6e5239-7775-4926-95ca-0cb902d6af6f.jpg',
    ),
    'icon' => 'bi-geo-alt',
    'rating' => 4.4,
    'ulasan' => 20,
    'harga' => 'Gratis',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Jl. Mangkupalas, Kelurahan Mesjid, Kecamatan Samarinda Seberang, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Kampung Ketupat merupakan destinasi wisata berbasis masyarakat yang dikenal dengan kerajinan ketupat dan suasana kampung wisata. Pengunjung dapat mengenal aktivitas warga, menikmati kuliner lokal, serta mengikuti kegiatan wisata edukasi yang ditawarkan pengelola.',
    'fasilitas' => 
    array (
      0 => 'Area parkir',
      1 => 'balai pertemuan',
      2 => 'kios suvenir',
      3 => 'tempat makan',
      4 => 'toilet umum',
      5 => 'mushola',
      6 => 'spot foto',
      7 => 'area wisata edukasi',
    ),
    'tips' => 'Datang pada pagi atau siang hari. Tanyakan kepada pengelola jika ingin mengikuti kegiatan edukasi atau melihat proses pembuatan ketupat.',
    'galeri_slug' => 'wisata-budaya',
    'is_published' => true,
  ),
  8 => 
  array (
    'nama' => 'Museum Kota Samarinda',
    'slug' => 'museum-kota-samarinda',
    'hotel_terdekat' => array (
  0 => 'Hotel Aston Samarinda (1,1 km • Mulai Rp 600.000/malam)',
  1 => 'Hotel Selyca Mulia Samarinda (1,3 km • Mulai Rp 540.000/malam)',
  2 => 'Hotel Midtown Xpress Samarinda (0,9 km • Mulai Rp 380.000/malam)',
),
    'kategori' => 'Wisata Budaya',
    'gambar' => 'images-7-ukzw8t.jpg',
    'foto_tambahan' => 
    array (
      0 => 'destinasi/5567852e-d36b-4e93-9b49-c3c915905014.jpg',
      1 => 'destinasi/5c80f4e0-4f66-47eb-944a-3d59137da638.jpg',
      2 => 'destinasi/deb6a74a-af04-4e1d-b900-1c492fc3fa29.jpg',
      3 => 'destinasi/b99152ed-b89d-458b-9917-a9e22c40a31d.jpg',
      4 => 'destinasi/4428df93-2881-4f7c-809f-87926b4ed268.jpg',
      5 => 'destinasi/df2fd797-609e-48d2-8b3e-e964856cef39.webp',
      6 => 'destinasi/058f353e-a4fe-4826-8e8c-efe2bfb3ac62.jpg',
      7 => 'destinasi/dd847f73-8efe-473d-bbfa-26e881d4ff0b.jpg',
      8 => 'destinasi/3a0166dc-18dc-47d1-af71-55d5bb97f66a.jpg',
    ),
    'icon' => 'bi-geo-alt',
    'rating' => 4.7,
    'ulasan' => 36,
    'harga' => 'Gratis',
    'jam' => '08.30 – 12.00',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Jl. Bhayangkara No. 1, Kecamatan Samarinda Kota, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Museum Kota Samarinda merupakan destinasi wisata sejarah dan edukasi yang menyimpan berbagai koleksi terkait perkembangan Kota Samarinda, budaya masyarakat, serta perjalanan sejarah daerah. Museum ini menjadi tempat yang tepat untuk mengenal identitas dan warisan budaya lokal.',
    'fasilitas' => 
    array (
      0 => 'Ruang pameran',
      1 => 'area informasi',
      2 => 'toilet',
      3 => 'area parkir (konfirmasi fasilitas terbaru)',
    ),
    'tips' => 'Datang pada hari kunjungan museum, ikuti aturan pengelola, dan tanyakan izin sebelum memotret koleksi tertentu.',
    'galeri_slug' => 'wisata-budaya',
    'is_published' => true,
  ),
  9 => 
  array (
    'nama' => 'Jungle Water World Samarinda',
    'slug' => 'jungle-water-world-samarinda',
    'hotel_terdekat' => array (
  0 => 'Fugo Hotel Samarinda (8,5 km • Mulai Rp 720.000/malam)',
  1 => 'Hotel Mesra Internasional Samarinda (9,2 km • Mulai Rp 420.000/malam)',
  2 => 'Hotel Aston Samarinda (10 km • Mulai Rp 600.000/malam)',
),
    'kategori' => 'Wisata Air',
    'gambar' => 'images-8-7haf92.jpg',
    'foto_tambahan' => 
    array (
      0 => 'destinasi/6800796b-90fa-4730-9b64-82f9dad1bbb7.jpg',
      1 => 'destinasi/f09bfc5d-7dbb-4293-8455-67a7847b8acd.jpg',
      2 => 'destinasi/63fe8d3a-8df7-4e62-a339-32b921e57ec9.jpg',
      3 => 'destinasi/bad5fe1d-f36e-4332-972d-85dd7fd7a461.jpg',
      4 => 'destinasi/2441eb43-5151-48d3-812d-d5dad4ac6457.jpg',
      5 => 'destinasi/2d4ba1e6-fff6-4dd6-9bec-57f5f05a289c.jpg',
      6 => 'destinasi/9b988e75-ebc7-45db-a7d5-500434553078.jpg',
      7 => 'destinasi/877036d0-7866-491f-9866-fa4dc1a86ac1.jpg',
      8 => 'destinasi/9273965e-b3a4-43bb-b6d2-09631471e752.jpg',
    ),
    'icon' => 'bi-geo-alt',
    'rating' => 4.6,
    'ulasan' => 35,
    'harga' => 'Gratis',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Jl. Poros Samarinda–Bontang Km. 24, Guntung Lai, Kelurahan Tanah Merah, Kecamatan Samarinda Utara, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Jungle Water World Samarinda merupakan destinasi wisata air dan rekreasi keluarga yang mengusung suasana alam bernuansa hutan. Pengunjung dapat menikmati berbagai wahana air, kolam renang, permainan outbound, serta aktivitas rekreasi yang cocok untuk anak-anak maupun orang dewasa. Tempat ini menjadi salah satu pilihan wisata keluarga di Samarinda saat akhir pekan dan musim liburan.',
    'fasilitas' => 
    array (
      0 => 'Kolam renang',
      1 => 'wahana air',
      2 => 'area outbound',
      3 => 'mini flying fox',
      4 => 'mini climbing wall',
      5 => 'tempat bilas',
      6 => 'toilet',
      7 => 'area parkir',
      8 => 'tempat istirahat',
    ),
    'tips' => 'Datang sejak pagi, gunakan pakaian renang yang sesuai, bawa pakaian ganti, dan selalu awasi anak-anak saat berada di kolam.',
    'galeri_slug' => 'festival',
    'is_published' => true,
  ),
  10 => 
  array (
    'nama' => 'Citra  Niaga Samarinda',
    'slug' => 'citra-niaga-samarinda',
    'hotel_terdekat' => array (
  0 => 'Swiss-Belhotel Borneo Samarinda (0,6 km • Mulai Rp 620.000/malam)',
  1 => 'Hotel Mercure Samarinda (0,9 km • Mulai Rp 680.000/malam)',
  2 => 'Hotel Horison Samarinda (0,8 km • Mulai Rp 450.000/malam)',
),
    'kategori' => 'Wisata Budaya',
    'gambar' => 'destinasi/31ef3fc9-21c5-44eb-84da-b5263710fd54.jpg',
    'foto_tambahan' => 
    array (
      0 => 'destinasi/fdad2fdd-19e9-4890-b140-3f2d7552afa8.jpg',
      1 => 'destinasi/b0f09cbc-f5ce-4c5e-8747-f2444c466704.jpg',
      2 => 'destinasi/c8b017c1-623d-439a-93c8-48bbe78fa188.jpg',
      3 => 'destinasi/4ae4fc9f-23e3-4dab-9f9b-539882844951.jpg',
      4 => 'destinasi/074c40d2-d280-405d-be1a-0cd83e304c34.jpg',
      5 => 'destinasi/23bab1ab-65d0-41c3-ae84-af4327d5976f.webp',
      6 => 'destinasi/bab5da38-c68b-4b52-a0d1-48c14eafa126.jpeg',
      7 => 'destinasi/294037e1-f341-4e55-bc9b-95b60480fecf.jpg',
      8 => 'destinasi/4df532f0-3af4-4bbc-b5f4-b14d98b34bb8.jpg',
    ),
    'icon' => 'bi-geo-alt',
    'rating' => 5.0,
    'ulasan' => 69,
    'harga' => '2000',
    'jam' => '08.00 - 24.00 WITA',
    'durasi' => '15 menit',
    'alamat' => 'Jl. Niaga Utara, Kelurahan Pelabuhan, Kecamatan Samarinda Kota, Kota Samarinda, Kalimantan Timur 75242',
    'maps' => NULL,
    'deskripsi' => 'Citra Niaga Samarinda merupakan salah satu kawasan wisata belanja dan ruang publik bersejarah yang menjadi ikon Kota Samarinda, Kalimantan Timur. Kawasan ini mulai dibangun pada tahun 1980-an dan resmi diresmikan pada 27 Agustus 1987. Citra Niaga dikenal sebagai pusat perdagangan yang menyediakan berbagai produk lokal, kerajinan tangan, cinderamata khas Kalimantan Timur, pakaian, serta aneka kuliner.

Keunikan Citra Niaga terletak pada perpaduan kawasan perdagangan, ruang terbuka, dan unsur arsitektur yang mencerminkan identitas budaya lokal. Pada tahun 1989, kawasan ini memperoleh Aga Khan Award for Architecture atas konsep pengembangan kawasan perkotaannya.

Setelah mengalami revitalisasi, Citra Niaga kembali dikembangkan sebagai ruang publik yang lebih nyaman bagi masyarakat dan wisatawan. Pengunjung dapat berjalan-jalan, berbelanja oleh-oleh, menikmati kuliner, bersantai, serta mengenal sejarah perkembangan perdagangan dan ekonomi kreatif di Kota Samarinda.',
    'fasilitas' => 
    array (
      0 => 'Area Parkir',
      1 => 'Jalur Pedestrian',
      2 => 'Ruang Terbuka Publik',
      3 => 'Tempat Duduk',
      4 => 'Pertokoan',
      5 => 'Kios UMKM',
      6 => 'Pusat Oleh-Oleh',
      7 => 'Area Kuliner',
      8 => 'Penerangan',
      9 => 'Toilet Umum',
    ),
    'tips' => '1. Waktu terbaik berkunjung adalah sore hingga malam hari untuk menikmati suasana kawasan.
2. Siapkan uang tunai untuk berbelanja di toko atau kios UMKM.
3. Jangan lewatkan kesempatan membeli cinderamata dan kerajinan khas Kalimantan Timur.
4. Gunakan pakaian yang nyaman untuk berjalan-jalan di kawasan pertokoan.
5. Jagalah kebersihan dan fasilitas umum selama berkunjung.
6. Jika ingin mengambil foto, manfaatkan area ruang terbuka dan sudut arsitektur kawasan sebagai latar belakang.
7. Perhatikan jam operasional masing-masing toko karena dapat berbeda-beda.',
    'galeri_slug' => 'wisata-budaya',
    'is_published' => true,
  ),
  11 => 
  array (
    'nama' => 'Goa Batu Gelap',
    'slug' => 'goa-batu-gelap',
    'hotel_terdekat' => array (
  0 => 'Hotel Mesra Internasional Samarinda (14 km • Mulai Rp 420.000/malam)',
  1 => 'Hotel Aston Samarinda (16 km • Mulai Rp 600.000/malam)',
  2 => 'Hotel Selyca Mulia Samarinda (17 km • Mulai Rp 540.000/malam)',
),
    'kategori' => 'Wisata Alam',
    'gambar' => 'destinasi/6b22d767-2a13-449b-bd1b-93179bc58603.jpg',
    'foto_tambahan' => 
    array (
      0 => 'destinasi/fe6957a5-10b8-4f20-b0fe-aa55071d056b.jpg',
      1 => 'destinasi/f3be3a2b-87a2-4a2e-a433-888e3298f81a.jpg',
      2 => 'destinasi/882d2c99-5f90-47bd-a4d6-c16e47ec6d33.jpg',
      3 => 'destinasi/90192f72-62a9-47cf-bd95-e71ad3841e2d.jpg',
      4 => 'destinasi/7483960c-73b2-4dc8-947e-4e8257a92628.jpg',
      5 => 'destinasi/79af6733-30db-47a1-8e41-78437a8cdf87.jpg',
      6 => 'destinasi/0a545cef-b3b3-42b0-8fc1-4839a8cf5b80.jpg',
      7 => 'destinasi/ebbfd4b0-6019-4c13-b4e7-1893dfd84852.jpg',
      8 => 'destinasi/706efd98-049c-44ab-b009-a9526f278214.jpg',
    ),
    'icon' => 'bi-geo-alt',
    'rating' => 4.7,
    'ulasan' => 6,
    'harga' => 'Gratis',
    'jam' => '08.00 - 16.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'desa Suka Maju, Kecamatan Tenggarong Seberang, Kabupaten Kutai Kartanegara, Provinsi Kalimantan Timur, Indonesia.',
    'maps' => NULL,
    'deskripsi' => 'dalah objek wisata gua yang terletak di desa Suka Maju, Kecamatan Tenggarong Seberang, Kabupaten Kutai Kartanegara, Provinsi Kalimantan Timur, Indonesia.[1] Gua Batu Gelap merupakan gua alam dengan litologinya berupa batu gamping, dan satuan batuan di dalamnya adalah Pamaluan Beds.[2] Sementara itu pada dinding-dinding gua terpampang stalagmit dan stalagtit, dan bahkan terdapat sungai bawah tanah yang melintasi di dalam gua Batu Gelap. Bentuk stalagmit yang terdapat di dalam gua bermacam-macam, ada yang berbentuk dolmen (meja batu), ada pula yang berbentuk menhir',
    'fasilitas' => 
    array (
      0 => 'Goa Batu gelap. Masih sangat asri',
    ),
    'tips' => 'Membawa Bekal Dan Menggunakan baju atau perlengkapan yg proper',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  12 => array (
    'nama' => 'Klenteng Thien Le Kong',
    'slug' => 'klenteng-thien-le-kong',
    'hotel_terdekat' => array (
      0 => 'Hotel Grand Kartika Samarinda (0,6 km • Mulai Rp 420.000/malam)',
      1 => 'Hotel Yello Samarinda (0,6 km • Mulai Rp 435.000/malam)',
      2 => 'Swiss-Belhotel Borneo Samarinda (0,9 km • Mulai Rp 620.000/malam)',
    ),
    'kategori' => 'Wisata Religi',
    'gambar' => 'destinasi/058f353e-a4fe-4826-8e8c-efe2bfb3ac62.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-geo-alt',
    'rating' => 4.7,
    'ulasan' => 24,
    'harga' => 'Gratis',
    'jam' => '07.00 - 18.00 WITA',
    'durasi' => '1 Jam',
    'alamat' => 'Jl. Yos Sudarso No. 21, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Klenteng Thien Le Kong merupakan destinasi wisata religi, spiritual, dan cagar budaya bersejarah di Kota Samarinda yang berdiri di kawasan Jalan Yos Sudarso dengan arsitektur khas Tionghoa.',
    'fasilitas' => array ('Area persembahyangan', 'Area parkir', 'Spot foto cagar budaya'),
    'tips' => 'Jaga ketenangan dan hormati pengunjung yang sedang beribadah.',
    'galeri_slug' => 'wisata-budaya',
    'is_published' => true,
  ),
  13 => array (
    'nama' => 'Rumah Ulin Arya',
    'slug' => 'rumah-ulin-arya',
    'hotel_terdekat' => array (
      0 => 'Hotel Puri Senyiur Samarinda (7,5 km • Mulai Rp 430.000/malam)',
      1 => 'Hotel Midtown Xpress Samarinda (8,2 km • Mulai Rp 380.000/malam)',
      2 => 'Hotel Mesra Internasional Samarinda (9,5 km • Mulai Rp 580.000/malam)',
    ),
    'kategori' => 'Wisata Alam',
    'gambar' => '4-air-terjun-tanah-merah-undxyn.jpeg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-tree',
    'rating' => 4.8,
    'ulasan' => 38,
    'harga' => '25000',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '2 - 3 Jam',
    'alamat' => 'Jl. Teluk Batu, RT. 20, Desa Bayur, Kec. Samarinda Utara, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Destinasi wisata alam, edukasi, dan rekreasi keluarga bernuansa kayu ulin dan taman hijau asri lengkap dengan restoran, wahana bermain, dan fasilitas MICE.',
    'fasilitas' => array ('Wisata Edukasi & Alam', 'Wahana rekreasi keluarga', 'Restoran & Cafe', 'Fasilitas MICE', 'Area parkir luas'),
    'tips' => 'Cocok dikunjungi bersama keluarga atau rombongan pada pagi hingga sore hari.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  14 => array (
    'nama' => 'Bumi Sempaja Waterpark',
    'slug' => 'bumi-sempaja-waterpark',
    'hotel_terdekat' => array (
      0 => 'Hotel Puri Senyiur Samarinda (2,4 km • Mulai Rp 430.000/malam)',
      1 => 'Hotel Midtown Xpress Samarinda (3,6 km • Mulai Rp 380.000/malam)',
      2 => 'Hotel Fox Lite Samarinda (3,8 km • Mulai Rp 440.000/malam)',
    ),
    'kategori' => 'Wisata Air',
    'gambar' => 'destinasi/7f0d3a0e-8658-4657-8f13-176bf0108700.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.6,
    'ulasan' => 29,
    'harga' => '35000',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '2 - 4 Jam',
    'alamat' => 'Jl. KH. Wahid Hasyim II, Sempaja Selatan, Kec. Samarinda Utara, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Wisata tirta dan taman air keluarga favorit di kawasan Sempaja yang dilengkapi wahana seluncuran air, kolam anak, serta area resort.',
    'fasilitas' => array ('Wahana air', 'Kolam renang anak & dewasa', 'Resort', 'Kantin', 'Area parkir'),
    'tips' => 'Gunakan pakaian renang yang nyaman dan bawa tabir surya.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  15 => array (
    'nama' => 'Taman Salma Shofa',
    'slug' => 'taman-salma-shofa',
    'hotel_terdekat' => array (
      0 => 'ICON City Hotel Samarinda (4,5 km • Mulai Rp 350.000/malam)',
      1 => 'Hotel Royal Park Samarinda (4,8 km • Mulai Rp 360.000/malam)',
      2 => 'Hotel Fox Lite Samarinda (5,2 km • Mulai Rp 440.000/malam)',
    ),
    'kategori' => 'Wisata Buatan',
    'gambar' => 'destinasi/4a47e8e8-ed09-4cc5-a670-921a0911043d.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-stars',
    'rating' => 4.6,
    'ulasan' => 21,
    'harga' => '25000',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '2 - 3 Jam',
    'alamat' => 'Jl. Kalan Loas Mugirejo RT. 17, Kec. Sungai Pinang, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Kawasan wisata buatan bernuansa edukasi dan rekreasi keluarga di Mugirejo yang memiliki kolam renang, gazebo, mini museum, dan ruang pertemuan berkapasitas 500 orang.',
    'fasilitas' => array ('Kolam renang', 'Gazebo', 'Mini museum', 'Ruang pertemuan 500 orang', 'Area parkir'),
    'tips' => 'Tersedia area gazebo yang nyaman untuk piknik keluarga.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  16 => array (
    'nama' => 'Naureen Mini Garden',
    'slug' => 'naureen-mini-garden',
    'hotel_terdekat' => array (
      0 => 'Hotel Puri Senyiur Samarinda (3,1 km • Mulai Rp 430.000/malam)',
      1 => 'Hotel Midtown Xpress Samarinda (4,2 km • Mulai Rp 380.000/malam)',
      2 => 'Hotel Aston Samarinda (5,8 km • Mulai Rp 600.000/malam)',
    ),
    'kategori' => 'Wisata Buatan',
    'gambar' => 'destinasi/40869a6d-a051-4f7f-8fb1-e6d71a80a6b9.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-flower1',
    'rating' => 4.5,
    'ulasan' => 16,
    'harga' => '15000',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Jl. Bersama / Padat Karya, Kel. Sempaja Utara, Kec. Samarinda Utara, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Taman wisata buatan dan edukasi di Sempaja Utara yang menawarkan taman bunga warna-warni, terapi ikan, edukasi ternak lebah kelulut, serta gazebo santai.',
    'fasilitas' => array ('Taman bunga', 'Terapi ikan', 'Edukasi lebah kelulut', 'Gazebo'),
    'tips' => 'Datang pagi atau sore hari untuk pencahayaan foto taman bunga terbaik.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  17 => array (
    'nama' => 'Kebun Ndesa',
    'slug' => 'kebun-ndesa',
    'hotel_terdekat' => array (
      0 => 'Hotel Midtown Xpress Samarinda (8,5 km • Mulai Rp 380.000/malam)',
      1 => 'Hotel Mesra Internasional Samarinda (9,8 km • Mulai Rp 580.000/malam)',
      2 => 'Hotel Puri Senyiur Samarinda (9,0 km • Mulai Rp 430.000/malam)',
    ),
    'kategori' => 'Wisata Buatan',
    'gambar' => 'destinasi/230e1f00-7858-43b9-9020-2993c386cd44.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-tree',
    'rating' => 4.6,
    'ulasan' => 19,
    'harga' => '20000',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '2 Jam',
    'alamat' => 'Jl. Merapi / Jl. Citanduy RT. 14, Kel. Tanah Merah, Kec. Samarinda Utara, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Destinasi agrowisata, wisata buatan, dan wahana air bernuansa pedesaan di Tanah Merah dengan kolam renang, kolam pemancingan, taman bunga, dan gazebo.',
    'fasilitas' => array ('Kolam renang', 'Kolam bilas', 'Gazebo', 'Pemancingan', 'Taman Bunga'),
    'tips' => 'Bawa pakaian ganti bila berencana berenang di area kolam.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  18 => array (
    'nama' => 'Jessica Waterpark',
    'slug' => 'jessica-waterpark',
    'hotel_terdekat' => array (
      0 => 'Hotel Harris Samarinda (4,2 km • Mulai Rp 650.000/malam)',
      1 => 'Hotel Fugo Samarinda (4,5 km • Mulai Rp 720.000/malam)',
      2 => 'Hotel Tranz Mav Samarinda (4,8 km • Mulai Rp 550.000/malam)',
    ),
    'kategori' => 'Wisata Air',
    'gambar' => 'destinasi/510adf31-1702-4fa6-98c9-7ad1715c63fd.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.7,
    'ulasan' => 31,
    'harga' => '35000',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '2 - 4 Jam',
    'alamat' => 'Komplek Perumahan Pesona Mahakam, Kel. Harapan Baru, Kec. Loa Janan Ilir, Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Taman rekreasi air populer di Samarinda Seberang/Loa Janan Ilir yang memiliki kolam arus, gazebo keluarga, kantin, serta hiburan live music saat akhir pekan.',
    'fasilitas' => array ('Kolam arus', 'Gazebo', 'Kantin', 'Live music weekend', 'Area parkir'),
    'tips' => 'Akhir pekan tersedia live music yang meriah untuk keluarga.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  19 => array (
    'nama' => 'Wonderland Samarinda',
    'slug' => 'wonderland-samarinda',
    'hotel_terdekat' => array (
      0 => 'Hotel Harris Samarinda (5,5 km • Mulai Rp 650.000/malam)',
      1 => 'Hotel Fugo Samarinda (5,8 km • Mulai Rp 720.000/malam)',
      2 => 'Swiss-Belhotel Borneo Samarinda (6,4 km • Mulai Rp 620.000/malam)',
    ),
    'kategori' => 'Wisata Buatan',
    'gambar' => 'destinasi/49ff53f1-f0b1-4d1c-bc18-b0dbebcd3843.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-stars',
    'rating' => 4.7,
    'ulasan' => 27,
    'harga' => '30000',
    'jam' => '09.00 - 18.00 WITA',
    'durasi' => '2 - 3 Jam',
    'alamat' => 'Jl. Padat Karya RT. 18, Kel. Handil Bhakti, Kec. Palaran, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Taman rekreasi tematik dan edukasi di Palaran dengan beragam wahana seru seperti Kampung Sakura, Dino Forest, Rainbow Slide, bom-bom car, kereta mini monorel, dan kolam renang.',
    'fasilitas' => array ('Kampung Sakura', 'Dino Forest', 'Rainbow Slide', 'Kereta mini monorel', 'Kolam renang'),
    'tips' => 'Siapkan kamera untuk berfoto di spot Kampung Sakura dan Dino Forest.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  20 => array (
    'nama' => 'Kapal Wisata Pesut Bentong',
    'slug' => 'kapal-wisata-pesut-bentong',
    'hotel_terdekat' => array (
      0 => 'Swiss-Belhotel Borneo Samarinda (0,5 km • Mulai Rp 620.000/malam)',
      1 => 'Hotel Mercure Samarinda (0,8 km • Mulai Rp 680.000/malam)',
      2 => 'Hotel Grand Kartika Samarinda (0,7 km • Mulai Rp 420.000/malam)',
    ),
    'kategori' => 'Wisata Air',
    'gambar' => 'destinasi/1fe3e44f-1823-4de6-95c7-035dcc393c3b.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.8,
    'ulasan' => 22,
    'harga' => '30000',
    'jam' => '16.00 - 21.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Dermaga Mahakam Ilir, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Wisata susur Sungai Mahakam menggunakan kapal wisata Pesut Bentong dari Dermaga Mahakam Ilir sambil menikmati panorama jembatan dan senja Kota Tepian.',
    'fasilitas' => array ('Kapal wisata bertingkat', 'Pelampung keselamatan', 'Dek terbuka', 'Kantin kapal'),
    'tips' => 'Jadwal pelayaran paling diminati adalah saat senja menjelang malam.',
    'galeri_slug' => 'tepian-mahakam',
    'is_published' => true,
  ),
  21 => array (
    'nama' => 'Kapal Wisata Pesut Mahkota',
    'slug' => 'kapal-wisata-pesut-mahkota',
    'hotel_terdekat' => array (
      0 => 'Swiss-Belhotel Borneo Samarinda (0,5 km • Mulai Rp 620.000/malam)',
      1 => 'Hotel Mercure Samarinda (0,8 km • Mulai Rp 680.000/malam)',
      2 => 'Hotel Ibis Samarinda (0,8 km • Mulai Rp 480.000/malam)',
    ),
    'kategori' => 'Wisata Air',
    'gambar' => 'destinasi/ee6b1cb8-cc37-42f9-9384-ef1365f97da7.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.8,
    'ulasan' => 25,
    'harga' => '30000',
    'jam' => '16.00 - 21.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Dermaga Mahakam Ilir, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Layanan kapal wisata susur Sungai Mahakam dari Dermaga Mahakam Ilir yang menawarkan pengalaman berlayar santai melintasi ikon-ikon tepian sungai Samarinda.',
    'fasilitas' => array ('Kapal wisata', 'Dek panorama', 'Alat keselamatan', 'Pemandu pelayaran'),
    'tips' => 'Datang 20 menit sebelum keberangkatan untuk memilih tempat duduk di dek atas.',
    'galeri_slug' => 'tepian-mahakam',
    'is_published' => true,
  ),
  22 => array (
    'nama' => 'Masjid Shiratal Mustaqim',
    'slug' => 'masjid-shiratal-mustaqim',
    'hotel_terdekat' => array (
      0 => 'Hotel Harris Samarinda (2,1 km • Mulai Rp 650.000/malam)',
      1 => 'Swiss-Belhotel Borneo Samarinda (2,6 km • Mulai Rp 620.000/malam)',
      2 => 'Hotel Bumi Senyiur Samarinda (3,0 km • Mulai Rp 590.000/malam)',
    ),
    'kategori' => 'Wisata Religi',
    'gambar' => 'destinasi/2ef13167-de56-4e8d-8041-29a6135fb4d5.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-moon-stars',
    'rating' => 4.9,
    'ulasan' => 33,
    'harga' => 'Gratis',
    'jam' => '04.30 - 22.00 WITA',
    'durasi' => '1 Jam',
    'alamat' => 'Jl. P. Bendahara RT. 07, Kel. Masjid, Kec. Samarinda Seberang, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Masjid tertua di Kota Samarinda (berdiri tahun 1881) yang dibangun menggunakan konstruksi kayu ulin bersejarah, beratap limas, dan berdekatan dengan Kampung Tenun.',
    'fasilitas' => array ('Bangunan masjid kayu ulin', 'Teras & ruang sholat', 'Papan informasi sejarah', 'Tempat wudhu & parkir'),
    'tips' => 'Kenakan pakaian sopan dan padukan kunjungan dengan Kampung Tenun di sekitarnya.',
    'galeri_slug' => 'wisata-budaya',
    'is_published' => true,
  ),
  23 => array (
    'nama' => 'Pemandian Serayu Lestari',
    'slug' => 'pemandian-serayu-lestari',
    'hotel_terdekat' => array (
      0 => 'Hotel Midtown Xpress Samarinda (8,8 km • Mulai Rp 380.000/malam)',
      1 => 'Hotel Puri Senyiur Samarinda (9,4 km • Mulai Rp 430.000/malam)',
      2 => 'Hotel Mesra Internasional Samarinda (10,2 km • Mulai Rp 580.000/malam)',
    ),
    'kategori' => 'Wisata Air',
    'gambar' => 'destinasi/074c40d2-d280-405d-be1a-0cd83e304c34.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.7,
    'ulasan' => 28,
    'harga' => '35000',
    'jam' => '09.00 - 17.00 WITA',
    'durasi' => '2 - 4 Jam',
    'alamat' => 'Jl. Serayu No. 24, Kel. Tanah Merah (Poros Samarinda - Bontang), Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Wisata tirta unggulan di Kalimantan Timur yang dikenal memiliki wahana kolam ombak serta kolam renang dewasa dan anak-anak di kawasan Tanah Merah.',
    'fasilitas' => array ('Kolam renang dewasa', 'Kolam ombak anak & keluarga', 'Gazebo', 'Kantin', 'Parkir luas'),
    'tips' => 'Cek jadwal operasional kolam ombak di lokasi agar tidak terlewat.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  24 => array (
    'nama' => 'Teras Langit',
    'slug' => 'teras-langit',
    'hotel_terdekat' => array (
      0 => 'Hotel Puri Senyiur Samarinda (4,2 km • Mulai Rp 430.000/malam)',
      1 => 'Hotel Verona Samarinda (4,8 km • Mulai Rp 370.000/malam)',
      2 => 'Hotel Amaris Samarinda (5,1 km • Mulai Rp 330.000/malam)',
    ),
    'kategori' => 'Wisata Alam',
    'gambar' => 'destinasi/0759bce7-654b-4b39-8ff4-50fe32666cb0.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-tree',
    'rating' => 4.6,
    'ulasan' => 14,
    'harga' => '15000',
    'jam' => '07.00 - 12.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Jl. Suryanata, Kel. Bukit Pinang, Kec. Samarinda Ulu, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Wisata alam danau rintisan di Bukit Pinang dengan panorama terbuka, kafe santai, dan wahana olahraga air serta ATV.',
    'fasilitas' => array ('Panorama danau', 'Cafe', 'Water sport & ATV', 'Area parkir'),
    'tips' => 'Kunjungi pada pagi hari untuk udara sejuk dan pemandangan terbaik.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  25 => array (
    'nama' => 'Pemancingan Jukut Etam',
    'slug' => 'pemancingan-jukut-etam',
    'hotel_terdekat' => array (
      0 => 'Hotel Midtown Xpress Samarinda (10,5 km • Mulai Rp 380.000/malam)',
      1 => 'Hotel Puri Senyiur Samarinda (11,2 km • Mulai Rp 430.000/malam)',
      2 => 'Hotel Mesra Internasional Samarinda (12,0 km • Mulai Rp 580.000/malam)',
    ),
    'kategori' => 'Wisata Buatan',
    'gambar' => 'destinasi/088fe9de-686e-4d5a-8600-c872e5280862.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.5,
    'ulasan' => 12,
    'harga' => '15000',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '2 Jam',
    'alamat' => 'Jl. Joyomulyo Gang Wisata, Lubuk Sawah, Lempake RT. 37, Samarinda Utara.',
    'maps' => NULL,
    'deskripsi' => 'Destinasi pemancingan keluarga dan pemandian di kawasan Lempake yang dilengkapi kolam renang, area pemancingan luas, serta kafe.',
    'fasilitas' => array ('Kolam renang', 'Area pemancingan', 'Cafe', 'Gazebo'),
    'tips' => 'Dapat membawa peralatan pancing sendiri atau menyewa di lokasi.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  26 => array (
    'nama' => 'Citraland Waterpark',
    'slug' => 'citraland-waterpark',
    'hotel_terdekat' => array (
      0 => 'Hotel Royal Park Samarinda (2,3 km • Mulai Rp 360.000/malam)',
      1 => 'ICON City Hotel Samarinda (2,8 km • Mulai Rp 350.000/malam)',
      2 => 'Hotel Fox Lite Samarinda (3,1 km • Mulai Rp 440.000/malam)',
    ),
    'kategori' => 'Wisata Air',
    'gambar' => 'destinasi/10256273-439a-4f97-a55e-bbdb6fab617e.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.7,
    'ulasan' => 23,
    'harga' => '45000',
    'jam' => '11.00 - 16.00 WITA',
    'durasi' => '2 - 3 Jam',
    'alamat' => 'Jl. DI Panjaitan, Perumahan Citraland City, Kec. Sungai Pinang, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Taman air modern di kawasan Citraland City Samarinda dengan fasilitas waterboom, kiddy pool, dan arena bermain keluarga.',
    'fasilitas' => array ('Kolam renang / waterboom', 'Kiddy pool', 'Match pool & dry pool', 'Kamar bilas'),
    'tips' => 'Perhatikan jam operasional yang dimulai pukul 11.00 WITA.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  27 => array (
    'nama' => 'Kayyisa Waterpark',
    'slug' => 'kayyisa-waterpark',
    'hotel_terdekat' => array (
      0 => 'Hotel Puri Senyiur Samarinda (4,0 km • Mulai Rp 430.000/malam)',
      1 => 'Hotel Midtown Xpress Samarinda (4,5 km • Mulai Rp 380.000/malam)',
      2 => 'Hotel Royal Park Samarinda (4,7 km • Mulai Rp 360.000/malam)',
    ),
    'kategori' => 'Wisata Air',
    'gambar' => 'destinasi/14d4cbc3-b11a-4080-94ac-b0d6311ce849.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.5,
    'ulasan' => 11,
    'harga' => '25000',
    'jam' => '08.00 - 17.00 WITA',
    'durasi' => '2 Jam',
    'alamat' => 'Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Wahana wisata air ramah keluarga di Kota Samarinda yang cocok untuk rekreasi anak-anak maupun rombongan sekolah.',
    'fasilitas' => array ('Kolam renang keluarga', 'Gazebo', 'Kamar bilas', 'Area parkir'),
    'tips' => 'Cocok dikunjungi pada pagi hari bersama anak-anak.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  28 => array (
    'nama' => 'Pemancingan Tjius Palace',
    'slug' => 'pemancingan-tjius-palace',
    'hotel_terdekat' => array (
      0 => 'Hotel Diamond Samarinda (3,2 km • Mulai Rp 285.000/malam)',
      1 => 'Hotel Grand Sawit Samarinda (4,1 km • Mulai Rp 295.000/malam)',
      2 => 'Hotel Mercure Samarinda (4,6 km • Mulai Rp 680.000/malam)',
    ),
    'kategori' => 'Wisata Buatan',
    'gambar' => 'destinasi/1ac62881-f3ae-4acf-afe6-ab91fb49fce9.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.6,
    'ulasan' => 15,
    'harga' => 'Gratis',
    'jam' => '08.00 - 20.00 WITA',
    'durasi' => '2 - 3 Jam',
    'alamat' => 'Jl. Sultan Sulaiman No. 06, Kec. Sambutan, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Kawasan wisata keluarga dan kolam pemancingan Galatama maupun kiloan di Sambutan dengan suasana santai dan fasilitas kuliner.',
    'fasilitas' => array ('Kolam pemancingan Galatama', 'Pemancingan kiloan', 'Area wisata keluarga', 'Resto & parkir'),
    'tips' => 'Tersedia pilihan pemancingan kiloan bagi pengunjung pemula maupun keluarga.',
    'galeri_slug' => 'kuliner',
    'is_published' => true,
  ),
  29 => array (
    'nama' => 'Bukit Steling',
    'slug' => 'bukit-steling',
    'hotel_terdekat' => array (
      0 => 'Hotel Diamond Samarinda (2,2 km • Mulai Rp 285.000/malam)',
      1 => 'Swiss-Belhotel Borneo Samarinda (3,2 km • Mulai Rp 620.000/malam)',
      2 => 'Hotel Mercure Samarinda (3,5 km • Mulai Rp 680.000/malam)',
    ),
    'kategori' => 'Wisata Alam',
    'gambar' => 'destinasi/1fc8d04f-c339-4f24-bee8-fd1357e5b829.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-tree',
    'rating' => 4.8,
    'ulasan' => 26,
    'harga' => '10000',
    'jam' => '06.00 - 21.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Kel. Selili / Sungai Dama, Kec. Samarinda Ilir, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Wisata alam perbukitan dengan titik pandang puncak 117 mdpl yang menyuguhkan panorama Kota Samarinda dan aliran Sungai Mahakam dari ketinggian.',
    'fasilitas' => array ('View Point 117 mdpl', 'Gazebo & warung', 'Musholla', 'Area camping'),
    'tips' => 'Waktu terbaik berkunjung adalah saat matahari terbit atau senja.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  30 => array (
    'nama' => 'Tebing Lonceng',
    'slug' => 'tebing-lonceng',
    'hotel_terdekat' => array (
      0 => 'Hotel Harris Samarinda (3,4 km • Mulai Rp 650.000/malam)',
      1 => 'Swiss-Belhotel Borneo Samarinda (3,8 km • Mulai Rp 620.000/malam)',
      2 => 'Hotel Mercure Samarinda (4,1 km • Mulai Rp 680.000/malam)',
    ),
    'kategori' => 'Wisata Alam',
    'gambar' => 'destinasi/2441eb43-5151-48d3-812d-d5dad4ac6457.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-tree',
    'rating' => 4.7,
    'ulasan' => 18,
    'harga' => '15000',
    'jam' => '08.00 - 22.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Jl. Dwikora, Mangkupelas, Kec. Samarinda Seberang, Kota Samarinda.',
    'maps' => NULL,
    'deskripsi' => 'Destinasi wisata alam tebing di Samarinda Seberang dengan spot foto berlatar Sungai Mahakam, villa, kantin, musholla, dan area bersantai.',
    'fasilitas' => array ('Spot foto view Sungai Mahakam', 'Villa', 'Kantin', 'Musholla & toilet'),
    'tips' => 'Kunjungi menjelang sore untuk menikmati pemandangan lampu kota dan sungai.',
    'galeri_slug' => 'wisata-alam',
    'is_published' => true,
  ),
  31 => array (
    'nama' => 'Kapal Wisata Pesut Kita',
    'slug' => 'kapal-wisata-pesut-kita',
    'hotel_terdekat' => array (
      0 => 'Swiss-Belhotel Borneo Samarinda (0,5 km • Mulai Rp 620.000/malam)',
      1 => 'Hotel Mercure Samarinda (0,8 km • Mulai Rp 680.000/malam)',
      2 => 'Hotel Horison Samarinda (0,9 km • Mulai Rp 450.000/malam)',
    ),
    'kategori' => 'Wisata Air',
    'gambar' => 'destinasi/294037e1-f341-4e55-bc9b-95b60480fecf.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.7,
    'ulasan' => 17,
    'harga' => '30000',
    'jam' => '16.00 - 21.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Dermaga Mahakam Ilir, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Wisata susur Sungai Mahakam yang dikelola masyarakat melalui Dermaga Mahakam Ilir untuk menikmati keindahan tepian kota dari atas air.',
    'fasilitas' => array ('Kapal wisata', 'Dek duduk', 'Pelampung keselamatan'),
    'tips' => 'Cocok untuk wisata keluarga dan rombongan pada sore hari.',
    'galeri_slug' => 'tepian-mahakam',
    'is_published' => true,
  ),
  32 => array (
    'nama' => 'Kapal Wisata Pesut Mahakam',
    'slug' => 'kapal-wisata-pesut-mahakam',
    'hotel_terdekat' => array (
      0 => 'Swiss-Belhotel Borneo Samarinda (0,5 km • Mulai Rp 620.000/malam)',
      1 => 'Hotel Mercure Samarinda (0,8 km • Mulai Rp 680.000/malam)',
      2 => 'Hotel Ibis Samarinda (0,8 km • Mulai Rp 480.000/malam)',
    ),
    'kategori' => 'Wisata Air',
    'gambar' => 'destinasi/e78dc88d-5c53-42ab-b9ad-6d5242e16e6e.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.7,
    'ulasan' => 13,
    'harga' => '30000',
    'jam' => '16.00 - 21.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Dermaga Mahakam Ilir, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Armada kapal wisata susur Sungai Mahakam yang melayani rute wisata tepian sungai dan jembatan ikonik Kota Samarinda.',
    'fasilitas' => array ('Kapal wisata', 'Area duduk nyaman', 'Peralatan keselamatan'),
    'tips' => 'Tiba lebih awal di Dermaga Mahakam Ilir saat akhir pekan.',
    'galeri_slug' => 'tepian-mahakam',
    'is_published' => true,
  ),
  33 => array (
    'nama' => 'Kapal Wisata Silaq Maran',
    'slug' => 'kapal-wisata-silaq-maran',
    'hotel_terdekat' => array (
      0 => 'Swiss-Belhotel Borneo Samarinda (0,5 km • Mulai Rp 620.000/malam)',
      1 => 'Hotel Mercure Samarinda (0,8 km • Mulai Rp 680.000/malam)',
      2 => 'Hotel Grand Kartika Samarinda (0,7 km • Mulai Rp 420.000/malam)',
    ),
    'kategori' => 'Wisata Air',
    'gambar' => 'destinasi/7f0d3a0e-8658-4657-8f13-176bf0108700.jpg',
    'foto_tambahan' => NULL,
    'icon' => 'bi-water',
    'rating' => 4.8,
    'ulasan' => 19,
    'harga' => '30000',
    'jam' => '16.00 - 21.00 WITA',
    'durasi' => '1 - 2 Jam',
    'alamat' => 'Dermaga Mahakam Ilir, Kota Samarinda, Kalimantan Timur.',
    'maps' => NULL,
    'deskripsi' => 'Kapal wisata susur Sungai Mahakam dari Dermaga Mahakam Ilir yang populer sebagai wisata sungai edukatif dan hiburan senja di Samarinda.',
    'fasilitas' => array ('Kapal wisata', 'Dek panorama', 'Alat keselamatan'),
    'tips' => 'Nikmati suasana malam Sungai Mahakam dengan lampu kota yang indah.',
    'galeri_slug' => 'tepian-mahakam',
    'is_published' => true,
  ),
);
        foreach ($destinasi as $d) {
            Destinasi::create($d);
        }

        $berita = array (
  0 => 
  array (
    'judul' => 'Festival Pesona Wisata Samarinda 2026 Resmi Dibuka',
    'slug' => 'festival-pesona-wisata-2026',
    'kategori' => 'Berita',
    'gambar' => 'berita-1.jpg',
    'icon' => 'bi-newspaper',
    'ringkasan' => 'Festival tahunan yang menampilkan kekayaan budaya, kuliner, dan destinasi wisata Kota Samarinda.',
    'konten' => '<p>Festival Pesona Wisata Samarinda 2026 resmi dibuka oleh Walikota Samarinda di kawasan Tepian Mahakam.</p>',
    'views' => 392,
    'is_published' => true,
    'created_at' => '2026-10-07 15:57:45',
    'updated_at' => '2026-11-24 14:50:17',
  ),
  1 => 
  array (
    'judul' => 'Potensi Wisata Kota Samarinda Terus Dikembangkan',
    'slug' => 'potensi-wisata-samarinda',
    'kategori' => 'Festival',
    'gambar' => 'images-4-pvapm4.jpg',
    'icon' => 'bi-newspaper',
    'ringkasan' => 'Pengembangan sektor pariwisata menjadi salah satu upaya meningkatkan daya tarik Kota Samarinda.',
    'konten' => '<p>Kota Samarinda memiliki berbagai potensi wisata alam, budaya, dan religi yang terus dikembangkan.</p>',
    'views' => 219,
    'is_published' => true,
    'created_at' => '2026-10-07 15:57:45',
    'updated_at' => '2026-11-24 14:03:05',
  ),
  2 => 
  array (
    'judul' => 'Mengenal Kekayaan Wisata Budaya Samarinda',
    'slug' => 'wisata-budaya-samarinda',
    'kategori' => 'Berita',
    'gambar' => 'berita-3.jpg',
    'icon' => 'bi-newspaper',
    'ringkasan' => 'Berbagai budaya lokal menjadi bagian penting dari daya tarik pariwisata Kota Samarinda.',
    'konten' => '<p>Wisata budaya Samarinda memiliki berbagai tradisi dan kesenian yang menarik untuk dikunjungi.</p>',
    'views' => 179,
    'is_published' => true,
    'created_at' => '2026-10-07 15:57:45',
    'updated_at' => '2026-11-05 17:40:01',
  ),
  3 => 
  array (
    'judul' => 'Sepekan Gelar Seni Taman Budaya 2026 Hadirkan Festival Kudungga dan Pameran Seni di Samarinda',
    'slug' => 'sepekan-gelar-seni-taman-budaya-2026-hadirkan-festival-kudungga-dan-pameran-seni-di-samarinda',
    'kategori' => 'Umum',
    'gambar' => 'berita/8853f65c-c59b-4381-978a-f08e7b9b716e.jpg',
    'icon' => 'bi-newspaper',
    'ringkasan' => 'Sepekan Gelar Seni Taman Budaya 2026 Hadirkan Festival Kudungga dan Pameran Seni di Samarinda',
    'konten' => 'Kegiatan Sepekan Gelar Seni Taman Budaya 2026 resmi dibuka di Samarinda pada 23 November 2026. Menghadirkan Festival Kudungga, pameran seni lukis, dan pentas musik daerah, kegiatan ini menjadi wadah bagi seniman lokal untuk memperkenalkan kekayaan seni dan budaya Kalimantan Timur kepada masyarakat.',
    'views' => 8,
    'is_published' => true,
    'created_at' => '2026-11-24 14:53:43',
    'updated_at' => '2026-11-24 14:53:43',
  ),
  4 => 
  array (
    'judul' => 'Festival Kemilau Kaltim 2026 Kembali Hadir, Pamerkan Potensi Kreatif Daerah di Samarinda',
    'slug' => 'festival-kemilau-kaltim-2026-kembali-hadir-pamerkan-potensi-kreatif-daerah-di-samarinda',
    'kategori' => 'Festival',
    'gambar' => 'berita/307f8481-04e6-4a71-8666-5a23cd1bd8df.jpg',
    'icon' => 'bi-newspaper',
    'ringkasan' => 'Festival Kemilau Kaltim 2026 kembali diselenggarakan pada 20–29 November 2026 di kawasan Mal Lembuswana Samarinda. Kegiatan ini menghadirkan berbagai pertunjukan seni, budaya, kuliner, serta produk UMKM lokal sebagai upaya memperkenalkan potensi ekonomi kreatif Kalimantan Timur kepada masyarakat.',
    'konten' => 'SAMARINDA – Festival Kemilau Kalimantan Timur (Kaltim) 2026 kembali hadir sebagai salah satu kegiatan yang mendukung promosi pariwisata dan pengembangan ekonomi kreatif di Kalimantan Timur. Setelah sempat tidak diselenggarakan selama beberapa tahun, festival ini kembali memberikan ruang bagi masyarakat dan pelaku industri kreatif untuk memperkenalkan potensi daerah.

Festival Kemilau Kaltim 2026 berlangsung pada 20 hingga 29 November 2026 di kawasan parkir Mal Lembuswana, Kota Samarinda. Kegiatan ini menghadirkan berbagai pertunjukan seni, pameran, kuliner khas daerah, serta produk unggulan dari pelaku Usaha Mikro, Kecil, dan Menengah (UMKM).

Penyelenggaraan festival ini menjadi kesempatan bagi para pelaku ekonomi kreatif untuk menampilkan hasil karya dan produk mereka kepada masyarakat luas. Berbagai produk lokal dari kabupaten dan kota di Kalimantan Timur turut diperkenalkan sebagai bentuk promosi potensi daerah.

Kepala Dinas Pariwisata Provinsi Kalimantan Timur, Muhammad Faisal, menyampaikan bahwa Festival Kemilau Kaltim merupakan wadah bagi pelaku ekonomi kreatif untuk mengembangkan kreativitas sekaligus memperluas peluang pemasaran produk lokal.

Festival ini juga menjadi bagian dari upaya pemerintah dalam memperkuat sektor ekonomi kreatif, khususnya bidang kuliner, seni, dan budaya. Melalui kegiatan tersebut, masyarakat dapat mengenal lebih dekat keberagaman budaya dan kreativitas yang dimiliki Kalimantan Timur.

Selain menjadi tempat promosi produk UMKM, festival ini diharapkan mampu meningkatkan daya tarik wisata daerah. Kehadiran berbagai pertunjukan dan pameran dapat menjadi alternatif kegiatan wisata bagi masyarakat maupun pengunjung dari luar daerah.

Pemerintah Provinsi Kalimantan Timur berharap Festival Kemilau Kaltim dapat kembali berkembang menjadi agenda tahunan yang memberikan manfaat berkelanjutan bagi pelaku usaha, komunitas seni, serta sektor pariwisata.

Melalui kegiatan ini, Kalimantan Timur menunjukkan bahwa potensi daerah tidak hanya berasal dari sumber daya alam, tetapi juga dari kekayaan budaya, kreativitas masyarakat, dan produk ekonomi kreatif yang memiliki peluang untuk terus dikembangkan.

Dengan adanya kolaborasi antara pemerintah, pelaku UMKM, komunitas seni, dan masyarakat, Festival Kemilau Kaltim 2026 diharapkan dapat memperkuat identitas daerah sekaligus mendukung pertumbuhan pariwisata dan ekonomi kreatif di Kalimantan Timur.',
    'views' => 2,
    'is_published' => true,
    'created_at' => '2026-11-24 14:56:13',
    'updated_at' => '2026-11-30 14:40:33',
  ),
  5 => 
  array (
    'judul' => 'Kaltim QRISperience 2026 Catat 16.508 Transaksi QRIS dengan Nilai Rp363,8 Juta',
    'slug' => 'kaltim-qrisperience-2026-catat-16508-transaksi-qris-dengan-nilai-rp3638-juta',
    'kategori' => 'Program',
    'gambar' => 'berita/19f590b8-e3db-4778-b0f8-25f1315de3e1.jpg',
    'icon' => 'bi-newspaper',
    'ringkasan' => 'Kegiatan Kaltim QRISperience 2026 yang berlangsung di Samarinda berhasil mencatat 16.508 transaksi QRIS dengan total nilai mencapai Rp363,8 juta selama tiga hari penyelenggaraan. Kegiatan ini turut mendorong digitalisasi UMKM dan memperluas penggunaan pembayaran nontunai di Kalimantan Timur.',
    'konten' => 'SAMARINDA – Kegiatan Kaltim QRISperience 2026 berhasil mencatatkan pencapaian positif dalam mendorong perkembangan ekonomi digital di Kalimantan Timur. Selama tiga hari penyelenggaraan pada 13–15 November 2026, kegiatan ini mencatat sebanyak 16.508 transaksi menggunakan Quick Response Code Indonesian Standard (QRIS) dengan total nilai transaksi mencapai Rp363.824.898.

Kegiatan yang diselenggarakan oleh Kantor Perwakilan Bank Indonesia Provinsi Kalimantan Timur ini berlangsung di GOR Segiri, Kota Samarinda. Acara tersebut menjadi salah satu upaya memperkenalkan dan meningkatkan penggunaan sistem pembayaran digital di tengah masyarakat.

Selain meningkatkan transaksi digital, kegiatan ini juga berhasil mendorong penambahan 28 merchant baru QRIS. Pencapaian tersebut menunjukkan semakin luasnya penerimaan pelaku usaha terhadap teknologi pembayaran nontunai.

Selama kegiatan berlangsung, masyarakat mendapatkan kesempatan untuk mengenal dan mencoba secara langsung berbagai layanan pembayaran digital. Pengunjung juga dapat memanfaatkan berbagai layanan dari tenant perbankan dan perusahaan teknologi finansial.

Tidak hanya berfokus pada transaksi perdagangan, Kaltim QRISperience 2026 juga menghadirkan layanan pembayaran Pajak Bumi dan Bangunan Perdesaan dan Perkotaan (PBB-P2) serta Pajak Kendaraan Bermotor (PKB) secara nontunai melalui kerja sama dengan pemerintah daerah.

Kegiatan ini turut menyediakan layanan penukaran uang koin yang mencatatkan total nilai penukaran sebesar Rp8,4 juta. Berbagai aktivitas tersebut menjadi bagian dari upaya meningkatkan literasi keuangan dan membiasakan masyarakat menggunakan layanan digital.

Pengembangan sistem pembayaran digital memiliki peran penting bagi pelaku UMKM, khususnya dalam meningkatkan kemudahan transaksi, memperluas jangkauan pelanggan, dan mendukung pengelolaan usaha yang lebih modern.

Melalui Kaltim QRISperience 2026, Bank Indonesia bersama pemerintah daerah dan berbagai mitra berharap ekosistem ekonomi digital di Kalimantan Timur dapat terus berkembang secara inklusif dan berkelanjutan.

Keberhasilan kegiatan ini juga menjadi peluang untuk memperkuat hubungan antara sektor ekonomi kreatif, UMKM, dan pariwisata. Pemanfaatan teknologi digital diharapkan dapat membantu pelaku usaha lokal meningkatkan daya saing serta memberikan pengalaman transaksi yang lebih mudah bagi wisatawan maupun masyarakat.

Dengan kolaborasi berbagai pihak, digitalisasi ekonomi di Kalimantan Timur diharapkan terus berkembang dan memberikan manfaat nyata bagi pertumbuhan ekonomi daerah.',
    'views' => 14,
    'is_published' => true,
    'created_at' => '2026-11-24 14:57:25',
    'updated_at' => '2026-11-24 14:57:25',
  ),
  6 => 
  array (
    'judul' => 'SMAS Band Raih Juara Pertama Kompetisi Band & Jingle QRISperience 2026 di Samarinda',
    'slug' => 'smas-band-raih-juara-pertama-kompetisi-band-jingle-qrisperience-2026-di-samarinda',
    'kategori' => 'Festival',
    'gambar' => 'berita/783b36d9-0c2d-4fff-b2d2-18d534ca437c.jpg',
    'icon' => 'bi-newspaper',
    'ringkasan' => 'SMAS Band berhasil meraih juara pertama dalam kompetisi Band & Jingle QRISperience 2026 yang berlangsung di kawasan GOR Segiri, Samarinda, pada 15 November 2026. Prestasi tersebut diraih melalui penampilan lagu Merah Putih dan menjadi bukti kreativitas generasi muda dalam mengembangkan seni musik di Kalimantan Timur.',
    'konten' => 'SAMARINDA – Grup musik SMAS Band berhasil meraih juara pertama dalam kompetisi Band & Jingle QRISperience 2026 yang diselenggarakan di kawasan GOR Segiri, Kota Samarinda, Minggu (15/11/2026).

Kemenangan tersebut diraih setelah SMAS Band menampilkan lagu Merah Putih yang dipopulerkan oleh grup musik Cokelat. Penampilan mereka berhasil menarik perhatian penonton dan mengungguli empat grup musik lainnya yang turut berkompetisi dalam ajang tersebut.

Kompetisi ini merupakan salah satu rangkaian kegiatan Kaltim QRISperience 2026 yang diselenggarakan sebagai wadah bagi generasi muda untuk menunjukkan bakat, kreativitas, dan kemampuan dalam bidang seni musik.

Dalam kompetisi tersebut, lima grup musik berhasil melaju ke babak final, yaitu SMAS Band, Four Guys, NEURONIX, Silent Project, dan Pulse of Symphony (POS). Seluruh peserta menampilkan kemampuan terbaik mereka melalui pertunjukan musik secara langsung di hadapan pengunjung.

Berdasarkan hasil penilaian, posisi juara kedua berhasil diraih oleh Four Guys, sedangkan Silent Project menempati posisi ketiga. Sementara itu, NEURONIX memperoleh juara harapan pertama dan Pulse of Symphony mendapatkan juara harapan kedua.

Penyerahan penghargaan kepada para pemenang dilakukan oleh Kepala Perwakilan Bank Indonesia Provinsi Kalimantan Timur, Jajang Hermawan, pada Minggu malam setelah seluruh rangkaian penampilan selesai dilaksanakan.

Selain kompetisi musik, QRISperience 2026 juga menghadirkan berbagai kegiatan menarik lainnya, seperti turnamen Mobile Legends, lomba lari 5K dan 10K, serta hiburan musik yang dapat dinikmati masyarakat.

Penyelenggaraan kompetisi ini memberikan kesempatan bagi komunitas dan kelompok musik lokal untuk memperkenalkan karya serta mengembangkan potensi mereka di bidang industri kreatif.

Kegiatan seperti ini juga memiliki peran penting dalam mendukung pengembangan ekonomi kreatif, khususnya subsektor musik yang menjadi salah satu bagian dari industri kreatif di Indonesia.

Melalui ajang kompetisi tersebut, diharapkan semakin banyak generasi muda di Kalimantan Timur yang berani menunjukkan kemampuan, menghasilkan karya, serta berpartisipasi dalam berbagai kegiatan seni dan budaya.

Dukungan terhadap komunitas kreatif dan penyelenggaraan kegiatan seni di Samarinda diharapkan dapat memperkuat ekosistem ekonomi kreatif sekaligus menjadikan Kota Samarinda sebagai salah satu pusat kegiatan seni dan kreativitas di Kalimantan Timur.',
    'views' => 1,
    'is_published' => true,
    'created_at' => '2026-11-24 14:58:25',
    'updated_at' => '2026-11-24 14:59:53',
  ),
  7 => 
  array (
    'judul' => 'Festival Kudungga 2026 Resmi Dibuka, Angkat Kekayaan Seni dan Budaya Kalimantan Timur',
    'slug' => 'festival-kudungga-2026-resmi-dibuka-angkat-kekayaan-seni-dan-budaya-kalimantan-timur',
    'kategori' => 'Festival',
    'gambar' => 'berita/0a879e07-35ae-4311-b53f-d3f8d8f49cae.jpg',
    'icon' => 'bi-newspaper',
    'ringkasan' => 'Festival Kudungga 2026 resmi dibuka pada 23 November 2026 di UPTD Taman Budaya Provinsi Kalimantan Timur, Samarinda. Kegiatan ini menjadi bagian dari Sepekan Gelar Seni yang menghadirkan pertunjukan tari tradisional, pameran seni lukis, dan pentas musik daerah sebagai upaya melestarikan budaya serta mengembangkan kreativitas generasi muda.',
    'konten' => 'SAMARINDA – Kekayaan seni dan budaya Kalimantan Timur kembali mendapat ruang untuk berkembang melalui penyelenggaraan Festival Kudungga 2026. Kegiatan ini resmi dibuka pada Senin, 23 November 2026, di UPTD Taman Budaya Provinsi Kalimantan Timur, Kota Samarinda.

Festival Kudungga merupakan bagian dari rangkaian kegiatan Sepekan Gelar Seni 2026 yang diselenggarakan sebagai bentuk dukungan pemerintah terhadap pelestarian dan pengembangan kebudayaan daerah. Kegiatan ini juga menjadi wadah bagi para seniman, komunitas budaya, serta generasi muda untuk menampilkan kreativitas dan kemampuan mereka dalam bidang seni.

Pembukaan Festival Kudungga berlangsung meriah dengan penampilan tari topeng klasik keraton yang menarik perhatian para undangan. Pertunjukan tersebut menjadi salah satu gambaran kekayaan tradisi seni yang masih dijaga dan diwariskan oleh masyarakat Kalimantan Timur.

Festival Kudungga menghadirkan pertunjukan seni tari yang terbagi dalam dua kategori, yaitu Pedalaman dan Pesisir. Kedua kategori tersebut memberikan kesempatan bagi berbagai kelompok seni untuk memperkenalkan karakteristik dan keunikan budaya dari masing-masing wilayah.

Selain pertunjukan tari, rangkaian Sepekan Gelar Seni 2026 juga menghadirkan pameran seni lukis. Kegiatan ini menjadi ruang bagi para perupa untuk menampilkan karya visual yang menggambarkan berbagai gagasan, kreativitas, kehidupan, dan kebudayaan daerah.

Tidak hanya itu, pentas seni musik daerah Kalimantan Timur turut menjadi bagian dari kegiatan tersebut. Pertunjukan musik ini diharapkan dapat memperkenalkan kekayaan musik tradisional kepada masyarakat sekaligus menjaga keberlangsungannya di tengah perkembangan musik modern.

Penyelenggaraan Festival Kudungga juga memberikan kesempatan kepada generasi muda untuk lebih mengenal kesenian tradisional. Melalui keterlibatan komunitas dan kelompok seni, nilai-nilai budaya daerah dapat terus diwariskan kepada generasi berikutnya.

Pengembangan kegiatan seni dan budaya memiliki hubungan erat dengan sektor pariwisata dan ekonomi kreatif. Pertunjukan budaya dapat menjadi daya tarik wisata yang memperkenalkan identitas suatu daerah kepada pengunjung dari berbagai wilayah.

Dengan adanya Festival Kudungga 2026, Pemerintah Provinsi Kalimantan Timur berharap Taman Budaya dapat terus berkembang menjadi ruang publik yang produktif bagi para seniman dan masyarakat.

Melalui kegiatan ini, seni dan budaya Kalimantan Timur diharapkan semakin dikenal luas, kreativitas masyarakat semakin berkembang, serta potensi budaya daerah dapat dimanfaatkan sebagai salah satu kekuatan dalam mendukung kemajuan pariwisata dan ekonomi kreatif.',
    'views' => 0,
    'is_published' => true,
    'created_at' => '2026-11-24 14:59:47',
    'updated_at' => '2026-11-24 14:59:47',
  ),
  8 => 
  array (
    'judul' => 'Kaltim Andalkan Lima Atraksi Budaya Unggulan untuk Menarik Wisatawan Nasional',
    'slug' => 'kaltim-andalkan-lima-atraksi-budaya-unggulan-untuk-menarik-wisatawan-nasional',
    'kategori' => 'Festival',
    'gambar' => 'berita/97698691-cbcb-41a3-8319-a4673213e00d.jpg',
    'icon' => 'bi-newspaper',
    'ringkasan' => 'Dinas Pariwisata Kalimantan Timur mengandalkan lima atraksi budaya unggulan untuk memperkuat promosi pariwisata daerah melalui program Karisma Event Nusantara. Berbagai kegiatan budaya tersebut diharapkan mampu meningkatkan daya tarik wisata, memperkenalkan identitas daerah, serta mendorong pertumbuhan ekonomi kreatif masyarakat.',
    'konten' => 'SAMARINDA – Pemerintah Provinsi Kalimantan Timur terus berupaya memperkuat promosi pariwisata daerah melalui pengembangan berbagai atraksi budaya unggulan. Salah satu langkah yang dilakukan adalah mengikutsertakan kegiatan budaya daerah dalam program Karisma Event Nusantara (KEN).

Dinas Pariwisata Provinsi Kalimantan Timur mengandalkan lima atraksi budaya unggulan yang telah berhasil melewati tahapan seleksi administrasi dan kurasi konten untuk masuk dalam program tersebut.

Karisma Event Nusantara merupakan program yang bertujuan memperkenalkan berbagai kegiatan pariwisata berbasis festival dan budaya dari berbagai daerah di Indonesia. Melalui program ini, kegiatan daerah memiliki kesempatan untuk mendapatkan perhatian lebih luas dari wisatawan domestik maupun mancanegara.

Kalimantan Timur memiliki kekayaan budaya yang beragam, mulai dari tradisi masyarakat adat, pertunjukan seni, hingga berbagai festival yang masih dilestarikan oleh masyarakat. Kekayaan tersebut menjadi potensi penting dalam pengembangan sektor pariwisata daerah.

Berbagai kegiatan budaya yang diselenggarakan secara rutin dapat menjadi daya tarik wisata sekaligus sarana memperkenalkan identitas masyarakat Kalimantan Timur kepada pengunjung.

Selain memberikan pengalaman wisata, festival budaya juga membuka peluang bagi pelaku usaha lokal untuk mengembangkan produk ekonomi kreatif. Kehadiran wisatawan dalam kegiatan tersebut dapat memberikan dampak positif bagi sektor kuliner, kerajinan, transportasi, serta usaha masyarakat di sekitar lokasi kegiatan.

Pemerintah daerah juga terus mendorong keterlibatan komunitas seni, pelaku budaya, dan masyarakat dalam pengembangan kegiatan pariwisata. Kolaborasi tersebut diperlukan agar penyelenggaraan festival tidak hanya menjadi kegiatan hiburan, tetapi juga memberikan manfaat ekonomi dan sosial bagi masyarakat.

Pengembangan atraksi budaya menjadi salah satu strategi untuk memperkuat daya saing destinasi wisata Kalimantan Timur. Dengan mengangkat keunikan tradisi dan kesenian lokal, daerah dapat memiliki identitas wisata yang berbeda dibandingkan wilayah lainnya.

Melalui keikutsertaan dalam Karisma Event Nusantara, Kalimantan Timur diharapkan semakin dikenal sebagai daerah yang memiliki potensi wisata budaya yang beragam.

Upaya ini sekaligus menjadi bagian dari pengembangan pariwisata berkelanjutan dengan tetap menjaga nilai-nilai tradisi, melestarikan kebudayaan, dan meningkatkan kesejahteraan masyarakat lokal.',
    'views' => 48,
    'is_published' => true,
    'created_at' => '2026-11-24 15:02:00',
    'updated_at' => '2026-11-24 15:02:07',
  ),
);
        foreach ($berita as $b) {
            $createdAt = $b['created_at'];
            $updatedAt = $b['updated_at'];
            unset($b['created_at'], $b['updated_at']);
            $m = new Berita($b);
            $m->created_at = $createdAt;
            $m->updated_at = $updatedAt;
            $m->save();
        }

        $agenda = array (
  0 => 
  array (
    'nama' => 'Festival Mahakam',
    'lokasi' => 'Tepian Mahakam',
    'tanggal_mulai' => '2026-11-01',
    'tanggal_selesai' => '2026-11-03',
    'jam_mulai' => '08:00:00',
    'kategori' => 'Festival',
    'icon' => 'bi-calendar-event',
    'deskripsi' => 'Festival budaya dan pariwisata yang menampilkan berbagai kegiatan seni dan budaya Kota Samarinda.',
    'penyelenggara' => 'DISPORAPAR Kota Samarinda',
    'kontak' => 'DISPORAPAR Kota Samarinda',
    'gambar' => 'festival-mahakam.jpg',
    'is_published' => true,
  ),
  1 => 
  array (
    'nama' => 'Pawai Budaya Samarinda',
    'lokasi' => 'Pusat Kota Samarinda',
    'tanggal_mulai' => '2026-12-20',
    'tanggal_selesai' => '2026-12-21',
    'jam_mulai' => '08:00:00',
    'kategori' => 'Budaya',
    'icon' => 'bi-calendar-event',
    'deskripsi' => 'Kegiatan pawai budaya yang menampilkan keberagaman seni dan budaya masyarakat Samarinda.',
    'penyelenggara' => 'DISPORAPAR Kota Samarinda',
    'kontak' => 'DISPORAPAR Kota Samarinda',
    'gambar' => 'festival-budaya.jpg',
    'is_published' => true,
  ),
  2 => 
  array (
    'nama' => 'Nobar Pertandingan Timnas Indonesia',
    'lokasi' => 'Balaikota Samarinda, Teras Samarinda',
    'tanggal_mulai' => '2026-11-03',
    'tanggal_selesai' => '2026-11-04',
    'jam_mulai' => '00:00:08',
    'kategori' => 'Festival',
    'icon' => 'bi-calendar-event',
    'deskripsi' => 'Nobar Pertandingan Timnas Indonesia',
    'penyelenggara' => 'Dinas Pemuda Olahraga Dan Pariwisata Kota Samarinda',
    'kontak' => '082252551698',
    'gambar' => 'images-4-s9jnbo.jpg',
    'is_published' => true,
  ),
  3 => 
  array (
    'nama' => 'Festival Kuliner Tepian Mahakam',
    'lokasi' => 'Tepian Mahakam, Samarinda',
    'tanggal_mulai' => '2027-01-16',
    'tanggal_selesai' => '2027-01-18',
    'jam_mulai' => '15:00:00',
    'kategori' => 'Kuliner',
    'icon' => 'bi-calendar-event',
    'deskripsi' => 'Festival kuliner khas Kalimantan Timur yang menghadirkan puluhan tenant UMKM, demo masak tradisional, dan hiburan musik di tepian Sungai Mahakam.',
    'penyelenggara' => 'DISPORAPAR Kota Samarinda',
    'kontak' => '(0541) 741-680',
    'gambar' => 'images-9-yyhytm.jpg',
    'is_published' => true,
  ),
);
        foreach ($agenda as $a) {
            Agenda::create($a);
        }

        Pesan::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi.santoso@example.com',
            'subjek' => 'Informasi Jadwal Kunjungan Desa Budaya Pampang',
            'isi' => 'Selamat siang Admin Disporapar. Saya berencana berkunjung ke Desa Budaya Pampang akhir pekan ini bersama keluarga. Apakah pertunjukan tari tradisional Dayak masih rutin diadakan setiap hari Minggu pukul 14.00 WITA?',
            'dibaca' => false,
        ]);
        Pesan::create([
            'nama' => 'Siti Rahmawati',
            'email' => 'siti.rahmawati@example.com',
            'subjek' => 'Pendaftaran Tenant UMKM Festival Kuliner',
            'isi' => 'Halo, saya pelaku UMKM kuliner amplang dan kue tradisional Samarinda. Bagaimana prosedur dan syarat pendaftaran tenant untuk mengikuti agenda Festival Kuliner Tepian Mahakam mendatang?',
            'dibaca' => true,
        ]);

        foreach (config('pariwisata.hotels', []) as $h) {
            Hotel::create([
                'nama'               => $h['nama'],
                'slug'               => $h['slug'],
                'bintang'            => $h['bintang'] ?? 3,
                'harga'              => $h['harga'] ?? 400000,
                'harga_label'        => $h['harga_label'] ?? ('Mulai Rp ' . number_format((int) ($h['harga'] ?? 400000), 0, ',', '.') . ' / malam'),
                'area'               => $h['area'] ?? null,
                'alamat'             => $h['alamat'] ?? '-',
                'kontak'             => $h['kontak'] ?? null,
                'kamar'              => $h['kamar'] ?? null,
                'gambar'             => $h['gambar'] ?? null,
                'deskripsi'          => $h['deskripsi'] ?? null,
                'fasilitas'          => $h['fasilitas'] ?? [],
                'destinasi_terdekat' => $h['destinasi_terdekat'] ?? null,
                'is_published'       => true,
            ]);
        }
    }
}
