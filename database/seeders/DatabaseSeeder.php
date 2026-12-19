<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // AKUN ADMINISTRATOR.
        User::updateOrCreate(
            ['email' => 'admin@dewisoma.id'],
            [
                'name' => 'Administrator',
                'phone' => '081234567890',
                'password' => 'Admin123!',
                'role' => User::ROLE_ADMIN,
            ]
        );

        // AKUN PENGUNJUNG.
        $visitor = User::updateOrCreate(
            ['email' => 'pengunjung@dewisoma.id'],
            [
                'name' => 'Pengunjung',
                'phone' => '081234567891',
                'password' => 'Pengunjung123!',
                'role' => User::ROLE_VISITOR,
            ]
        );

        // FOTO DOKUMENTASI DESTINASI.
        $wp = 'https://wisatadesasomongari.wordpress.com/wp-content/uploads/2018/08/';

        // DATA DESTINASI WISATA.
        $destinations = [
            [
                'name' => 'Curug Silangit',
                'category' => 'Wisata Alam',
                'location' => 'Desa Somongari, Kaligesing',
                'description' => 'Air terjun di kawasan Desa Somongari yang menjadi salah satu potensi wisata alam. Pengunjung dapat menikmati suasana alam dan jalur menuju kawasan curug.',
                'image' => $wp . 'p_20170318_095418.jpg?w=1100',
                'status' => 'Aktif',
            ],
            [
                'name' => 'Festival Jolenan Somongari',
                'category' => 'Wisata Budaya',
                'location' => 'Desa Somongari, Kaligesing',
                'description' => 'Tradisi merti desa dan ungkapan rasa syukur masyarakat melalui kirab jolen yang dihias hasil bumi.',
                'image' => 'images/jolenan.jpg',
                'status' => 'Aktif',
            ],
            [
                'name' => 'Memorial House W.R. Soepratman',
                'category' => 'Wisata Sejarah',
                'location' => 'Dusun Trembelang, Somongari',
                'description' => 'Rumah kelahiran W.R. Soepratman yang menjadi ruang untuk mengenal sejarah komponis Indonesia.',
                'image' => $wp . 'rumah-wr-supratman-2.jpg?w=712',
                'status' => 'Aktif',
            ],
            [
                'name' => 'Gazebo Pralapa',
                'category' => 'Wisata Edukasi',
                'location' => 'Desa Somongari, Kaligesing',
                'description' => 'Fasilitas kegiatan dan wisata edukasi yang dikembangkan bersama masyarakat.',
                'image' => 'images/gazebo-pralapa.jpg',
                'status' => 'Aktif',
            ],
        ];

        foreach ($destinations as $destination) {
            Destination::updateOrCreate(
                ['name' => $destination['name']],
                $destination
            );
        }

        // DATA UMKM.
        $umkms = [
            [
                'name' => 'Durian Somongari',
                'category' => 'Produk Pertanian Lokal',
                'owner' => 'Petani Durian Somongari',
                'description' => 'Buah durian hasil kebun masyarakat Somongari yang menjadi salah satu komoditas unggulan desa.',
                'image' => 'images/durian.jpg',
                'contact' => '-',
                'status' => 'Aktif',
            ],
            [
                'name' => 'Manggis Somongari',
                'category' => 'Produk Pertanian Lokal',
                'owner' => 'Petani Manggis Somongari',
                'description' => 'Buah manggis lokal dari kebun masyarakat Somongari yang menjadi salah satu potensi hasil bumi desa.',
                'image' => 'images/manggis.jpg',
                'contact' => '-',
                'status' => 'Aktif',
            ],
            [
                'name' => 'Gula Semut Somongari',
                'category' => 'Produk Olahan Lokal',
                'owner' => 'Perajin Gula Semut Somongari',
                'description' => 'Gula semut berbentuk butiran halus yang diolah dari nira kelapa sebagai pemanis alami.',
                'image' => 'images/gula-semut.jpg',
                'contact' => '-',
                'status' => 'Aktif',
            ],
            [
                'name' => 'Gula Kelapa Somongari',
                'category' => 'Produk Olahan Lokal',
                'owner' => 'Perajin Gula Kelapa Somongari',
                'description' => 'Gula kelapa tradisional hasil olahan nira kelapa dengan rasa manis khas dan aroma alami.',
                'image' => 'images/gula-kelapa.jpg',
                'contact' => '-',
                'status' => 'Aktif',
            ],
            [
                'name' => 'Hasil Bumi dalam Tradisi Jolenan',
                'category' => 'Kuliner & Budaya',
                'owner' => 'Masyarakat Somongari',
                'description' => 'Hasil bumi dan makanan tradisional yang ditampilkan dalam tradisi Jolenan.',
                'image' => 'images/jolenan.jpg',
                'contact' => '-',
                'status' => 'Aktif',
            ],
        ];

        foreach ($umkms as $umkm) {
            Umkm::updateOrCreate(
                ['name' => $umkm['name']],
                $umkm
            );
        }

        // DATA LAYANAN WISATA.
        $jelajah = Service::updateOrCreate(
            ['name' => 'Jelajah Desa'],
            [
                'category' => 'Paket Wisata',
                'price' => 75000,
                'unit' => 'orang',
                'description' => 'Pengalaman mengenal suasana desa dan potensi wisata Somongari.',
                'image' => $wp . 'p_20170318_114216.jpg?w=1000',
                'status' => 'Aktif',
            ]
        );

        $sejarah = Service::updateOrCreate(
            ['name' => 'Wisata Sejarah W.R. Soepratman'],
            [
                'category' => 'Wisata Sejarah',
                'price' => 25000,
                'unit' => 'orang',
                'description' => 'Kunjungan edukatif untuk mengenal sejarah W.R. Soepratman.',
                'image' => $wp . 'rumah-wr-supratman-2.jpg?w=712',
                'status' => 'Aktif',
            ]
        );

        $edukasi = Service::updateOrCreate(
            ['name' => 'Wisata Edukasi & Hasil Bumi'],
            [
                'category' => 'Wisata Edukasi',
                'price' => 50000,
                'unit' => 'orang',
                'description' => 'Pengenalan potensi hasil bumi Somongari, seperti durian, manggis, gula semut, dan gula kelapa, serta kegiatan edukasi masyarakat di kawasan Gazebo Pralapa.',
                'image' => 'images/gazebo-pralapa.jpg',
                'status' => 'Aktif',
            ]
        );

        // HUBUNGAN DESTINASI DENGAN LAYANAN WISATA.

        // Layanan Jelajah Desa.
        $jelajah->destinations()->sync(
            Destination::whereIn('name', [
                'Curug Silangit',
                'Festival Jolenan Somongari',
            ])->pluck('id')->all()
        );

        // Layanan Wisata Edukasi & Hasil Bumi.
        $edukasi->destinations()->sync(
            Destination::where('name', 'Gazebo Pralapa')
                ->pluck('id')
                ->all()
        );

        // Layanan Wisata Sejarah W.R. Soepratman.
        $sejarah->destinations()->sync(
            Destination::where('name', 'Memorial House W.R. Soepratman')
                ->pluck('id')
                ->all()
        );

        // DATA RESERVASI DEMO.

        Reservation::updateOrCreate(
            [
                'email' => $visitor->email,
                'note' => 'Reservasi demo DEWISOMA - kunjungan keluarga',
            ],
            [
                'user_id' => $visitor->id,
                'service_id' => $jelajah->id,
                'visitor' => $visitor->name,
                'phone' => $visitor->phone,
                'visit_date' => now()->addDays(4)->toDateString(),
                'people' => 4,
                'total' => 4 * $jelajah->price,
                'status' => 'Menunggu',
            ]
        );

        Reservation::updateOrCreate(
            [
                'email' => 'sekolah@example.com',
                'note' => 'Reservasi demo DEWISOMA - kunjungan sekolah',
            ],
            [
                'user_id' => null,
                'service_id' => $sejarah->id,
                'visitor' => 'Rombongan Sekolah',
                'phone' => '081200000000',
                'visit_date' => now()->addDays(6)->toDateString(),
                'people' => 15,
                'total' => 15 * $sejarah->price,
                'status' => 'Dikonfirmasi',
            ]
        );
    }
}
