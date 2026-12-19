<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\StoresImage;
use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    use StoresImage;

    public function index(Request $request)
    {
        $categories = [
            'Hasil Bumi' => 'Produk Pertanian Lokal',
            'Produk Olahan' => 'Produk Olahan Lokal',
            'Kuliner & Budaya' => 'Kuliner & Budaya',
            'Kerajinan' => 'Kerajinan',
            'Lainnya' => 'Lainnya',
        ];

        $selectedCategory = $request->query('category');
        if (! in_array($selectedCategory, array_values($categories), true)) {
            $selectedCategory = null;
        }

        $query = Umkm::search($request->input('q'));
        if ($selectedCategory !== null) {
            $query->where('category', $selectedCategory);
        }

        $items = $query->latest()->paginate(10)->withQueryString();

        return view('admin.umkm.index', compact('items', 'categories', 'selectedCategory'));
    }

    public function create()
    {
        return view('admin.umkm.create', [
            'item' => new Umkm(['status' => 'Aktif']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $this->resolveImage($request, 'umkm');
        unset($data['image_file']);

        Umkm::create($data);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil ditambahkan.');
    }

    public function edit(Umkm $umkm)
    {
        return view('admin.umkm.edit', ['item' => $umkm]);
    }

    public function update(Request $request, Umkm $umkm)
    {
        $data = $this->validated($request);
        $data['image'] = $this->resolveImage($request, 'umkm', $umkm->image);
        unset($data['image_file']);

        $umkm->update($data);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm)
    {
        $this->deleteImage($umkm->image);
        $umkm->delete();

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:'.implode(',', Umkm::CATEGORIES)],
            'owner' => ['required', 'string', 'max:150'],
            'contact' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:Aktif,Tidak Aktif'],
        ] + $this->imageRules());
    }
}
