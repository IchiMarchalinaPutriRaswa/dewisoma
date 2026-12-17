<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Service;
use App\Models\Umkm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API publik (read-only) untuk katalog desa wisata.
 * Dipakai oleh halaman publik yang dibangun dengan Vue.js.
 */
class CatalogController extends Controller
{
    public function destinations(Request $request): JsonResponse
    {
        $items = Destination::active()
            ->search($request->input('q'))
            ->when($request->input('category'), fn ($q, $c) => $q->where('category', $c))
            ->orderBy('id')
            ->get()
            ->map(fn (Destination $d) => [
                'id' => $d->id,
                'name' => $d->name,
                'category' => $d->category,
                'location' => $d->location,
                'description' => $d->description,
                'image_url' => $d->image_url,
            ]);

        return response()->json(['data' => $items]);
    }

    public function umkm(Request $request): JsonResponse
    {
        $items = Umkm::active()
            ->search($request->input('q'))
            ->when($request->input('category'), fn ($q, $c) => $q->where('category', $c))
            ->orderBy('id')
            ->get()
            ->map(fn (Umkm $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'category' => $u->category,
                'owner' => $u->owner,
                'contact' => $u->contact,
                'description' => $u->description,
                'image_url' => $u->image_url,
            ]);

        return response()->json(['data' => $items]);
    }

    public function services(Request $request): JsonResponse
    {
        $items = Service::active()
            ->search($request->input('q'))
            ->when($request->input('category'), fn ($q, $c) => $q->where('category', $c))
            ->orderBy('id')
            ->get()
            ->map(fn (Service $s) => [
                'id' => $s->id,
                'name' => $s->name,
                'category' => $s->category,
                'price' => $s->price,
                'price_formatted' => $s->price_formatted,
                'unit' => $s->unit,
                'description' => $s->description,
                'image_url' => $s->image_url,
            ]);

        return response()->json(['data' => $items]);
    }
}
