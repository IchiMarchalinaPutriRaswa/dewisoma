<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\StoresImage;
use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Service;
use Illuminate\Http\Request;

class WisataController extends Controller
{
    use StoresImage;

    private const TYPES = ['destinasi', 'layanan'];

    public function index(Request $request)
    {
        $destinationCategories = [
            'Alam' => 'Wisata Alam',
            'Budaya' => 'Wisata Budaya',
            'Sejarah' => 'Wisata Sejarah',
            'Edukasi' => 'Wisata Edukasi',
        ];

        $serviceCategories = array_combine(Service::CATEGORIES, Service::CATEGORIES);

        $selectedDestinationCategory = $request->query('destination_category');
        if (! in_array($selectedDestinationCategory, array_values($destinationCategories), true)) {
            $selectedDestinationCategory = null;
        }

        $selectedServiceCategory = $request->query('service_category');
        if (! in_array($selectedServiceCategory, array_values($serviceCategories), true)) {
            $selectedServiceCategory = null;
        }

        $destinationQuery = Destination::with('services')->search($request->query('q'));
        if ($selectedDestinationCategory !== null) {
            $destinationQuery->where('category', $selectedDestinationCategory);
        }
        $destinations = $destinationQuery->latest()
            ->paginate(8, ['*'], 'destinations_page')
            ->withQueryString();

        $serviceQuery = Service::with('destinations')
            ->withCount('reservations')
            ->search($request->query('q'));
        if ($selectedServiceCategory !== null) {
            $serviceQuery->where('category', $selectedServiceCategory);
        }
        $services = $serviceQuery->latest()
            ->paginate(8, ['*'], 'services_page')
            ->withQueryString();

        return view('admin.wisata.index', compact(
            'destinations',
            'services',
            'destinationCategories',
            'serviceCategories',
            'selectedDestinationCategory',
            'selectedServiceCategory'
        ));
    }

    public function create(string $type)
    {
        $this->ensureType($type);

        if ($type === 'destinasi') {
            return view('admin.wisata.create', [
                'type' => $type,
                'item' => new Destination(['status' => 'Aktif']),
                'services' => Service::orderBy('name')->get(),
            ]);
        }

        return view('admin.wisata.create', [
            'type' => $type,
            'item' => new Service(['status' => 'Aktif', 'unit' => 'orang']),
            'destinations' => Destination::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, string $type)
    {
        $this->ensureType($type);

        if ($type === 'destinasi') {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:150'],
                'category' => ['required', 'in:'.implode(',', Destination::CATEGORIES)],
                'location' => ['required', 'string', 'max:200'],
                'description' => ['required', 'string', 'max:2000'],
                'status' => ['required', 'in:Aktif,Tidak Aktif'],
                'service_ids' => ['nullable', 'array'],
                'service_ids.*' => ['integer', 'distinct', 'exists:services,id'],
            ] + $this->imageRules());

            $serviceIds = $data['service_ids'] ?? [];
            unset($data['service_ids']);
            $data['image'] = $this->resolveImage($request, 'destinations');
            unset($data['image_file']);

            $destination = Destination::create($data);
            $destination->services()->sync($serviceIds);

            return redirect()->route('admin.wisata.index')
                ->with('success', 'Destinasi berhasil ditambahkan.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:'.implode(',', Service::CATEGORIES)],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'unit' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:Aktif,Tidak Aktif'],
            'destination_ids' => ['required', 'array', 'min:1'],
            'destination_ids.*' => ['required', 'integer', 'distinct', 'exists:destinations,id'],
        ] + $this->imageRules());

        $destinationIds = $data['destination_ids'];
        unset($data['destination_ids']);
        $data['image'] = $this->resolveImage($request, 'services');
        unset($data['image_file']);

        $service = Service::create($data);
        $service->destinations()->sync($destinationIds);

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Layanan wisata berhasil ditambahkan.');
    }

    public function edit(string $type, int $id)
    {
        $this->ensureType($type);

        if ($type === 'destinasi') {
            $item = Destination::with('services')->findOrFail($id);

            return view('admin.wisata.edit', [
                'type' => $type,
                'item' => $item,
                'services' => Service::orderBy('name')->get(),
            ]);
        }

        $item = Service::with('destinations')->findOrFail($id);

        return view('admin.wisata.edit', [
            'type' => $type,
            'item' => $item,
            'destinations' => Destination::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, string $type, int $id)
    {
        $this->ensureType($type);

        if ($type === 'destinasi') {
            $destination = Destination::findOrFail($id);
            $data = $request->validate([
                'name' => ['required', 'string', 'max:150'],
                'category' => ['required', 'in:'.implode(',', Destination::CATEGORIES)],
                'location' => ['required', 'string', 'max:200'],
                'description' => ['required', 'string', 'max:2000'],
                'status' => ['required', 'in:Aktif,Tidak Aktif'],
                'service_ids' => ['nullable', 'array'],
                'service_ids.*' => ['integer', 'distinct', 'exists:services,id'],
            ] + $this->imageRules());

            $serviceIds = $data['service_ids'] ?? [];
            unset($data['service_ids']);
            $data['image'] = $this->resolveImage($request, 'destinations', $destination->image);
            unset($data['image_file']);

            $destination->update($data);
            $destination->services()->sync($serviceIds);

            return redirect()->route('admin.wisata.index')
                ->with('success', 'Destinasi berhasil diperbarui.');
        }

        $service = Service::findOrFail($id);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:'.implode(',', Service::CATEGORIES)],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'unit' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:Aktif,Tidak Aktif'],
            'destination_ids' => ['required', 'array', 'min:1'],
            'destination_ids.*' => ['required', 'integer', 'distinct', 'exists:destinations,id'],
        ] + $this->imageRules());

        $destinationIds = $data['destination_ids'];
        unset($data['destination_ids']);
        $data['image'] = $this->resolveImage($request, 'services', $service->image);
        unset($data['image_file']);

        $service->update($data);
        $service->destinations()->sync($destinationIds);

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Layanan wisata berhasil diperbarui.');
    }

    public function destroy(string $type, int $id)
    {
        $this->ensureType($type);

        if ($type === 'destinasi') {
            $destination = Destination::findOrFail($id);
            $this->deleteImage($destination->image);
            $destination->delete();

            return redirect()->route('admin.wisata.index')
                ->with('success', 'Destinasi berhasil dihapus.');
        }

        $service = Service::findOrFail($id);
        if ($service->reservations()->exists()) {
            return redirect()->route('admin.wisata.index')
                ->with('error', 'Layanan tidak dapat dihapus karena sudah memiliki reservasi. Ubah statusnya menjadi Tidak Aktif.');
        }

        $this->deleteImage($service->image);
        $service->delete();

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Layanan wisata berhasil dihapus.');
    }

    private function ensureType(string $type): void
    {
        abort_unless(in_array($type, self::TYPES, true), 404);
    }
}
