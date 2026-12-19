<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Umkm;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'destinations' => Destination::active()
                ->with(['services' => fn ($query) => $query->active()->orderBy('name')])
                ->orderBy('id')
                ->take(3)
                ->get(),
            'umkms' => Umkm::active()->orderBy('id')->take(4)->get(),
        ]);
    }

    public function profile()
    {
        return view('public.profile');
    }

    public function wisata(Request $request)
    {
        $categories = [
            'Alam' => 'Wisata Alam',
            'Budaya' => 'Wisata Budaya',
            'Sejarah' => 'Wisata Sejarah',
            'Edukasi' => 'Wisata Edukasi',
        ];

        $selectedCategory = $request->query('category');
        if (! in_array($selectedCategory, array_values($categories), true)) {
            $selectedCategory = null;
        }

        $query = Destination::active()
            ->with(['services' => fn ($serviceQuery) => $serviceQuery->active()->orderBy('name')]);

        if ($selectedCategory !== null) {
            $query->where('category', $selectedCategory);
        }

        $items = $query->orderBy('name')->paginate(9)->withQueryString();

        return view('public.catalog', [
            'type' => 'wisata',
            'kicker' => 'JELAJAHI SOMONGARI',
            'title' => 'Wisata Desa Somongari',
            'desc' => 'Temukan destinasi alam, budaya, sejarah, dan edukasi. Pilih layanan yang tersedia untuk mengajukan reservasi secara online.',
            'items' => $items,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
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
