<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Service;
use App\Models\Umkm;
use Illuminate\Http\Request;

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

    public function destinations(Request $request)
    {
        return $this->catalog(
            $request,
            'destinations',
            Destination::class,
            [
                'Alam' => 'Wisata Alam',
                'Budaya' => 'Wisata Budaya',
                'Sejarah' => 'Wisata Sejarah',
                'Jelajah Kampung' => 'Jelajah Kampung',
                'Edukasi' => 'Wisata Edukasi',
            ],
            'JELAJAHI SOMONGARI',
            'Destinasi & pengalaman desa.',
            'Temukan pilihan wisata alam, budaya, sejarah, dan edukasi yang menjadi potensi Desa Somongari.'
        );
    }

    public function umkm(Request $request)
    {
        return $this->catalog(
            $request,
            'umkm',
            Umkm::class,
            [
                'Hasil Bumi' => 'Produk Pertanian Lokal',
                'Produk Olahan' => 'Produk Olahan Lokal',
                'Kuliner & Budaya' => 'Kuliner & Budaya',
                'Kerajinan' => 'Kerajinan',
                'Lainnya' => 'Lainnya',
            ],
            'POTENSI MASYARAKAT',
            'Produk lokal & UMKM.',
            'Kenali hasil bumi dan produk olahan masyarakat Somongari.'
        );
    }

    public function services()
    {
        $items = Service::active()
            ->orderBy('name')
            ->paginate(9);

        return view('public.catalog', [
            'type' => 'services',
            'kicker' => 'LAYANAN WISATA',
            'title' => 'Pilih pengalaman yang ingin dijelajahi.',
            'desc' => 'Lihat informasi layanan dan paket wisata yang dikelola. Ajukan reservasi untuk menyampaikan rencana kunjungan Anda.',
            'items' => $items,
            'categories' => [],
            'selectedCategory' => null,
        ]);
    }

    private function catalog(
        Request $request,
        string $type,
        string $model,
        array $categories,
        string $kicker,
        string $title,
        string $desc
    ) {
        $selectedCategory = $request->query('category');

        // Hanya menerima kategori yang memang tersedia pada modul terkait.
        if (! in_array($selectedCategory, array_values($categories), true)) {
            $selectedCategory = null;
        }

        $query = $model::active();

        if ($selectedCategory !== null) {
            $query->where('category', $selectedCategory);
        }

        $items = $query->orderBy('name')->paginate(9)->withQueryString();

        return view('public.catalog', compact(
            'type',
            'kicker',
            'title',
            'desc',
            'items',
            'categories',
            'selectedCategory'
        ));
    }
}
