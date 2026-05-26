<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku as Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [

            // ===================== FIKSI =====================

            [
                'judul'        => 'Bedebah di Ujung Tanduk',
                'penulis'      => 'Tere Liye',
                'penerbit'     => 'Sabak Grip',
                'tahun_terbit' => 2021,
                'kategori'     => 'Fiksi',
                'isbn'         => '9786239607401',
                'stok'         => 5,
                'deskripsi'    => 'Novel thriller politik dan ekonomi tentang Thomas yang kembali terjebak dalam konspirasi besar.',
                'cover'        => 'foto/cover/1.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Hujan',
                'penulis'      => 'Tere Liye',
                'penerbit'     => 'Gramedia',
                'tahun_terbit' => 2016,
                'kategori'     => 'Fiksi',
                'isbn'         => '9786020324784',
                'stok'         => 5,
                'deskripsi'    => 'Kisah tentang kehilangan, cinta, dan kenangan di masa depan setelah bencana besar.',
                'cover'        => 'foto/cover/2.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Hansel dan Gretel',
                'penulis'      => 'Brothers Grimm',
                'penerbit'     => 'Erlangga',
                'tahun_terbit' => 2015,
                'kategori'     => 'Fiksi',
                'isbn'         => '9786022981002',
                'stok'         => 4,
                'deskripsi'    => 'Dongeng klasik tentang dua saudara yang tersesat di hutan dan menemukan rumah penyihir.',
                'cover'        => 'foto/cover/3.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Perahu Kertas',
                'penulis'      => 'Dee Lestari',
                'penerbit'     => 'Bentang Pustaka',
                'tahun_terbit' => 2009,
                'kategori'     => 'Fiksi',
                'isbn'         => '9789791227788',
                'stok'         => 5,
                'deskripsi'    => 'Perjalanan cinta dan mimpi Kugy serta Keenan dalam menemukan arti hidup.',
                'cover'        => 'foto/cover/4.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Bukan Hatinya',
                'penulis'      => 'Prilly Latuconsina',
                'penerbit'     => 'Loveable',
                'tahun_terbit' => 2020,
                'kategori'     => 'Fiksi',
                'isbn'         => '9786230000001',
                'stok'         => 4,
                'deskripsi'    => 'Novel romantis tentang cinta yang hadir di waktu yang salah.',
                'cover'        => 'foto/cover/fiks.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Until I Gain',
                'penulis'      => 'Fetty Simbara',
                'penerbit'     => 'Loveable',
                'tahun_terbit' => 2022,
                'kategori'     => 'Fiksi',
                'isbn'         => '9786230000002',
                'stok'         => 4,
                'deskripsi'    => 'Cerita perjuangan cinta dan menerima luka masa lalu.',
                'cover'        => 'foto/cover/fiksi.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'About You',
                'penulis'      => 'Tere Liye',
                'penerbit'     => 'Sabak Grip',
                'tahun_terbit' => 2022,
                'kategori'     => 'Fiksi',
                'isbn'         => '9786230000003',
                'stok'         => 4,
                'deskripsi'    => 'Novel tentang pencarian jati diri dan misteri masa lalu.',
                'cover'        => 'foto/cover/fiksii.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'We Say Goodbye',
                'penulis'      => 'Ayin',
                'penerbit'     => 'Romancious',
                'tahun_terbit' => 2021,
                'kategori'     => 'Fiksi',
                'isbn'         => '9786230000004',
                'stok'         => 3,
                'deskripsi'    => 'Novel drama romantis tentang perpisahan dan kenangan cinta.',
                'cover'        => 'foto/cover/fiksiii.png',
                'status'       => 'tersedia',
            ],

            // ===================== NON-FIKSI =====================

            [
                'judul'        => 'Filosofi Teras',
                'penulis'      => 'Henry Manampiring',
                'penerbit'     => 'Kompas',
                'tahun_terbit' => 2018,
                'kategori'     => 'Non-Fiksi',
                'isbn'         => '9789797099806',
                'stok'         => 5,
                'deskripsi'    => 'Pengenalan filsafat Stoik untuk menghadapi kehidupan modern.',
                'cover'        => 'foto/cover/non-fiksi2.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'You Are a Badass',
                'penulis'      => 'Jen Sincero',
                'penerbit'     => 'Running Press',
                'tahun_terbit' => 2013,
                'kategori'     => 'Non-Fiksi',
                'isbn'         => '9780762447695',
                'stok'         => 4,
                'deskripsi'    => 'Buku pengembangan diri untuk membangun rasa percaya diri dan sukses.',
                'cover'        => 'foto/cover/non-fiksi1.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Habibie & Ainun',
                'penulis'      => 'B.J. Habibie',
                'penerbit'     => 'THC Mandiri',
                'tahun_terbit' => 2010,
                'kategori'     => 'Non-Fiksi',
                'isbn'         => '9786230000005',
                'stok'         => 4,
                'deskripsi'    => 'Kisah cinta dan perjalanan hidup B.J. Habibie bersama Ainun.',
                'cover'        => 'foto/cover/non-fiksii.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Berani Tidak Disukai',
                'penulis'      => 'Ichiro Kishimi',
                'penerbit'     => 'Gramedia',
                'tahun_terbit' => 2019,
                'kategori'     => 'Non-Fiksi',
                'isbn'         => '9786020633213',
                'stok'         => 5,
                'deskripsi'    => 'Pembahasan filosofi Adler tentang kebahagiaan dan kebebasan hidup.',
                'cover'        => 'foto/cover/non-fiksi4.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Sebuah Seni untuk Bersikap Bodo Amat',
                'penulis'      => 'Mark Manson',
                'penerbit'     => 'Gramedia',
                'tahun_terbit' => 2018,
                'kategori'     => 'Non-Fiksi',
                'isbn'         => '9786024526982',
                'stok'         => 4,
                'deskripsi'    => 'Panduan hidup realistis untuk fokus pada hal yang benar-benar penting.',
                'cover'        => 'foto/cover/non-fiksiiii.png',
                'status'       => 'tersedia',
            ],

            // ===================== SEJARAH =====================

            [
                'judul'        => 'Sejarah Islam di Tanah Jawa',
                'penulis'      => 'Muhammad Solikhin',
                'penerbit'     => 'Araska',
                'tahun_terbit' => 2016,
                'kategori'     => 'Sejarah',
                'isbn'         => '9786230000006',
                'stok'         => 3,
                'deskripsi'    => 'Membahas perkembangan Islam di Pulau Jawa dari masa kerajaan hingga modern.',
                'cover'        => 'foto/cover/sejarah.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Sriwijaya',
                'penulis'      => 'Resi Widjaya',
                'penerbit'     => 'Araska',
                'tahun_terbit' => 2018,
                'kategori'     => 'Sejarah',
                'isbn'         => '9786230000007',
                'stok'         => 3,
                'deskripsi'    => 'Mengulas kejayaan Kerajaan Sriwijaya sebagai pusat maritim Nusantara.',
                'cover'        => 'foto/cover/sejarah1.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Batavia',
                'penulis'      => 'Hendri F. Isnaeni',
                'penerbit'     => 'Kompas',
                'tahun_terbit' => 2017,
                'kategori'     => 'Sejarah',
                'isbn'         => '9786230000008',
                'stok'         => 3,
                'deskripsi'    => 'Sejarah perkembangan Batavia pada masa kolonial Belanda.',
                'cover'        => 'foto/cover/sejarah2.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Anak Semua Bangsa',
                'penulis'      => 'Pramoedya Ananta Toer',
                'penerbit'     => 'Lentera Dipantara',
                'tahun_terbit' => 2005,
                'kategori'     => 'Sejarah',
                'isbn'         => '9789799731232',
                'stok'         => 4,
                'deskripsi'    => 'Novel sejarah tentang perjuangan bangsa Indonesia di era kolonial.',
                'cover'        => 'foto/cover/sejarah3.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Majapahit',
                'penulis'      => 'Slamet Muljana',
                'penerbit'     => 'LKiS',
                'tahun_terbit' => 2012,
                'kategori'     => 'Sejarah',
                'isbn'         => '9786230000009',
                'stok'         => 3,
                'deskripsi'    => 'Membahas sejarah dan kejayaan Kerajaan Majapahit.',
                'cover'        => 'foto/cover/sejarahh.png',
                'status'       => 'tersedia',
            ],

            // ===================== AGAMA =====================

            [
                'judul'        => 'Islam Agama Cinta',
                'penulis'      => 'Haidar Bagir',
                'penerbit'     => 'Mizan',
                'tahun_terbit' => 2015,
                'kategori'     => 'Agama',
                'isbn'         => '9786230000010',
                'stok'         => 5,
                'deskripsi'    => 'Membahas Islam sebagai agama yang penuh kasih sayang dan kedamaian.',
                'cover'        => 'foto/cover/agama.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Mukjizat Al-Quran',
                'penulis'      => 'M. Quraish Shihab',
                'penerbit'     => 'Lentera Hati',
                'tahun_terbit' => 2014,
                'kategori'     => 'Agama',
                'isbn'         => '9786230000011',
                'stok'         => 4,
                'deskripsi'    => 'Kajian tentang keajaiban dan kemukjizatan Al-Quran.',
                'cover'        => 'foto/cover/agama1.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Sejarah Nabi dan Rasul',
                'penulis'      => 'Tim Pustaka',
                'penerbit'     => 'Mizan',
                'tahun_terbit' => 2017,
                'kategori'     => 'Agama',
                'isbn'         => '9786230000012',
                'stok'         => 4,
                'deskripsi'    => 'Buku anak tentang kisah para nabi dan rasul.',
                'cover'        => 'foto/cover/agamaaa.png',
                'status'       => 'tersedia',
            ],

            [
                'judul'        => 'Kunci Keajaiban Batin',
                'penulis'      => 'Muhsin Saku',
                'penerbit'     => 'Qaf',
                'tahun_terbit' => 2018,
                'kategori'     => 'Agama',
                'isbn'         => '9786230000013',
                'stok'         => 3,
                'deskripsi'    => 'Panduan spiritual untuk mendekatkan diri kepada Allah.',
                'cover'        => 'foto/cover/agamaaaa.png',
                'status'       => 'tersedia',
            ],
[
    'judul'        => 'One Spring Day',
    'penulis'      => 'Nadhifa Allya Tsana',
    'penerbit'     => 'KataDepan',
    'tahun_terbit' => 2021,
    'kategori'     => 'Fiksi',
    'isbn'         => '9786230000014',
    'stok'         => 3,
    'deskripsi'    => 'Novel tentang pertemuan, kehilangan, dan proses penyembuhan luka batin.',
    'cover'        => 'foto/cover/fikss.png',
    'status'       => 'tersedia',
],

[
    'judul'        => 'See You Again, Love',
    'penulis'      => 'Aulia Noer',
    'penerbit'     => 'Loveable',
    'tahun_terbit' => 2022,
    'kategori'     => 'Fiksi',
    'isbn'         => '9786230000015',
    'stok'         => 3,
    'deskripsi'    => 'Drama romantis tentang kesempatan kedua dalam cinta.',
    'cover'        => 'foto/cover/fikssss.png',
    'status'       => 'tersedia',
],

[
    'judul'        => 'Muhammad Yamin',
    'penulis'      => 'Muhammad Yamin',
    'penerbit'     => 'Balai Pustaka',
    'tahun_terbit' => 2010,
    'kategori'     => 'Non-Fiksi',
    'isbn'         => '9786230000016',
    'stok'         => 2,
    'deskripsi'    => 'Biografi dan pemikiran Muhammad Yamin dalam sejarah Indonesia.',
    'cover'        => 'foto/cover/non-fiksi3.png',
    'status'       => 'tersedia',
],

[
    'judul'        => 'Soekarno',
    'penulis'      => 'Cindy Adams',
    'penerbit'     => 'Gunung Agung',
    'tahun_terbit' => 2014,
    'kategori'     => 'Non-Fiksi',
    'isbn'         => '9786230000017',
    'stok'         => 3,
    'deskripsi'    => 'Biografi Presiden pertama Indonesia, Ir. Soekarno.',
    'cover'        => 'foto/cover/non-fiksi.png',
    'status'       => 'tersedia',
],

[
    'judul'        => 'Negara Kertagama Jawa',
    'penulis'      => 'Slamet Muljana',
    'penerbit'     => 'LKiS',
    'tahun_terbit' => 2012,
    'kategori'     => 'Sejarah',
    'isbn'         => '9786230000018',
    'stok'         => 3,
    'deskripsi'    => 'Kajian sejarah kerajaan Jawa dan naskah Negarakertagama.',
    'cover'        => 'foto/cover/sejarah4.png',
    'status'       => 'tersedia',
],

[
    'judul'        => 'Sejarah Perang',
    'penulis'      => 'P.K. Ojong',
    'penerbit'     => 'Kompas',
    'tahun_terbit' => 2016,
    'kategori'     => 'Sejarah',
    'isbn'         => '9786230000019',
    'stok'         => 2,
    'deskripsi'    => 'Membahas berbagai perang besar dalam sejarah dunia.',
    'cover'        => 'foto/cover/sejarahhh.png',
    'status'       => 'tersedia',
],

[
    'judul'        => 'Sejarah Sumatra',
    'penulis'      => 'Mestika Zed',
    'penerbit'     => 'Ombak',
    'tahun_terbit' => 2015,
    'kategori'     => 'Sejarah',
    'isbn'         => '9786230000020',
    'stok'         => 2,
    'deskripsi'    => 'Perjalanan sejarah dan budaya masyarakat Sumatra.',
    'cover'        => 'foto/cover/sejarahhhh.png',
    'status'       => 'tersedia',
],

[
    'judul'        => '30 Hari Mahir Menghafal',
    'penulis'      => 'Ustadz Hanan Attaki',
    'penerbit'     => 'Shift Media',
    'tahun_terbit' => 2020,
    'kategori'     => 'Agama',
    'isbn'         => '9786230000021',
    'stok'         => 4,
    'deskripsi'    => 'Panduan meningkatkan hafalan dan ibadah dalam 30 hari.',
    'cover'        => 'foto/cover/agama3.png',
    'status'       => 'tersedia',
],

        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['isbn' => $book['isbn']],
                $book
            );
        }
    }
}