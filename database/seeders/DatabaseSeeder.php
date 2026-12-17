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
        // ---- Akun demo
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@dewisoma.id',
            'password' => 'Admin123!',
            'role' => User::ROLE_ADMIN,
        ]);

        $visitor = User::create([
            'name' => 'Pengunjung Demo',
            'email' => 'pengunjung@demo.id',
            'phone' => '081234567890',
            'password' => 'Pengunjung123!',
            'role' => User::ROLE_VISITOR,
        ]);

        // ---- Destinasi
        $wp = 'https://wisatadesasomongari.wordpress.com/wp-content/uploads/2018/08/';
        $destinations = [
            ['Curug Silangit', 'Wisata Alam', 'Desa Somongari, Kaligesing', 'Air terjun di kawasan Desa Somongari yang menjadi salah satu potensi wisata alam. Pengunjung dapat menikmati suasana alam dan jalur menuju kawasan curug.', $wp.'p_20170318_095418.jpg?w=1100'],
            ['Festival Jolenan Somongari', 'Wisata Budaya', 'Desa Somongari, Kaligesing', 'Tradisi merti desa dan ungkapan rasa syukur masyarakat melalui kirab jolen yang dihias hasil bumi.', 'images/jolenan.jpg'],
            ['Memorial House W.R. Soepratman', 'Wisata Sejarah', 'Dusun Trembelang, Somongari', 'Rumah kelahiran W.R. Soepratman yang menjadi ruang untuk mengenal sejarah komponis Indonesia.', $wp.'rumah-wr-supratman-2.jpg?w=712'],
            ['Jalur Wisata Curug Silangit', 'Jelajah Kampung', 'Desa Somongari, Kaligesing', 'Jalur pejalan kaki dan jembatan bambu menuju kawasan wisata Curug Silangit.', $wp.'p_20170318_114216.jpg?w=1000'],
            ['Gazebo Pralapa', 'Wisata Edukasi', 'Desa Somongari, Kaligesing', 'Fasilitas kegiatan dan wisata edukasi yang dikembangkan bersama masyarakat.', 'images/gazebo-pralapa.jpg'],
        ];
        foreach ($destinations as [$name, $category, $location, $description, $image]) {
            Destination::create(compact('name', 'category', 'location', 'description', 'image') + ['status' => 'Aktif']);
        }

        // ---- UMKM
        $umkms = [
            ['Durian Somongari', 'Produk Pertanian Lokal', 'Petani Durian Somongari', 'Buah durian hasil kebun masyarakat Somongari yang menjadi salah satu komoditas unggulan desa.', 'images/durian.jpg'],
            ['Manggis Somongari', 'Produk Pertanian Lokal', 'Petani Manggis Somongari', 'Buah manggis lokal dari kebun masyarakat Somongari yang menjadi salah satu potensi hasil bumi desa.', 'images/manggis.jpg'],
            ['Gula Semut Somongari', 'Produk Olahan Lokal', 'Perajin Gula Semut Somongari', 'Gula semut berbentuk butiran halus yang diolah dari nira kelapa sebagai pemanis alami.', 'images/gula-semut.jpg'],
            ['Gula Kelapa Somongari', 'Produk Olahan Lokal', 'Perajin Gula Kelapa Somongari', 'Gula kelapa tradisional hasil olahan nira kelapa dengan rasa manis khas dan aroma alami.', 'images/gula-kelapa.jpg'],
            ['Hasil Bumi dalam Tradisi Jolenan', 'Kuliner & Budaya', 'Masyarakat Somongari', 'Hasil bumi dan makanan tradisional yang ditampilkan dalam tradisi Jolenan.', 'images/jolenan.jpg'],
        ];
        foreach ($umkms as [$name, $category, $owner, $description, $image]) {
            Umkm::create(compact('name', 'category', 'owner', 'description', 'image') + ['contact' => '-', 'status' => 'Aktif']);
        }

        // ---- Layanan wisata
        $jelajah = Service::create([
            'name' => 'Jelajah Desa', 'category' => 'Paket Wisata', 'price' => 75000, 'unit' => 'orang',
            'description' => 'Pengalaman mengenal suasana desa dan potensi wisata Somongari.',
            'image' => $wp.'p_20170318_114216.jpg?w=1000', 'status' => 'Aktif',
        ]);
        $sejarah = Service::create([
            'name' => 'Wisata Sejarah W.R. Soepratman', 'category' => 'Wisata Sejarah', 'price' => 25000, 'unit' => 'orang',
            'description' => 'Kunjungan edukatif untuk mengenal sejarah W.R. Soepratman.',
            'image' => $wp.'rumah-wr-supratman-2.jpg?w=712', 'status' => 'Aktif',
        ]);
        Service::create([
            'name' => 'Wisata Edukasi & Hasil Bumi', 'category' => 'Wisata Edukasi', 'price' => 50000, 'unit' => 'orang',
            'description' => 'Pengenalan potensi hasil bumi dan kegiatan edukasi masyarakat.',
            'image' => 'images/gazebo-pralapa.jpg', 'status' => 'Aktif',
        ]);

        // ---- Reservasi contoh
        Reservation::create([
            'user_id' => $visitor->id, 'service_id' => $jelajah->id, 'visitor' => 'Keluarga Bapak Andi',
            'email' => $visitor->email, 'phone' => '081234567890', 'visit_date' => now()->addDays(4)->toDateString(),
            'people' => 4, 'total' => 4 * $jelajah->price, 'status' => 'Menunggu', 'note' => 'Kunjungan keluarga',
        ]);
        Reservation::create([
            'user_id' => null, 'service_id' => $sejarah->id, 'visitor' => 'Rombongan Sekolah',
            'email' => 'sekolah@example.com', 'phone' => '081200000000', 'visit_date' => now()->addDays(6)->toDateString(),
            'people' => 15, 'total' => 15 * $sejarah->price, 'status' => 'Dikonfirmasi', 'note' => 'Kunjungan edukasi',
        ]);
    }
}
