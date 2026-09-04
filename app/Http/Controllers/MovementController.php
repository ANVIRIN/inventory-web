<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Http\Requests\MovementRequest;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Services\MovementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MovementController extends Controller
{
    public function __construct(
        protected MovementService $movementService
    ) {}

    /**
     * Display a listing of internal location transfers.
     */
    public function index(Request $request): View
    {
        $query = ItemMovement::with(['item.category', 'fromLocation', 'toLocation', 'user']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'LIKE', "%{$search}%")
                    ->orWhere('notes', 'LIKE', "%{$search}%")
                    ->orWhereHas('item', function ($iq) use ($search) {
                        $iq->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('item_code', 'LIKE', "%{$search}%");
                    });
            });
        }

        if ($loc = $request->input('location_id')) {
            $query->where(function ($q) use ($loc) {
                $q->where('from_location_id', $loc)
                    ->orWhere('to_location_id', $loc);
            });
        }

        $movements = $query->latest('movement_date')->latest('id')->paginate(10)->withQueryString();

        $stats = [
            'total_movements' => ItemMovement::count(),
            'total_units' => ItemMovement::sum('quantity'),
        ];

        $locations = Location::orderBy('name')->get();

        return view('movements.index', compact('movements', 'stats', 'locations'));
    }

    /**
     * Show the form for creating a new location mutation.
     */
    public function create(): View
    {
        $items = Item::with('location')->where('quantity', '>', 0)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('movements.create', compact('items', 'locations'));
    }

    /**
     * Store item movement.
     */
    public function store(MovementRequest $request): RedirectResponse
    {
        try {
            $movement = $this->movementService->moveItem($request->validated());

            return redirect()->route('movements.index')
                ->with('success', "Mutasi aset [Ref: {$movement->reference_number}] berhasil diproses ke ruangan {$movement->toLocation->name}.");
        } catch (InsufficientStockException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', "Gagal memproses mutasi ruangan: {$e->getMessage()}");
        }
    }

    /**
     * Revert / Cancel item movement.
     */
    public function destroy(ItemMovement $movement): RedirectResponse
    {
        try {
            $this->movementService->revertMovement($movement);

            return redirect()->route('movements.index')
                ->with('success', "Data mutasi dibatalkan dan lokasi perangkat dikembalikan ke posisi asal.");
        } catch (\Exception $e) {
            return back()->with('error', "Gagal membatalkan mutasi: {$e->getMessage()}");
        }
    }
}