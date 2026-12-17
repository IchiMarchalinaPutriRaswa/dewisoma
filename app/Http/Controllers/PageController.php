<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Service;
use App\Models\Umkm;

class PageController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'destinationCount' => Destination::active()->count(),
            'umkmCount' => Umkm::active()->count(),
            'serviceCount' => Service::active()->count(),
            'destinations' => Destination::active()->orderBy('id')->take(3)->get(),
            'umkms' => Umkm::active()->orderBy('id')->take(4)->get(),
        ]);
    }

    public function profile()
    {
        return view('public.profile');
    }

    public function destinations()
    {
        return $this->catalog('destinations', 'JELAJAHI SOMONGARI', 'Destinasi & pengalaman desa.',
            'Temukan pilihan wisata alam, budaya, sejarah, dan edukasi yang menjadi potensi Desa Somongari.');
    }

    public function umkm()
    {
        return $this->catalog('umkm', 'POTENSI MASYARAKAT', 'Produk lokal & UMKM.',
            'Kenali potensi hasil bumi dan produk olahan masyarakat Somongari. Informasi pelaku usaha ditampilkan sebagai bagian dari pengenalan ekonomi lokal.');
    }

    public function services()
    {
        return $this->catalog('services', 'LAYANAN WISATA', 'Pilih pengalaman yang ingin dijelajahi.',
            'Lihat informasi layanan dan paket wisata yang dikelola. Ajukan reservasi untuk menyampaikan rencana kunjungan Anda.');
    }

    private function catalog(string $type, string $kicker, string $title, string $desc)
    {
        return view('public.catalog', compact('type', 'kicker', 'title', 'desc'));
    }
}
