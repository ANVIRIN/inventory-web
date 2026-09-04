<?php

namespace App\Http\Controllers;

use App\Http\Requests\LocationRequest;
use App\Models\Location;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    /**
     * Display a listing of locations and rooms.
     */
    public function index(Request $request): View
    {
        $query = Location::withCount(['items', 'movementsFrom', 'movementsTo']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('building', 'LIKE', "%{$search}%")
                    ->orWhere('floor', 'LIKE', "%{$search}%")
                    ->orWhere('room', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $locations = $query->orderBy('name')->paginate(10)->withQueryString();

        $stats = [
            'total' => Location::count(),
            'total_buildings' => Location::whereNotNull('building')->distinct('building')->count('building'),
        ];

        return view('locations.index', compact('locations', 'stats'));
    }

    /**
     * Show the form for creating a new location.
     */
    public function create(): View
    {
        return view('locations.create');
    }

    /**
     * Store a newly created location in storage.
     */
    public function store(LocationRequest $request): RedirectResponse
    {
        $location = Location::create($request->validated());

        $this->activityLogService->log(
            'CREATE',
            'locations',
            "Menambahkan lokasi/ruangan baru: {$location->name}",
            $location
        );

        return redirect()->route('locations.index')
            ->with('success', "Lokasi / Ruangan '{$location->name}' berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified location.
     */
    public function edit(Location $location): View
    {
        return view('locations.edit', compact('location'));
    }

    /**
     * Update the specified location in storage.
     */
    public function update(LocationRequest $request, Location $location): RedirectResponse
    {
        $location->update($request->validated());

        $this->activityLogService->log(
            'UPDATE',
            'locations',
            "Memperbarui lokasi/ruangan: {$location->name}",
            $location
        );

        return redirect()->route('locations.index')
            ->with('success', "Lokasi / Ruangan '{$location->name}' berhasil diperbarui.");
    }

    /**
     * Remove the specified location from storage.
     */
    public function destroy(Location $location): RedirectResponse
    {
        $itemsCount = $location->items()->count();
        $movementsCount = $location->movementsFrom()->count() + $location->movementsTo()->count();

        if ($itemsCount > 0 || $movementsCount > 0) {
            return back()->with('error', "Lokasi '{$location->name}' tidak dapat dihapus karena memiliki {$itemsCount} perangkat tersimpan atau {$movementsCount} riwayat mutasi.");
        }

        $name = $location->name;
        $location->delete();

        $this->activityLogService->log(
            'DELETE',
            'locations',
            "Menghapus lokasi/ruangan: {$name}"
        );

        return redirect()->route('locations.index')
            ->with('success', "Lokasi / Ruangan '{$name}' berhasil dihapus.");
    }
}